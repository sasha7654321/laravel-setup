<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use App\Jobs\SendTelegramNotification;
use Illuminate\Support\Facades\Log;

class NotifyAssignee
{
    public function handle(TaskCreated $event): void
    {
        $task = $event->task;

        if ($task->assigned_to) {
            $user = $task->assignee;

            Log::info('Task assigned', [
                'task_id' => $task->id,
                'title' => $task->title,
                'user_id' => $user->id,
                'user_name' => $user->name,
            ]);
        }

        SendTelegramNotification::dispatch($task);
    }
}