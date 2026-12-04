<x-app-layout title="Create Course">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('admin.courses.index') }}" class="text-ddu-blue hover:underline text-sm mb-4 inline-block">← Back to Courses</a>
        <h1 class="font-serif text-3xl font-bold text-gray-900 mb-6">Create New Course</h1>

        <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-ddu-blue">
            <form method="POST" action="{{ route('admin.courses.store') }}">
                @csrf
                @include('admin.courses._form')
            </form>
        </div>
    </div>
</x-app-layout>
