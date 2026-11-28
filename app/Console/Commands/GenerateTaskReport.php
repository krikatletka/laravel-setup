<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class GenerateTaskReport extends Command
{
    protected $signature = 'tasks:report {--project_id=}';

    protected $description = 'Генерація звіту про завдання';

    public function handle(): int
    {
        $projectId = $this->option('project_id');

        $query = Task::query();

        if ($projectId !== null) {
            $query->where('project_id', $projectId);
        }

        $tasks = $query->get();

        if ($tasks->isEmpty()) {
            $this->warn('Завдання не знайдено.');
            return self::SUCCESS;
        }

        $this->info('Звіт про завдання');

        $this->table(
            ['ID', 'Назва', 'Статус', 'Дедлайн'],
            $tasks->map(fn ($task) => [
                $task->id,
                $task->title,
                $task->status,
                $task->due_date ?? '-'
            ])->toArray()
        );

        $this->info('Загальна кількість завдань: ' . $tasks->count());

        return self::SUCCESS;
    }
}