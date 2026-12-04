<x-app-layout title="Edit Course - {{ $course->title }}">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('admin.courses.show', $course) }}" class="text-ddu-blue hover:underline text-sm mb-4 inline-block">← Back to {{ $course->title }}</a>
        <h1 class="font-serif text-3xl font-bold text-gray-900 mb-6">Edit Course</h1>

        <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-ddu-yellow">
            <form method="POST" action="{{ route('admin.courses.update', $course) }}">
                @csrf
                @method('PATCH')
                @include('admin.courses._form')
            </form>
        </div>
    </div>
</x-app-layout>
