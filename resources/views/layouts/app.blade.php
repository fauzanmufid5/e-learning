<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'E-Learning') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-slate-50" x-data="{ sidebarOpen: window.innerWidth >= 768 }" x-init="window.addEventListener('resize', () => { sidebarOpen = window.innerWidth >= 768 })">
        @auth
            <div class="flex h-screen overflow-hidden">
                    {{-- Sidebar --}}
                    @php
                        $role = Auth::user()->role;
                        $currentCourseId = request()->route('courseId');
                        $isInCourse = $currentCourseId && request()->routeIs('courses.*');
                    @endphp
                    <aside x-show="sidebarOpen" x-cloak
                           class="w-72 bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 flex-shrink-0 overflow-y-auto flex flex-col fixed md:relative z-40 inset-y-0 left-0 shadow-2xl md:shadow-none">
                        {{-- Sidebar Header --}}
                        <div class="px-5 py-5 border-b border-white/5">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center shadow-lg shadow-primary-500/20">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h1 class="text-base font-heading font-bold text-white">E-Learning</h1>
                                        <p class="text-[10px] text-slate-400 font-medium tracking-wide uppercase">Universitas</p>
                                    </div>
                                </div>
                                <button @click="sidebarOpen = false" class="md:hidden p-1.5 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>

                        {{-- Navigation --}}
                        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">

                            {{-- ============= MENU UTAMA ============= --}}
                            <p class="px-3 text-[10px] font-semibold text-slate-500 uppercase tracking-widest mb-2">Menu Utama</p>

                            <a href="{{ route('dashboard') }}" wire:navigate
                               class="{{ request()->routeIs('dashboard') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                <span>Dashboard</span>
                            </a>

                            <a href="{{ route('courses.index') }}" wire:navigate
                               class="{{ request()->routeIs('courses.index') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <span>Mata Kuliah</span>
                            </a>

                            <a href="{{ route('calendar') }}" wire:navigate
                               class="{{ request()->routeIs('calendar') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>Kalender Akademik</span>
                            </a>

                            @if($role === 'mahasiswa')
                            <a href="{{ route('student.schedule') }}" wire:navigate
                               class="{{ request()->routeIs('student.schedule') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Jadwal Kuliah</span>
                            </a>
                            @endif

                            @if($role === 'dosen')
                            <a href="{{ route('dosen.schedule') }}" wire:navigate
                               class="{{ request()->routeIs('dosen.schedule') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Jadwal Mengajar</span>
                            </a>
                            @endif

                            <a href="{{ route('announcements') }}" wire:navigate
                               class="{{ request()->routeIs('announcements') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                </svg>
                                <span>Pengumuman</span>
                            </a>

                            <a href="{{ route('notifications.inbox') }}" wire:navigate
                               class="{{ request()->routeIs('notifications.inbox') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                                <span>Inbox</span>
                            </a>

                            @if($role !== 'admin')
                            <a href="{{ route('help') }}" wire:navigate
                               class="{{ request()->routeIs('help') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Pusat Bantuan</span>
                            </a>
                            @endif

                            {{-- ============= PEMBELAJARAN (Mahasiswa) ============= --}}
                            @if($role === 'mahasiswa')
                            <div class="pt-4 mt-4 border-t border-white/5">
                                <p class="px-3 text-[10px] font-semibold text-slate-500 uppercase tracking-widest mb-2">Pembelajaran</p>
                                <a href="{{ route('my-assignments') }}" wire:navigate
                                   class="{{ request()->routeIs('my-assignments') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                    </svg>
                                    <span>Tugas Saya</span>
                                </a>
                                <a href="{{ route('my-quizzes') }}" wire:navigate
                                   class="{{ request()->routeIs('my-quizzes') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Kuis Saya</span>
                                </a>
                                <a href="{{ route('courses.index') }}" wire:navigate
                                   class="{{ request()->routeIs('courses.materials') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                    <span>Materi Belajar</span>
                                </a>
                                <a href="{{ route('courses.index') }}" wire:navigate
                                   class="{{ request()->routeIs('forum.*') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                    <span>Forum Diskusi</span>
                                </a>
                                <a href="{{ route('student.grades') }}" wire:navigate
                                   class="{{ request()->routeIs('student.grades') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                    <span>Nilai &amp; Transkrip</span>
                                </a>
                            </div>

                            <div class="pt-4 mt-4 border-t border-white/5">
                                <p class="px-3 text-[10px] font-semibold text-slate-500 uppercase tracking-widest mb-2">Lainnya</p>
                                <a href="{{ route('activity-log') }}" wire:navigate
                                   class="{{ request()->routeIs('activity-log') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                    </svg>
                                    <span>Riwayat Aktivitas</span>
                                </a>
                                <a href="{{ route('help') }}" wire:navigate
                                   class="{{ request()->routeIs('help') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>FAQ &amp; Bantuan</span>
                                </a>
                            </div>
                            @endif

                            {{-- ============= DOSEN ============= --}}
                            @if($role === 'dosen')
                            <div class="pt-4 mt-4 border-t border-white/5">
                                <p class="px-3 text-[10px] font-semibold text-slate-500 uppercase tracking-widest mb-2">Pengelolaan Akademik</p>
                                <a href="{{ route('courses.create') }}" wire:navigate
                                   class="{{ request()->routeIs('courses.create') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <span>Buat Mata Kuliah</span>
                                </a>
                                <a href="{{ route('dosen.assignments') }}" wire:navigate
                                   class="{{ request()->routeIs('dosen.assignments') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                    </svg>
                                    <span>Kelola Tugas</span>
                                </a>
                                <a href="{{ route('dosen.quizzes') }}" wire:navigate
                                   class="{{ request()->routeIs('dosen.quizzes') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Kelola Kuis</span>
                                </a>
                                <a href="{{ route('dosen.materials') }}" wire:navigate
                                   class="{{ request()->routeIs('dosen.materials') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Materi Ajar</span>
                                </a>
                                <a href="{{ route('dosen.forum') }}" wire:navigate
                                   class="{{ request()->routeIs('dosen.forum') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                    <span>Forum Diskusi</span>
                                </a>
                                <a href="{{ route('dosen.question-bank') }}" wire:navigate
                                   class="{{ request()->routeIs('dosen.question-bank') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                    <span>Bank Soal</span>
                                </a>
                                <a href="{{ route('announcements.manage') }}" wire:navigate
                                   class="{{ request()->routeIs('announcements.manage') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                    </svg>
                                    <span>Kelola Pengumuman</span>
                                </a>
                                <a href="{{ route('schedules.manage') }}" wire:navigate
                                   class="{{ request()->routeIs('schedules.manage') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Kelola Jadwal</span>
                                </a>
                            </div>

                            <div class="pt-4 mt-4 border-t border-white/5">
                                <p class="px-3 text-[10px] font-semibold text-slate-500 uppercase tracking-widest mb-2">Penilaian &amp; Monitoring</p>
                                <a href="{{ route('dosen.submissions') }}" wire:navigate
                                   class="{{ request()->routeIs('dosen.submissions') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    <span>Penilaian Tugas</span>
                                </a>
                                <a href="{{ route('dosen.student-grades') }}" wire:navigate
                                   class="{{ request()->routeIs('dosen.student-grades') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                    <span>Nilai Mahasiswa</span>
                                </a>
                                <a href="{{ route('dosen.student-progress') }}" wire:navigate
                                   class="{{ request()->routeIs('dosen.student-progress') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Progress Mahasiswa</span>
                                </a>
                                <a href="{{ route('activity-log') }}" wire:navigate
                                   class="{{ request()->routeIs('activity-log') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                    </svg>
                                    <span>Riwayat Aktivitas</span>
                                </a>
                            </div>

                            <div class="pt-4 mt-4 border-t border-white/5">
                                <p class="px-3 text-[10px] font-semibold text-slate-500 uppercase tracking-widest mb-2">Referensi</p>
                                <a href="{{ route('users.index') }}?role=mahasiswa" wire:navigate
                                   class="{{ request()->routeIs('users.*') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                    <span>Daftar Mahasiswa</span>
                                </a>
                                <a href="{{ route('activity-log') }}" wire:navigate
                                   class="{{ request()->routeIs('activity-log') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                    </svg>
                                    <span>Riwayat Aktivitas</span>
                                </a>
                                <a href="{{ route('help') }}" wire:navigate
                                   class="{{ request()->routeIs('help') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Pusat Bantuan</span>
                                </a>
                            </div>

                            @if($isInCourse)
                            <div class="pt-4 mt-4 border-t border-white/5">
                                <p class="px-3 text-[10px] font-semibold text-slate-500 uppercase tracking-widest mb-2">Kursus Saat Ini</p>
                                <a href="{{ route('courses.show', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('courses.show') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Detail Mata Kuliah</span>
                                </a>
                                <a href="{{ route('courses.modules', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('courses.modules') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                    <span>Modul</span>
                                </a>
                                <a href="{{ route('courses.materials', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('courses.materials') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Materi</span>
                                </a>
                                <a href="{{ route('assignments.index', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('assignments.*') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                    </svg>
                                    <span>Tugas</span>
                                </a>
                                <a href="{{ route('quizzes.index', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('quizzes.*') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Kuis</span>
                                </a>
                                <a href="{{ route('forum.index', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('forum.*') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                    <span>Forum</span>
                                </a>
                                <a href="{{ route('courses.progress', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('courses.progress') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Progress Kelas</span>
                                </a>
                            </div>
                            @endif
                            @endif

                            {{-- ============= KURSUS SAAT INI (Mahasiswa) ============= --}}
                            @if($role === 'mahasiswa' && $isInCourse)
                            <div class="pt-4 mt-4 border-t border-white/5">
                                <p class="px-3 text-[10px] font-semibold text-slate-500 uppercase tracking-widest mb-2">Kursus Saat Ini</p>
                                <a href="{{ route('courses.show', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('courses.show') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Detail Mata Kuliah</span>
                                </a>
                                <a href="{{ route('courses.modules', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('courses.modules') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                    <span>Modul</span>
                                </a>
                                <a href="{{ route('courses.materials', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('courses.materials') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Materi</span>
                                </a>
                                <a href="{{ route('assignments.index', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('assignments.*') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                    </svg>
                                    <span>Tugas</span>
                                </a>
                                <a href="{{ route('quizzes.index', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('quizzes.*') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Kuis</span>
                                </a>
                                <a href="{{ route('forum.index', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('forum.*') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                    <span>Forum</span>
                                </a>
                                <a href="{{ route('courses.progress', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('courses.progress') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Progress Saya</span>
                                </a>
                            </div>
                            @endif

                            {{-- ============= ADMINISTRASI (Admin) ============= --}}
                            @if($role === 'admin')
                            <div class="pt-4 mt-4 border-t border-white/5">
                                <p class="px-3 text-[10px] font-semibold text-slate-500 uppercase tracking-widest mb-2">Manajemen</p>
                                <a href="{{ route('users.index') }}" wire:navigate
                                   class="{{ request()->routeIs('users.*') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                    <span>Manajemen User</span>
                                </a>
                                <a href="{{ route('users.index') }}?role=dosen" wire:navigate
                                   class="{{ request()->routeIs('users.*') && request()->query('role') === 'dosen' ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21v-2a4 4 0 00-4-4H9a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8z"/>
                                    </svg>
                                    <span>Manajemen Dosen</span>
                                </a>
                                <a href="{{ route('users.index') }}?role=mahasiswa" wire:navigate
                                   class="{{ request()->routeIs('users.*') && request()->query('role') === 'mahasiswa' ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                    <span>Manajemen Mahasiswa</span>
                                </a>
                                <a href="{{ route('courses.create') }}" wire:navigate
                                   class="{{ request()->routeIs('courses.create') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <span>Tambah Mata Kuliah</span>
                                </a>
                                <a href="{{ route('announcements.manage') }}" wire:navigate
                                   class="{{ request()->routeIs('announcements.manage') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                    </svg>
                                    <span>Kelola Pengumuman</span>
                                </a>
                                <a href="{{ route('schedules.manage') }}" wire:navigate
                                   class="{{ request()->routeIs('schedules.manage') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Kelola Jadwal</span>
                                </a>
                            </div>

                            <div class="pt-4 mt-4 border-t border-white/5">
                                <p class="px-3 text-[10px] font-semibold text-slate-500 uppercase tracking-widest mb-2">Laporan &amp; Monitor</p>
                                <a href="{{ route('courses.index') }}" wire:navigate
                                   class="{{ request()->routeIs('courses.index') && request()->query('report') === 'grades' ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span>Laporan Nilai</span>
                                </a>
                                <a href="{{ route('statistics') }}" wire:navigate
                                   class="{{ request()->routeIs('statistics') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                                    </svg>
                                    <span>Statistik Akademik</span>
                                </a>
                                <a href="{{ route('courses.index') }}" wire:navigate
                                   class="sidebar-link-inactive">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                    <span>Progress Mahasiswa</span>
                                </a>
                            </div>

                            <div class="pt-4 mt-4 border-t border-white/5">
                                <p class="px-3 text-[10px] font-semibold text-slate-500 uppercase tracking-widest mb-2">Sistem</p>
                                <a href="{{ route('settings') }}" wire:navigate
                                   class="{{ request()->routeIs('settings') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span>Pengaturan Sistem</span>
                                </a>
                                <a href="{{ route('admin.semesters') }}" wire:navigate
                                   class="{{ request()->routeIs('admin.semesters') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Kelola Semester</span>
                                </a>
                                <a href="{{ route('activity-log') }}" wire:navigate
                                   class="{{ request()->routeIs('activity-log') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Log Aktivitas</span>
                                </a>
                                <a href="{{ route('backup-manager') }}" wire:navigate
                                   class="{{ request()->routeIs('backup-manager') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    <span>Backup &amp; Restore</span>
                                </a>
                                <a href="{{ route('help') }}" wire:navigate
                                   class="{{ request()->routeIs('help') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Pusat Bantuan</span>
                                </a>
                            </div>

                            @if($isInCourse)
                            <div class="pt-4 mt-4 border-t border-white/5">
                                <p class="px-3 text-[10px] font-semibold text-slate-500 uppercase tracking-widest mb-2">Kursus Saat Ini</p>
                                <a href="{{ route('courses.show', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('courses.show') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Detail Mata Kuliah</span>
                                </a>
                                <a href="{{ route('courses.modules', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('courses.modules') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                    <span>Modul</span>
                                </a>
                                <a href="{{ route('courses.materials', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('courses.materials') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Materi</span>
                                </a>
                                <a href="{{ route('assignments.index', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('assignments.*') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                    </svg>
                                    <span>Tugas</span>
                                </a>
                                <a href="{{ route('quizzes.index', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('quizzes.*') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Kuis</span>
                                </a>
                                <a href="{{ route('forum.index', $currentCourseId) }}" wire:navigate
                                   class="{{ request()->routeIs('forum.*') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                    <span>Forum</span>
                                </a>
                            </div>
                            @endif
                            @endif

                        </nav>

                        {{-- User Profile --}}
                        <div class="px-3 py-4 border-t border-white/5">
                            <div class="flex items-center gap-3 px-2 mb-3">
                                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center text-white text-sm font-bold flex-shrink-0 shadow-lg shadow-primary-500/10">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-[11px] text-slate-400 capitalize">{{ Auth::user()->role }}</p>
                                </div>
                            </div>
                            <a href="{{ route('profile.edit') }}" wire:navigate
                               class="flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-slate-300 hover:text-white hover:bg-white/5 rounded-xl transition-all duration-150 mb-1">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span>Profil Saya</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-red-300 hover:text-red-200 hover:bg-red-500/10 rounded-xl transition-all duration-150">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </aside>

                {{-- Main Content --}}
                <div class="flex-1 flex flex-col overflow-y-auto bg-slate-50">
                    {{-- Header --}}
                    <header class="bg-white/80 backdrop-blur-lg border-b border-slate-100 px-5 py-3 flex items-center justify-between md:justify-end sticky top-0 z-30">
                        <button @click="sidebarOpen = !sidebarOpen" class="md:hidden p-2 text-slate-500 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <div class="flex items-center gap-2">
                            @livewire('notification-bell')
                            <a href="{{ route('profile.edit') }}" wire:navigate
                               class="p-2 text-slate-500 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </a>
                        </div>
                    </header>

                    {{-- Content --}}
                    <div class="p-5 md:p-8 flex-1 animate-fade-in">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        @else
            <main>
                {{ $slot }}
            </main>
        @endauth
    </div>
    @stack('modals')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('countdownTimer', (initialSeconds) => ({
                seconds: initialSeconds,
                interval: null,
                formatted: '',
                update() {
                    if (this.seconds <= 0) {
                        this.formatted = '00:00';
                        clearInterval(this.interval);
                        return;
                    }
                    const m = Math.floor(this.seconds / 60);
                    const s = this.seconds % 60;
                    this.formatted = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
                },
                start() {
                    this.update();
                    this.interval = setInterval(() => {
                        this.seconds--;
                        this.update();
                    }, 1000);
                }
            }));
        });
    </script>
</body>
</html>
