<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $type = $request->query('type');
        
        $recipes = Recipe::when($search, function($query, $search) {
            return $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
        })
        ->when($type, function($query, $type) {
            return $query->where('type', $type);
        })
        ->orderBy('created_at', 'desc')
        ->get();
        
        return view('recipes.index', compact('recipes', 'search', 'type'));
    }

    public function create()
    {
        return view('recipes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ingredients' => 'required',
            'instructions' => 'required',
            'prep_time' => 'required|integer|min:1',
            'cook_time' => 'required|integer|min:0',
            'type' => 'required|in:entrada,principal,postre,bebida'
        ]);

        Recipe::create($request->all());
        return redirect('/recetas')->with('success', 'Receta creada exitosamente');
    }

    public function show(Recipe $recipe)
    {
        return view('recipes.show', compact('recipe'));
    }

    public function edit(Recipe $recipe)
    {
        return view('recipes.edit', compact('recipe'));
    }

    public function update(Request $request, Recipe $recipe)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ingredients' => 'required',
            'instructions' => 'required',
            'prep_time' => 'required|integer|min:1',
            'cook_time' => 'required|integer|min:0',
            'type' => 'required|in:entrada,principal,postre,bebida'
        ]);

        $recipe->update($request->all());
        return redirect("/recetas/{$recipe->id}")->with('success', 'Receta actualizada');
    }

    public function destroy(Recipe $recipe)
    {
        $recipe->delete();
        return redirect('/recetas');
    }
}
