@extends('layouts.app')

@section('title', 'Task Manager')

@section('content')
    <div class="page-header">
        <div>
            <h1>Task Manager</h1>
            <p>Create, edit, delete and reorder tasks by priority.</p>
        </div>

        @if ($projects->isNotEmpty())
            <form method="GET" action="{{ route('tasks.index') }}" class="panel" style="padding: 14px; min-width: 260px;">
                <div class="field" style="margin-bottom: 0;">
                    <label for="project_filter">Project</label>
                    <select id="project_filter" name="project_id" onchange="this.form.submit()">
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}" @selected($selectedProjectId === $project->id)>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>
        @endif
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($projects->isEmpty())
        <div class="alert alert-danger">
            No projects found. Run <strong>php artisan migrate --seed</strong> first.
        </div>
    @else
        <div class="grid-two">
            <div>
                <h2 style="margin: 0 0 16px;">Create Task</h2>

                @include('tasks.partials.form', [
                    'action' => route('tasks.store'),
                    'submitLabel' => 'Create Task',
                    'projects' => $projects,
                    'task' => null,
                    'selectedProjectId' => $selectedProjectId,
                    'cancelUrl' => null,
                ])
            </div>

            <div>
                <div class="toolbar">
                    <div>
                        <h2 style="margin: 0 0 6px;">
                            Tasks for {{ $projects->firstWhere('id', $selectedProjectId)?->name }}
                        </h2>
                        <p class="hint">Drag rows to reorder. Priority is recalculated automatically.</p>
                    </div>
                </div>

                <div class="panel">
                    @if ($tasks->isEmpty())
                        <div class="empty-state">
                            No tasks found for this project.
                        </div>
                    @else
                        <div class="table-wrap">
                            <table>
                                <thead>
                                <tr>
                                    <th></th>
                                    <th>Priority</th>
                                    <th>Task</th>
                                    <th>Created</th>
                                    <th>Updated</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody
                                    id="task-list"
                                    data-project-id="{{ $selectedProjectId }}"
                                    data-reorder-url="{{ route('tasks.reorder') }}"
                                >
                                @foreach ($tasks as $task)
                                    <tr class="draggable-row" data-task-id="{{ $task->id }}" draggable="true">
                                        <td class="drag-cell">↕</td>
                                        <td>
                                            <span class="priority-badge">#{{ $task->priority }}</span>
                                        </td>
                                        <td>{{ $task->name }}</td>
                                        <td>{{ $task->created_at->format('Y-m-d H:i') }}</td>
                                        <td>{{ $task->updated_at->format('Y-m-d H:i') }}</td>
                                        <td>
                                            <div class="actions">
                                                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-secondary btn-sm">
                                                    Edit
                                                </a>

                                                <form
                                                    action="{{ route('tasks.destroy', $task) }}"
                                                    method="POST"
                                                    class="inline-form"
                                                    onsubmit="return confirm('Delete this task?')"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        const taskList = document.getElementById('task-list');

        if (taskList) {
            let draggingRow = null;

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const refreshPriorityBadges = () => {
                [...taskList.querySelectorAll('tr')].forEach((row, index) => {
                    const badge = row.querySelector('.priority-badge');
                    if (badge) {
                        badge.textContent = `#${index + 1}`;
                    }
                });
            };

            const getDragAfterElement = (container, y) => {
                const rows = [...container.querySelectorAll('tr:not(.is-dragging)')];

                return rows.reduce((closest, child) => {
                    const box = child.getBoundingClientRect();
                    const offset = y - box.top - box.height / 2;

                    if (offset < 0 && offset > closest.offset) {
                        return { offset, element: child };
                    }

                    return closest;
                }, { offset: Number.NEGATIVE_INFINITY, element: null }).element;
            };

            const persistOrder = async () => {
                const taskIds = [...taskList.querySelectorAll('tr')].map(row => Number(row.dataset.taskId));

                const response = await fetch(taskList.dataset.reorderUrl, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        project_id: Number(taskList.dataset.projectId),
                        task_ids: taskIds,
                    }),
                });

                if (!response.ok) {
                    window.location.reload();
                }
            };

            [...taskList.querySelectorAll('tr')].forEach(row => {
                row.addEventListener('dragstart', () => {
                    draggingRow = row;
                    row.classList.add('is-dragging');
                });

                row.addEventListener('dragend', async () => {
                    row.classList.remove('is-dragging');
                    draggingRow = null;
                    refreshPriorityBadges();
                    await persistOrder();
                });
            });

            taskList.addEventListener('dragover', event => {
                event.preventDefault();

                if (!draggingRow) {
                    return;
                }

                const afterElement = getDragAfterElement(taskList, event.clientY);

                if (!afterElement) {
                    taskList.appendChild(draggingRow);
                    return;
                }

                taskList.insertBefore(draggingRow, afterElement);
            });
        }
    </script>
@endpush
