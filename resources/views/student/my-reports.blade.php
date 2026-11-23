<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-brand-700 leading-tight">My Reports</h2>
    </x-slot>

    @php
        $statusStyle = [
            'Received' => ['#fef3c7', '#92400e'],
            'Being Reviewed' => ['#e0e7ff', '#3730a3'],
            'In Progress' => ['#ffedd5', '#9a3412'],
            'Resolved' => ['#dcfce7', '#166534'],
        ];
        $unreadTotal = $incidents->sum('unread_messages');
    @endphp

    <style>
        .mr { --mr-line: #f0e6e8; --mr-muted: #7a6a6f; --mr-maroon: #6b1a28; }
        .mr-wrap { max-width: 56rem; margin: 0 auto; padding: 28px 16px 56px; display: grid; gap: 16px; }
        @media (min-width: 640px) { .mr-wrap { padding-left: 24px; padding-right: 24px; } }
        .mr-top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; }
        .mr-count { color: var(--mr-muted); font-size: .88rem; }
        .mr-count strong { color: #2b1a1e; }
        .mr-actions { display: flex; flex-wrap: wrap; gap: 8px; }
        .mr-btn { display: inline-flex; align-items: center; gap: 7px; padding: 10px 16px; border-radius: 11px; font-size: .84rem; font-weight: 750; text-decoration: none; transition: transform .15s ease; }
        .mr-btn:hover { transform: translateY(-1px); }
        .mr-btn-primary { background: var(--mr-maroon); color: #fff; box-shadow: 0 8px 16px rgba(107,26,40,.18); }
        .mr-btn-ghost { background: #fff; color: var(--mr-maroon); border: 1px solid #e6d3d7; }
        .mr-card { background: #fff; border: 1px solid var(--mr-line); border-radius: 18px; padding: 8px; }
        .mr-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 12px; border-bottom: 1px solid #f8f0f1; border-radius: 12px; text-decoration: none; color: inherit; transition: background .12s ease; }
        .mr-row:last-child { border-bottom: 0; }
        .mr-row:hover { background: #fcf7f8; }
        .mr-main { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .mr-ico { flex: 0 0 40px; width: 40px; height: 40px; border-radius: 12px; display: grid; place-items: center; background: #fbeff1; color: var(--mr-maroon); }
        .mr-code { color: var(--mr-maroon); font-weight: 800; font-size: .92rem; }
        .mr-sub { margin-top: 2px; color: var(--mr-muted); font-size: .78rem; }
        .mr-side { display: flex; align-items: center; gap: 10px; flex: 0 0 auto; }
        .mr-pill { display: inline-block; padding: 4px 10px; border-radius: 999px; background: #dc2626; color: #fff; font-size: .72rem; font-weight: 750; }
        .mr-status { display: inline-block; padding: 5px 12px; border-radius: 999px; font-size: .76rem; font-weight: 750; white-space: nowrap; }
        .mr-empty { padding: 44px 16px; text-align: center; color: var(--mr-muted); }
        .mr-empty h4 { margin: 0 0 6px; color: #2b1a1e; font-size: 1.05rem; font-weight: 800; }
        .mr-empty p { margin: 0 0 18px; font-size: .88rem; }
        @media (max-width: 520px) { .mr-ico { display: none; } .mr-side { flex-direction: column; align-items: flex-end; gap: 6px; } }
    </style>

    <div class="mr">
        <div class="mr-wrap">
            <div class="mr-top">
                <p class="mr-count">
                    <strong>{{ $incidents->count() }}</strong> {{ \Illuminate\Support\Str::plural('report', $incidents->count()) }}
                    @if ($unreadTotal > 0)
                        · <strong style="color:#b91c1c;">{{ $unreadTotal }} new {{ \Illuminate\Support\Str::plural('message', $unreadTotal) }}</strong>
                    @endif
                </p>
                <div class="mr-actions">
                    <a href="{{ route('student.report.create') }}" class="mr-btn mr-btn-primary">+ New report</a>
                </div>
            </div>

            <div class="mr-card">
                @forelse ($incidents as $incident)
                    @php $label = $incident->studentStatus(); [$bg, $fg] = $statusStyle[$label] ?? ['#f3f4f6', '#374151']; @endphp
                    <a href="{{ route('student.reports.show', $incident) }}" class="mr-row">
                        <div class="mr-main">
                            <span class="mr-ico" aria-hidden="true">
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none"><path d="M7 3h7l5 5v13H7V3Z M14 3v5h5 M10 13h6 M10 17h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <div>
                                <div class="mr-code">{{ $incident->tracking_code }}</div>
                                <div class="mr-sub">Submitted {{ $incident->submitted_at->format('M d, Y') }}</div>
                            </div>
                        </div>
                        <div class="mr-side">
                            @if ($incident->unread_messages > 0)
                                <span class="mr-pill">New message</span>
                            @endif
                            <span class="mr-status" style="background: {{ $bg }}; color: {{ $fg }};">{{ $label }}</span>
                        </div>
                    </a>
                @empty
                    <div class="mr-empty">
                        <h4>No reports yet</h4>
                        <p>When you send a report, you can follow its progress here.</p>
                        <a href="{{ route('student.report.create') }}" class="mr-btn mr-btn-primary">Report an incident</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
