<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Countries;
use Illuminate\Http\Request;

class CountriesController extends Controller
{
   
    public function index()
    {

        $countries = Countries::latest()->get();

        return view('admin.countries.index', compact('countries'));
    }

    public function create()
    {
        return view('admin.countries.create');
    }

    public function store(Request $request)
    {
        $request->validate([
           'name' => 'required|string|max:255|unique:countries,name',
        ]);

        $countries = new Countries();
        $countries->name = $request->name;

        $countries->save();

        return redirect()->route('countries.index')
            ->with('success', 'Country created successfully');
    }

    public function show($id)
    {
        $countries = Countries::find($id);
        return view('admin.countries.show', compact('countries'));
    }

    public function edit($id)
    {     
        $countries = Countries::find($id);
        return view('admin.countries.edit', compact('countries'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:countries,name',
        ]);

        $countries = Countries::findOrFail($id);
        $countries->name = $request->name;

        $countries->save();

        return redirect()->route('countries.index')
            ->with('success', 'Country updated successfully');
    }

    public function destroy($id)

    {     
        $countries = Countries::find($id);

        // return $countries;
        if ($countries->states()->exists()) {
            return redirect()->route('countries.index')
                ->with('error', 'Cannot delete country because it has associated states. Please delete the states first or assing them to different country.');
        }
        $countries->delete();
        return redirect()->route('countries.index')->with('success', 'Country deleted successfully');
    }
    

}
