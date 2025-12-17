<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\ImageUploadTrait;
use Yajra\DataTables\Facades\DataTables;
use App\Models\AppUser;
use App\Models\{TradehubCategories, TradehubSubCategories, TradehubInnerCategories, TradehubInnerSubCategories, UserNotification};
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;

class UserBasedTradehubInnerSubCategoryController extends Controller
{
    use ImageUploadTrait;

    public function index(Request $request, AppUser $user)
    {
        // print_r($user->id);die;
        // For filter dropdowns in the view
        $categories = TradehubCategories::latest()->get();
        $subcategories = TradehubSubCategories::latest()->get();
        $innercategories = TradehubInnerCategories::latest()->get();

        // Server-side DataTables request
        if ($request->ajax()) {
            $query = TradehubInnerSubCategories::where('user_id', $user->id)
                ->with(['Tradecat', 'Tradesub', 'Tradeinnersub', 'users_data'])
                ->select('tradehub_inner_sub_categories.*');

            
            // Category filter
            if ($request->filled('tradehub_cat_id')) {
                $query->where('tradehub_cat_id', $request->tradehub_cat_id);
            }

            // Subcategory filter
            if ($request->filled('tradehub_subcat_id')) {
                $query->where('tradehub_subcat_id', $request->tradehub_subcat_id);
            }

            // Inner category filter
            if ($request->filled('tradehub_inner_cat_id')) {
                $query->where('tradehub_inner_cat_id', $request->tradehub_inner_cat_id);
            }

            if ($request->filled('status')) {
                $query->where('status', strtolower($request->status));
            }  

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->editColumn('Tradeinnersub.name', fn($row) => $row->Tradeinnersub->name ?? '—')
                ->editColumn('status', function ($row) {
                    return match ($row->status) {
                        'approved' => '<span class="badge badge-success px-3 py-2">Approved</span>',
                        'pending'  => '<span class="badge badge-warning px-3 py-2">Pending</span>',
                        default    => '<span class="badge badge-danger px-3 py-2">Rejected</span>',
                    };
                })
                ->editColumn('name', fn($row) => $row->name ?? '—') // This is the "Name" column in your table
                ->editColumn('created_at', fn($row) => $row->created_at->format('j M Y g:i a'))
                ->addColumn('actions', function ($row) use ($user) {
                    return '<a href="' . route('users.tradehub-innersubcategories.edit', [$user->id, $row->id]) . '" 
                                class="btn btn-warning btn-sm mx-1" title="Edit">
                                <i class="fas fa-edit"></i>  
                            </a>';
                })
                ->rawColumns(['status', 'actions'])
                ->filterColumn('name', function ($query, $keyword) {
                    $query->where('name', 'like', "%{$keyword}%");
                })
                ->make(true);
        }

        // Render the page for normal GET
        return view('admin.tradehub_innersubcategories.user_index', compact(
            'categories', 'subcategories', 'innercategories', 'user'
        ));
    }

    public function getTradesubcat($tradehub_cat_id)
    {
        $subcategories = TradehubSubCategories::where('tradehub_cat_id', $tradehub_cat_id)->where('status', 'active')->get();
        return response()->json($subcategories);
    }

    public function getTradeinnercat($tradehub_subcat_id)
    {
        $innercategories = TradehubInnerCategories::where('tradehub_subcat_id', $tradehub_subcat_id)->where('status', 'active')->get();
        return response()->json($innercategories);
    }
    
    public function edit(AppUser $user, $id)
    {
        $innersubcategory = TradehubInnerSubCategories::where('user_id', $user->id)->findOrFail($id);
        $categories = TradehubCategories::where('status', 'active')->get();
        $subcategories = TradehubSubCategories::where('status', 'active')
            ->where('tradehub_cat_id', $innersubcategory->tradehub_cat_id)
            ->get();
        $innercategories = TradehubInnerCategories::where('status', 'active')
            ->where('tradehub_subcat_id', $innersubcategory->tradehub_subcat_id)
            ->get();

        return view('admin.tradehub_innersubcategories.user_edit', compact('innersubcategory', 'categories', 'subcategories', 'innercategories', 'user'));
    }

    public function update(Request $request, AppUser $user, $id)
    {
        $innersubcategory = TradehubInnerSubCategories::where('user_id', $user->id)->findOrFail($id);

        $request->validate([
            'tradehub_cat_id' => 'required|exists:tradehub_categories,id',
            'tradehub_subcat_id' => 'required|exists:tradehub_sub_categories,id',
            'tradehub_inner_cat_id' => 'required|exists:tradehub_inner_categories,id',
            'name' => 'required|string|max:255',
            'status' => 'required|in:pending,approved,rejected',
            'images' => 'nullable',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'required',
            'price' => 'required',
            'quantity_available' => 'required',
            'quantity_available' => 'required',
            'location_url' => 'required',
            'location_text' => 'required',
        ]);

        $images = json_decode($innersubcategory->images ?? '[]', true);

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

        if ($request->hasFile('images')) {
            $files = $request->file('images');
            if (!is_array($files)) {
                $files = [$files];
            }
            foreach ($files as $image) {
                $images[] = $this->uploadImage($image, 'uploads/tradehub');
            }
        }

        $originalStatus = $innersubcategory->status;

        $innersubcategory->update([
            'name' => $request->name,
            'tradehub_cat_id' => $request->tradehub_cat_id,
            'tradehub_subcat_id' => $request->tradehub_subcat_id,
            'tradehub_inner_cat_id' => $request->tradehub_inner_cat_id,
            'status' => $request->status,
            'images' => json_encode($images),
            'description' => $request->description,
            'price' => $request->price,
            'quantity_available' => $request->quantity_available,
            'quantity_weight' => $request->quantity_weight,
            'location_url' => $request->location_url,
            'location_text' => $request->location_text,
        ]);

        if ($originalStatus !== $request->status && $innersubcategory->user_id != 0) {
            UserNotification::create([
                'user_id' => $innersubcategory->user_id,
                'message' => 'Your Tradehub with title "' . $innersubcategory->name . '" has been ' . $request->status . '.',
            ]);
            
            try {
                $user = AppUser::find($innersubcategory->user_id);
            
                if ($user && $user->device_token) {
                    $messaging = app('firebase.messaging');
            
                    $notificationTitle = "Tradehub Update";
                    $notificationBody  = "Your Tradehub with title '{$innersubcategory->name}' has been {$request->status}.";
            
            
                    $notification = Notification::create($notificationTitle, $notificationBody);
            
                    $cloudMessage = CloudMessage::withTarget('token', $user->device_token)
                        ->withNotification($notification) //app close
                        ->withData([
                            'id'       => (string)$innersubcategory->id,
                            'user_id'  => (string)$innersubcategory->user_id,
                            'type'     => 'tradehub_status',
                            'status'   => $request->status,
                            'redirect' => $request->status === 'approved' ? 'home' : 'market_price',
                            'title'    => $notificationTitle, 
                            'message'     => $notificationBody, 
                        ]);      
            
                    // dd($cloudMessage);
                    $messaging->send($cloudMessage);
            
                    Log::info("Push notification sent to user {$innersubcategory->user_id}");
                }
            } catch (\Throwable $e) {
                Log::error("Push notification failed: " . $e->getMessage());
            }
        }

        return redirect()->route('users.tradehub-innersubcategories.index', $user->id)->with('success', 'Inner Subcategory updated successfully');
    }
} 