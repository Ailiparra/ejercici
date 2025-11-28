<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Survey;
use App\Models\Question;
use App\Models\Answer;

class SurveyController extends Controller
{
    public function index()
    {
        $surveys = Survey::withCount('questions')->latest()->get();
        return view('surveys.index', compact('surveys'));
    }

    public function create()
    {
        return view('surveys.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'questions' => 'required|array|min:1',
            'questions.*.question' => 'required|string',
            'questions.*.type' => 'required|in:multiple_choice,text',
            'questions.*.options' => 'required_if:questions.*.type,multiple_choice|array'
        ]);

        $survey = Survey::create($request->only('title', 'description'));

        foreach ($request->questions as $qData) {
            $question = $survey->questions()->create([
                'question' => $qData['question'],
                'type' => $qData['type']
            ]);

            if ($qData['type'] === 'multiple_choice' && isset($qData['options'])) {
                foreach ($qData['options'] as $option) {
                    if (trim($option)) {
                        $question->answers()->create(['option' => trim($option)]);
                    }
                }
            }
        }

        return redirect("/encuestas/{$survey->id}")->with('success', 'Encuesta creada');
    }

    public function show(Survey $survey)
    {
        $survey->load(['questions.answers']);
        return view('surveys.show', compact('survey'));
    }

    public function destroy(Survey $survey)
    {
        $survey->delete();
        return redirect('/encuestas');
    }
}
