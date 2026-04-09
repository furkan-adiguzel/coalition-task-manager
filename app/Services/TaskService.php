<?php

namespace App\Services;

use App\Data\TaskData;
use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TaskService
{
    public function __construct(
        private readonly TaskRepositoryInterface $tasks
    ) {}

    public function create(TaskData $data): Task
    {
        return DB::transaction(function () use ($data) {
            return $this->tasks->create([
                'project_id' => $data->projectId,
                'name' => $data->name,
                'priority' => $this->tasks->nextPriorityForProject($data->projectId),
            ]);
        });
    }

    public function update(Task $task, TaskData $data): Task
    {
        return DB::transaction(function () use ($task, $data) {
            $originalProjectId = (int) $task->project_id;
            $targetProjectId = $data->projectId;

            $priority = $originalProjectId === $targetProjectId
                ? (int) $task->priority
                : $this->tasks->nextPriorityForProject($targetProjectId);

            $task = $this->tasks->update($task, [
                'project_id' => $targetProjectId,
                'name' => $data->name,
                'priority' => $priority,
            ]);

            if ($originalProjectId !== $targetProjectId) {
                $this->normalizeProjectPriorities($originalProjectId);
            }

            $this->normalizeProjectPriorities($targetProjectId);

            return $task->fresh(['project']);
        });
    }

    public function delete(Task $task): void
    {
        DB::transaction(function () use ($task) {
            $projectId = (int) $task->project_id;

            $this->tasks->delete($task);
            $this->normalizeProjectPriorities($projectId);
        });
    }

    public function reorder(int $projectId, array $orderedTaskIds): void
    {
        DB::transaction(function () use ($projectId, $orderedTaskIds) {
            $incomingIds = array_values(array_map('intval', $orderedTaskIds));

            $existingIds = $this->tasks->orderedProjectTaskIds($projectId);

            sort($incomingIds);
            sort($existingIds);

            if ($incomingIds !== $existingIds) {
                throw ValidationException::withMessages([
                    'task_ids' => 'Invalid task ordering payload.',
                ]);
            }

            $tasksById = $this->tasks
                ->getOrderedTasksByProject($projectId)
                ->keyBy('id');

            foreach ($orderedTaskIds as $index => $taskId) {
                $task = $tasksById->get((int) $taskId);

                if (! $task) {
                    throw ValidationException::withMessages([
                        'task_ids' => 'One or more tasks do not belong to the selected project.',
                    ]);
                }

                $this->tasks->updatePriority($task, $index + 1);
            }

            $this->normalizeProjectPriorities($projectId);
        });
    }

    private function normalizeProjectPriorities(int $projectId): void
    {
        $tasks = $this->tasks->getOrderedTasksByProject($projectId);

        foreach ($tasks as $index => $task) {
            $expectedPriority = $index + 1;

            if ((int) $task->priority !== $expectedPriority) {
                $this->tasks->updatePriority($task, $expectedPriority);
            }
        }
    }
}
