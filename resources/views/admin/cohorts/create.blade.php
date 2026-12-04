<x-app-layout title="Create Cohort">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('admin.cohorts.index') }}" class="text-ddu-blue hover:underline text-sm mb-4 inline-block">← Back to Cohorts</a>

        <div class="text-center mb-8">
            <h1 class="font-serif text-3xl font-bold text-gray-900">Create New Cohort</h1>
            <p class="text-gray-600 mt-1">Add a new bootcamp cohort — you can create past cohorts too!</p>
            <div class="w-24 h-1 bg-ddu-yellow mx-auto mt-4"></div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-ddu-blue">
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.cohorts.store') }}">
                @csrf

                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Cohort Name *</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                               placeholder="e.g., Summer Bootcamp 2024"
                               class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-green">
                    </div>
                    <div>
                        <label for="year" class="block text-sm font-medium text-gray-700 mb-1">Year *</label>
                        <input type="number" name="year" id="year" value="{{ old('year', date('Y')) }}" required min="2020" max="2030"
                               class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-green">
                    </div>
                </div>

                <div class="mb-6">
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                    <select name="status" id="status" class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-green">
                        <option value="upcoming" {{ old('status') === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed (Old Cohort)</option>
                        <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>Archived (Old Cohort)</option>
                    </select>
                    <p class="text-xs text-gray-400 mt-1">Select "Completed" or "Archived" for old/past cohorts.</p>
                </div>

                <div class="grid md:grid-cols-3 gap-6 mb-6">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                        <input type="date" name="start_date" id="start_date" value="{{ old('start_date') }}"
                               class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-green">
                    </div>
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                        <input type="date" name="end_date" id="end_date" value="{{ old('end_date') }}"
                               class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-green">
                    </div>
                    <div>
                        <label for="application_deadline" class="block text-sm font-medium text-gray-700 mb-1">Application Deadline</label>
                        <input type="date" name="application_deadline" id="application_deadline" value="{{ old('application_deadline') }}"
                               class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-green">
                    </div>
                </div>

                <div class="mb-6">
                    <label for="max_students" class="block text-sm font-medium text-gray-700 mb-1">Max Students *</label>
                    <input type="number" name="max_students" id="max_students" value="{{ old('max_students', 50) }}" required min="1" max="500"
                           class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-green">
                </div>

                <div class="mb-6">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" id="description" rows="3"
                              class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-green"
                              placeholder="Describe this cohort's focus and goals...">{{ old('description') }}</textarea>
                </div>

                <div class="flex items-center justify-between pt-6 border-t">
                    <a href="{{ route('admin.cohorts.index') }}" class="text-gray-500 hover:text-gray-700">Cancel</a>
                    <button type="submit" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-8 py-3 rounded-lg font-bold transition-all">
                        Create Cohort
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
