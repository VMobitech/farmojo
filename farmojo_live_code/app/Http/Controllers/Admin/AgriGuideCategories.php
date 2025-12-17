<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgriGuideCategory;
use Illuminate\Http\Request;
use App\Traits\ImageUploadTrait;
use Illuminate\Support\Facades\Storage;

class AgriGuideCategories extends Controller
{
    use ImageUploadTrait;

    public function index()
    {
        $agriguidecategories = AgriGuideCategory::orderBy('priority_order')->get();
        return view('admin.agriguide_categories.index', compact('agriguidecategories'));
    }

    public function create()
    {
        return view('admin.agriguide_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive',
            'priority_order' => 'required|integer|min:0'
        ]);

        AgriGuideCategory::create([
            'title' => $request->title,
            'image' => $this->uploadImage($request->file('image'), 'uploads/agriguide'),
            'status' => $request->status,
            'priority_order' => $request->priority_order
        ]);

        return redirect()->route('agri-guide-categories.index')->with('success', 'Category created successfully');
    }

    public function edit(AgriGuideCategory $agri_guide_category)
    {
        return view('admin.agriguide_categories.edit', compact('agri_guide_category'));
    }

    public function update(Request $request, AgriGuideCategory $agri_guide_category)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive',
            'priority_order' => 'required|integer|min:0'
        ]);

        $data = [
            'title' => $request->title,
            'status' => $request->status,
            'priority_order' => $request->priority_order
        ];

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($agri_guide_category->image) {
                Storage::disk('public')->delete($agri_guide_category->image);
            }
            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/agriguide');
        }

        $agri_guide_category->update($data);

        return redirect()->route('agri-guide-categories.index')->with('success', 'Category updated successfully');
    }

    public function destroy(AgriGuideCategory $agri_guide_category)
    {
        Storage::disk('public')->delete($agri_guide_category->image);
        $agri_guide_category->delete();
        return redirect()->route('agri-guide-categories.index')->with('success', 'Category deleted successfully');
    }
}
