<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-brand-700 leading-tight">Case {{ $case->incident->tracking_code }}</h2>
    </x-slot>

    @php
        $closed = $case->closed_at !== null;
        $statusColors = [
            'case_opened' => ['#ffedd5', '#9a3412'],
            'intervention' => ['#ffedd5', '#9a3412'],
            'monitoring' => ['#cffafe', '#155e75'],
            'resolved' => ['#dcfce7', '#166534'],
            'closed' => ['#e5e7eb', '#374151'],
        ];
        [$sbg, $sfg] = $statusColors[$case->incident->status] ?? ['#f3f4f6', '#374151'];
    @endphp

    <style>
        .cw { --cw-line: #f0e6e8; --cw-muted: #7a6a6f; --cw-maroon: #6b1a28; }
        .cw-wrap { max-width: 80rem; margin: 0 auto; padding: 28px 16px 56px; display: grid; gap: 18px; }
        @media (min-width: 640px) { .cw-wrap { padding-left: 24px; padding-right: 24px; } }
        @media (min-width: 1024px) { .cw-wrap { padding-left: 32px; padding-right: 32px; } }

        .cw-alert { padding: 12px 16px; border-radius: 14px; font-size: .86rem; font-weight: 650; }
        .cw-ok { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .cw-err { background: #fef2f2; color: #991b1b; border: 1px solid #fca5a5; display: grid; gap: 3px; }

        .cw-hero { background: #fff; border: 1px solid var(--cw-line); border-radius: 18px; padding: 20px 22px; display: grid; gap: 16px; }
        .cw-hero-top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; }
        .cw-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
        .cw-status { display: inline-block; padding: 5px 12px; border-radius: 999px; font-size: .78rem; font-weight: 750; }
        .cw-muted { color: var(--cw-muted); font-size: .84rem; }
        .cw-links { display: flex; flex-wrap: wrap; gap: 8px; }
        .cw-link { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border: 1px solid #e6d3d7; border-radius: 10px; background: #fff; color: var(--cw-maroon); font-size: .82rem; font-weight: 750; text-decoration: none; }
        .cw-link:hover { background: #fcf7f8; }
        .cw-lock { padding: 10px 14px; border-radius: 12px; background: #f3f4f6; color: #4b5563; font-size: .84rem; }

        .cw-cols { display: grid; gap: 18px; grid-template-columns: 1fr; align-items: start; }
        @media (min-width: 1024px) { .cw-cols { grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr); } }
        .cw-stack { display: grid; gap: 18px; min-width: 0; }
        .cw-card { background: #fff; border: 1px solid var(--cw-line); border-radius: 18px; padding: 20px; }
        .cw-h { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin: 0 0 4px; font-size: .98rem; font-weight: 800; color: #2b1a1e; }
        .cw-h small { color: var(--cw-muted); font-size: .72rem; font-weight: 650; }
        .cw-warn { margin: 6px 0 14px; color: #b91c1c; font-size: .76rem; }

        .cw-form { display: grid; gap: 10px; margin: 12px 0 16px; padding: 14px; border-radius: 14px; background: #fcf7f8; }
        .cw-row3 { display: grid; gap: 10px; grid-template-columns: 1fr; }
        @media (min-width: 640px) { .cw-row3 { grid-template-columns: repeat(3, minmax(0, 1fr)); } .cw-span2 { grid-column: span 2; } }
        .cw-input { display: block; width: 100%; padding: 10px 12px; border: 1px solid #e6d3d7 !important; border-radius: 11px !important; background: #fff !important; font-size: .86rem; box-shadow: none !important; }
        .cw-input:focus { border-color: #c27a89 !important; outline: none; box-shadow: 0 0 0 3px rgba(162,52,73,.14) !important; }
        .cw-btn { display: inline-flex; align-items: center; justify-content: center; padding: 10px 18px; border: 0; border-radius: 11px; background: var(--cw-maroon); color: #fff; font-size: .84rem; font-weight: 800; cursor: pointer; transition: transform .15s ease, background .15s ease; }
        .cw-btn:hover { transform: translateY(-1px); background: #8a2a3b; }
        .cw-inline { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }

        .cw-tl { position: relative; margin: 8px 0 0; padding: 0 0 0 20px; list-style: none; }
        .cw-tl::before { content: ""; position: absolute; left: 5px; top: 6px; bottom: 6px; width: 2px; background: #f0e1e4; }
        .cw-item { position: relative; padding: 0 0 16px; }
        .cw-item:last-child { padding-bottom: 0; }
        .cw-item::before { content: ""; position: absolute; left: -20px; top: 5px; width: 12px; height: 12px; border-radius: 50%; background: #fff; border: 3px solid var(--cw-maroon); }
        .cw-item.is-done::before { border-color: #16a34a; }
        .cw-item.is-late::before { border-color: #dc2626; }
        .cw-when { color: var(--cw-muted); font-size: .74rem; }
        .cw-body { margin: 3px 0 0; color: #2b1a1e; font-size: .88rem; line-height: 1.65; white-space: pre-line; }
        .cw-type { color: #2b1a1e; font-size: .9rem; font-weight: 800; }
        .cw-tag { display: inline-block; margin-left: 8px; padding: 2px 9px; border-radius: 999px; font-size: .68rem; font-weight: 800; }
        .cw-late { background: #fee2e2; color: #b91c1c; }
        .cw-donetag { background: #dcfce7; color: #166534; }
        .cw-link-btn { margin-top: 4px; padding: 0; border: 0; background: none; color: var(--cw-maroon); font-size: .78rem; font-weight: 800; text-decoration: underline; cursor: pointer; }
        .cw-empty { margin: 8px 0 0; color: var(--cw-muted); font-size: .86rem; }
    </style>

    <div class="cw">
        <div class="cw-wrap">

            @if (session('status'))
                <div class="cw-alert cw-ok">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="cw-alert cw-err">
                    @foreach ($errors->all() as $error)
                        <span>{{ $error }}</span>
                    @endforeach
                </div>
            @endif

            {{-- Summary + status --}}
            <section class="cw-hero">
                <div class="cw-hero-top">
                    <div class="cw-meta">
                        <span class="cw-status" style="background: {{ $sbg }}; color: {{ $sfg }};">{{ ucfirst(str_replace('_', ' ', $case->incident->status)) }}</span>
                        <x-risk-badge :level="$case->incident->risk_level" size="sm" />
                        <span class="cw-muted">Opened {{ $case->opened_at->format('M d, Y') }}</span>
                        @if ($closed)
                            <span class="cw-muted">· Closed {{ $case->closed_at->format('M d, Y') }}</span>
                        @endif
                    </div>
                    <div class="cw-links">
                        <a href="{{ route('counselor.incidents.show', $case->incident) }}" class="cw-link">View report</a>
                        <a href="{{ route('counselor.cases.pdf', $case) }}" class="cw-link">Download PDF</a>
                    </div>
                </div>

                @unless ($closed)
                    <form method="POST" action="{{ route('counselor.cases.status', $case) }}" class="cw-inline">
                        @csrf
                        <label class="cw-muted" for="case-status" style="font-weight:700;">Case status</label>
                        <select id="case-status" name="status" class="cw-input" style="width:auto; min-width:11rem;">
                            @foreach (['case_opened' => 'Case Opened', 'intervention' => 'Intervention', 'monitoring' => 'Monitoring', 'resolved' => 'Resolved'] as $value => $label)
                                <option value="{{ $value }}" @selected($case->incident->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-primary-button class="cw-btn">Update status</x-primary-button>
                    </form>
                @else
                    <p class="cw-lock">This case is closed and can no longer be edited.</p>
                @endunless
            </section>

            <div class="cw-cols">
                {{-- Notes --}}
                <div class="cw-stack">
                    <section class="cw-card">
                        <h4 class="cw-h">Case notes <small>Counselor only</small></h4>
                        <p class="cw-warn">Do not write the reporter's name in notes that may be shared.</p>

                        @unless ($closed)
                            <form method="POST" action="{{ route('counselor.cases.notes', $case) }}" class="cw-form">
                                @csrf
                                <textarea name="note" rows="3" required placeholder="Write a note" class="cw-input"></textarea>
                                <div><x-primary-button class="cw-btn">Add note</x-primary-button></div>
                            </form>
                        @endunless

                        @if ($case->notes->isNotEmpty())
                            <ul class="cw-tl">
                                @foreach ($case->notes as $note)
                                    <li class="cw-item">
                                        <div class="cw-when">{{ $note->created_at->format('M d, Y g:i A') }} · {{ $note->counselor?->name }}</div>
                                        <p class="cw-body">{{ $note->note }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="cw-empty">No notes yet.</p>
                        @endif
                    </section>
                </div>

                <div class="cw-stack">
                    {{-- Interventions --}}
                    <section class="cw-card">
                        <h4 class="cw-h">Interventions</h4>

                        @unless ($closed)
                            <form method="POST" action="{{ route('counselor.cases.interventions', $case) }}" class="cw-form">
                                @csrf
                                <div class="cw-row3">
                                    <select name="type" required class="cw-input">
                                        <option value="counseling">Counseling</option>
                                        <option value="parent_conference">Parent conference</option>
                                        <option value="mediation">Mediation</option>
                                        <option value="referral">Referral</option>
                                        <option value="other">Other</option>
                                    </select>
                                    <input type="date" name="intervention_date" value="{{ now()->toDateString() }}"
                                           max="{{ now()->toDateString() }}" required class="cw-input">
                                    <input type="text" name="remarks" placeholder="Remarks (optional)" class="cw-input">
                                </div>
                                <div><x-primary-button class="cw-btn">Log intervention</x-primary-button></div>
                            </form>
                        @endunless

                        @if ($case->interventions->isNotEmpty())
                            <ul class="cw-tl">
                                @foreach ($case->interventions as $i)
                                    <li class="cw-item">
                                        <div class="cw-type">{{ ucfirst(str_replace('_', ' ', $i->type)) }}</div>
                                        <div class="cw-when">{{ $i->intervention_date->format('M d, Y') }}</div>
                                        @if ($i->remarks) <p class="cw-body">{{ $i->remarks }}</p> @endif
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="cw-empty">No interventions logged.</p>
                        @endif
                    </section>

                    {{-- Follow-ups --}}
                    <section class="cw-card">
                        <h4 class="cw-h">Follow-ups</h4>

                        @unless ($closed)
                            <form method="POST" action="{{ route('counselor.cases.followups', $case) }}" class="cw-form">
                                @csrf
                                <div class="cw-row3">
                                    <input type="date" name="due_date" min="{{ now()->toDateString() }}" required class="cw-input">
                                    <input type="text" name="remarks" placeholder="What to check (optional)" class="cw-input cw-span2">
                                </div>
                                <div><x-primary-button class="cw-btn">Schedule follow-up</x-primary-button></div>
                            </form>
                        @endunless

                        @if ($case->followUps->isNotEmpty())
                            <ul class="cw-tl">
                                @foreach ($case->followUps as $f)
                                    @php $late = ! $f->done_at && $f->due_date->isPast() && ! $f->due_date->isToday(); @endphp
                                    <li class="cw-item {{ $f->done_at ? 'is-done' : ($late ? 'is-late' : '') }}">
                                        <div class="cw-type">
                                            {{ $f->due_date->format('M d, Y') }}
                                            @if ($late) <span class="cw-tag cw-late">Overdue</span> @endif
                                            @if ($f->done_at) <span class="cw-tag cw-donetag">Done {{ $f->done_at->format('M d') }}</span> @endif
                                        </div>
                                        @if ($f->remarks) <p class="cw-body">{{ $f->remarks }}</p> @endif
                                        @unless ($f->done_at)
                                            <form method="POST" action="{{ route('counselor.cases.followups.done', [$case, $f->id]) }}">
                                                @csrf
                                                <button class="cw-link-btn">Mark done</button>
                                            </form>
                                        @endunless
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="cw-empty">No follow-ups scheduled.</p>
                        @endif
                    </section>

                    {{-- Close case --}}
                    <section class="cw-card">
                        <h4 class="cw-h">{{ $closed ? 'Outcome' : 'Close this case' }}</h4>
                        @if ($closed)
                            <p class="cw-body">{{ $case->outcome }}</p>
                        @else
                            <p class="cw-muted" style="margin:4px 0 0;">Write the outcome to close the case. A closed case can no longer be edited.</p>
                            <form method="POST" action="{{ route('counselor.cases.close', $case) }}" class="cw-form"
                                  onsubmit="return confirm('Close this case? It can no longer be edited.');">
                                @csrf
                                <textarea name="outcome" rows="3" required minlength="5" placeholder="Outcome of the case" class="cw-input"></textarea>
                                <div><x-primary-button class="cw-btn">Close case</x-primary-button></div>
                            </form>
                        @endif
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
