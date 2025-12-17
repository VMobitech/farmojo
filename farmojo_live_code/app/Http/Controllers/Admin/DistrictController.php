<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{District, States, Countries};

use Illuminate\Http\Request;

class DistrictController extends Controller
{
    public function index()
    {

        $query = District::with(['state', 'country']);

        $districts = $query->latest()->get();

        return view('admin.districts.index', compact('districts'));
    }


    public function create()
    {
        $countries = Countries::all();
        $states = States::all();
        return view('admin.districts.create', compact('countries', 'states'));
    }
    public function getStates($country_id)
    {  
        
        $states = States::where('country_id', $country_id)->get();
        // return $states;
        return response()->json($states);
    }

    public function getDistricts($state_id)
    {  
        $districts = District::where('states_id', $state_id)->get();
        return response()->json($districts);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:districts',
            'states_id' => 'required|exists:states,id',
            'country_id' => 'required|exists:countries,id',
        ]);

        District::create($request->all());
        return redirect()->route('districts.index')->with('success', 'District created successfully');
    }

    public function edit(District $district)
    {
        $states = States::all();
        $countries = Countries::all();
        return view('admin.districts.edit', compact('district', 'states', 'countries'));
    }

    public function update(Request $request, District $district)
    {
        $request->validate([
            'name' => 'required|unique:districts,name,' . $district->id,
            'states_id' => 'required|exists:states,id',
            'country_id' => 'required|exists:countries,id',
        ]);

        $district->update($request->all());
        return redirect()->route('districts.index')->with('success', 'District updated successfully');
    }

    public function destroy(District $district)
    {
        $district->delete();
        return redirect()->route('districts.index')->with('success', 'District deleted successfully');
    }
}
