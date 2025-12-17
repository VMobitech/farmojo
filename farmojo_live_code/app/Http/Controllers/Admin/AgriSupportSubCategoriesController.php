<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgriSupportSubCategory;
use App\Models\AgriSupportCategory;
use App\Models\UserNotification;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use App\Traits\ImageUploadTrait;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;
use App\Models\AppUser;

class AgriSupportSubCategoriesController extends Controller
{
    use ImageUploadTrait;

    public function index(Request $request)
    {
        $categories = AgriSupportCategory::where('status', 'active')
            ->orderBy('priority_order')
            ->get();

        if ($request->ajax()) {
            $query = AgriSupportSubCategory::query()
                ->select('agri_support_sub_categories.*')
                ->with(['category', 'users_data']);

            // Filter status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // Filter category by title
            if ($request->filled('category')) {
                $query->whereHas('category', function ($q) use ($request) {
                    $q->where('title', $request->category);
                });
            }

            return DataTables::eloquent($query)
                ->addIndexColumn()

                ->editColumn('category', function ($row) {
                    return $row->category->title ?? '—';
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
                    return '<a href="' . route('agri-support-subcategories.edit', $row->id) . '" class="btn btn-warning btn-sm mx-1" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>';
                })

                // FILTERING for category title
                ->filterColumn('category', function ($query, $keyword) {
                    $query->whereHas('category', function ($q) use ($keyword) {
                        $q->where('title', 'like', "%{$keyword}%");
                    });
                })

                // FILTERING for user name (added by)
                ->filterColumn('users_data', function ($query, $keyword) {
                    $query->whereHas('users_data', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })

                // SORTING for category (joins agri_support_categories table)
                ->orderColumn('category', function ($query, $order) {
                    $query->join('agri_support_categories', 'agri_support_categories.id', '=', 'agri_support_sub_categories.category_id')
                        ->orderBy('agri_support_categories.title', $order);
                })

                // SORTING for added by user (joins users table)
                ->orderColumn('users_data', function ($query, $order) {
                    $query->leftJoin('users', 'users.id', '=', 'agri_support_sub_categories.user_id')
                        ->orderBy('users.name', $order);
                })

                // SORTING for status (since it's a simple string column, just order by status)
                ->orderColumn('status', function ($query, $order) {
                    $query->orderBy('status', $order);
                })

                ->rawColumns(['status', 'actions'])
                ->make(true);
        }

        return view('admin.agrisupport_subcategories.index', compact('categories'));
    }

    public function create()
    {
        $categories = AgriSupportCategory::where('status', 'active')->orderBy('priority_order')->get();
        return view('admin.agrisupport_subcategories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:agri_support_categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:approved,rejected'
        ]);

        $imagePath = $this->uploadImage($request->file('image'), 'uploads/agrisupport');

        AgriSupportSubCategory::create([
            'user_id' => '0',
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath,
            'status' => $request->status
        ]);

        return redirect()->route('agri-support-subcategories.index')->with('success', 'Subcategory created successfully');
    }

    public function edit(AgriSupportSubCategory $agri_support_subcategory)
    {
        $categories = AgriSupportCategory::where('status', 'active')->orderBy('priority_order')->get();
        return view('admin.agrisupport_subcategories.edit', compact('agri_support_subcategory', 'categories'));
    }

    public function update(Request $request, AgriSupportSubCategory $agri_support_subcategory)
    {
        $request->validate([
            'category_id' => 'required|exists:agri_support_categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $originalStatus = $agri_support_subcategory->status;

        $data = [
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
        ];

        if ($request->hasFile('image')) {
            $oldPath = public_path($agri_support_subcategory->image);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }

            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/agrisupport');
        }

        $agri_support_subcategory->update($data);
        
        //user notification   
        if ($originalStatus !== $request->status && $agri_support_subcategory->user_id != 0) {
            UserNotification::create([
                'user_id' => $agri_support_subcategory->user_id,
                'message' => 'Your Agri Support with title "' . $agri_support_subcategory->title . '" has been ' . $request->status . '.',
            ]);
            
            try {
                $user = AppUser::find($agri_support_subcategory->user_id);
            
                if ($user && $user->device_token) {
                    $messaging = app('firebase.messaging');
            
                    $notificationTitle = "Agri Support Update";
                    $notificationBody  = "Your Agri Support with title '{$agri_support_subcategory->title}' has been {$request->status}.";
            
            
                    $notification = Notification::create($notificationTitle, $notificationBody);
            
                    $cloudMessage = CloudMessage::withTarget('token', $user->device_token)
                        ->withNotification($notification) //app close
                        ->withData([
                            'id'       => (string)$agri_support_subcategory->id,
                            'user_id'  => (string)$agri_support_subcategory->user_id,
                            'type'     => 'agrisupport_status',
                            'status'   => $request->status,
                            'redirect' => $request->status === 'approved' ? 'home' : 'market_price',
                            'title'    => $notificationTitle, 
                            'message'     => $notificationBody, 
                        ]);      
            
                    // dd($cloudMessage);
                    $messaging->send($cloudMessage);
            
                    Log::info("Push notification sent to user {$agri_support_subcategory->user_id}");
                }
            } catch (\Throwable $e) {
                Log::error("Push notification failed: " . $e->getMessage());
            }
        }

        return redirect()->route('agri-support-subcategories.index')->with('success', 'Subcategory updated successfully');
    }

    public function destroy(AgriSupportSubCategory $agri_support_subcategory)
    {
        if ($agri_support_subcategory->image) {
            $filePath = public_path($agri_support_subcategory->image);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $agri_support_subcategory->delete();

        return redirect()->route('agri-support-subcategories.index')->with('success', 'Subcategory deleted successfully');
    }
}
