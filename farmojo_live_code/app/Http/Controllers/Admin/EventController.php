<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use App\Traits\ImageUploadTrait;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    use ImageUploadTrait;

    public function index()
    {
        $events = Event::orderBy('priority_order')->get();
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive',
            'priority_order' => 'required|integer|min:0'
        ]);

        Event::create([
            'title' => $request->title,
            'image' => $this->uploadImage($request->file('image'), 'uploads/events'),
            'status' => $request->status,
            'priority_order' => $request->priority_order
        ]);

        return redirect()->route('events.index')->with('success', 'Event created successfully');
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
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
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $data['image'] = $this->uploadImage($request->file('image'), 'uploads/events');
        }

        $event->update($data);

        return redirect()->route('events.index')->with('success', 'Event updated successfully');
    }

    public function destroy(Event $event)
    {
        Storage::disk('public')->delete($event->image);
        $event->delete();
        return redirect()->route('events.index')->with('success', 'Event deleted successfully');
    }
}
