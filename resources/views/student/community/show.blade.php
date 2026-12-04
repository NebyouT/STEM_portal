<x-app-layout title="{{ $post->title ?? 'Post' }}">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('student.community.index') }}" class="text-ddu-blue hover:underline text-sm mb-4 inline-block">← Back to Community</a>

        <div class="bg-white rounded-xl shadow-lg p-8 mb-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-ddu-blue rounded-full flex items-center justify-center text-white font-bold text-lg mr-4">
                    {{ substr($post->user->name, 0, 1) }}
                </div>
                <div>
                    <h3 class="font-medium text-ddu-dark">{{ $post->user->name }}</h3>
                    <span class="text-xs text-gray-500">{{ $post->created_at->diffForHumans() }} • {{ ucfirst($post->category) }}</span>
                </div>
            </div>

            @if($post->title)
                <h1 class="font-serif text-2xl font-bold text-ddu-dark mb-3">{{ $post->title }}</h1>
            @endif
            <div class="text-gray-700 whitespace-pre-line leading-relaxed">{{ $post->body }}</div>
        </div>

        <div class="bg-white rounded-xl shadow p-6 mb-6">
            <h3 class="font-bold text-ddu-dark mb-4">💬 Comments ({{ $post->comments->count() }})</h3>

            @if($post->comments->count())
                <div class="space-y-4">
                    @foreach($post->comments as $comment)
                    <div class="border-l-2 border-ddu-yellow pl-4">
                        <div class="flex items-center mb-1">
                            <div class="w-6 h-6 bg-ddu-blue rounded-full flex items-center justify-center text-white text-xs font-bold mr-2">
                                {{ substr($comment->user->name, 0, 1) }}
                            </div>
                            <span class="text-sm font-medium text-ddu-dark">{{ $comment->user->name }}</span>
                            <span class="text-xs text-gray-500 ml-2">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-gray-700 text-sm ml-8 whitespace-pre-line">{{ $comment->body }}</p>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-400 text-sm mb-4">No comments yet. Start the conversation!</p>
            @endif

            <form method="POST" action="{{ route('student.community.comment', $post) }}" class="mt-6 pt-4 border-t border-gray-200">
                @csrf
                <textarea name="body" rows="2" required placeholder="Write a comment..."
                          class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue mb-2 text-sm"></textarea>
                <button type="submit" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-4 py-2 rounded-lg text-sm font-bold">
                    Post Comment
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
