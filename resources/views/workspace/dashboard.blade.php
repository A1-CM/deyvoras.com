@extends('layouts.workspace')
@section('title', 'Overview')
@section('content')
<section class="page-heading dashboard-heading"><div><div class="eyebrow">{{ $today->format('l · j F Y') }}</div><h1>Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}, {{ Str::before(auth()->user()->name, ' ') }}.</h1><p>Here is the current picture of your agreements.</p></div>@can('manage-contracts')<a class="button" href="{{ route('contracts.create') }}"><span>＋</span> New contract</a>@endcan</section>

<section class="metric-grid" aria-label="Workspace summary">
    <article class="metric-card"><div class="metric-label"><span>ACTIVE AGREEMENTS</span><span class="metric-icon">▤</span></div><strong>{{ str_pad($contractCount, 2, '0', STR_PAD_LEFT) }}</strong><p>In your organization workspace</p><a href="{{ route('contracts.index') }}">View contracts <span>→</span></a></article>
    <article class="metric-card"><div class="metric-label"><span>NEEDS REVIEW</span><span class="metric-icon">⌕</span></div><strong>{{ str_pad($reviewCount, 2, '0', STR_PAD_LEFT) }}</strong><p>Records awaiting human review</p><a href="{{ route('contracts.index', ['review' => 'needs_review']) }}">Review records <span>→</span></a></article>
    <article class="metric-card"><div class="metric-label"><span>OPEN OBLIGATIONS</span><span class="metric-icon">◷</span></div><strong>{{ str_pad($obligationCount, 2, '0', STR_PAD_LEFT) }}</strong><p>Commitments still in progress</p><a href="{{ route('reports.index') }}#obligations">See obligations <span>→</span></a></article>
</section>

<section class="panel action-needed-panel" aria-labelledby="action-needed-title">
    <div class="panel-heading"><div><span class="eyebrow">PRIORITY QUEUE</span><h2 id="action-needed-title">Action needed</h2></div><span class="panel-count">{{ $actionObligations->count() + $reviewQueue->count() + $renewalActions->count() }} ITEMS</span></div>
    <div class="action-needed-grid">
        <section class="action-group"><h3>Obligations due soon <span>{{ $actionObligations->count() }}</span></h3>
            @forelse ($actionObligations as $obligation)
                <a class="action-row" href="{{ route('contracts.show', $obligation->contract).'#obligation-'.$obligation->id }}"><span class="action-mark {{ $obligation->due_at->lt($today) ? 'action-mark-overdue' : '' }}">{{ $obligation->due_at->lt($today) ? '!' : '◷' }}</span><span><strong>{{ $obligation->title }}</strong><small>{{ $obligation->contract->title }} · {{ $obligation->assignee?->name ?: ($obligation->responsible_name ?: 'Unassigned') }}</small></span><time class="{{ $obligation->due_at->lt($today) ? 'date-overdue' : '' }}">{{ $obligation->due_at->lt($today) ? 'Past due · ' : '' }}{{ $obligation->due_at->isToday() ? 'Today' : $obligation->due_at->format('d M') }}</time></a>
            @empty <p class="action-empty">No overdue or next-week obligations.</p> @endforelse
        </section>
        <section class="action-group"><h3>Awaiting review <span>{{ $reviewQueue->count() }}</span></h3>
            @forelse ($reviewQueue as $contract)
                <a class="action-row" href="{{ route('contracts.show', $contract) }}"><span class="action-mark">⌕</span><span><strong>{{ $contract->title }}</strong><small>{{ $contract->counterparty ?: $contract->document_type }}</small></span><span class="tag tag-review">Review</span></a>
            @empty <p class="action-empty">No agreements are waiting for review.</p> @endforelse
        </section>
        <section class="action-group"><h3>Renewal reminders <span>{{ $renewalActions->count() }}</span></h3>
            @forelse ($renewalActions as $contract)
                <a class="action-row" href="{{ route('contracts.show', $contract) }}"><span class="action-mark {{ $contract->renewal_attention_date->lt($today) ? 'action-mark-overdue' : '' }}">{{ $contract->renewal_attention_date->lt($today) ? '!' : '↻' }}</span><span><strong>{{ $contract->title }}</strong><small>{{ $contract->notice_deadline ? 'Notice by '.$contract->notice_deadline->format('d M Y') : 'Expiry · '.$contract->expiry_date->format('d M Y') }}</small></span><time class="{{ $contract->renewal_attention_date->lt($today) ? 'date-overdue' : '' }}">{{ $contract->renewal_attention_date->lt($today) ? 'Past due' : ($contract->renewal_attention_date->isToday() ? 'Today' : $contract->renewal_attention_date->format('d M')) }}</time></a>
            @empty <p class="action-empty">No notice dates need attention in the next 14 days.</p> @endforelse
        </section>
    </div>
</section>

