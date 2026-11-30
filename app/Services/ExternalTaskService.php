<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExternalTaskService
{
    private $baseUrl = 'https://jsonplaceholder.typicode.com';

    // список зовнішніх задач
    public function getExternalTasks()
    {
        try {
            $response = Http::timeout(5)->get($this->baseUrl . '/todos');
        } catch (ConnectionException $e) {
            Log::error('GET /todos: помилка підключення', ['message' => $e->getMessage()]);
            return null;
        }

        return $this->handleResponse($response, 'GET /todos');
    }

    // одна зовнішня задача
    public function getExternalTaskById($id)
    {
        try {
            $response = Http::timeout(5)->get($this->baseUrl . '/todos/' . $id);
        } catch (ConnectionException $e) {
            Log::error('GET /todos/' . $id . ': помилка підключення', ['message' => $e->getMessage()]);
            return null;
        }

        return $this->handleResponse($response, 'GET /todos/' . $id);
    }

    // експорт
    public function sendTaskData(array $data)
    {
        try {
            $response = Http::timeout(5)->post($this->baseUrl . '/todos', [
                'title' => $data['title'],
                'completed' => $data['completed'],
                'userId' => $data['userId'],
            ]);
        } catch (ConnectionException $e) {
            Log::error('POST /todos: помилка підключення', ['message' => $e->getMessage()]);
            return null;
        }

        return $this->handleResponse($response, 'POST /todos');
    }

    // перевірка відповіді і логування 
    private function handleResponse($response, $action)
    {
        if ($response->successful()) {
            Log::info($action . ': успішно', ['status' => $response->status()]);
            return $response->json();
        }

        if ($response->failed()) {
            Log::error($action . ': помилка відповіді', ['status' => $response->status()]);
            return null;
        }

        // інші коди
        Log::error($action . ': неочікувана відповідь', ['status' => $response->status()]);
        return null;
    }
}