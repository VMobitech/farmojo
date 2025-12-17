<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Disclaimer;
use Illuminate\Http\Request;

class DisclaimerController extends Controller
{

    public function editWithoutId()
    {
        $disclaimer = Disclaimer::first();
        
        return view('admin.disclaimer.edit', [
            'disclaimer' => $disclaimer,
            'page_title' => 'Edit Disclaimer'
        ]);
    }


    public function update(Request $request, Disclaimer $disclaimer)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        $disclaimer->update($request->all());
        return redirect()->route('disclaimer.edit')->with('success', 'Disclaimer updated successfully');
    }

    
} 