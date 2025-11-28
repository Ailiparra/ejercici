<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required|string']);
        Task::create(['title' => $request->title]);
        return redirect('/tareas');
    }

    public function update(Request $request, Task $task)
    {
        $task->completed = !$task->completed;
        $task->save();
        return redirect('/tareas');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect('/tareas');
    }
}
