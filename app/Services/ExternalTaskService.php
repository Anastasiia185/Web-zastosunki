<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExternalTaskService
{
    protected string $baseUrl = 'https://jsonplaceholder.typicode.com';

    public function getExternalTasks()
    {
        $url = "{$this->baseUrl}/todos";
        
        try {
            $response = Http::timeout(5)->get($url);

            if ($response->successful()) {
                Log::info("Успішний GET-запит до {$url}. Статус: {$response->status()}");
                return $response->json();
            }

            Log::error("Помилка GET-запиту до {$url}. Статус: {$response->status()}");
            return null;

        } catch (\Exception $e) {
            Log::error("Виняток при GET-запиті до {$url}: {$e->getMessage()}");
            return null;
        }
    }

    public function getExternalTaskById($id)
    {
        $url = "{$this->baseUrl}/todos/{$id}";
        
        try {
            $response = Http::timeout(5)->get($url);

            if ($response->successful()) {
                Log::info("Успішний GET-запит до {$url}. Статус: {$response->status()}");
                return $response->json();
            }

            Log::error("Помилка GET-запиту до {$url}. Статус: {$response->status()}");
            return null;

        } catch (\Exception $e) {
            Log::error("Виняток при GET-запиті до {$url}: {$e->getMessage()}");
            return null;
        }
    }

    public function sendTaskData(array $data)
    {
        $url = "{$this->baseUrl}/todos";
        
        try {
            $response = Http::timeout(5)->post($url, [
                'title' => $data['title'] ?? 'Без назви',
                'completed' => $data['completed'] ?? false,
                'userId' => $data['userId'] ?? 1,
            ]);

            if ($response->successful()) {
                Log::info("Успішний POST-запит до {$url}. Статус: {$response->status()}");
                return $response->json();
            }

            Log::error("Помилка POST-запиту до {$url}. Статус: {$response->status()}");
            return null;

        } catch (\Exception $e) {
            Log::error("Виняток при POST-запиті до {$url}: {$e->getMessage()}");
            return null;
        }
    }
}