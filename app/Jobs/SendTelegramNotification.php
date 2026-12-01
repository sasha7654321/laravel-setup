<?php

namespace App\Jobs;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendTelegramNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $deleteWhenMissingModels = true;

    public Task $task;

    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    public function handle(): void
    {
        $token = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (!$token || !$chatId) {
            Log::error('Telegram: не задано TELEGRAM_BOT_TOKEN або TELEGRAM_CHAT_ID');
            $this->fail('Telegram не налаштовано');
            return;
        }

        $assignee = $this->task->assignee ? $this->task->assignee->name : 'не призначено';
        $dueDate = $this->task->due_date ? $this->task->due_date : 'не вказано';

        $text = "<b>Нове завдання</b>\n"
            . 'Назва: ' . e($this->task->title) . "\n"
            . 'Статус: ' . $this->task->status . "\n"
            . 'Виконавець: ' . e($assignee) . "\n"
            . 'Дедлайн: ' . $dueDate;

        $url = 'https://api.telegram.org/bot' . $token . '/sendMessage';

        try {
            $response = Http::timeout(10)->post($url, [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'HTML',
            ]);
        } catch (ConnectionException $e) {
            Log::error('Telegram: помилка підключення', [
                'task_id' => $this->task->id,
                'message' => str_replace($token, '***', $e->getMessage()),
            ]);
            // виняток без токена
            throw new \Exception('Telegram: помилка підключення');
        }

        if ($response->successful()) {
            Log::info('Telegram: повідомлення надіслано', [
                'task_id' => $this->task->id,
                'status' => $response->status(),
            ]);
            return;
        }

        Log::error('Telegram: помилка API', [
            'task_id' => $this->task->id,
            'status' => $response->status(),
            'description' => $response->json('description'),
        ]);
        $this->fail('Telegram API: ' . $response->status());
    }
}