<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppUser;
use App\Models\SubEvent;
use App\Models\Event;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Traits\ImageUploadTrait;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;

class UserBasedSubEventController extends Controller
{
    use ImageUploadTrait;

    public function index(Request $request, AppUser $user)
    {
        $events = Event::where('status', 'active')->get();

        if ($request->ajax()) {
            $query = SubEvent::where('user_id', $user->id)
                        ->with(['event', 'users_data'])
                        ->orderBy('created_at', 'desc');

            if ($request->filled('event')) {
                $query->whereHas('event', function ($q) use ($request) {
                    $q->where('title', $request->event);
                });
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('event.title', fn($row) => $row->event->title ?? '—')
                ->editColumn('status', function ($row) {
                    if ($row->status === 'approved') {
                        return '<span class="badge badge-success px-3 py-2">Approved</span>';
                    } elseif ($row->status === 'pending') {
                        return '<span class="badge badge-warning px-3 py-2">Pending</span>';
                    } else {
                        return '<span class="badge badge-danger px-3 py-2">Rejected</span>';
                    }
                })
                ->editColumn('created_at', fn($row) => $row->created_at->format('j M Y g:i a'))
                ->addColumn('actions', function ($row) use ($user) {
                    return '<div class="btn-group" role="group">'
                        . '<a href="' . route('users.sub-events.edit', [$user->id, $row->id]) . '" class="btn btn-warning btn-sm mx-1" title="Edit">'
                        . '<i class="fas fa-edit"></i></a></div>';
                })
                ->rawColumns(['status', 'actions'])
                ->filterColumn('title', function ($query, $keyword) {
                    $query->where('title', 'like', "%{$keyword}%");
                })
                ->make(true);
        }

        return view('admin.sub-events.user_index', compact('events', 'user'));
    }

    public function edit(AppUser $user, $id)
    {
        $events = Event::where('status', 'active')->get();
        $subEvent = SubEvent::where('id', $id)->where('user_id', $user->id)->firstOrFail();
        return view('admin.sub-events.user_edit', compact('subEvent', 'events', 'user'));
    }

    public function update(Request $request, AppUser $user, $id)
    {
        $subEvent = SubEvent::where('id', $id)->where('user_id', $user->id)->firstOrFail();

        $request->validate([
            'events_id' => 'required|exists:events,id',
            'title' => 'required|string',
            'description' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'location_url' => 'nullable|url',
            'location_text' => 'nullable|string',
            'from_date' => 'required|date',
            'to_date' => 'required|date',
            'timings' => 'required',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $originalStatus = $subEvent->status;

        $data = [
            'events_id'     => $request->input('events_id'),
            'title'         => $request->input('title'),
            'description'   => $request->input('description'),
            'location_url'  => $request->input('location_url'),
            'location_text' => $request->input('location_text'),
            'from_date'     => $request->input('from_date'),
            'to_date'       => $request->input('to_date'),
            'timings'       => $request->input('timings'),
            'status'        => $request->input('status'),
        ];

        $images = json_decode($subEvent->images ?? '[]', true);

        if ($request->has('removed_images')) {
            foreach ($request->removed_images as $imgPath) {
                $fullPath = public_path($imgPath);
                if (file_exists($fullPath)) {
                    @unlink($fullPath);
                }
                $images = array_filter($images, function($img) use ($imgPath) {
                    return $img !== $imgPath;
                });
            }
            $images = array_values($images);
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $images[] = $this->uploadImage($image, 'uploads/events');
            }
        }

        $data['images'] = json_encode($images);

        $subEvent->update($data);

        //user notification
        if ($originalStatus !== $request->status && $subEvent->user_id != 0) {
            UserNotification::create([
                'user_id' => $subEvent->user_id,
                'message' => 'Your Subevent with title "' . $subEvent->title . '" has been ' . $request->status . '.',
            ]);
            
            try {
                $user = AppUser::find($subEvent->user_id);
            
                if ($user && $user->device_token) {
                    $messaging = app('firebase.messaging');
            
                    $notificationTitle = "Agri Event Update";
                    $notificationBody  = "Your Agri Event with title '{$subEvent->brand_name}' has been {$request->status}.";
            
            
                    $notification = Notification::create($notificationTitle, $notificationBody);
            
                    $cloudMessage = CloudMessage::withTarget('token', $user->device_token)
                        ->withNotification($notification) //app close
                        ->withData([
                            'id'       => (string)$subEvent->id,
                            'user_id'  => (string)$subEvent->user_id,
                            'type'     => 'subevent_status',
                            'status'   => $request->status,
                            'redirect' => $request->status === 'approved' ? 'home' : 'market_price',
                            'title'    => $notificationTitle, 
                            'message'     => $notificationBody, 
                        ]);      
            
                    // dd($cloudMessage);
                    $messaging->send($cloudMessage);
            
                    Log::info("Push notification sent to user {$subEvent->user_id}");
                }
            } catch (\Throwable $e) {
                Log::error("Push notification failed: " . $e->getMessage());
            }
        }

        return redirect()->route('users.sub-events.index', $user->id)
            ->with('success', 'Sub Event updated successfully.');
    }
} 