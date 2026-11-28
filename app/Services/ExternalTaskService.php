<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExternalTaskService
{
    private const BASE_URL = 'https://jsonplaceholder.typicode.com/todos';

    public function getExternalTasks(): ?array
    {
        return $this->sendRequest('GET', self::BASE_URL);
    }

    public function getExternalTaskById($id): ?array
    {
        return $this->sendRequest('GET', self::BASE_URL . '/' . $id);
    }

    public function sendTaskData(array $data): ?array
    {
        return $this->sendRequest('POST', self::BASE_URL, $data);
    }

    private function sendRequest(string $method, string $url, array $data = []): ?array
    {
        try {
            $response = Http::timeout(5)->acceptJson()->send($method, $url, ['json' => $data]);

            if ($response->successful()) {
                Log::info('External API request successful', [
                    'method' => $method,
                    'url' => $url,
                    'status' => $response->status()
                ]);

                return $response->json();
            }

            if ($response->failed()) {
                Log::error('External API request failed', [
                    'method' => $method,
                    'url' => $url,
                    'status' => $response->status()
                ]);
            }
        } catch (ConnectionException $e) {
            Log::error('External API connection failed', [
                'url' => $url,
                'error' => $e->getMessage()
            ]);
        }

        return null;
    }
}