<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppUser;
use App\Models\WarehouseCategories;
use App\Models\WarehouseSubCategories;
use App\Models\UserNotification;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use App\Traits\ImageUploadTrait;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;

class UserBasedWarehouseSubCategoryController extends Controller
{
    use ImageUploadTrait;

    public function index(Request $request, AppUser $user)
    {
        $categories = WarehouseCategories::where('status', 'active')->get();

        if ($request->ajax()) {
            $query = WarehouseSubCategories::where('user_id', $user->id)
                        ->with('warehousecategory', 'users_data')
                        ->orderBy('created_at', 'desc');

            if ($request->filled('category')) {
                $query->whereHas('warehousecategory', function ($q) use ($request) {
                    $q->where('title', $request->category);
                });
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('warehousecategory.title', fn($row) => $row->warehousecategory->title ?? '')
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
                    return '<a href="' . route('users.warehouse-subcategories.edit', [$user->id, $row->id]) . '" class="btn btn-warning btn-sm mx-1" title="Edit"><i class="fas fa-edit"></i></a>';
                })
                ->rawColumns(['status', 'actions'])
                ->filterColumn('title', function ($query, $keyword) {
                    $query->where('title', 'like', "%{$keyword}%");
                })
                ->make(true);
        }

        return view('admin.warehouse_subcategories.user_index', compact('categories', 'user'));
    }

    public function edit(AppUser $user, $id)
    {
        $subCategory = WarehouseSubCategories::where('id', $id)->where('user_id', $user->id)->firstOrFail();
        $categories = WarehouseCategories::where('status', 'active')->get();

        return view('admin.warehouse_subcategories.user_edit', compact('subCategory', 'categories', 'user'));
    }

    public function update(Request $request, AppUser $user, $id)
    {
        $subCategory = WarehouseSubCategories::where('id', $id)->where('user_id', $user->id)->firstOrFail();

        $request->validate([
            'category_id' => 'required|exists:warehouse_categories,id',
            'title' => 'required|string',
            'description' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'location_url' => 'nullable|url',
            'capacity' => 'required',
            'quantity_weight' => 'required',
            'storage_type' => 'required',
            'commidity' => 'required',
            'availability' => 'required',
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $originalStatus = $subCategory->status;

        $data = [
            'category_id'    => $request->input('category_id'),
            'title'          => $request->input('title'),
            'description'    => $request->input('description'),
            'location_url'   => $request->input('location_url'),
            'capacity'       => $request->input('capacity'),
            'quantity_weight'=> $request->input('quantity_weight'),
            'storage_type'   => $request->input('storage_type'),
            'commidity'      => $request->input('commidity'),
            'availability'   => $request->input('availability'),
            'status'         => $request->input('status'),
        ];

        $images = json_decode($subCategory->images ?? '[]', true);

        // Handle removed images
        if ($request->has('removed_images')) {
            foreach ($request->removed_images as $imgPath) {
                $fullPath = public_path($imgPath);
                if (file_exists($fullPath)) {
                    @unlink($fullPath);
                }
                $images = array_filter($images, fn($img) => $img !== $imgPath);
            }
            $images = array_values($images);
        }

        // Handle new image uploads (append to existing)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $images[] = $this->uploadImage($image, 'uploads/warehouse_categories');
            }
        }

        $data['images'] = json_encode($images);

        $subCategory->update($data);

        // user notification
        if ($originalStatus !== $request->status && $subCategory->user_id != 0) {
            UserNotification::create([
                'user_id' => $subCategory->user_id,
                'message' => 'Your Warehouse with title "' . $subCategory->title . '" has been ' . $request->status . '.',
            ]);
            
            try {
                $user = AppUser::find($subCategory->user_id);
            
                if ($user && $user->device_token) {
                    $messaging = app('firebase.messaging');
            
                    $notificationTitle = "Warehouse Update";
                    $notificationBody  = "Your Warehouse with title '{$subCategory->title}' has been {$request->status}.";
            
            
                    $notification = Notification::create($notificationTitle, $notificationBody);
            
                    $cloudMessage = CloudMessage::withTarget('token', $user->device_token)
                        ->withNotification($notification) //app close
                        ->withData([
                            'id'       => (string)$subCategory->id,
                            'user_id'  => (string)$subCategory->user_id,
                            'type'     => 'warehouse_status',
                            'status'   => $request->status,
                            'redirect' => $request->status === 'approved' ? 'home' : 'market_price',
                            'title'    => $notificationTitle, 
                            'message'     => $notificationBody, 
                        ]);      
            
                    // dd($cloudMessage);
                    $messaging->send($cloudMessage);
            
                    Log::info("Push notification sent to user {$subCategory->user_id}");
                }
            } catch (\Throwable $e) {
                Log::error("Push notification failed: " . $e->getMessage());
            }
        }

        return redirect()->route('users.warehouse-subcategories.index', $user->id)
            ->with('success', 'Warehouse Sub Category updated successfully.');
    }
}
