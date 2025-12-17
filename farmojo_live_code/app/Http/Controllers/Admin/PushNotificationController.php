<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppUser;
use App\Models\PushNotification;
use Illuminate\Http\Request;
use App\Traits\ImageUploadTrait;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class PushNotificationController extends Controller
{
    use ImageUploadTrait;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = PushNotification::latest();

            return DataTables::of($query)
                ->addIndexColumn() 
                ->addColumn('image', function($notification) {
                    if ($notification->image) {
                        return '<img src="' . asset($notification->image) . '" style="width:50px;height:50px;object-fit:cover;border-radius:5px;">';
                    }
                    return '<span class="text-muted">No Image</span>';
                })
                ->addColumn('users_count', function($notification) {
                    return count($notification->user_ids ?? []) . ' users';
                })
                ->addColumn('created_at', function($notification) {
                    return Carbon::parse($notification->created_at)->format('d M Y, h:i A');
                })
                ->addColumn('actions', function($notification) {
                    $viewBtn = count($notification->user_ids ?? []) > 0 
                        ? '<button type="button" class="btn btn-sm btn-outline-info" onclick="showUsersModal('.$notification->id.', \''.addslashes($notification->title).'\')">View Users</button> ' 
                        : '';

                    $deleteBtn = '<form action="'.route('push-notifications.destroy', $notification->id).'" method="POST" class="d-inline">'
                        . csrf_field()
                        . method_field('DELETE')
                        . '<button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure you want to delete this notification?\')">'
                        . '<i class="fas fa-trash"></i></button></form>';

                    return $viewBtn . $deleteBtn;
                })
                ->rawColumns(['image','actions'])
                ->make(true);
        }

        return view('admin.push_notifications.index');
    }

    public function create()
    {
        $users = AppUser::where('status', 'active')->get();
        return view('admin.push_notifications.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:app_users,id',
        ]);
    
        
        $imagePath = $request->hasFile('image')
            ? $this->uploadImage($request->file('image'), 'uploads/push_notifications')
            : null;
    
        
        $userIdsCsv = implode(',', $request->user_ids);
        $record = PushNotification::create([
            'user_id'     => $userIdsCsv,
            'title'       => $request->title,
            'description' => $request->description,
            'image'       => $imagePath,
        ]);
    
        try {
            
            $tokens = AppUser::whereIn('id', $request->user_ids)
                ->whereNotNull('device_token')
                ->pluck('device_token')
                ->filter()
                ->unique()
                ->values()
                ->all();
    
            Log::info('FCM tokens to send:', $tokens);
    
            if (!empty($tokens)) {
                $messaging = app('firebase.messaging');
    
               
                $imageUrl = $imagePath ? asset($imagePath) : null;
    
                
                $notification = Notification::create(
                    $request->title,
                    (string)($request->description ?? ''),
                    $imageUrl
                );
    
                $message = CloudMessage::new()
                    ->withNotification($notification)
                    ->withData([
                        'id' => (string)$record->id,
                        'type' => 'admin_push',
                        'title' => $request->title,
                        'message' => $request->description ?? '',
                        'imageUrl' => $imageUrl ?? '',
                    ]);
    
                // print_r($message);die;
                
                foreach (array_chunk($tokens, 500) as $chunk) {
                    $report = $messaging->sendMulticast($message, $chunk);
                    
    
                    Log::info('FCM multicast report', [
                        'successes' => $report->successes()->count(),
                        'failures' => $report->failures()->count(),
                    ]);
    
                    
                    foreach ($report->failures()->getItems() as $failure) {
                        Log::error('FCM failure', [
                            'token' => $failure->target()->value(),
                            'error' => $failure->error()->getMessage(),
                        ]);
                    }
                }
            } else {
                Log::warning('No device tokens found for selected users', ['user_ids' => $request->user_ids]);
            }
        } catch (\Throwable $e) {
            Log::error('Push notification send failed: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
        }
    
        return redirect()
            ->route('push-notifications.index')
            ->with('success', 'Push Notification created and sent successfully');
    }


    public function edit(PushNotification $push_notification)
    {
        $users = AppUser::where('status', 'active')->get();
        $selectedUserIds = $push_notification->user_ids;
        return view('admin.push_notifications.edit', compact('push_notification', 'users', 'selectedUserIds'));
    }

    public function update(Request $request, PushNotification $push_notification)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:app_users,id',
            'status' => 'required|in:active,inactive'
        ]);

        $userIds = implode(',', $request->user_ids);

        $data = [
            'user_id' => $userIds,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status
        ];

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($push_notification->image) {
                Storage::disk('public')->delete($push_notification->image);
            }
            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/push_notifications');
        }

        $push_notification->update($data);

        return redirect()->route('push-notifications.index')->with('success', 'Push Notification updated successfully');
    }

    public function destroy(PushNotification $push_notification)
    {
        if ($push_notification->image) {
            Storage::disk('public')->delete($push_notification->image);
        }
        $push_notification->delete();
        return redirect()->route('push-notifications.index')->with('success', 'Push Notification deleted successfully');
    }
    
    public function massDestroy(Request $request)
    {
        $ids = $request->ids; // This should be an array of IDs
        if (!empty($ids)) {
            PushNotification::whereIn('id', $ids)->delete();
            return response()->json(['message' => 'Selected notifications deleted successfully']);
        }
        return response()->json(['message' => 'No notifications selected'], 400);
    }


    public function getUsers($id)
    {
        $push_notification = PushNotification::findOrFail($id);
        $users = $push_notification->users;
        
        return response()->json([
            'success' => true,
            'users' => $users,
            'description' => $push_notification->description
        ]);
    }
} 