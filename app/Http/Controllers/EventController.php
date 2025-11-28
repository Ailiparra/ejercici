<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Carbon\Carbon;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::orderBy('date')->orderBy('start_time')->get();
        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'nullable|after:start_time',
            'color' => 'string'
        ]);

        Event::create($request->all());
        return redirect('/eventos')->with('success', 'Evento creado exitosamente');
    }

    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'nullable|after:start_time',
            'color' => 'string'
        ]);

        $event->update($request->all());
        return redirect('/eventos')->with('success', 'Evento actualizado');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect('/eventos');
    }
}
