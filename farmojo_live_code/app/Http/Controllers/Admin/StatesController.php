<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Countries;
use App\Models\States;
use Illuminate\Http\Request;

class StatesController extends Controller
{
   

    public function index()
    {
        $states = States::with('countries')->latest()->get();

        return view('admin.states.index', compact('states'));
    }


    public function create()
    {
        $countries = Countries::all();
        return view('admin.states.create',compact('countries'));
    }

    public function store(Request $request)
    {
        $request->validate([
           'country_id' => 'required|exists:countries,id',
           'name' => 'required|string|max:255|unique:states,name'
        ]);

        $states = new States();

        $states->country_id = $request->country_id;
        $states->name = $request->name;

        $states->save();

        return redirect()->route('states.index')
            ->with('success', 'States created successfully');
    }

    public function show($id)
    {
        $states = States::find($id);
        return view('admin.states.show', compact('states'));
    }

    public function edit($id)
    {     
        $states = States::findOrFail($id);
        $countries = Countries::all();
        return view('admin.states.edit', compact('states','countries'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([

            'country_id' => 'required|exists:countries,id',
            'name' => 'required|string|max:255|unique:states,name'
        ]);

        $states = States::findOrFail($id);
        $states->country_id = $request->country_id;
        $states->name = $request->name;

        $states->save();

        return redirect()->route('states.index')
            ->with('success', 'State updated successfully');
    }

    public function destroy($id)
    {     
        $states = States::find($id);
        
        $states->delete();
          return redirect()->route('states.index')->with('success', 'State deleted successfully');
    }
    

}
