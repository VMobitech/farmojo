<?php 
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppUser;
use App\Models\Crop;
use App\Models\AgriGuidePdf;
use App\Models\AgriGuideVideo;
use App\Models\AgriNews;
use App\Models\AgriSupportSubCategory;
use App\Models\CropEssential;
use App\Models\SubEvent;
use App\Models\TradehubInnerSubCategories;
use App\Models\WarehouseSubCategories;
use App\Models\OthersModule;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AppUserController extends Controller
{

    public function index(Request $request)
    {
        if ($request->ajax()) {

            $query = AppUser::select([
                'id',
                'profile_image',
                'name',
                'country_code',
                'number',
                'status',
                'created_at',
                'updated_at'
            ])->latest();
            
            if ($request->has('status') && $request->status !== null && $request->status !== '') {
                $query->where('status', $request->status);
            }
           

            return DataTables::of($query)

                ->addIndexColumn()

                ->editColumn('profile_image', function ($user) {
                    if ($user->profile_image) {
                        return '<img src="'.asset($user->profile_image).'" style="max-width:50px;" class="img-thumbnail">';
                    }
                    return '<span class="badge badge-secondary">No Image</span>';
                })

                ->editColumn('status', function ($user) {
                    if ($user->status === 'active') {
                        return '<span class="badge badge-success px-3 py-2">Active</span>';
                    }
                    return '<span class="badge badge-danger px-3 py-2">Inactive</span>';
                })

                ->editColumn('created_at', function ($user) {
                    return $user->created_at ? $user->created_at->format('j M Y g:i a') : '-';
                })
                ->editColumn('updated_at', function ($user) {
                    return $user->updated_at ? $user->updated_at->format('j M Y g:i a') : '-';
                })
                ->editColumn('number', function ($user) {
                    if ($user->country_code && $user->number) {
                        return $user->country_code . ' ' . $user->number;
                    }
                    return $user->number ?? '-';
                })

                ->addColumn('actions', function ($user) {
                    return '<a href="'.route('users.show', $user->id).'" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>';
                })

                ->rawColumns(['profile_image', 'status', 'actions'])

                ->make(true);
        }
        return view('admin.app_users.index');
    
    }

    public function show($id)
    {
        $user = AppUser::with([
            'country', 'state', 'district', 'mandal', 'crop', 'profession'
        ])->findOrFail($id);

        // print_r($user);die;
        $cropIds = json_decode($user->crop_id, true); 

        // print_r($cropIds);die;
       
        if (is_array($cropIds) && count($cropIds)) {
            $cropNames = Crop::whereIn('id', $cropIds)->pluck('name')->toArray();
            $user->crop_names = implode(', ', $cropNames);
        } else {
            $user->crop_names = '-';
        }
        
        $pendingTradehubCount = TradehubInnerSubCategories::where('user_id', $user->id)->where('status', 'pending')->count();
        $pendingWarehousehubCount = WarehouseSubCategories::where('user_id', $user->id)->where('status', 'pending')->count();
        $pendingSubEventCount = SubEvent::where('user_id', $user->id)->where('status', 'pending')->count();
        $pendingCropEssentialCount = CropEssential::where('user_id', $user->id)->where('status', 'pending')->count();
        $pendingAgriSupportSubCategoryCount = AgriSupportSubCategory::where('user_id', $user->id)->where('status', 'pending')->count();
        $pendingAgriNewsCount = AgriNews::where('user_id', $user->id)->where('status', 'pending')->count();
        $pendingAgriGuideVideoCount = AgriGuideVideo::where('user_id', $user->id)->where('status', 'pending')->count();
        $pendingAgriGuidePdfCount = AgriGuidePdf::where('user_id', $user->id)->where('status', 'pending')->count();
        $pendingOthersCount = OthersModule::where('user_id', $user->id)->where('status', 'pending')->count();

        return view('admin.app_users.show', compact(
            'user',
            'pendingTradehubCount',
            'pendingWarehousehubCount',
            'pendingSubEventCount',
            'pendingCropEssentialCount',
            'pendingAgriSupportSubCategoryCount',
            'pendingAgriNewsCount',
            'pendingAgriGuideVideoCount',
            'pendingAgriGuidePdfCount',
            'pendingOthersCount'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,inactive',
        ]);
        $user = AppUser::findOrFail($id);
        $user->status = $request->status;
        $user->save();
        return redirect()->route('users.show', $user->id)
            ->with('success', 'User status updated successfully.');
    }
    
    public function exportAppUsersCsv()
    {
        $users = AppUser::with(['mandal', 'district', 'state', 'country', 'profession'])->get();
    
        if ($users->isEmpty()) {
            return back()->with('error', 'No records found to export.');
        }
    
        $filename = "app_users_" . now()->format("Y_m_d_H_i_s") . ".csv";
    
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];
    
        $columns = [
            'ID', 'Name', 'Profile Image', 'Mobile Number',
            'Mandal', 'District', 'State', 'Country',
            'Profession', 'Is Verified', 'Device Type', 'Status',
            'Farm Name', 'Farm Quantity', 'Size Unit',
            'Crops', 'Created At', 'Updated At'
        ];
    
        $callback = function() use ($users, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            
            $counter = 1;
            foreach ($users as $user) {
                
                $cropIds = is_array($user->crop_id) ? $user->crop_id : json_decode($user->crop_id, true);

                
                $cropNames = '';
                if (!empty($cropIds)) {
                    $cropNames = Crop::whereIn('id', $cropIds)->pluck('name')->implode(', ');
                }
            
                fputcsv($file, [
                    $counter++,
                    $user->name,
                    $user->profile_image ? asset($user->profile_image) : '',
                    $user->country_code . $user->number,
                    optional($user->mandal)->name ?? '',
                    optional($user->district)->name ?? '',
                    optional($user->state)->name ?? '',
                    optional($user->country)->name ?? '',
                    optional($user->profession)->name ?? '',
                    $user->is_verified ? 'Yes' : 'No',
                    $user->device_type,
                    $user->status,
                    $user->form_name,
                    $user->farm_quantity,
                    $user->size_unit,
                    $cropNames,
                    $user->created_at,
                    $user->updated_at,
                ]);
            }
    
            fclose($file);
        };
    
        return response()->stream($callback, 200, $headers);
    }

    public function exportAppUsersExcel()
    {
        $users = AppUser::with(['mandal', 'district', 'state', 'country', 'profession'])->get();
    
        if ($users->isEmpty()) {
            return back()->with('error', 'No records found to export.');
        }
    
        $filename = "app_users_" . now()->format("Y_m_d_H_i_s") . ".xls";
    
        $headers = [
            "Content-type"        => "application/vnd.ms-excel",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];
    
        $columns = [
            'ID', 'Name', 'Profile Image', 'Mobile Number',
            'Mandal', 'District', 'State', 'Country',
            'Profession', 'Is Verified', 'Device Type', 'Status',
            'Farm Name', 'Farm Quantity', 'Size Unit',
            'Crops', 'Created At', 'Updated At'
        ];
    
        $callback = function() use ($users, $columns) {
            echo '<table border="1">';
            echo '<tr>';
            foreach ($columns as $col) {
                echo '<th style="background-color:#f2f2f2;">' . $col . '</th>';
            }
            echo '</tr>';
    
            $counter = 1;
            foreach ($users as $user) {
                $cropIds = is_array($user->crop_id) ? $user->crop_id : json_decode($user->crop_id, true);
                $cropNames = '';
                if (!empty($cropIds)) {
                    $cropNames = Crop::whereIn('id', $cropIds)->pluck('name')->implode(', ');
                }
    
                echo '<tr>';
                echo '<td>' . $counter++ . '</td>';
                echo '<td>' . $user->name . '</td>';
                echo '<td>' . ($user->profile_image ? asset($user->profile_image) : '') . '</td>';
                echo '<td>' . $user->country_code . $user->number . '</td>';
                echo '<td>' . (optional($user->mandal)->name ?? '') . '</td>';
                echo '<td>' . (optional($user->district)->name ?? '') . '</td>';
                echo '<td>' . (optional($user->state)->name ?? '') . '</td>';
                echo '<td>' . (optional($user->country)->name ?? '') . '</td>';
                echo '<td>' . (optional($user->profession)->name ?? '') . '</td>';
                echo '<td>' . ($user->is_verified ? 'Yes' : 'No') . '</td>';
                echo '<td>' . $user->device_type . '</td>';
                echo '<td>' . $user->status . '</td>';
                echo '<td>' . $user->form_name . '</td>';
                echo '<td>' . $user->farm_quantity . '</td>';
                echo '<td>' . $user->size_unit . '</td>';
                echo '<td>' . $cropNames . '</td>';
                echo '<td>' . $user->created_at . '</td>';
                echo '<td>' . $user->updated_at . '</td>';
                echo '</tr>';
            }
    
            echo '</table>';
        };
    
        return response()->stream($callback, 200, $headers);
    }
    
    
    


}


?>