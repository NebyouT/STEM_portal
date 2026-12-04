<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-ddu-dark">🔔 Notifications</h1>
            @if($notifications->count() > 0)
                <form method="POST" action="{{ route('student.notifications.mark-all-read') }}">
                    @csrf
                    <button type="submit" class="text-sm text-ddu-blue hover:underline">Mark all as read</button>
                </form>
            @endif
        </div>

        @if($notifications->count() === 0)
            <div class="bg-white rounded-lg border border-gray-200 p-12 text-center">
                <p class="text-gray-400 text-lg">No notifications yet.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($notifications as $notif)
                    <div class="bg-white rounded-lg border {{ $notif->read ? 'border-gray-200' : 'border-ddu-blue shadow-sm' }} p-4 flex items-start gap-4 transition-all">
                        <div class="flex-shrink-0 mt-1">
                            @if($notif->type === 'application_accepted')
                                <span class="text-2xl">🎉</span>
                            @elseif($notif->type === 'application_rejected')
                                <span class="text-2xl">📋</span>
                            @elseif($notif->type === 'certificate_issued')
                                <span class="text-2xl">🏆</span>
                            @elseif($notif->type === 'announcement')
                                <span class="text-2xl">📢</span>
                            @else
                                <span class="text-2xl">🔔</span>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <h3 class="font-semibold text-ddu-dark {{ $notif->read ? 'text-gray-600' : '' }}">{{ $notif->title }}</h3>
                                @if(!$notif->read)
                                    <span class="inline-block w-2 h-2 bg-ddu-blue rounded-full"></span>
                                @endif
                            </div>
                            <p class="text-sm text-gray-600 mt-1">{{ $notif->message }}</p>
                            <div class="flex items-center gap-4 mt-2">
                                <span class="text-xs text-gray-400">{{ $notif->created_at->diffForHumans() }}</span>
                                @if($notif->link)
                                    <a href="{{ route('student.notifications.mark-read', $notif) }}" class="text-xs text-ddu-blue hover:underline font-medium">
                                        View →
                                    </a>
                                @elseif(!$notif->read)
                                    <form method="POST" action="{{ route('student.notifications.mark-read', $notif) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-xs text-gray-500 hover:underline">Mark as read</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
