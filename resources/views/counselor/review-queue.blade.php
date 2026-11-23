<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-brand-700 leading-tight">Review Queue</h2>
    </x-slot>

    @php
        $view = request('view', 'active');
        $risk = request('risk');
        $riskTabs = [
            [null, 'Any risk', '#6b1a28'],
            ['low', 'Low', '#a16207'],
            ['medium', 'Medium', '#c2410c'],
            ['high', 'High', '#b91c1c'],
        ];
        $statusColors = [
            'submitted' => ['#fef3c7', '#92400e'],
            'under_review' => ['#e0e7ff', '#3730a3'],
            'case_opened' => ['#ffedd5', '#9a3412'],
            'intervention' => ['#ffedd5', '#9a3412'],
            'monitoring' => ['#cffafe', '#155e75'],
            'resolved' => ['#dcfce7', '#166534'],
            'closed' => ['#e5e7eb', '#374151'],
            'dismissed' => ['#e5e7eb', '#374151'],
        ];
    @endphp

    <style>
        .rq { --rq-line: #f0e6e8; --rq-muted: #7a6a6f; --rq-maroon: #6b1a28; }
        .rq-wrap { max-width: 80rem; margin: 0 auto; padding: 28px 16px 56px; display: grid; gap: 16px; }
        @media (min-width: 640px) { .rq-wrap { padding-left: 24px; padding-right: 24px; } }
        @media (min-width: 1024px) { .rq-wrap { padding-left: 32px; padding-right: 32px; } }
        .rq-filters { display: flex; flex-wrap: wrap; gap: 14px 28px; align-items: center; padding: 14px 16px; background: #fff; border: 1px solid var(--rq-line); border-radius: 16px; }
        .rq-group { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
        .rq-label { color: var(--rq-muted); font-size: .76rem; font-weight: 750; letter-spacing: .06em; text-transform: uppercase; }
        .rq-seg { display: inline-flex; padding: 3px; border-radius: 12px; background: #f7eef0; }
        .rq-tab { padding: 7px 14px; border-radius: 9px; color: #6b5a5f; font-size: .82rem; font-weight: 700; text-decoration: none; transition: background .12s ease, color .12s ease; }
        .rq-tab:hover { color: var(--rq-maroon); }
        .rq-tab.is-active { background: #fff; color: var(--rq-maroon); box-shadow: 0 2px 8px rgba(107,26,40,.12); }
        .rq-chip { display: inline-flex; align-items: center; gap: 7px; padding: 6px 13px; border: 1.5px solid #ead7db; border-radius: 999px; background: #fff; font-size: .8rem; font-weight: 700; text-decoration: none; transition: all .12s ease; }
        .rq-chip i { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
        .rq-chip:hover { background: #fcf7f8; }
        .rq-chip.is-active { color: #fff !important; border-color: transparent; }

        .rq-card { background: #fff; border: 1px solid var(--rq-line); border-radius: 18px; overflow: hidden; }
        .rq-scroll { overflow-x: auto; }
        table.rq-table { width: 100%; border-collapse: collapse; font-size: .86rem; text-align: left; }
        .rq-table thead th { padding: 13px 18px; background: #fcf7f8; color: var(--rq-muted); font-size: .72rem; font-weight: 800; letter-spacing: .07em; text-transform: uppercase; white-space: nowrap; border-bottom: 1px solid var(--rq-line); }
        .rq-table tbody td { padding: 14px 18px; border-bottom: 1px solid #f8f0f1; color: #3a2a2f; vertical-align: middle; }
        .rq-table tbody tr:last-child td { border-bottom: 0; }
        .rq-table tbody tr { transition: background .12s ease; }
        .rq-table tbody tr:hover { background: #fcf7f8; }
        .rq-urgent td:first-child { box-shadow: inset 4px 0 0 #dc2626; }
        .rq-urgent { background: #fff5f5; }
        .rq-code { color: var(--rq-maroon); font-weight: 800; text-decoration: none; }
        .rq-code:hover { text-decoration: underline; }
        .rq-badge { margin-left: 8px; padding: 3px 9px; border-radius: 999px; background: #dc2626; color: #fff; font-size: .68rem; font-weight: 800; letter-spacing: .04em; }
        .rq-status { display: inline-block; padding: 4px 11px; border-radius: 999px; font-size: .74rem; font-weight: 750; white-space: nowrap; }
        .rq-muted { color: var(--rq-muted); }
        .rq-empty { padding: 48px 16px; text-align: center; color: var(--rq-muted); }
        .rq-empty strong { display: block; margin-bottom: 4px; color: #2b1a1e; font-size: 1rem; }
    </style>

    <div class="rq">
        <div class="rq-wrap">

            <div class="rq-filters">
                <div class="rq-group">
                    <span class="rq-label">Show</span>
                    <div class="rq-seg">
                        @foreach (['active' => 'Active', 'closed' => 'Closed', 'all' => 'All'] as $v => $label)
                            <a href="{{ route('counselor.queue', ['view' => $v, 'risk' => $risk]) }}"
                               class="rq-tab {{ $view === $v ? 'is-active' : '' }}">{{ $label }}</a>
                        @endforeach
                    </div>
                </div>

                <div class="rq-group">
                    <span class="rq-label">Risk</span>
                    @foreach ($riskTabs as [$val, $label, $color])
                        @php $isActive = ($risk ?: null) === $val; @endphp
                        <a href="{{ route('counselor.queue', array_filter(['view' => $view, 'risk' => $val])) }}"
                           class="rq-chip {{ $isActive ? 'is-active' : '' }}"
                           style="{{ $isActive ? 'background:' . $color . ';' : 'color:' . $color . ';' }}">
                            <i style="background: {{ $isActive ? '#fff' : $color }};"></i>{{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="rq-card">
                <div class="rq-scroll">
                    <table class="rq-table">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Submitted</th>
                                <th>Place</th>
                                <th>Risk</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($incidents as $incident)
                                @php [$sbg, $sfg] = $statusColors[$incident->status] ?? ['#f3f4f6', '#374151']; @endphp
                                <tr class="{{ $incident->assessment?->urgent_flag ? 'rq-urgent' : '' }}">
                                    <td style="white-space: nowrap;">
                                        <a href="{{ route('counselor.incidents.show', $incident) }}" class="rq-code">{{ $incident->tracking_code }}</a>
                                        @if ($incident->assessment?->urgent_flag)
                                            <span class="rq-badge">URGENT</span>
                                        @endif
                                    </td>
                                    <td class="rq-muted" style="white-space: nowrap;">{{ $incident->submitted_at->format('M d, Y g:i A') }}</td>
                                    <td>{{ $incident->location?->name }}</td>
                                    <td><x-risk-badge :level="$incident->risk_level" /></td>
                                    <td><span class="rq-status" style="background: {{ $sbg }}; color: {{ $sfg }};">{{ ucfirst(str_replace('_', ' ', $incident->status)) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="rq-empty"><strong>No reports found</strong>Try a different filter.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
