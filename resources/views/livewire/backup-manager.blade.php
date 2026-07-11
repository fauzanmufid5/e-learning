<div>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-white">Backup & Restore</h2>
        <button wire:click="runBackup" wire:loading.attr="disabled"
            class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium
            bg-primary-500 hover:bg-primary-600 text-white transition-all duration-200
            shadow-lg shadow-primary-500/30 hover:shadow-primary-500/50
            disabled:opacity-50 disabled:cursor-not-allowed">
            <svg wire:loading.remove class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
            </svg>
            <svg wire:loading class="w-4 h-4 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            <span wire:loading.remove>Buat Backup Baru</span>
            <span wire:loading>Memproses...</span>
        </button>
    </div>

    @if($message)
        <div class="mb-4 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm">
            {{ $message }}
        </div>
    @endif

    @if($error)
        <div class="mb-4 p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-sm">
            {{ $error }}
        </div>
    @endif

    <div class="bg-white/5 backdrop-blur-sm rounded-xl border border-white/10 overflow-hidden">
        <div class="p-4 border-b border-white/10">
            <h3 class="text-white font-semibold">File Backup</h3>
        </div>
        <div class="divide-y divide-white/10">
            @forelse($backupFiles as $file)
                <div class="p-4 flex items-center justify-between hover:bg-white/5 transition-colors">
                    <div class="flex items-center gap-3">
                        <svg class="w-8 h-8 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <div>
                            <p class="text-white text-sm font-medium">{{ $file['name'] }}</p>
                            <p class="text-gray-500 text-xs">{{ $file['date'] }} • {{ $file['size'] }} MB</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1.5 rounded-lg text-xs font-medium bg-white/5 text-gray-500">
                            {{ $file['size'] }} MB
                        </span>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center">
                    <svg class="w-12 h-12 mx-auto text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <p class="text-gray-400 text-sm">Belum ada file backup</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
