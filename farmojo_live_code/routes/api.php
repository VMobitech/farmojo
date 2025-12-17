<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AppUserController;
use App\Http\Controllers\Admin\AboutusAppController;
use App\Events\MessageSent;
use App\Models\Message;


Route::get('login', function() {
    return response()->json([
        'status' => '401',
        'message' => 'Please login'
    ]);
})->name('login');

Route::post('/send-otp', [AppUserController::class, 'sendOtp']);
Route::post('/resend-otp', [AppUserController::class, 'resendOtp']);
Route::post('/verify-otp', [AppUserController::class, 'verifyOtp']);
Route::get('/users-list', [AppUserController::class, 'allUsers']);
Route::get('/aboutus', [AppUserController::class, 'getAboutUs']);
Route::get('/terms-conditions', [AppUserController::class, 'getTermsdata']);
Route::get('/disclaimer', [AppUserController::class, 'getDisclaimer']);
Route::get('/support', [AppUserController::class, 'getSupportdata']);
Route::get('/delete', [AboutusAppController::class, 'getDummydelete']);


// Protected Routes
Route::middleware('auth:sanctum','active')->group(function () {
    Route::get('/single-user-data', [AppUserController::class, 'singleUser']);
    Route::get('/countries', [AppUserController::class, 'getCountries']);
    Route::get('/states', [AppUserController::class, 'getStates']);
    Route::get('/districts', [AppUserController::class, 'getDistricts']);
    Route::get('/mandals', [AppUserController::class, 'getMandals']);
    Route::get('/crops', [AppUserController::class, 'getCrop']);
    Route::get('/professions', [AppUserController::class, 'getProfession']);
    Route::post('/updateprofile', [AppUserController::class, 'updateProfile']);
    Route::post('/logout', [AppUserController::class, 'logout']);

    //Events Module
    Route::post('/events-list', [AppUserController::class, 'getEvents']);
    Route::post('/sub-events-list', [AppUserController::class, 'getSubEvents']);
    Route::post('/single-event-data', [AppUserController::class, 'getSingleSubEvent']);
    // Route::match(['get', 'post'], '/events-list', [AppUserController::class, 'getEvents']);
    // Route::match(['get', 'post'], '/sub-events-list', [AppUserController::class, 'getSubEvents']);
    //userbased
    Route::post('user-based-subevents/add', [AppUserController::class, 'addUserbasedAgriSubevents']);
    Route::post('user-based-subevents/update', [AppUserController::class, 'updateUserbasedAgriSubevent']);
    Route::post('user-based-subevents-list', [AppUserController::class, 'getuserbasedSubEventslist']);
    Route::post('user-based-single-subevent-data', [AppUserController::class, 'getUserbasedSingleSubEvent']);
    Route::post('user-based-single-subevent-images-delete', [AppUserController::class, 'deleteUserbasedSubEventImage']);

    //AgriGuide Module
    Route::post('/agri-guide-categories', [AppUserController::class, 'getAgriGuideCategories']);
    Route::post('/agri-guide-pdfs', [AppUserController::class, 'getAgriGuidePdfs']);
    Route::post('/agri-guide-videos', [AppUserController::class, 'getAgriGuideVideos']);
    //userbased
    Route::post('agri-guide/add', [AppUserController::class, 'addUserBasedAgriGuide']);
    Route::post('agri-guide/update', [AppUserController::class, 'updateUserBasedAgriGuide']);
    Route::post('user-based-agri-guide-single-data', [AppUserController::class, 'getUserbasedSingleAgriGuide']);
    Route::post('user-based-agri-guide-all-data', [AppUserController::class, 'getUserbasedAgriGuides']);

    //Crop Essentials
    Route::post('/crop-essentials', [AppUserController::class, 'getCropEssentials']);
      //userbased
    Route::post('crop-essentials/add', [AppUserController::class, 'addUserbasedCropEssential']);
    Route::post('crop-essentials/update', [AppUserController::class, 'updateUserbasedCropEssential']);
    Route::post('/user-based-crop-essentials', [AppUserController::class, 'getUserbasedCropEssentials']);
    Route::post('/user-based-single-crop-essential', [AppUserController::class, 'getUserbasedSingleCropEssential']);
    

    //Agri Support
    Route::post('/agri-support-categories', [AppUserController::class, 'getAgriSupportCategories']);
    Route::post('/agri-support-sub-categories', [AppUserController::class, 'getAgriSupportSubCategories']);
    Route::post('/agri-support-single-sub-category', [AppUserController::class, 'getSingleAgriSupportSubCategory']);
    //userbased
    Route::post('agri-support-sub-category/add', [AppUserController::class, 'addUserbasedAgriSupportSubcategory']);
    Route::post('agri-support-sub-category/update', [AppUserController::class, 'updateUserbasedAgrisupportSubcategory']);
    Route::post('/user-based-agri-support-sub-categories-list', [AppUserController::class, 'getUserbasedAgrisupportsubcategories']);
    Route::post('/user-based-agri-support-sub-category', [AppUserController::class, 'getUserbasedSingleAgriSupportsubcategory']);

    //Agri News
    Route::post('/agri-news-list', [AppUserController::class, 'getAgriNewsData']);
    Route::post('/agri-news', [AppUserController::class, 'getSingleAgriNews']);
    //userbased
    Route::post('agri-news/add', [AppUserController::class, 'addUserbasedAgriNews']);
    Route::post('agri-news/update', [AppUserController::class, 'updateUserbasedAgriNews']);
    Route::post('/user-based-agri-news-list', [AppUserController::class, 'getUserbasedAgriNewsData']);
    Route::post('/user-based-agri-news', [AppUserController::class, 'getUserbasedSingleAgriNews']);

    //Tradehub
    Route::post('/tradehub-categories', [AppUserController::class, 'getTradehubCategories']);
    Route::post('/tradehub-sub-categories-list', [AppUserController::class, 'getTradehubSubCategories']);
    Route::post('/tradehub-inner-categories-list', [AppUserController::class, 'getTradehubInnerCategories']);
    Route::post('/tradehub-sub-inner-categories', [AppUserController::class, 'getInnerbasedonCategory']);
    Route::post('/tradehub-all-inner-categories', [AppUserController::class, 'getInnerlistbasedonSubcategory']);
    Route::post('/tradehub-single-inner-category', [AppUserController::class, 'getSingleInnerSubcategory']);
    //user based
    Route::post('tradehub-inner-subcategory/add', [AppUserController::class, 'addUserbasedtradehubinnersubcategory']);
    Route::post('tradehub-inner-subcategory/update', [AppUserController::class, 'updateUserbasedtradehubinnersubcategory']);
    Route::post('/user-based-tradehub-inner-sub-categories-list', [AppUserController::class, 'getuserbasedinnertradehubcategorieslist']);
    Route::post('/user-based-tradehub-inner-sub-category', [AppUserController::class, 'getUserbasedSingleinnertradehubcategory']);
    Route::post('/user-based-tradehub-inner-sub-category-images-delete', [AppUserController::class, 'deleteUserbasedtradehubinnercategoryImage']);

    //Warehouse
    Route::post('/warehouse-categories', [AppUserController::class, 'getWarehouseCategories']);
    Route::post('/warehouse-sub-categories', [AppUserController::class, 'getWarehouseSubCategories']);
    Route::post('/warehouse-single-sub-category', [AppUserController::class, 'getSingleWarehouseSubCategory']);
    //userbased
    Route::post('warehouse-sub-category/add', [AppUserController::class, 'addUserbasedWarehousesubcategory']);
    Route::post('warehouse-sub-category/update', [AppUserController::class, 'updateUserbasedwarehousesubcategories']);
    Route::post('/user-based-warehouse-sub-categories-list', [AppUserController::class, 'getuserbasedwarehousesubcategorieslist']);
    Route::post('/user-based-warehouse-single-sub-category', [AppUserController::class, 'getUserbasedSinglewarehousesubcategory']);
    Route::post('user-based-warehouse-sub-category-images-delete', [AppUserController::class, 'deleteUserbasedWarehouseSubCategoryImage']);

    //userbased notifications list
    Route::post('/user-based-notifications', [AppUserController::class, 'getuserbasednotificationslist']);
    Route::post('/user-based-notifications/mark-as-seen', [AppUserController::class, 'getMarkUserNotificationsSeen']);

    //chatting module
    Route::post('/all-chats', [AppUserController::class, 'chatList']);
    Route::post('/chats/messages', [AppUserController::class, 'chatWithUser']);
    Route::post('/chats/send', [AppUserController::class, 'sendMessage']);
    Route::post('/chats/mark-as-seen', [AppUserController::class, 'markAsSeen']);
    
    //delete account
    Route::post('/delete-account', [AppUserController::class, 'deleteAccount']);
    
    //Market Price
    Route::post('/market-price', [AppUserController::class, 'getMarketPriceLink']);
    
    //Others Module
    Route::post('/others-list', [AppUserController::class, 'getOthersallData']);
    Route::post('/single-others', [AppUserController::class, 'getSingleOthersData']);
    Route::post('/userbased-add-others', [AppUserController::class, 'addUserbasedOthers']);
    Route::post('/userbased-update-others', [AppUserController::class, 'updateUserbasedOthers']);
    Route::post('/userbased-others-list', [AppUserController::class, 'getUserbasedOthersData']);
    Route::post('/userbased-others-single-data', [AppUserController::class, 'getUserbasedSingleOthersdata']);
    
});


