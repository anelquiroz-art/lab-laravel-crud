<?php
namespace App\Repositories;

use Illuminate\Support\Facades\Storage;

class FileTaskRepository implements TaskRepositoryInterface
{
    protected $path = 'private/tasks.json';

    private function ensureFileExists(): void
    {
        if (!Storage::exists($this->path)) {
            Storage::put($this->path, json_encode([]));
        }
    }

    private function readData(): array
    {
        $this->ensureFileExists();
        $json = Storage::get($this->path);
        return json_decode($json, true) ?? [];
    }

    private function writeData(array $data): void
    {
        Storage::put($this->path, json_encode(array_values($data), JSON_PRETTY_PRINT));
    }

    public function all(): array
    {
        return $this->readData();
    }

    public function find(int $id): ?array
    {
        foreach ($this->readData() as $task) {
            if ((int)$task['id'] === $id) {
                return $task;
            }
        }
        return null;
    }

    public function create(array $data): array
    {
        $tasks = $this->readData();
        $nextId = empty($tasks) ? 1 : max(array_column($tasks, 'id')) + 1;

        $task = [
            'id' => $nextId,
            'title' => $data['title'] ?? '',
            'completed' => $data['completed'] ?? false,
        ];

        $tasks[] = $task;
        $this->writeData($tasks);

        return $task;
    }

    public function update(int $id, array $data): ?array
    {
        $tasks = $this->readData();

        foreach ($tasks as $i => $task) {
            if ($task['id'] === $id) {
                $tasks[$i]['title'] = $data['title'] ?? $task['title'];
                if (isset($data['completed'])) {
                    $tasks[$i]['completed'] = (bool) $data['completed'];
                }
                $this->writeData($tasks);
                return $tasks[$i];
            }
        }
        return null;
    }

    public function delete(int $id): bool
    {
        $tasks = $this->readData();

        foreach ($tasks as $i => $task) {
            if ($task['id'] === $id) {
                array_splice($tasks, $i, 1);
                $this->writeData($tasks);
                return true;
            }
        }
        return false;
    }
}

