@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
    <a href="{{ route('tasks.index', ['project_id' => $task->project_id]) }}" class="back-link">
        ← Back to task list
    </a>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div style="max-width: 720px;">
        <h1 style="margin: 0 0 8px;">Edit Task</h1>
        <p style="margin: 0 0 20px; color: #6b7280;">Update the task name or move it to another project.</p>

        @include('tasks.partials.form', [
            'action' => route('tasks.update', $task),
            'method' => 'PUT',
            'submitLabel' => 'Update Task',
            'projects' => $projects,
            'task' => $task,
            'selectedProjectId' => $selectedProjectId,
            'cancelUrl' => route('tasks.index', ['project_id' => $task->project_id]),
        ])
    </div>
@endsection
