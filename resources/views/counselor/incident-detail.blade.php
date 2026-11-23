<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-brand-700 leading-tight">Report {{ $incident->tracking_code }}</h2>
    </x-slot>

    @php
        $pattern = app(\App\Services\IncidentPattern::class)->for($incident);
        $patternStyle = match ($pattern['level']) {
            'pattern' => ['#fef2f2', '#fca5a5', '#b91c1c'],
            'repeat' => ['#fffbeb', '#fcd34d', '#b45309'],
            default => ['#fcf7f8', '#f0e6e8', '#6b1a28'],
        };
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
        [$sbg, $sfg] = $statusColors[$incident->status] ?? ['#f3f4f6', '#374151'];
        $roleColors = ['victim' => ['#dbeafe', '#1e40af'], 'witness' => ['#f3e8ff', '#6b21a8'], 'aggressor' => ['#fee2e2', '#b91c1c']];
    @endphp

    <style>
        .id { --id-line: #f0e6e8; --id-muted: #7a6a6f; --id-maroon: #6b1a28; }
        .id-wrap { max-width: 80rem; margin: 0 auto; padding: 28px 16px 56px; display: grid; gap: 18px; }
        @media (min-width: 640px) { .id-wrap { padding-left: 24px; padding-right: 24px; } }
        @media (min-width: 1024px) { .id-wrap { padding-left: 32px; } .id-wrap { padding-right: 32px; } }

        .id-urgent { display: flex; gap: 14px; align-items: center; padding: 16px 18px; border-radius: 16px; border: 1px solid #fca5a5;
            background: linear-gradient(90deg, #fef2f2, #fff); box-shadow: 0 0 0 4px rgba(220,38,38,.06); }
        .id-urgent b { color: #b91c1c; }
        .id-tag { padding: 4px 10px; border-radius: 999px; background: #111827; color: #fff; font-size: .7rem; font-weight: 800; letter-spacing: .05em; }

        .id-hero { background: #fff; border: 1px solid var(--id-line); border-radius: 18px; padding: 20px 22px; display: grid; gap: 16px; }
        .id-hero-top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; }
        .id-code { margin: 0; font-size: 1.4rem; font-weight: 850; letter-spacing: -.03em; color: var(--id-maroon); }
        .id-badges { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
        .id-status { display: inline-block; padding: 5px 12px; border-radius: 999px; font-size: .76rem; font-weight: 750; }
        .id-facts { display: grid; gap: 12px; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        @media (min-width: 768px) { .id-facts { grid-template-columns: repeat(5, minmax(0, 1fr)); } }
        .id-fact { padding: 12px 14px; border-radius: 12px; background: #fcf7f8; }
        .id-fact small { display: block; color: var(--id-muted); font-size: .7rem; font-weight: 750; letter-spacing: .06em; text-transform: uppercase; }
        .id-fact span { display: block; margin-top: 3px; color: #2b1a1e; font-size: .9rem; font-weight: 700; }

        .id-cols { display: grid; gap: 18px; grid-template-columns: 1fr; align-items: start; }
        @media (min-width: 1024px) { .id-cols { grid-template-columns: minmax(0, 1.65fr) minmax(0, 1fr); } }
        .id-stack { display: grid; gap: 18px; min-width: 0; }
        .id-card { background: #fff; border: 1px solid var(--id-line); border-radius: 18px; padding: 20px; }
        .id-h { margin: 0 0 10px; font-size: .95rem; font-weight: 800; color: #2b1a1e; }
        .id-note { margin: 0 0 12px; color: #b91c1c; font-size: .76rem; line-height: 1.5; }
        .id-text { margin: 0; color: #2b1a1e; font-size: .93rem; line-height: 1.75; white-space: pre-line; }
        .id-muted { color: var(--id-muted); font-size: .84rem; }
        .id-small { margin: 4px 0 0; color: #4a3a3f; font-size: .84rem; line-height: 1.6; }

        .id-chips { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 12px; }
        .id-chip { padding: 4px 10px; border-radius: 8px; background: #dbeafe; color: #1e3a8a; font-size: .74rem; font-weight: 650; }
        .id-chip span { color: #1d4ed8; font-weight: 500; }

        .id-pattern { border-radius: 18px; border: 1px solid; padding: 18px 20px; }
        .id-pattern ul { margin: 10px 0 0; padding: 0; list-style: none; display: grid; gap: 4px; font-size: .82rem; }
        .id-pattern a { color: var(--id-maroon); font-weight: 750; }

        .id-person { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 9px 0; border-bottom: 1px solid #f8f0f1; font-size: .88rem; color: #2b1a1e; }
        .id-person:last-child { border-bottom: 0; }
        .id-role { padding: 3px 10px; border-radius: 999px; font-size: .72rem; font-weight: 750; }
        .id-file { display: flex; align-items: center; gap: 9px; padding: 10px 12px; margin-top: 8px; border: 1px solid var(--id-line); border-radius: 12px; color: var(--id-maroon); font-size: .84rem; font-weight: 700; text-decoration: none; }
        .id-file:hover { background: #fcf7f8; }

        .id-conf { display: inline-block; margin-left: 8px; padding: 3px 10px; border-radius: 999px; background: var(--id-maroon); color: #fff; font-size: .7rem; font-weight: 750; }
        .id-warn { margin: 10px 0 0; padding: 9px 12px; border-radius: 10px; background: #fef2f2; color: #b91c1c; font-size: .76rem; line-height: 1.5; }

        details.id-change { margin-top: 14px; border-top: 1px solid var(--id-line); padding-top: 12px; }
        details.id-change summary { cursor: pointer; color: var(--id-maroon); font-size: .85rem; font-weight: 800; list-style: none; }
        details.id-change summary::-webkit-details-marker { display: none; }
        details.id-change summary::after { content: " ▾"; }
        .id-form { display: grid; gap: 10px; margin-top: 12px; }
        .id-input { display: block; width: 100%; padding: 10px 12px; border: 1px solid #e6d3d7 !important; border-radius: 11px !important; background: #fff !important; font-size: .86rem; box-shadow: none !important; }
        .id-input:focus { border-color: #c27a89 !important; outline: none; box-shadow: 0 0 0 3px rgba(162,52,73,.14) !important; }
        .id-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px; border: 0; border-radius: 11px; background: var(--id-maroon); color: #fff; font-size: .86rem; font-weight: 800; text-decoration: none; cursor: pointer; transition: transform .15s ease, background .15s ease; }
        .id-btn:hover { transform: translateY(-1px); background: #8a2a3b; }
        .id-ok { margin: 0 0 12px; padding: 10px 12px; border-radius: 10px; background: #dcfce7; color: #166534; font-size: .84rem; font-weight: 650; }
        .id-history { margin-top: 12px; display: grid; gap: 6px; font-size: .78rem; color: var(--id-muted); line-height: 1.5; }
        .id-back { color: var(--id-maroon); font-size: .86rem; font-weight: 750; text-decoration: none; }
        .id-back:hover { text-decoration: underline; }
    </style>

    <div class="id">
        <div class="id-wrap">

            @if ($incident->assessment?->urgent_flag)
                <div class="id-urgent" role="alert">
                    <span class="id-tag">URGENT</span>
                    <b>Self-harm indicators found. Contact the reporter promptly.</b>
                </div>
            @endif

            {{-- Summary --}}
            <section class="id-hero">
                <div class="id-hero-top">
                    <h3 class="id-code">{{ $incident->tracking_code }}</h3>
                    <div class="id-badges">
                        <x-risk-badge :level="$incident->risk_level" size="sm" />
                        <span class="id-status" style="background: {{ $sbg }}; color: {{ $sfg }};">{{ ucfirst(str_replace('_', ' ', $incident->status)) }}</span>
                    </div>
                </div>
                <div class="id-facts">
                    <div class="id-fact"><small>Incident date</small><span>{{ $incident->incident_date->format('M d, Y') }}</span></div>
                    <div class="id-fact"><small>Time</small><span>{{ $incident->incident_time ? \Illuminate\Support\Carbon::parse($incident->incident_time)->format('g:i A') : 'Not given' }}</span></div>
                    <div class="id-fact"><small>Place</small><span>{{ $incident->location?->name ?? 'Not given' }}</span></div>
                    <div class="id-fact"><small>Happened before</small><span>{{ $incident->repeated ? 'Yes' : 'No' }}</span></div>
                    <div class="id-fact"><small>Someone hurt</small><span>{{ $incident->someone_hurt ? 'Yes' : 'No' }}</span></div>
                </div>
            </section>

            <div class="id-cols">
                {{-- MAIN COLUMN --}}
                <div class="id-stack">
                    <section class="id-card">
                        <h4 class="id-h">What happened</h4>
                        <p class="id-text">{!! $highlighted !!}</p>
                    </section>

                    <section class="id-card">
                        <h4 class="id-h">Messages with the reporter</h4>
                        <p class="id-note">Visible only to you and the reporter. Never share it with the parties involved.</p>
                        @php
                            $chatMessages = $incident->messages->map(fn ($m) => [
                                'id' => $m->id, 'body' => $m->body,
                                'mine' => $m->sender_id !== $incident->reporter_user_id,
                                'time' => $m->created_at->format('M d, g:i A'),
                            ])->values();
                        @endphp
                        <x-chat-box :poll-url="route('counselor.incidents.messages.index', $incident)"
                                    :send-url="route('counselor.incidents.messages', $incident)"
                                    other="Reporter" :messages="$chatMessages" />
                    </section>

                    <a href="{{ route('counselor.queue') }}" class="id-back">← Back to queue</a>
                </div>

                {{-- SIDEBAR --}}
                <div class="id-stack">

                    {{-- Risk --}}
                    <section class="id-card">
                        <h4 class="id-h">Risk assessment</h4>
                        <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                            <x-risk-badge :level="$incident->risk_level" size="sm" />
                            <span class="id-muted">set by {{ $incident->risk_source }}</span>
                        </div>
                        @if ($incident->assessment?->reason)
                            <p class="id-small">{{ $incident->assessment?->reason }}</p>
                        @endif

                        @if ($matched->isNotEmpty())
                            <div class="id-chips">
                                @foreach ($matched as $m)
                                    <span class="id-chip">{{ $m['word'] }} <span>({{ $m['category'] }})</span></span>
                                @endforeach
                            </div>
                        @endif

                        @if (session('status'))
                            <p class="id-ok" style="margin-top:14px;">{{ session('status') }}</p>
                        @endif

                        <details class="id-change" @if ($errors->has('new_risk') || $errors->has('reason')) open @endif>
                            <summary>Change risk level</summary>
                            <form method="POST" action="{{ route('counselor.incidents.risk', $incident) }}" class="id-form">
                                @csrf
                                <select name="new_risk" class="id-input">
                                    @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'] as $v => $label)
                                        <option value="{{ $v }}" @selected($incident->risk_level === $v)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <textarea name="reason" rows="2" required placeholder="Reason for the change (required)" class="id-input">{{ old('reason') }}</textarea>
                                <x-input-error :messages="$errors->get('new_risk')" />
                                <x-input-error :messages="$errors->get('reason')" />
                                <x-primary-button class="id-btn">Save change</x-primary-button>
                            </form>
                        </details>

                        @if ($incident->overrides->isNotEmpty())
                            <div class="id-history">
                                <strong style="color:#2b1a1e;">History</strong>
                                @foreach ($incident->overrides as $o)
                                    <span>
                                        {{ $o->created_at->format('M d, Y g:i A') }}:
                                        {{ ucfirst($o->old_risk) }} → {{ ucfirst($o->new_risk) }}
                                        by {{ $o->counselor?->name }}. "{{ $o->reason }}"
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </section>

                    {{-- Pattern check (single incident vs repeated) --}}
                    <section class="id-pattern" style="background: {{ $patternStyle[0] }}; border-color: {{ $patternStyle[1] }};">
                        <h4 class="id-h" style="margin-bottom:4px;">Pattern check</h4>
                        <p style="margin:0; color: {{ $patternStyle[2] }}; font-weight: 800; font-size: .92rem;">{{ $pattern['label'] }}</p>
                        <p class="id-muted" style="margin:2px 0 0;">
                            {{ $pattern['count'] }} {{ \Illuminate\Support\Str::plural('report', $pattern['count']) }}@if ($pattern['basis']) {{ $pattern['basis'] === 'aggressor' ? 'naming the same aggressor' : 'from the same student as the victim' }}@endif
                        </p>
                        @if ($pattern['reporter_says_repeated'] && $pattern['count'] === 1)
                            <p class="id-small">The reporter says this has happened before, but no earlier reports are on file.</p>
                        @endif
                        @if ($pattern['related']->isNotEmpty())
                            <ul>
                                @foreach ($pattern['related'] as $r)
                                    <li>
                                        <a href="{{ route('counselor.incidents.show', $r->id) }}">{{ $r->tracking_code }}</a>
                                        <span class="id-muted">· {{ $r->incident_date->format('M d, Y') }} · {{ ucfirst(str_replace('_', ' ', $r->status)) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                        <p class="id-muted" style="margin:12px 0 0; font-size:.72rem; line-height:1.5;">A guide only. {{ $pattern['threshold'] }} or more reports is flagged as a possible pattern. Names are matched as typed, so please verify the related reports. This does not change the severity level, and the counselor decides.</p>
                    </section>

                    {{-- Reporter --}}
                    <section class="id-card">
                        <h4 class="id-h">Reporter</h4>
                        <p style="margin:0; color:#2b1a1e; font-weight:700;">
                            {{ $incident->reporter?->name }}
                            @if ($incident->report_mode === 'confidential')
                                <span class="id-conf">Confidential</span>
                            @endif
                        </p>
                        @if ($incident->reporter_role)
                            <p class="id-small"><strong>Reporting as:</strong> {{ ucfirst($incident->reporter_role) }}</p>
                        @endif
                        @if ($incident->report_mode === 'confidential')
                            <p class="id-warn">Do not disclose the reporter's identity to the parties involved.</p>
                        @endif
                    </section>

                    {{-- Parties --}}
                    <section class="id-card">
                        <h4 class="id-h">People involved</h4>
                        @forelse ($incident->parties as $party)
                            @php [$rbg, $rfg] = $roleColors[$party->role] ?? ['#f3f4f6', '#374151']; @endphp
                            <div class="id-person">
                                <span>{{ $party->name_text }}</span>
                                <span class="id-role" style="background: {{ $rbg }}; color: {{ $rfg }};">{{ ucfirst($party->role) }}</span>
                            </div>
                        @empty
                            <p class="id-muted" style="margin:0;">None listed.</p>
                        @endforelse
                    </section>

                    {{-- Evidence --}}
                    <section class="id-card">
                        <h4 class="id-h">Evidence</h4>
                        @forelse ($incident->attachments as $file)
                            <a href="{{ route('counselor.incidents.attachment', [$incident, $file]) }}" target="_blank" class="id-file">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3h7l5 5v13H7V3Z M14 3v5h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                {{ $file->original_name }}
                            </a>
                        @empty
                            <p class="id-muted" style="margin:0;">No files attached.</p>
                        @endforelse
                    </section>

                    {{-- Case --}}
                    <section class="id-card">
                        <h4 class="id-h">Case</h4>
                        @if ($incident->caseFile)
                            <p class="id-muted" style="margin:0 0 12px;">
                                Case opened {{ $incident->caseFile->opened_at->format('M d, Y') }}
                                @if ($incident->caseFile->closed_at) (closed) @endif
                            </p>
                            <a href="{{ route('counselor.cases.show', $incident->caseFile) }}" class="id-btn">Go to case workspace</a>
                        @else
                            <p class="id-muted" style="margin:0 0 12px;">No case has been opened for this report yet.</p>
                            <form method="POST" action="{{ route('counselor.incidents.case.open', $incident) }}">
                                @csrf
                                <x-primary-button class="id-btn">Open Case</x-primary-button>
                            </form>
                        @endif
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
