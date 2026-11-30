<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Services\ExternalTaskService;
use Illuminate\Http\Request;

class ExternalApiController extends Controller
{
    // GET
    // сервіс підставляється в метод
    public function index(Request $request, ExternalTaskService $service)
    {
        $tasks = $service->getExternalTasks();

        if ($tasks === null) {
            return response()->json(['message' => 'Не вдалося отримати дані із зовнішнього сервісу'], 502);
        }

        $limit = (int) $request->query('limit', 20);
        if ($limit < 1) {
            $limit = 20;
        }

        return response()->json([
            'total' => count($tasks),
            'data' => array_slice($tasks, 0, $limit),
        ]);
    }

    // GET
    public function show($id, ExternalTaskService $service)
    {
        if (!ctype_digit($id)) {
            return response()->json(['message' => 'ID має бути числом'], 422);
        }

        $task = $service->getExternalTaskById($id);

        if ($task === null) {
            return response()->json(['message' => 'Задачу не знайдено або зовнішній сервіс недоступний'], 404);
        }

        return response()->json(['data' => $task]);
    }

    // POST
    // експорт задачі на зовнішній сервер
    public function export(Task $task, ExternalTaskService $service)
    {
        $result = $service->sendTaskData([
            'title' => $task->title,
            'completed' => $task->status === 'done',
            'userId' => $task->assigned_to ?? $task->author_id,
        ]);

        if ($result === null) {
            return response()->json(['message' => 'Не вдалося відправити задачу на зовнішній сервіс'], 502);
        }

        return response()->json([
            'message' => 'Задачу експортовано',
            'external_response' => $result,
        ], 201);
    }
}