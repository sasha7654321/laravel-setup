<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class GenerateTaskReport extends Command
{
    // --project_id= : необов'язкова опція зі значенням
    protected $signature = 'tasks:report {--project_id=}';

    protected $description = 'Звіт по завданнях (можна відфільтрувати за проєктом)';

    public function handle()
    {
        $projectId = $this->option('project_id');

        if ($projectId !== null && !ctype_digit($projectId)) {
            $this->error('project_id має бути числом');
            return Command::FAILURE;
        }

        $query = Task::query();
        if ($projectId) {
            $query->where('project_id', $projectId);
        }
        $tasks = $query->get();

        // задач немає
        if ($tasks->isEmpty()) {
            $this->warn('Задач не знайдено');
            return Command::SUCCESS;
        }

        $this->info('Знайдено задач: ' . $tasks->count());

        // готуємо рядки для таблиці
        $rows = [];
        foreach ($tasks as $task) {
            $rows[] = [$task->id, $task->title, $task->status, $task->due_date];
        }

        $this->table(['ID', 'Назва', 'Статус', 'Дедлайн'], $rows);

        return Command::SUCCESS;
    }
}