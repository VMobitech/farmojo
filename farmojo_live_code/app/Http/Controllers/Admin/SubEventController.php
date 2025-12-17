<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubEvent;
use App\Models\Event;
use App\Models\UserNotification;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use App\Traits\ImageUploadTrait;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;
use App\Models\AppUser;


class SubEventController extends Controller
{
    use ImageUploadTrait;
    
    public function index(Request $request)
    {
        $events = Event::where('status', 'active')->get();

        if ($request->ajax()) {
            $query = SubEvent::select('sub_events.*')
                ->with(['event', 'users_data']);

            // Filter by event title
            if ($request->filled('event')) {
                $eventTitle = $request->event;
                $query->whereHas('event', function ($q) use ($eventTitle) {
                    $q->where('title', $eventTitle);
                });
            }

            // Filter by status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            return DataTables::eloquent($query)
                ->addIndexColumn()

                ->editColumn('event', function ($row) {
                    return $row->event->title ?? '—';
                })

                ->editColumn('status', function ($row) {
                    return match (strtolower($row->status)) {
                        'approved' => '<span class="badge badge-success px-3 py-2">Approved</span>',
                        'pending' => '<span class="badge badge-warning px-3 py-2">Pending</span>',
                        default => '<span class="badge badge-danger px-3 py-2">Rejected</span>',
                    };
                })

                ->editColumn('users_data', function ($row) {
                    return $row->users_data->name ?? 'Admin';
                })

                ->editColumn('created_at', function ($row) {
                    return $row->created_at->format('j M Y g:i a');
                })

                ->addColumn('actions', function ($row) {
                    $editUrl = route('sub-events.edit', $row->id);
                    return '
                        <a href="' . $editUrl . '" class="btn btn-warning btn-sm mx-1" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                    ';
                })

                // Filter for event title search
                ->filterColumn('event', function ($query, $keyword) {
                    $query->whereHas('event', function ($q) use ($keyword) {
                        $q->where('title', 'like', "%{$keyword}%");
                    });
                })

                // Filter for added by user name search
                ->filterColumn('users_data', function ($query, $keyword) {
                    $query->whereHas('users_data', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })

                // Order by event title
                ->orderColumn('event', function ($query, $order) {
                    $query->join('events', 'events.id', '=', 'sub_events.events_id')
                        ->orderBy('events.title', $order);
                })

                // Order by user name
                ->orderColumn('users_data', function ($query, $order) {
                    $query->leftJoin('users', 'users.id', '=', 'sub_events.user_id')
                        ->orderBy('users.name', $order);
                })

                ->orderColumn('status', function ($query, $order) {
                    $query->orderBy('status', $order);
                })

                ->rawColumns(['status', 'actions'])
                ->make(true);
        }

        return view('admin.sub-events.index', compact('events'));
    }


    public function create()
    {
        $events = Event::where('status', 'active')->get();
        return view('admin.sub-events.create', compact('events'));
    }

    public function store(Request $request)
    {
        // return $request;

        $request->validate([
            'events_id' => 'required|exists:events,id',
            'title' => 'required|string',
            'description' => 'required',
            'images.*' => 'required',
            'location_url' => 'required|url',
            'location_text' => 'required',
            'from_date' => 'required|date',
            'to_date' => 'required|date',
            'timings' => 'required',
            'status' => 'required|in:approved,rejected'
        ]);


        $data = $request->all();
        $images = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $images[] = $this->uploadImage($image, 'uploads/events');
            }
        }

        $data['images'] = json_encode($images);

        $data['user_id'] = 0;

        // return $data;

        SubEvent::create($data);

        return redirect()->route('sub-events.index')
            ->with('success', 'Sub Event created successfully.');
    }

    public function edit($id)
    {
        $events = Event::where('status', 'active')->get();
        $subEvent = SubEvent::findOrFail($id);
        return view('admin.sub-events.edit', compact('subEvent', 'events'));
    }


    public function update(Request $request, $id)
    {
        // Fetch the existing sub event
        $subEvent = SubEvent::findOrFail($id);

        // Validate inputs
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
        // Prepare updated data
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

        // Get existing images from DB
        $images = json_decode($subEvent->images ?? '[]', true);

        // Handle removed images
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

        // Handle newly uploaded images (append to existing)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $images[] = $this->uploadImage($image, 'uploads/events');
            }
        }

        // Save combined image list
        $data['images'] = json_encode($images);

        // Update the sub event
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

        // Redirect back with success message
        return redirect()->route('sub-events.index')
            ->with('success', 'Sub Event updated successfully.');
    }



    public function destroy(SubEvent $subEvent)
    {
        if ($subEvent->images) {
            $images = json_decode($subEvent->images, true);
            foreach ($images as $image) {
                if (file_exists(public_path($image))) {
                    unlink(public_path($image));
                }
            }
        }

        $subEvent->delete();

        return redirect()->route('admin.sub-events.index')
            ->with('success', 'Sub Event deleted successfully.');
    }
}
