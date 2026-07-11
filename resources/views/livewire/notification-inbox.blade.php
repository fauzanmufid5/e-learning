<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-heading font-bold text-white">Inbox Notifikasi</h1>
            <p class="text-sm text-slate-400 mt-1">Semua notifikasi Anda</p>
        </div>
        <button wire:click="markAllAsRead" class="btn-secondary btn-sm">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Tandai Semua Dibaca
        </button>
    </div>

    <div class="flex gap-2 mb-5">
        <button wire:click="setFilter('all')" class="{{ $filter === 'all' ? 'btn-primary' : 'btn-secondary' }} btn-sm">Semua</button>
        <button wire:click="setFilter('unread')" class="{{ $filter === 'unread' ? 'btn-primary' : 'btn-secondary' }} btn-sm">Belum Dibaca</button>
        <button wire:click="setFilter('read')" class="{{ $filter === 'read' ? 'btn-primary' : 'btn-secondary' }} btn-sm">Sudah Dibaca</button>
    </div>

    @if($notifications->isEmpty())
        <div class="card p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            <p class="text-slate-400">Tidak ada notifikasi</p>
        </div>
    @else
        <div class="space-y-2">
            @foreach($notifications as $notification)
                @php
                    $type = $notification->type;
                    $data = $notification->data;
                    $isUnread = is_null($notification->read_at);

                    if ($type === 'App\\Notifications\\GradeReleased') {
                        $iconColor = 'emerald';
                        $iconLabel = 'Nilai';
                        $iconPath = 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z';
                        $url = route('student.grades');
                    } elseif ($type === 'App\\Notifications\\NewAssignment') {
                        $iconColor = 'blue';
                        $iconLabel = 'Tugas';
                        $iconPath = 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4';
                        $url = isset($data['course_id'], $data['assignment_id']) ? route('assignments.show', [$data['course_id'], $data['assignment_id']]) : null;
                    } elseif ($type === 'App\\Notifications\\NewSubmission') {
                        $iconColor = 'violet';
                        $iconLabel = 'Submission';
                        $iconPath = 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z';
                        $url = isset($data['course_id'], $data['assignment_id']) ? route('submissions.index', [$data['course_id'], $data['assignment_id']]) : null;
                    } elseif ($type === 'App\\Notifications\\QuizReminder') {
                        $iconColor = 'amber';
                        $iconLabel = 'Kuis';
                        $iconPath = 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z';
                        $url = isset($data['course_id'], $data['quiz_id']) ? route('quizzes.take', [$data['course_id'], $data['quiz_id']]) : null;
                    } else {
                        $iconColor = 'slate';
                        $iconLabel = 'Notifikasi';
                        $iconPath = 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9';
                        $url = null;
                    }

                    $message = $data['message'] ?? 'Notifikasi baru';
                @endphp
                <div class="card p-4 {{ $isUnread ? 'border-l-4 border-l-primary-500 bg-primary-50/20' : '' }} hover:shadow-md transition-all duration-200">
                    <div class="flex items-start gap-4">
                        <div class="shrink-0 w-10 h-10 rounded-full bg-{{ $iconColor }}-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-{{ $iconColor }}-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $iconPath }}"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-0.5">
                                <span class="badge badge-{{ $iconColor }} text-xs">{{ $iconLabel }}</span>
                                @if($isUnread)
                                    <span class="w-2 h-2 rounded-full bg-primary-500"></span>
                                @endif
                            </div>
                            @if($url)
                                <a href="{{ $url }}" class="text-sm font-medium text-slate-800 hover:text-primary-600 transition">
                                    {{ $message }}
                                </a>
                            @else
                                <p class="text-sm font-medium text-slate-800">{{ $message }}</p>
                            @endif
                            <p class="text-xs text-slate-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="flex items-center gap-1 shrink-0">
                            @if($isUnread)
                                <button wire:click="markAsRead('{{ $notification->id }}')" class="btn-ghost btn-xs text-xs">Tandai Dibaca</button>
                            @endif
                            <button wire:click="deleteNotification('{{ $notification->id }}')" class="btn-ghost btn-xs text-red-500 hover:bg-red-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-5">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
