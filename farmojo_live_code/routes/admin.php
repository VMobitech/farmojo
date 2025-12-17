<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\CropController;
use App\Http\Controllers\Admin\LogsController;
use App\Http\Controllers\Admin\CountriesController;
use App\Http\Controllers\Admin\StatesController;
use App\Http\Controllers\Admin\DistrictController;
use App\Http\Controllers\Admin\MandalController;
use App\Http\Controllers\Admin\ProfessionController;
use App\Http\Controllers\Admin\ChangepasswordController;
use App\Http\Controllers\Admin\SiteSettingsController;
use App\Http\Controllers\Admin\ForgotPasswordController;
use App\Http\Controllers\Admin\AboutusAppController;
use App\Http\Controllers\Admin\TermsConditionsController;
use App\Http\Controllers\Admin\DisclaimerController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\AppUserController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactFormController;
use App\Http\Controllers\Admin\ExportContactFormController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\SubEventController;
use App\Http\Controllers\Admin\AgriGuideCategories;
use App\Http\Controllers\Admin\AgriGuidePdfController;
use App\Http\Controllers\Admin\AgriGuideVideoController;
use App\Http\Controllers\Admin\CropEssentialsController;
use App\Http\Controllers\Admin\AgriSupportCategoriesController;
use App\Http\Controllers\Admin\AgriSupportSubCategoriesController;
use App\Http\Controllers\Admin\AgriNewsController;
use App\Http\Controllers\Admin\TradehubCategoryController;
use App\Http\Controllers\Admin\TradehubSubCategoryController;
use App\Http\Controllers\Admin\TradehubInnerCategoryController;
use App\Http\Controllers\Admin\TradehubInnerSubCategoryController;
use App\Http\Controllers\Admin\WarehouseCategoriesController;
use App\Http\Controllers\Admin\WarehouseSubCategoriesController;
use App\Http\Middleware\WebCustomAuth;
use App\Http\Controllers\Admin\UserBasedCropEssentialsController;
use App\Http\Controllers\Admin\UserBasedAgriNewsController;
use App\Http\Controllers\Admin\UserBasedAgriGuidePdfController;
use App\Http\Controllers\Admin\UserBasedAgriGuideVideoController;
use App\Http\Controllers\Admin\UserBasedTradehubInnerSubCategoryController;
use App\Http\Controllers\Admin\UserBasedSubEventController;
use App\Http\Controllers\Admin\UserBasedAgriSupportSubCategoryController;
use App\Http\Controllers\Admin\UserBasedWarehouseSubCategoryController;
use App\Http\Controllers\Admin\PushNotificationController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\ChatController;
use App\Http\Controllers\Admin\OthersModuleController;
use App\Http\Controllers\Admin\UserBasedOthersModuleController;

