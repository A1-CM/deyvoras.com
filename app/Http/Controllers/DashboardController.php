<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\ContractActivity;
use App\Models\ContractObligation;
use App\Models\OrganizationActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $organizationId = $user->organization_id;
        $days = in_array((int) $request->query('renewals', 90), [30, 60, 90], true)
            ? (int) $request->query('renewals', 90)
            : 90;
        $today = Carbon::today();
        $renewalHorizon = $today->copy()->addDays($days);
        $contracts = Contract::where('organization_id', $organizationId);
        $obligations = ContractObligation::whereHas('contract', fn ($query) => $query->where('organization_id', $organizationId));

        $renewalCandidates = (clone $contracts)
            ->where('status', '!=', 'archived')
            ->whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [$today, $renewalHorizon->copy()->addDays(3650)])
            ->orderBy('expiry_date')
            ->get()
            ->map(function (Contract $contract): Contract {
                $noticeDeadline = $contract->notice_days === null
                    ? null
                    : $contract->expiry_date->copy()->subDays($contract->notice_days);

                $contract->setAttribute('notice_deadline', $noticeDeadline);
                $contract->setAttribute('renewal_attention_date', $noticeDeadline ?? $contract->expiry_date);

                return $contract;
            });

        $renewals = $renewalCandidates
            ->filter(fn (Contract $contract): bool => $contract->notice_deadline
                ? $contract->notice_deadline->lte($renewalHorizon)
                : $contract->expiry_date->lte($renewalHorizon))
            ->sortBy('renewal_attention_date')
            ->take(8)
            ->values();

        $renewalActions = $renewalCandidates
            ->filter(fn (Contract $contract): bool => $contract->renewal_attention_date->lte($today->copy()->addDays(14)))
            ->sortBy('renewal_attention_date')
            ->take(5)
            ->values();

        $recentContractActivities = ContractActivity::whereHas('contract', fn ($query) => $query->where('organization_id', $organizationId))
            ->with(['contract', 'user'])
            ->latest()
            ->limit(5)
            ->get();
        $recentOrganizationActivities = OrganizationActivity::where('organization_id', $organizationId)
            ->with('user')
            ->latest()
            ->limit(5)
            ->get();

        return view('workspace.dashboard', [
            'contractCount' => (clone $contracts)->where('status', '!=', 'archived')->count(),
            'reviewCount' => (clone $contracts)->where('review_status', 'needs_review')->where('status', '!=', 'archived')->count(),
            'obligationCount' => (clone $obligations)->where('status', 'open')->count(),
            'actionObligations' => (clone $obligations)
                ->with(['contract', 'assignee'])
                ->where('status', 'open')
                ->whereNotNull('due_at')
                ->whereDate('due_at', '<=', $today->copy()->addDays(7))
                ->orderBy('due_at')
                ->limit(6)
                ->get(),
            'reviewQueue' => (clone $contracts)
                ->where('status', '!=', 'archived')
                ->where('review_status', 'needs_review')
                ->latest()
                ->limit(4)
                ->get(),
            'renewalActions' => $renewalActions,
            'myWork' => (clone $obligations)
                ->with('contract')
                ->where('status', 'open')
                ->where('assigned_to_user_id', $user->id)
                ->orderByRaw('CASE WHEN due_at IS NULL THEN 1 ELSE 0 END')
                ->orderBy('due_at')
                ->limit(6)
                ->get(),
            'renewals' => $renewals,
            'renewalDays' => $days,
            'recent' => (clone $contracts)->where('status', '!=', 'archived')->with('creator')->latest()->limit(5)->get(),
            'activityPreview' => $recentContractActivities
                ->concat($recentOrganizationActivities)
                ->sortByDesc('created_at')
                ->take(5)
                ->values(),
            'today' => $today,
        ]);
    }
}