<div class="dashboard-columns dashboard-work-columns">
    <section class="panel my-work-panel" id="my-work"><div class="panel-heading"><div><span class="eyebrow">ASSIGNED TO YOU</span><h2>My work</h2></div><a class="text-link" href="{{ route('reports.index') }}#obligations">All obligations <span>→</span></a></div>
        @forelse ($myWork as $obligation)
            <div class="my-work-row" id="my-obligation-{{ $obligation->id }}"><a class="my-work-main" href="{{ route('contracts.show', $obligation->contract).'#obligation-'.$obligation->id }}"><strong>{{ $obligation->title }}</strong><small>{{ $obligation->contract->title }}</small></a><span class="tag">{{ ucfirst($obligation->status) }}</span><span class="my-work-due {{ $obligation->due_at && $obligation->due_at->lt($today) ? 'date-overdue' : '' }}">{{ $obligation->due_at?->format('d M Y') ?: 'No due date' }}</span>@can('manage-contracts')<form method="POST" action="{{ route('obligations.toggle', [$obligation->contract, $obligation]) }}">@csrf<button class="button button-outline button-small" type="submit">Complete</button></form>@endcan</div>
        @empty <div class="empty-compact"><span>✓</span><p>No open obligations are assigned to you.</p></div> @endforelse
    </section>

    <section class="panel due-panel" id="renewals"><div class="panel-heading"><div><span class="eyebrow">NOTICE DEADLINES & EXPIRY</span><h2>Renewal planner</h2></div><form method="GET" action="{{ route('dashboard') }}" class="report-window"><label class="sr-only" for="renewal-window">Show renewals within</label><select id="renewal-window" name="renewals" onchange="this.form.requestSubmit()"><option value="30" @selected($renewalDays === 30)>30 days</option><option value="60" @selected($renewalDays === 60)>60 days</option><option value="90" @selected($renewalDays === 90)>90 days</option></select></form></div>
        @forelse ($renewals as $contract)
            <a class="renewal-row" href="{{ route('contracts.show', $contract) }}"><span class="date-badge"><small>{{ $contract->expiry_date->format('M') }}</small><b>{{ $contract->expiry_date->format('d') }}</b></span><span class="renewal-main"><strong>{{ $contract->title }}</strong><small>{{ $contract->counterparty ?: 'Counterparty not recorded' }}</small><small>{{ $contract->notice_deadline ? 'Notice by '.$contract->notice_deadline->format('d M Y') : 'Notice period not recorded' }}</small></span><span class="renewal-expiry"><small>EXPIRY</small><b>{{ $contract->expiry_date->format('d M Y') }}</b></span></a>
        @empty <div class="empty-compact"><span>◷</span><p>No renewal or notice dates fall within the next {{ $renewalDays }} days.</p></div> @endforelse
        <div class="dashboard-note"><span>i</span><p>Check notice and renewal dates against the signed agreement before acting.</p></div>
    </section>
</div>

<div class="dashboard-columns dashboard-lower-columns">
    <section class="panel recent-panel"><div class="panel-heading"><div><span class="eyebrow">YOUR REPOSITORY</span><h2>Recent contracts</h2></div><a class="text-link" href="{{ route('contracts.index') }}">All contracts <span>→</span></a></div>
        @forelse ($recent as $contract)
            <a class="contract-row" href="{{ route('contracts.show', $contract) }}"><span class="doc-icon">{{ strtoupper(substr($contract->document_type, 0, 1)) }}</span><span class="contract-row-main"><strong>{{ $contract->title }}</strong><small>{{ $contract->counterparty ?: $contract->document_type }} · Added {{ $contract->created_at->diffForHumans() }}</small></span><span class="tag {{ $contract->review_status === 'needs_review' ? 'tag-review' : '' }}">{{ $contract->review_status === 'needs_review' ? 'Needs review' : ucfirst($contract->status) }}</span><span class="row-arrow">→</span></a>
        @empty <div class="empty-state"><div class="empty-illustration">▤</div><h3>Your repository starts here.</h3><p>Add an agreement to keep its source file, key details, and review work together.</p>@can('manage-contracts')<a class="button button-outline" href="{{ route('contracts.create') }}">Add your first contract <span>→</span></a>@endcan</div> @endforelse
    </section>
    <section class="panel dashboard-activity-panel"><div class="panel-heading"><div><span class="eyebrow">TRACEABILITY</span><h2>Recent activity</h2></div><a class="text-link" href="{{ route('activity.index') }}">Activity log <span>→</span></a></div>
        @forelse ($activityPreview as $activity)
            @php($activityContract = $activity instanceof \App\Models\ContractActivity ? $activity->contract : null)
            <a class="activity-feed-row" href="{{ $activityContract ? route('contracts.show', $activityContract) : route('activity.index') }}"><span class="activity-feed-marker">⌁</span><span class="activity-feed-main"><strong>{{ $activity->description }}</strong><small>{{ $activity->user?->name ?? 'Workspace' }}@if ($activityContract) · {{ $activityContract->title }} @endif</small></span><time>{{ $activity->created_at->diffForHumans() }}</time></a>
        @empty <div class="empty-compact"><span>⌁</span><p>Workspace changes will appear here.</p></div> @endforelse
    </section>
</div>
<section class="workspace-principle" id="activity"><span class="principle-mark">D</span><div><span class="eyebrow">REVIEW WITH CONFIDENCE</span><p>Keep the original agreement close to every summary, clause, and follow-up. Information in Deyvoras should be checked by your team before you rely on it.</p></div><a href="{{ route('home') }}#workflow">Our workflow <span>→</span></a></section>
@endsection
