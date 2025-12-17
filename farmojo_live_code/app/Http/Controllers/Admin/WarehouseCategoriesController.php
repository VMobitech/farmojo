<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WarehouseCategories;
use Illuminate\Http\Request;
use App\Traits\ImageUploadTrait;
use Illuminate\Support\Facades\Storage;

class WarehouseCategoriesController extends Controller
{
    use ImageUploadTrait;

    public function index()
    {
        $categories = WarehouseCategories::orderBy('priority_order')->get();
        return view('admin.warehouse_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.warehouse_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive',
            'priority_order' => 'required|integer|min:0'
        ]);

        WarehouseCategories::create([
            'title' => $request->title,
            'image' => $this->uploadImage($request->file('image'), 'uploads/warehouse_categories'),
            'status' => $request->status,
            'priority_order' => $request->priority_order
        ]);

        return redirect()->route('warehouse-categories.index')->with('success', 'Warehouse Category created successfully');
    }

    public function edit(WarehouseCategories $warehouseCategory)
    {
        return view('admin.warehouse_categories.edit', compact('warehouseCategory'));
    }

    public function update(Request $request, WarehouseCategories $warehouseCategory)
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
            if ($warehouseCategory->image) {
                Storage::disk('public')->delete($warehouseCategory->image);
            }
            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/warehouse_categories');
        }

        $warehouseCategory->update($data);

        return redirect()->route('warehouse-categories.index')->with('success', 'Warehouse Category updated successfully');
    }

    public function destroy(WarehouseCategories $warehouseCategory)
    {
        if ($warehouseCategory->image) {
            Storage::disk('public')->delete($warehouseCategory->image);
        }
        $warehouseCategory->delete();

        return redirect()->route('warehouse-categories.index')->with('success', 'Warehouse Category deleted successfully');
    }
}
