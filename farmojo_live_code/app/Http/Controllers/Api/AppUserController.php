<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{AppUser, Profession, Crop, AboutusApp, TermsConditions, Disclaimer, SiteSettings};
use App\Models\{District, States, Countries, Mandal};
use App\Models\{Event, SubEvent};
use App\Models\{AgriGuideCategory, AgriGuidePdf, AgriGuideVideo};
use App\Models\{AgriSupportCategory, AgriSupportSubCategory};
use App\Models\AgriNews;
use App\Models\CropEssential;
use App\Models\{TradehubCategories, TradehubSubCategories, TradehubInnerCategories, TradehubInnerSubCategories};
use App\Models\{WarehouseCategories, WarehouseSubCategories};
use App\Models\UserNotification;
use App\Models\Message;
use App\Models\OthersModule;
use App\Models\AdminNotification;
use App\Models\PushNotification;
use App\Models\User;
use App\Services\SmsService;
use Illuminate\Http\Request;
use App\Traits\ImageUploadTrait;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Str; //youtube video link based thumbnail
use App\Events\MessageSent; //chatting
use Illuminate\Support\Facades\Log;  
use Kreait\Firebase\Messaging\CloudMessage; 
use Kreait\Firebase\Messaging\Notification; 
use App\Helpers\CurrencyHelper;
use Illuminate\Support\Facades\DB;

class AppUserController extends Controller
{
    use ImageUploadTrait;
    protected $smsService;

    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    public function sendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'country_code' => 'required|string|min:1',
            'number' => 'required||digits:10'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

         // Check if the number exists with any country code
        $existing = AppUser::where('number', $request->number)
                    ->where('country_code', '!=', $request->country_code)
                    ->first();


        if ($existing) {
            return response()->json([
                'status' => '409',
                'message' => 'This number is already registered with another country code.'
            ], 409);
        }

        // $otp = str_pad(random_int(1111, 9999), 4, '0', STR_PAD_LEFT);
        
        if ($request->number === '9701930011') {
            $otp = '1234'; // fixed OTP for this number
        } else {
            $otp = str_pad(random_int(1111, 9999), 4, '0', STR_PAD_LEFT);
        }

        $user = AppUser::updateOrCreate(
            [   
                'country_code' => $request->country_code,
                'number' => $request->number
            ],
            
            [
                'otp' => $otp,
                'otp_expires_at' => Carbon::now()->addMinutes(5),
                'is_verified' => false
            ]
        );
        
        

        // Send OTP via SMS
        $fullNumber = $request->country_code . $request->number;
        
        // print_r($otp);die;

        $message = "Your OTP for Farmojo is: {$otp}. Valid for 5 minutes.";
        $smsSent = $this->smsService->sendSms($fullNumber, $message);
        // print_r($smsSent);die;
        // if($smsSent)
        // {
        //   return response()->json([
        //         'status' => '200',
        //         'message' => 'MESSAGE sent to phone number.'
        //     ]);  
        // }

        // if (!$smsSent) {
        //     return response()->json([
        //         'status' => '500',
        //         'message' => 'Failed to send OTP. Please try again.'
        //     ], 500);
        // }

