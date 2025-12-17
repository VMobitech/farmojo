<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OthersModule;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Traits\ImageUploadTrait;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;
use App\Models\AppUser;

class OthersModuleController extends Controller
{
    use ImageUploadTrait;

    
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = OthersModule::with('users_data');  // eager load relationship

            // Filter status if sent
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->editColumn('image', function ($row) {
                    if ($row->image) {
                        return '<img src="' . asset($row->image) . '" alt="Image" class="img-thumbnail" style="max-width: 70px; max-height: 50px;">';
                    }
                    return '<span class="badge badge-secondary">No Image</span>';
                })
                ->editColumn('status', function ($row) {
                    return match (strtolower($row->status)) {
                        'approved' => '<span class="badge badge-success px-3 py-2">Approved</span>',
                        'pending' => '<span class="badge badge-warning px-3 py-2">Pending</span>',
                        default => '<span class="badge badge-danger px-3 py-2">Rejected</span>',
                    };
                })
                ->editColumn('users_data', function ($row) {
                    if (empty($row->user_id) || $row->user_id == 0) {
                        return 'Admin';
                    }
                    return $row->users_data->name ?? 'Unknown User';
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->format('j M Y g:i a');
                })
                ->addColumn('actions', function ($row) {
                    return '<a href="' . route('others-module.edit', $row->id) . '" class="btn btn-warning btn-sm mx-1" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>';
                })
                ->rawColumns(['image', 'status', 'actions'])
                ->filterColumn('users_data', function ($query, $keyword) {
                    // Filter on related user name
                    $query->whereHas('users_data', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })
                ->orderColumn('users_data', function ($query, $order) {
                    // Sort by related user name
                    $query->join('users', 'users.id', '=', 'others_module.user_id')
                        ->orderBy('users.name', $order);
                })
                ->make(true);
        }

        return view('admin.others_module.index');
    }


    public function create()
    {
        return view('admin.others_module.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'links' => 'nullable|string',
            'status' => 'required|in:approved,rejected'
        ]);

        $imagePath = $this->uploadImage($request->file('image'), 'uploads/others_module');

        OthersModule::create([
            'user_id' => '0',
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath,
            'links' => $request->links,
            'status' => $request->status
        ]);

        return redirect()->route('others-module.index')->with('success', 'Others Module created successfully');
    }

    public function edit(OthersModule $others_module)
    {
        return view('admin.others_module.edit', compact('others_module'));
    }

    public function update(Request $request, OthersModule $others_module)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'links' => 'nullable|string',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $originalStatus = $others_module->status;

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'links' => $request->links,
            'status' => $request->status,
        ];

        if ($request->hasFile('image')) {
            $oldPath = public_path($others_module->image);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }

            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/others_module');
        }

        $others_module->update($data);

        //user notification
        if ($originalStatus !== $request->status && $others_module->user_id != 0) {
            UserNotification::create([
                'user_id' => $others_module->user_id,
                'message' => 'Your Others Module with title "' . $others_module->title . '" has been ' . $request->status . '.',
            ]);
            
            try {
                $user = AppUser::find($others_module->user_id);

                if ($user && $user->device_token) {
                    $messaging = app('firebase.messaging');

                    $notificationTitle = "Others Module Update";
                    $notificationBody  = "Your Others Module with title '{$others_module->title}' has been {$request->status}.";
            
            
                    $notification = Notification::create($notificationTitle, $notificationBody);
            
                    $cloudMessage = CloudMessage::withTarget('token', $user->device_token)
                        ->withNotification($notification) //app close
                        ->withData([
                            'id'       => (string)$others_module->id,
                            'user_id'  => (string)$others_module->user_id,
                            'type'     => 'others_status',
                            'status'   => $request->status,
                            'redirect' => $request->status === 'approved' ? 'home' : 'market_price',
                            'title'    => $notificationTitle, 
                            'message'     => $notificationBody, 
                        ]);      
            
                    // dd($cloudMessage);
                    $messaging->send($cloudMessage);
            
                    Log::info("Push notification sent to user {$others_module->user_id}");
                }
            } catch (\Throwable $e) {
                Log::error("Push notification failed: " . $e->getMessage());
            }
        }

        return redirect()->route('others-module.index')->with('success', 'Others Module updated successfully');
    }

    public function destroy(OthersModule $others_module)
    {
        if ($others_module->image) {
            $filePath = public_path($others_module->image);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $others_module->delete();

        return redirect()->route('others-module.index')->with('success', 'Others Module deleted successfully');
    }
}
