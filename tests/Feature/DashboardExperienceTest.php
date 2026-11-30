<?php

namespace Tests\Feature;

use App\Models\Contract;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardExperienceTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_prioritizes_work_and_calculates_notice_deadlines_within_the_workspace(): void
    {
        $organization = Organization::create(['name' => 'Dashboard team']);
        $owner = User::factory()->create(['organization_id' => $organization->id, 'role' => 'owner']);
        $teammate = User::factory()->create(['organization_id' => $organization->id, 'role' => 'contract_manager']);
        $contract = Contract::create([
            'organization_id' => $organization->id,
            'created_by' => $owner->id,
            'title' => 'Northstar cloud services',
            'document_type' => 'Service agreement',
            'counterparty' => 'Northstar Systems',
            'expiry_date' => today()->addDays(50),
            'notice_days' => 30,
            'review_status' => 'needs_review',
        ]);
        $overdueObligation = $contract->obligations()->create([
            'title' => 'Send past due insurance certificate',
            'assigned_to_user_id' => $owner->id,
            'due_at' => today()->subDays(2),
            'status' => 'open',
        ]);
        $contract->obligations()->create([
            'title' => 'Confirm service schedule',
            'assigned_to_user_id' => $teammate->id,
            'due_at' => today()->addDays(4),
            'status' => 'open',
        ]);
        $contract->activities()->create([
            'user_id' => $owner->id,
            'event' => 'contract_created',
            'description' => 'Northstar agreement added.',
        ]);
        $noticeContract = Contract::create([
            'organization_id' => $organization->id,
            'created_by' => $owner->id,
            'title' => 'Atlas hosting agreement',
            'document_type' => 'Service agreement',
            'expiry_date' => today()->addDays(30),
            'notice_days' => 20,
            'review_status' => 'reviewed',
        ]);

        $otherOrganization = Organization::create(['name' => 'Private team']);
        $otherUser = User::factory()->create(['organization_id' => $otherOrganization->id, 'role' => 'owner']);
        Contract::create([
            'organization_id' => $otherOrganization->id,
            'created_by' => $otherUser->id,
            'title' => 'Private organization contract',
            'document_type' => 'Other',
            'expiry_date' => today()->addDays(12),
            'notice_days' => 2,
        ]);

        $this->actingAs($owner)
            ->get(route('dashboard', ['renewals' => 30]))
            ->assertOk()
            ->assertSee('Action needed')
            ->assertSee('Send past due insurance certificate')
            ->assertSee('Awaiting review')
            ->assertSee('Northstar cloud services')
            ->assertSee('Past due')
            ->assertSee('My work')
            ->assertSee('Open')
            ->assertSee(route('contracts.show', $contract).'#obligation-'.$overdueObligation->id, false)
            ->assertSee(route('contracts.show', $contract), false)
            ->assertSee('Renewal reminders')
            ->assertSee('Atlas hosting agreement')
            ->assertSee('Notice by '.today()->addDays(10)->format('d M Y'))
            ->assertSee('Notice by '.today()->addDays(20)->format('d M Y'))
            ->assertSee(today()->addDays(50)->format('d M Y'))
            ->assertSee('Northstar agreement added.')
            ->assertDontSee('Private organization contract');
    }

    public function test_renewal_planner_accepts_only_30_60_or_90_day_windows(): void
    {
        $organization = Organization::create(['name' => 'Window team']);
        $owner = User::factory()->create(['organization_id' => $organization->id, 'role' => 'owner']);

        $this->actingAs($owner)->get(route('dashboard', ['renewals' => 60]))
            ->assertOk()->assertSee('value="60" selected', false);
        $this->get(route('dashboard', ['renewals' => 365]))
            ->assertOk()->assertSee('value="90" selected', false);
    }

    public function test_my_work_shows_open_status_to_assignees_without_exposing_completion_controls(): void
    {
        $organization = Organization::create(['name' => 'Read only workspace']);
        $owner = User::factory()->create(['organization_id' => $organization->id, 'role' => 'owner']);
        $member = User::factory()->create(['organization_id' => $organization->id, 'role' => 'member']);
        $contract = Contract::create([
            'organization_id' => $organization->id,
            'created_by' => $owner->id,
            'title' => 'Member assigned agreement',
            'document_type' => 'Service agreement',
        ]);
        $obligation = $contract->obligations()->create([
            'title' => 'Prepare quarterly service report',
            'assigned_to_user_id' => $member->id,
            'due_at' => today()->addDays(3),
            'status' => 'open',
        ]);

        $this->actingAs($member)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Prepare quarterly service report')
            ->assertSee('Member assigned agreement')
            ->assertSee('Open')
            ->assertDontSee('>Complete</button>', false)
            ->assertSee(route('contracts.show', $contract).'#obligation-'.$obligation->id, false);
    }
}
