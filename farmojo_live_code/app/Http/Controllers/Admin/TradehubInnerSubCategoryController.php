<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\ImageUploadTrait;
use App\Models\{TradehubCategories, TradehubSubCategories, TradehubInnerCategories, TradehubInnerSubCategories , UserNotification};
use Yajra\DataTables\Facades\DataTables;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;
use App\Models\AppUser;
use App\Helpers\CurrencyHelper;


class TradehubInnerSubCategoryController extends Controller
{
    use ImageUploadTrait;

    public function index(Request $request)
    {
        $categories = TradehubCategories::latest()->get();
        $subcategories = TradehubSubCategories::latest()->get();
        $innercategories = TradehubInnerCategories::latest()->get();

        if ($request->ajax()) {
            $query = TradehubInnerSubCategories::with(['Tradecat', 'Tradesub', 'Tradeinnersub', 'users_data']);

            // Filter by category id
            if ($request->filled('category')) {
                $query->where('tradehub_cat_id', $request->category);
            }

            // Filter by subcategory id
            if ($request->filled('subcategory')) {
                $query->where('tradehub_subcat_id', $request->subcategory);
            }

            // Filter by inner category id
            if ($request->filled('innercategory')) {
                $query->where('tradehub_inner_cat_id', $request->innercategory);
            }

            // Filter by status (case-insensitive)
            if ($request->filled('status')) {
                $query->where('status', 'like', $request->status);
            }

            return DataTables::eloquent($query)
                ->addIndexColumn()

                ->editColumn('tradehub_cat_id', function ($row) {
                    return $row->tradehub_cat_id ?? '';
                })
                ->editColumn('tradehub_subcat_id', function ($row) {
                    return $row->tradehub_subcat_id ?? '';
                })
                ->editColumn('tradehub_inner_cat_id', function ($row) {
                    return $row->tradehub_inner_cat_id ?? '';
                })

                ->editColumn('Tradeinnersub.name', function ($row) {
                    return $row->Tradeinnersub->name ?? '—';
                })

                ->editColumn('name', function ($row) {
                    return $row->name;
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
                    return '<a href="' . route('tradehub-innersubcategories.edit', $row->id) . '" class="btn btn-warning btn-sm mx-1" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>';
                })

                // Filtering for category id (hidden column)
                ->filterColumn('tradehub_cat_id', function ($query, $keyword) {
                    $query->where('tradehub_cat_id', $keyword);
                })

                // Filtering for subcategory id (hidden column)
                ->filterColumn('tradehub_subcat_id', function ($query, $keyword) {
                    $query->where('tradehub_subcat_id', $keyword);
                })

                // Filtering for inner category id (hidden column)
                ->filterColumn('tradehub_inner_cat_id', function ($query, $keyword) {
                    $query->where('tradehub_inner_cat_id', $keyword);
                })

                // Filtering for Added By (tradehub_inner_sub_categories relationship)
                ->filterColumn('tradehub_inner_sub_categories', function ($query, $keyword) {
                    $query->whereHas('tradehub_inner_sub_categories', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })

                // Sorting for Added By user name
                ->orderColumn('users_data', function ($query, $order) {
                    $query->leftJoin('users', 'users.id', '=', 'tradehub_inner_sub_categories.user_id')
                        ->orderBy('users.name', $order);
                })

                ->rawColumns(['status', 'actions'])
                ->make(true);
        }

        return view('admin.tradehub_innersubcategories.index', compact('categories', 'subcategories', 'innercategories'));
    }


    public function create()
    {
        $categories = TradehubCategories::where('status', 'active')->get();
        return view('admin.tradehub_innersubcategories.create', compact('categories'));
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

    public function store(Request $request)
    {
        // return  $request;
        $request->validate([
            'tradehub_cat_id' => 'required|exists:tradehub_categories,id',
            'tradehub_subcat_id' => 'required|exists:tradehub_sub_categories,id',
            'tradehub_inner_cat_id' => 'required|exists:tradehub_inner_categories,id',
            'name' => 'required|string|max:255|unique:tradehub_inner_sub_categories',
            'status' => 'required|in:approved,rejected',
            'images.*' => 'required',
            'description' => 'required',
            'price' => 'required',
            'currency' => 'required',
            'quantity_available' => 'required',
            'quantity_weight' => 'required',
            'location_url' => 'required',
            'location_text' => 'required',
        ]);

        $images = [];

        if ($request->hasFile('images')) {
            $files = $request->file('images');
            if (!is_array($files)) {
                $files = [$files];
            }
            foreach ($files as $image) {
                $images[] = $this->uploadImage($image, 'uploads/tradehub');
            }
        }

        TradehubInnerSubCategories::create([
            'user_id' => '0',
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
            'currency' => $request->currency,
        ]);

        return redirect()->route('tradehub-innersubcategories.index')->with('success', 'Inner Subcategory created successfully');
    }

    public function edit($id)
    {
        $innersubcategory = TradehubInnerSubCategories::findOrFail($id);
        $categories = TradehubCategories::where('status', 'active')->get();

        $subcategories = TradehubSubCategories::where('status', 'active')
            ->where('tradehub_cat_id', $innersubcategory->tradehub_cat_id)
            ->get();

        $innercategories = TradehubInnerCategories::where('status', 'active')
            ->where('tradehub_subcat_id', $innersubcategory->tradehub_subcat_id)
            ->get();

        return view('admin.tradehub_innersubcategories.edit', compact('innersubcategory', 'categories', 'subcategories', 'innercategories'));
    }

    

    public function update(Request $request, $id)
    {
        $innersubcategory = TradehubInnerSubCategories::findOrFail($id);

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
            'quantity_weight' => 'required',
            'location_url' => 'required',
            'location_text' => 'required',
        ]);

        // Start with the current images
        $images = json_decode($innersubcategory->images ?? '[]', true);

        // Remove deleted images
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

        // Append new uploaded images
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

        //user notification
        if ($originalStatus !== $request->status && $innersubcategory->user_id != 0) {
            UserNotification::create([
                'user_id' => $innersubcategory->user_id,
                'message' => 'Your Tradehub with title "' . $innersubcategory->name . '" has been ' . $request->status . '.',
            ]);
            
            try {
                $user = AppUser::find($innersubcategory->user_id);
            
                if ($user && $user->device_token) {
                    $messaging = app('firebase.messaging');
            
                    $notificationTitle = "Trade Hub Update";
                    $notificationBody  = "Your Trade Hub with title '{$innersubcategory->name}' has been {$request->status}.";
            
            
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

        return redirect()->route('tradehub-innersubcategories.index')->with('success', 'Inner Subcategory updated successfully');
    }


    public function destroy($id)
    {
        $innersubcategory = TradehubInnerSubCategories::findOrFail($id);

        // Delete images
        if ($innersubcategory->images) {
            $images = json_decode($innersubcategory->images, true);
            foreach ($images as $image) {
                $path = public_path($image);
                if (file_exists($path)) {
                    @unlink($path);
                }
            }
        }

        $innersubcategory->delete();

        return redirect()->route('tradehub-innersubcategories.index')->with('success', 'Inner Subcategory deleted successfully');
    }


}
