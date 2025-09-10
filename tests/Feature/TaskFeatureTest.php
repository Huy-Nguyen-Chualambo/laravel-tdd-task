<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TaskFeatureTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $user;
    protected User $otherUser;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        $this->otherUser = User::factory()->create();
    }

    /** @test */
    public function unauthenticated_user_cannot_access_tasks()
    {
        $response = $this->get(route('tasks.index'));
        
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function authenticated_user_can_view_tasks_index()
    {
        $this->actingAs($this->user);
        
        $response = $this->get(route('tasks.index'));
        
        $response->assertStatus(200);
        $response->assertSee('My Tasks');
        $response->assertSee('Create New Task');
    }

    /** @test */
    public function user_can_view_only_their_own_tasks()
    {
        $userTask = Task::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'User Task Title Unique'
        ]);
        
        $otherUserTask = Task::factory()->create([
            'user_id' => $this->otherUser->id,
            'title' => 'Other User Task Title Unique'
        ]);

        $this->actingAs($this->user);
        
        $response = $this->get(route('tasks.index'));
        
        $response->assertSee('User Task Title Unique');
        $response->assertDontSee('Other User Task Title Unique');
    }

    /** @test */
    public function user_can_create_a_new_task()
    {
        $this->actingAs($this->user);
        
        $taskData = [
            'title' => 'New Task Title',
            'description' => 'New Task Description',
            'status' => 'pending'
        ];

        $response = $this->post(route('tasks.store'), $taskData);
        
        $response->assertRedirect(route('tasks.index'));
        $response->assertSessionHas('success', 'Task created successfully.');
        
        $this->assertDatabaseHas('tasks', [
            'title' => 'New Task Title',
            'description' => 'New Task Description',
            'status' => 'pending',
            'user_id' => $this->user->id
        ]);
    }

    /** @test */
    public function task_creation_requires_valid_data()
    {
        $this->actingAs($this->user);
        
        // Test empty title
        $response = $this->post(route('tasks.store'), [
            'title' => '',
            'description' => 'Some description',
            'status' => 'pending'
        ]);
        
        $response->assertSessionHasErrors(['title']);
        
        // Test invalid status
        $response = $this->post(route('tasks.store'), [
            'title' => 'Valid Title',
            'description' => 'Some description',
            'status' => 'invalid_status'
        ]);
        
        $response->assertSessionHasErrors(['status']);
        
        // Test title too long
        $response = $this->post(route('tasks.store'), [
            'title' => str_repeat('a', 256), // More than 255 characters
            'description' => 'Some description',
            'status' => 'pending'
        ]);
        
        $response->assertSessionHasErrors(['title']);
    }

    /** @test */
    public function user_can_view_their_own_task_details()
    {
        $task = Task::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'Test Task Details',
            'description' => 'Test Description Details'
        ]);

        $this->actingAs($this->user);
        
        $response = $this->get(route('tasks.show', $task));
        
        $response->assertStatus(200);
        $response->assertSee('Test Task Details');
        $response->assertSee('Test Description Details');
        $response->assertSee('Task Details');
    }

    /** @test */
    public function user_cannot_view_other_users_task_details()
    {
        $task = Task::factory()->create([
            'user_id' => $this->otherUser->id
        ]);

        $this->actingAs($this->user);
        
        $response = $this->get(route('tasks.show', $task));
        
        $response->assertStatus(403);
    }

    /** @test */
    public function user_can_update_their_own_task()
    {
        $task = Task::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'Original Title',
            'status' => 'pending'
        ]);

        $this->actingAs($this->user);
        
        $updateData = [
            'title' => 'Updated Title',
            'description' => 'Updated Description',
            'status' => 'completed'
        ];

        $response = $this->put(route('tasks.update', $task), $updateData);
        
        $response->assertRedirect(route('tasks.index'));
        $response->assertSessionHas('success', 'Task updated successfully.');
        
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Title',
            'description' => 'Updated Description',
            'status' => 'completed'
        ]);
    }

    /** @test */
    public function user_cannot_update_other_users_task()
    {
        $task = Task::factory()->create([
            'user_id' => $this->otherUser->id
        ]);

        $this->actingAs($this->user);
        
        $updateData = [
            'title' => 'Hacked Title',
            'description' => 'Hacked Description',
            'status' => 'completed'
        ];

        $response = $this->put(route('tasks.update', $task), $updateData);
        
        $response->assertStatus(403);
    }

    /** @test */
    public function task_update_requires_valid_data()
    {
        $task = Task::factory()->create([
            'user_id' => $this->user->id
        ]);

        $this->actingAs($this->user);
        
        // Test empty title
        $response = $this->put(route('tasks.update', $task), [
            'title' => '',
            'description' => 'Some description',
            'status' => 'pending'
        ]);
        
        $response->assertSessionHasErrors(['title']);
        
        // Test invalid status
        $response = $this->put(route('tasks.update', $task), [
            'title' => 'Valid Title',
            'description' => 'Some description',
            'status' => 'invalid_status'
        ]);
        
        $response->assertSessionHasErrors(['status']);
    }

    /** @test */
    public function user_can_delete_their_own_task()
    {
        $task = Task::factory()->create([
            'user_id' => $this->user->id
        ]);

        $this->actingAs($this->user);
        
        $response = $this->delete(route('tasks.destroy', $task));
        
        $response->assertRedirect(route('tasks.index'));
        $response->assertSessionHas('success', 'Task deleted successfully.');
        
        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id
        ]);
    }

    /** @test */
    public function user_cannot_delete_other_users_task()
    {
        $task = Task::factory()->create([
            'user_id' => $this->otherUser->id
        ]);

        $this->actingAs($this->user);
        
        $response = $this->delete(route('tasks.destroy', $task));
        
        $response->assertStatus(403);
        
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id
        ]);
    }

    /** @test */
    public function user_can_access_create_task_form()
    {
        $this->actingAs($this->user);
        
        $response = $this->get(route('tasks.create'));
        
        $response->assertStatus(200);
        $response->assertSee('Create New Task');
        $response->assertSee('Title');
        $response->assertSee('Description');
        $response->assertSee('Status');
    }

    /** @test */
    public function user_can_access_edit_task_form()
    {
        $task = Task::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'Task to Edit'
        ]);

        $this->actingAs($this->user);
        
        $response = $this->get(route('tasks.edit', $task));
        
        $response->assertStatus(200);
        $response->assertSee('Edit Task');
        $response->assertSee('Task to Edit');
    }

    /** @test */
    public function user_cannot_access_edit_form_for_other_users_task()
    {
        $task = Task::factory()->create([
            'user_id' => $this->otherUser->id
        ]);

        $this->actingAs($this->user);
        
        $response = $this->get(route('tasks.edit', $task));
        
        $response->assertStatus(403);
    }

    /** @test */
    public function task_shows_correct_status_badge()
    {
        $pendingTask = Task::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'pending'
        ]);
        
        $inProgressTask = Task::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'in_progress'
        ]);
        
        $completedTask = Task::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'completed'
        ]);

        $this->actingAs($this->user);
        
        $response = $this->get(route('tasks.index'));
        
        $response->assertSee('Pending');
        $response->assertSee('In Progress');
        $response->assertSee('Completed');
    }

    /** @test */
    public function tasks_are_displayed_in_latest_order()
    {
        $oldTask = Task::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'Old Task',
            'created_at' => now()->subDays(2)
        ]);
        
        $newTask = Task::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'New Task',
            'created_at' => now()
        ]);

        $this->actingAs($this->user);
        
        $response = $this->get(route('tasks.index'));
        
        $content = $response->getContent();
        $newTaskPosition = strpos($content, 'New Task');
        $oldTaskPosition = strpos($content, 'Old Task');
        
        // New task should appear before old task
        $this->assertLessThan($oldTaskPosition, $newTaskPosition);
    }

    /** @test */
    public function empty_tasks_list_shows_appropriate_message()
    {
        $this->actingAs($this->user);
        
        $response = $this->get(route('tasks.index'));
        
        $response->assertSee('No tasks found');
        $response->assertSee('Create Your First Task');
    }

