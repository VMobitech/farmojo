<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Crop;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;

class CropController extends Controller
{
    use ImageUploadTrait;

    public function index()
    {
        $crops = Crop::latest()->get();
        return view('admin.crops.index', compact('crops'));
    }

    public function create()
    {
        return view('admin.crops.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive'
        ]);

        $crop = new Crop();
        $crop->name = $request->name;
        $crop->status = $request->status;
        $crop->image = $this->uploadImage($request->file('image'), 'uploads/crops');

        $crop->save();

        return redirect()->route('crops.index')
            ->with('success', 'Crop created successfully');
    }

    public function show(Crop $crop)
    {
        return view('admin.crops.show', compact('crop'));
    }

    public function edit(Crop $crop)
    {
        return view('admin.crops.edit', compact('crop'));
    }

    public function update(Request $request, Crop $crop)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive'
        ]);

        $crop->name = $request->name;
        $crop->status = $request->status;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($crop->image && file_exists(public_path($crop->image))) {
                unlink(public_path($crop->image));
            }
            $crop->image = $this->uploadImage($request->file('image'), 'uploads/crops');
        }

        $crop->save();

        return redirect()->route('crops.index')
            ->with('success', 'Crop updated successfully');
    }

    public function destroy(Crop $crop)
    {
        try {
            // Delete image if exists
            if ($crop->image && file_exists(public_path($crop->image))) {
                unlink(public_path($crop->image));
            }

            $crop->delete();

            return redirect()->route('crops.index')
                ->with('success', 'Crop deleted successfully');
        } catch (\Exception $e) {
            return redirect()->route('crops.index')
                ->with('error', 'Failed to delete crop. Please try again.');
        }
    }
}
