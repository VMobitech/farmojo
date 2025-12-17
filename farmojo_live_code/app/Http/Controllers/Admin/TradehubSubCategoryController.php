<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TradehubCategories;
use App\Models\TradehubSubCategories;
use Illuminate\Http\Request;

class TradehubSubCategoryController extends Controller
{
    public function index()
    {
        $categories = TradehubCategories::orderBy('id')->get();
        $subcategories = TradehubSubCategories::with('Tradecat')->latest()->get();
        return view('admin.tradehub_subcategories.index', compact('subcategories','categories'));
    }

    public function create()
    {
        $categories = TradehubCategories::where('status', 'active')->orderBy('id')->get();
        return view('admin.tradehub_subcategories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tradehub_cat_id' => 'required|exists:tradehub_categories,id',
            'name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $subcategory = new TradehubSubCategories();
        $subcategory->tradehub_cat_id = $request->tradehub_cat_id;
        $subcategory->name = $request->name;
        $subcategory->status = $request->status;
        $subcategory->save();

        return redirect()->route('tradehub-subcategories.index')
            ->with('success', 'Tradehub Subcategory created successfully');
    }

    public function show($id)
    {
        $subcategory = TradehubSubCategories::with('Tradecat')->findOrFail($id);
        return view('admin.tradehub_subcategories.show', compact('subcategory'));
    }

    public function edit($id)
    {
        $subcategory = TradehubSubCategories::findOrFail($id);
        $categories = TradehubCategories::where('status', 'active')->orderBy('name')->get();
        return view('admin.tradehub_subcategories.edit', compact('subcategory', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $subcategory = TradehubSubCategories::findOrFail($id);

        $request->validate([
            'tradehub_cat_id' => 'required|exists:tradehub_categories,id',
            'name' => 'required|string|max:255' . $subcategory->id,
            'status' => 'required|in:active,inactive',
        ]);

        $subcategory->tradehub_cat_id = $request->tradehub_cat_id;
        $subcategory->name = $request->name;
        $subcategory->status = $request->status;
        $subcategory->save();

        return redirect()->route('tradehub-subcategories.index')
            ->with('success', 'Tradehub Subcategory updated successfully');
    }

    public function destroy($id)
    {
        $subcategory = TradehubSubCategories::findOrFail($id);
        if ($subcategory->Tradeinner()->exists()) {
            return redirect()->route('tradehub-subcategories.index')
                ->with('error', 'Cannot delete subcategory because it has associated innercategory. Please delete the innercategory first or assing them to different subcategory.');
        }
        $subcategory->delete();

        return redirect()->route('tradehub-subcategories.index')
            ->with('success', 'Tradehub Subcategory deleted successfully');
    }
}
