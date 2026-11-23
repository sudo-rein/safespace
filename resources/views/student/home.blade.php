<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-brand-700 leading-tight">Student Home</h2>
    </x-slot>

    @php
        $first = \Illuminate\Support\Str::of(auth()->user()->name)->before(' ');
        $statusStyle = [
            'Received' => ['#fef3c7', '#92400e'],
            'Being Reviewed' => ['#e0e7ff', '#3730a3'],
            'In Progress' => ['#ffedd5', '#9a3412'],
            'Resolved' => ['#dcfce7', '#166534'],
        ];
    @endphp

    <style>
        .sx { --sx-line: #f0e6e8; --sx-muted: #7a6a6f; --sx-maroon: #6b1a28; }
        .sx-wrap { max-width: 64rem; margin: 0 auto; padding: 28px 16px 56px; display: grid; gap: 20px; }
        @media (min-width: 640px) { .sx-wrap { padding-left: 24px; padding-right: 24px; } }

        .sx-hero { position: relative; overflow: hidden; border-radius: 22px; padding: clamp(24px, 4vw, 40px); color: #fff;
            background: linear-gradient(135deg, #6b1a28 0%, #5c1522 55%, #8a2a3b 100%); box-shadow: 0 16px 36px rgba(107,26,40,.18); }
        .sx-hero::before, .sx-hero::after { content: ""; position: absolute; border-radius: 50%; border: 1px solid rgba(255,255,255,.11); pointer-events: none; }
        .sx-hero::before { width: 340px; height: 340px; right: -110px; top: -140px; box-shadow: 0 0 0 36px rgba(255,255,255,.03), 0 0 0 80px rgba(255,255,255,.02); }
        .sx-hero::after { width: 220px; height: 220px; left: -90px; bottom: -120px; }
        .sx-eyebrow { position: relative; display: inline-flex; align-items: center; gap: 8px; padding: 6px 12px; border-radius: 999px;
            background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.14); color: #f0d3d9; font-size: .74rem; font-weight: 700; letter-spacing: .03em; }
        .sx-dot { width: 7px; height: 7px; border-radius: 50%; background: #a2ecd0; box-shadow: 0 0 0 4px rgba(162,236,208,.15); }
        .sx-hero h3 { position: relative; margin: 16px 0 8px; font-size: clamp(1.7rem, 4vw, 2.4rem); font-weight: 850; letter-spacing: -.04em; line-height: 1.1; }
        .sx-hero h3 span { color: #f2cf8a; }
        .sx-hero p { position: relative; margin: 0; max-width: 34rem; color: #f0d3d9; font-size: .92rem; line-height: 1.7; }
        .sx-actions { position: relative; display: flex; flex-wrap: wrap; gap: 12px; margin-top: 24px; }
        .sx-btn { display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; border-radius: 12px; font-size: .88rem; font-weight: 750; text-decoration: none;
            transition: transform .15s ease, box-shadow .15s ease, background .15s ease; }
        .sx-btn:hover { transform: translateY(-1px); }
        .sx-btn-primary { background: #fff; color: var(--sx-maroon); box-shadow: 0 8px 18px rgba(0,0,0,.14); }
        .sx-btn-ghost { color: #fff; border: 1px solid rgba(255,255,255,.4); }
        .sx-btn-ghost:hover { background: rgba(255,255,255,.1); }

        .sx-grid { display: grid; gap: 14px; grid-template-columns: 1fr; }
        @media (min-width: 720px) { .sx-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        .sx-card { background: #fff; border: 1px solid var(--sx-line); border-radius: 18px; padding: 20px; }
        .sx-feature { transition: transform .15s ease, box-shadow .15s ease; }
        .sx-feature:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(107,26,40,.08); }
        .sx-icon { width: 40px; height: 40px; border-radius: 12px; display: grid; place-items: center; background: #fbeff1; color: var(--sx-maroon); }
        .sx-feature h4 { margin: 14px 0 4px; font-size: .96rem; font-weight: 800; color: #2b1a1e; }
        .sx-feature p { margin: 0; color: var(--sx-muted); font-size: .84rem; line-height: 1.6; }

        .sx-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 6px; }
        .sx-head h3 { margin: 0; font-size: 1.02rem; font-weight: 800; color: #2b1a1e; }
        .sx-link { color: var(--sx-maroon); font-size: .84rem; font-weight: 750; text-decoration: none; }
        .sx-link:hover { text-decoration: underline; }
        .sx-pill { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px; background: #dc2626; color: #fff; font-size: .72rem; font-weight: 750; }
        .sx-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 13px 8px; border-bottom: 1px solid #f8f0f1; border-radius: 10px; text-decoration: none; color: inherit; transition: background .12s ease; }
        .sx-row:last-child { border-bottom: 0; }
        .sx-row:hover { background: #fcf7f8; }
        .sx-code { color: var(--sx-maroon); font-weight: 750; font-size: .9rem; }
        .sx-sub { margin-top: 2px; color: var(--sx-muted); font-size: .76rem; }
        .sx-status { display: inline-block; padding: 4px 11px; border-radius: 999px; font-size: .74rem; font-weight: 750; white-space: nowrap; }
        .sx-empty { padding: 26px 8px; text-align: center; color: var(--sx-muted); font-size: .9rem; }
        .sx-safe { display: flex; gap: 14px; align-items: flex-start; padding: 18px 20px; border-radius: 18px; background: #fff8e8; border: 1px solid #f0d9a8; color: #5b4620; font-size: .86rem; line-height: 1.65; }
        .sx-safe strong { color: #4a3510; }
        @media (prefers-reduced-motion: reduce) { .sx-btn, .sx-feature { transition: none; } }
    </style>

    <div class="sx">
        <div class="sx-wrap">

            {{-- Welcome --}}
            <section class="sx-hero">
                <span class="sx-eyebrow"><span class="sx-dot"></span> A little space to be heard</span>
                <h3>Hi, {{ $first }}. <span>Your voice matters.</span></h3>
                <p>If something is bothering you at school, you can report it here. You can choose to keep your name confidential, and you can tell us whether it happened to you or to someone else.</p>
                <div class="sx-actions">
                    <a href="{{ route('student.report.create') }}" class="sx-btn sx-btn-primary">
                        Report an incident
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <a href="{{ route('student.reports.index') }}" class="sx-btn sx-btn-ghost">
                        My reports
                        @if ($unreadMessages > 0)
                            <span class="sx-pill">{{ $unreadMessages }} new {{ \Illuminate\Support\Str::plural('message', $unreadMessages) }}</span>
                        @endif
                    </a>
                </div>
            </section>

            {{-- Feature cards --}}
            <section class="sx-grid" aria-label="How SafeSpace helps">
                <div class="sx-card sx-feature">
                    <div class="sx-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><rect x="5" y="10" width="14" height="11" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M8 10V7a4 4 0 1 1 8 0v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </div>
                    <h4>Confidential</h4>
                    <p>Only the guidance counselor can see your name if you choose Confidential.</p>
                </div>
                <div class="sx-card sx-feature">
                    <div class="sx-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M4 12h4l2-6 4 12 2-6h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    <h4>Track your report</h4>
                    <p>See the status in My Reports and message the counselor about it.</p>
                </div>
                <div class="sx-card sx-feature">
                    <div class="sx-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M5 5h14v10H9l-4 4V5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 9h6M9 12h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </div>
                    <h4>Ask SafeBot</h4>
                    <p>Use the chat button at the bottom right. SafeBot is an AI helper that answers in English or Filipino.</p>
                </div>
            </section>

            {{-- Recent reports --}}
            <section class="sx-card">
                <div class="sx-head">
                    <h3>Your recent reports</h3>
                    @if ($totalReports > 0)
                        <a href="{{ route('student.reports.index') }}" class="sx-link">See all {{ $totalReports }} →</a>
                    @endif
                </div>

                @forelse ($recent as $incident)
                    @php $label = $incident->studentStatus(); [$bg, $fg] = $statusStyle[$label] ?? ['#f3f4f6', '#374151']; @endphp
                    <a href="{{ route('student.reports.show', $incident) }}" class="sx-row">
                        <div>
                            <div class="sx-code">{{ $incident->tracking_code }}</div>
                            <div class="sx-sub">
                                {{ $incident->location?->name ?? 'No place given' }} · {{ $incident->submitted_at?->diffForHumans() }}
                            </div>
                        </div>
                        <div style="display:flex; align-items:center; gap:10px;">
                            @if ($incident->unread_messages > 0)
                                <span class="sx-pill">{{ $incident->unread_messages }} new</span>
                            @endif
                            <span class="sx-status" style="background: {{ $bg }}; color: {{ $fg }};">{{ $label }}</span>
                        </div>
                    </a>
                @empty
                    <p class="sx-empty">You have not sent any reports yet. When you do, you can follow them here.</p>
                @endforelse
            </section>

            {{-- Safety note --}}
            <section class="sx-safe" role="note">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true" style="flex:0 0 auto; margin-top:2px; color:#b07a12;"><path d="M12 3 19 6v5c0 4.4-2.8 7.6-7 9.5C7.8 18.6 5 15.4 5 11V6l7-3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M12 8v4m0 3h.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                <div><strong>If you are in danger right now,</strong> tell a teacher, the guidance counselor, or a trusted adult, or call emergency services. SafeSpace reports are reviewed by the counselor and are not an emergency line.</div>
            </section>
        </div>
    </div>
</x-app-layout>
