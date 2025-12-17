<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgriSupportCategory;
use Illuminate\Http\Request;
use App\Traits\ImageUploadTrait;
use Illuminate\Support\Facades\Storage;

class AgriSupportCategoriesController extends Controller
{
    use ImageUploadTrait;

    public function index()
    {
        $agrisupportcategories = AgriSupportCategory::orderBy('priority_order')->get();
        return view('admin.agrisupport_categories.index', compact('agrisupportcategories'));
    }

    public function create()
    {
        return view('admin.agrisupport_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive',
            'priority_order' => 'required|integer|min:0'
        ]);

        AgriSupportCategory::create([
            'title' => $request->title,
            'image' => $this->uploadImage($request->file('image'), 'uploads/agrisupport'),
            'status' => $request->status,
            'priority_order' => $request->priority_order
        ]);

        return redirect()->route('agri-support-categories.index')->with('success', 'Category created successfully');
    }

    public function edit(AgriSupportCategory $agri_support_category)
    {
        return view('admin.agrisupport_categories.edit', compact('agri_support_category'));
    }

    public function update(Request $request, AgriSupportCategory $agri_support_category)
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
            if ($agri_support_category->image) {
                Storage::disk('public')->delete($agri_support_category->image);
            }
            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/agrisupport');
        }

        $agri_support_category->update($data);

        return redirect()->route('agri-support-categories.index')->with('success', 'Category updated successfully');
    }

    public function destroy(AgriSupportCategory $agri_support_category)
    {
        Storage::disk('public')->delete($agri_support_category->image);
        $agri_support_category->delete();
        return redirect()->route('agri-support-categories.index')->with('success', 'Category deleted successfully');
    }
}
