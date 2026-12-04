<x-app-layout title="Messages - {{ $otherUser->name }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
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
                           class="block p-4 hover:bg-gray-50 transition-colors {{ $user->id === $otherUser->id ? 'bg-blue-50 border-l-4 border-ddu-blue' : '' }}">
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
                                    <p class="text-xs text-gray-500 truncate">{{ $lastMsg ? Str::limit($lastMsg->body, 40) : 'No messages yet' }}</p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-2 bg-white rounded-xl shadow overflow-hidden flex flex-col" style="height: 600px;">
                <div class="p-4 border-b border-gray-200 bg-ddu-blue text-white flex items-center">
                    <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center font-bold text-sm mr-3">
                        {{ substr($otherUser->name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="font-bold text-sm">{{ $otherUser->name }}</h3>
                        <span class="text-xs text-blue-200">{{ ucfirst($otherUser->role) }}</span>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-4 space-y-3 bg-gray-50">
                    @foreach($messages as $msg)
                        @php
                            $isOwn = $msg->sender_id === auth()->id();
                        @endphp
                        <div class="flex {{ $isOwn ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-xs lg:max-w-md {{ $isOwn ? 'bg-ddu-blue text-white' : 'bg-white border border-gray-200' }} rounded-xl px-4 py-2 shadow-sm">
                                <p class="text-sm whitespace-pre-line {{ $isOwn ? 'text-white' : 'text-gray-700' }}">{{ $msg->body }}</p>
                                <p class="text-xs {{ $isOwn ? 'text-blue-200' : 'text-gray-400' }} mt-1">{{ $msg->created_at->format('g:i A') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="p-4 border-t border-gray-200 bg-white">
                    <form method="POST" action="{{ route('student.messages.send', $otherUser) }}" class="flex gap-3">
                        @csrf
                        <input type="text" name="body" required placeholder="Type your message..."
                               class="flex-1 rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue text-sm">
                        <button type="submit" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-4 py-2 rounded-lg font-bold text-sm transition-all">
                            Send
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
