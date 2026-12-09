<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::all();
        return view('tasks.list', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('tasks.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $taskValidated = $request->validate([
            'name' => ['required', 'max:50'],
            'category_id' => ['exists:categories,id', 'integer']
        ]);

        Task::create($taskValidated);

        return redirect(route('tasks.index'))->with('success', 'tasca creada correctament');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {

        $categories = Category::all();
        return view('tasks.edit', compact('task', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'name' => ['required', 'max:50'],
            'category_id' => ['exists:categories,id', 'integer']
        ]);

        $task->update($data);
        return redirect(route('tasks.index'))->with('success', 'tasca editada correctament');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete($task);
        return redirect(route('tasks.index'))->with('success', 'tasca esborrada correctament');
    }
}
