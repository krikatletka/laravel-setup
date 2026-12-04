<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use App\Jobs\SendTelegramNotification;
use Illuminate\Support\Facades\Log;

class NotifyAssignee
{
    public function handle(TaskCreated $event): void
    {
        if ($event->task->assigned_to) {
            Log::info("Task assigned to user", [
                'task_id' => $event->task->id,
                'user_id' => $event->task->assigned_to
            ]);
        }

        SendTelegramNotification::dispatch($event->task);
    }
}