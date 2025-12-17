<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showForgotPasswordForm()
    {
        return view('admin.forgot-password');
    }

    public function sendOTP(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $admin = User::where('email', $request->email)->first();
        $otp = rand(100000, 999999);

        // Store OTP in session
        Session::put('reset_otp', $otp);
        Session::put('reset_email', $request->email);

        // Send OTP via email
        Mail::send('emails.admin-otp', ['otp' => $otp], function($message) use($request) {
            $message->to($request->email);
            $message->subject('Password Reset OTP');
        });

        return redirect()->route('admin.verify-otp')
            ->with('success', 'OTP has been sent to your email address.');
    }

    public function showVerifyOTPForm()
    {
        if (!Session::has('reset_otp')) {
            return redirect()->route('admin.forgot.password')
                ->with('error', 'Please request a new OTP.');
        }
        return view('admin.verify-otp');
    }

    public function verifyOTP(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric|digits:6'
        ]);

        if ($request->otp == Session::get('reset_otp')) {
            return redirect()->route('admin.reset.password')
                ->with('success', 'OTP verified successfully.');
        }

        return back()->with('error', 'Invalid OTP. Please try again.');
    }

    public function showResetPasswordForm()
    {
        if (!Session::has('reset_email')) {
            return redirect()->route('admin.forgot.password')
                ->with('error', 'Please request a new password reset.');
        }
        return view('admin.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed'
        ]);

        $admin = User::where('email', Session::get('reset_email'))->first();
        $admin->password = Hash::make($request->password);
        $admin->save();

        // Clear session
        Session::forget(['reset_otp', 'reset_email']);

        return redirect()->route('admin.login')
            ->with('success', 'Password has been reset successfully.');
    }
}
