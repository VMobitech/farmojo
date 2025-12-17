<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TradehubCategories;
use Illuminate\Http\Request;

class TradehubCategoryController extends Controller
{
   
    public function index()
    {

        $categories = TradehubCategories::latest()->get();

        return view('admin.tradehub_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.tradehub_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
           'name' => 'required|string|max:255',
           'status' => 'required|in:active,inactive',
        ]);

        $categories = new TradehubCategories();
        $categories->name = $request->name;
        $categories->status = $request->status;

        $categories->save();

        return redirect()->route('tradehub-categories.index')
            ->with('success', 'Category created successfully');
    }

    public function show($id)
    {
        $categories = TradehubCategories::find($id);
        return view('admin.tradehub_categories.show', compact('categories'));
    }

    public function edit($id)
    {     
        $categories = TradehubCategories::find($id);
        return view('admin.tradehub_categories.edit', compact('categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $categories = TradehubCategories::findOrFail($id);
        $categories->name = $request->name;
        $categories->status = $request->status;

        $categories->save();

        return redirect()->route('tradehub-categories.index')
            ->with('success', 'Category updated successfully');
    }

    public function destroy($id)
    {     
        $categories = TradehubCategories::find($id);

        // return $categories;
        if ($categories->Tradesub()->exists()) {
            return redirect()->route('tradehub-categories.index')
                ->with('error', 'Cannot delete category because it has associated subcategory. Please delete the subcategory first or assing them to different category.');
        }
        $categories->delete();
        return redirect()->route('tradehub-categories.index')->with('success', 'Category deleted successfully');
    }
    

}
