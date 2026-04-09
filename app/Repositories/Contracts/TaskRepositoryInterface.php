<?php

namespace App\Repositories\Contracts;

use App\Models\Task;
use Illuminate\Support\Collection;

interface TaskRepositoryInterface
{
    public function getByProject(int $projectId): Collection;

    public function getOrderedTasksByProject(int $projectId): Collection;

    public function orderedProjectTaskIds(int $projectId): array;

    public function nextPriorityForProject(int $projectId): int;

    public function create(array $attributes): Task;

    public function update(Task $task, array $attributes): Task;

    public function delete(Task $task): void;

    public function updatePriority(Task $task, int $priority): void;
}
