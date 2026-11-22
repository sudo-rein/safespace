@php
    $initial = [
        'count' => auth()->user()->unreadNotifications()->count(),
        'items' => auth()->user()->unreadNotifications()->latest()->take(5)->get()->map(fn ($n) => [
            'url' => route('counselor.notifications.read', $n->id),
            'message' => $n->data['message'] ?? '',
            'urgent' => ($n->data['level'] ?? '') === 'urgent',
            'when' => $n->created_at->diffForHumans(),
        ])->values(),
    ];
@endphp

<div class="relative" x-data="notifBell(@js($initial), @js(route('counselor.notifications.feed')))">
    <button @click="open = ! open" class="relative p-2 text-gray-600 hover:text-brand-700" aria-label="Notifications">
        <span class="text-lg" :style="count > 0 ? 'display:inline-block; animation: ss-ring 1.2s ease-in-out 2' : ''">🔔</span>
        <span x-show="count > 0" x-cloak x-text="count > 99 ? '99+' : count"
              class="absolute -top-1 -right-1 text-white text-xs font-semibold rounded-full px-1.5"
              style="background:#dc2626; min-width:1.1rem; text-align:center; box-shadow:0 0 0 2px #fff;"></span>
    </button>

    <div x-show="open" @click.outside="open = false" x-cloak
         class="absolute right-0 mt-2 w-80 bg-white border border-brand-100 rounded-xl shadow-lg z-50 overflow-hidden">
        <template x-for="n in items" :key="n.url">
            <a :href="n.url" class="block px-4 py-2 text-sm border-b border-brand-50 hover:bg-brand-50 text-ink">
                <span x-show="n.urgent" class="px-2 py-0.5 rounded-full bg-gray-900 text-white text-[10px] font-semibold me-1">URGENT</span>
                <span x-text="n.message"></span>
                <span class="block text-xs text-gray-500" x-text="n.when"></span>
            </a>
        </template>
        <p x-show="items.length === 0" class="px-4 py-3 text-sm text-gray-500">No new notifications.</p>
    </div>
</div>

<style>
    @keyframes ss-ring {
        0%, 100% { transform: rotate(0); }
        20% { transform: rotate(-16deg); }
        40% { transform: rotate(14deg); }
        60% { transform: rotate(-10deg); }
        80% { transform: rotate(8deg); }
    }
</style>

<script>
function notifBell(initial, feedUrl) {
    return {
        open: false, count: initial.count, items: initial.items,
        init() {
            setInterval(() => this.poll(), 5000);
            document.addEventListener('visibilitychange', () => { if (!document.hidden) this.poll(); });
        },
        async poll() {
            if (document.hidden) return;
            try {
                const r = await fetch(feedUrl, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
                if (!r.ok) return;
                const d = await r.json();
                this.count = d.count;
                this.items = d.items;
            } catch (e) { /* ignore, try again next time */ }
        }
    }
}
</script>
