<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-brand-700 leading-tight">Report an Incident</h2>
    </x-slot>

    <style>
        .rf { --rf-line: #f0e6e8; --rf-muted: #7a6a6f; --rf-maroon: #6b1a28; }
        .rf-wrap { max-width: 48rem; margin: 0 auto; padding: 28px 16px 56px; }
        @media (min-width: 640px) { .rf-wrap { padding-left: 24px; padding-right: 24px; } }
        .rf-intro { display: flex; gap: 14px; align-items: flex-start; padding: 18px 20px; margin-bottom: 18px; border-radius: 18px; color: #fff;
            background: linear-gradient(135deg, #6b1a28 0%, #5c1522 60%, #8a2a3b 100%); box-shadow: 0 12px 28px rgba(107,26,40,.16); }
        .rf-intro svg { flex: 0 0 auto; margin-top: 2px; color: #a2ecd0; }
        .rf-intro strong { display: block; font-size: 1rem; margin-bottom: 3px; }
        .rf-intro p { margin: 0; color: #f0d3d9; font-size: .85rem; line-height: 1.65; }

        .rf-form { display: grid; gap: 16px; }
        .rf-card { background: #fff; border: 1px solid var(--rf-line); border-radius: 18px; padding: 20px; }
        @media (min-width: 640px) { .rf-card { padding: 24px; } }
        .rf-step { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
        .rf-num { flex: 0 0 30px; width: 30px; height: 30px; border-radius: 10px; display: grid; place-items: center; background: #fbeff1; color: var(--rf-maroon); font-size: .82rem; font-weight: 800; }
        .rf-title { margin: 0; font-size: 1rem; font-weight: 800; color: #2b1a1e; }
        .rf-sub { margin: 2px 0 0; color: var(--rf-muted); font-size: .8rem; }

        .rf-opts { display: grid; gap: 10px; grid-template-columns: 1fr; }
        @media (min-width: 560px) { .rf-opts { grid-template-columns: 1fr 1fr; } }
        .rf-opt { position: relative; display: block; cursor: pointer; }
        .rf-opt input { position: absolute; opacity: 0; inset: 0; width: 100%; height: 100%; cursor: pointer; margin: 0; }
        .rf-opt-body { display: flex; gap: 12px; align-items: flex-start; height: 100%; padding: 14px 15px; border: 1.5px solid #ead7db; border-radius: 14px; background: #fff;
            transition: border-color .15s ease, background .15s ease, box-shadow .15s ease; }
        .rf-opt:hover .rf-opt-body { background: #fcf7f8; }
        .rf-opt input:checked + .rf-opt-body { border-color: var(--rf-maroon); background: #fbeff1; box-shadow: 0 0 0 3px rgba(107,26,40,.1); }
        .rf-opt input:focus-visible + .rf-opt-body { outline: 3px solid rgba(162,52,73,.4); outline-offset: 2px; }
        .rf-dot { flex: 0 0 20px; width: 20px; height: 20px; margin-top: 1px; border-radius: 50%; border: 2px solid #d9bcc2; background: #fff; display: grid; place-items: center; }
        .rf-opt input:checked + .rf-opt-body .rf-dot { border-color: var(--rf-maroon); background: var(--rf-maroon); box-shadow: inset 0 0 0 3px #fff; }
        .rf-opt-title { display: block; color: #2b1a1e; font-size: .9rem; font-weight: 750; }
        .rf-opt-desc { display: block; margin-top: 2px; color: var(--rf-muted); font-size: .8rem; line-height: 1.5; }

        .rf-grid3 { display: grid; gap: 14px; grid-template-columns: 1fr; }
        @media (min-width: 640px) { .rf-grid3 { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        .rf-label { display: block; margin-bottom: 7px; color: #3a2128; font-size: .83rem; font-weight: 700; }
        .rf-input { display: block; width: 100%; min-height: 46px; padding: 10px 13px; border: 1px solid #e6d3d7 !important; border-radius: 11px !important;
            background: #fff !important; color: #2b1a1e !important; box-shadow: none !important; font-size: .9rem; transition: border-color .15s ease, box-shadow .15s ease; }
        .rf-input:focus { border-color: #c27a89 !important; outline: none; box-shadow: 0 0 0 3px rgba(162,52,73,.14) !important; }
        textarea.rf-input { min-height: 150px; line-height: 1.6; resize: vertical; }
        .rf-hint { margin: 6px 0 0; color: var(--rf-muted); font-size: .76rem; }

        .rf-person { margin-top: 10px; padding: 14px; border: 1px solid var(--rf-line); border-radius: 14px; background: #fdfafa; display: grid; gap: 10px; }
        .rf-person-row { display: flex; gap: 8px; }
        .rf-roles { display: flex; flex-wrap: wrap; gap: 8px; }
        .rf-chip { position: relative; cursor: pointer; }
        .rf-chip input { position: absolute; opacity: 0; inset: 0; width: 100%; height: 100%; margin: 0; cursor: pointer; }
        .rf-chip span { display: inline-block; padding: 7px 14px; border: 1.5px solid #ead7db; border-radius: 999px; background: #fff; color: #5b4a4f; font-size: .8rem; font-weight: 700; transition: all .15s ease; }
        .rf-chip input:checked + span { border-color: var(--rf-maroon); background: var(--rf-maroon); color: #fff; }
        .rf-chip input:focus-visible + span { outline: 3px solid rgba(162,52,73,.4); outline-offset: 2px; }
        .rf-remove { padding: 0 14px; border: 0; border-radius: 11px; background: transparent; color: #b91c1c; font-size: .8rem; font-weight: 700; cursor: pointer; }
        .rf-remove:hover { background: #fef2f2; }
        .rf-add { margin-top: 12px; padding: 9px 14px; border: 1.5px dashed #d9bcc2; border-radius: 12px; background: transparent; color: var(--rf-maroon); font-size: .84rem; font-weight: 750; cursor: pointer; }
        .rf-add:hover { background: #fbeff1; }

        .rf-checks { display: grid; gap: 10px; margin-top: 16px; }
        .rf-check { display: flex; align-items: center; gap: 10px; padding: 12px 14px; border: 1px solid var(--rf-line); border-radius: 12px; cursor: pointer; color: #3a2a2f; font-size: .87rem; }
        .rf-check:hover { background: #fcf7f8; }
        .rf-check input { width: 18px; height: 18px; accent-color: var(--rf-maroon); }

        .rf-file { display: block; width: 100%; padding: 18px; border: 1.5px dashed #d9bcc2; border-radius: 14px; background: #fdfafa; font-size: .85rem; color: #5b4a4f; }
        .rf-file::file-selector-button { margin-right: 14px; padding: 9px 16px; border: 0; border-radius: 10px; background: #fbeff1; color: var(--rf-maroon); font-weight: 750; cursor: pointer; }
        .rf-file::file-selector-button:hover { background: #f6dde1; }

        .rf-submit-row { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; padding: 4px 4px 0; }
        .rf-privacy { display: flex; gap: 8px; align-items: center; color: var(--rf-muted); font-size: .78rem; }
        button.rf-submit { display: inline-flex; align-items: center; gap: 9px; padding: 13px 26px; border: 0 !important; border-radius: 12px !important; background: var(--rf-maroon) !important;
            color: #fff !important; font-size: .92rem; font-weight: 800; cursor: pointer; box-shadow: 0 10px 20px rgba(107,26,40,.22) !important; transition: transform .15s ease, background .15s ease; }
        button.rf-submit:hover { transform: translateY(-1px); background: #8a2a3b !important; }
        @media (max-width: 560px) { button.rf-submit { width: 100%; justify-content: center; } }
        @media (prefers-reduced-motion: reduce) { .rf-opt-body, .rf-chip span, button.rf-submit { transition: none; } }
    </style>

    <div class="rf">
        <div class="rf-wrap">

            <div class="rf-intro">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3 19 6v5c0 4.4-2.8 7.6-7 9.5C7.8 18.6 5 15.4 5 11V6l7-3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M9 12.1 11 14l4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <div>
                    <strong>You are safe here.</strong>
                    <p>Tell us what happened in your own words. You don't need to know what to call it. Only the guidance counselor reads your report.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('student.report.store') }}" enctype="multipart/form-data" class="rf-form">
                @csrf

                {{-- 1. About you --}}
                <section class="rf-card">
                    <div class="rf-step">
                        <span class="rf-num">1</span>
                        <div>
                            <h3 class="rf-title">About you</h3>
                            <p class="rf-sub">Help us understand how you are connected to this.</p>
                        </div>
                    </div>

                    <p class="rf-label">Are you the victim or a witness?</p>
                    <div class="rf-opts">
                        <label class="rf-opt">
                            <input type="radio" name="reporter_role" value="victim" required @checked(old('reporter_role') === 'victim')>
                            <span class="rf-opt-body">
                                <span class="rf-dot"></span>
                                <span><span class="rf-opt-title">I am the victim</span><span class="rf-opt-desc">This happened to me.</span></span>
                            </span>
                        </label>
                        <label class="rf-opt">
                            <input type="radio" name="reporter_role" value="witness" required @checked(old('reporter_role') === 'witness')>
                            <span class="rf-opt-body">
                                <span class="rf-dot"></span>
                                <span><span class="rf-opt-title">I am a witness</span><span class="rf-opt-desc">I saw this happen to someone else.</span></span>
                            </span>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('reporter_role')" class="mt-2" />

                    <p class="rf-label" style="margin-top: 20px;">How do you want to report?</p>
                    <div class="rf-opts">
                        <label class="rf-opt">
                            <input type="radio" name="report_mode" value="confidential" @checked(old('report_mode', 'confidential') === 'confidential')>
                            <span class="rf-opt-body">
                                <span class="rf-dot"></span>
                                <span><span class="rf-opt-title">Confidential</span><span class="rf-opt-desc">Only the guidance counselor will see my name.</span></span>
                            </span>
                        </label>
                        <label class="rf-opt">
                            <input type="radio" name="report_mode" value="named" @checked(old('report_mode') === 'named')>
                            <span class="rf-opt-body">
                                <span class="rf-dot"></span>
                                <span><span class="rf-opt-title">Use my name</span><span class="rf-opt-desc">My name is attached to this report.</span></span>
                            </span>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('report_mode')" class="mt-2" />
                </section>

                {{-- 2. When and where --}}
                <section class="rf-card">
                    <div class="rf-step">
                        <span class="rf-num">2</span>
                        <div>
                            <h3 class="rf-title">When and where</h3>
                            <p class="rf-sub">An estimate is fine.</p>
                        </div>
                    </div>

                    <div class="rf-grid3">
                        <div>
                            <x-input-label for="incident_date" value="When did it happen?" class="rf-label" />
                            <x-text-input id="incident_date" type="date" name="incident_date" class="rf-input"
                                          :value="old('incident_date')" max="{{ now()->toDateString() }}" required />
                            <x-input-error :messages="$errors->get('incident_date')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="incident_time" value="About what time? (optional)" class="rf-label" />
                            <x-text-input id="incident_time" type="time" name="incident_time" class="rf-input"
                                          :value="old('incident_time')" />
                            <x-input-error :messages="$errors->get('incident_time')" class="mt-2" />
                            <p class="rf-hint">Leave blank if you don't remember.</p>
                        </div>
                        <div>
                            <x-input-label for="location_id" value="Where did it happen?" class="rf-label" />
                            <select id="location_id" name="location_id" required class="rf-input">
                                <option value="">Select a place</option>
                                @foreach ($locations as $location)
                                    <option value="{{ $location->id }}" @selected(old('location_id') == $location->id)>{{ $location->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('location_id')" class="mt-2" />
                        </div>
                    </div>
                </section>

                {{-- 3. People involved --}}
                <section class="rf-card" x-data="{ rows: @js(old('parties', [['name' => '', 'role' => 'victim']])) }">
                    <div class="rf-step">
                        <span class="rf-num">3</span>
                        <div>
                            <h3 class="rf-title">Who was involved? <span style="font-weight:600; color:#7a6a6f; font-size:.8rem;">(optional)</span></h3>
                            <p class="rf-sub">Add each person and choose their role.</p>
                        </div>
                    </div>

                    <template x-for="(p, i) in rows" :key="i">
                        <div class="rf-person">
                            <div class="rf-person-row">
                                <input type="text" :name="'parties[' + i + '][name]'" x-model="p.name" placeholder="Name"
                                       oninput="this.value = this.value.replace(/[0-9]/g, '')" class="rf-input" style="flex:1;">
                                <button type="button" @click="rows.splice(i, 1)" x-show="rows.length > 1" class="rf-remove">Remove</button>
                            </div>
                            <div class="rf-roles">
                                <label class="rf-chip"><input type="radio" :name="'parties[' + i + '][role]'" value="victim" x-model="p.role"><span>Victim</span></label>
                                <label class="rf-chip"><input type="radio" :name="'parties[' + i + '][role]'" value="witness" x-model="p.role"><span>Witness</span></label>
                                <label class="rf-chip"><input type="radio" :name="'parties[' + i + '][role]'" value="aggressor" x-model="p.role"><span>Aggressor</span></label>
                            </div>
                        </div>
                    </template>

                    <button type="button" @click="rows.push({ name: '', role: 'victim' })" x-show="rows.length < 10" class="rf-add">+ Add another person</button>
                    <x-input-error :messages="$errors->get('parties.*.name')" class="mt-2" />
                </section>

                {{-- 4. What happened --}}
                <section class="rf-card">
                    <div class="rf-step">
                        <span class="rf-num">4</span>
                        <div>
                            <h3 class="rf-title">What happened?</h3>
                            <p class="rf-sub">Write in English, Filipino, or Taglish.</p>
                        </div>
                    </div>

                    <textarea id="description" name="description" rows="6" required class="rf-input"
                              placeholder="Tell us in your own words.">{{ old('description') }}</textarea>
                    <p class="rf-hint">Details like time and place may hint at who you are.</p>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />

                    <div class="rf-checks">
                        <label class="rf-check">
                            <input type="checkbox" name="repeated" value="1" @checked(old('repeated'))>
                            <span>This has happened before.</span>
                        </label>
                        <label class="rf-check">
                            <input type="checkbox" name="someone_hurt" value="1" @checked(old('someone_hurt'))>
                            <span>Someone was physically hurt.</span>
                        </label>
                    </div>
                </section>

                {{-- 5. Evidence --}}
                <section class="rf-card">
                    <div class="rf-step">
                        <span class="rf-num">5</span>
                        <div>
                            <h3 class="rf-title">Evidence <span style="font-weight:600; color:#7a6a6f; font-size:.8rem;">(optional)</span></h3>
                            <p class="rf-sub">Screenshots or photos can help, but you don't need any.</p>
                        </div>
                    </div>

                    <input id="evidence" type="file" name="evidence[]" multiple accept=".jpg,.jpeg,.png,.pdf" class="rf-file">
                    <p class="rf-hint">Up to 3 files (JPG, PNG, PDF), 5 MB each.</p>
                    <x-input-error :messages="$errors->get('evidence')" class="mt-2" />
                    <x-input-error :messages="$errors->get('evidence.*')" class="mt-2" />
                </section>

                <div class="rf-submit-row">
                    <div class="rf-privacy">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M8 10V7a4 4 0 1 1 8 0v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                        Your report is private and handled by the guidance counselor.
                    </div>
                    <x-primary-button class="rf-submit">
                        Submit Report
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
