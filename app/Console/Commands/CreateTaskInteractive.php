<?php

namespace App\Console\Commands;

use App\Events\TaskCreated;
use App\Models\Task;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateTaskInteractive extends Command
{
    protected $signature = 'tasks:create-interactive';

    protected $description = 'Інтерактивне створення завдання';

    public function handle(): int
    {
        $title = $this->ask('Введіть назву завдання');
        $description = $this->ask('Введіть опис завдання');
        $projectId = $this->ask('Введіть ID проєкту');
        $authorId = $this->ask('Введіть ID автора');
        $dueDate = $this->ask('Введіть дедлайн (YYYY-MM-DD)');
        $assignedTo = $this->ask('Введіть ID виконавця');

        $status = $this->choice('Оберіть статус', ['new', 'in_progress', 'done'], 0);

        $data = [
            'title' => $title,
            'description' => $description,
            'project_id' => $projectId,
            'author_id' => $authorId,
            'due_date' => $dueDate ?: null,
            'assigned_to' => $assignedTo ?: null,
            'status' => $status
        ];

        $validator = Validator::make($data, [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => 'required|integer|exists:projects,id',
            'author_id' => 'required|integer|exists:users,id',
            'due_date' => 'nullable|date|after_or_equal:today',
            'assigned_to' => 'nullable|integer|exists:users,id',
            'status' => 'required|in:new,in_progress,done'
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        if (!$this->confirm('Зберегти завдання?')) {
            $this->warn('Створення завдання скасовано.');
            return self::SUCCESS;
        }

        $task = Task::create($validator->validated());

        TaskCreated::dispatch($task);

        $this->info('Завдання успішно створено. ID: ' . $task->id);

        return self::SUCCESS;
    }
}