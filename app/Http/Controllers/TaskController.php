<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;

use App\Events\TaskCreated;

class TaskController extends Controller
{
    // список задач з пагінацією
    public function index()
    {
        $tasks = Task::paginate(10);

        return TaskResource::collection($tasks);
    }

    // створення задачі
    public function store(StoreTaskRequest $request)
    {
        $task = Task::create($request->validated());

        TaskCreated::dispatch($task);

        return new TaskResource($task);
    }

    // одна задача
    public function show(Request $request, Task $task)
    {
        $include = explode(',', $request->query('include', ''));

        if (in_array('comments', $include)) {
            $task->load('comments');
        }
        if (in_array('project', $include)) {
            $task->load('project');
        }

        return new TaskResource($task);
    }

    // оновлення задачі
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task->update($request->validated());

        return new TaskResource($task);
    }

    // видалення задачі
    public function destroy(Task $task)
    {
        $task->delete();

        return response()->noContent();
    }
}