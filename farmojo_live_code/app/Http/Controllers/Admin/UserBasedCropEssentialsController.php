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

class UserBasedCropEssentialsController extends Controller
{
    use ImageUploadTrait;

   
    public function index(Request $request, AppUser $user)
    {
        if ($request->ajax()) {
            $query = CropEssential::where('user_id', $user->id);

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('image', function($row) {
                    return $row->image
                        ? '<img src="' . asset($row->image) . '" alt="' . e($row->brand_name) . '" class="img-thumbnail" style="max-width: 50px;">'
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
                    $editUrl = route('users.crop-essentials.edit', [$user->id, $row->id]);
                    return '<a href="' . $editUrl . '" class="btn btn-warning btn-sm mx-1" title="Edit"><i class="fas fa-edit"></i></a>';
                })
                ->rawColumns(['image', 'status', 'actions'])
                ->make(true);
        }

        // Non-AJAX request, return view with all crop essentials
        $crop_essentials = CropEssential::where('user_id', $user->id)->with('users_data')->latest()->get();

        return view('admin.crop_essentials.user_index', compact('crop_essentials', 'user'));
    }

    
    public function edit(AppUser $user, CropEssential $crop_essential)
    {
       
        if ($crop_essential->user_id != $user->id) {
            abort(404);
        }
        return view('admin.crop_essentials.user_edit', compact('crop_essential', 'user'));
    }

    
    public function update(Request $request, AppUser $user, CropEssential $crop_essential)
    {
        if ($crop_essential->user_id != $user->id) {
            abort(404);
        }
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

        return redirect()->route('users.crop-essentials.index', $user->id)->with('success', 'Crop Essential updated successfully');
    }
} 