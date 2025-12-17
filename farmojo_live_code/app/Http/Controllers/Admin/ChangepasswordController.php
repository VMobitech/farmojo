<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangepasswordController extends Controller
{
    
    public function index()
    {
        $page_title = "Change Password";
        return view('admin.changepassword.edit', compact('page_title'));
    }

 
    public function store(Request $request)
    {
        // Validate input data
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string', 
            'new_password' => [
                'required',
                'string',
                'min:6', 
                'confirmed',  
                'regex:/[0-9]/', 
                'regex:/[\W]/',
            ],
            'new_password_confirmation' => 'required|string|min:6|same:new_password', 
        ]);
    
      
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
    
    
        $user = Auth::user();
    
       
        if (!password_verify($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Current password is incorrect.'])->withInput();
        }

        $user->update(['password' => Hash::make($request->new_password)]);
    
        return redirect()->route('admin.login')->with('success', 'Password changed successfully');
    }
}
