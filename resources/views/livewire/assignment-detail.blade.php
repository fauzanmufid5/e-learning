<div>
    <div class="mb-5">
        <a href="{{ route('my-assignments') }}" wire:navigate class="link-back">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Tugas Saya
        </a>
    </div>

    @if(session('message'))
    <div class="alert-success mb-4">{{ session('message') }}</div>
    @endif

    {{-- Assignment Info --}}
    <div class="card p-6 mb-6">
        <div class="flex flex-col md:flex-row justify-between items-start gap-4">
            <div>
                <h2 class="text-2xl font-heading font-bold text-slate-800">{{ $assignment->title }}</h2>
                <p class="text-sm text-slate-500 mt-1">{{ $assignment->course->name }}</p>
                <div class="flex flex-wrap gap-3 mt-4">
                    <span class="inline-flex items-center gap-1.5 text-sm {{ $assignment->deadline > now() ? 'text-slate-500' : 'text-red-600 font-medium' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Deadline: {{ $assignment->deadline->format('d M Y H:i') }}
                        @if($assignment->deadline < now()) <span class="text-red-600 ml-1">(Terlewat)</span> @endif
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-sm text-slate-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Skor Maks: <span class="font-semibold text-slate-700">{{ $assignment->max_score }}</span>
                    </span>
                </div>
            </div>
            @if(Auth::user()->role !== 'mahasiswa')
            <a href="{{ route('submissions.index', [$courseId, $assignmentId]) }}" wire:navigate class="btn-primary btn-sm whitespace-nowrap">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Lihat Pengumpulan ({{ $assignment->submissions->count() }})
            </a>
            @endif
        </div>
        @if($assignment->description)
        <div class="mt-4 p-4 bg-slate-50 rounded-xl">
            <p class="text-sm text-slate-600 whitespace-pre-wrap leading-relaxed">{{ $assignment->description }}</p>
        </div>
        @endif
        @if($assignment->file_path)
        <div class="mt-3">
            <a href="{{ asset('storage/' . $assignment->file_path) }}" target="_blank" class="inline-flex items-center gap-1.5 text-sm font-medium text-primary-600 hover:text-primary-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Download file tugas
            </a>
        </div>
        @endif
    </div>

    {{-- Mahasiswa Section --}}
    @if(Auth::user()->role === 'mahasiswa')
    <div class="card p-6">
        <h3 class="section-title mb-5">Pengumpulan Tugas</h3>

        {{-- Graded --}}
        @if($submission && $submission->score !== null)
        <div class="mb-5 p-5 bg-emerald-50 border border-emerald-200 rounded-2xl">
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-emerald-700 font-semibold">Tugas sudah dinilai</p>
                    </div>
                    <p class="text-sm text-slate-500 mt-1">Dikumpulkan: {{ $submission->submitted_at->format('d M Y H:i') }}</p>
                </div>
                <div class="text-center">
                    <p class="text-3xl font-heading font-bold {{ $submission->score >= ($assignment->max_score * 0.8) ? 'text-emerald-600' : ($submission->score >= ($assignment->max_score * 0.6) ? 'text-amber-600' : 'text-red-600') }}">
                        {{ $submission->score }}
                    </p>
                    <p class="text-xs text-slate-400">/ {{ $assignment->max_score }}</p>
                </div>
            </div>
            @if($submission->feedback)
            <div class="mt-4 p-4 bg-white rounded-xl border border-emerald-100">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Feedback Dosen</p>
                <p class="text-sm text-slate-700">{{ $submission->feedback }}</p>
            </div>
            @endif
        </div>

        {{-- Submitted, not graded --}}
        @elseif($submission)
        <div class="mb-5 p-5 bg-blue-50 border border-blue-200 rounded-2xl">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <div>
                    <p class="text-blue-700 font-semibold">Tugas sudah dikumpulkan</p>
                    <p class="text-sm text-slate-500 mt-0.5">Waktu: {{ $submission->submitted_at->format('d M Y H:i') }}</p>
                </div>
            </div>
            <p class="text-xs text-amber-600 mt-2">Menunggu penilaian dari dosen</p>
        </div>
        @endif

        {{-- Uploaded File Display --}}
        @if($submission && $submission->file_path)
        <div class="mb-5 p-4 bg-slate-50 border border-slate-200 rounded-xl">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">File Yang Diupload</p>
            <div class="flex items-center justify-between p-3 bg-white rounded-xl border border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-primary-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-700">{{ basename($submission->file_path) }}</p>
                        <p class="text-xs text-slate-400">Diupload: {{ $submission->submitted_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
                <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium
                    bg-primary-50 text-primary-600 hover:bg-primary-100 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Download
                </a>
            </div>
        </div>
        @endif

        {{-- Submission Notes --}}
        @if($submission && $submission->notes)
        <div class="mb-5 p-4 bg-slate-50 border border-slate-200 rounded-xl">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Catatan Anda</p>
            <p class="text-sm text-slate-600">{{ $submission->notes }}</p>
        </div>
        @endif

        {{-- Upload Form --}}
        <form wire:submit="submitAssignment" class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                    {{ $submission ? 'Upload Ulang File' : 'Upload File Tugas' }}
                    <span class="text-slate-400 font-normal">(max 10MB)</span>
                </label>
                <input type="file" wire:model="file" class="input-field file:mr-3 file:rounded-lg file:border-0 file:bg-primary-50 file:text-primary-700 file:text-xs file:font-semibold file:px-3 file:py-1.5 hover:file:bg-primary-100">
                @error('file') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                <div wire:loading wire:target="file" class="text-xs text-primary-600 mt-1">Uploading...</div>

                {{-- File Preview --}}
                @if($file)
                <div class="mt-2 p-3 bg-primary-50 border border-primary-200 rounded-xl flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="text-sm text-primary-700 font-medium">{{ $file->getClientOriginalName() }}</span>
                        <span class="text-xs text-primary-500">({{ round($file->getSize() / 1024, 1) }} KB)</span>
                    </div>
                    <button type="button" wire:click="$set('file', null)" class="text-xs text-red-500 hover:text-red-600">Hapus</button>
                </div>
                @endif
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Catatan <span class="text-slate-400 font-normal">(opsional)</span></label>
                <textarea wire:model="notes" rows="3" class="input-field" placeholder="Tambahkan catatan untuk dosen..."></textarea>
            </div>
            <button type="submit" class="btn-primary" wire:loading.attr="disabled">
                {{ $submission ? 'Perbarui Pengumpulan' : 'Kumpulkan Tugas' }}
            </button>
        </form>
    </div>
    @endif

    {{-- Dosen/Admin Section --}}
    @if(Auth::user()->role !== 'mahasiswa' && $assignment->submissions->count() > 0)
    <div class="card p-6 mt-6">
        <h3 class="section-title mb-5">Daftar Pengumpulan</h3>
        <div class="space-y-2">
            @foreach($assignment->submissions->sortByDesc('submitted_at')->take(5) as $sub)
            <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 text-xs font-bold">{{ substr($sub->user->name, 0, 1) }}</div>
                    <div>
                        <p class="text-sm font-medium text-slate-800">{{ $sub->user->name }}</p>
                        <p class="text-xs text-slate-400">{{ $sub->submitted_at->format('d M H:i') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    @if($sub->file_path)
                    <a href="{{ asset('storage/' . $sub->file_path) }}" target="_blank"
                        class="text-xs text-primary-600 hover:text-primary-700 font-medium">
                        Download
                    </a>
                    @endif
                    @if($sub->score !== null)
                    <span class="text-sm font-bold {{ $sub->score >= 80 ? 'text-emerald-600' : 'text-orange-600' }}">{{ $sub->score }}/{{ $assignment->max_score }}</span>
                    @else
                    <span class="badge-warning">Belum dinilai</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
