<?php

namespace App\Http\Controllers;

use App\Data\TaskData;
use App\Http\Requests\ReorderTaskRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function __construct(
        private readonly ProjectRepositoryInterface $projects,
        private readonly TaskRepositoryInterface $tasks,
        private readonly TaskService $taskService
    ) {}

    public function index(Request $request): View
    {
        $projects = $this->projects->all();

        $requestedProjectId = $request->integer('project_id');

        $selectedProjectId = $requestedProjectId && $this->projects->exists($requestedProjectId)
            ? $requestedProjectId
            : ($this->projects->firstId() ?? 0);

        $tasks = $selectedProjectId > 0
            ? $this->tasks->getByProject($selectedProjectId)
            : collect();

        return view('tasks.index', [
            'projects' => $projects,
            'tasks' => $tasks,
            'selectedProjectId' => $selectedProjectId,
        ]);
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $data = TaskData::fromArray($request->validated());

        $this->taskService->create($data);

        return redirect()
            ->route('tasks.index', ['project_id' => $data->projectId])
            ->with('status', 'Task created successfully.');
    }

    public function edit(Task $task): View
    {
        return view('tasks.edit', [
            'task' => $task->load('project'),
            'projects' => $this->projects->all(),
            'selectedProjectId' => (int) $task->project_id,
        ]);
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $data = TaskData::fromArray($request->validated());

        $task = $this->taskService->update($task, $data);

        return redirect()
            ->route('tasks.index', ['project_id' => $task->project_id])
            ->with('status', 'Task updated successfully.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $projectId = (int) $task->project_id;

        $this->taskService->delete($task);

        return redirect()
            ->route('tasks.index', ['project_id' => $projectId])
            ->with('status', 'Task deleted successfully.');
    }

    public function reorder(ReorderTaskRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $this->taskService->reorder(
            projectId: (int) $validated['project_id'],
            orderedTaskIds: $validated['task_ids']
        );

        return response()->json([
            'message' => 'Tasks reordered successfully.',
        ]);
    }
}
