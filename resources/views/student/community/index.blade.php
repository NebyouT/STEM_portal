<x-app-layout title="Community">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="font-serif text-3xl font-bold text-ddu-dark mb-2">Community Feed</h1>
        <p class="text-gray-600 mb-8">Share ideas, ask questions, and connect with your peers.</p>

        <div class="bg-white rounded-xl shadow p-6 mb-8 border-t-4 border-ddu-blue">
            <h3 class="font-bold text-ddu-dark mb-3">Share something with the community</h3>
            <form method="POST" action="{{ route('student.community.store') }}">
                @csrf
                <input type="text" name="title" placeholder="Post title (optional)" value="{{ old('title') }}"
                       class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue mb-3">
                <textarea name="body" rows="3" required placeholder="What's on your mind?"
                          class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue mb-3">{{ old('body') }}</textarea>
                <div class="flex items-center justify-between">
                    <select name="category" class="rounded-lg border-gray-300 text-sm focus:border-ddu-blue focus:ring-ddu-blue">
                        <option value="discussion">💬 Discussion</option>
                        <option value="resource">📚 Resource</option>
                        <option value="showcase">🎨 Showcase</option>
                    </select>
                    <button type="submit" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-6 py-2 rounded-lg font-bold text-sm transition-all">
                        Post
                    </button>
                </div>
            </form>
        </div>

        <div class="space-y-4">
            @forelse($posts as $post)
            <div class="bg-white rounded-xl shadow p-6 {{ $post->pinned ? 'border-l-4 border-ddu-yellow' : '' }}">
                @if($post->pinned)
                    <span class="text-xs text-ddu-bronze font-medium">📌 Pinned</span>
                @endif
                <div class="flex items-start justify-between">
                    <div class="flex items-center mb-2">
                        <div class="w-10 h-10 bg-ddu-blue rounded-full flex items-center justify-center text-white font-bold text-sm mr-3">
                            {{ substr($post->user->name, 0, 1) }}
                        </div>
                        <div>
                            <h4 class="font-medium text-ddu-dark">{{ $post->user->name }}</h4>
                            <span class="text-xs text-gray-500">{{ $post->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded">
                        {{ ucfirst($post->category) }}
                    </span>
                </div>

                @if($post->title)
                    <h3 class="font-serif text-lg font-bold text-ddu-dark mt-3">{{ $post->title }}</h3>
                @endif
                <p class="text-gray-700 mt-2 whitespace-pre-line">{{ Str::limit($post->body, 300) }}</p>

                <div class="flex items-center mt-4 pt-3 border-t border-gray-100 text-sm text-gray-500">
                    <a href="{{ route('student.community.show', $post) }}" class="hover:text-ddu-blue transition-colors">
                        💬 {{ $post->comments->count() }} {{ Str::plural('comment', $post->comments->count()) }}
                    </a>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-xl shadow p-12 text-center">
                <div class="text-5xl mb-4">💬</div>
                <h3 class="font-serif text-xl font-bold text-ddu-dark mb-2">No Posts Yet</h3>
                <p class="text-gray-500">Be the first to start a discussion!</p>
            </div>
            @endforelse
        </div>

        <div class="mt-6">{{ $posts->links() }}</div>
    </div>
</x-app-layout>
