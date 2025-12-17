<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{TradehubInnerCategories, TradehubSubCategories, TradehubCategories};
use Illuminate\Http\Request;
use App\Traits\ImageUploadTrait;

class TradehubInnerCategoryController extends Controller
{
    use ImageUploadTrait;

    public function index()
    {
        $categories = TradehubCategories::latest()->get();
        $subcategories = TradehubSubCategories::latest()->get();
        $innercategories = TradehubInnerCategories::with(['Tradecat', 'Tradesub'])->latest()->get();
        return view('admin.tradehub_innercategories.index', compact('innercategories','categories','subcategories'));
    }

    public function create()
    {
        $categories = TradehubCategories::where('status', 'active')->get();
        $subcategories = TradehubSubCategories::where('status', 'active')->get();
        return view('admin.tradehub_innercategories.create', compact('categories', 'subcategories'));
    }

    public function getTradesubcat($tradehub_cat_id)
    {  
        
        $subcategories = TradehubSubCategories::where('tradehub_cat_id', $tradehub_cat_id)->where('status', 'active')->get();
        // return $subcategories;
        return response()->json($subcategories);
    }

    public function getTradeinnercat($tradehub_subcat_id)
    {  
        $innercategories = TradehubInnerCategories::where('tradehub_subcat_id', $tradehub_subcat_id)->where('status', 'active')->get();
        return response()->json($innercategories);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:tradehub_inner_categories',
            'tradehub_subcat_id' => 'required|exists:tradehub_sub_categories,id',
            'tradehub_cat_id' => 'required|exists:tradehub_categories,id',
            'status' => 'required|in:active,inactive',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = $this->uploadImage($request->file('image'), 'uploads/tradehub');

        TradehubInnerCategories::create([
            'name' => $request->name,
            'tradehub_subcat_id' => $request->tradehub_subcat_id,
            'tradehub_cat_id' => $request->tradehub_cat_id,
            'status' => $request->status,
            'image' => $imagePath,
        ]);

        return redirect()->route('tradehub-innercategories.index')
            ->with('success', 'Inner Category created successfully');
    }

    public function edit($id)
    {
        $tradehubinnercategory = TradehubInnerCategories::findOrFail($id);
        $categories = TradehubCategories::where('status', 'active')->orderBy('name')->get();
        $subcategories = TradehubSubCategories::where('status', 'active')
            ->where('tradehub_cat_id', $tradehubinnercategory->tradehub_cat_id)
            ->orderBy('name')->get();

        return view('admin.tradehub_innercategories.edit', compact('tradehubinnercategory', 'categories', 'subcategories'));
    }

    public function update(Request $request, $id)
    {
        $tradehubinnercategory = TradehubInnerCategories::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:tradehub_inner_categories,name,' . $tradehubinnercategory->id,
            'tradehub_subcat_id' => 'required|exists:tradehub_sub_categories,id',
            'tradehub_cat_id' => 'required|exists:tradehub_categories,id',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $tradehubinnercategory->name = $request->name;
        $tradehubinnercategory->tradehub_cat_id = $request->tradehub_cat_id;
        $tradehubinnercategory->tradehub_subcat_id = $request->tradehub_subcat_id;
        $tradehubinnercategory->status = $request->status;

        if ($request->hasFile('image')) {
            $tradehubinnercategory->image = $this->uploadImage($request->file('image'), 'uploads/tradehub');
        }

        $tradehubinnercategory->save();

        return redirect()->route('tradehub-innercategories.index')
            ->with('success', 'Inner Category updated successfully');
    }

    public function destroy($id)
    {
        $tradehubinnercategory = TradehubInnerCategories::findOrFail($id);

        // If innercategory has related models (e.g., future relation check), add a check here

        $tradehubinnercategory->delete();

        return redirect()->route('tradehub-innercategories.index')
            ->with('success', 'Inner Category deleted successfully');
    }

}
