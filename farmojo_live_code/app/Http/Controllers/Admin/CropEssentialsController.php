<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppUser;
use App\Models\CropEssential;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use App\Traits\ImageUploadTrait;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;

class CropEssentialsController extends Controller
{
    use ImageUploadTrait;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = CropEssential::with('users_data');  // eager load relationship

            // Filter status if sent
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->editColumn('image', function ($row) {
                    if ($row->image) {
                        return '<img src="' . asset($row->image) . '" alt="Image" class="img-thumbnail" style="max-width: 50px;">';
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
                    return '<a href="' . route('crop-essentials.edit', $row->id) . '" class="btn btn-warning btn-sm mx-1" title="Edit">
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
                    $query->join('users', 'users.id', '=', 'crop_essentials.user_id')
                        ->orderBy('users.name', $order);
                })
                ->make(true);
        }

        return view('admin.crop_essentials.index');
    }


    public function create()
    {
        return view('admin.crop_essentials.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand_name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'brand_link' => 'required',
            'status' => 'required|in:approved,rejected'
        ]);

        CropEssential::create([
            'user_id' => '0',
            'brand_name' => $request->brand_name,
            'image' => $this->uploadImage($request->file('image'), 'uploads/crop_essentials'),
            'brand_link' => $request->brand_link,
            'status' => $request->status
        ]);

        return redirect()->route('crop-essentials.index')->with('success', 'Crop Essential created successfully');
    }

    public function edit(CropEssential $crop_essential)
    {
        return view('admin.crop_essentials.edit', compact('crop_essential'));
    }

    public function update(Request $request, CropEssential $crop_essential)
    {
        $request->validate([
            'brand_name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'brand_link' => 'required',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $originalStatus = $crop_essential->status;

        $data = [
            'brand_name' => $request->brand_name,
            'brand_link' => $request->brand_link,
            'status' => $request->status,
        ];

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($crop_essential->image) {
                Storage::disk('public')->delete($crop_essential->image);
            }
            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/crop_essentials');
        }

        $crop_essential->update($data);

        //user notification
        if ($originalStatus !== $request->status && $crop_essential->user_id != 0) {
            UserNotification::create([
                'user_id' => $crop_essential->user_id,
                'message' => 'Your Crop Essential with Brand "' . $crop_essential->brand_name . '" has been ' . $request->status . '.',
            ]);
            
            try {
                $user = AppUser::find($crop_essential->user_id);
            
                if ($user && $user->device_token) {
                    $messaging = app('firebase.messaging');
            
                    $notificationTitle = "Crop Essentials Update";
                    $notificationBody  = "Your Crop Essentials with title '{$crop_essential->brand_name}' has been {$request->status}.";
            
            
                    $notification = Notification::create($notificationTitle, $notificationBody);
            
                    $cloudMessage = CloudMessage::withTarget('token', $user->device_token)
                        ->withNotification($notification) //app close
                        ->withData([
                            'id'       => (string)$crop_essential->id,
                            'user_id'  => (string)$crop_essential->user_id,
                            'type'     => 'crop_essentials_status',
                            'status'   => $request->status,
                            'redirect' => $request->status === 'approved' ? 'home' : 'market_price',
                            'title'    => $notificationTitle, 
                            'message'     => $notificationBody, 
                        ]);      
            
                    // dd($cloudMessage);
                    $messaging->send($cloudMessage);
            
                    Log::info("Push notification sent to user {$crop_essential->user_id}");
                }
            } catch (\Throwable $e) {
                Log::error("Push notification failed: " . $e->getMessage());
            }
        }

        return redirect()->route('crop-essentials.index')->with('success', 'Crop Essential updated successfully');
    }

    public function destroy(CropEssential $crop_essential)
    {
        Storage::disk('public')->delete($crop_essential->image);
        $crop_essential->delete();
        return redirect()->route('crop-essentials.index')->with('success', 'Crop Essential deleted successfully');
    }
}
