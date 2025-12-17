<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgriGuideVideo;
use App\Models\AgriGuideCategory;
use App\Models\UserNotification;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;
use App\Models\AppUser;

class AgriGuideVideoController extends Controller
{
    
    public function index(Request $request)
    {
        $categories = AgriGuideCategory::where('status', 'active')
            ->orderBy('priority_order')
            ->get();

        if ($request->ajax()) {
            

            $data = AgriGuideVideo::with(['category', 'users_data'])
            ->leftJoin('agri_guide_categories', 'agri_guide_categories.id', '=', 'agri_guide_videos.category_id')
            ->leftJoin('users', 'users.id', '=', 'agri_guide_videos.user_id')
            ->select('agri_guide_videos.*', 'agri_guide_categories.title as category_title', 'users.name as user_name');

            // Category filter
            if ($request->category) {
                $data->whereHas('category', function ($q) use ($request) {
                    $q->where('title', $request->category);
                });
            }

            // Status filter
            if ($request->status) {
                $data->where('status', $request->status);
            }

            return DataTables::eloquent($data)
                ->addIndexColumn()
                ->editColumn('category', fn($row) => $row->category->title ?? '—')
                ->editColumn('video_link', function ($row) {
                    if ($row->video_link) {
                        return '<a href="' . $row->video_link . '" target="_blank" class="btn btn-sm btn-info">
                                    <i class="fas fa-video"></i> Watch Video
                                </a>';
                    }
                    return '<span class="badge badge-secondary">No Video</span>';
                })
                ->editColumn('status', function ($row) {
                    return match ($row->status) {
                        'approved' => '<span class="badge badge-success px-3 py-2">Approved</span>',
                        'pending' => '<span class="badge badge-warning px-3 py-2">Pending</span>',
                        default => '<span class="badge badge-danger px-3 py-2">Rejected</span>',
                    };
                })
                ->editColumn('users_data', fn($row) => $row->users_data->name ?? 'Admin')
                ->editColumn('created_at', fn($row) => $row->created_at->format('j M Y g:i a'))
                ->addColumn('actions', function ($row) {
                    return '<a href="' . route('agriguide-videos.edit', $row->id) . '" class="btn btn-warning btn-sm mx-1" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>';
                })
                ->rawColumns(['video_link', 'status', 'actions'])
                ->order(function ($query) use ($request) {
                    if ($request->has('order')) {
                        $order = $request->order[0];
                        $columns = [
                            'DT_RowIndex', // index
                            'category_title',
                            'title',
                            'video_link',
                            'status',
                            'user_name',
                            'created_at',
                            'actions'
                        ];
                        $columnName = $columns[$order['column']] ?? 'created_at';
                        if (in_array($columnName, ['video_link', 'actions', 'DT_RowIndex'])) {
                            $columnName = 'created_at';
                        }
                        $query->orderBy($columnName, $order['dir']);
                    }
                })
                ->make(true);
        }

        return view('admin.agriguide_videos.index', compact('categories'));
    }

    public function create()
    {
        $categories = AgriGuideCategory::where('status', 'active')->orderBy('priority_order')->get();
        return view('admin.agriguide_videos.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:agri_guide_categories,id',
            'title' => 'required|string|max:255',
            'video_link' => 'required|url',
            'status' => 'required|in:approved,rejected'
        ]);

        AgriGuideVideo::create([
            'user_id' => '0',
            'category_id' => $request->category_id,
            'title' => $request->title,
            'video_link' => $request->video_link,
            'status' => $request->status,
        ]);

        return redirect()->route('agriguide-videos.index')->with('success', 'Video added successfully');
    }

    public function edit(AgriGuideVideo $agriguide_video)
    {
        $categories = AgriGuideCategory::where('status', 'active')->orderBy('priority_order')->get();
        return view('admin.agriguide_videos.edit', compact('agriguide_video', 'categories'));
    }

    public function update(Request $request, AgriGuideVideo $agriguide_video)
    {
        $request->validate([
            'category_id' => 'required|exists:agri_guide_categories,id',
            'title' => 'required|string|max:255',
            'video_link' => 'required|url',
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $originalStatus = $agriguide_video->status;

        $agriguide_video->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'video_link' => $request->video_link,
            'status' => $request->status,
        ]);

        //user notification
        if ($originalStatus !== $request->status && $agriguide_video->user_id != 0) {
            UserNotification::create([
                'user_id' => $agriguide_video->user_id,
                'message' => 'Your Agriguide Video with title "' . $agriguide_video->title . '" has been ' . $request->status . '.',
            ]);
            
            try {
                $user = AppUser::find($agriguide_video->user_id);
            
                if ($user && $user->device_token) {
                    $messaging = app('firebase.messaging');
                    
                    $categoryTitle = AgriGuideCategory::where('id', $agriguide_video->category_id)->value('title');
            
                    $notificationTitle = "Agri Guide Update";
                    $notificationBody  = "Your Agri Guide Video with title '{$agriguide_video->title}' has been {$request->status}.";
            
            
                    $notification = Notification::create($notificationTitle, $notificationBody);
            
                    $cloudMessage = CloudMessage::withTarget('token', $user->device_token)
                        ->withNotification($notification) //app close
                        ->withData([
                            'category_id' => (string) $agriguide_video->category_id,
                            'category_title' => $categoryTitle ?? '',
                            'id'       => (string)$agriguide_video->id,
                            'user_id'  => (string)$agriguide_video->user_id,
                            'type'     => 'agriguide_video_status',
                            'status'   => $request->status,
                            'redirect' => $request->status === 'approved' ? 'home' : 'market_price',
                            'title'    => $notificationTitle, 
                            'message'     => $notificationBody, 
                        ]);      
            
                    // dd($cloudMessage);
                    $messaging->send($cloudMessage);
            
                    Log::info("Push notification sent to user {$agriguide_video->user_id}");
                }
            } catch (\Throwable $e) {
                Log::error("Push notification failed: " . $e->getMessage());
            }
        }

        return redirect()->route('agriguide-videos.index')->with('success', 'Video updated successfully');
    }

    public function destroy(AgriGuideVideo $agriguide_video)
    {
        $agriguide_video->delete();
        return redirect()->route('agriguide-videos.index')->with('success', 'Video deleted successfully');
    }
}
