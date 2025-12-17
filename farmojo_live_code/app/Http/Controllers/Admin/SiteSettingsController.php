<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\SiteSettings;

class SiteSettingsController extends Controller
{
    protected $page_title = 'SiteSettings';

    public function editWithoutId()
    {
        $settings = SiteSettings::first();

        
        return view('admin.sitesettings.edit', [
            'settings' => $settings,
            'page_title' => 'Edit Site Settings'
        ]);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'site_name' => 'required',
            'logo' => 'nullable|mimes:jpeg,jpg,png,gif,svg',
            'fav_icon' => 'nullable|mimes:jpeg,jpg,png,gif,svg',
            'support_title' => 'required',
            'support_description' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'whatsapp' => 'required'
           
        ]);

        if ($validator->fails()) {
            dd($validator->errors());
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = SiteSettings::findOrFail($id);

        // Handle Image Uploads
        foreach (['logo', 'fav_icon'] as $imageField) {
            if ($request->hasFile($imageField)) {
                $propImage = $request->file($imageField);
                $directory = public_path('uploads/site-settings/');
                $imageName = time() . '_' . $propImage->getClientOriginalName();
                $propImage->move($directory, $imageName);
                $data->$imageField = 'uploads/site-settings/' . $imageName;
            }
        }

        // Update other fields
        $data->site_name = $request->site_name;
        $data->support_title = $request->support_title;
        $data->support_description = $request->support_description;
        $data->email = $request->email;
        $data->phone = $request->phone;
        $data->whatsapp = $request->whatsapp;
        $data->save();

        return redirect()->route('site-settings.edit')->with('success', 'Site Settings updated successfully');
    }


}
