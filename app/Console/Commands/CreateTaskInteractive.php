<?php

namespace App\Console\Commands;

use App\Events\TaskCreated;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Console\Command;

class CreateTaskInteractive extends Command
{
    protected $signature = 'tasks:create-interactive';

    protected $description = 'Інтерактивне створення завдання';

    public function handle()
    {
        // запитуємо дані
        $title = $this->ask('Назва завдання');
        $description = $this->ask('Опис завдання');
        $projectId = $this->ask('ID проєкту');
        $dueDate = $this->ask('Дедлайн (наприклад, 2026-12-31)');
        $assignedTo = $this->ask('ID виконавця (можна залишити порожнім)');
        $status = $this->choice('Статус', ['new', 'in_progress', 'done'], 0);

        // перевірка
        if (!$title) {
            $this->error('Назва обов\'язкова');
            return Command::FAILURE;
        }

        if (!$projectId || !ctype_digit($projectId)) {
            $this->error('ID проєкту має бути числом');
            return Command::FAILURE;
        }

        $project = Project::find($projectId);
        if (!$project) {
            $this->error('Проєкт з ID ' . $projectId . ' не знайдено');
            return Command::FAILURE;
        }

        if ($assignedTo) {
            if (!ctype_digit($assignedTo) || !User::find($assignedTo)) {
                $this->error('Виконавця з таким ID не знайдено');
                return Command::FAILURE;
            }
        }

        if ($dueDate && strtotime($dueDate) === false) {
            $this->error('Некоректна дата');
            return Command::FAILURE;
        }

        // підтвердження
        if ($this->confirm('Зберегти завдання?', true)) {
            $task = Task::create([
                'title' => $title,
                'description' => $description,
                'status' => $status,
                'project_id' => $project->id,
                // автор = творець проєкту
                'author_id' => $project->user_id,
                'assigned_to' => $assignedTo ?: null,
                'due_date' => $dueDate ?: null,
            ]);

            TaskCreated::dispatch($task);

            $this->info('Завдання створено, ID: ' . $task->id);
        } else {
            $this->warn('Створення скасовано');
        }

        return Command::SUCCESS;
    }
}