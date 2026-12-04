<x-app-layout title="Add Coming Soon Item">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('admin.coming-soon.index') }}" class="text-ddu-blue hover:underline text-sm mb-4 inline-block">← Back</a>
        <h1 class="font-serif text-3xl font-bold text-ddu-dark mb-6">Add Coming Soon Item</h1>

        <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-ddu-blue">
            <form method="POST" action="{{ route('admin.coming-soon.store') }}">
                @csrf
                @include('admin.coming-soon._form')
            </form>
        </div>
    </div>
</x-app-layout>
