<?php

namespace App\Http\Controllers;

use App\Services\ExternalTaskService;
use Illuminate\Http\Request;

class ExternalApiController extends Controller
{
    public function index(ExternalTaskService $service)
    {
        $tasks = $service->getExternalTasks();

        if ($tasks === null) {
            return response()->json(['message' => 'Помилка зовнішнього API'], 502);
        }

        return response()->json(['data' => $tasks]);
    }

    public function show($id, ExternalTaskService $service)
    {
        $task = $service->getExternalTaskById($id);

        if ($task === null) {
            return response()->json(['message' => 'Не вдалося отримати завдання'], 502);
        }

        return response()->json(['data' => $task]);
    }

    public function store(Request $request, ExternalTaskService $service)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'completed' => 'required|boolean',
            'userId' => 'required|integer|min:1'
        ]);

        $task = $service->sendTaskData($data);

        if ($task === null) {
            return response()->json(['message' => 'Не вдалося експортувати завдання'], 502);
        }

        return response()->json(['data' => $task], 201);
    }
}