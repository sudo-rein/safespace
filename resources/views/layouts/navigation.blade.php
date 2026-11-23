@php
    $isCounselor = auth()->user()->isCounselor();
    $dashActive = request()->routeIs('dashboard') || request()->routeIs('counselor.dashboard') || request()->routeIs('student.home');

    $links = [['Dashboard', route('dashboard'), $dashActive]];

    if ($isCounselor) {
        $links[] = ['Queue', route('counselor.queue'), request()->routeIs('counselor.queue')];
        $links[] = ['Reports', route('counselor.reports'), request()->routeIs('counselor.reports*')];
        $links[] = ['Students', route('counselor.students'), request()->routeIs('counselor.students*')];
        $links[] = ['Keywords', route('counselor.keywords'), request()->routeIs('counselor.keywords*')];
        $links[] = ['Audit Log', route('counselor.audit'), request()->routeIs('counselor.audit')];
    } else {
        $links[] = ['Report', route('student.report.create'), request()->routeIs('student.report.*')];
        $links[] = ['My Reports', route('student.reports.index'), request()->routeIs('student.reports.*')];
    }

    $initials = \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->filter()->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $roleLabel = $isCounselor ? 'Guidance counselor' : 'Student';
@endphp

<style>
    .sn { position: sticky; top: 0; z-index: 40; background: rgba(255,255,255,.86); backdrop-filter: saturate(180%) blur(12px);
          -webkit-backdrop-filter: saturate(180%) blur(12px); border-bottom: 1px solid #f0e6e8; }
    .sn-inner { max-width: 80rem; margin: 0 auto; padding: 0 16px; display: flex; align-items: center; justify-content: space-between; height: 64px; gap: 16px; }
    @media (min-width: 640px) { .sn-inner { padding: 0 24px; } }
    @media (min-width: 1024px) { .sn-inner { padding: 0 32px; } }
    .sn-left { display: flex; align-items: center; gap: 28px; min-width: 0; }
    .sn-brand { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; }
    .sn-mark { display: grid; place-items: center; width: 36px; height: 36px; border-radius: 11px; color: #fff;
               background: linear-gradient(145deg, #8a2a3b, #6b1a28); box-shadow: 0 6px 14px rgba(107,26,40,.22); }
    .sn-name { font-size: 1.1rem; font-weight: 850; letter-spacing: -.04em; color: #6b1a28; }
    .sn-name span { color: #c24d63; }
    .sn-links { display: none; align-items: center; gap: 4px; }
    @media (min-width: 640px) { .sn-links { display: flex; } }
    .sn-link { padding: 8px 13px; border-radius: 10px; color: #6b5a5f; font-size: .86rem; font-weight: 650; text-decoration: none; transition: background .15s ease, color .15s ease; }
    .sn-link:hover { background: #fbeff1; color: #6b1a28; }
    .sn-link.is-active { background: #6b1a28; color: #fff; box-shadow: 0 6px 14px rgba(107,26,40,.2); }
    .sn-right { display: none; align-items: center; gap: 8px; }
    @media (min-width: 640px) { .sn-right { display: flex; } }
    .sn-user { display: inline-flex; align-items: center; gap: 10px; padding: 5px 10px 5px 5px; border: 1px solid #f0e6e8; border-radius: 999px; background: #fff;
               cursor: pointer; transition: box-shadow .15s ease, border-color .15s ease; }
    .sn-user:hover { border-color: #e2c3ca; box-shadow: 0 6px 16px rgba(107,26,40,.08); }
    .sn-avatar { display: grid; place-items: center; width: 30px; height: 30px; border-radius: 50%; background: #fbeff1; color: #6b1a28; font-size: .74rem; font-weight: 800; }
    .sn-user-name { max-width: 9rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: #2b1a1e; font-size: .82rem; font-weight: 700; line-height: 1.1; text-align: left; }
    .sn-user-role { color: #8a7a7f; font-size: .68rem; font-weight: 600; text-align: left; }
    .sn-burger { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border: 1px solid #f0e6e8; border-radius: 11px; background: #fff; color: #6b1a28; cursor: pointer; }
    @media (min-width: 640px) { .sn-burger { display: none; } }
    .sn-mobile { border-top: 1px solid #f0e6e8; background: #fff; padding: 10px 16px 16px; }
    .sn-mlink { display: block; padding: 11px 14px; border-radius: 11px; color: #4a3a3f; font-size: .92rem; font-weight: 650; text-decoration: none; }
    .sn-mlink.is-active { background: #fbeff1; color: #6b1a28; }
    .sn-muser { display: flex; align-items: center; gap: 12px; padding: 14px 6px 8px; margin-top: 10px; border-top: 1px solid #f0e6e8; }
    .sn-mbtn { display: block; width: 100%; text-align: left; background: none; border: 0; cursor: pointer; font: inherit; }
</style>

<nav x-data="{ open: false }" class="sn" aria-label="Main">
    <div class="sn-inner">
        <div class="sn-left">
            {{-- Logo --}}
            <a href="{{ route('dashboard') }}" class="sn-brand" aria-label="SafeSpace home">
                <span class="sn-mark">
                    <svg viewBox="0 0 24 24" fill="none" width="20" height="20" aria-hidden="true">
                        <path d="M12 21s-7.2-4.1-7.2-10V5.5L12 3l7.2 2.5V11c0 5.9-7.2 10-7.2 10Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="M8.1 12.2h2l1.2-2.3 1.5 4 1.1-1.8h2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="sn-name">Safe<span>Space</span></span>
            </a>

            {{-- Links --}}
            <div class="sn-links">
                @foreach ($links as [$label, $url, $active])
                    <a href="{{ $url }}" class="sn-link {{ $active ? 'is-active' : '' }}" @if ($active) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </div>
        </div>

        {{-- Right side --}}
        <div class="sn-right">
            @if ($isCounselor)
                <x-notification-bell />
            @endif

            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button type="button" class="sn-user" aria-label="Account menu">
                        <span class="sn-avatar">{{ $initials }}</span>
                        <span>
                            <div class="sn-user-name">{{ Auth::user()->name }}</div>
                            <div class="sn-user-role">{{ $roleLabel }}</div>
                        </span>
                        <svg width="14" height="14" viewBox="0 0 20 20" fill="currentColor" style="color:#8a7a7f;" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-dropdown-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>

        {{-- Hamburger --}}
        <button type="button" @click="open = ! open" class="sn-burger" aria-label="Toggle menu" :aria-expanded="open.toString()">
            <svg width="22" height="22" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                <path x-show="! open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Mobile menu --}}
    <div x-show="open" x-cloak class="sn-mobile">
        @foreach ($links as [$label, $url, $active])
            <a href="{{ $url }}" class="sn-mlink {{ $active ? 'is-active' : '' }}">{{ $label }}</a>
        @endforeach

        <div class="sn-muser">
            <span class="sn-avatar" style="width:38px;height:38px;">{{ $initials }}</span>
            <div>
                <div style="font-weight:750; color:#2b1a1e; font-size:.92rem;">{{ Auth::user()->name }}</div>
                <div style="color:#8a7a7f; font-size:.76rem;">{{ Auth::user()->email ?? 'LRN ' . Auth::user()->lrn }}</div>
            </div>
        </div>

        <a href="{{ route('profile.edit') }}" class="sn-mlink">{{ __('Profile') }}</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sn-mlink sn-mbtn">{{ __('Log Out') }}</button>
        </form>
    </div>
</nav>
