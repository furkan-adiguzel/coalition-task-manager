<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_can_be_created(): void
    {
        $project = Project::factory()->create();

        $response = $this->post(route('tasks.store'), [
            'project_id' => $project->id,
            'name' => 'Write README',
        ]);

        $response->assertRedirect(route('tasks.index', ['project_id' => $project->id]));

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'name' => 'Write README',
            'priority' => 1,
        ]);
    }

    public function test_task_can_be_updated_and_moved_to_another_project(): void
    {
        $projectA = Project::factory()->create();
        $projectB = Project::factory()->create();

        $existingTaskInProjectB = Task::factory()->create([
            'project_id' => $projectB->id,
            'name' => 'Existing task',
            'priority' => 1,
        ]);

        $task = Task::factory()->create([
            'project_id' => $projectA->id,
            'name' => 'Old task',
            'priority' => 1,
        ]);

        $response = $this->put(route('tasks.update', $task), [
            'project_id' => $projectB->id,
            'name' => 'Updated task',
        ]);

        $response->assertRedirect(route('tasks.index', ['project_id' => $projectB->id]));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'project_id' => $projectB->id,
            'name' => 'Updated task',
            'priority' => 2,
        ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $existingTaskInProjectB->id,
            'priority' => 1,
        ]);
    }

    public function test_task_can_be_deleted(): void
    {
        $project = Project::factory()->create();

        $task = Task::factory()->create([
            'project_id' => $project->id,
            'priority' => 1,
        ]);

        $response = $this->delete(route('tasks.destroy', $task));

        $response->assertRedirect(route('tasks.index', ['project_id' => $project->id]));

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }

    public function test_tasks_are_filtered_by_project(): void
    {
        $projectA = Project::factory()->create(['name' => 'Project A']);
        $projectB = Project::factory()->create(['name' => 'Project B']);

        Task::factory()->create([
            'project_id' => $projectA->id,
            'name' => 'Task A',
            'priority' => 1,
        ]);

        Task::factory()->create([
            'project_id' => $projectB->id,
            'name' => 'Task B',
            'priority' => 1,
        ]);

        $response = $this->get(route('tasks.index', ['project_id' => $projectA->id]));

        $response->assertOk();
        $response->assertSee('Task A');
        $response->assertDontSee('Task B');
    }

    public function test_tasks_can_be_reordered(): void
    {
        $project = Project::factory()->create();

        $first = Task::factory()->create([
            'project_id' => $project->id,
            'name' => 'First',
            'priority' => 1,
        ]);

        $second = Task::factory()->create([
            'project_id' => $project->id,
            'name' => 'Second',
            'priority' => 2,
        ]);

        $third = Task::factory()->create([
            'project_id' => $project->id,
            'name' => 'Third',
            'priority' => 3,
        ]);

        $response = $this->patchJson(route('tasks.reorder'), [
            'project_id' => $project->id,
            'task_ids' => [$third->id, $first->id, $second->id],
        ]);

        $response->assertOk();

        $this->assertDatabaseHas('tasks', [
            'id' => $third->id,
            'priority' => 1,
        ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $first->id,
            'priority' => 2,
        ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $second->id,
            'priority' => 3,
        ]);
    }
}
