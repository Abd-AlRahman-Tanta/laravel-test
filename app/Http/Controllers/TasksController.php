<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResources;
use App\Models\Tasks;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TasksController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return response()->json($user->tasks()->orderByRaw("FIELD(periority,'high','medium','low')")->get());
    }

    public function show($id)
    {
        $user = Auth::user();
        $tasks = $user->tasks;
        $myTask = [];
        foreach ($tasks as $task) {
            if ($task["id"] == $id)
                $myTask = $task;
        }
        return response()->json($myTask);
    }
    public function store(Request $req)
    {
        $validated = $req->validate([
            "title" => "required|string",
            "periority" => "required|in:high,medium,low",
        ]);
        $user = Auth::user();
        $validated["user_id"] = $user["id"];
        $task = Tasks::create($validated);
        return response()->json(["message" => "task created successfully!", "task" => $task], 200);
    }
    public function update(Request $req, $id)
    {
        $user = Auth::user();
        $tasks = $user->tasks;
        $myTask = [];
        foreach ($tasks as $task) {
            if ($task["id"] == $id)
                $myTask = $task;
        }
        if (!$myTask)
            return response()->json("task is not exist!", 404);
        else {
            $validated = $req->validate([
                "title" => "sometimes|string",
                "periority" => "required|in:high,medium,low",
            ]);
            $validated["user_id"] = $user["id"];
            $myTask->update($validated);
            return response()->json(["message" => "task updated successfully!", "tasks" => $tasks], 200);
        }
    }
    public function delete($id)
    {
        $user = Auth::user();
        $tasks = $user->tasks;
        $myTask = [];
        foreach ($tasks as $task) {
            if ($task["id"] == $id)
                $myTask = $task;
        }
        if (!$myTask)
            return response()->json("task is not exist!", 404);
        else
            $myTask->delete();
        return response()->json(["message" => "task deleted successfully!", "tasks" => $tasks], 200);
    }

    public function getUser($id)
    {
        $task = Tasks::find($id);
        if (!$task)
            return response()->json("task in not exist!", 400);
        $user = User::where("id", $task["user_id"])->first();
        return response()->json($user, 200);
    }
    public function getUsersWithTasks()
    {
        $user = User::with("tasks")->get();
        return UserResources::collection($user);
    }
}

// 6|rvqslGspPqVNWbdTuWk7RwRgh2GekHEv7cdTaKKF4f534997
// 5|ZYfreWOsK4Lxz7wIYFKTB6qWhmwxaJaeRhAfQQivf54cb705
// 7|R00EmoA6lMyB4y6WleurbYKMbBj1xdkrKgM5TkpYf2c34e22
