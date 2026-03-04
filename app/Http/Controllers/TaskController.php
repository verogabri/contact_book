<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\Business;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // $tasks = Task::all();   
        // $tasks = Task::notCompleted()->get(); // Utilizza lo scope "notCompleted" per filtrare i task non completati
        $tasks = Task::notCompleted()->paginate(10); // Utilizza lo scope "notCompleted" per filtrare i task non completati
        return view('task.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $taget_model = match ($request->input('taskable_type')) {
            'person' => Person::find($request->input('taskable_id')),
            'business' => Business::find($request->input('taskable_id')),
            default => null,
        };

        $taget_model->tasks()->create($validated);

        return redirect()->back()->with('success', 'Task created successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        //
    }

    public function complete(Request $request, Task $task)
    {
        $task->markAsCompleted();

        return redirect()->back()->with('success', 'Task marked as completed.');
    }
}
