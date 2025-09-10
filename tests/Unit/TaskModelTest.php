<?php

namespace Tests\Unit;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskModelTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function task_belongs_to_user()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $user->id]);

        $this->assertInstanceOf(User::class, $task->user);
        $this->assertEquals($user->id, $task->user->id);
    }

    /** @test */
    public function user_has_many_tasks()
    {
        $user = User::factory()->create();
        $tasks = Task::factory()->count(3)->create(['user_id' => $user->id]);

        $this->assertCount(3, $user->tasks);
        $this->assertInstanceOf(Task::class, $user->tasks->first());
    }

    /** @test */
    public function task_has_correct_fillable_attributes()
    {
        $task = new Task();
        
        $expected = [
            'title',
            'description',
            'status',
            'user_id',
        ];

        $this->assertEquals($expected, $task->getFillable());
    }

    /** @test */
    public function task_status_is_cast_to_string()
    {
        $task = Task::factory()->create(['status' => 'pending']);
        
        $this->assertIsString($task->status);
    }
}
