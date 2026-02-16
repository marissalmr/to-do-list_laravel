<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:100',
            'detail' => 'required|max:500',
        ]);

        $task = new Task;
        $task->title = $request->title;
        $task->detail = $request->detail;
        $task->save();


        return back()->with('message', "La tâche a bien été créée !");
    }
}
