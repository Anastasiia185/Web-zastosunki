<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class GenerateTaskReport extends Command
{
    protected $signature = 'tasks:report {--project_id= : ID проєкту для фільтрації}';

    protected $description = 'Генерує звіт по задачах';

    public function handle()
    {
        $projectId = $this->option('project_id');

        $query = Task::query();

        if ($projectId) {
            $query->where('project_id', $projectId);
        }

        $tasks = $query->get();

        if ($tasks->isEmpty()) {
            $this->warn('Задач не знайдено.');
            return;
        }

        $this->info("Знайдено задач: {$tasks->count()}");

        $this->table(
            ['ID', 'Назва', 'Статус', 'Дедлайн'], 
            $tasks->map(function ($task) {
                return [
                    $task->id,
                    $task->title,
                    $task->status,
                    $task->due_date ?? 'Не вказано',
                ];
            })
        );
    }
}