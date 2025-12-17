<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppUser;
use App\Models\AgriGuideVideo;
use App\Models\AgriGuideCategory;
use App\Models\UserNotification;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;

class UserBasedAgriGuideVideoController extends Controller
{
    
    public function index(AppUser $user, Request $request)
    {
        if ($request->ajax()) {
            $query = AgriGuideVideo::where('user_id', $user->id)
                ->with(['category', 'users_data'])
                ->select('agri_guide_videos.*'); // Avoid ambiguous columns

            // Category filter
            if ($request->category) {
                $query->whereHas('category', function($q) use ($request) {
                    $q->where('title', $request->category);
                });
            }

            // Status filter
            if ($request->status) {
                $query->where('status', $request->status);
            }

            if ($search = $request->get('search')['value']) {
                $query->where('title', 'like', "%{$search}%");
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('category', fn($row) => $row->category->title ?? '—')
                ->editColumn('video_link', function ($row) {
                    if ($row->video_link) {
                        return '<a href="'.$row->video_link.'" target="_blank" class="btn btn-sm btn-info">
                                    <i class="fas fa-video"></i> Watch
                                </a>';
                    }
                    return '<span class="badge badge-secondary">No Link</span>';
                })
                ->editColumn('status', function ($row) {
                    return match($row->status) {
                        'approved' => '<span class="badge badge-success px-3 py-2">Approved</span>',
                        'pending' => '<span class="badge badge-warning px-3 py-2">Pending</span>',
                        default => '<span class="badge badge-danger px-3 py-2">Rejected</span>',
                    };
                })
                ->editColumn('created_at', fn($row) => $row->created_at->format('j M Y g:i a'))
                ->addColumn('actions', function ($row) use ($user) {
                    return '<a href="'.route('users.agriguide-videos.edit', [$user->id, $row->id]).'"
                            class="btn btn-warning btn-sm mx-1" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>';
                })
                ->rawColumns(['video_link', 'status', 'actions'])
                ->make(true);
        }

        $categories = AgriGuideCategory::where('status', 'active')->orderBy('priority_order')->get();
        return view('admin.agriguide_videos.user_index', compact('categories', 'user'));
    }

    
    public function edit(AppUser $user, AgriGuideVideo $agriguide_video)
    {
        if ($agriguide_video->user_id != $user->id) {
            abort(404);
        }
        $categories = AgriGuideCategory::where('status', 'active')->orderBy('priority_order')->get();
        return view('admin.agriguide_videos.user_edit', compact('agriguide_video', 'categories', 'user'));
    }

    
    public function update(Request $request, AppUser $user, AgriGuideVideo $agriguide_video)
    {
        if ($agriguide_video->user_id != $user->id) {
            abort(404);
        }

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
                    
                    $notificationTitle = "AgriGuide Update";
                    $notificationBody  = "Your AgriGuide Video with title '{$agriguide_video->title}' has been {$request->status}.";
            
            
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

        return redirect()->route('users.agriguide-videos.index', $user->id)->with('success', 'Video updated successfully');
    }
}