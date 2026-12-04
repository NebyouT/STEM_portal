@if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
        <ul class="list-disc list-inside text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-6">
    <label for="title" class="block text-sm font-medium text-ddu-dark mb-1">Course Title *</label>
    <input type="text" name="title" id="title" value="{{ old('title', $course->title ?? '') }}" required
           class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue"
           placeholder="e.g., Web Development Basics">
</div>

<div class="mb-6">
    <label for="description" class="block text-sm font-medium text-ddu-dark mb-1">Description</label>
    <textarea name="description" id="description" rows="3"
              class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue"
              placeholder="Describe what students will learn...">{{ old('description', $course->description ?? '') }}</textarea>
</div>

<div class="grid md:grid-cols-2 gap-6 mb-6">
    <div>
        <label for="track" class="block text-sm font-medium text-ddu-dark mb-1">Track *</label>
        <select name="track" id="track" class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
            <option value="web_basics" {{ old('track', $course->track ?? '') === 'web_basics' ? 'selected' : '' }}>Web Development</option>
            <option value="python" {{ old('track', $course->track ?? '') === 'python' ? 'selected' : '' }}>Python</option>
            <option value="scratch" {{ old('track', $course->track ?? '') === 'scratch' ? 'selected' : '' }}>Scratch</option>
            <option value="robotics" {{ old('track', $course->track ?? '') === 'robotics' ? 'selected' : '' }}>Robotics</option>
            <option value="general" {{ old('track', $course->track ?? '') === 'general' ? 'selected' : '' }}>General</option>
        </select>
    </div>
    <div>
        <label for="type" class="block text-sm font-medium text-ddu-dark mb-1">Course Type *</label>
        <select name="type" id="type" class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
            <option value="online" {{ old('type', $course->type ?? 'online') === 'online' ? 'selected' : '' }}>💻 Online (Remote)</option>
            <option value="offline" {{ old('type', $course->type ?? '') === 'offline' ? 'selected' : '' }}>🏫 In-Person (Offline)</option>
            <option value="hybrid" {{ old('type', $course->type ?? '') === 'hybrid' ? 'selected' : '' }}>🔄 Hybrid (Online + In-Person)</option>
        </select>
    </div>
</div>

<div id="offline-fields" class="grid md:grid-cols-2 gap-6 mb-6" style="display: {{ in_array(old('type', $course->type ?? 'online'), ['offline', 'hybrid']) ? 'grid' : 'none' }};">
    <div>
        <label for="location" class="block text-sm font-medium text-ddu-dark mb-1">Location</label>
        <input type="text" name="location" id="location" value="{{ old('location', $course->location ?? '') }}"
               class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue"
               placeholder="e.g., Dire Dawa University Computer Lab B">
    </div>
    <div>
        <label for="schedule" class="block text-sm font-medium text-ddu-dark mb-1">Schedule</label>
        <input type="text" name="schedule" id="schedule" value="{{ old('schedule', $course->schedule ?? '') }}"
               class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue"
               placeholder="e.g., Sat & Sun 2:00 PM - 5:00 PM">
    </div>
</div>

<div class="grid md:grid-cols-3 gap-6 mb-6">
    <div>
        <label for="max_students" class="block text-sm font-medium text-ddu-dark mb-1">Max Students</label>
        <input type="number" name="max_students" id="max_students" value="{{ old('max_students', $course->max_students ?? '') }}" min="1"
               class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
    </div>
    <div>
        <label for="color_theme" class="block text-sm font-medium text-ddu-dark mb-1">Certificate Color Theme</label>
        <select name="color_theme" id="color_theme" class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
            <option value="blue" {{ old('color_theme', $course->color_theme ?? '') === 'blue' ? 'selected' : '' }}>🔵 Navy Blue (Default)</option>
            <option value="green" {{ old('color_theme', $course->color_theme ?? '') === 'green' ? 'selected' : '' }}>🟢 Laurel Green</option>
            <option value="gold" {{ old('color_theme', $course->color_theme ?? '') === 'gold' ? 'selected' : '' }}>🟡 Bright Yellow</option>
            <option value="bronze" {{ old('color_theme', $course->color_theme ?? '') === 'bronze' ? 'selected' : '' }}>🟠 Industrial Bronze</option>
            <option value="sand" {{ old('color_theme', $course->color_theme ?? '') === 'sand' ? 'selected' : '' }}>🟤 Warm Sand</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-ddu-dark mb-3">Visibility</label>
        <label class="flex items-center">
            <input type="checkbox" name="published" value="1"
                   {{ old('published', $course->published ?? false) ? 'checked' : '' }}
                   class="rounded border-gray-300 text-ddu-blue focus:ring-ddu-blue">
            <span class="ml-2 text-sm text-gray-700">Published</span>
        </label>
    </div>
</div>

<div class="flex items-center justify-between pt-6 border-t border-gray-200">
    <a href="{{ route('admin.courses.index') }}" class="text-gray-500 hover:text-gray-700">Cancel</a>
    <button type="submit" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-8 py-3 rounded-lg font-bold transition-all">
        {{ isset($course) ? 'Update Course' : 'Create Course' }}
    </button>
</div>

<script>
document.getElementById('type').addEventListener('change', function() {
    var offlineFields = document.getElementById('offline-fields');
    if (this.value === 'offline' || this.value === 'hybrid') {
        offlineFields.style.display = 'grid';
    } else {
        offlineFields.style.display = 'none';
    }
});
</script>
