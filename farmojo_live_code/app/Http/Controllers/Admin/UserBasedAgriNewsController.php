<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppUser;
use App\Models\AgriNews;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Traits\ImageUploadTrait;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;

class UserBasedAgriNewsController extends Controller
{
    use ImageUploadTrait;

    
    public function index(Request $request, AppUser $user)
    {
        if ($request->ajax()) {
            
            
            $query = AgriNews::where('user_id', $user->id);

            if ($request->filled('status')) {
                $query->where('status', strtolower($request->status));
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('image', function($row) {
                    return $row->image
                        ? '<img src="' . asset($row->image) . '" alt="Image" class="img-thumbnail" style="max-width: 70px;">'
                        : '<span class="badge badge-secondary">No Image</span>';
                })
                ->editColumn('status', function($row) {
                    $status = strtolower($row->status);
                    if ($status === 'approved') return '<span class="badge badge-success px-3 py-2">Approved</span>';
                    if ($status === 'pending') return '<span class="badge badge-warning px-3 py-2">Pending</span>';
                    return '<span class="badge badge-danger px-3 py-2">Rejected</span>';
                })
                ->editColumn('created_at', fn($row) => $row->created_at->format('j M Y g:i a'))
                ->addColumn('actions', function($row) use ($user) {
                    $editUrl = route('users.agri-news.edit', [$user->id, $row->id]);
                    return '<a href="' . $editUrl . '" class="btn btn-warning btn-sm mx-1" title="Edit"><i class="fas fa-edit"></i></a>';
                })
                ->rawColumns(['image', 'status', 'actions'])
                ->make(true);
        }

        // For non-AJAX (first load) send the view with all (optional - could be empty)
        $agrinews = AgriNews::where('user_id', $user->id)->with('users_data')->latest()->get();

        return view('admin.agri_news.user_index', compact('agrinews', 'user'));
    }

    
    public function edit(AppUser $user, AgriNews $agri_news)
    {
        if ($agri_news->user_id != $user->id) {
            abort(404);
        }
        return view('admin.agri_news.user_edit', compact('agri_news', 'user'));
    }

    
    public function update(Request $request, AppUser $user, AgriNews $agri_news)
    {
        if ($agri_news->user_id != $user->id) {
            abort(404);
        }

        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'links' => 'nullable|string',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $originalStatus = $agri_news->status;

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'links' => $request->links,
            'status' => $request->status,
        ];

        if ($request->hasFile('image')) {
            if ($agri_news->image) {
                $oldPath = public_path($agri_news->image);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/agrinews');
        }

        $agri_news->update($data);

        if ($originalStatus !== $request->status && $agri_news->user_id != 0) {
            UserNotification::create([
                'user_id' => $agri_news->user_id,
                'message' => 'Your Agri News with title "' . $agri_news->title . '" has been ' . $request->status . '.',
            ]);
            
            try {
                $user = AppUser::find($agri_news->user_id);
            
                if ($user && $user->device_token) {
                    $messaging = app('firebase.messaging');
            
                    $notificationTitle = "Agri News Update";
                    $notificationBody  = "Your Agri News with title '{$agri_news->title}' has been {$request->status}.";
            
            
                    $notification = Notification::create($notificationTitle, $notificationBody);
            
                    $cloudMessage = CloudMessage::withTarget('token', $user->device_token)
                        ->withNotification($notification) //app close
                        ->withData([
                            'id'       => (string)$agri_news->id,
                            'user_id'  => (string)$agri_news->user_id,
                            'type'     => 'agrinews_status',
                            'status'   => $request->status,
                            'redirect' => $request->status === 'approved' ? 'home' : 'market_price',
                            'title'    => $notificationTitle, 
                            'message'     => $notificationBody, 
                        ]);      
            
                    // dd($cloudMessage);
                    $messaging->send($cloudMessage);
            
                    Log::info("Push notification sent to user {$agri_news->user_id}");
                }
            } catch (\Throwable $e) {
                Log::error("Push notification failed: " . $e->getMessage());
            }
        }

        return redirect()->route('users.agri-news.index', $user->id)->with('success', 'Agri News updated successfully');
    }
} 