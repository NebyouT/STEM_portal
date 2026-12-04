<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-ddu-dark">✏️ Edit: {{ $template->name }}</h1>
            <p class="text-gray-500 mt-1">Update certificate template design and text</p>
        </div>

        <form method="POST" action="{{ route('admin.certificates.templates.update', $template) }}">
            @csrf @method('PATCH')
            @include('admin.certificates.templates._form')

            <div class="mt-8 flex items-center justify-between pt-6 border-t border-gray-200">
                <a href="{{ route('admin.certificates.templates.index') }}" class="text-gray-500 hover:text-ddu-blue text-sm">← Back to Templates</a>
                <div class="flex gap-3">
                    <a href="{{ route('admin.certificates.templates.preview', $template) }}" class="bg-gray-100 text-gray-600 hover:bg-gray-200 px-6 py-3 rounded-lg font-bold transition-all">
                        👁️ Preview
                    </a>
                    <button type="submit" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-8 py-3 rounded-lg font-bold transition-all">
                        💾 Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
