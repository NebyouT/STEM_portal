<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-ddu-dark">🎨 Create Certificate Template</h1>
            <p class="text-gray-500 mt-1">Design a new certificate layout for your courses</p>
        </div>

        <form method="POST" action="{{ route('admin.certificates.templates.store') }}">
            @csrf
            @include('admin.certificates.templates._form')

            <div class="mt-8 flex items-center justify-between pt-6 border-t border-gray-200">
                <a href="{{ route('admin.certificates.templates.index') }}" class="text-gray-500 hover:text-ddu-blue text-sm">← Back to Templates</a>
                <button type="submit" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-8 py-3 rounded-lg font-bold transition-all">
                    💾 Create Template
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
