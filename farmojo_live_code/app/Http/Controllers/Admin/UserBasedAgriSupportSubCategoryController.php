<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppUser;
use App\Models\AgriSupportCategory;
use App\Models\AgriSupportSubCategory;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Traits\ImageUploadTrait;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;

class UserBasedAgriSupportSubCategoryController extends Controller
{
    use ImageUploadTrait;

    public function index(Request $request, AppUser $user)
    {
        // Load categories for the filter dropdown (status fixed)
        $categories = AgriSupportCategory::where('status', 'active')->orderBy('priority_order')->get();

        if ($request->ajax()) {
            $query = AgriSupportSubCategory::where('user_id', $user->id)
                        ->with('category', 'users_data')
                        ->orderBy('created_at', 'desc');

            // Filter by category title if provided
            if ($request->filled('category')) {
                $query->whereHas('category', function($q) use ($request) {
                    $q->where('title', $request->category);
                });
            }

            // Filter by status if provided
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('category.title', function($row) {
                    return $row->category->title ?? '—';
                })
                ->editColumn('status', function($row) {
                    if ($row->status === 'approved') {
                        return '<span class="badge badge-success px-3 py-2">Approved</span>';
                    } elseif ($row->status === 'pending') {
                        return '<span class="badge badge-warning px-3 py-2">Pending</span>';
                    } else {
                        return '<span class="badge badge-danger px-3 py-2">Rejected</span>';
                    }
                })
                ->editColumn('created_at', fn($row) => $row->created_at->format('j M Y g:i a'))
                ->addColumn('actions', function($row) use ($user) {
                    return '<a href="'.route('users.agri-support-subcategories.edit', [$user->id, $row->id]).'" class="btn btn-warning btn-sm mx-1" title="Edit"><i class="fas fa-edit"></i></a>';
                })
                ->rawColumns(['status', 'actions'])
                ->filterColumn('title', function($query, $keyword) {
                    $query->where('title', 'like', "%{$keyword}%");
                })
                ->make(true);
        }

        // On normal page load, just send categories and user (empty subcategories, table loads via ajax)
        return view('admin.agrisupport_subcategories.user_index', compact('categories', 'user'));
    }

    public function edit(AppUser $user, $id)
    {
        $categories = AgriSupportCategory::where('status', 'active')->orderBy('priority_order')->get();
        $subcategory = AgriSupportSubCategory::where('id', $id)->where('user_id', $user->id)->firstOrFail();

        return view('admin.agrisupport_subcategories.user_edit', compact('subcategory', 'categories', 'user'));
    }

    public function update(Request $request, AppUser $user, $id)
    {
        $subcategory = AgriSupportSubCategory::where('id', $id)->where('user_id', $user->id)->firstOrFail();

        $request->validate([
            'category_id' => 'required|exists:agri_support_categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $originalStatus = $subcategory->status;

        $data = [
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
        ];

        if ($request->hasFile('image')) {
            $oldPath = public_path($subcategory->image);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }

            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/agrisupport');
        }

        $subcategory->update($data);

        // user notification
        if ($originalStatus !== $request->status && $subcategory->user_id != 0) {
            UserNotification::create([
                'user_id' => $subcategory->user_id,
                'message' => 'Your Agri Support with title "' . $subcategory->title . '" has been ' . $request->status . '.',
            ]);
            
            try {
                $user = AppUser::find($subcategory->user_id);
            
                if ($user && $user->device_token) {
                    $messaging = app('firebase.messaging');
            
                    $notificationTitle = "Agri Support Update";
                    $notificationBody  = "Your Agri Support with title '{$subcategory->title}' has been {$request->status}.";
            
            
                    $notification = Notification::create($notificationTitle, $notificationBody);
            
                    $cloudMessage = CloudMessage::withTarget('token', $user->device_token)
                        ->withNotification($notification) //app close
                        ->withData([
                            'id'       => (string)$subcategory->id,
                            'user_id'  => (string)$subcategory->user_id,
                            'type'     => 'agrisupport_status',
                            'status'   => $request->status,
                            'redirect' => $request->status === 'approved' ? 'home' : 'market_price',
                            'title'    => $notificationTitle, 
                            'message'     => $notificationBody, 
                        ]);      
            
                    // dd($cloudMessage);
                    $messaging->send($cloudMessage);
            
                    Log::info("Push notification sent to user {$subcategory->user_id}");
                }
            } catch (\Throwable $e) {
                Log::error("Push notification failed: " . $e->getMessage());
            }
        }

        return redirect()->route('users.agri-support-subcategories.index', $user->id)
            ->with('success', 'Agri Support Subcategory updated successfully.');
    }
}
