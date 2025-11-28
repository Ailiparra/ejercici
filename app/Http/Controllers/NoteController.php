<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $category = $request->query('category');
        
        $notes = Note::when($search, function($query, $search) {
            return $query->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
        })
        ->when($category, function($query, $category) {
            return $query->where('category', $category);
        })
        ->orderBy('created_at', 'desc')
        ->get();
        
        return view('notes.index', compact('notes', 'search', 'category'));
    }

    public function create()
    {
        return view('notes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'string|max:50'
        ]);

        Note::create($request->all());
        return redirect('/notas')->with('success', 'Nota creada exitosamente');
    }

    public function edit(Note $note)
    {
        return view('notes.edit', compact('note'));
    }

    public function update(Request $request, Note $note)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'string|max:50'
        ]);

        $note->update($request->all());
        return redirect('/notas')->with('success', 'Nota actualizada');
    }

    public function destroy(Note $note)
    {
        $note->delete();
        return redirect('/notas');
    }
}