/** @test */
public function task_creation_form_has_correct_default_values()
{
    $this->actingAs($this->user);
    
    $response = $this->get(route('tasks.create'));
    
    // Kiểm tra option pending có selected attribute
    $response->assertSee('value="pending" selected', false);
    // Hoặc kiểm tra theo cách khác
    $response->assertSee('<option value="pending" selected', false);
}
    /** @test */
    public function task_edit_form_pre_populates_with_existing_data()
    {
        $task = Task::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'Existing Title',
            'description' => 'Existing Description',
            'status' => 'in_progress'
        ]);

        $this->actingAs($this->user);
        
        $response = $this->get(route('tasks.edit', $task));
        
        $response->assertSee('value="Existing Title"', false);
        $response->assertSee('Existing Description');
        $response->assertSee('value="in_progress" selected', false);
    }

    /** @test */
    public function task_deletion_requires_confirmation()
    {
        $task = Task::factory()->create([
            'user_id' => $this->user->id
        ]);

        $this->actingAs($this->user);
        
        $response = $this->get(route('tasks.index'));
        
        // Check that delete form has confirmation
        $response->assertSee('confirm(', false);
        $response->assertSee('Are you sure you want to delete this task?');
    }

    /** @test */
    public function user_can_create_task_with_all_status_types()
    {
        $this->actingAs($this->user);
        
        $statusTypes = ['pending', 'in_progress', 'completed'];
        
        foreach ($statusTypes as $status) {
            $taskData = [
                'title' => "Task with {$status} status",
                'description' => 'Test description',
                'status' => $status
            ];

            $response = $this->post(route('tasks.store'), $taskData);
            
            $response->assertRedirect(route('tasks.index'));
            
            $this->assertDatabaseHas('tasks', [
                'title' => "Task with {$status} status",
                'status' => $status,
                'user_id' => $this->user->id
            ]);
        }
    }
}
