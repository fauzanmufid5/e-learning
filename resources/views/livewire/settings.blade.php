<div>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-white">Pengaturan</h2>
    </div>

    @if($message)
        <div class="mb-4 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm">
            {{ $message }}
        </div>
    @endif

    <div class="bg-white/5 backdrop-blur-sm rounded-xl border border-white/10 p-6">
        <form wire:submit="save" class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Nama Aplikasi</label>
                <input wire:model="appName" type="text"
                    class="w-full px-4 py-2.5 bg-white/5 border border-white/10 rounded-xl text-white
                    placeholder-gray-500 focus:border-primary-500 focus:ring-1 focus:ring-primary-500/50
                    transition-all duration-200">
                @error('appName') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">URL Aplikasi</label>
                <input wire:model="appUrl" type="text"
                    class="w-full px-4 py-2.5 bg-white/5 border border-white/10 rounded-xl text-white
                    placeholder-gray-500 focus:border-primary-500 focus:ring-1 focus:ring-primary-500/50
                    transition-all duration-200">
                @error('appUrl') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Sesi Lifetime (menit)</label>
                <input wire:model="sessionLifetime" type="number" min="1" max="1440"
                    class="w-full px-4 py-2.5 bg-white/5 border border-white/10 rounded-xl text-white
                    placeholder-gray-500 focus:border-primary-500 focus:ring-1 focus:ring-primary-500/50
                    transition-all duration-200">
                @error('sessionLifetime') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4">
                <button type="submit"
                    class="px-6 py-2.5 rounded-xl text-sm font-medium bg-primary-500 hover:bg-primary-600
                    text-white transition-all duration-200 shadow-lg shadow-primary-500/30
                    hover:shadow-primary-500/50">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

    <div class="mt-6 bg-white/5 backdrop-blur-sm rounded-xl border border-white/10 p-6">
        <h3 class="text-white font-semibold mb-4">Info Sistem</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div class="flex items-center justify-between p-3 bg-white/5 rounded-lg">
                <span class="text-gray-400">Laravel Version</span>
                <span class="text-white font-medium">{{ app()->version() }}</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-white/5 rounded-lg">
                <span class="text-gray-400">PHP Version</span>
                <span class="text-white font-medium">{{ PHP_VERSION }}</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-white/5 rounded-lg">
                <span class="text-gray-400">Environment</span>
                <span class="text-white font-medium">{{ app()->environment() }}</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-white/5 rounded-lg">
                <span class="text-gray-400">Debug Mode</span>
                <span class="text-white font-medium">{{ config('app.debug') ? 'On' : 'Off' }}</span>
            </div>
        </div>
    </div>
</div>
