<?php

namespace Modules\Projects\Tests\Unit;

use Illuminate\Support\Facades\DB;
use Modules\Clients\Models\Relation;
use Modules\Core\Models\TaxRate;
use Modules\Core\Tests\AbstractAdminPanelTestCase;
use Modules\Core\Tests\Concerns\AssertsTransactionalFailure;
use Modules\Projects\Enums\TaskStatus;
use Modules\Projects\Models\Project;
use Modules\Projects\Models\Task;
use Modules\Projects\Services\TaskService;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

#[CoversClass(TaskService::class)]
class TaskServiceTest extends AbstractAdminPanelTestCase
{
    use AssertsTransactionalFailure;

    private TaskService $service;

    private Project $project;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(TaskService::class);
        $this->project = Project::factory()->for($this->company)->create();
    }

    #[Test]
    #[Group('unit')]
    public function it_resolves_the_task_model(): void
    {
        /* Act & Assert */
        $this->assertSame(Task::class, $this->service->model());
    }

    #[Test]
    #[Group('unit')]
    public function it_creates_a_task_with_every_field_and_the_projects_customer(): void
    {
        /* Arrange */
        $taxRate = TaxRate::factory()->for($this->company)->create();
        $level   = DB::transactionLevel();

        /* Act */
        $task = $this->service->createTask([
            'task_name'   => 'Write specs',
            'task_status' => TaskStatus::IN_PROGRESS->value,
            'project_id'  => $this->project->id,
            'tax_rate_id' => $taxRate->id,
            'assigned_to' => null,
            'task_price'  => 75.5,
            'due_at'      => '2026-06-01',
            'description' => 'Details',
        ])->fresh();

        /* Assert */
        $this->assertSame('Write specs', $task->task_name);
        $this->assertSame(TaskStatus::IN_PROGRESS, $task->task_status);
        $this->assertSame($this->project->id, $task->project_id);
        $this->assertSame($this->project->customer_id, $task->customer_id);
        $this->assertSame($taxRate->id, $task->tax_rate_id);
        $this->assertEquals(75.5, $task->task_price);
        $this->assertSame('2026-06-01', $task->due_at->toDateString());
        $this->assertSame('Details', $task->description);
        $this->assertTransactionLevelUnchanged($level);
    }

    #[Test]
    #[Group('unit')]
    public function it_defaults_a_new_task_to_not_started_without_optional_fields(): void
    {
        /* Act */
        $task = $this->service->createTask([
            'task_name'  => 'Bare',
            'project_id' => $this->project->id,
        ])->fresh();

        /* Assert */
        $this->assertSame(TaskStatus::NOT_STARTED, $task->task_status);
        $this->assertNull($task->tax_rate_id);
        $this->assertNull($task->assigned_to);
        $this->assertNull($task->task_price);
        $this->assertNull($task->due_at);
        $this->assertNull($task->description);
    }

    #[Test]
    #[Group('unit')]
    public function it_rolls_back_and_rethrows_when_creating_fails(): void
    {
        /* Act & Assert */
        $this->assertFailureRollsBackAndRethrows(
            Task::class,
            'creating',
            fn () => $this->service->createTask(['task_name' => 'Boom', 'project_id' => $this->project->id])
        );
        $this->assertDatabaseMissing('tasks', ['task_name' => 'Boom']);
    }

    #[Test]
    #[Group('unit')]
    public function it_updates_every_field_and_returns_a_fresh_task(): void
    {
        /* Arrange */
        $task     = Task::factory()->for($this->company)->create(['project_id' => $this->project->id]);
        $project  = Project::factory()->for($this->company)->create();
        $customer = Relation::factory()->for($this->company)->customer()->create();
        $taxRate  = TaxRate::factory()->for($this->company)->create();
        $level    = DB::transactionLevel();

        /* Act */
        $result = $this->service->updateTask($task, [
            'task_name'   => 'Renamed',
            'task_status' => TaskStatus::COMPLETED->value,
            'project_id'  => $project->id,
            'customer_id' => $customer->id,
            'tax_rate_id' => $taxRate->id,
            'task_price'  => 12.25,
            'due_at'      => '2026-07-01',
            'description' => 'Updated',
        ]);

        /* Assert */
        $this->assertNotSame($task, $result);
        $this->assertSame($task->id, $result->id);
        $this->assertSame('Renamed', $result->task_name);
        $this->assertSame(TaskStatus::COMPLETED, $result->task_status);
        $this->assertSame($project->id, $result->project_id);
        $this->assertSame($customer->id, $result->customer_id);
        $this->assertSame($taxRate->id, $result->tax_rate_id);
        $this->assertEquals(12.25, $result->task_price);
        $this->assertSame('2026-07-01', $result->due_at->toDateString());
        $this->assertSame('Updated', $result->description);
        $this->assertTransactionLevelUnchanged($level);
    }

    #[Test]
    #[Group('unit')]
    public function it_keeps_existing_values_for_fields_missing_from_an_update(): void
    {
        /* Arrange */
        $taxRate = TaxRate::factory()->for($this->company)->create();
        $task    = Task::factory()->for($this->company)->create([
            'project_id'  => $this->project->id,
            'task_name'   => 'Original',
            'task_status' => TaskStatus::OPEN->value,
            'tax_rate_id' => $taxRate->id,
            'task_price'  => 9.5,
            'due_at'      => '2026-08-01',
            'description' => 'Original description',
        ]);

        /* Act */
        $result = $this->service->updateTask($task, []);

        /* Assert */
        $this->assertSame('Original', $result->task_name);
        $this->assertSame(TaskStatus::OPEN, $result->task_status);
        $this->assertSame($this->project->id, $result->project_id);
        $this->assertSame($task->customer_id, $result->customer_id);
        $this->assertSame($taxRate->id, $result->tax_rate_id);
        $this->assertEquals(9.5, $result->task_price);
        $this->assertSame('2026-08-01', $result->due_at->toDateString());
        $this->assertSame('Original description', $result->description);
    }

    #[Test]
    #[Group('unit')]
    public function it_rolls_back_and_rethrows_when_updating_fails(): void
    {
        /* Arrange */
        $task = Task::factory()->for($this->company)->create(['project_id' => $this->project->id, 'task_name' => 'Stays']);

        /* Act & Assert */
        $this->assertFailureRollsBackAndRethrows(
            Task::class,
            'updating',
            fn () => $this->service->updateTask($task, ['task_name' => 'Changed'])
        );
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'task_name' => 'Stays']);
    }

    #[Test]
    #[Group('unit')]
    public function it_deletes_a_task_inside_a_committed_transaction(): void
    {
        /* Arrange */
        $task  = Task::factory()->for($this->company)->create(['project_id' => $this->project->id]);
        $level = DB::transactionLevel();

        /* Act */
        $result = $this->service->deleteTask($task);

        /* Assert */
        $this->assertSame($task, $result);
        $this->assertNull(Task::withoutGlobalScopes()->find($task->id));
        $this->assertTransactionLevelUnchanged($level);
    }

    #[Test]
    #[Group('unit')]
    public function it_rolls_back_and_rethrows_when_deleting_fails(): void
    {
        /* Arrange */
        $task = Task::factory()->for($this->company)->create(['project_id' => $this->project->id]);

        /* Act & Assert */
        $this->assertFailureRollsBackAndRethrows(
            Task::class,
            'deleting',
            fn () => $this->service->deleteTask($task)
        );
        $this->assertNotNull(Task::withoutGlobalScopes()->find($task->id));
    }
}
