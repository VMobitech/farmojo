<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\AppUser;
use App\Models\User;
use Illuminate\Http\Request;            // ✅ Add this
use Illuminate\Support\Facades\Validator;
use App\Events\MessageSent; //chatting
use Illuminate\Support\Facades\Log;  
use Kreait\Firebase\Messaging\CloudMessage; 
use Kreait\Firebase\Messaging\Notification; 
use Carbon\Carbon;

class ChatController extends Controller
{
    public function index()
    {
        $chats = Message::with(['sender', 'receiver'])
            ->orderByDesc('delivered_at')
            ->get()
            ->unique(function ($msg) {
                // unique key per user pair
                return collect([$msg->sender_id, $msg->receiver_id])->sort()->join('-');
            })
            ->values(); // reset collection keys
    
        return view('admin.chats.index', compact('chats'));
    }


    public function getMessages($user1, $user2)
    {
        $messages = Message::with(['sender'])
            ->where(function ($q) use ($user1, $user2) {
                $q->where('sender_id', $user1)->where('receiver_id', $user2);
            })
            ->orWhere(function ($q) use ($user1, $user2) {
                $q->where('sender_id', $user2)->where('receiver_id', $user1);
            })
            ->orderBy('delivered_at')
            ->get();

        $userA = $user1 == 0 ? User::find(1) : AppUser::find($user1);
        $userB = $user2 == 0 ? User::find(1) : AppUser::find($user2);

        $userAData = [
            'name' => $userA->name ?? 'Unknown',
            'profile_image' => $userA && $userA->profile_image ? asset($userA->profile_image) : asset('default-avatar.png')
        ];

        $userBData = [
            'name' => $userB->name ?? 'Unknown',
            'profile_image' => $userB && $userB->profile_image ? asset($userB->profile_image) : asset('default-avatar.png')
        ];

        $messages = $messages->map(function ($msg) {
            if ($msg->sender_id == 0) {
                $sender = User::find(1);
                $senderName = $sender->name ?? 'Admin';
                $senderImage = $sender && $sender->profile_image ? asset($sender->profile_image) : asset('default-avatar.png');
            } else {
                $sender = $msg->sender;
                $senderName = $sender->name ?? 'Unknown';
                $senderImage = $sender && $sender->profile_image ? asset($sender->profile_image) : asset('default-avatar.png');
            }

            return [
                'id'          => $msg->id,
                'sender_id'   => $msg->sender_id,
                'sender_name' => $senderName,
                'sender_image'=> $senderImage,
                'message'     => $msg->message,
                'file_url'    => $msg->file_path ? asset($msg->file_path) : null,
                'file_type'   => $msg->file_type,
                'delivered_at'=> $msg->delivered_at 
                    ? Carbon::parse($msg->delivered_at)->diffForHumans() 
                    : null,
                'seen_at'=> $msg->seen_at 
                    ? Carbon::parse($msg->seen_at)->diffForHumans() 
                    : null,
            ];
        });

        return response()->json([
            'status'  => '200',
            'users'   => [
                'user1' => $userAData,
                'user2' => $userBData,
            ],
            'messages' => $messages,
        ]);
    }

    public function sendMessage(Request $request)
    {
        // ✅ Admin is always sender_id = 0
        $senderId = 0;

        if (!$request->has('receiver_id')) {
            return response()->json([
                'status' => 400,
                'message' => 'receiver_id is required.'
            ]);
        }

        if ($request->receiver_id == 0) {
            return response()->json([
                'status' => 400,
                'message' => 'Admin cannot send message to itself.'
            ]);
        }

        $hasSentToAdmin = Message::where('sender_id', $request->receiver_id)
                         ->where('receiver_id', 0)
                         ->exists();

        if (!$hasSentToAdmin) {
            return response()->json([
                'status' => 403,
                'message' => 'Cannot send message. This user has not initiated a chat with admin yet.'
            ], 403);
        }

        // ✅ Validate request
        $validator = Validator::make($request->all(), [
            'receiver_id'  => 'required|integer|min:1',
            'message'      => 'nullable|string',
            'file'         => 'nullable|file',
            'product_id'   => 'nullable|integer',
            'category_name'=> 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'message' => $validator->errors()->first()
            ]);
        }

