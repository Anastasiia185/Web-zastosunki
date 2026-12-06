<?php

namespace App\Http\Controllers;

use App\Services\ExternalTaskService;
use Illuminate\Http\Request;

class ExternalApiController extends Controller
{
    protected ExternalTaskService $externalTaskService;

    public function __construct(ExternalTaskService $externalTaskService)
    {
        $this->externalTaskService = $externalTaskService;
    }

    public function index()
    {
        $tasks = $this->externalTaskService->getExternalTasks();

        if ($tasks === null) {
            return response()->json(['error' => 'Не вдалося отримати дані із зовнішнього API'], 500);
        }

        return response()->json($tasks);
    }

    public function show($id)
    {
        $task = $this->externalTaskService->getExternalTaskById($id);

        if ($task === null) {
            return response()->json(['error' => 'Задачу не знайдено або сталася помилка'], 404);
        }

        return response()->json($task);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'completed' => 'boolean',
            'userId' => 'required|integer',
        ]);

        $result = $this->externalTaskService->sendTaskData($validated);

        if ($result === null) {
            return response()->json(['error' => 'Не вдалося відправити дані на зовнішній API'], 500);
        }

        return response()->json([
            'message' => 'Дані успішно відправлено на зовнішній сервер',
            'external_response' => $result
        ], 201);
    }
}