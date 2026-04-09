<?php

namespace App\Repositories\Eloquent;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Support\Collection;

class EloquentTaskRepository implements TaskRepositoryInterface
{
    public function getByProject(int $projectId): Collection
    {
        return Task::query()
            ->with('project')
            ->where('project_id', $projectId)
            ->orderBy('priority')
            ->orderBy('id')
            ->get();
    }

    public function getOrderedTasksByProject(int $projectId): Collection
    {
        return Task::query()
            ->where('project_id', $projectId)
            ->orderBy('priority')
            ->orderBy('id')
            ->get();
    }

    public function orderedProjectTaskIds(int $projectId): array
    {
        return $this->getOrderedTasksByProject($projectId)
            ->pluck('id')
            ->all();
    }

    public function nextPriorityForProject(int $projectId): int
    {
        return ((int) Task::query()
                ->where('project_id', $projectId)
                ->max('priority')) + 1;
    }

    public function create(array $attributes): Task
    {
        return Task::query()->create($attributes);
    }

    public function update(Task $task, array $attributes): Task
    {
        $task->fill($attributes);
        $task->save();

        return $task;
    }

    public function delete(Task $task): void
    {
        $task->delete();
    }

    public function updatePriority(Task $task, int $priority): void
    {
        $task->update([
            'priority' => $priority,
        ]);
    }
}
