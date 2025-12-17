<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WarehouseCategories;
use App\Models\WarehouseSubCategories;
use App\Models\UserNotification;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use App\Traits\ImageUploadTrait;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;
use App\Models\AppUser;

class WarehouseSubCategoriesController extends Controller
{
    use ImageUploadTrait;

    public function index(Request $request)
    {
        $categories = WarehouseCategories::where('status', 'active')->get();

        if ($request->ajax()) {
            $query = WarehouseSubCategories::select('warehouse_sub_categories.*')
                ->with(['warehousecategory', 'users_data']);

            // Filter by category title
            if ($request->filled('category')) {
                $category = $request->category;
                $query->whereHas('warehousecategory', function ($q) use ($category) {
                    $q->where('title', $category);
                });
            }

            // Filter by status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            return DataTables::eloquent($query)
                ->addIndexColumn()

                ->editColumn('category', function ($row) {
                    return $row->warehousecategory->title ?? '—';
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
                    $editUrl = route('warehouse-sub-categories.edit', $row->id);
                    return '<a href="' . $editUrl . '" class="btn btn-warning btn-sm mx-1" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>';
                })

                // Filter by category title (search)
                ->filterColumn('category', function ($query, $keyword) {
                    $query->whereHas('warehousecategory', function ($q) use ($keyword) {
                        $q->where('title', 'like', "%{$keyword}%");
                    });
                })

                // Filter by added by user name
                ->filterColumn('users_data', function ($query, $keyword) {
                    $query->whereHas('users_data', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })

                // Sorting for category title with join & proper select
                ->orderColumn('category', function ($query, $order) {
                    $query->join('warehouse_categories', 'warehouse_categories.id', '=', 'warehouse_sub_categories.category_id')
                        ->orderBy('warehouse_categories.title', $order)
                        ->select('warehouse_sub_categories.*'); // avoid ambiguous columns
                })

                // Sorting for added by user name with join & proper select
                ->orderColumn('users_data', function ($query, $order) {
                    $query->leftJoin('users', 'users.id', '=', 'warehouse_sub_categories.user_id')
                        ->orderBy('users.name', $order)
                        ->select('warehouse_sub_categories.*'); // avoid ambiguous columns
                })

                // Sorting for status column
                ->orderColumn('status', function ($query, $order) {
                    $query->orderBy('status', $order);
                })

                ->rawColumns(['status', 'actions'])
                ->make(true);
        }

        return view('admin.warehouse_subcategories.index', compact('categories'));
    }


    public function create()
    {
        $categories = WarehouseCategories::where('status', 'active')->get();
        return view('admin.warehouse_subcategories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:warehouse_categories,id',
            'title' => 'required|string',
            'description' => 'required',
            'images.*' => 'required',
            'location_url' => 'required|url',
            'capacity' => 'required',
            'quantity_weight' => 'required',
            'storage_type' => 'required',
            'commidity' => 'required',
            'availability' => 'required',
            'status' => 'required|in:approved,rejected'
        ]);

        $data = $request->all();
        $images = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $images[] = $this->uploadImage($image, 'uploads/warehouse_categories');
            }
        }

        $data['images'] = json_encode($images);

        $data['user_id'] = 0;

        WarehouseSubCategories::create($data);

        return redirect()->route('warehouse-sub-categories.index')
            ->with('success', 'Warehouse Sub Category created successfully.');
    }

    public function edit($id)
    {
        $categories = WarehouseCategories::where('status', 'active')->get();
        $subCategory = WarehouseSubCategories::findOrFail($id);
        return view('admin.warehouse_subcategories.edit', compact('subCategory', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $subCategory = WarehouseSubCategories::findOrFail($id);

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
                $images = array_filter($images, function($img) use ($imgPath) {
                    return $img !== $imgPath;
                });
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

        //user notification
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

        return redirect()->route('warehouse-sub-categories.index')
            ->with('success', 'Warehouse Sub Category updated successfully.');
    }

    public function destroy(WarehouseSubCategories $subCategory)
    {
        if ($subCategory->images) {
            $images = json_decode($subCategory->images, true);
            foreach ($images as $image) {
                if (file_exists(public_path($image))) {
                    @unlink(public_path($image));
                }
            }
        }

        $subCategory->delete();

        return redirect()->route('warehouse-sub-categories.index')
            ->with('success', 'Warehouse Sub Category deleted successfully.');
    }

}
