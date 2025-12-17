<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutusApp;
use Illuminate\Http\Request;

class AboutusAppController extends Controller
{

    public function editWithoutId()
    {
        $aboutus = AboutusApp::first();
        
        return view('admin.aboutusapp.edit', [
            'aboutus' => $aboutus,
            'page_title' => 'Edit About Us'
        ]);
    }


    public function update(Request $request, AboutusApp $aboutusapp)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        $aboutusapp->update($request->all());
        return redirect()->route('aboutusapp.edit')->with('success', 'Aboutus updated successfully');
    }
    
    public function getDummydelete()
    {
        return response()->json([
            'status' => '200',
            'message' => 'Account Deleted Successfully'
        ]);
    }
    
    

    
} 