Route::middleware(['web'])->group(function () {

    Route::get('/login', [LoginController::class, 'index'])->name('admin.login');
    Route::get('/logout', [LoginController::class, 'logout'])->name('admin.logout');
    Route::post('/authenticate', [LoginController::class, 'authenticate']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard')->middleware(WebCustomAuth::class);
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('admin.forgot.password');
    Route::post('/send-otp', [AuthController::class, 'sendOTP'])->name('admin.send.otp');
    Route::get('/verify-otp', [AuthController::class, 'showVerifyOTPForm'])->name('admin.verify-otp');
    Route::post('/verify-otp', [AuthController::class, 'verifyOTP'])->name('admin.verify.otp.post');
    Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])->name('admin.reset.password');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('admin.reset.password.post');

    Route::middleware(WebCustomAuth::class)->group(function () {

        Route::get('/dashboard/get-approved-counts', [DashboardController::class, 'getApprovedCounts'])->name('dashboard.approved.counts');
        Route::get('/dashboard/get-user-device-counts', [DashboardController::class, 'getUserDeviceCounts'])->name('dashboard.device.counts');
        Route::get('/admin/recent-users', [DashboardController::class, 'getRecentUsers'])->name('admin.recent.users');
        Route::get('/admin/recent-notifications', [DashboardController::class, 'getRecentNotifications'])->name('admin.recent.notifications');
        Route::get('/export-app-users-csv', [AppUserController::class, 'exportAppUsersCsv'])->name('app_users_csv.export');
        Route::get('/export-app-users-pdf', [AppUserController::class, 'exportAppUsersPdf'])->name('app_users_pdf.export');
        Route::get('/export-app-users-excel', [AppUserController::class, 'exportAppUsersExcel'])->name('app_users_excel.export');
        Route::get('chats', [ChatController::class, 'index'])->name('admin.chats.index');
        Route::get('chats/messages/{user1}/{user2}', [ChatController::class, 'getMessages'])->name('admin.chats.messages');
        Route::post('chats/send/admin', [ChatController::class, 'sendMessage'])->name('admin.chats.send.admin');


        Route::resource('crops', CropController::class);
        Route::resource('logs', LogsController::class);
        Route::resource('countries', CountriesController::class);
        Route::resource('states', StatesController::class);
        Route::resource('districts', DistrictController::class);
        Route::resource('mandals', MandalController::class);
        Route::resource('professions', ProfessionController::class);
        Route::resource('change-password', ChangepasswordController::class);
        Route::resource('users', AppUserController::class);
        Route::resource('contactform', ContactFormController::class);
        Route::post('contactform/mass-destroy', [ContactFormController::class, 'massDestroy'])->name('contactform.massDestroy');
        Route::resource('exportcontactform', ExportContactFormController::class);
        Route::post('exportcontactform/mass-destroy', [ExportContactFormController::class, 'massDestroy'])->name('exportcontactform.massDestroy');
        Route::resource('events', EventController::class);
        Route::resource('sub-events', SubEventController::class);
        Route::resource('agri-guide-categories', AgriGuideCategories::class);
        Route::resource('agriguide-pdfs', AgriGuidePdfController::class);
        Route::resource('agriguide-videos', AgriGuideVideoController::class);
        Route::resource('crop-essentials', CropEssentialsController::class);
        Route::resource('agri-support-categories', AgriSupportCategoriesController::class);
        Route::resource('agri-support-subcategories', AgriSupportSubCategoriesController::class);
        Route::resource('agri-news', AgriNewsController::class);
        Route::resource('tradehub-categories', TradehubCategoryController::class);
        Route::resource('tradehub-subcategories', TradehubSubCategoryController::class);
        Route::resource('tradehub-innercategories', TradehubInnerCategoryController::class);
        Route::resource('tradehub-innersubcategories', TradehubInnerSubCategoryController::class);
        Route::resource('warehouse-categories', WarehouseCategoriesController::class);
        Route::resource('warehouse-sub-categories', WarehouseSubCategoriesController::class);
        Route::resource('others-module', OthersModuleController::class);
        //user based
        Route::resource('users.crop-essentials', UserBasedCropEssentialsController::class)->only(['index','edit','update']);
        Route::resource('users.agri-news', UserBasedAgriNewsController::class)->only(['index','edit','update']);
        Route::resource('users.agriguide-pdfs', UserBasedAgriGuidePdfController::class)->only(['index','edit','update']);
        Route::resource('users.agriguide-videos', UserBasedAgriGuideVideoController::class)->only(['index','edit','update']);
        Route::resource('users.tradehub-innersubcategories', UserBasedTradehubInnerSubCategoryController::class)->only(['index','edit','update']);
        Route::resource('users.sub-events', UserBasedSubEventController::class)->only(['index','edit','update']);
        Route::resource('users.agri-support-subcategories', UserBasedAgriSupportSubCategoryController::class)->only(['index','edit','update']);
        Route::resource('users.warehouse-subcategories', UserBasedWarehouseSubCategoryController::class)->only(['index','edit','update']);
        Route::resource('users.others', UserBasedOthersModuleController::class)->only(['index','edit','update']);
        
        Route::resource('notifications', AdminNotificationController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::post('/admin/notifications/mark-all-read', [AdminNotificationController::class, 'markAllRead'])->name('admin.notifications.markAllRead');
        Route::post('admin-notification/mass-destroy', [AdminNotificationController::class, 'massDestroy'])->name('admin-notification.massDestroy');

        Route::get('users/{user}/tradehub-innersubcategories/data', [TradehubInnerSubCategoryController::class, 'userData'])
        ->name('users.tradehub-innersubcategories.data');

        // Push Notifications
        Route::resource('push-notifications', PushNotificationController::class);
        Route::get('push-notifications/{id}/users', [PushNotificationController::class, 'getUsers'])->name('push-notifications.users');
        Route::post('push-notifications/mass-destroy', [PushNotificationController::class, 'massDestroy'])->name('push-notifications.massDestroy');

        // profile update
        Route::get('/profile/edit', [ProfileController::class, 'editWithoutId'])->name('profile.edit');
        Route::put('/profile/{id}', [ProfileController::class, 'update'])->name('profile.update');

        Route::get('aboutusapp/edit', [AboutusAppController::class, 'editWithoutId'])->name('aboutusapp.edit');
        Route::put('aboutusapp/update/{aboutusapp}', [AboutusAppController::class, 'update'])->name('aboutusapp.update');
        Route::get('termsconditions/edit', [TermsConditionsController::class, 'editWithoutId'])->name('termsconditions.edit');
        Route::put('termsconditions/update/{termsconditions}', [TermsConditionsController::class, 'update'])->name('termsconditions.update');
        Route::get('disclaimer/edit', [DisclaimerController::class, 'editWithoutId'])->name('disclaimer.edit');
        Route::put('disclaimer/update/{disclaimer}', [DisclaimerController::class, 'update'])->name('disclaimer.update');

        Route::get('/get-states/{country_id}', [DistrictController::class, 'getStates']);
        Route::get('/get-districts/{state_id}', [DistrictController::class, 'getDistricts']);
        Route::get('/site-settings/edit', [SiteSettingsController::class, 'editWithoutId'])->name('site-settings.edit');
        Route::put('/site-settings/{id}', [SiteSettingsController::class, 'update'])->name('site-settings.update');
        Route::get('/get-tradehub-subcategories/{cat_id}', [TradehubInnerCategoryController::class, 'getTradesubcat']);
        Route::get('/get-tradehub-subcategories/{cat_id}', [TradehubInnerSubCategoryController::class, 'getTradesubcat']);
        Route::get('/get-tradehub-innercategories/{subcat_id}', [TradehubInnerSubCategoryController::class, 'getTradeinnercat']);
        Route::get('/get-user-tradehub-subcategories/{cat_id}', [UserBasedTradehubInnerSubCategoryController::class, 'getTradesubcat']);
        Route::get('/get-user-tradehub-innercategories/{subcat_id}', [UserBasedTradehubInnerSubCategoryController::class, 'getTradeinnercat']);


    });
});