        $receiverId = (int) $request->receiver_id;
        $receiver = AppUser::find($receiverId);

        if (!$receiver || $receiver->status !== 'active') {
            return response()->json([
                'status'  => 403,
                'message' => 'The user profile is inactive or not found.'
            ], 403);
        }

        // ✅ Handle file upload
        $filePath = null;
        $fileType = null;
        $fileName = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/chattings'), $fileName);
            $filePath = 'uploads/chattings/' . $fileName;
            $fileType = $file->getClientMimeType();
        }

        if (empty($request->message) && !$filePath) {
            return response()->json([
                'status' => 400,
                'message' => 'Cannot send empty message. Please provide a message or a file.'
            ], 400);
        }

        // ✅ Create message with sender_id = 0
        $message = Message::create([
            'sender_id'    => $senderId,
            'receiver_id'  => $receiverId,
            'message'      => $request->message,
            'file_path'    => $filePath,
            'file_type'    => $fileType,
            'file_name'    => ($request->hasFile('file') && strtolower($request->file('file')->getClientOriginalExtension()) === 'pdf')
                        ? $request->file('file')->getClientOriginalName()
                        : null,
            'delivered_at' => Carbon::now(),
            'product_id'   => $request->product_id,
            'category_name'=> $request->category_name,
        ]);

        $message->file_url = $filePath ? asset($filePath) : null;

        // ✅ Get Admin profile image from `users` table
        $admin = \App\Models\User::find(1);
        $adminName = $admin->name ?? 'Admin';
        $adminImage = $admin && $admin->profile_image
            ? asset($admin->profile_image)
            : asset('default-avatar.png');

        // ✅ Send Push Notification to AppUser
        if ($receiver && $receiver->device_token) {
            try {
                $messaging = app('firebase.messaging');
                $imageUrl = $filePath ? asset($filePath) : null;

                $notificationTitle = $adminName;
                $notificationBody  = $request->message
                                            ? $request->message
                                            : ($filePath ? "File sent" : "Sent");

                $notification = Notification::create(
                    $notificationTitle,
                    $notificationBody,
                    $imageUrl
                );

                $cloudMessage = CloudMessage::withTarget('token', $receiver->device_token)
                    ->withNotification($notification)
                    ->withData([
                        'id'          => (string)$message->id,
                        'type'        => 'chat_message',
                        'sender_id'   => "0", // Admin
                        'receiver_id' => (string)$message->receiver_id,
                        'sender_name' => $adminName,
                        'sender_image'=> $adminImage,
                        'message'     => $notificationBody ?? '',
                        'file'        => $filePath ? $fileName : '',
                        'imageUrl'    => $imageUrl ?? '',
                        'time'        => Carbon::now()->format('d-m-Y h:i a'),
                        'title'       => $notificationTitle,
                        'body'        => $notificationBody,
                        'product_id'  => (string)($request->product_id ?? ''),
                        'category_name' => $request->category_name ?? '',
                    ]);

                $messaging->send($cloudMessage);

            } catch (\Throwable $e) {
                Log::error('Admin chat push notification failed: '.$e->getMessage(), [
                    'trace' => $e->getTraceAsString(),
                ]);
            }
        }

        // ✅ Broadcast event
        broadcast(new MessageSent($message))->toOthers();

        return response()->json([
            'status'  => 200,
            'message' => 'Message sent successfully.',
            'chat_message' => [
                'id'          => $message->id,
                'sender_id'   => $message->sender_id,
                'receiver_id' => $message->receiver_id,
                'message'     => $message->message,
                'file_path'   => $message->file_path,
                'file_type'   => $message->file_type,
                'file_name'   => $message->file_name,
                'file_url'    => $filePath ? asset($filePath) : null,
                'delivered_at'=> $message->delivered_at ? $message->delivered_at->format('d-m-Y h:i a') : null,
                'seen_at'     => $message->seen_at ? $message->seen_at->format('d-m-Y h:i a') : null,
                'created_at'  => $message->created_at->format('d-m-Y h:i a'),
                'updated_at'  => $message->updated_at->format('d-m-Y h:i a'),
                'product_id'  => $message->product_id,
                'category_name'=> $message->category_name,
            ]
        ]);
    }


}
