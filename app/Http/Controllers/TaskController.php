<?php

namespace App\Http\Controllers;

use App\Models\Task;

use Illuminate\Http\Request;
use Symfony\Contracts\Service\Attribute\Required;

class TaskController extends Controller
{
    public function index(){
        return Task::orderByDesc("id");
    }

    public function store(Request $request){
    $data = $request->validate(['title'=>'required|string|max:255']);
        return response()->json(Task::create($data));
    }

    public function toggle(Task $task){
        $task->is_completed=!$task->is_completed;
        $task->save();
        return $task;
    }

    public function delete(Task $task){
        $task->delete();
        return response()->noContent();
    }
}