        return response()->json([
            'status' => '200',
            'message' => 'OTP sent successfully',
            'debug_otp' => app()->environment('local') ? $otp : null
        ]);
    }

    public function resendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'country_code' => 'required|string|min:1',
            'number' => 'required||digits:10'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Check if user exists
        $user = AppUser::where('number', $request->number)
            ->where('country_code', $request->country_code)
            ->first();

        if (!$user) {
            return response()->json([
                'status' => '404',
                'message' => 'User not found with the given number and country code.'
            ], 404);
        }

        if ($request->number === '9701930011') {
            $otp = '1234'; // fixed OTP for this number
        } else {
            $otp = str_pad(random_int(1111, 9999), 4, '0', STR_PAD_LEFT);
        }
    
        // $otp = str_pad(random_int(1111, 9999), 4, '0', STR_PAD_LEFT);

        $user->update([
            'otp' => $otp,
            'otp_expires_at' => Carbon::now()->addMinutes(5),
            'is_verified' => false,
        ]);

        // Send new OTP via SMS
        $fullNumber = $request->country_code . $request->number;

        $message = "Your OTP for Farmojo is: {$otp}. Valid for 5 minutes.";
        $smsSent = $this->smsService->sendSms($fullNumber, $message);

        // if (!$smsSent) {
        //     return response()->json([
        //         'status' => '500',
        //         'message' => 'Failed to send OTP. Please try again.'
        //     ], 500);
        // }

        return response()->json([
            'status' => '200',
            'message' => 'OTP resent successfully',
            'debug_otp' => app()->environment('local') ? $otp : null
        ]);
    }


    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'country_code' => 'required|string|min:1',
            'number' => 'required|string',
            'otp' => 'required|string|size:4',
            'device_id' => 'required|string',
            'device_token' => 'required|string',
            'device_type' => 'required|in:ios,android'
        ]);
        
        if ($validator->fails()) {
            $firstError = $validator->errors()->first(); 
            return response()->json([
                'status' => 422,
                'message' => $firstError
            ]);
        }

        $user = AppUser::where('number', $request->number)
            ->where('country_code', $request->country_code)
            ->where('otp', $request->otp)
            ->where('otp_expires_at', '>', Carbon::now())
            ->first();

        if (!$user) {
            return response()->json([
                'status' => '403',
                'message' => 'Invalid OTP or OTP expired'
            ]);
        }

        // âœ… Check if user status is Active
        if ($user->status !== 'active') {
            return response()->json([
                'status' => '403',
                'message' => 'Your account is not active. Please contact support.'
            ]);
        }

         //Revoke all previous tokens for this user
        $user->tokens()->delete();

        $token = $user->createToken('auth-token')->plainTextToken;

        $user->update([
            'is_verified' => true,
            'otp' => null,
            'otp_expires_at' => null,
            'remember_token' => $token,
            'device_id' => $request->device_id,
            'device_token' => $request->device_token,
            'device_type' => $request->device_type,
        ]);

        return response()->json([
            'status' => '200',
            'message' => 'OTP verified successfully',
            'user_id' => $user->id,
            'remember_token' => $token,
            'user' => $user
        ]);
    }



    public function allUsers()
    {
        $users = AppUser::all();

        return response()->json([
            'message' => 'List of Users',
            'users' => $users
        ]);
    }


    public function singleUser(Request $request)
    {
        $user = $request->user()->load(['district', 'state', 'country', 'profession','mandal']);
        $cropIds = is_array($user->crop_id) ? $user->crop_id : json_decode($user->crop_id ?? '[]');
        $crops = Crop::whereIn('id', $cropIds)->get();
        
        $user->profile_image = $user->profile_image ? asset($user->profile_image) : null;
        
        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'form_name' => $user->form_name,
            'farm_quantity' => $user->farm_quantity,
            'size_unit' => $user->size_unit,
            'profile_image' => asset($user->profile_image),
            'country_code' => $user->country_code,
            'number' => $user->number,
            'current_location' => $user->current_location,
            'district' => $user->district->name ?? '-',
            'state' => $user->state->name ?? '-',
            'country' => $user->country->name ?? '-',
            'mandal' => $user->mandal->name ?? '-',
            'profession' => $user->profession->name ?? '-',
            'country_id' => $user->country_id,
            'state_id' => $user->state_id,
            'district_id' => $user->district_id,
            'mandal_id' => $user->mandal_id,
            'profession_id' => $user->profession_id,
            'status' => $user->status,
        ];

        
        $crops = $crops->map(function ($crop) {
            $crop->image = $crop->image ? asset($crop->image) : null;
            return $crop;
        });
        return response()->json([
            'status' => '200',
            'message' => 'User Data',
            'user' => $userData,
            'crops' => $crops
        ]);
    }
    
    public function logout(Request $request)
    {
        
        $user = $request->user();
        
        $user->currentAccessToken()->delete();
        
        $user->update([
            'device_id' => null,
            'device_token' => null,
        ]);

        return response()->json([
            'status' => '200',
            'message' => 'Logged out successfully'
        ]);
    }

    // Countries
    public function getCountries()
    {
        $countries = Countries::get();
        return response()->json([
            'status' => '200',
            'message' => 'Countries Fetched Successfully',
            'countries' => $countries
        ]);
    }

    public function getStates(Request $request)
    {
        $query = States::with('countries');
        
        if ($request->has('country_id')) {
            $query->where('country_id', $request->country_id);
        }
        
        $states = $query->latest()->get();

        if ($states->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No states found for the selected country.',
                'states' => []
            ]);
        }
        
        return response()->json([
            'status' => '200',
            'message' => 'States Fetched Successfully',
            'states' => $states
        ]);
    }

    // District
    public function getDistricts(Request $request)
    {
        $query = District::with(['state', 'country']);
        if ($request->has('states_id')) {
            $query->where('states_id', $request->states_id);
        }
        
        $districts = $query->latest()->get();

        if ($districts->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No districts found for the selected state.',
                'states' => []
            ]);
        }

        return response()->json([
            'status' => '200',
            'message' => 'Districts Fetched Successfully',
            'disctricts' => $districts
            
        ]);
    }

    // Mandal
    public function getMandals(Request $request)
    {
        $query = Mandal::with(['district', 'state', 'country']);
        
        if ($request->has('district_id')) {
            $query->where('district_id', $request->district_id);
        }
        
        $mandals = $query->latest()->get();

        if ($mandals->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No mandals found for the selected district.',
                'states' => []
            ]);
        }

        return response()->json([
            'status' => '200',
            'message' => 'Mandals Fetched Successfully',
            'mandals' => $mandals
        ]);
    }
    
    // Crop
    public function getCrop()
    {
        $crops = Crop::where('status', 'active')->latest()->get();
        $crops->transform(function ($crop) {
            $crop->image = asset($crop->image);
            return $crop;
        });
        
        return response()->json([
            'status' => '200',
            'message' => 'Crops Fetched Successfully',
            'crops' => $crops
        ]);
    }
    // Profession
    public function getProfession()
    {
        $professions = Profession::where('status', 'active')->latest()->get();
        return response()->json([
            'status' => '200',
            'message' => 'Professions Fetched Successfully',
            'professions' => $professions
        ]);
    }

    // updateProfile
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $cropIds = explode(',', $request->input('crop_id'));

        // print_r($cropIds);die;

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'form_name' => 'required|string|max:255',
            'size_unit' => 'required|in:acres,hectares',
            'farm_quantity' => 'required|string|max:255',
            'profile_image' => 'nullable|image',
            'district_id' => 'required|exists:districts,id',
            'state_id' => 'required|exists:states,id',
            'country_id' => 'required|exists:countries,id',
            'crop_id' => 'required',
            'profession_id' => 'required|exists:profession,id',
            'mandal_id' => 'required|exists:mandal,id',
            'current_location' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            $firstError = $validator->errors()->first(); 
            return response()->json([
                'status' => 422,
                'message' => $firstError
            ]);
        }

        foreach ($cropIds as $id) 
        {
            $id = trim($id); 
            if (!Crop::where('id', $id)->exists()) 
            {
                return response()->json(['error' => 'Invalid crop ID: ' . $id], 422);
            }
        }

        $data = [
            'name' => $request->input('name'),
            'form_name' => $request->input('form_name'),
            'farm_quantity' => $request->input('farm_quantity'),
            'size_unit' => $request->input('size_unit'),
            'district_id' => $request->input('district_id'),
            'state_id' => $request->input('state_id'),
            'country_id' => $request->input('country_id'),
            'crop_id' => json_encode($cropIds),
            'profession_id' => $request->input('profession_id'),
            'mandal_id' => $request->input('mandal_id'),
            'current_location' => $request->input('current_location'),
            'status'=>"active",
        ];

        // Handle image only if it's uploaded
        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $this->uploadImage($request->file('profile_image'), 'uploads/app_users');
        }

        $user->update($data);

        return response()->json([
            'status' => '200',
            'message' => 'Profile updated successfully',
            'user' => $user
        ]);
    }
    
    //aboutus app
    public function getAboutUs()
    {
        $about = AboutusApp::first();

        if ($about) 
        {
            return response()->json([
                'status' => '200',
                'message' => 'About Us content fetched successfully.',
                'aboutus' => [
                    'title' => $about->title,
                    'description' => strip_tags($about->description),
                ],
            ]);
        }

        return response()->json([
            'status' => '404',
            'message' => 'About Us content not found.',
            'aboutus' => null,
        ], 404);
    }

    public function getTermsdata()
    {
        $terms = TermsConditions::first();

        if ($terms) 
        {
            return response()->json([
                'status' => '200',
                'message' => 'Terms&Conditions fetched successfully.',
                'terms' => [
                    'title' => $terms->title,
                    'description' => strip_tags($terms->description),
                ],
            ]);
        }

        return response()->json([
            'status' => '404',
            'message' => 'Terms&Conditions Content not found.',
            'terms' => null,
        ], 404);
    }

    public function getDisclaimer()
    {
        $disclaimer = Disclaimer::first();

        if ($disclaimer) 
        {
            return response()->json([
                'status' => '200',
                'message' => 'Disclaimer fetched successfully.',
                'disclaimer' => [
                    'title' => $disclaimer->title,
                    'description' => strip_tags($disclaimer->description),
                ],
            ]);
        }

        return response()->json([
            'status' => '404',
            'message' => 'Disclaimer Content not found.',
            'disclaimer' => null,
        ], 404);
    }

    public function getSupportdata()
    {
        $support = SiteSettings::select('support_title', 'support_description', 'email', 'phone', 'whatsapp')->first();

        if ($support) {
            return response()->json([
                'status' => '200',
                'message' => 'Support data fetched successfully.',
                'support' => [
                    'title' => $support->support_title,
                    'description' => strip_tags($support->support_description),
                    'email' => $support->email,
                    'phone' => $support->phone,
                    'whatsapp' => $support->whatsapp,
                ],
            ]);
        }   

        return response()->json([
            'status' => '404',
            'message' => 'Support data not found.',
            'support' => null,
        ], 404);
    }

    //Events List
    public function getEvents(Request $request)
    {
        $query = Event::query();

        $query->where('status', 'active');

        $titleSearch = $request->input('title_search'); 

        if (!empty($titleSearch)) 
        {
            $query->where('title', 'like', '%' . $titleSearch . '%');
        }

        $events = $query->orderBy('priority_order', 'asc')->get();

        $events->transform(function ($events) {
            $events->image = asset($events->image);
            return $events;
        });

        if ($events->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No active events found.',
                'events' => []
            ],204);
        }

        return response()->json([
            'status' => '200',
            'message' => 'Events fetched successfully.',
            'events' => $events
        ]);
    }

    //Sub Events List
    public function getSubEvents(Request $request)
    {
        
        if (!$request->has('events_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'events_id is required.',
                'sub_events' => []
            ],400);
        }

        $eventExists = Event::where('id', $request->events_id)->exists();
        if (!$eventExists) {
            return response()->json([
                'status' => '404',
                'message' => 'Invalid events_id. No such Event exists.',
                'sub_events' => []
            ],404);
        }

        $query = SubEvent::where('status', 'approved')->where('events_id', $request->events_id);

        
        if ($request->filled('title_search')) {
            $query->where('title', 'like', '%' . $request->title_search . '%');
        }

        if ($request->filled('location_text')) {
            $query->where('location_text', 'like', '%' . $request->location_text . '%');
        }

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->where(function ($q) use ($request) {
                $q->where(function ($q1) use ($request) {
                    $q1->whereDate('from_date', '<=', $request->to_date)
                    ->whereDate('to_date', '>=', $request->from_date);
                });
            });
        }


        
        $subEvents = $query->orderBy('created_at', 'desc')->get();

        $filtered = $subEvents->filter(function ($item) {
            if ($item->user_id == 0) return true;

            $user = AppUser::find($item->user_id);
            return $user && $user->status === 'active';
        });

        $final = $filtered->transform(function ($item) {
            $item->image_count = 0;
            $item->description = strip_tags($item->description);

            $item->from_date_formatted = Carbon::parse($item->from_date)->format('Y-m-d');
            $item->to_date_formatted = Carbon::parse($item->to_date)->format('Y-m-d');
            
            $currentDate = Carbon::now()->format('Y-m-d');
            $from = Carbon::parse($item->from_date)->format('Y-m-d');
            $to = Carbon::parse($item->to_date)->format('Y-m-d');
            
            if ($to < $currentDate) {
                $item->event_status = 'Completed';
            } elseif ($from <= $currentDate && $to >= $currentDate) {
                $item->event_status = 'Ongoing';
            } else {
                $item->event_status = 'Upcoming';
            }

            if ($item->user_id == 0) {
                $item->added_by = 'Admin';
            } else {
                $user = AppUser::find($item->user_id);
                $item->added_by = $user ? $user->name : 'Unknown';
            }
            // print_r($item->images);die;   

            if (!empty($item->images)) {
                $decoded = json_decode($item->images, true);
                // print_r($decoded);die;
                if (is_array($decoded)) {
                    $imagesArray = array_map(function ($path) {
                        return asset(str_replace('\\/', '/', $path));
                    }, $decoded);

                    $item->images = $imagesArray;
                    $item->image_count = count($imagesArray);
                }
            }

            return $item;
        })->values(); 


        if ($final->isEmpty()) {
            return response()->json([
                'status' => '201',
                'message' => 'No sub-events found.',
                'sub_events' => []
            ],201);
        }

        return response()->json([
            'status' => '200',
            'message' => 'Sub-events fetched successfully.',
            'sub_events' => $final
        ]);
    }

    //Single Sub Event
    public function getSingleSubEvent(Request $request)
    {
        if (!$request->has('event_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'Sub-event id is required.',
                'sub_event' => null
            ],400);
        }

        $subEvent = SubEvent::where('id', $request->event_id)->first();
        

        if (!$subEvent) {
            return response()->json([
                'status' => '204',
                'message' => 'Sub-event not found.',
                'sub_event' => null
            ],204);
        }

        
        $subEvent->description = strip_tags($subEvent->description);
        $subEvent->from_date_formatted = Carbon::parse($subEvent->from_date)->format('Y-m-d');
        $subEvent->to_date_formatted = Carbon::parse($subEvent->to_date)->format('Y-m-d');
        $subEvent->added_by = $subEvent->user_id == 0 ? 'Admin' : (AppUser::find($subEvent->user_id)->name ?? 'Unknown');
        $subEvent->added_by_id = $subEvent->user_id;
        $subEvent->image_count = 0;
        if (!empty($subEvent->images)) {
            $decoded = json_decode($subEvent->images, true);
            if (is_array($decoded)) {
                $imagesArray = array_map(function ($path) {
                    return asset(str_replace('\\/', '/', $path));
                }, $decoded);

                $subEvent->images = $imagesArray;
                $subEvent->image_count = count($imagesArray);
            }
        } else {
            $subEvent->images = [];
        }

        return response()->json([
            'status' => '200',
            'message' => 'Sub-event fetched successfully.',
            'sub_event' => $subEvent
        ]);
    }

    //AgriGuide Categories
    public function getAgriGuideCategories(Request $request)
    {
        $query = AgriGuideCategory::query();

        $query->where('status', 'active');

        $titleSearch = $request->input('title_search'); 

        if (!empty($titleSearch)) 
        {
            $query->where('title', 'like', '%' . $titleSearch . '%');
        }

        $categories = $query->orderBy('priority_order', 'asc')->get();

        $categories->transform(function ($categories) {
            $categories->image = asset($categories->image);
            return $categories;
        });

        if ($categories->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No active categories found.',
                'categories' => []
            ],204);
        }

        return response()->json([
            'status' => '200',
            'message' => 'categories fetched successfully.',
            'categories' => $categories
        ]);
    }

    //AgriGuide Pdfs
    public function getAgriGuidePdfs(Request $request)
    {
        
        if (!$request->has('category_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'category id is required.',
                'pdfs' => []
            ],400);
        }

        $categoryExists = AgriGuideCategory::where('id', $request->category_id)->exists();
        if (!$categoryExists) {
            return response()->json([
                'status' => '404',
                'message' => 'Invalid category_id. No such Category exists.',
                'pdfs' => []
            ],404);
        }

        $query = AgriGuidePdf::query();
        $query->where('category_id', $request->category_id)->where('status', 'approved');

        $pdfs = $query->orderBy('created_at', 'desc')->get();

        $pdfs = $pdfs->filter(function ($item) {
            if ($item->user_id == 0) {
                return true; 
            }
            $user = AppUser::find($item->user_id);
            return $user && $user->status === 'active';
        })->values();

        $pdfs->transform(function ($pdfs) {
            $pdfs->pdf_file = asset($pdfs->pdf_file);
            $pdfs->added_by_id = $pdfs->user_id;
            if ($pdfs->user_id == 0) {
                
                $pdfs->added_by = 'Admin';
            } else {
                $user = AppUser::find($pdfs->user_id);
                $pdfs->added_by = $user ? $user->name : 'Unknown';
            }
            return $pdfs;
        });

        if ($pdfs->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No active pdfs found.',
                'pdfs' => []
            ],204);
        }

        return response()->json([
            'status' => '200',
            'message' => 'pdfs fetched successfully.',
            'pdfs' => $pdfs
        ]);
        
    }

    //AgriGuide Videos
    public function getAgriGuideVideos(Request $request)
    {
        if (!$request->has('category_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'category id is required.',
                'videos' => []
            ], 400);
        }
    
        $categoryExists = AgriGuideCategory::where('id', $request->category_id)->exists();
        if (!$categoryExists) {
            return response()->json([
                'status' => '404',
                'message' => 'Invalid category_id. No such Category exists.',
                'videos' => []
            ], 404);
        }
    
        $query = AgriGuideVideo::query();
        $query->where('category_id', $request->category_id)->where('status', 'approved');
        $videos = $query->orderBy('created_at', 'desc')->get();

        $videos = $videos->filter(function ($item) {
            if ($item->user_id == 0) {
                return true; 
            }
            $user = AppUser::find($item->user_id);
            return $user && $user->status === 'active';
        })->values();

        
        
        $videos->transform(function ($video) {
            $video->thumbnail = null;
            $video->embed_url = null;
            $video->video_id = null;
            $video->channel_name = null;
            $video->channel_logo = "https://www.google.com/s2/favicons?domain=www.youtube.com"; // fallback
            $video->added_by_id = $video->user_id;
            if ($video->user_id == 0) {
                $video->added_by = 'Admin';
            } else {
                $user = AppUser::find($video->user_id);
                $video->added_by = $user ? $user->name : 'Unknown';
            }
            // Extract YouTube video ID
            if (preg_match('/youtu\.be\/([^?&]+)/', $video->video_link, $matches)) {
                $videoId = $matches[1];
            } elseif (preg_match('/youtube\.com.*[?&]v=([^&]+)/', $video->video_link, $matches)) {
                $videoId = $matches[1];
            } else {
                $videoId = null;
            }
    
            if ($videoId) {
                $video->video_id = $videoId;
                $video->embed_url = "https://www.youtube.com/embed/{$videoId}";
                $video->mp4_placeholder = "https://www.youtube.com/watch?v={$videoId}";
                $video->thumbnail = "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg";
    
                // Get channel name from YouTube oEmbed
                $oEmbedUrl = 'https://www.youtube.com/oembed?url=' . urlencode($video->video_link) . '&format=json';
    
                try {
                    $oEmbedResponse = @file_get_contents($oEmbedUrl);
                    if ($oEmbedResponse) {
                        $oEmbedData = json_decode($oEmbedResponse, true);
                        if (isset($oEmbedData['author_name'])) {
                            $video->channel_name = $oEmbedData['author_name'];
                        }
                    }
                } catch (\Exception $e) {
                    // skip if error occurs
                }
            }
    
            
            return $video;
        });
    
        if ($videos->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No active videos found.',
                'videos' => []
            ], 204);
        }
    
        return response()->json([
            'status' => '200',
            'message' => 'Videos fetched successfully.',
            'videos' => $videos
        ]);
    }

    //Crop Essentials
    public function getCropEssentials(Request $request)
    {
        $query = CropEssential::query();

        $query->where('status', 'approved');

        $titleSearch = $request->input('brand_name'); 

        if (!empty($titleSearch)) 
        {
            $query->where('brand_name', 'like', '%' . $titleSearch . '%');
        }

        $crop_essentials = $query->latest()->get();
        
        //here checking the profile is active or inactive(only active profile records will be included)
        $crop_essentials = $crop_essentials->filter(function ($item) {
            if ($item->user_id == 0) {
                return true; // Admin added, always include
            }
            $user = AppUser::find($item->user_id);
            return $user && $user->status === 'active';
        })->values(); // reindex the collection


        $crop_essentials->transform(function ($crop_essentials) {
            $crop_essentials->image = asset($crop_essentials->image);
            $crop_essentials->added_by_id = $crop_essentials->user_id;
            
            if ($crop_essentials->user_id == 0) 
            {
                $crop_essentials->added_by = 'Admin';
            } 
            else 
            {
                $user = AppUser::find($crop_essentials->user_id);
                $crop_essentials->added_by = $user ? $user->name : 'Unknown';
            }
            return $crop_essentials;
        });

        if ($crop_essentials->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No approved crop essentials found.',
                'crop_essentials' => []
            ]);
        }

        return response()->json([
            'status' => '200',
            'message' => 'Crop Essentials fetched successfully.',
            'crop_essentials' => $crop_essentials
        ]);
    }

    //Agri Support Categories
    public function getAgriSupportCategories(Request $request)
    {
        $query = AgriSupportCategory::query();

        $query->where('status', 'active');

        $titleSearch = $request->input('title_search'); 

        if (!empty($titleSearch)) 
        {
            $query->where('title', 'like', '%' . $titleSearch . '%');
        }

        $categories = $query->orderBy('priority_order', 'asc')->get();

        $categories->transform(function ($categories) {
            $categories->image = asset($categories->image);
            return $categories;
        });

        if ($categories->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No active categories found.',
                'agri_support_categories' => []
            ]);
        }

        return response()->json([
            'status' => '200',
            'message' => 'categories fetched successfully.',
            'agri_support_categories' => $categories
        ]);
    }

    //Agri Support Subcategories
    public function getAgriSupportSubCategories(Request $request)
    {
        
        if (!$request->has('category_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'Category Id is required.',
                'agri_support_sub_categories' => []
            ],400);
        }

        $category = AgriSupportCategory::find($request->category_id);
        if (!$category) {
            return response()->json([
                'status' => '404',
                'message' => 'Invalid Category Id. No such Category exists.',
                'agri_support_sub_categories' => []
            ],404);
        }

        if (strtolower($category->status) !== 'active') {
            return response()->json([
                'status' => '403',
                'message' => 'Category is inactive.',
                'agri_support_sub_categories' => []
            ], 403);
        }
        
        $query = AgriSupportSubCategory::where('status', 'approved')
                ->where('category_id', $request->category_id);
        

        
        if ($request->filled('title_search')) {
            $query->where('title', 'like', '%' . $request->title_search . '%');
        }

        $SubCategories = $query->orderBy('created_at', 'desc')->get();

        $filtered = $SubCategories->filter(function ($sub) {
            if ($sub->user_id == 0) {
                return true; // Allow Admin-added
            }

            $user = AppUser::find($sub->user_id);
            return $user && $user->status === 'active';
        });

        $result = $filtered->map(function ($sub) {
            $sub->description = Str::limit(strip_tags($sub->description), 70, '...');
            $sub->image = asset($sub->image);
            $sub->added_by = $sub->user_id == 0
                ? 'Admin'
                : (AppUser::find($sub->user_id)->name ?? 'Unknown');
            return $sub;
        })->values();


        if ($result->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No approved sub-categories found.',
                'agri_support_sub_categories' => []
            ]);
        }

        return response()->json([
            'status' => '200',
            'message' => 'Sub-categories fetched successfully.',
            'agri_support_sub_categories' => $result
        ]);
    }

    // Agri Support Single sub-Category
    public function getSingleAgriSupportSubCategory(Request $request)
    {
        if (!$request->has('subcategory_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'Sub-category id is required.',
                'agri_support_sub_category' => null
            ],400);
        }

        $subCategory = AgriSupportSubCategory::find($request->subcategory_id);

        if (!$subCategory) {
            return response()->json([
                'status' => '400',
                'message' => 'Sub-category not found.',
                'agri_support_sub_category' => null
            ], 400);
        }

        $subCategory->description = strip_tags($subCategory->description);
        $subCategory->image = $subCategory->image ? asset($subCategory->image) : null;
        $subCategory->added_by = $subCategory->user_id == 0 ? 'Admin' : (AppUser::find($subCategory->user_id)->name ?? 'Unknown');
        $subCategory->added_by_id = $subCategory->user_id;

        return response()->json([
            'status' => '200',
            'message' => 'Sub-category fetched successfully.',
            'agri_support_sub_category' => $subCategory
        ]);
    }

    //Agri News List
    public function getAgriNewsData(Request $request)
    {
        $query = AgriNews::query();

        $query->where('status', 'approved');

        $titleSearch = $request->input('title_search'); 

        if (!empty($titleSearch)) 
        {
            $query->where('title', 'like', '%' . $titleSearch . '%');
        }

        $categories = $query->latest()->get();

        $categories = $categories->filter(function ($item) {
            if ($item->user_id == 0) {
                return true; // Admin added, always include
            }
            $user = AppUser::find($item->user_id);
            return $user && $user->status === 'active';
        })->values();

        $categories->transform(function ($categories) {
            $categories->description = strip_tags($categories->description);
            $categories->image = asset($categories->image);
            $categories->links = strip_tags($categories->links);
            $categories->created_at_formatted = Carbon::parse($categories->created_at)->format('j M Y');
            $categories->time_formatted = Carbon::parse($categories->created_at)->format('g:i a');
            if ($categories->user_id == 0) 
            {
                $categories->added_by = 'Admin';
            } 
            else 
            {
                $user = AppUser::find($categories->user_id);
                $categories->added_by = $user ? $user->name : 'Unknown';
            }
            return $categories;
        });

        if ($categories->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No active news list found.',
                'agri_news_categories' => []
            ]);
        }

        return response()->json([
            'status' => '200',
            'message' => 'news list fetched successfully.',
            'agri_news_categories' => $categories
        ]);
    }

    // Agri Single News
    public function getSingleAgriNews(Request $request)
    {
        if (!$request->has('news_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'news id is required.',
                'agri_news' => null
            ],400);
        }

        $query = AgriNews::query();
        $query->where('id', $request->news_id);

        $newsdata = $query->first();
        if (!$newsdata) {
            return response()->json([
                'status' => '204',
                'message' => 'News not found.',
                'agri_news' => null
            ], 204);
        }

        $newsdata->description = strip_tags($newsdata->description);
        $newsdata->created_at_formatted = Carbon::parse($newsdata->created_at)->format('j M Y g:i a');
        $newsdata->image = $newsdata->image ? asset($newsdata->image) : null;
        $newsdata->links = strip_tags($newsdata->links);
        $newsdata->added_by_id= $newsdata->user_id;

        if ($newsdata->user_id == 0) 
        {
            $newsdata->added_by = 'Admin';
        } 
        else 
        {
            $user = AppUser::find($newsdata->user_id);
            $newsdata->added_by = $user ? $user->name : 'Unknown';
        }

        return response()->json([
            'status' => '200',
            'message' => 'Agri News fetched successfully.',
            'agri_news' => $newsdata
        ]);
    }

    //Tradehub Categories
    public function getTradehubCategories()
    {
        $categories = TradehubCategories::where('status','active')->get();
        return response()->json([
            'status' => '200',
            'message' => 'Categories Fetched Successfully',
            'tradehub_categories' => $categories
        ]);
    }

    //Tradehub Subcategories with category
    public function getTradehubSubCategories(Request $request)
    {
        if (!$request->has('tradehub_cat_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'tradehub category is required.'
            ], 400);
        }

        $category = TradehubCategories::where('id', $request->tradehub_cat_id)
                ->where('status', 'active')
                ->first();

        if (!$category) {
            return response()->json([
                'status' => '404',
                'message' => 'The specified tradehub_cat_id does not exist or is not active.'
            ], 404);
        }

        $query = TradehubSubCategories::with('Tradecat')
                    ->where('tradehub_cat_id', $request->tradehub_cat_id)
                    ->where('status', 'active');

        $subCategories = $query->latest()->get();

        if ($subCategories->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No subcategories found for the selected category.'
            ]);
        }

        return response()->json([
            'status' => '200',
            'message' => 'Subcategories fetched successfully',
            'tradehub_sub_categories' => $subCategories
        ]);
    }

    //Tradehub inner categories list
    public function getTradehubInnerCategories(Request $request)
    {
        if (!$request->has('tradehub_subcat_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'tradehub_subcat_id is required.'
            ], 400);
        }

        
        $subCategory = TradehubSubCategories::where('id', $request->tradehub_subcat_id)
                        ->where('status', 'active')
                        ->first();

        if (!$subCategory) {
            return response()->json([
                'status' => '404',
                'message' => 'The specified tradehub_subcat_id does not exist or is not active.'
            ], 404);
        }

        
        $innerCategories = TradehubInnerCategories::with(['Tradecat', 'Tradesub'])
                            ->where('tradehub_subcat_id', $request->tradehub_subcat_id)
                            ->where('status', 'active')
                            ->latest()
                            ->get();

        if ($innerCategories->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No inner categories found for the selected subcategory.'
            ]);
        }

        return response()->json([
            'status' => '200',
            'message' => 'Inner categories fetched successfully',
            'tradehub_inner_categories_list' => $innerCategories
        ]);
    }

   
    //Tardehub Sub With Inner Categories
    public function getInnerbasedonCategory(Request $request)
    {
        if (!$request->has('category_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'category id is required.',
                'category_based_subdata' => null
            ], 400);
        }

        $category = TradehubCategories::find($request->category_id);

        if (!$category) {
            return response()->json([
                'status' => '400',
                'message' => 'Category not found.',
                'category_based_subdata' => null
            ], 400);
        }

        if ($category->status !== 'active') {
            return response()->json([
                'status' => '400',
                'message' => 'Inactive category.',
                'category_based_subdata' => null
            ], 400);
        }

        // Get active subcategories for this category
        $subcategories = TradehubSubCategories::where('tradehub_cat_id', $category->id)
            ->where('status', 'active')
            ->get();

        $search = $request->input('name_search');

        $result = [];

        foreach ($subcategories as $subcat) {
            // Get active inner categories for this subcategory, optionally filter by search
            $innerCategoriesQuery = TradehubInnerCategories::where('tradehub_subcat_id', $subcat->id)
                ->where('status', 'active');

            if ($search) {
                $innerCategoriesQuery->where('name', 'like', '%' . $search . '%');
            }

            $innerCategories = $innerCategoriesQuery->get(['id', 'name', 'image'])->map(function ($item) {
                $item->image = $item->image ? asset($item->image) : null;
                return $item;
            });

            $result[] = [
                'subcategory_id' => $subcat->id,
                'subcategory_name' => $subcat->name,
                'inner_categories' => $innerCategories
            ];
        }

        return response()->json([
            'status' => '200',
            'message' => 'Data fetched successfully.',
            'subcategory_with_inner_category' => [
                'category_id' => $category->id,
                'category_name' => $category->name,
                'subcategories' => $result
            ]
        ]);
    }


    //Tardehub All Inner Categories
    public function getInnerlistbasedonSubcategory(Request $request)
    {
        if (!$request->has('inner_category_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'Inner category id is required.',
                'inner_categories' => null
            ], 400);
        }

        $innercategory = TradehubInnerCategories::find($request->inner_category_id);

        if (!$innercategory) {
            return response()->json([
                'status' => '400',
                'message' => 'Inner Category not found.',
                'inner_categories' => null
            ], 400);
        }

        if ($innercategory->status !== 'active') {
            return response()->json([
                'status' => '400',
                'message' => 'Inactive Inner category.',
                'inner_categories' => null
            ], 400);
        }

        $query = TradehubInnerSubCategories::where('tradehub_inner_cat_id', $innercategory->id)->where('status', 'approved');

        if ($request->filled('name_search')) {
            $query->where('name', 'like', '%' . $request->input('name_search') . '%');
        }

        $innersubcategories = $query->latest()->get();

        $filtered = $innersubcategories->filter(function ($item) {
            if ($item->user_id == 0) return true;

            $user = AppUser::find($item->user_id);
            return $user && $user->status === 'active';
        });

        $result = [];

        foreach ($filtered as $subcat) {
            $images = [];
            if ($subcat->images) {
                $imgArr = json_decode($subcat->images, true);
                if (is_array($imgArr)) {
                    foreach ($imgArr as $img) {
                        $images[] = asset($img);
                    }
                }
            }

            if ($subcat->user_id == 0) {
                $added_by = 'Admin';
            } else {
                $user = AppUser::find($subcat->user_id);
                $added_by = $user ? $user->name : 'Unknown';
            }
    
            $result[] = [
                'id' => $subcat->id,
                'name' => $subcat->name,
                'description' => strip_tags($subcat->description),
                'images' => $images,
                'price' => $subcat->price,
                'currency' => $subcat->currency,
                'quantity_available' => $subcat->quantity_available,
                'quantity_weight' => $subcat->quantity_weight,
                'location_url' => $subcat->location_url,
                'location_text' => $subcat->location_text,
                'added_by'  => $added_by,
            ];
        }

        return response()->json([
            'status' => '200',
            'message' => 'Data fetched successfully.',
            'inner_category_list' => [
                'inner_category_id' => $innercategory->id,
                'inner_category_name' => $innercategory->name,
                'inner_subcategories' => $result
            ]
        ]);
    }

    //Tradehub Single inner Sub data
    public function getSingleInnerSubcategory(Request $request)
    {
        if (!$request->has('inner_sub_category_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'Inner sub category id is required.',
                'single_inner_category_data' => null
            ], 400);
        }

        $innersub = TradehubInnerSubCategories::find($request->inner_sub_category_id);

        if (!$innersub) {
            return response()->json([
                'status' => '400',
                'message' => 'Inner Sub Category not found.',
                'single_inner_category_data' => null
            ], 400);
        }

        if ($innersub->status !== 'approved') {
            return response()->json([
                'status' => '400',
                'message' => 'Inactive Inner Sub Category.',
                'single_inner_category_data' => null
            ], 400);
        }

        $innercategory = TradehubInnerCategories::find($innersub->tradehub_inner_cat_id);
        $inner_category_name = $innercategory ? $innercategory->name : null;
        
        $innersub->added_by = $innersub->user_id == 0 ? 'Admin' : (AppUser::find($innersub->user_id)->name ?? 'Unknown');

        $innersub->added_by_id = $innersub->user_id == 0 ? '0' : $innersub->user_id;

        if ($innersub->user_id == 0) {
            
            $adminUser = User::find(1);

            $innersub->added_by_image = ($adminUser && $adminUser->profile_image)
                ? asset($adminUser->profile_image)
                : null;
                
        } else {
            $user = AppUser::find($innersub->user_id);
            $innersub->added_by_image = $user ? asset($user->profile_image) : null;
        }

        // Decode images and convert to asset URLs
        $images = [];
        if ($innersub->images) {
            $imgArr = json_decode($innersub->images, true);
            if (is_array($imgArr)) {
                foreach ($imgArr as $img) {
                    $images[] = asset($img);
                }
            }
        }

        $data = [
            'id' => $innersub->id,
            'name' => $innersub->name,
            'description' => strip_tags($innersub->description),
            'images' => $images,
            'price' => $innersub->price,
            'currency' => $innersub->currency,
            'quantity_available' => $innersub->quantity_available,
            'quantity_weight' => $innersub->quantity_weight,
            'location_url' => $innersub->location_url,
            'location_text' => $innersub->location_text,
            'added_by' => $innersub->added_by,
            'added_by_id' => $innersub->added_by_id,
            'added_by_image' => $innersub->added_by_image,
        ];

        return response()->json([
            'status' => '200',
            'message' => 'Data fetched successfully.',
            'single_inner_category' => [
                'inner_category_name' => $inner_category_name,
                'single_inner_category_data' => $data
            ]
        ]);
    }

    //Warehouse Categories
    public function getWarehouseCategories(Request $request)
    {
        $query = WarehouseCategories::query();

        $query->where('status', 'active');

        $titleSearch = $request->input('title_search'); 

        if (!empty($titleSearch)) 
        {
            $query->where('title', 'like', '%' . $titleSearch . '%');
        }

        
        $warehousecategories = $query->orderBy('priority_order', 'asc')->get();

        $warehousecategories->transform(function ($warehousecategories) {
            $warehousecategories->image = asset($warehousecategories->image);
            return $warehousecategories;
        });

        if (!empty($titleSearch) && $warehousecategories->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No warehouse categories found for your search.'
            ]);
        }
        
        if ($warehousecategories->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No active warehousecategories found.'
            ]);
        }

        return response()->json([
            'status' => '200',
            'message' => 'Warehouse Categories fetched successfully.',
            'warehouse_categories' => $warehousecategories
        ]);
    }

    //Warehouse SubCategories
    public function getWarehouseSubCategories(Request $request)
    {
        
        if (!$request->has('category_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'category_id is required.',
                'warehouse_sub_categories' => []
            ],400);
        }

        $warehousecategoryExists = WarehouseCategories::find($request->category_id);
        if (!$warehousecategoryExists) {
            return response()->json([
                'status' => '404',
                'message' => 'Invalid category_id. No such warehouse category exists.',
                'warehouse_sub_categories' => []
            ],404);
        }

        $query = WarehouseSubCategories::where('category_id', $request->category_id)->where('status', 'approved');

        
        if ($request->filled('title_search')) {
            $query->where('title', 'like', '%' . $request->title_search . '%');
        }

        
        $WarehouseSubCategories = $query->orderBy('created_at', 'desc')->get();


        $filtered = $WarehouseSubCategories->filter(function ($item) {
            if ($item->user_id == 0) return true;

            $user = AppUser::find($item->user_id);
            return $user && $user->status === 'active';
        });

        $final = $filtered->transform(function ($sub_categories) {
            $sub_categories->image_count = 0;
            $sub_categories->description = Str::limit(strip_tags($sub_categories->description), 100);

            if ($sub_categories->user_id == 0) {
                $sub_categories->added_by = 'Admin';
            } else {
                $user = AppUser::find($sub_categories->user_id);
                $sub_categories->added_by = $user ? $user->name : 'Unknown';
            }


            if (!empty($sub_categories->images)) {
                $decoded = json_decode($sub_categories->images, true);
                // print_r($decoded);die;
                if (is_array($decoded)) {
                    $imagesArray = array_map(function ($path) {
                        return asset(str_replace('\\/', '/', $path));
                    }, $decoded);

                    $sub_categories->images = $imagesArray;
                    $sub_categories->image_count = count($imagesArray);
                }
            }

            return $sub_categories;
        })->values();


        if ($final->isEmpty()) {
            return response()->json([
                'status' => '201',
                'message' => 'No warehouse sub categories found.',
                'warehouse_sub_categories' => []
            ],201);
        }

        return response()->json([
            'status' => '200',
            'category_id' => $warehousecategoryExists->id,
            'category_name' => $warehousecategoryExists->title,
            'message' => 'Warehouse Subcategories fetched successfully.',
            'warehouse_sub_categories' => $final
        ]);
    }

    //Single Warehouse SubCategory Data
    public function getSingleWarehouseSubCategory(Request $request)
    {
        if (!$request->has('subcategory_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'Warehouse Sub Category id is required.',
                'warehouse_sub_category' => null
            ],400);
        }

        $subcategory = WarehouseSubCategories::where('id', $request->subcategory_id)->first();
        

        if (!$subcategory) {
            return response()->json([
                'status' => '204',
                'message' => 'Warehouse Sub Category not found.',
                'warehouse_sub_category' => null
            ]);
        }

        
        $subcategory->description = strip_tags($subcategory->description);
        $subcategory->image_count = 0;
        if (!empty($subcategory->images)) {
            $decoded = json_decode($subcategory->images, true);
            if (is_array($decoded)) {
                $imagesArray = array_map(function ($path) {
                    return asset(str_replace('\\/', '/', $path));
                }, $decoded);

                $subcategory->images = $imagesArray;
                $subcategory->image_count = count($imagesArray);
            }
        } else {
            $subcategory->images = [];
        }

        $category = WarehouseCategories::find($subcategory->category_id);
        $subcategory->category_name = $category ? $category->title : null;

        $subcategory->added_by = $subcategory->user_id == 0 ? 'Admin' : (AppUser::find($subcategory->user_id)->name ?? 'Unknown');
        $subcategory->added_by_id = $subcategory->user_id == 0 ? '0' : $subcategory->user_id;

        if ($subcategory->user_id == 0) {
            
            $adminUser = User::find(1);

            $subcategory->added_by_image = ($adminUser && $adminUser->profile_image)
                ? asset($adminUser->profile_image)
                : null;
        } else {
            $user = AppUser::find($subcategory->user_id);
            $subcategory->added_by_image = $user ? asset($user->profile_image) : null;
        }

        return response()->json([
            'status' => '200',
            'message' => 'Warehouse Sub Category fetched successfully.',
            'warehouse_sub_category' => $subcategory
        ]);
    }

    //User based add crop essential
    public function addUserbasedCropEssential(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user is required.'
            ],400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:app_users,id',
            'brand_name' => 'required|string|max:255',
            'brand_link' => 'required|url',
            'image' => 'required|image',
        ]);


        if ($validator->fails()) {
            $firstError = $validator->errors()->first(); 
            return response()->json([
                'status' => 422,
                'message' => $firstError
            ]);
        }
        

        $data = [
            'user_id' => $request->user_id,
            'brand_name' => $request->brand_name,
            'brand_link' => $request->brand_link,
            'status' => 'pending', 
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/crop_essentials');
        }

        $cropEssential = CropEssential::create($data);

        return response()->json([
            'status' => '200',
            'message' => 'Crop Essential Added Successfully, Please Wait For the Admin Approval.',
            'crop_essential' => $cropEssential
        ]);
    }

    //user based update crop essential
    public function updateUserbasedCropEssential(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user is required.'
            ],400);
        }
        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('crop_essential_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'crop essential id is required.'
            ],400);
        }

        $cropEssential = CropEssential::find($request->crop_essential_id);

         if (!$cropEssential) {
            return response()->json([
                'status' => '404',
                'message' => 'Crop Essential not found.'
            ], 404);
        }

        if ($cropEssential->user_id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        
        $validator = Validator::make($request->all(), [
            'crop_essential_id' => 'required|exists:crop_essentials,id',
            'user_id' => 'required|exists:app_users,id',
            'brand_name' => 'nullable|string|max:255',
            'brand_link' => 'nullable|url',
            'image' => 'nullable|image',
        ]);

        if ($validator->fails()) {
            $firstError = $validator->errors()->first(); 
            return response()->json([
                'status' => 422,
                'message' => $firstError
            ]);
        }


        $data = [
            'status' => 'pending',
        ];

        if ($request->filled('brand_name')) {
            $data['brand_name'] = $request->brand_name;
        }

        if ($request->filled('brand_link')) {
            $data['brand_link'] = $request->brand_link;
        }

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/crop_essentials');
        }

        $cropEssential->update($data);

        return response()->json([
            'status' => '200',
            'message' => 'Crop Essential Updated Successfully, Please Wait For the Admin Approval.',
            'crop_essential' => $cropEssential->fresh()
        ]);
    }

    //user based single crop essential
    public function getUserbasedSingleCropEssential(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user is required.'
            ],400);
        }
        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('crop_essential_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'crop essential id is required.'
            ],400);
        }

        $cropEssential = CropEssential::find($request->crop_essential_id);

         if (!$cropEssential) {
            return response()->json([
                'status' => '404',
                'message' => 'Crop Essential not found.'
            ], 404);
        }

        if ($cropEssential->user_id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }


        $cropEssential->image = $cropEssential->image ? asset($cropEssential->image) : null;
        $cropEssential->brand_link = strip_tags($cropEssential->brand_link);
        $cropEssential->status = ucfirst($cropEssential->status);

        $user = AppUser::find($cropEssential->user_id);
        $cropEssential->added_by = $user ? $user->name : 'Unknown';

        return response()->json([
            'status' => '200',
            'message' => 'Crop Essential fetched successfully.',
            'user_based_single_crop_essential' => $cropEssential
        ]);
    }


    //user based crop essentials
    public function getUserbasedCropEssentials(Request $request)
    {

        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user is required.'
            ],400);
        }
        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        $query = CropEssential::where('user_id', $request->user_id);

        $titleSearch = $request->input('brand_name'); 

        if (!empty($titleSearch)) 
        {
            $query->where('brand_name', 'like', '%' . $titleSearch . '%');
        }

        $crop_essentials = $query->latest()->get();

        $crop_essentials->transform(function ($crop_essentials) {
            $crop_essentials->image = asset($crop_essentials->image);
            $crop_essentials->status = ucfirst($crop_essentials->status);
            
            $user = AppUser::find($crop_essentials->user_id);
            $crop_essentials->added_by = $user ? $user->name : 'Unknown';
            
            return $crop_essentials;
        });

        if ($crop_essentials->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No crop essentials found added by you.',
                'crop_essentials' => []
            ]);
        }

        return response()->json([
            'status' => '200',
            'message' => 'Crop Essentials fetched successfully.',
            'crop_essentials' => $crop_essentials
        ]);
    }

    //userbased add agri news
    public function addUserbasedAgriNews(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user is required.'
            ],400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:app_users,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'links' => 'required|url',
            'image' => 'required|image',
        ], [
            'title.max' => 'Headline must not exceed 255 characters.',
        ]);
        
        if ($validator->fails()) {
            $firstError = $validator->errors()->first();
            return response()->json([
                'status' => 422,
                'message' => $firstError
            ]);
        }
        

        $data = [
            'user_id' => $request->user_id,
            'title' => $request->title,
            'description' => $request->description,
            'links' => $request->links,
            'status' => 'pending',
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/agrinews');
        }

        $agri_news = AgriNews::create($data);

        return response()->json([
            'status' => '200',
            'message' => 'Agri News Added Successfully, Please Wait For the Admin Approval.',
            'user_based_agri_news' => $agri_news
        ]);
    }

    //userbased update agri news
    public function updateUserbasedAgriNews(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user is required.'
            ],400);
        }
        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('agri_news_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'agri news id is required.'
            ],400);
        }

        $agrinews = AgriNews::find($request->agri_news_id);

         if (!$agrinews) {
            return response()->json([
                'status' => '404',
                'message' => 'agri news not found.'
            ], 404);
        }

        if ($agrinews->user_id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        
        
        $validator = Validator::make($request->all(), [
            'agri_news_id' => 'required|exists:agri_news,id',
            'user_id' => 'required|exists:app_users,id',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'links' => 'nullable|url',
            'image' => 'nullable|image',
        ], [
            'title.max' => 'Headline must not exceed 255 characters.',
        ]);
        
        if ($validator->fails()) {
            $firstError = $validator->errors()->first();
            return response()->json([
                'status' => 422,
                'message' => $firstError
            ]);
        }




        $data = [
            'status' => 'pending',
        ];

        if ($request->filled('title')) {
            $data['title'] = $request->title;
        }

        if ($request->filled('description')) {
            $data['description'] = $request->description;
        }

        if ($request->filled('links')) {
            $data['links'] = $request->links;
        }

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/agrinews');
        }

        $agrinews->update($data);

        return response()->json([
            'status' => '200',
            'message' => 'Agri News Updated Successfully, Please Wait For the Admin Approval.',
            'user_based_agri_news' => $agrinews->fresh()
        ]);
    }


    //User Based Agri News List
    public function getUserbasedAgriNewsData(Request $request)
    {

        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user is required.'
            ],400);
        }
        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        $query = AgriNews::where('user_id', $request->user_id);

        $titleSearch = $request->input('title_search'); 

        if (!empty($titleSearch)) 
        {
            $query->where('title', 'like', '%' . $titleSearch . '%');
        }

        $categories = $query->latest()->get();

        $categories->transform(function ($categories) {
            $categories->description = strip_tags($categories->description);
            $categories->image = asset($categories->image);
            $categories->links = strip_tags($categories->links);
            $categories->status = ucfirst($categories->status);
            $categories->created_at_formatted = Carbon::parse($categories->created_at)->format('j M Y');
            $categories->time_formatted = Carbon::parse($categories->created_at)->format('g:i a');
           
            $user = AppUser::find($categories->user_id);
            $categories->added_by = $user ? $user->name : 'Unknown';
          
            return $categories;
        });

        if ($categories->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No news list found added by you.',
                'user_based_agri_news_categories' => []
            ]);
        }

        return response()->json([
            'status' => '200',
            'message' => 'news list fetched successfully.',
            'user_based_agri_news_categories' => $categories
        ]);
    }

    //User based single agri news
    public function getUserbasedSingleAgriNews(Request $request)
    {

        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user is required.'
            ],400);
        }
        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('agri_news_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'news id is required.',
                'user_based_agri_news' => null
            ],400);
        }

        $agrinews = AgriNews::find($request->agri_news_id);

         if (!$agrinews) {
            return response()->json([
                'status' => '404',
                'message' => 'agri news not found.'
            ], 404);
        }

        if ($agrinews->user_id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);  
        }

        $query = AgriNews::query();
        $query->where('id', $request->agri_news_id);

        $newsdata = $query->first();
        if (!$newsdata) {
            return response()->json([
                'status' => '204',
                'message' => 'News not found.',
                'user_based_agri_news' => null
            ], 204);
        }

        $newsdata->description = strip_tags($newsdata->description);
        $newsdata->created_at_formatted = Carbon::parse($newsdata->created_at)->format('j M Y g:i a');
        $newsdata->image = $newsdata->image ? asset($newsdata->image) : null;
        $newsdata->links = strip_tags($newsdata->links);
        $newsdata->status = ucfirst($newsdata->status);

        $user = AppUser::find($newsdata->user_id);
        $newsdata->added_by = $user ? $user->name : 'Unknown';
    

        return response()->json([
            'status' => '200',
            'message' => 'Agri News fetched successfully.',
            'user_based_agri_news' => $newsdata
        ]);
    }

    //userbased add agri support subcategory
    public function addUserbasedAgriSupportSubcategory(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user is required.'
            ],400);
        }


        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('category_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'category id is required.'
            ],400);
        }

        $agricategory = AgriSupportCategory::find($request->category_id);

        if (!$agricategory || $agricategory->status !== 'active') {
            return response()->json([
                'status' => '404',
                'message' => 'agri support category not found.'
            ], 404);
        }
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:app_users,id',
            'category_id' => 'required|exists:agri_support_categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image',
        ]);
        
        if ($validator->fails()) {
            $firstError = $validator->errors()->first(); 
            return response()->json([
                'status' => 422,
                'message' => $firstError
            ]);
        }
        

        $data = [
            'user_id' => $request->user_id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'pending',
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/agrisupport');
        }

        $agri_subcategory = AgriSupportSubCategory::create($data);

        return response()->json([
            'status' => '200',
            'message' => 'Agri Support Added Successfully, Please Wait For the Admin Approval.',
            'user_based_agrisupport_subcategory' => $agri_subcategory
        ]);
    }
    
    //userbased update agri support subcategory
    public function updateUserbasedAgrisupportSubcategory(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user is required.'
            ],400);
        }
        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('agrisupport_subcategory_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'Subcategory id is required.'
            ],400);
        }

        $agrisupportsubcategory = AgriSupportSubCategory::find($request->agrisupport_subcategory_id);

         if (!$agrisupportsubcategory) {
            return response()->json([
                'status' => '404',
                'message' => 'agri support subcategory not found.'
            ], 404);
        }

        if ($agrisupportsubcategory->user_id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if ($request->has('category_id')) {
            $agricategory = AgriSupportCategory::find($request->category_id);

            if (!$agricategory) {
                return response()->json([
                    'status' => '404',
                    'message' => 'Agri Support Category not found.'
                ], 404);
            }

            if ($agricategory->status !== 'active') {
                return response()->json([
                    'status' => '403',
                    'message' => 'Agri Support Category is inactive.'
                ], 403);
            }
        }


        
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:app_users,id',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image',
        ]);

        if ($validator->fails()) {
            $firstError = $validator->errors()->first(); 
            return response()->json([
                'status' => 422,
                'message' => $firstError
            ]);
        }


        $data = [
            'status' => 'pending',
        ];


        
        if ($request->filled('category_id')) {
            $data['category_id'] = $request->category_id;
        }

        if ($request->filled('title')) {
            $data['title'] = $request->title;
        }

        if ($request->filled('description')) {
            $data['description'] = $request->description;
        }


        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/agrisupport');
        }

        $agrisupportsubcategory->update($data);

        return response()->json([
            'status' => '200',
            'message' => 'Agri Support Updated Successfully, Please Wait For the Admin Approval.',
            'user_based_agrisupport_subcategory' => $agrisupportsubcategory->fresh()
        ]);
    }

    //user based agrisupport subcategories
    public function getUserbasedAgrisupportsubcategories(Request $request)
    {

        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user is required.'
            ],400);
        }
        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        $query = AgriSupportSubCategory::where('user_id', $request->user_id);

        $titleSearch = $request->input('title_search'); 

        if (!empty($titleSearch)) 
        {
            $query->where('title', 'like', '%' . $titleSearch . '%');
        }

        $subcategories = $query->latest()->get();

        $subcategories->transform(function ($subcategory) {
            $subcategory->description = strip_tags($subcategory->description);
            $subcategory->image = asset($subcategory->image);
            $subcategory->status = ucfirst($subcategory->status);
           
            $user = AppUser::find($subcategory->user_id);
            $subcategory->added_by = $user ? $user->name : 'Unknown';

            $category = AgriSupportCategory::find($subcategory->category_id);
            $subcategory->category_name = $category ? $category->title : 'Unknown';
          
            return $subcategory;
        });

        if ($subcategories->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No subcategory list found added by you.',
                'user_based_agrisupport_sub_categories' => []
            ]);
        }

        return response()->json([
            'status' => '200',
            'message' => 'news list fetched successfully.',
            'user_based_agrisupport_sub_categories' => $subcategories
        ]);
    }

    //userbased single agrisupport sub category
    public function getUserbasedSingleAgriSupportsubcategory(Request $request)
    {

        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user is required.'
            ],400);
        }
        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('agrisupport_subcategory_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'subcategory id is required.',
                'user_based_agrisupport_subcategory' => null
            ],400);
        }

        $agrisupport_subcategory = AgriSupportSubCategory::find($request->agrisupport_subcategory_id);

         if (!$agrisupport_subcategory) {
            return response()->json([
                'status' => '404',
                'message' => 'subcategory not found.'
            ], 404);
        }

        if ($agrisupport_subcategory->user_id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);  
        }


        $agrisupport_subcategory->description = strip_tags($agrisupport_subcategory->description);
        $agrisupport_subcategory->image = $agrisupport_subcategory->image ? asset($agrisupport_subcategory->image) : null;
        $agrisupport_subcategory->status = ucfirst($agrisupport_subcategory->status);

        $user = AppUser::find($agrisupport_subcategory->user_id);
        $agrisupport_subcategory->added_by = $user ? $user->name : 'Unknown';
    
        $category = AgriSupportCategory::find($agrisupport_subcategory->category_id);
        $agrisupport_subcategory->category_name = $category ? $category->title : 'Unknown';

        return response()->json([
            'status' => '200',
            'message' => 'Agri Support Subcategory fetched successfully.',
            'user_based_agrisupport_subcategory' => $agrisupport_subcategory
        ]);
    }

    //userbased add subevents
    public function addUserbasedAgriSubevents(Request $request)
    {
        $authUser = $request->user();

        
        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user id is required.'
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        
        if (!$request->has('events_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'event id is required.'
            ], 400);
        }

        $agrievent = Event::find($request->events_id);
        if (!$agrievent || strtolower($agrievent->status) !== 'active') {
            return response()->json([
                'status' => '404',
                'message' => 'Agri event not found or inactive.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:app_users,id',
            'events_id' => 'required|exists:events,id',
            'title' => 'required',
            'description' => 'required|string',
            'images' => 'required|array|min:1',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'location_url' => 'required|url',
            'location_text' => 'required|string',
            'from_date' => 'required|date',
            'to_date' => 'required|date',
            'timings' => 'required|string',
        ]);

        if ($validator->fails()) {
            $firstError = $validator->errors()->first(); 
            return response()->json([
                'status' => 422,
                'message' => $firstError
            ]);
        }

        
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $images[] = $this->uploadImage($image, 'uploads/events');
            }
        }

        
        $data = [
            'user_id' => $request->user_id,
            'events_id' => $request->events_id,
            'title' => $request->title,
            'description' => $request->description,
            'location_url' => $request->location_url,
            'location_text' => $request->location_text,
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
            'timings' => $request->timings,
            'images' => json_encode($images),
            'status' => 'pending'
        ];

        $subEvent = SubEvent::create($data);

        return response()->json([
            'status' => '200',
            'message' => 'Event Added Successfully, Please Wait For the Admin Approval.'
        ]);
    }

    //user based update agri subevent
    public function updateUserbasedAgriSubevent(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'User ID is required.'
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('sub_event_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'Sub Event ID is required.'
            ], 400);
        }

        $subEvent = SubEvent::find($request->sub_event_id);

        if (!$subEvent) {
            return response()->json([
                'status' => '404',
                'message' => 'Sub Event not found.'
            ], 404);
        }

        if ($subEvent->user_id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if ($request->has('events_id')) {
            $event = Event::find($request->events_id);

            if (!$event) {
                return response()->json([
                    'status' => '404',
                    'message' => 'Event not found.'
                ], 404);
            }

            if (strtolower($event->status) !== 'active') {
                return response()->json([
                    'status' => '403',
                    'message' => 'Event is inactive.'
                ], 403);
            }
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:app_users,id',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'location_url' => 'nullable|url',
            'location_text' => 'nullable|string',
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date',
            'timings' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            $firstError = $validator->errors()->first(); 
            return response()->json([
                'status' => 422,
                'message' => $firstError
            ]);
        }

        $data = [
            'status' => 'pending'  
        ];

       
        if ($request->filled('events_id')) $data['events_id'] = $request->events_id;
        if ($request->filled('title')) $data['title'] = $request->title;
        if ($request->filled('description')) $data['description'] = $request->description;
        if ($request->filled('location_url')) $data['location_url'] = $request->location_url;
        if ($request->filled('location_text')) $data['location_text'] = $request->location_text;
        if ($request->filled('from_date')) $data['from_date'] = $request->from_date;
        if ($request->filled('to_date')) $data['to_date'] = $request->to_date;
        if ($request->filled('timings')) $data['timings'] = $request->timings;

        
        $existingImages = json_decode($subEvent->images, true) ?? [];
        $newImages = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $newImages[] = $this->uploadImage($image, 'uploads/events');
            }
        }

        
        $mergedImages = array_merge($existingImages, $newImages);
        $data['images'] = json_encode($mergedImages);

        $subEvent->update($data);

        return response()->json([
            'status' => '200',
            'message' => 'Event Updated Successfully, Please Wait For the Admin Approval.'
        ]);
    }

    //user based subevents list
    public function getuserbasedSubEventslist(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user_id is required.',
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.',
            ], 403);
        }

        // Base query: Sub-events created by this user
        $query = SubEvent::where('user_id', $request->user_id);

        // Optional filters
        if ($request->filled('title_search')) {
            $query->where('title', 'like', '%' . $request->title_search . '%');
        }

        if ($request->filled('location_text')) {
            $query->where('location_text', 'like', '%' . $request->location_text . '%');
        }

        if ($request->filled('events_id')) {
            $query->where('events_id', $request->events_id);
        }

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->where(function ($q) use ($request) {
                $q->whereDate('from_date', '<=', $request->to_date)
                ->whereDate('to_date', '>=', $request->from_date);
            });
        }

        $subEvents = $query->orderBy('created_at', 'desc')->get();

        // Transform each item
        $final = $subEvents->transform(function ($item) {
            $item->description = strip_tags($item->description);
            $item->from_date_formatted = Carbon::parse($item->from_date)->format('Y-m-d');
            $item->to_date_formatted = Carbon::parse($item->to_date)->format('Y-m-d');
            $item->status = ucfirst($item->status);
            $item->image_count = 0;

            // Decode and prepare images
            if (!empty($item->images)) {
                $decoded = json_decode($item->images, true);
                if (is_array($decoded)) {
                    $item->images = array_map(fn($path) => asset(str_replace('\\/', '/', $path)), $decoded);
                    $item->image_count = count($item->images);
                }
            }

           
            $user = AppUser::find($item->user_id);
            $item->added_by = $user ? $user->name : 'Unknown';
        

            // Add event name
            $event = Event::find($item->events_id);
            $item->event_name = $event ? $event->title : 'Unknown';

            return $item;
        })->values();

        if ($final->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No sub-events found.',
                'user_based_sub_events_list' => []
            ]);
        }

        return response()->json([
            'status' => '200',
            'message' => 'Sub-events fetched successfully.',
            'user_based_sub_events_list' => $final
        ]);
    }
    
    //userbased single subevent data
    public function getUserbasedSingleSubEvent(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user_id is required.'
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('sub_event_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'sub_event_id is required.',
                'user_based_sub_event' => null
            ], 400);
        }

        $subEvent = SubEvent::find($request->sub_event_id);

        if (!$subEvent) {
            return response()->json([
                'status' => '404',
                'message' => 'Sub Event not found.'
            ], 404);
        }

        if ($subEvent->user_id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: sub event not added by this user.'
            ], 403);
        }

        
        $subEvent->description = strip_tags($subEvent->description);
        $subEvent->from_date_formatted = Carbon::parse($subEvent->from_date)->format('Y-m-d');
        $subEvent->to_date_formatted = Carbon::parse($subEvent->to_date)->format('Y-m-d');
        $subEvent->status = ucfirst($subEvent->status);

        
        $user = AppUser::find($subEvent->user_id);
        $subEvent->added_by = $user ? $user->name : 'Unknown';

        $event = Event::find($subEvent->events_id);
        $subEvent->event_name = $event ? $event->title : 'Unknown';

        
        // $subEvent->image_count = 0;
        // if (!empty($subEvent->images)) {
        //     $decoded = json_decode($subEvent->images, true);
        //     if (is_array($decoded)) {
        //         $subEvent->images = array_map(fn($path) => asset(str_replace('\\/', '/', $path)), $decoded);
        //         $subEvent->image_count = count($subEvent->images);
        //     }
        // }

        $imagesRaw = json_decode($subEvent->images, true) ?? [];
        $formattedImages = collect($imagesRaw)->map(fn($path) => [
            'id' => md5($path),
            'path' => $path,
            'image_url' => asset($path)
        ])->values();

        $subEvent->image_count = $formattedImages->count();
        $subEvent->images = $formattedImages;

        return response()->json([
            'status' => '200',
            'message' => 'Sub Event fetched successfully.',
            'user_based_sub_event' => $subEvent
        ]);
    }

    //delete userbased sub events images
    public function deleteUserbasedSubEventImage(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user_id is required.'
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('sub_event_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'sub_event_id is required.'
            ], 400);
        }

        $subEvent = SubEvent::find($request->sub_event_id);

        if (!$subEvent) {
            return response()->json([
                'status' => '404',
                'message' => 'Sub Event not found.'
            ], 404);
        }

        if ($subEvent->user_id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: sub event not added by this user.'
            ], 403);
        }

        // If image_id not provided, return without deleting
        if (!$request->has('image_id') || empty($request->image_id)) {
            return response()->json([
                'status' => '200',
                'message' => 'No image_id provided. No images deleted.',
                'remaining_images' => json_decode($subEvent->images, true) ?? [],
                'remaining_count' => count(json_decode($subEvent->images, true) ?? [])
            ]);
        }

        $imageIdsToDelete = explode(',', $request->image_id);
        $existingImages = json_decode($subEvent->images, true) ?? [];

        $remainingImages = [];
        $deletedImages = [];

        foreach ($existingImages as $img) {
            $imgHash = md5($img);
            if (in_array($imgHash, $imageIdsToDelete)) {
                $fullPath = public_path($img);
                if (file_exists($fullPath)) {
                    @unlink($fullPath);
                }
                $deletedImages[] = $img;
            } else {
                $remainingImages[] = $img;
            }
        }

        $subEvent->images = json_encode($remainingImages);
        $subEvent->save();

        return response()->json([
            'status' => '200',
            'message' => count($deletedImages) > 0
                ? 'Selected image(s) deleted successfully.'
                : 'No matching image(s) found.',
            'deleted_images' => $deletedImages,
            'remaining_images' => $remainingImages,
            'remaining_count' => count($remainingImages)
        ]);
    }



    //user based add warehouse add subcategory
    public function addUserbasedWarehousesubcategory(Request $request)
    {
        $authUser = $request->user();
        
        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user id is required.'
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        
        if (!$request->has('category_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'category id is required.'
            ], 400);
        }

        $agriwarehousecategories = WarehouseCategories::find($request->category_id);
        if (!$agriwarehousecategories || strtolower($agriwarehousecategories->status) !== 'active') {
            return response()->json([
                'status' => '404',
                'message' => 'Agri warehouse categories not found or inactive.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:app_users,id',
            'category_id' => 'required|exists:warehouse_categories,id',
            'title' => 'required',
            'description' => 'required|string',
            'images' => 'required|array|min:1',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'location_url' => 'required|url',
            'capacity' => 'required|string',
            'storage_type' => 'required|string',
            'commidity' => 'required|string',
            'availability' => 'required|string',
        ]);

        if ($validator->fails()) {
            $firstError = $validator->errors()->first(); 
            return response()->json([
                'status' => 422,
                'message' => $firstError
            ]);
        }

        
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $images[] = $this->uploadImage($image, 'uploads/warehouse_categories');
            }
        }

        
        $data = [
            'user_id' => $request->user_id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'location_url' => $request->location_url,
            'capacity' => $request->capacity,
            'storage_type' => $request->storage_type,
            'commidity' => $request->commidity,
            'quantity_weight' => $request->quantity_weight,
            'availability' => $request->availability,
            'images' => json_encode($images),
            'status' => 'pending'
        ];

        $warehouse_subcategory_data = WarehouseSubCategories::create($data);

        return response()->json([
            'status' => '200',
            'message' => 'Warehouse Added Successfully, Please Wait For the Admin Approval.',
            'user_based_warehouse_subcategory_add' => $warehouse_subcategory_data
        ]);
    }

    //update userbased update warehouse subcategories
    public function updateUserbasedwarehousesubcategories(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'User ID is required.'
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('sub_category_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'Sub category ID is required.'
            ], 400);
        }

        $warehouse_subcategories = WarehouseSubCategories::find($request->sub_category_id);

        if (!$warehouse_subcategories) {
            return response()->json([
                'status' => '404',
                'message' => 'Sub category not found.'
            ], 404);
        }

        if ($warehouse_subcategories->user_id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if ($request->has('category_id')) {
            $warehouse_categories = WarehouseCategories::find($request->category_id);

            if (!$warehouse_categories) {
                return response()->json([
                    'status' => '404',
                    'message' => 'warehouse category not found.'
                ], 404);
            }

            if (strtolower($warehouse_categories->status) !== 'active') {
                return response()->json([
                    'status' => '403',
                    'message' => 'warehouse category is inactive.'
                ], 403);
            }
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:app_users,id',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'location_url' => 'nullable|url',
            'capacity' => 'nullable|string',
            'storage_type' => 'nullable|string',
            'commidity' => 'nullable|string',
            'availability' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            $firstError = $validator->errors()->first(); 
            return response()->json([
                'status' => 422,
                'message' => $firstError
            ]);
        }

        $data = [
            'status' => 'pending'  
        ];

       
        if ($request->filled('category_id')) $data['category_id'] = $request->category_id;
        if ($request->filled('title')) $data['title'] = $request->title;
        if ($request->filled('description')) $data['description'] = $request->description;
        if ($request->filled('location_url')) $data['location_url'] = $request->location_url;
        if ($request->filled('capacity')) $data['capacity'] = $request->capacity;
        if ($request->filled('quantity_weight')) $data['quantity_weight'] = $request->quantity_weight;
        if ($request->filled('storage_type')) $data['storage_type'] = $request->storage_type;
        if ($request->filled('commidity')) $data['commidity'] = $request->commidity;
        if ($request->filled('availability')) $data['availability'] = $request->availability;

        
        $existingImages = json_decode($warehouse_subcategories->images, true) ?? [];
        $newImages = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $newImages[] = $this->uploadImage($image, 'uploads/warehouse_categories');
            }
        }

        
        $mergedImages = array_merge($existingImages, $newImages);
        $data['images'] = json_encode($mergedImages);

        $warehouse_subcategories->update($data);

        return response()->json([
            'status' => '200',
            'message' => 'Warehouse Updated Successfully, Please Wait For the Admin Approval',
            'user_based_warehouse_subcategory' => $warehouse_subcategories->fresh()
        ]);
    }

    //userbased warehosue subcategories list
    public function getuserbasedwarehousesubcategorieslist(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user_id is required.',
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.',
            ], 403);
        }

        // Base query: Sub-category created by this user
        $query = WarehouseSubCategories::where('user_id', $request->user_id);

        // Optional filters
        if ($request->filled('title_search')) {
            $query->where('title', 'like', '%' . $request->title_search . '%');
        }

        

        $sub_categories = $query->orderBy('created_at', 'desc')->get();

        // Transform each item
        $final = $sub_categories->transform(function ($item) {
            $item->description = strip_tags($item->description);
            $item->image_count = 0;
            $item->status = ucfirst($item->status);

            // Decode and prepare images
            if (!empty($item->images)) {
                $decoded = json_decode($item->images, true);
                if (is_array($decoded)) {
                    $item->images = array_map(fn($path) => asset(str_replace('\\/', '/', $path)), $decoded);
                    $item->image_count = count($item->images);
                }
            }

           
            $user = AppUser::find($item->user_id);
            $item->added_by = $user ? $user->name : 'Unknown';
        

            // Add category name
            $category = WarehouseCategories::find($item->category_id);
            $item->category_name = $category ? $category->title : 'Unknown';

            return $item;
        })->values();

        if ($final->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No sub-categories found.',
                'user_based_warehouse_sub_categories_list' => []
            ]);
        }

        return response()->json([
            'status' => '200',
            'message' => 'Sub-categories fetched successfully,Please Wait For the Admin Approval.',
            'user_based_warehouse_sub_categories_list' => $final
        ]);
    }

    //userbased single warehouse subcategory
    public function getUserbasedSinglewarehousesubcategory(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user_id is required.'
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('sub_category_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'sub_category_id is required.'
            ], 400);
        }

        $subcategory = WarehouseSubCategories::find($request->sub_category_id);

        if (!$subcategory) {
            return response()->json([
                'status' => '404',
                'message' => 'Sub categories not found.'
            ], 404);
        }

        if ($subcategory->user_id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: sub category not added by this user.'
            ], 403);
        }

        
        $subcategory->description = strip_tags($subcategory->description);
        $subcategory->status = ucfirst($subcategory->status);

        
        $user = AppUser::find($subcategory->user_id);
        $subcategory->added_by = $user ? $user->name : 'Unknown';

        $category = WarehouseCategories::find($subcategory->category_id);
        $subcategory->category_name = $category ? $category->title : 'Unknown';

        
        $subcategory->image_count = 0;
        if (!empty($subcategory->images)) {
            $decoded = json_decode($subcategory->images, true);
            if (is_array($decoded)) {
                $subcategory->images = collect($decoded)->map(function ($img) {
                    return [
                        'image_url' => asset($img),
                        'id' => md5($img),
                    ];
                })->values();
                $subcategory->image_count = count($subcategory->images);
            } else {
                $subcategory->images = [];
            }
        } else {
            $subcategory->images = [];
        }

        return response()->json([
            'status' => '200',
            'message' => 'Sub category fetched successfully.',
            'user_based_warehouse_single_subcategory' => $subcategory
        ]);
    }

    //delete multi image for warehouse subcategory
    public function deleteUserbasedWarehouseSubCategoryImage(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user_id is required.'
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('sub_category_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'sub_category_id is required.'
            ], 400);
        }

        $subcategory = WarehouseSubCategories::find($request->sub_category_id);

        if (!$subcategory) {
            return response()->json([
                'status' => '404',
                'message' => 'Sub category not found.'
            ], 404);
        }

        if ($subcategory->user_id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: sub category not added by this user.'
            ], 403);
        }

        // No image_id provided? Return original untouched list
        if (!$request->has('image_id') || empty($request->image_id)) {
            return response()->json([
                'status' => '200',
                'message' => 'No image_id provided. Nothing deleted.',
                'remaining_images' => json_decode($subcategory->images, true) ?? []
            ]);
        }

        $imageIdsToDelete = explode(',', $request->image_id);
        $images = json_decode($subcategory->images, true) ?? [];

        $remainingImages = [];
        $deletedImages = [];

        foreach ($images as $img) {
            $imgHash = md5($img);
            if (in_array($imgHash, $imageIdsToDelete)) {
                // Delete the physical file
                $fullPath = public_path($img);
                if (file_exists($fullPath)) {
                    @unlink($fullPath);
                }
                $deletedImages[] = $img;
            } else {
                $remainingImages[] = $img;
            }
        }

        $subcategory->images = json_encode($remainingImages);
        $subcategory->save();

        return response()->json([
            'status' => '200',
            'message' => 'Images deleted successfully.',
            'deleted_images' => $deletedImages,
            'remaining_images' => $remainingImages,
            'remaining_image_count' => count($remainingImages)
        ]);
    }



    //userbased add tradehub inner sub categories
    public function addUserbasedtradehubinnersubcategory(Request $request)
    {
        $authUser = $request->user();
        
        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user id is required.'
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        
        if (!$request->has('tradehub_cat_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'category id is required.'
            ], 400);
        }

        $tradehubcategories = TradehubCategories::find($request->tradehub_cat_id);
        if (!$tradehubcategories || strtolower($tradehubcategories->status) !== 'active') {
            return response()->json([
                'status' => '404',
                'message' => 'Tradehub category not found or inactive.'
            ], 404);
        }

        if (!$request->has('tradehub_subcat_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'sub category id is required.'
            ], 400);
        }

        $tradehubsubcategories = TradehubSubCategories::find($request->tradehub_subcat_id);
        if (!$tradehubsubcategories || strtolower($tradehubsubcategories->status) !== 'active' || $tradehubsubcategories->tradehub_cat_id != $request->tradehub_cat_id) {
            return response()->json([
                'status' => '404',
                'message' => 'Tradehub sub category not found or inactive.'
            ], 404);
        }

        if (!$request->has('tradehub_inner_cat_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'inner category id is required.'
            ], 400);
        }

        $tradehubinnercategories = TradehubInnerCategories::find($request->tradehub_inner_cat_id);
        if (!$tradehubinnercategories || strtolower($tradehubinnercategories->status) !== 'active' || $tradehubinnercategories->tradehub_subcat_id != $request->tradehub_subcat_id) {
            return response()->json([
                'status' => '404',
                'message' => 'Tradehub inner category not found or inactive.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:app_users,id',
            'tradehub_cat_id' => 'required|exists:tradehub_categories,id',
            'tradehub_subcat_id' => 'required|exists:tradehub_sub_categories,id',
            'tradehub_inner_cat_id' => 'required|exists:tradehub_inner_categories,id',
            'name' => 'required',
            'description' => 'required|string',
            'images' => 'required|array|min:1',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'price' => 'required',
            'quantity_available' => 'required',
            'location_url' => 'required',
            'location_text' => 'required'
        ]);

        if ($validator->fails()) {
            $firstError = $validator->errors()->first(); 
            return response()->json([
                'status' => 422,
                'message' => $firstError
            ]);
        }

        
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $images[] = $this->uploadImage($image, 'uploads/tradehub');
            }
        }
        
        
        $currency = CurrencyHelper::getSymbolByCountryCode($request->user()->country_code);

        
        $data = [
            'user_id' => $request->user_id,
            'name' => $request->name,
            'tradehub_cat_id' => $request->tradehub_cat_id,
            'tradehub_subcat_id' => $request->tradehub_subcat_id,
            'tradehub_inner_cat_id' => $request->tradehub_inner_cat_id,
            'description' => $request->description,
            'price' => $request->price,
            'currency' => $currency,
            'quantity_available' => $request->quantity_available,
            'quantity_weight' => $request->quantity_weight,
            'location_url' => $request->location_url,
            'location_text' => $request->location_text,
            'images' => json_encode($images),
            'status' => 'pending'
        ];

        $tradehub_inner_subcategory_data = TradehubInnerSubCategories::create($data);

        return response()->json([
            'status' => '200',
            'message' => 'Trade Hub Added Successfully, Please Wait For the Admin Approval.',
            'user_based_tradehub_inner_subcategory_add' => $tradehub_inner_subcategory_data
        ]);
    }

    //userbased update tradehub inner category
    public function updateUserbasedtradehubinnersubcategory(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'User ID is required.'
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('tradehub_inner_sub_category')) {
            return response()->json([
                'status' => '400',
                'message' => 'Inner sub category ID is required.'
            ], 400);
        }

        $tradehub_inner_subcategories = TradehubInnerSubCategories::find($request->tradehub_inner_sub_category);

        if (!$tradehub_inner_subcategories) {
            return response()->json([
                'status' => '404',
                'message' => 'inner Sub category not found.'
            ], 404);
        }

        if ($tradehub_inner_subcategories->user_id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if ($request->filled('tradehub_cat_id')) {
            $cat = TradehubCategories::find($request->tradehub_cat_id);
            if (!$cat || strtolower($cat->status) !== 'active') {
                return response()->json([
                    'status' => '404',
                    'message' => 'Category not found or inactive.'
                ], 404);
            }
        }

        if ($request->filled('tradehub_subcat_id')) {
            $subcat = TradehubSubCategories::find($request->tradehub_subcat_id);
            if (!$subcat || strtolower($subcat->status) !== 'active' ||
                ($request->filled('tradehub_cat_id') && $subcat->tradehub_cat_id != $request->tradehub_cat_id)) {
                return response()->json([
                    'status' => '404',
                    'message' => 'Subcategory not found or invalid.'
                ], 404);
            }
        }

        if ($request->filled('tradehub_inner_cat_id')) {
            $inner = TradehubInnerCategories::find($request->tradehub_inner_cat_id);
            if (!$inner || strtolower($inner->status) !== 'active' ||
                ($request->filled('tradehub_subcat_id') && $inner->tradehub_subcat_id != $request->tradehub_subcat_id)) {
                return response()->json([
                    'status' => '404',
                    'message' => 'Inner category not found or invalid.'
                ], 404);
            }
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:app_users,id',
            'tradehub_cat_id' => 'nullable|exists:tradehub_categories,id',
            'tradehub_subcat_id' => 'nullable|exists:tradehub_sub_categories,id',
            'tradehub_inner_cat_id' => 'nullable|exists:tradehub_inner_categories,id',
            'name' => 'nullable' . $request->tradehub_inner_subcategory_id,
            'description' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'price' => 'nullable',
            'quantity_available' => 'nullable',
            'location_url' => 'nullable',
            'location_text' => 'nullable'
        ]);

        if ($validator->fails()) {
            $firstError = $validator->errors()->first(); 
            return response()->json([
                'status' => 422,
                'message' => $firstError
            ]);
        }

        $currency = CurrencyHelper::getSymbolByCountryCode($request->user()->country_code);

        $data = [
            'status' => 'pending',
            'currency' => $currency,
        ];

       
        if ($request->filled('tradehub_cat_id')) $data['tradehub_cat_id'] = $request->tradehub_cat_id;
        if ($request->filled('tradehub_subcat_id')) $data['tradehub_subcat_id'] = $request->tradehub_subcat_id;
        if ($request->filled('tradehub_inner_cat_id')) $data['tradehub_inner_cat_id'] = $request->tradehub_inner_cat_id;
        if ($request->filled('name')) $data['name'] = $request->name;
        if ($request->filled('description')) $data['description'] = $request->description;
        if ($request->filled('price')) $data['price'] = $request->price;
        if ($request->filled('quantity_available')) $data['quantity_available'] = $request->quantity_available;
        if ($request->filled('quantity_weight')) $data['quantity_weight'] = $request->quantity_weight;
        if ($request->filled('location_url')) $data['location_url'] = $request->location_url;
        if ($request->filled('location_text')) $data['location_text'] = $request->location_text;

        
        $existingImages = json_decode($tradehub_inner_subcategories->images, true) ?? [];
        $newImages = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $newImages[] = $this->uploadImage($image, 'uploads/tradehub');
            }
        }

        
        $mergedImages = array_merge($existingImages, $newImages);
        $data['images'] = json_encode($mergedImages);

        $tradehub_inner_subcategories->update($data);

        return response()->json([
            'status' => '200',
            'message' => 'Trade Hub Updated Successfully, Please Wait For the Admin Approval.',
            'user_based_tradehub_inner_subcategory' => $tradehub_inner_subcategories->fresh()
        ]);
    }

    //user based tradehub inner categories list
    public function getuserbasedinnertradehubcategorieslist(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user_id is required.',
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.',
            ], 403);
        }

        // Base query: Sub-category created by this user
        $query = TradehubInnerSubCategories::where('user_id', $request->user_id);

        // Optional filters
        if ($request->filled('title_search')) {
            $query->where('name', 'like', '%' . $request->title_search . '%');
        }

        

        $sub_categories = $query->orderBy('created_at', 'desc')->get();

        // Transform each item
        $final = $sub_categories->transform(function ($item) {
            $item->description = strip_tags($item->description);
            $item->status = ucfirst($item->status);
            $item->image_count = 0;

            // Decode and prepare images
            if (!empty($item->images)) {
                $decoded = json_decode($item->images, true);
                if (is_array($decoded)) {
                    $item->images = array_map(fn($path) => asset(str_replace('\\/', '/', $path)), $decoded);
                    $item->image_count = count($item->images);
                }
            }

           
            $user = AppUser::find($item->user_id);
            $item->added_by = $user ? $user->name : 'Unknown';
        

            // Add category name
            $category = TradehubCategories::find($item->tradehub_cat_id);
            $item->category_name = $category ? $category->name : 'Unknown';

            $sub_category = TradehubSubCategories::find($item->tradehub_subcat_id);
            $item->sub_category_name = $sub_category ? $sub_category->name : 'Unknown';

            $inner_category = TradehubInnerCategories::find($item->tradehub_inner_cat_id);
            $item->inner_category_name = $inner_category ? $inner_category->name : 'Unknown';

            return $item;
        })->values();

        if ($final->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No inner sub-categories found.',
                'user_based_tradehub_inner_sub_categories_list' => []
            ]);
        }

        return response()->json([
            'status' => '200',
            'message' => 'Inner Sub-categories fetched successfully,Please Wait For the Admin Approval.',
            'user_based_tradehub_inner_sub_categories_list' => $final
        ]);
    }

    //userbased single inner tradehub category data
    public function getUserbasedSingleinnertradehubcategory(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user_id is required.'
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('inner_sub_category_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'inner sub category id is required.'
            ], 400);
        }

        $innersubcategory = TradehubInnerSubCategories::find($request->inner_sub_category_id);

        if (!$innersubcategory) {
            return response()->json([
                'status' => '404',
                'message' => 'inner Sub category not found.'
            ], 404);
        }

        if ($innersubcategory->user_id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: sub category not added by this user.'
            ], 403);
        }

        
        $innersubcategory->description = strip_tags($innersubcategory->description);
        $innersubcategory->status = ucfirst($innersubcategory->status);

        
        $user = AppUser::find($innersubcategory->user_id);
        $innersubcategory->added_by = $user ? $user->name : 'Unknown';

    
        $category = TradehubCategories::find($innersubcategory->tradehub_cat_id);
        $innersubcategory->category_name = $category ? $category->name : 'Unknown';

        $sub_category = TradehubSubCategories::find($innersubcategory->tradehub_subcat_id);
        $innersubcategory->sub_category_name = $sub_category ? $sub_category->name : 'Unknown';

        $inner_category = TradehubInnerCategories::find($innersubcategory->tradehub_inner_cat_id);
        $innersubcategory->inner_category_name = $inner_category ? $inner_category->name : 'Unknown';

        
        $innersubcategory->image_count = 0;
        if (!empty($innersubcategory->images)) {
            $decoded = json_decode($innersubcategory->images, true);
            if (is_array($decoded)) {
                $innersubcategory->images = collect($decoded)->map(function ($img) {
                    return [
                        'image_url' => asset($img),
                        'id' => md5($img),
                    ];
                })->values();
                $innersubcategory->image_count = count($innersubcategory->images);
            } else {
                $innersubcategory->images = [];
            }
        } else {
            $innersubcategory->images = [];
        }

        return response()->json([
            'status' => '200',
            'message' => 'Inner Sub category fetched successfully.',
            'user_based_warehouse_single_inner_subcategory' => $innersubcategory
        ]);
    }

    //user based tradehub images delete
    public function deleteUserbasedtradehubinnercategoryImage(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user_id is required.'
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('inner_sub_category_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'inner sub category id is required.'
            ], 400);
        }

        $innersubcategory = TradehubInnerSubCategories::find($request->inner_sub_category_id);

        if (!$innersubcategory) {
            return response()->json([
                'status' => '404',
                'message' => 'Sub category not found.'
            ], 404);
        }

        if ($innersubcategory->user_id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: inner sub category not added by this user.'
            ], 403);
        }

        // No image_id provided? Return original untouched list
        if (!$request->has('image_id') || empty($request->image_id)) {
            return response()->json([
                'status' => '200',
                'message' => 'No image_id provided. Nothing deleted.',
                'remaining_images' => json_decode($innersubcategory->images, true) ?? []
            ]);
        }

        $imageIdsToDelete = explode(',', $request->image_id);
        $images = json_decode($innersubcategory->images, true) ?? [];

        $remainingImages = [];
        $deletedImages = [];

        foreach ($images as $img) {
            $imgHash = md5($img);
            if (in_array($imgHash, $imageIdsToDelete)) {
                // Delete the physical file
                $fullPath = public_path($img);
                if (file_exists($fullPath)) {
                    @unlink($fullPath);
                }
                $deletedImages[] = $img;
            } else {
                $remainingImages[] = $img;
            }
        }

        $innersubcategory->images = json_encode($remainingImages);
        $innersubcategory->save();

        return response()->json([
            'status' => '200',
            'message' => 'Images deleted successfully.',
            'deleted_images' => $deletedImages,
            'remaining_images' => $remainingImages,
            'remaining_image_count' => count($remainingImages)
        ]);
    }

    //add user based agri guide pdf and video
    public function addUserBasedAgriGuide(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user is required.'
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('category_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'category id is required.'
            ], 400);
        }

        $category = AgriGuideCategory::find($request->category_id);
        if (!$category || $category->status !== 'active') {
            return response()->json([
                'status' => '404',
                'message' => 'Agri Guide category not found or inactive.'
            ], 404);
        }

        if (!$request->has('type') || !in_array($request->type, ['video', 'pdf'])) {
            return response()->json([
                'status' => '400',
                'message' => 'type is required and must be either video or pdf.'
            ], 400);
        }

        if ($request->type === 'video') {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|exists:app_users,id',
                'category_id' => 'required|exists:agri_guide_categories,id',
                'title' => 'required|string|max:255',
                'video_link' => 'required|url',
            ]);
        } else {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|exists:app_users,id',
                'category_id' => 'required|exists:agri_guide_categories,id',
                'title' => 'required|string|max:255',
                'pdf_file' => 'required|file|mimes:pdf',
            ]);
        }

        if ($validator->fails()) {
            $firstError = $validator->errors()->first(); 
            return response()->json([
                'status' => 422,
                'message' => $firstError
            ]);
        }

        if ($request->type === 'video') {
            $data = [
                'user_id' => $request->user_id,
                'category_id' => $request->category_id,
                'title' => $request->title,
                'video_link' => $request->video_link,
                'status' => 'pending',
            ];

            $record = AgriGuideVideo::create($data);
        } 
        else 
        {
            // Handle PDF upload
            $file = $request->file('pdf_file');
            $uploadPath = 'uploads/agriguide';
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path($uploadPath), $filename);
            $pdfPath = $uploadPath . '/' . $filename;

            $data = [
                'user_id' => $request->user_id,
                'category_id' => $request->category_id,
                'title' => $request->title,
                'pdf_file' => $pdfPath,
                'status' => 'pending',
            ];

            $record = AgriGuidePdf::create($data);
        }

        return response()->json([
            'status' => '200',
            'message' => 'Agri Guide Added Successfully, Please Wait For the Admin Approval.',
            'agri_guide_user_based_add' => $record
        ]);
    }

    //update user based agri guide
    public function updateUserBasedAgriGuide(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user_id is required.'
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('type')) {
            return response()->json([
                'status' => '400',
                'message' => 'type is required.'
            ], 400);
        }

        if (!in_array($request->type, ['pdf', 'video'])) {
            return response()->json([
                'status' => '400',
                'message' => 'Invalid type. Must be pdf or video.'
            ], 400);
        }

        if (!$request->has('id')) {
            return response()->json([
                'status' => '400',
                'message' => 'id is required.'
            ], 400);
        }

        $model = $request->type === 'pdf' ? AgriGuidePdf::find($request->id) : AgriGuideVideo::find($request->id);

        if (!$model) {
            return response()->json([
                'status' => '404',
                'message' => 'Agri Guide not found.'
            ], 404);
        }

        if ($model->user_id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch.'
            ], 403);
        }

        $validatorRules = [
            'user_id' => 'required|exists:app_users,id',
            'title' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:agri_guide_categories,id',
        ];

        if ($request->type === 'pdf') {
            $validatorRules['pdf_file'] = 'nullable|file|mimes:pdf';
        } else {
            $validatorRules['video_link'] = 'nullable|url';
        }

        $validator = Validator::make($request->all(), $validatorRules);

        if ($validator->fails()) {
            $firstError = $validator->errors()->first(); 
            return response()->json([
                'status' => 422,
                'message' => $firstError
            ]);
        }

        $data = [
            'status' => 'pending',
        ];

        if ($request->filled('title')) {
            $data['title'] = $request->title;
        }

        if ($request->filled('category_id')) {
            $data['category_id'] = $request->category_id;
        }

        if ($request->type === 'pdf' && $request->hasFile('pdf_file')) 
        {
            $file = $request->file('pdf_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = public_path('uploads/agriguide');

            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }

            $file->move($path, $filename);
            $data['pdf_file'] = 'uploads/agriguide/' . $filename;
        } 
        elseif ($request->type === 'video' && $request->filled('video_link')) 
        {
            $data['video_link'] = $request->video_link;
        }


        $model->update($data);

        return response()->json([
            'status' => '200',
            'message' => 'Agri Guide Updated Successfully, Please Wait For the Admin Approval.',
            'user_based_agriguide' => $model->fresh()
        ]);
    }

    //user based agriguide single data 
    public function getUserbasedSingleAgriGuide(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user_id is required.'
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('type')) {
            return response()->json([
                'status' => '400',
                'message' => 'type is required.'
            ], 400);
        }

        if (!in_array($request->type, ['pdf', 'video'])) {
            return response()->json([
                'status' => '400',
                'message' => 'Invalid type. Must be pdf or video.'
            ], 400);
        }
        
        if (!$request->has('id')) {
            return response()->json([
                'status' => '400',
                'message' => 'id is required.'
            ], 400);
        }
       
        if ($request->type === 'pdf') {
            $guide = AgriGuidePdf::find($request->id);
        } else {
            $guide = AgriGuideVideo::find($request->id);
        }

        if (!$guide) {
            return response()->json([
                'status' => '404',
                'message' => 'Agri Guide not found.'
            ], 404);
        }

        if ($guide->user_id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with guide.'
            ], 403);
        }

        // Add asset path for PDF
        if ($request->type === 'pdf') {
            $guide->pdf_file = $guide->pdf_file ? asset($guide->pdf_file) : null;
        }


        $guide->status = ucfirst($guide->status);

        // Added by: Admin or AppUser
        $guide->added_by = $guide->user_id == 0
            ? 'Admin'
            : optional(AppUser::find($guide->user_id))->name ?? 'Unknown';

        // Fetch category name
        $category = AgriGuideCategory::find($guide->category_id);
        $guide->category_name = $category ? $category->title : null;

        return response()->json([
            'status' => '200',
            'message' => 'Agri Guide fetched successfully.',
            'user_based_single_agriguide' => $guide
        ]);
    }
    
    //user based list of agri guide data
    public function getUserbasedAgriGuides(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user is required.'
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('type')) {
            return response()->json([
                'status' => '400',
                'message' => 'type is required.'
            ], 400);
        }

        if (!in_array($request->type, ['pdf', 'video'])) {
            return response()->json([
                'status' => '400',
                'message' => 'Invalid type. Allowed types are pdf or video.'
            ], 400);
        }

        // Determine model based on type
        if ($request->type === 'pdf') {
            $query = AgriGuidePdf::where('user_id', $request->user_id);
        } else {
            $query = AgriGuideVideo::where('user_id', $request->user_id);
        }

        $guides = $query->latest()->get();

        $guides->transform(function ($guide) use ($request) {
            if ($request->type === 'pdf') {
                $guide->pdf_file = $guide->pdf_file ? asset($guide->pdf_file) : null;
            }

            if ($request->type === 'video') 
            {
                $guide->thumbnail = null;
                $guide->embed_url = null;
                $guide->video_id = null;
                $guide->channel_name = null;
                $guide->channel_logo = "https://www.google.com/s2/favicons?domain=www.youtube.com";
                $guide->mp4_placeholder = null;

                // Extract YouTube video ID
                $videoId = null;
                if (preg_match('/youtu\.be\/([^?&]+)/', $guide->video_link, $matches)) {
                    $videoId = $matches[1];
                } elseif (preg_match('/youtube\.com.*[?&]v=([^&]+)/', $guide->video_link, $matches)) {
                    $videoId = $matches[1];
                }

                if ($videoId) 
                {
                    $guide->video_id = $videoId;
                    $guide->embed_url = "https://www.youtube.com/embed/{$videoId}";
                    $guide->mp4_placeholder = "https://www.youtube.com/watch?v={$videoId}";
                    $guide->thumbnail = "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg";

                    // Get channel name from YouTube oEmbed
                    $oEmbedUrl = 'https://www.youtube.com/oembed?url=' . urlencode($guide->video_link) . '&format=json';
                    try {
                        $oEmbedResponse = @file_get_contents($oEmbedUrl);
                        if ($oEmbedResponse) {
                            $oEmbedData = json_decode($oEmbedResponse, true);
                            if (isset($oEmbedData['author_name'])) {
                                $guide->channel_name = $oEmbedData['author_name'];
                            }
                        }
                    } catch (\Exception $e) {
                        // ignore failure
                    }
                }
            }
            // Get category name
            $guide->category_name = optional(AgriGuideCategory::find($guide->category_id))->title ?? null;
            $guide->status = ucfirst($guide->status);
           
            $guide->added_by = $guide->user_id == 0
                ? 'Admin'
                : optional(AppUser::find($guide->user_id))->name ?? 'Unknown';

            return $guide;
        });

        if ($guides->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No agri guide entries found added by you.'
            ]);
        }

        return response()->json([
            'status' => '200',
            'message' => 'Agri Guide entries fetched successfully.',
            'user_based_agri_guide_all_data' => $guides
        ]);
    }

    //user side notifications
    public function getuserbasednotificationslist(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user is required.'
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        
        $notifications = UserNotification::where('user_id', $request->user_id)
            ->orderBy('created_at', 'desc')
            ->get();

        
        $unseenCount = $notifications->where('status', 'unseen')->count();

        
        $final = $notifications->map(function ($notification) {
            $user = AppUser::find($notification->user_id);

            return [
                'added_by' => $user ? $user->name : 'Unknown',
                'profile_image' => $user && $user->profile_image ? asset($user->profile_image) : null,
                'message' => $notification->message,
                'status' => $notification->status,
                'created_at' => Carbon::parse($notification->created_at)->format('d M Y, h:i A'),
            ];
        });

        return response()->json([
            'status' => '200',
            'message' => 'Notifications fetched successfully.',
            'unseen_count' => $unseenCount,
            'notifications' => $final,
        ]);
    }

    public function getMarkUserNotificationsSeen(Request $request)
    {
        $authUser = $request->user();
    
        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user_id is required.'
            ], 400);
        }
    
        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }
    
        UserNotification::where('user_id', $request->user_id)
            ->where('status', 'unseen')
            ->update(['status' => 'seen']);
    
        return response()->json([
            'status' => '200',
            'message' => 'All unseen notifications marked as seen.',
        ]);
    }



    //end to end chatting module
    
    // List all users you have chatted with
    public function chatList(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user_id is required.'
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        // ✅ Regular users
        $users = AppUser::where('id', '!=', $authUser->id)
            ->where(function ($q) use ($authUser) {
                $q->whereHas('sentMessages', function ($q2) use ($authUser) {
                    $q2->where('receiver_id', $authUser->id);
                })
                ->orWhereHas('receivedMessages', function ($q2) use ($authUser) {
                    $q2->where('sender_id', $authUser->id);
                });
            })
            ->get();

        $chatList = collect();

        // ✅ Loop over AppUsers
        foreach ($users as $user) {
            $lastMessage = Message::where(function ($q) use ($authUser, $user) {
                    $q->where('sender_id', $authUser->id)->where('receiver_id', $user->id);
                })->orWhere(function ($q) use ($authUser, $user) {
                    $q->where('sender_id', $user->id)->where('receiver_id', $authUser->id);
                })
                ->orderByDesc('created_at')
                ->first();

            $unseenCount = Message::where('sender_id', $user->id)
                ->where('receiver_id', $authUser->id)
                ->whereNull('seen_at')
                ->count();

            $lastMsgText = '';
            if ($lastMessage) {
                if ($lastMessage->file_path) {
                    if (str_starts_with($lastMessage->file_type, 'image')) {
                        $lastMsgText = 'Photo';
                    } elseif ($lastMessage->file_type === 'application/pdf') {
                        $lastMsgText = 'PDF';
                    } else {
                        $lastMsgText = 'File';
                    }
                } elseif ($lastMessage->message) {
                    $lastMsgText = $lastMessage->message;
                }
            }

            $chatList->push([
                'user_id'       => $user->id,
                'name'          => $user->name,
                'profile_image' => $user->profile_image ? asset($user->profile_image) : null,
                'last_message'  => $lastMsgText,
                'last_message_time' => $lastMessage ? $lastMessage->created_at->format('m/d/y') : null,
                'created_at_time'   => $lastMessage ? $lastMessage->created_at->toDateTimeString() : null,
                'unseen_count'  => $unseenCount,
                'product_id'    => $user->product_id,
                'category_name' => $user->category_name,
            ]);
        }

        // ✅ Special handling for Admin (id = 0)
        $adminUser = User::find(1);
        $adminLastMessage = Message::where(function ($q) use ($authUser) {
                $q->where('sender_id', $authUser->id)->where('receiver_id', 0);
            })->orWhere(function ($q) use ($authUser) {
                $q->where('sender_id', 0)->where('receiver_id', $authUser->id);
            })
            ->orderByDesc('created_at')
            ->first();

        if ($adminLastMessage) {
            $unseenCountAdmin = Message::where('sender_id', 0)
                ->where('receiver_id', $authUser->id)
                ->whereNull('seen_at')
                ->count();

            $lastMsgText = '';
            if ($adminLastMessage->file_path) {
                if (str_starts_with($adminLastMessage->file_type, 'image')) {
                    $lastMsgText = 'Photo';
                } elseif ($adminLastMessage->file_type === 'application/pdf') {
                    $lastMsgText = 'PDF';
                } else {
                    $lastMsgText = 'File';
                }
            } elseif ($adminLastMessage->message) {
                $lastMsgText = $adminLastMessage->message;
            }

            $chatList->push([
                'user_id'       => 0, // ✅ special ID for Admin
                'name'          => $adminUser->name ?? 'Admin',
                'profile_image' => $adminUser && $adminUser->profile_image ? asset($adminUser->profile_image) : asset('default-avatar.png'),
                'last_message'  => $lastMsgText,
                'last_message_time' => $adminLastMessage->created_at->format('m/d/y'),
                'created_at_time'   => $adminLastMessage->created_at->toDateTimeString(),
                'unseen_count'  => $unseenCountAdmin,
                'product_id'    => null,
                'category_name' => 'Admin',
            ]);
        }
        
        $totalUnseen = Message::where('receiver_id', $authUser->id)
                    ->whereNull('seen_at')
                    ->count();

        // ✅ Sort final list
        $chatList = $chatList->sortByDesc('created_at_time')->values();

        return response()->json([
            'status' => '200',
            'message' => 'Chat users fetched successfully.',
            'chatting_users_list' => $chatList,
            'total_unseen_count' => $totalUnseen
        ]);
    }


    // Get chat messages with a specific user
    public function chatWithUser(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user_id is required.'
            ], 400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('other_user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'other_user_id is required.'
            ], 400);
        }

        $otherUserId = (int) $request->other_user_id;

        // ✅ Check if chatting with Admin
        if ($otherUserId === 0) {
            $adminUser = User::find(1);
            $otherUserName = $adminUser->name ?? 'Admin';
            $otherUserImage = $adminUser && $adminUser->profile_image ? asset($adminUser->profile_image) : asset('default-avatar.png');

        } else {
            $otherUser = AppUser::find($otherUserId);

            if (!$otherUser) {
                return response()->json([
                    'status' => '404',
                    'message' => 'Other user not found.'
                ], 404);
            }

            $otherUserName = $otherUser->name;
            $otherUserImage = $otherUser->profile_image ? asset($otherUser->profile_image) : null;
        }

        // ✅ Fetch messages between user & other_user (can be admin also)
        $messages = Message::where(function ($q) use ($authUser, $otherUserId) {
                $q->where('sender_id', $authUser->id)->where('receiver_id', $otherUserId);
            })->orWhere(function ($q) use ($authUser, $otherUserId) {
                $q->where('sender_id', $otherUserId)->where('receiver_id', $authUser->id);
            })
            ->orderBy('created_at')
            ->get();

        $messages = $messages->map(function ($msg) use ($authUser, $otherUserName, $otherUserImage) {
            
            $deliveredAt = $msg->delivered_at ? Carbon::parse($msg->delivered_at)->format('d-m-Y h:i a') : null;
            $seenAt = null;
            
            if ($msg->receiver_id == 0) {
                // ✅ If message sent to Admin, mark seen_at same as delivered_at
                $seenAt = $deliveredAt;
            } else {
                $seenAt = $msg->seen_at ? Carbon::parse($msg->seen_at)->format('d-m-Y h:i a') : null;
            }
    
            return [
                'id'             => $msg->id,
                'is_sent_by_me'  => $msg->sender_id == $authUser->id,
                'sender_id'      => $msg->sender_id,
                'receiver_id'    => $msg->receiver_id,
                'message'        => $msg->message,
                'file_path'      => $msg->file_path,
                'file_type'      => $msg->file_type,
                'file_name'      => $msg->file_name,
                'file_url'       => $msg->file_path ? asset($msg->file_path) : null,
                'delivered_at'   => $msg->delivered_at ? Carbon::parse($msg->delivered_at)->format('d-m-Y h:i a') : null,
                'seen_at'        => $seenAt,
                'created_at'     => Carbon::parse($msg->created_at)->format('d-m-Y h:i a'),
                'other_user_name'=> $otherUserName,
                'other_user_image'=> $otherUserImage,
            ];
        });

        return response()->json([
            'status' => '200',
            'message' => 'Chat messages fetched successfully.',
            'messages' => $messages
        ]);
    }


    // Send message (text or image/file)
    public function sendMessage(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user_id is required.'
            ]);
        }
        
        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ]);
        }
        
        if (!$request->has('user_id') || !$request->has('receiver_id')) {
            return response()->json([
                'status' => 400,
                'message' => 'user_id and receiver_id are required.'
            ]);
        }
        
        if ($request->user_id == $request->receiver_id) {
            return response()->json([
                'status' => 400,
                'message' => 'Sender and receiver cannot be the same.'
            ]);
        }
        // ✅ Allow receiver_id = 0 (Admin)
        $validator = Validator::make($request->all(), [
            'receiver_id'  => 'required|integer|min:0', // no exists rule
            'message'      => 'nullable|string',
            'file'         => 'nullable|file',
            'file_name'    => 'nullable|string',
            'product_id'   => 'nullable|integer',
            'category_name'=> 'nullable|string|max:255',   
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'message' => $validator->errors()->first()
            ]);
        }

        $receiverId = (int) $request->receiver_id;

        // ✅ Skip inactive check if receiver is Admin (0)
        if ($receiverId !== 0) {
            $receiver = AppUser::find($receiverId);
            if (!$receiver || $receiver->status !== 'active') {
                return response()->json([
                    'status'  => 403,
                    'message' => 'The other user\'s profile is inactive.'
                ], 403);
            }
        }

        // ✅ Handle file upload
        $filePath = null;
        $fileType = null;
        $fileName = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/chattings'), $fileName);
            $filePath = 'uploads/chattings/' . $fileName;
            $fileType = $file->getClientMimeType();
        }

        if (empty($request->message) && !$filePath) {
            return response()->json([
                'status' => 400,
                'message' => 'Cannot send empty message. Please provide a message or a file.'
            ], 400);
        }

        
        $message = Message::create([
            'sender_id'    => $authUser->id,
            'receiver_id'  => $receiverId,
            'message'      => $request->message,
            'file_path'    => $filePath,
            'file_type'    => $fileType,
            'file_name'    => $request->file_name,
            'delivered_at' => Carbon::now(),
            'product_id'   => $request->product_id,
            'category_name'=> $request->category_name, 
        ]);

        $message->file_url = $filePath ? asset($filePath) : null;

        // ✅ Send Push Notification only if receiver is AppUser
        if ($receiverId !== 0 && isset($receiver) && $receiver->device_token) {
            try {
                $messaging = app('firebase.messaging');
                $imageUrl = $filePath ? asset($filePath) : null;
                $senderImage = $authUser->profile_image 
                    ? asset($authUser->profile_image) 
                    : asset('default-avatar.png');

                $notificationTitle = $authUser->name ?? 'New Message';
                $notificationBody  = $request->message 
                                        ? $request->message 
                                        : ($filePath ? "File sent" : "Sent");

                $notification = Notification::create(
                    $notificationTitle,
                    $notificationBody,
                    $imageUrl
                );

                $cloudMessage = CloudMessage::withTarget('token', $receiver->device_token)
                    ->withNotification($notification)
                    ->withData([
                        'id'          => (string)$message->id,
                        'type'        => 'chat_message',
                        'sender_id'   => (string)$message->sender_id,
                        'receiver_id' => (string)$message->receiver_id,
                        'sender_name' => $authUser->name ?? 'New Message',
                        'sender_image'=> $senderImage ?? '',
                        'message'     => $notificationBody ?? '',
                        'file'        => $filePath ? $fileName : '',
                        'imageUrl'    => $imageUrl ?? '',
                        'time'        => Carbon::now()->format('d-m-Y h:i a'),
                        'title'       => $notificationTitle,
                        'body'        => $notificationBody,
                        'product_id'  => (string)($request->product_id ?? ''), 
                        'category_name' => $request->category_name ?? '',
                    ]);

                $messaging->send($cloudMessage);

            } catch (\Throwable $e) {
                Log::error('Chat push notification failed: '.$e->getMessage(), [
                    'trace' => $e->getTraceAsString(),
                ]);
            }
        }

        broadcast(new MessageSent($message))->toOthers();

        return response()->json([
            'status'  => 200,
            'message' => 'Message sent successfully.',
            'chat_message' => [
                'id'          => $message->id,
                'sender_id'   => $message->sender_id,
                'receiver_id' => $message->receiver_id,
                'message'     => $message->message,
                'file_path'   => $message->file_path,
                'file_type'   => $message->file_type,
                'file_name'   => $message->file_name,
                'file_url'    => $filePath ? asset($filePath) : null,
                'delivered_at'=> $message->delivered_at ? $message->delivered_at->format('d-m-Y h:i a') : null,
                'seen_at'     => $message->seen_at ? $message->seen_at->format('d-m-Y h:i a') : null,
                'created_at'  => $message->created_at->format('d-m-Y h:i a'),
                'updated_at'  => $message->updated_at->format('d-m-Y h:i a'),
                'product_id'  => $message->product_id,
                'category_name'=> $message->category_name,
            ]
        ]);
    }

    public function markAsSeen(Request $request)
    {
        $authUser = $request->user();
        
        $validator = Validator::make($request->all(), [
            'sender_id'  => 'required|integer|min:0',  
        ]);
        
        $senderId = $request->sender_id;
        

        $updatedCount = Message::where('receiver_id', $authUser->id)
            ->where('sender_id', $senderId)
            ->whereNull('seen_at')
            ->update(['seen_at' => Carbon::now()]);

        return response()->json([
            'status' => 200,
            'message' => $updatedCount > 0
                ? "Marked {$updatedCount} messages as seen."
                : "No unseen messages to update.",
            'data' => [
                'updated_count' => $updatedCount,
                'seen_at' => $updatedCount > 0 ? Carbon::now()->format('d-m-Y h:i a') : null,
            ]
        ]);
    }
    
    //delete account api
    public function deleteAccount(Request $request)
    {
        $authUser = $request->user();
    
        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user_id is required.'
            ], 400);
        }
    
        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }
    
        DB::beginTransaction();
        try {
            $userId = $request->user_id;
    
            
            AgriGuidePdf::where('user_id', $userId)->delete();
            AgriGuideVideo::where('user_id', $userId)->delete();
            AgriSupportSubCategory::where('user_id', $userId)->delete();
            AgriNews::where('user_id', $userId)->delete();
            CropEssential::where('user_id', $userId)->delete();
            TradehubInnerSubCategories::where('user_id', $userId)->delete();
            WarehouseSubCategories::where('user_id', $userId)->delete();
            SubEvent::where('user_id', $userId)->delete();
            UserNotification::where('user_id', $userId)->delete();
            AdminNotification::where('user_id', $userId)->delete();
            OthersModule::where('user_id', $userId)->delete();
    
            
            Message::where('sender_id', $userId)
                   ->orWhere('receiver_id', $userId)
                   ->delete();
    
            
            $pushNotifications = PushNotification::all();
            foreach ($pushNotifications as $push) {
                $ids = explode(',', $push->user_id);
                $ids = array_map('trim', $ids);
                if (in_array($userId, $ids)) {
                    $newIds = array_diff($ids, [$userId]);
                    if (empty($newIds)) {
                        $push->delete();
                    } else {
                        $push->user_id = implode(',', $newIds);
                        $push->save();
                    }
                }
            }
            
             DB::table('personal_access_tokens')
            ->where('tokenable_id', $userId)
            ->delete();
    
            
            AppUser::where('id', $userId)->delete();
    
            DB::commit();
    
            return response()->json([
                'status' => '200',
                'message' => 'Account and all related data deleted successfully.'
            ]);
    
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => '500',
                'message' => 'Error deleting account: ' . $e->getMessage()
            ], 500);
        }
    }
    
    //market price
    public function getMarketPriceLink()
    {
        return response()->json([
            'status' => '200',
            'message' => 'Market Price Link',
            'market_price_url' => 'https://enam.gov.in/web/dashboard/trade-data'
        ]);
    }
    
    
    //others modules
    public function getOthersallData(Request $request)
    {
        $query = OthersModule::query();

        $query->where('status', 'approved');

        $titleSearch = $request->input('title_search'); 

        if (!empty($titleSearch)) 
        {
            $query->where('title', 'like', '%' . $titleSearch . '%');
        }

        $categories = $query->latest()->get();

        $categories = $categories->filter(function ($item) {
            if ($item->user_id == 0) {
                return true; // Admin added, always include
            }
            $user = AppUser::find($item->user_id);
            return $user && $user->status === 'active';
        })->values();

        $categories->transform(function ($categories) {
            $categories->description = strip_tags($categories->description);
            $categories->image = asset($categories->image);
            $categories->links = strip_tags($categories->links);
            $categories->created_at_formatted = Carbon::parse($categories->created_at)->format('j M Y');
            $categories->time_formatted = Carbon::parse($categories->created_at)->format('g:i a');
            if ($categories->user_id == 0) 
            {
                $categories->added_by = 'Admin';
            } 
            else 
            {
                $user = AppUser::find($categories->user_id);
                $categories->added_by = $user ? $user->name : 'Unknown';
            }
            return $categories;
        });

        if ($categories->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No others list found.',
                'others_categories' => []
            ]);
        }

        return response()->json([
            'status' => '200',
            'message' => 'others list fetched successfully.',
            'others_categories' => $categories
        ]);
    }

    //others single data
    public function getSingleOthersData(Request $request)
    {
        if (!$request->has('others_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'others id is required.',
                'others' => null
            ],400);
        }

        $query = OthersModule::query();
        $query->where('id', $request->others_id);

        $othersdata = $query->first();
        if (!$othersdata) {
            return response()->json([
                'status' => '204',
                'message' => 'Others not found.',
                'others' => null
            ]);
        }

        $othersdata->description = strip_tags($othersdata->description);
        $othersdata->created_at_formatted = Carbon::parse($othersdata->created_at)->format('j M Y g:i a');
        $othersdata->image = $othersdata->image ? asset($othersdata->image) : null;
        $othersdata->links = strip_tags($othersdata->links);
        $othersdata->added_by_id= $othersdata->user_id;

        if ($othersdata->user_id == 0) 
        {
            $othersdata->added_by = 'Admin';
        } 
        else 
        {
            $user = AppUser::find($othersdata->user_id);
            $othersdata->added_by = $user ? $user->name : 'Unknown';
        }

        return response()->json([
            'status' => '200',
            'message' => 'Others fetched successfully.',
            'others' => $othersdata
        ]);
    }

    //add others
    public function addUserbasedOthers(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user is required.'
            ],400);
        }

        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:app_users,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'links' => 'nullable|url',
            'image' => 'required|image',
        ], [
            'title.max' => 'Headline must not exceed 255 characters.',
        ]);
        
        if ($validator->fails()) {
            $firstError = $validator->errors()->first();
            return response()->json([
                'status' => 422,
                'message' => $firstError
            ]);
        }
        

        $data = [
            'user_id' => $request->user_id,
            'title' => $request->title,
            'description' => $request->description,
            'links' => $request->links,
            'status' => 'pending',
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/others_module');
        }

        $others = OthersModule::create($data);

        return response()->json([
            'status' => '200',
            'message' => 'Others Added Successfully, Please Wait For the Admin Approval.',
            'user_based_others' => $others
        ]);
    }

    public function updateUserbasedOthers(Request $request)
    {
        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user is required.'
            ],400);
        }
        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('others_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'others id is required.'
            ],400);
        }

        $others = OthersModule::find($request->others_id);

         if (!$others) {
            return response()->json([
                'status' => '404',
                'message' => 'others not found.'
            ], 404);
        }

        if ($others->user_id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        
        
        $validator = Validator::make($request->all(), [
            'others_id' => 'required|exists:others_module,id',
            'user_id' => 'required|exists:app_users,id',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'links' => 'nullable|url',
            'image' => 'nullable|image',
        ], [
            'title.max' => 'Headline must not exceed 255 characters.',
        ]);
        
        if ($validator->fails()) {
            $firstError = $validator->errors()->first();
            return response()->json([
                'status' => 422,
                'message' => $firstError
            ]);
        }




        $data = [
            'status' => 'pending',
        ];

        if ($request->filled('title')) {
            $data['title'] = $request->title;
        }

        if ($request->filled('description')) {
            $data['description'] = $request->description;
        }

        if ($request->filled('links')) {
            $data['links'] = $request->links;
        }

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/others_module');
        }

        $others->update($data);

        return response()->json([
            'status' => '200',
            'message' => 'Others Updated Successfully, Please Wait For the Admin Approval.',
            'user_based_others' => $others->fresh()
        ]);
    }

    public function getUserbasedOthersData(Request $request)
    {

        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user is required.'
            ],400);
        }
        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        $query = OthersModule::where('user_id', $request->user_id);

        $titleSearch = $request->input('title_search'); 

        if (!empty($titleSearch)) 
        {
            $query->where('title', 'like', '%' . $titleSearch . '%');
        }

        $categories = $query->latest()->get();

        $categories->transform(function ($categories) {
            $categories->description = strip_tags($categories->description);
            $categories->image = asset($categories->image);
            $categories->links = strip_tags($categories->links);
            $categories->status = ucfirst($categories->status);
            $categories->created_at_formatted = Carbon::parse($categories->created_at)->format('j M Y');
            $categories->time_formatted = Carbon::parse($categories->created_at)->format('g:i a');
           
            $user = AppUser::find($categories->user_id);
            $categories->added_by = $user ? $user->name : 'Unknown';
          
            return $categories;
        });

        if ($categories->isEmpty()) {
            return response()->json([
                'status' => '204',
                'message' => 'No others list found added by you.',
                'user_based_others_list_data' => []
            ]);
        }

        return response()->json([
            'status' => '200',
            'message' => 'others list fetched successfully.',
            'user_based_others_list_data' => $categories
        ]);
    }

    public function getUserbasedSingleOthersdata(Request $request)
    {

        $authUser = $request->user();

        if (!$request->has('user_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'user is required.'
            ],400);
        }
        if ($authUser->id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);
        }

        if (!$request->has('others_id')) {
            return response()->json([
                'status' => '400',
                'message' => 'others id is required.',
                'user_based_others' => null
            ],400);
        }

        $others = OthersModule::find($request->others_id);

         if (!$others) {
            return response()->json([
                'status' => '404',
                'message' => 'others not found.'
            ], 404);
        }

        if ($others->user_id != $request->user_id) {
            return response()->json([
                'status' => '403',
                'message' => 'Unauthorized: user ID mismatch with token.'
            ], 403);  
        }

        $query = OthersModule::query();
        $query->where('id', $request->others_id);

        $othersdata = $query->first();
        if (!$othersdata) {
            return response()->json([
                'status' => '204',
                'message' => 'Others not found.',
                'user_based_others_single_data' => null
            ], 204);
        }

        $othersdata->description = strip_tags($othersdata->description);
        $othersdata->created_at_formatted = Carbon::parse($othersdata->created_at)->format('j M Y g:i a');
        $othersdata->image = $othersdata->image ? asset($othersdata->image) : null;
        $othersdata->links = strip_tags($othersdata->links);
        $othersdata->status = ucfirst($othersdata->status);

        $user = AppUser::find($othersdata->user_id);
        $othersdata->added_by = $user ? $user->name : 'Unknown';


        return response()->json([
            'status' => '200',
            'message' => 'Others fetched successfully.',
            'user_based_others_single_data' => $othersdata
        ]);
    }
    
    





}