<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Logs;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
    //    return $request;
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            // dd($validator->errors());
            return redirect()->route('admin.login')  // Redirect back to the login page
                ->withErrors($validator)  // Pass validation errors to the view
                ->withInput();  // Retain the old input values
        }
//   return $request;
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();
            // return $user;die;
            $log = new Logs();
            $log->users_id = $user->id;
            $log->ip_address = $request->ip();
            $log->login_time = Carbon::now();
            Log::info('Login time: ' . $log->login_time);
            // return $log;die;
            $log->save();
            if ($user->email) {
                Session::put('user_id', $user->id);
                // return $request;
                return redirect()->route('admin.dashboard')->with('success', 'Welcome back to the Dashboard');
            } else {
                Auth::logout();
                return redirect()->route('admin.login')->with('error', 'Unauthorized access.');
            }
        }
        // return $user;

        return redirect()->route('admin.login')->with('error', 'Invalid login credentials.');
    }

    public function logout()
    {
        $user = Auth::user();

        if ($user) {
            $log = Logs::where('users_id', $user->id)
                ->latest('login_time')
                ->first();
            if ($log) {
                $log->logout_time = Carbon::now();
                Log::info('Logout time: ' . $log->logout_time);
                $log->save();
            }

            // Log the user out
            Auth::logout();
        }

        Auth::logout();
        Session::flush();

        // Redirect to the login page with a success message
        return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }
}
