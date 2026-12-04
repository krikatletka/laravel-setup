<?php

namespace App\Jobs;

use App\Models\Task;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendTelegramNotification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Task $task)
    {
    }

    public function handle(): void
    {
        $token = config('services.telegram.token');
        $chatId = config('services.telegram.chat_id');

        if (!$token || !$chatId) {
            Log::error('Telegram configuration is missing');
            $this->fail('Telegram configuration is missing');
            return;
        }

        $title = htmlspecialchars($this->task->title);
        $status = htmlspecialchars($this->task->status);
        $assignee = $this->task->assigned_to ?? 'Не призначено';
        $deadline = $this->task->due_date ?? 'Не вказано';

        $message = "<b>Нове завдання!</b>\n"
            . "ID: {$this->task->id}\n"
            . "Назва: {$title}\n"
            . "Статус: {$status}\n"
            . "Виконавець: {$assignee}\n"
            . "Дедлайн: {$deadline}";

        try {
            $response = Http::timeout(5)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'HTML'
            ]);

            if ($response->successful() && $response->json('ok')) {
                Log::info('Telegram notification sent', ['task_id' => $this->task->id]);
            } else {
                Log::error('Telegram notification failed', ['status' => $response->status()]);
                $this->fail('Telegram notification failed');
            }
        } catch (ConnectionException $e) {
            Log::error('Telegram connection failed');
            $this->fail('Telegram connection failed');
        }
    }
}