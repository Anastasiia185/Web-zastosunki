<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class CreateTaskInteractive extends Command
{
    protected $signature = 'tasks:create-interactive';
    protected $description = 'Створює нову задачу в інтерактивному режимі';

    public function handle()
    {
        $title = $this->ask('Введіть назву задачі');
        $description = $this->ask('Введіть опис задачі (необов\'язково)');
        $projectId = $this->ask('Введіть ID проєкту');
        $dueDate = $this->ask('Введіть дедлайн (РРРР-ММ-ДД, необов\'язково)');
        $assignedTo = $this->ask('Введіть ID виконавця (необов\'язково)');

        $status = $this->choice(
            'Виберіть статус задачі',
            ['new', 'in_progress', 'done'],
        );

        if ($this->confirm('Зберегти цю задачу?', true)) {
            $task = Task::create([
                'title' => $title,
                'description' => $description ?: null,
                'status' => $status,
                'project_id' => $projectId,
                'author_id' => 1, 
                'due_date' => $dueDate ?: null,
                'assigned_to' => $assignedTo ?: null,
            ]);

            $this->info("Задачу успішно створено! ID: {$task->id}");
        } else {
            $this->warn('Створення задачі скасовано.');
        }
    }
}