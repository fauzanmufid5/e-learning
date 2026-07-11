<div>
    <div class="mb-8">
        <h1 class="text-2xl font-heading font-bold text-slate-800">Pusat Bantuan</h1>
        <p class="text-sm text-slate-500 mt-1">Panduan menggunakan platform E-Learning</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
        <div class="card-hover p-5 text-center">
            <div class="w-12 h-12 rounded-xl bg-primary-100 flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <h3 class="text-sm font-heading font-bold text-slate-700 mb-1">Mata Kuliah</h3>
            <p class="text-xs text-slate-400">Pelajari cara mendaftar dan mengelola mata kuliah</p>
        </div>
        <div class="card-hover p-5 text-center">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
            <h3 class="text-sm font-heading font-bold text-slate-700 mb-1">Tugas</h3>
            <p class="text-xs text-slate-400">Panduan mengumpulkan dan menilai tugas</p>
        </div>
        <div class="card-hover p-5 text-center">
            <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="text-sm font-heading font-bold text-slate-700 mb-1">Kuis</h3>
            <p class="text-xs text-slate-400">Cara mengerjakan dan membuat kuis online</p>
        </div>
    </div>

    <div class="card p-6 mb-5">
        <h2 class="section-title mb-4">Pertanyaan Umum</h2>
        <div class="space-y-4" x-data="{ active: null }">
            <div class="border border-slate-100 rounded-xl overflow-hidden">
                <button @click="active = active === 1 ? null : 1" class="w-full flex items-center justify-between p-4 text-left hover:bg-slate-50 transition">
                    <span class="text-sm font-medium text-slate-700">Bagaimana cara mendaftar mata kuliah?</span>
                    <svg class="w-4 h-4 text-slate-400 transition-transform" :class="active === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="active === 1" x-cloak class="px-4 pb-4 text-sm text-slate-500 leading-relaxed">
                    Mahasiswa dapat mendaftar mata kuliah dengan masuk ke halaman Mata Kuliah, kemudian klik tombol "Daftar" pada mata kuliah yang tersedia. Admin atau dosen juga dapat mendaftarkan mahasiswa secara manual.
                </div>
            </div>
            <div class="border border-slate-100 rounded-xl overflow-hidden">
                <button @click="active = active === 2 ? null : 2" class="w-full flex items-center justify-between p-4 text-left hover:bg-slate-50 transition">
                    <span class="text-sm font-medium text-slate-700">Bagaimana cara mengumpulkan tugas?</span>
                    <svg class="w-4 h-4 text-slate-400 transition-transform" :class="active === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="active === 2" x-cloak class="px-4 pb-4 text-sm text-slate-500 leading-relaxed">
                    Buka halaman tugas pada mata kuliah yang tersedia, klik "Kumpulkan", upload file tugas Anda, lalu klik submit. Pastikan file tidak melebihi batas ukuran yang ditentukan.
                </div>
            </div>
            <div class="border border-slate-100 rounded-xl overflow-hidden">
                <button @click="active = active === 3 ? null : 3" class="w-full flex items-center justify-between p-4 text-left hover:bg-slate-50 transition">
                    <span class="text-sm font-medium text-slate-700">Bagaimana cara melihat nilai?</span>
                    <svg class="w-4 h-4 text-slate-400 transition-transform" :class="active === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="active === 3" x-cloak class="px-4 pb-4 text-sm text-slate-500 leading-relaxed">
                    Mahasiswa dapat melihat nilai melalui halaman "Nilai & Transkrip" di sidebar. Nilai akan muncul setelah dosen melakukan penilaian pada tugas yang telah dikumpulkan.
                </div>
            </div>
            <div class="border border-slate-100 rounded-xl overflow-hidden">
                <button @click="active = active === 4 ? null : 4" class="w-full flex items-center justify-between p-4 text-left hover:bg-slate-50 transition">
                    <span class="text-sm font-medium text-slate-700">Bagaimana cara membuat tugas baru?</span>
                    <svg class="w-4 h-4 text-slate-400 transition-transform" :class="active === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="active === 4" x-cloak class="px-4 pb-4 text-sm text-slate-500 leading-relaxed">
                    Dosen dapat membuat tugas baru dengan masuk ke halaman detail mata kuliah, pilih tab "Tugas", lalu klik "Buat Tugas". Isi judul, deskripsi, deadline, dan bobot nilai.
                </div>
            </div>
            <div class="border border-slate-100 rounded-xl overflow-hidden">
                <button @click="active = active === 5 ? null : 5" class="w-full flex items-center justify-between p-4 text-left hover:bg-slate-50 transition">
                    <span class="text-sm font-medium text-slate-700">Bagaimana cara bergabung ke forum diskusi?</span>
                    <svg class="w-4 h-4 text-slate-400 transition-transform" :class="active === 5 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="active === 5" x-cloak class="px-4 pb-4 text-sm text-slate-500 leading-relaxed">
                    Buka halaman forum pada mata kuliah yang tersedia. Anda dapat membuat thread baru untuk diskusi atau membalas thread yang sudah ada. Forum dapat digunakan oleh mahasiswa dan dosen.
                </div>
            </div>
        </div>
    </div>

    <div class="card p-6 bg-gradient-to-br from-primary-50 to-white border-primary-100">
        <div class="flex items-start gap-4">
            <div class="w-10 h-10 rounded-xl bg-primary-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-heading font-bold text-slate-700 mb-1">Butuh Bantuan Lebih Lanjut?</h3>
                <p class="text-sm text-slate-500">Hubungi administrator melalui email atau portal bantuan untuk pertanyaan lebih lanjut.</p>
            </div>
        </div>
    </div>
</div>
