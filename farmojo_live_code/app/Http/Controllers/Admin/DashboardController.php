<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\AgriGuidePdf;
use App\Models\AgriGuideVideo;
use App\Models\AgriNews;
use App\Models\AgriSupportSubCategory;
use App\Models\CropEssential;
use App\Models\SubEvent;
use App\Models\TradehubInnerSubCategories;
use App\Models\WarehouseSubCategories;
use App\Models\AppUser;
use App\Models\AdminNotification;
use App\Models\ExportContact;
use App\Models\Contact;
use App\Models\OthersModule;
use Carbon\Carbon;
use Illuminate\Http\Request;


class DashboardController extends Controller
{
    public function index()
    {    
        // return "hello";
        $approvedTradehubCount = TradehubInnerSubCategories::where('status', 'approved')->count();
        $approvedWarehousehubCount = WarehouseSubCategories::where('status', 'approved')->count();
        $approvedSubEventCount = SubEvent::where('status', 'approved')->count();
        $approvedCropEssentialCount = CropEssential::where('status', 'approved')->count();
        $approvedAgriSupportSubCategoryCount = AgriSupportSubCategory::where('status', 'approved')->count();
        $approvedAgriNewsCount = AgriNews::where('status', 'approved')->count();
        $approvedAgriGuideVideoCount = AgriGuideVideo::where('status', 'approved')->count();
        $approvedAgriGuidePdfCount = AgriGuidePdf::where('status', 'approved')->count();
        $activeuserscount = AppUser::where('status', 'active')->count();
        $inactiveuserscount = AppUser::where('status', 'inactive')->count();
        $activeIosUsersCount = AppUser::where('status', 'active')->where('device_type', 'ios')->count();
        $activeAndroidUsersCount = AppUser::where('status', 'active')->where('device_type', 'android')->count();
        $approvedOthersModuleCount = OthersModule::where('status', 'approved')->count();
        $exportcontacts = ExportContact::count();
        $contacts = Contact::count();
        
        // ---------- Active Users Chart Data (last 6 months) ----------
        $months = collect();
        $androidData = [];
        $iosData = [];
        $percentageChanges = [];
    
        for ($i = 5; $i >= 0; $i--) {
            $monthStart = Carbon::now()->subMonths($i)->startOfMonth();
            $monthEnd = Carbon::now()->subMonths($i)->endOfMonth();
            $monthLabel = $monthStart->format('M');
    
            $months->push($monthLabel);
    
            $androidCount = AppUser::where('status', 'active')
                ->where('device_type', 'android')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count();
    
            $iosCount = AppUser::where('status', 'active')
                ->where('device_type', 'ios')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count();
    
            $androidData[] = $androidCount;
            $iosData[] = $iosCount;
        }
    
        // % increase compared to last month
        $thisMonth = end($androidData) + end($iosData);
        $lastMonth = prev($androidData) + prev($iosData);
        $percentageIncrease = $lastMonth > 0 ? round((($thisMonth - $lastMonth) / $lastMonth) * 100, 1) : 0;

        return view('admin.dashboard',compact(
            'approvedTradehubCount',
            'approvedWarehousehubCount',
            'approvedSubEventCount',
            'approvedCropEssentialCount',
            'approvedAgriSupportSubCategoryCount',
            'approvedAgriNewsCount',
            'approvedAgriGuideVideoCount',
            'approvedAgriGuidePdfCount',
            'approvedOthersModuleCount',
            'activeuserscount','inactiveuserscount',
            'activeIosUsersCount','activeAndroidUsersCount',
            'exportcontacts','contacts',
            'months','androidData','iosData','percentageIncrease','thisMonth'
        ));
    }
    
    public function getApprovedCounts(Request $request)
    {
        $from = $request->from_date;
        $to   = $request->to_date;

        $filter = function ($query) use ($from, $to) {
            if ($from && $to) {
                $query->whereBetween('created_at', [
                    Carbon::parse($from)->startOfDay(),
                    Carbon::parse($to)->endOfDay()
                ]);
            }
            return $query;
        };

        $data = [
            'Trade Hub'     => $filter(TradehubInnerSubCategories::where('status', 'approved'))->count(),
            'Warehouses'    => $filter(WarehouseSubCategories::where('status', 'approved'))->count(),
            'Agri Events'     => $filter(SubEvent::where('status', 'approved'))->count(),
            'Crop Essentials'=> $filter(CropEssential::where('status', 'approved'))->count(),
            'Agri Support'  => $filter(AgriSupportSubCategory::where('status', 'approved'))->count(),
            'Agri News'     => $filter(AgriNews::where('status', 'approved'))->count(),
            'Agri Videos'    => $filter(AgriGuideVideo::where('status', 'approved'))->count(),
            'Agri Pdfs'      => $filter(AgriGuidePdf::where('status', 'approved'))->count(),
            'Others'        => $filter(OthersModule::where('status', 'approved'))->count(),
        ];

        return response()->json($data);
    }
    
    public function getUserDeviceCounts(Request $request)
    {
        $from = $request->from_date;
        $to   = $request->to_date;

        $query = AppUser::where('status', 'active'); 

        if ($from && $to) {
            $query->whereBetween('created_at', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay()
            ]);
        }

        
        $users = $query->get()->groupBy(function ($user) {
            return strtolower(trim($user->current_location)) ?: 'unknown';
        });

        $data = [];
        foreach ($users as $country => $records) {
            $android = $records->where('device_type', 'android')->count();
            $ios     = $records->where('device_type', 'ios')->count();
            
            $displayLocation = ucwords($country);

            $data[$displayLocation] = [
                'Android' => $android,
                'iOS'     => $ios,
            ];
        }

        return response()->json($data);
    }

    public function getRecentUsers()
    {
        $recentUsers = AppUser::with('country')
            ->latest()
            ->take(5)
            ->get();
    
        return response()->json($recentUsers);
    }
    
    public function getRecentNotifications()
    {
        $recentNotifications = AdminNotification::with('users_data')
            ->latest()
            ->take(5)
            ->get()
            ->map(function($note) {
                $note->added_by = $note->user_id == 0 ? 'Admin' : ($note->users_data->name ?? 'Unknown');
                return $note;
            });
            
    
        return response()->json($recentNotifications);
    }
    


}
