@if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
        <ul class="list-disc list-inside text-sm">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<div class="mb-6">
    <label for="title" class="block text-sm font-medium text-ddu-dark mb-1">Title *</label>
    <input type="text" name="title" id="title" value="{{ old('title', $project->title ?? '') }}" required
           class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue" placeholder="e.g., Advanced AI Workshop">
</div>

<div class="mb-6">
    <label for="description" class="block text-sm font-medium text-ddu-dark mb-1">Description</label>
    <textarea name="description" id="description" rows="3"
              class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">{{ old('description', $project->description ?? '') }}</textarea>
</div>

<div class="grid md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="type" class="block text-sm font-medium text-ddu-dark mb-1">Type *</label>
        <select name="type" id="type" class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
            <option value="project" {{ old('type', $project->type ?? '') === 'project' ? 'selected' : '' }}>💡 Project</option>
            <option value="course" {{ old('type', $project->type ?? '') === 'course' ? 'selected' : '' }}>📚 Course</option>
            <option value="program" {{ old('type', $project->type ?? '') === 'program' ? 'selected' : '' }}>🚀 Program</option>
        </select>
    </div>
    <div>
        <label for="expected_date" class="block text-sm font-medium text-ddu-dark mb-1">Expected Date</label>
        <input type="date" name="expected_date" id="expected_date" value="{{ old('expected_date', isset($project) ? optional($project->expected_date)->format('Y-m-d') : '') }}"
               class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
    </div>
</div>

<div class="mb-6">
    <label for="image_url" class="block text-sm font-medium text-ddu-dark mb-1">Image URL</label>
    <input type="url" name="image_url" id="image_url" value="{{ old('image_url', $project->image_url ?? '') }}"
           class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue" placeholder="https://...">
</div>

<div class="grid md:grid-cols-2 gap-6 mb-6">
    <div>
        <label class="block text-sm font-medium text-ddu-dark mb-2">Options</label>
        <label class="flex items-center mb-2">
            <input type="checkbox" name="accepting_registrations" value="1"
                   {{ old('accepting_registrations', $project->accepting_registrations ?? false) ? 'checked' : '' }}
                   class="rounded border-gray-300 text-ddu-blue focus:ring-ddu-blue">
            <span class="ml-2 text-sm text-gray-700">Accepting registrations</span>
        </label>
        <label class="flex items-center">
            <input type="checkbox" name="visible" value="1"
                   {{ old('visible', $project->visible ?? true) ? 'checked' : '' }}
                   class="rounded border-gray-300 text-ddu-blue focus:ring-ddu-blue">
            <span class="ml-2 text-sm text-gray-700">Visible on landing page</span>
        </label>
    </div>
    <div>
        <label for="sort_order" class="block text-sm font-medium text-ddu-dark mb-1">Sort Order</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $project->sort_order ?? 0) }}" min="0"
               class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
    </div>
</div>

<div class="flex items-center justify-between pt-6 border-t border-gray-200">
    <a href="{{ route('admin.coming-soon.index') }}" class="text-gray-500 hover:text-gray-700">Cancel</a>
    <button type="submit" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-8 py-3 rounded-lg font-bold transition-all">
        {{ isset($project) ? 'Update' : 'Create' }}
    </button>
</div>
