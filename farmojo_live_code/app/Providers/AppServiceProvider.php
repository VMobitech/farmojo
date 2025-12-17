<?php

namespace App\Providers;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use App\Models\AppUser;
use App\Models\TradehubInnerSubCategories;
use App\Models\AgriGuidePdf;
use App\Models\AgriGuideVideo;
use App\Models\AgriNews;
use App\Models\AgriSupportSubCategory;
use App\Models\CropEssential;
use App\Models\SubEvent;
use App\Models\WarehouseSubCategories;
use App\Observers\AdminNotificationObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Route::prefix('admin')->group(base_path('routes/admin.php'));
        
        AppUser::observe(AdminNotificationObserver::class);
        TradehubInnerSubCategories::observe(AdminNotificationObserver::class);
        AgriGuidePdf::observe(AdminNotificationObserver::class);
        AgriGuideVideo::observe(AdminNotificationObserver::class);
        AgriNews::observe(AdminNotificationObserver::class);
        AgriSupportSubCategory::observe(AdminNotificationObserver::class);
        CropEssential::observe(AdminNotificationObserver::class);
        SubEvent::observe(AdminNotificationObserver::class);
        WarehouseSubCategories::observe(AdminNotificationObserver::class);
        
        
        
        Route::prefix('api')
        ->middleware('api')
        ->group(base_path('routes/api.php'));
    }
}
