<div>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-white">Statistik</h2>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-gradient-to-br from-primary-500/20 to-purple-600/20 rounded-xl border border-primary-500/30 p-4">
            <p class="text-gray-400 text-xs mb-1">Total Kursus</p>
            <p class="text-2xl font-bold text-white">{{ $totalCourses }}</p>
        </div>
        <div class="bg-gradient-to-br from-emerald-500/20 to-teal-600/20 rounded-xl border border-emerald-500/30 p-4">
            <p class="text-gray-400 text-xs mb-1">Mahasiswa</p>
            <p class="text-2xl font-bold text-white">{{ $totalStudents }}</p>
        </div>
        <div class="bg-gradient-to-br from-amber-500/20 to-orange-600/20 rounded-xl border border-amber-500/30 p-4">
            <p class="text-gray-400 text-xs mb-1">Dosen</p>
            <p class="text-2xl font-bold text-white">{{ $totalDosen }}</p>
        </div>
        <div class="bg-gradient-to-br from-rose-500/20 to-pink-600/20 rounded-xl border border-rose-500/30 p-4">
            <p class="text-gray-400 text-xs mb-1">Rata-rata Nilai</p>
            <p class="text-2xl font-bold text-white">{{ $averageScore }}</p>
        </div>
        <div class="bg-gradient-to-br from-blue-500/20 to-cyan-600/20 rounded-xl border border-blue-500/30 p-4">
            <p class="text-gray-400 text-xs mb-1">Pengumpulan Tugas</p>
            <p class="text-2xl font-bold text-white">{{ $totalSubmissions }}</p>
        </div>
        <div class="bg-gradient-to-br from-violet-500/20 to-indigo-600/20 rounded-xl border border-violet-500/30 p-4">
            <p class="text-gray-400 text-xs mb-1">Percobaan Kuis</p>
            <p class="text-2xl font-bold text-white">{{ $totalQuizAttempts }}</p>
        </div>
        <div class="bg-gradient-to-br from-teal-500/20 to-emerald-600/20 rounded-xl border border-teal-500/30 p-4">
            <p class="text-gray-400 text-xs mb-1">Forum Thread</p>
            <p class="text-2xl font-bold text-white">{{ $totalForumThreads }}</p>
        </div>
        <div class="bg-gradient-to-br from-orange-500/20 to-amber-600/20 rounded-xl border border-orange-500/30 p-4">
            <p class="text-gray-400 text-xs mb-1">Balasan Forum</p>
            <p class="text-2xl font-bold text-white">{{ $totalForumReplies }}</p>
        </div>
    </div>

    <div class="bg-white/5 backdrop-blur-sm rounded-xl border border-white/10 overflow-hidden">
        <div class="p-4 border-b border-white/10">
            <h3 class="text-white font-semibold">Statistik per Kursus</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/10">
                        <th class="text-left p-4 text-gray-400 font-medium">Kursus</th>
                        <th class="text-center p-4 text-gray-400 font-medium">Mahasiswa</th>
                        <th class="text-center p-4 text-gray-400 font-medium">Tugas</th>
                        <th class="text-center p-4 text-gray-400 font-medium">Kuis</th>
                        <th class="text-center p-4 text-gray-400 font-medium">Forum</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($courseStats as $stat)
                        <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                            <td class="p-4 text-white">{{ $stat['name'] }}</td>
                            <td class="p-4 text-center text-gray-300">{{ $stat['students'] }}</td>
                            <td class="p-4 text-center text-gray-300">{{ $stat['assignments'] }}</td>
                            <td class="p-4 text-center text-gray-300">{{ $stat['quizzes'] }}</td>
                            <td class="p-4 text-center text-gray-300">{{ $stat['threads'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
