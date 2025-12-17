<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TermsConditions;
use Illuminate\Http\Request;

class TermsConditionsController extends Controller
{

    public function editWithoutId()
    {
        $termsconditions = TermsConditions::first();
        
        return view('admin.termsconditions.edit', [
            'termsconditions' => $termsconditions,
            'page_title' => 'Edit Terms & Conditions'
        ]);
    }


    public function update(Request $request, TermsConditions $termsconditions)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        $termsconditions->update($request->all());
        return redirect()->route('termsconditions.edit')->with('success', 'termsconditions updated successfully');
    }

    
} 