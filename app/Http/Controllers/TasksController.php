<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Task;

class TasksController extends Controller {
    public function index(): View {
        $tasks = Task::all();
        return view("tasks.index", ["tasks" => $tasks]);
    }

    public function store(Request $request) {
        $task = new Task();
        $task->title = $request->title;
        $task->save();
        
        return redirect("/tasks");         
    }

    public function update(Request $request, $id) {
        $task = Task::find($id);
        $task->is_done = !$task->is_done;
        $task->save();

        return redirect("/tasks");
    }

    public function destroy($id) {
        $task = Task::find($id);
        $task->delete();

        return redirect("/tasks");
    }
}
