<?php

namespace App\Observers;

use App\Models\Task;
use Illuminate\Support\Facades\Log;

class TaskObserver
{
    // після створення задачі
    public function created(Task $task): void
    {
        Log::info('Task created', ['id' => $task->id, 'title' => $task->title]);
    }

    // після оновлення
    public function updated(Task $task): void
    {
        if ($task->wasChanged('status')) {
            Log::info('Task status changed', [
                'id' => $task->id,
                'old_status' => $task->getOriginal('status'),
                'new_status' => $task->status,
            ]);
        }
    }

    // після видалення
    public function deleted(Task $task): void
    {
        Log::info('Task deleted', ['id' => $task->id, 'title' => $task->title]);
    }
}