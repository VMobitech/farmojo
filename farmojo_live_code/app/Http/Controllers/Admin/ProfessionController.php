<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profession;
use Illuminate\Http\Request;

class ProfessionController extends Controller
{
    public function index()
    {
        
        $professions = Profession::latest()->get();

        return view('admin.professions.index', compact('professions'));
    }


    public function create()
    {
        return view('admin.professions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:profession',
            'status' => 'required|in:active,inactive',
        ]);

        Profession::create($request->all());
        return redirect()->route('professions.index')->with('success', 'Profession created successfully');
    }

    public function edit(Profession $profession)
    {
        return view('admin.professions.edit', compact('profession'));
    }

    public function update(Request $request, Profession $profession)
    {
        $request->validate([
            'name' => 'required|unique:profession,name,' . $profession->id,
            'status' => 'required|in:active,inactive',
        ]);

        $profession->update($request->all());
        return redirect()->route('professions.index')->with('success', 'Profession updated successfully');
    }

    public function destroy(Profession $profession)
    {
        $profession->delete();
        return redirect()->route('professions.index')->with('success', 'Profession deleted successfully');
    }
} 