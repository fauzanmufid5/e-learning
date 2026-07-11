<div class="relative" x-data="{ open: false }">
    <button @click="open = !open; if (open) $wire.loadNotifications()" class="relative p-2.5 text-slate-500 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        @if($unreadCount > 0)
            <span class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center w-5 h-5 text-[10px] font-bold text-white bg-red-500 rounded-full shadow-lg shadow-red-500/30">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
        @endif
    </button>

    <div x-show="open" x-cloak @click.away="open = false; $wire.showDropdown = false"
         class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-slate-100 z-50"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-heading font-bold text-slate-700">Notifikasi</h3>
            @if($unreadCount > 0)
                <button wire:click="markAllAsRead" @click="open = false" class="text-xs font-medium text-primary-600 hover:text-primary-700 transition">Tandai semua dibaca</button>
            @endif
        </div>
        <div class="max-h-96 overflow-y-auto">
            @forelse($notifications as $notif)
                <div wire:key="{{ $notif->id }}"
                     class="p-4 border-b border-slate-50 hover:bg-slate-50 cursor-pointer transition {{ $notif->read_at ? '' : 'bg-primary-50/50 border-l-2 border-l-primary-500' }}"
                     wire:click="markAsRead('{{ $notif->id }}')">
                    <p class="text-sm {{ $notif->read_at ? 'text-slate-600' : 'text-slate-900 font-semibold' }}">{{ $notif->data['message'] ?? '' }}</p>
                    <p class="text-xs text-slate-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-400">Tidak ada notifikasi</div>
            @endforelse
        </div>
    </div>
</div>
