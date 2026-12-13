<?php

namespace Modules\Projects\Tests\Unit;

use Illuminate\Support\Facades\DB;
use Modules\Clients\Models\Relation;
use Modules\Core\Tests\AbstractAdminPanelTestCase;
use Modules\Core\Tests\Concerns\AssertsTransactionalFailure;
use Modules\Projects\Enums\ProjectStatus;
use Modules\Projects\Models\Project;
use Modules\Projects\Services\ProjectService;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

#[CoversClass(ProjectService::class)]
class ProjectServiceTest extends AbstractAdminPanelTestCase
{
    use AssertsTransactionalFailure;

    private ProjectService $service;

    private Relation $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service  = app(ProjectService::class);
        $this->customer = Relation::factory()->for($this->company)->customer()->create();
    }

    #[Test]
    #[Group('unit')]
    public function it_resolves_the_project_model(): void
    {
        /* Act & Assert */
        $this->assertSame(Project::class, $this->service->model());
    }

    #[Test]
    #[Group('unit')]
    public function it_creates_a_project_with_every_field(): void
    {
        /* Arrange */
        $level = DB::transactionLevel();

        /* Act */
        $project = $this->service->createProject([
            'customer_id'    => $this->customer->id,
            'project_status' => ProjectStatus::ACTIVE->value,
            'project_name'   => 'Website relaunch',
            'description'    => 'Full redesign',
            'start_at'       => '2026-02-01',
            'end_at'         => '2026-03-01',
        ])->fresh();

        /* Assert */
        $this->assertSame($this->customer->id, $project->customer_id);
        $this->assertSame(ProjectStatus::ACTIVE, $project->project_status);
        $this->assertSame('Website relaunch', $project->project_name);
        $this->assertSame('Full redesign', $project->description);
        $this->assertSame('2026-02-01', $project->start_at->toDateString());
        $this->assertSame('2026-03-01', $project->end_at->toDateString());
        $this->assertTransactionLevelUnchanged($level);
    }

    #[Test]
    #[Group('unit')]
    public function it_defaults_a_new_project_to_planned_starting_now_without_end_or_description(): void
    {
        /* Act */
        $project = $this->service->createProject([
            'customer_id'  => $this->customer->id,
            'project_name' => 'Defaults',
        ])->fresh();

        /* Assert */
        $this->assertSame(ProjectStatus::PLANNED, $project->project_status);
        $this->assertSame('2026-01-01', $project->start_at->toDateString());
        $this->assertNull($project->end_at);
        $this->assertNull($project->description);
    }

    #[Test]
    #[Group('unit')]
    public function it_rolls_back_and_rethrows_when_creating_fails(): void
    {
        /* Act & Assert */
        $this->assertFailureRollsBackAndRethrows(
            Project::class,
            'creating',
            fn () => $this->service->createProject([
                'customer_id'  => $this->customer->id,
                'project_name' => 'Boom',
            ])
        );
        $this->assertDatabaseMissing('projects', ['project_name' => 'Boom']);
    }

    #[Test]
    #[Group('unit')]
    public function it_updates_every_field_of_a_project(): void
    {
        /* Arrange */
        $project  = Project::factory()->for($this->company)->create();
        $customer = Relation::factory()->for($this->company)->customer()->create();

        /* Act */
        $result = $this->service->updateProject($project, [
            'customer_id'    => $customer->id,
            'project_status' => ProjectStatus::ON_HOLD->value,
            'project_name'   => 'Renamed',
            'description'    => 'Paused',
            'start_at'       => '2026-04-01',
            'end_at'         => '2026-05-01',
        ]);

        /* Assert */
        $this->assertSame($project, $result);
        $fresh = $project->fresh();
        $this->assertSame($customer->id, $fresh->customer_id);
        $this->assertSame(ProjectStatus::ON_HOLD, $fresh->project_status);
        $this->assertSame('Renamed', $fresh->project_name);
        $this->assertSame('Paused', $fresh->description);
        $this->assertSame('2026-04-01', $fresh->start_at->toDateString());
        $this->assertSame('2026-05-01', $fresh->end_at->toDateString());
    }

    #[Test]
    #[Group('unit')]
    public function it_resets_omitted_optional_fields_on_update(): void
    {
        /* Arrange */
        $project = Project::factory()->for($this->company)->create([
            'project_status' => ProjectStatus::COMPLETED->value,
            'description'    => 'Keep?',
            'end_at'         => '2027-01-01',
        ]);

        /* Act */
        $this->service->updateProject($project, [
            'customer_id'  => $project->customer_id,
            'project_name' => 'Reset',
        ]);

        /* Assert */
        $fresh = $project->fresh();
        $this->assertSame(ProjectStatus::PLANNED, $fresh->project_status);
        $this->assertNull($fresh->description);
        $this->assertNull($fresh->end_at);
        $this->assertSame('2026-01-01', $fresh->start_at->toDateString());
    }

    #[Test]
    #[Group('unit')]
    public function it_returns_the_customer_id_of_a_project(): void
    {
        /* Arrange */
        $project = Project::factory()->for($this->company)->create(['customer_id' => $this->customer->id]);
        Project::factory()->for($this->company)->create();

        /* Act & Assert */
        $this->assertSame($this->customer->id, $this->service->getCustomer($project->id));
    }

    #[Test]
    #[Group('unit')]
    public function it_deletes_a_project_inside_a_committed_transaction(): void
    {
        /* Arrange */
        $project = Project::factory()->for($this->company)->create();
        $level   = DB::transactionLevel();

        /* Act */
        $result = $this->service->deleteProject($project);

        /* Assert */
        $this->assertSame($project, $result);
        $this->assertNull(Project::withoutGlobalScopes()->find($project->id));
        $this->assertTransactionLevelUnchanged($level);
    }

    #[Test]
    #[Group('unit')]
    public function it_rolls_back_and_rethrows_when_deleting_fails(): void
    {
        /* Arrange */
        $project = Project::factory()->for($this->company)->create();

        /* Act & Assert */
        $this->assertFailureRollsBackAndRethrows(
            Project::class,
            'deleting',
            fn () => $this->service->deleteProject($project)
        );
        $this->assertNotNull(Project::withoutGlobalScopes()->find($project->id));
    }
}
