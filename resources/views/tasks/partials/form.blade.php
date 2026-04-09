<form action="{{ $action }}" method="POST" class="panel">
    @csrf
    @isset($method)
        @method($method)
    @endisset

    <div class="field">
        <label for="project_id">Project</label>
        <select id="project_id" name="project_id" required>
            <option value="">Select a project</option>
            @foreach ($projects as $project)
                <option
                    value="{{ $project->id }}"
                    @selected((int) old('project_id', $task?->project_id ?? $selectedProjectId) === $project->id)
                >
                    {{ $project->name }}
                </option>
            @endforeach
        </select>
        @error('project_id')
        <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field">
        <label for="name">Task name</label>
        <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name', $task?->name) }}"
            maxlength="255"
            required
        >
        @error('name')
        <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
        @if (!empty($cancelUrl))
            <a href="{{ $cancelUrl }}" class="btn btn-secondary">Cancel</a>
        @endif
    </div>
</form>
