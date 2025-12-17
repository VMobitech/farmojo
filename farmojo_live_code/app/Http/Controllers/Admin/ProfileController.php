<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Traits\ImageUploadTrait;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    protected $page_title;
    use ImageUploadTrait;

    public function __construct()
    {
        $this->page_title = "Profile";
    }

   
  public function editWithoutId()
    {
        $data = User::first();
        // return $data;
        return view('admin.profile.edit', [
            'data' => $data,
            'page_title' => 'Edit Profile Details'
        ]);
    }

   
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => "required|string|max:15",
            'email' => "required",
            'profile_image' => 'nullable|mimes:jpeg,jpg,png,gif|max:10000',
        ]);

        if ($validator->fails()) {
            // dd($validator->errors());

            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = User::findOrFail($id);
        $data->name = $request->name;
        $data->email = $request->email;
        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            if ($data->profile_image && file_exists(public_path($data->profile_image))) {
                unlink(public_path($data->profile_image));
            }
            $data->profile_image = $this->uploadImage($request->file('profile_image'), 'uploads/profiledata');
        }
        $data->updated_at = now();
        $data->save();

        return redirect()->route('profile.edit', $data->id)
            ->with('success', 'Profile updated successfully');
    }
}
