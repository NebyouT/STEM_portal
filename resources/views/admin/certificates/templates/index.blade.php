<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-ddu-dark">🎨 Certificate Templates</h1>
                <p class="text-gray-500 mt-1">Design and manage certificate templates for your courses</p>
            </div>
            <a href="{{ route('admin.certificates.templates.create') }}" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-5 py-2 rounded-lg font-bold transition-all">
                + New Template
            </a>
        </div>

        @if($templates->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($templates as $template)
                    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg transition-all">
                        {{-- Color Preview Strip --}}
                        <div class="h-3" style="background: linear-gradient(90deg, {{ $template->primary_color }} 50%, {{ $template->secondary_color }} 50%)"></div>

                        <div class="p-5">
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="font-bold text-ddu-dark">{{ $template->name }}</h3>
                                @if($template->is_active)
                                    <span class="px-2 py-1 rounded-full text-xs font-bold bg-ddu-green-50 text-ddu-green">Active</span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-500">Draft</span>
                                @endif
                            </div>

                            @if($template->course)
                                <p class="text-sm text-gray-500 mb-2">📚 {{ $template->course->title }}</p>
                            @else
                                <p class="text-sm text-gray-500 mb-2">📚 All courses</p>
                            @endif

                            <div class="flex items-center gap-2 mb-3 text-xs text-gray-400">
                                <span>Style: {{ ucfirst($template->bg_style) }}</span>
                                <span>•</span>
                                <span>{{ $template->certificates->count() }} issued</span>
                            </div>

                            {{-- Color swatches --}}
                            <div class="flex items-center gap-2 mb-4">
                                <div class="w-5 h-5 rounded-full border border-gray-200" style="background-color: {{ $template->primary_color }}"></div>
                                <div class="w-5 h-5 rounded-full border border-gray-200" style="background-color: {{ $template->secondary_color }}"></div>
                                <div class="w-5 h-5 rounded-full border border-gray-200" style="background-color: {{ $template->accent_color }}"></div>
                                <span class="text-xs text-gray-400">Colors</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.certificates.templates.preview', $template) }}" class="flex-1 text-center bg-ddu-blue-50 text-ddu-blue hover:bg-ddu-blue-100 px-3 py-2 rounded-lg text-sm font-medium transition-colors">
                                    Preview
                                </a>
                                <a href="{{ route('admin.certificates.templates.edit', $template) }}" class="flex-1 text-center bg-gray-100 text-gray-600 hover:bg-gray-200 px-3 py-2 rounded-lg text-sm font-medium transition-colors">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.certificates.templates.destroy', $template) }}" onsubmit="return confirm('Delete this template?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:bg-red-50 px-3 py-2 rounded-lg text-sm transition-colors">🗑️</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-xl border border-gray-200 p-12 text-center">
                <span class="text-5xl block mb-4">🎨</span>
                <h3 class="text-lg font-bold text-ddu-dark mb-2">No templates yet</h3>
                <p class="text-gray-500 mb-4">Create your first certificate template to get started.</p>
                <a href="{{ route('admin.certificates.templates.create') }}" class="inline-block bg-ddu-blue text-white hover:bg-ddu-blue-dark px-5 py-2 rounded-lg font-bold transition-all">
                    Create Template →
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
