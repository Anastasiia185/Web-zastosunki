<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use App\Jobs\SendTelegramNotification;

class NotifyAssignee
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(TaskCreated $event): void
    {
        $task = $event->task;
        if ($task->assigned_to) {
        Log::info("Сповіщення: Завдання '{$task->title}' призначено користувачу з ID {$task->assigned_to}.");
        }
        SendTelegramNotification::dispatch($task);
    }
}
