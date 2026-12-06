<?php

namespace App\Jobs;

use App\Models\Task;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendTelegramNotification implements ShouldQueue
{
    use Queueable;

    protected Task $task;

    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    public function handle(): void
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $chatId = env('TELEGRAM_CHAT_ID');

        if (!$token || !$chatId) {
            Log::error('Telegram: Не налаштовано TELEGRAM_BOT_TOKEN або TELEGRAM_CHAT_ID');
            return;
        }

        $text = "*Нове завдання!* \n\n";
        $text .= "Назва: {$this->task->title}\n";
        $text .= "Статус: {$this->task->status}\n";
        $text .= "Виконавець ID: " . ($this->task->assigned_to ?? 'Не призначено') . "\n";
        $text .= "Дедлайн: " . ($this->task->due_date ?? 'Не вказано');

        $url = "https://api.telegram.org/bot{$token}/sendMessage";

        try {
            $response = Http::timeout(10)->post($url, [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'Markdown',
            ]);

            if ($response->successful()) {
                Log::info("Telegram: Повідомлення успішно відправлено для задачі ID: {$this->task->id}");
            } else {
                Log::error("Telegram: Помилка відправки. Статус: {$response->status()}. Відповідь: {$response->body()}");
            }

        } catch (\Exception $e) {
            Log::error("Telegram: Виняток при відправці: {$e->getMessage()}");
        }
    }
}