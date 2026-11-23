<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-brand-700 leading-tight">Guidance Dashboard</h2>
    </x-slot>

    @php
        $totalRisk = max(1, ($stats['low'] ?? 0) + ($stats['medium'] ?? 0) + ($stats['high'] ?? 0));
        $hour = (int) now()->format('G');
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
        $kpis = [
            ['label' => 'New reports', 'value' => $stats['new'], 'color' => '#6b1a28', 'bg' => '#fbeff1', 'hint' => 'Waiting for review',
             'icon' => 'M12 4v16m8-8H4'],
            ['label' => 'Low', 'value' => $stats['low'], 'color' => '#a16207', 'bg' => '#fef9c3', 'hint' => round($stats['low'] / $totalRisk * 100) . '% of reports',
             'icon' => 'M5 12h14'],
            ['label' => 'Medium', 'value' => $stats['medium'], 'color' => '#c2410c', 'bg' => '#ffedd5', 'hint' => round($stats['medium'] / $totalRisk * 100) . '% of reports',
             'icon' => 'M12 8v5m0 3h.01'],
            ['label' => 'High', 'value' => $stats['high'], 'color' => '#b91c1c', 'bg' => '#fee2e2', 'hint' => round($stats['high'] / $totalRisk * 100) . '% of reports',
             'icon' => 'M12 3 3 20h18L12 3Zm0 7v4m0 3h.01'],
            ['label' => 'Open cases', 'value' => $stats['open_cases'], 'color' => '#6b1a28', 'bg' => '#fbeff1', 'hint' => 'Being handled',
             'icon' => 'M4 7h16M4 12h16M4 17h10'],
        ];
    @endphp

    <style>
        .dx { --dx-line: #f0e6e8; --dx-muted: #7a6a6f; --dx-maroon: #6b1a28; }
        .dx-wrap { max-width: 80rem; margin: 0 auto; padding: 28px 16px 48px; display: grid; gap: 20px; }
        @media (min-width: 640px) { .dx-wrap { padding-left: 24px; padding-right: 24px; } }
        @media (min-width: 1024px) { .dx-wrap { padding-left: 32px; padding-right: 32px; } }

        .dx-hero {
            position: relative; overflow: hidden; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
            gap: 16px; padding: 26px 28px; border-radius: 20px; color: #fff;
            background: linear-gradient(135deg, #6b1a28 0%, #5c1522 55%, #8a2a3b 100%);
            box-shadow: 0 14px 34px rgba(107,26,40,.18);
        }
        .dx-hero::after { content: ""; position: absolute; right: -90px; top: -110px; width: 320px; height: 320px; border-radius: 50%;
            border: 1px solid rgba(255,255,255,.12); box-shadow: 0 0 0 34px rgba(255,255,255,.03), 0 0 0 76px rgba(255,255,255,.02); pointer-events: none; }
        .dx-hero h3 { margin: 0; font-size: 1.55rem; font-weight: 800; letter-spacing: -.03em; }
        .dx-hero p { margin: 6px 0 0; color: #f0d3d9; font-size: .9rem; }
        .dx-btn { position: relative; z-index: 1; display: inline-flex; align-items: center; gap: 8px; padding: 11px 18px; border-radius: 12px;
            background: #fff; color: var(--dx-maroon); font-weight: 750; font-size: .86rem; text-decoration: none;
            transition: transform .15s ease, box-shadow .15s ease; }
        .dx-btn:hover { transform: translateY(-1px); box-shadow: 0 8px 18px rgba(0,0,0,.18); }

        .dx-urgent { display: flex; gap: 14px; align-items: flex-start; padding: 16px 18px; border-radius: 16px;
            border: 1px solid #fca5a5; background: linear-gradient(90deg, #fef2f2, #fff); box-shadow: 0 0 0 4px rgba(220,38,38,.06); }
        .dx-urgent-icon { flex: 0 0 38px; width: 38px; height: 38px; border-radius: 12px; display: grid; place-items: center; background: #dc2626; color: #fff;
            animation: dx-pulse 1.8s ease-in-out infinite; }
        @keyframes dx-pulse { 0%,100% { box-shadow: 0 0 0 0 rgba(220,38,38,.45); } 50% { box-shadow: 0 0 0 9px rgba(220,38,38,0); } }
        .dx-urgent strong { color: #b91c1c; }
        .dx-urgent ul { margin: 6px 0 0; padding: 0; list-style: none; font-size: .85rem; color: #7f1d1d; display: grid; gap: 3px; }
        .dx-urgent a { color: #b91c1c; font-weight: 700; text-decoration: underline; }

        .dx-kpis { display: grid; gap: 14px; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        @media (min-width: 768px) { .dx-kpis { grid-template-columns: repeat(5, minmax(0, 1fr)); } }
        .dx-kpi { background: #fff; border: 1px solid var(--dx-line); border-radius: 16px; padding: 16px 16px 14px;
            transition: transform .15s ease, box-shadow .15s ease; }
        .dx-kpi:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(107,26,40,.08); }
        .dx-kpi:last-child { grid-column: span 2; }
        @media (min-width: 768px) { .dx-kpi:last-child { grid-column: auto; } }
        .dx-kpi-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
        .dx-kpi-label { color: var(--dx-muted); font-size: .8rem; font-weight: 650; }
        .dx-kpi-icon { width: 32px; height: 32px; border-radius: 10px; display: grid; place-items: center; }
        .dx-kpi-value { margin-top: 10px; font-size: 2rem; font-weight: 850; letter-spacing: -.04em; line-height: 1; }
        .dx-kpi-hint { margin-top: 6px; color: var(--dx-muted); font-size: .74rem; }

        .dx-charts { display: grid; gap: 14px; grid-template-columns: 1fr; }
        @media (min-width: 768px) { .dx-charts { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        .dx-card { background: #fff; border: 1px solid var(--dx-line); border-radius: 18px; padding: 18px; }
        .dx-card-title { margin: 0 0 12px; font-size: .88rem; font-weight: 750; color: #2b1a1e; }
        .dx-chart-box { position: relative; height: 230px; }

        .dx-list-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 8px; }
        .dx-list-head h3 { margin: 0; font-size: 1rem; font-weight: 800; color: #2b1a1e; }
        .dx-link { color: var(--dx-maroon); font-size: .83rem; font-weight: 750; text-decoration: none; }
        .dx-link:hover { text-decoration: underline; }
        .dx-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 12px 8px; border-bottom: 1px solid #f8f0f1;
            border-radius: 10px; transition: background .12s ease; }
        .dx-row:last-child { border-bottom: 0; }
        .dx-row:hover { background: #fcf7f8; }
        .dx-row-main { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .dx-avatar { flex: 0 0 38px; width: 38px; height: 38px; border-radius: 12px; display: grid; place-items: center; background: #fbeff1; color: var(--dx-maroon); }
        .dx-code { color: var(--dx-maroon); font-weight: 750; font-size: .88rem; text-decoration: none; }
        .dx-code:hover { text-decoration: underline; }
        .dx-sub { color: var(--dx-muted); font-size: .76rem; margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .dx-row-side { display: flex; align-items: center; gap: 12px; flex: 0 0 auto; }
        .dx-when { color: var(--dx-muted); font-size: .76rem; display: none; }
        @media (min-width: 640px) { .dx-when { display: inline; } }
        .dx-empty { padding: 28px 8px; text-align: center; color: var(--dx-muted); font-size: .9rem; }
        @media (prefers-reduced-motion: reduce) { .dx-urgent-icon { animation: none; } .dx-kpi, .dx-btn { transition: none; } }
    </style>

    <div class="dx">
        <div class="dx-wrap">

            {{-- Welcome --}}
            <section class="dx-hero">
                <div style="position:relative; z-index:1;">
                    <h3>{{ $greeting }}, {{ \Illuminate\Support\Str::of(auth()->user()->name)->before(' ') }}</h3>
                    <p>{{ now()->format('l, F j, Y') }} · {{ $stats['new'] }} new {{ \Illuminate\Support\Str::plural('report', $stats['new']) }} to review</p>
                </div>
                <a href="{{ route('counselor.queue') }}" class="dx-btn">
                    Open review queue
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </section>

            {{-- Urgent banner --}}
            @if ($urgent->isNotEmpty())
                <section class="dx-urgent" role="alert">
                    <div class="dx-urgent-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 3 3 20h18L12 3Zm0 7v4m0 3h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    <div>
                        <strong>URGENT: self-harm indicators in {{ $urgent->count() }} report(s)</strong>
                        <ul>
                            @foreach ($urgent as $incident)
                                <li>
                                    <a href="{{ route('counselor.incidents.show', $incident) }}">{{ $incident->tracking_code }}</a>,
                                    submitted {{ $incident->submitted_at->diffForHumans() }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </section>
            @endif

            {{-- Stats --}}
            <section class="dx-kpis" aria-label="Summary">
                @foreach ($kpis as $k)
                    <div class="dx-kpi">
                        <div class="dx-kpi-top">
                            <span class="dx-kpi-label">{{ $k['label'] }}</span>
                            <span class="dx-kpi-icon" style="background: {{ $k['bg'] }}; color: {{ $k['color'] }};">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="{{ $k['icon'] }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                        </div>
                        <div class="dx-kpi-value" style="color: {{ $k['color'] }};">{{ $k['value'] }}</div>
                        <div class="dx-kpi-hint">{{ $k['hint'] }}</div>
                    </div>
                @endforeach
            </section>

            {{-- Charts --}}
            <section class="dx-charts" aria-label="Charts">
                <div class="dx-card">
                    <p class="dx-card-title">Reports per month</p>
                    <div class="dx-chart-box"><canvas id="monthlyChart"></canvas></div>
                </div>
                <div class="dx-card">
                    <p class="dx-card-title">Top locations</p>
                    <div class="dx-chart-box"><canvas id="locationChart"></canvas></div>
                </div>
                <div class="dx-card">
                    <p class="dx-card-title">Risk split</p>
                    <div class="dx-chart-box"><canvas id="riskChart"></canvas></div>
                </div>
            </section>

            {{-- Recent Reports --}}
            <section class="dx-card" style="padding: 20px;">
                <div class="dx-list-head">
                    <h3>Recent reports</h3>
                    <a href="{{ route('counselor.queue') }}" class="dx-link">Open review queue →</a>
                </div>

                @forelse ($recent as $incident)
                    <div class="dx-row">
                        <div class="dx-row-main">
                            <span class="dx-avatar" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M7 3h7l5 5v13H7V3Z M14 3v5h5 M10 13h6 M10 17h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <div style="min-width:0;">
                                <a href="{{ route('counselor.incidents.show', $incident) }}" class="dx-code">{{ $incident->tracking_code }}</a>
                                <div class="dx-sub">{{ $incident->location?->name ?? 'No place given' }}</div>
                            </div>
                        </div>
                        <div class="dx-row-side">
                            <span class="dx-when">{{ $incident->submitted_at?->diffForHumans() }}</span>
                            <x-risk-badge :level="$incident->risk_level" :urgent="(bool) $incident->assessment?->urgent_flag" />
                        </div>
                    </div>
                @empty
                    <p class="dx-empty">No reports yet.</p>
                @endforelse
            </section>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const c = @json($charts);
        const grid = { color: '#f3e9eb', drawBorder: false };
        const tick = { color: '#7a6a6f', font: { size: 11 } };
        Chart.defaults.font.family = 'Inter, ui-sans-serif, system-ui, sans-serif';

        new Chart(document.getElementById('monthlyChart'), {
            type: 'bar',
            data: { labels: c.monthly.labels, datasets: [{ label: 'Reports', data: c.monthly.data, backgroundColor: '#6b1a28', borderRadius: 8, borderSkipped: false, maxBarThickness: 28 }] },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, grid, ticks: { ...tick, precision: 0 }, border: { display: false } }, x: { grid: { display: false }, ticks: tick, border: { display: false } } }
            }
        });
        new Chart(document.getElementById('locationChart'), {
            type: 'bar',
            data: { labels: c.locations.labels, datasets: [{ label: 'Reports', data: c.locations.data, backgroundColor: '#a23449', borderRadius: 8, borderSkipped: false, maxBarThickness: 20 }] },
            options: {
                indexAxis: 'y', maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true, grid, ticks: { ...tick, precision: 0 }, border: { display: false } }, y: { grid: { display: false }, ticks: tick, border: { display: false } } }
            }
        });
        new Chart(document.getElementById('riskChart'), {
            type: 'doughnut',
            data: { labels: ['Low', 'Medium', 'High'], datasets: [{ data: c.risk, backgroundColor: ['#facc15', '#f97316', '#dc2626'], borderColor: '#fff', borderWidth: 3, hoverOffset: 6 }] },
            options: {
                maintainAspectRatio: false, cutout: '68%',
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, color: '#2b1a1e', padding: 14 } } }
            }
        });
    });
    </script>
</x-app-layout>
