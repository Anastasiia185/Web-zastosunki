<?php

namespace App\Observers;

use App\Models\Task;
use Illuminate\Support\Facades\Log;

class TaskObserver
{
    public function created(Task $task): void
    {
        Log::info("Створено нове завдання. ID: {$task->id}, Назва: {$task->title}");
    }

    public function updated(Task $task): void
    {
        if ($task->wasChanged('status')) {
            Log::info("Змінено статус завдання ID: {$task->id}. Було: {$task->getOriginal('status')}, Стало: {$task->status}");
        }
    }

    public function deleted(Task $task): void
    {
        Log::info("Видалено завдання ID: {$task->id}, Назва: {$task->title}");
    }
}