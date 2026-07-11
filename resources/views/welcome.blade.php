<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'E-Learning') }} — Platform Pembelajaran Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50">
    <div class="min-h-screen flex flex-col">
        {{-- Nav --}}
        <header class="sticky top-0 z-50 bg-white/70 backdrop-blur-xl border-b border-slate-100">
            <div class="max-w-7xl mx-auto px-5 sm:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center shadow-lg shadow-primary-500/20">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <span class="text-lg font-heading font-bold text-slate-800">E-Learning</span>
                    </div>
                    @if (Route::has('login'))
                        <nav class="flex items-center gap-3">
                            @auth
                                <a href="{{ url('/dashboard') }}" wire:navigate class="btn-primary btn-sm">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" wire:navigate class="btn-ghost btn-sm">
                                    Masuk
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" wire:navigate class="btn-primary btn-sm">
                                        Daftar
                                    </a>
                                @endif
                            @endauth
                        </nav>
                    @endif
                </div>
            </div>
        </header>

        {{-- Hero --}}
        <main class="flex-1">
            <section class="relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-primary-50 via-white to-amber-50"></div>
                <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-primary-100/30 to-transparent"></div>

                <div class="relative max-w-7xl mx-auto px-5 sm:px-8 py-20 lg:py-32">
                    <div class="max-w-3xl">
                        <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-primary-50 border border-primary-100 rounded-full text-xs font-semibold text-primary-700 mb-6 animate-fade-in">
                            <span class="w-2 h-2 rounded-full bg-primary-500 animate-pulse-soft"></span>
                            Platform Pembelajaran Digital Terpadu
                        </div>

                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-heading font-extrabold text-slate-900 leading-[1.1] tracking-tight animate-slide-up">
                            Belajar Tanpa
                            <span class="text-gradient">Batas</span>
                            <br>Kapanpun, Di manapun
                        </h1>

                        <p class="mt-6 text-lg text-slate-600 leading-relaxed max-w-2xl animate-slide-up" style="animation-delay: 0.1s">
                            Platform e-learning interaktif untuk mahasiswa dan dosen.
                            Kelola mata kuliah, tugas, quiz, dan diskusi dalam satu tempat.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-4 animate-slide-up" style="animation-delay: 0.2s">
                            @auth
                                <a href="{{ url('/dashboard') }}" wire:navigate class="btn-primary text-base px-8 py-3">
                                    Masuk ke Dashboard
                                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                    </svg>
                                </a>
                            @else
                                <a href="{{ route('login') }}" wire:navigate class="btn-primary text-base px-8 py-3">
                                    Mulai Belajar
                                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                    </svg>
                                </a>
                                <a href="{{ route('register') }}" wire:navigate class="btn-secondary text-base px-8 py-3">
                                    Daftar Akun Baru
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </section>

            {{-- Features --}}
            <section class="max-w-7xl mx-auto px-5 sm:px-8 py-20">
                <div class="text-center mb-16">
                    <p class="text-sm font-semibold text-primary-600 uppercase tracking-widest">Fitur Lengkap</p>
                    <h2 class="mt-3 text-3xl sm:text-4xl font-heading font-bold text-slate-900">Semua Kebutuhan Perkuliahan</h2>
                    <p class="mt-4 text-slate-500 max-w-2xl mx-auto">Dari materi hingga penilaian, semua terintegrasi dalam satu platform.</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @php
                        $features = [
                            ['icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'title' => 'Mata Kuliah', 'desc' => 'Kelola dan akses semua mata kuliah dalam satu dashboard.'],
                            ['icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'title' => 'Tugas & Quiz', 'desc' => 'Buat, kumpulkan, dan nilai tugas serta quiz online.'],
                            ['icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z', 'title' => 'Forum Diskusi', 'desc' => 'Diskusikan materi dan tugas dengan dosen dan teman.'],
                            ['icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'title' => 'Laporan Progress', 'desc' => 'Pantau progress belajar dan nilai secara real-time.'],
                        ];
                    @endphp
                    @foreach($features as $f)
                        <div class="card-hover p-6 animate-slide-up">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary-50 to-primary-100 flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $f['icon'] }}"/>
                                </svg>
                            </div>
                            <h3 class="font-heading font-bold text-slate-800 mb-2">{{ $f['title'] }}</h3>
                            <p class="text-sm text-slate-500 leading-relaxed">{{ $f['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Footer --}}
            <footer class="border-t border-slate-100 bg-white">
                <div class="max-w-7xl mx-auto px-5 sm:px-8 py-8">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                            <span class="text-sm font-semibold text-slate-700">E-Learning Universitas</span>
                        </div>
                        <p class="text-xs text-slate-400">&copy; {{ date('Y') }} E-Learning. All rights reserved.</p>
                    </div>
                </div>
            </footer>
        </main>
    </div>
</body>
</html>
