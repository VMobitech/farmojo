<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{District, States, Countries, Mandal};

use Illuminate\Http\Request;

class MandalController extends Controller
{
    public function index()
    {
        $query = Mandal::with(['district', 'state', 'country']);

        $mandals = $query->latest()->get();

        return view('admin.mandals.index', compact('mandals'));
    }


    public function create()
    {
        $districts = District::all();
        $states = States::all();
        $countries = Countries::all();
        return view('admin.mandals.create', compact('districts', 'states', 'countries'));
    }
    public function getDistrict($country_id)
    {

        $states = States::where('country_id', $country_id)->get();
        // return $states;
        return response()->json($states);
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:mandal',
            'district_id' => 'required|exists:districts,id',
            'states_id' => 'required|exists:states,id',
            'country_id' => 'required|exists:countries,id',
        ]);
        // return $request;
        Mandal::create($request->all());
        return redirect()->route('mandals.index')->with('success', 'Mandal created successfully');
    }

    public function edit(Mandal $mandal)
    {
        $districts = District::all();
        $countries = Countries::all();
        $states = States::all();
        return view('admin.mandals.edit', compact('mandal', 'districts', 'states', 'countries'));
    }

    public function update(Request $request, Mandal $mandal)
    {
        $request->validate([
            'name' => 'required|unique:mandal,name,' . $mandal->id,
            'district_id' => 'required|exists:districts,id',
            'states_id' => 'required|exists:states,id',
            'country_id' => 'required|exists:countries,id',
        ]);

        $mandal->update($request->all());
        return redirect()->route('mandals.index')->with('success', 'Mandal updated successfully');
    }

    public function destroy(Mandal $mandal)
    {
        $mandal->delete();
        return redirect()->route('mandals.index')->with('success', 'Mandal deleted successfully');
    }
}
