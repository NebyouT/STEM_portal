<x-app-layout title="Coming Soon">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="font-serif text-3xl font-bold text-ddu-dark">Coming Soon</h1>
                <p class="text-gray-600 mt-1">Manage upcoming projects, courses, and programs.</p>
            </div>
            <a href="{{ route('admin.coming-soon.create') }}" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-6 py-3 rounded-lg font-bold transition-all">
                + Add Item
            </a>
        </div>

        <div class="space-y-4">
            @forelse($projects as $project)
            <div class="bg-white rounded-xl shadow p-6 flex items-center justify-between {{ !$project->visible ? 'opacity-60' : '' }}">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-ddu-yellow rounded-lg flex items-center justify-center text-ddu-blue font-bold text-lg mr-4">
                        @if($project->type === 'course') 📚 @elseif($project->type === 'program') 🚀 @else 💡 @endif
                    </div>
                    <div>
                        <h3 class="font-bold text-ddu-dark">{{ $project->title }}</h3>
                        <div class="flex items-center space-x-3 text-sm text-gray-500 mt-1">
                            <span class="capitalize">{{ $project->type }}</span>
                            @if($project->expected_date)
                                <span>Expected: {{ $project->expected_date->format('M j, Y') }}</span>
                            @endif
                            @if($project->accepting_registrations)
                                <span class="text-ddu-green font-medium">{{ $project->registrations_count }} registrations</span>
                            @endif
                            @if(!$project->visible)
                                <span class="text-gray-400">Hidden</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.coming-soon.show', $project) }}" class="text-ddu-blue hover:underline text-sm">View</a>
                    <a href="{{ route('admin.coming-soon.edit', $project) }}" class="text-ddu-dark hover:underline text-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.coming-soon.destroy', $project) }}" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:text-red-700 text-sm">Delete</button>
                    </form>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-xl shadow p-12 text-center">
                <div class="text-5xl mb-4">🚀</div>
                <h3 class="font-serif text-xl font-bold text-ddu-dark mb-2">Nothing Coming Soon Yet</h3>
                <a href="{{ route('admin.coming-soon.create') }}" class="text-ddu-blue hover:underline font-medium">Add the first item →</a>
            </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
