<x-app-layout title="{{ $project->title }}">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('admin.coming-soon.index') }}" class="text-ddu-blue hover:underline text-sm mb-4 inline-block">← Back</a>

        <div class="bg-white rounded-xl shadow-lg p-8 mb-6">
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="font-serif text-2xl font-bold text-ddu-dark">{{ $project->title }}</h1>
                    <div class="flex items-center space-x-3 text-sm text-gray-500 mt-2">
                        <span class="capitalize bg-gray-100 px-2 py-1 rounded">{{ $project->type }}</span>
                        @if($project->expected_date)
                            <span>Expected: {{ $project->expected_date->format('M j, Y') }}</span>
                        @endif
                    </div>
                </div>
                <a href="{{ route('admin.coming-soon.edit', $project) }}" class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg text-sm font-medium">Edit</a>
            </div>
            @if($project->description)
                <p class="text-gray-600 mt-4">{{ $project->description }}</p>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="font-serif text-xl font-bold text-ddu-dark mb-4">Registrations ({{ $project->registrations_count }})</h2>
            @if($project->registrations->count())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left px-4 py-2 font-medium text-gray-500">Name</th>
                                <th class="text-left px-4 py-2 font-medium text-gray-500">Email</th>
                                <th class="text-left px-4 py-2 font-medium text-gray-500">Phone</th>
                                <th class="text-left px-4 py-2 font-medium text-gray-500">Note</th>
                                <th class="text-left px-4 py-2 font-medium text-gray-500">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($project->registrations as $reg)
                            <tr>
                                <td class="px-4 py-3 font-medium text-ddu-dark">{{ $reg->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $reg->email }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $reg->phone ?: '-' }}</td>
                                <td class="px-4 py-3 text-gray-500 text-xs">{{ Str::limit($reg->interest_note, 60) }}</td>
                                <td class="px-4 py-3 text-gray-400 text-xs">{{ $reg->created_at->diffForHumans() }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-400 text-sm">No registrations yet.</p>
            @endif
        </div>
    </div>
</x-app-layout>
