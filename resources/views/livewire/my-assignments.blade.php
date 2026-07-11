<div>
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-white">Tugas Saya</h2>
            <p class="text-sm text-gray-400 mt-1">Kelola dan kumpulkan tugas dari mata kuliah Anda</p>
        </div>
    </div>

    {{-- Success Banner --}}
    @if($showSuccess && $successData)
    <div class="mb-6 bg-emerald-500/10 border border-emerald-500/30 rounded-2xl p-6 backdrop-blur-sm">
        <div class="flex items-start gap-4">
            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-emerald-500/20 flex items-center justify-center">
                <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="text-lg font-bold text-emerald-400">Tugas Berhasil Dikumpulkan!</h3>
                <p class="text-sm text-gray-400 mt-1">{{ $successData['assignment_title'] }}</p>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="bg-white/5 rounded-xl p-3 border border-white/10">
                        <p class="text-xs text-gray-500 mb-1">File</p>
                        <p class="text-sm text-white font-medium truncate">{{ $successData['file_name'] }}</p>
                        <p class="text-xs text-gray-500">{{ $successData['file_size'] }}</p>
                    </div>
                    <div class="bg-white/5 rounded-xl p-3 border border-white/10">
                        <p class="text-xs text-gray-500 mb-1">Waktu Kumpul</p>
                        <p class="text-sm text-white font-medium">{{ $successData['submitted_at'] }}</p>
                    </div>
                    @if($successData['notes'])
                    <div class="bg-white/5 rounded-xl p-3 border border-white/10 sm:col-span-2">
                        <p class="text-xs text-gray-500 mb-1">Catatan</p>
                        <p class="text-sm text-gray-300">{{ $successData['notes'] }}</p>
                    </div>
                    @endif
                </div>

                <div class="mt-4 flex gap-3">
                    <button wire:click="goToDetail"
                        class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium
                        bg-emerald-500 hover:bg-emerald-600 text-white transition-all duration-200
                        shadow-lg shadow-emerald-500/30">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        Lihat Detail Tugas
                    </button>
                    <button wire:click="stayOnPage"
                        class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium
                        bg-white/10 hover:bg-white/20 text-white transition-all duration-200
                        border border-white/20">
                        Tetap di Halaman Ini
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
        <div class="bg-white/5 backdrop-blur-sm rounded-xl border border-white/10 p-4 text-center">
            <p class="text-2xl font-bold text-white">{{ $summary['total'] }}</p>
            <p class="text-xs text-gray-400 mt-1">Semua Tugas</p>
        </div>
        <div class="bg-white/5 backdrop-blur-sm rounded-xl border border-white/10 p-4 text-center">
            <p class="text-2xl font-bold text-blue-400">{{ $summary['submitted'] }}</p>
            <p class="text-xs text-gray-400 mt-1">Terkirim</p>
        </div>
        <div class="bg-white/5 backdrop-blur-sm rounded-xl border border-white/10 p-4 text-center">
            <p class="text-2xl font-bold text-amber-400">{{ $summary['open'] }}</p>
            <p class="text-xs text-gray-400 mt-1">Belum Dikumpul</p>
        </div>
        <div class="bg-white/5 backdrop-blur-sm rounded-xl border border-white/10 p-4 text-center">
            <p class="text-2xl font-bold text-primary-400">{{ $summary['graded'] }}</p>
            <p class="text-xs text-gray-400 mt-1">Sudah Dinilai</p>
        </div>
    </div>

    {{-- Tab Filter --}}
    <div class="flex gap-2 mb-6">
        <button wire:click="$set('activeTab', 'open')"
            class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200
            @if($activeTab === 'open') bg-primary-500 text-white shadow-lg shadow-primary-500/30
            @else bg-white/5 text-gray-400 hover:bg-white/10 @endif">
            Terbuka
            @if($summary['open'] > 0)
                <span class="ml-1.5 px-1.5 py-0.5 text-xs rounded-full {{ $activeTab === 'open' ? 'bg-white/20' : 'bg-white/10' }}">{{ $summary['open'] }}</span>
            @endif
        </button>
        <button wire:click="$set('activeTab', 'closed')"
            class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200
            @if($activeTab === 'closed') bg-primary-500 text-white shadow-lg shadow-primary-500/30
            @else bg-white/5 text-gray-400 hover:bg-white/10 @endif">
            Tertutup
            @if($summary['closed'] > 0)
                <span class="ml-1.5 px-1.5 py-0.5 text-xs rounded-full {{ $activeTab === 'closed' ? 'bg-white/20' : 'bg-white/10' }}">{{ $summary['closed'] }}</span>
            @endif
        </button>
        <button wire:click="$set('activeTab', 'submitted')"
            class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200
            @if($activeTab === 'submitted') bg-primary-500 text-white shadow-lg shadow-primary-500/30
            @else bg-white/5 text-gray-400 hover:bg-white/10 @endif">
            Terkirim
            @if($summary['submitted'] > 0)
                <span class="ml-1.5 px-1.5 py-0.5 text-xs rounded-full {{ $activeTab === 'submitted' ? 'bg-white/20' : 'bg-white/10' }}">{{ $summary['submitted'] }}</span>
            @endif
        </button>
        <button wire:click="$set('activeTab', 'graded')"
            class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200
            @if($activeTab === 'graded') bg-primary-500 text-white shadow-lg shadow-primary-500/30
            @else bg-white/5 text-gray-400 hover:bg-white/10 @endif">
            Dinilai
            @if($summary['graded'] > 0)
                <span class="ml-1.5 px-1.5 py-0.5 text-xs rounded-full {{ $activeTab === 'graded' ? 'bg-white/20' : 'bg-white/10' }}">{{ $summary['graded'] }}</span>
            @endif
        </button>
    </div>

    {{-- Assignment List --}}
    <div class="space-y-4">
        @php
            $filtered = array_filter($assignments, function($a) use ($activeTab) {
                return match($activeTab) {
                    'open' => $a['is_open'] && !$a['submitted'],
                    'closed' => !$a['is_open'] && !$a['submitted'],
                    'submitted' => $a['submitted'] && !$a['is_graded'],
                    'graded' => $a['is_graded'],
                    default => true,
                };
            });
        @endphp

        @forelse($filtered as $assignment)
            <div class="group bg-white/5 backdrop-blur-sm rounded-xl border border-white/10
                hover:border-primary-500/50 transition-all duration-300 p-5">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1 min-w-0">
                        {{-- Title --}}
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="text-white font-semibold text-lg">{{ $assignment['title'] }}</h3>
                            @if($assignment['submitted'] && $assignment['is_graded'])
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                    bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                                    Dinilai
                                </span>
                            @elseif($assignment['submitted'])
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                    bg-blue-500/20 text-blue-400 border border-blue-500/30">
                                    Terkirim
                                </span>
                            @elseif($assignment['is_open'])
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                    bg-amber-500/20 text-amber-400 border border-amber-500/30">
                                    Perlu Dikerjakan
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                    bg-red-500/20 text-red-400 border border-red-500/30">
                                    Terlewat
                                </span>
                            @endif
                        </div>

                        {{-- Meta Info --}}
                        <div class="flex flex-wrap gap-3 text-sm text-gray-400 mt-1">
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2"/>
                                </svg>
                                {{ $assignment['course'] }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                {{ $assignment['dosen'] }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Deadline: {{ $assignment['deadline'] ? \Carbon\Carbon::parse($assignment['deadline'])->format('d M Y H:i') : '-' }}
                            </span>
                            @if($assignment['max_score'])
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Skor Maks: {{ $assignment['max_score'] }}
                            </span>
                            @endif
                        </div>

                        {{-- Deadline Countdown --}}
                        @if($assignment['is_open'] && $assignment['deadline'])
                            @php
                                $deadline = \Carbon\Carbon::parse($assignment['deadline']);
                                $diff = now()->diff($deadline);
                                $isUrgent = $deadline->diffInHours(now()) < 24;
                            @endphp
                            <div class="mt-2 flex items-center gap-2">
                                <span class="text-xs font-medium {{ $isUrgent ? 'text-red-400' : 'text-amber-400' }}">
                                    <svg class="w-3.5 h-3.5 inline-block mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    @if($diff->days > 0)
                                        Tersisa {{ $diff->days }} hari {{ $diff->hours }} jam
                                    @elseif($diff->hours > 0)
                                        Tersisa {{ $diff->hours }} jam {{ $diff->minutes }} menit
                                    @else
                                        Tersisa {{ $diff->minutes }} menit
                                    @endif
                                </span>
                            </div>
                        @endif

                        {{-- Submission Status --}}
                        @if($assignment['submitted'])
                            <div class="mt-3 space-y-2">
                                <div class="flex items-center gap-3">
                                    @if($assignment['submitted_at'])
                                        <span class="text-xs text-gray-500">
                                            Dikumpulkan: {{ \Carbon\Carbon::parse($assignment['submitted_at'])->format('d M Y H:i') }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Uploaded File --}}
                                @if($assignment['submission_file'])
                                    <div class="flex items-center gap-2 p-2 bg-blue-500/10 border border-blue-500/20 rounded-lg">
                                        <svg class="w-4 h-4 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <a href="{{ asset('storage/' . $assignment['submission_file']) }}" target="_blank"
                                            class="text-xs text-blue-400 hover:text-blue-300 font-medium truncate">
                                            File tugas terupload
                                        </a>
                                    </div>
                                @endif

                                {{-- Submission Notes --}}
                                @if($assignment['submission_notes'])
                                    <div class="p-2 bg-white/5 border border-white/10 rounded-lg">
                                        <p class="text-xs text-gray-500 mb-0.5">Catatan:</p>
                                        <p class="text-xs text-gray-300">{{ $assignment['submission_notes'] }}</p>
                                    </div>
                                @endif

                                {{-- Score --}}
                                @if($assignment['score'] !== null)
                                    <div class="flex items-center gap-3">
                                        <span class="text-sm text-gray-400">Nilai:
                                            <span class="font-semibold {{ $assignment['score'] >= ($assignment['max_score'] * 0.8) ? 'text-emerald-400' : ($assignment['score'] >= ($assignment['max_score'] * 0.6) ? 'text-amber-400' : 'text-red-400') }}">
                                                {{ $assignment['score'] }}
                                            </span>
                                            / {{ $assignment['max_score'] ?? '100' }}
                                        </span>
                                    </div>
                                @endif

                                {{-- Feedback --}}
                                @if($assignment['feedback'])
                                    <div class="p-3 bg-emerald-500/10 border border-emerald-500/20 rounded-lg">
                                        <p class="text-xs font-semibold text-emerald-400 uppercase tracking-wider mb-1">Feedback Dosen</p>
                                        <p class="text-sm text-gray-300">{{ $assignment['feedback'] }}</p>
                                    </div>
                                @endif
                            </div>
                        @endif

                        {{-- Description Preview --}}
                        @if($assignment['description'] && !$assignment['submitted'])
                            <p class="mt-2 text-sm text-gray-500 line-clamp-2">{{ Str::limit($assignment['description'], 120) }}</p>
                        @endif
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex-shrink-0 flex flex-col gap-2 items-end">
                        @if(!$assignment['submitted'] && $assignment['is_open'])
                            <button wire:click="openModal({{ $assignment['id'] }})"
                                class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium
                                bg-primary-500 hover:bg-primary-600 text-white transition-all duration-200
                                shadow-lg shadow-primary-500/30 hover:shadow-primary-500/50">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                                Kumpulkan
                            </button>
                        @endif

                        @if($assignment['submitted'])
                            <a href="{{ route('assignments.show', [$assignment['course_id'], $assignment['id']]) }}"
                                wire:navigate
                                class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium
                                bg-white/10 hover:bg-white/20 text-white transition-all duration-200
                                border border-white/20">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Lihat Detail
                            </a>
                        @endif

                        @if(!$assignment['is_open'] && !$assignment['submitted'])
                            <span class="text-xs text-red-400 font-medium">Deadline terlewat</span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-16 bg-white/5 backdrop-blur-sm rounded-xl border border-white/10">
                <svg class="w-16 h-16 mx-auto text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <p class="text-gray-400 text-lg font-medium">Tidak ada tugas</p>
                <p class="text-gray-500 text-sm mt-1">
                    @if($activeTab === 'open')
                        Semua tugas sudah dikumpulkan atau belum ada tugas baru.
                    @elseif($activeTab === 'submitted')
                        Belum ada tugas yang terkirim.
                    @elseif($activeTab === 'graded')
                        Belum ada tugas yang dinilai.
                    @else
                        Tidak ada tugas tertutup.
                    @endif
                </p>
            </div>
        @endforelse
    </div>

    {{-- Modal Upload Tugas --}}
    @if($showModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        {{-- Backdrop --}}
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity"
            wire:click="closeModal"></div>

        {{-- Modal --}}
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg transform transition-all"
                x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)"
                x-show="show" x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95">

                {{-- Header --}}
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-lg font-heading font-bold text-slate-800" id="modal-title">Kumpulkan Tugas</h3>
                        <p class="text-sm text-slate-500 mt-0.5">{{ $selectedAssignmentTitle }}</p>
                    </div>
                    <button wire:click="closeModal"
                        class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center transition">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Body --}}
                <form wire:submit="submitAssignment" class="px-6 py-5 space-y-5">
                    {{-- Upload File --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Upload File Tugas <span class="text-red-500">*</span>
                        </label>
                        <div class="relative border-2 border-dashed border-slate-200 rounded-xl p-6 text-center
                            hover:border-primary-400 transition-colors duration-200
                            {{ $file ? 'border-primary-400 bg-primary-50/50' : '' }}">
                            @if($file)
                                <div class="space-y-2">
                                    <svg class="w-10 h-10 mx-auto text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <p class="text-sm font-medium text-slate-700">{{ $file->getClientOriginalName() }}</p>
                                    <p class="text-xs text-slate-400">{{ round($file->getSize() / 1024, 1) }} KB</p>
                                    <button type="button" wire:click="$set('file', null)"
                                        class="text-xs text-red-500 hover:text-red-600 font-medium">Hapus File</button>
                                </div>
                            @else
                                <div class="space-y-2">
                                    <svg class="w-10 h-10 mx-auto text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                    <p class="text-sm text-slate-500">Klik untuk upload atau seret file ke sini</p>
                                    <p class="text-xs text-slate-400">Format: PDF, DOC, DOCX, ZIP, RAR (Maks 10MB)</p>
                                </div>
                            @endif
                            <input type="file" wire:model="file"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                accept=".pdf,.doc,.docx,.zip,.rar,.jpg,.jpeg,.png">
                        </div>
                        @error('file')
                            <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                        <div wire:loading wire:target="file" class="text-xs text-primary-600 mt-1.5 flex items-center gap-1">
                            <svg class="animate-spin w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                            Mengupload file...
                        </div>
                    </div>

                    {{-- Catatan --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Catatan <span class="text-slate-400 font-normal">(opsional)</span>
                        </label>
                        <textarea wire:model="notes" rows="3" class="input-field"
                            placeholder="Tambahkan catatan untuk dosen..."></textarea>
                        @error('notes')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" wire:click="closeModal"
                            class="px-5 py-2.5 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-100 transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="inline-flex items-center px-5 py-2.5 rounded-xl text-sm font-medium
                            bg-primary-500 hover:bg-primary-600 text-white transition-all duration-200
                            shadow-lg shadow-primary-500/30 hover:shadow-primary-500/50
                            disabled:opacity-50 disabled:cursor-not-allowed"
                            wire:loading.attr="disabled"
                            @if(!$file) disabled @endif>
                            <svg wire:loading.remove wire:target="submitAssignment" class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            <svg wire:loading wire:target="submitAssignment" class="animate-spin w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                            </svg>
                            <span wire:loading.remove wire:target="submitAssignment">Kirim Tugas</span>
                            <span wire:loading wire:target="submitAssignment">Mengirim...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
