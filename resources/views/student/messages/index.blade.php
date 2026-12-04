<x-app-layout title="Messages">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="font-serif text-3xl font-bold text-ddu-dark mb-2">Messages</h1>
        <p class="text-gray-600 mb-8">Communicate with your instructors and mentors.</p>

        <div class="grid lg:grid-cols-3 gap-8">
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <div class="p-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-bold text-ddu-dark text-sm">Conversations</h3>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach($otherUsers as $user)
                        @php
                            $lastMsg = $conversations->has($user->id) ? $conversations[$user->id]->last() : null;
                        @endphp
                        <a href="{{ route('student.messages.show', $user) }}"
                           class="block p-4 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-ddu-blue rounded-full flex items-center justify-center text-white font-bold text-sm mr-3">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between">
                                        <h4 class="font-medium text-ddu-dark text-sm">{{ $user->name }}</h4>
                                        @if($lastMsg)
                                            <span class="text-xs text-gray-400">{{ $lastMsg->created_at->diffForHumans() }}</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-gray-500 truncate">{{ $user->role === 'lecturer' ? '👨‍🏫 Instructor' : '👨‍💼 Admin' }} • {{ $lastMsg ? Str::limit($lastMsg->body, 40) : 'No messages yet' }}</p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-2 bg-white rounded-xl shadow p-12 text-center">
                <div class="text-5xl mb-4">✉️</div>
                <h3 class="font-serif text-xl font-bold text-ddu-dark mb-2">Select a Conversation</h3>
                <p class="text-gray-500">Choose a conversation from the left to start messaging.</p>
            </div>
        </div>
    </div>
</x-app-layout>
