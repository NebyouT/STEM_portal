<x-app-layout title="Bulk Generate Certificates">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="{{ route('admin.certificates.index') }}" class="hover:text-ddu-blue">Certificates</a>
            <span>›</span>
            <span class="text-ddu-dark font-medium">Bulk Generate</span>
        </div>

        <h1 class="font-serif text-3xl font-bold text-ddu-dark mb-2">📦 Bulk Generate Certificates</h1>
        <p class="text-gray-500 mb-8">Generate certificates for all enrolled students in a course at once. Students who already have a certificate will be skipped.</p>

        <div class="bg-white rounded-xl border border-gray-200 p-8">
            <form method="POST" action="{{ route('admin.certificates.bulk.generate') }}">
                @csrf

                <div class="space-y-6">
                    {{-- Course Selection --}}
                    <div>
                        <label class="block text-sm font-bold text-ddu-dark mb-2">Select Course *</label>
                        <select name="course_id" required class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue text-sm">
                            <option value="">— Choose a course —</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->title }} ({{ $course->enrollments_count }} enrolled)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Template Selection --}}
                    <div>
                        <label class="block text-sm font-bold text-ddu-dark mb-2">Select Certificate Template *</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($templates as $template)
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="template_id" value="{{ $template->id }}" class="peer sr-only"
                                           {{ old('template_id') == $template->id ? 'checked' : '' }} required>
                                    <div class="border-2 border-gray-200 rounded-xl p-4 peer-checked:border-ddu-blue peer-checked:bg-ddu-blue-50 hover:border-gray-300 transition-all">
                                        <div class="flex items-center gap-3 mb-2">
                                            <div class="flex gap-1">
                                                <div class="w-4 h-4 rounded-full border border-gray-200" style="background: {{ $template->primary_color }}"></div>
                                                <div class="w-4 h-4 rounded-full border border-gray-200" style="background: {{ $template->secondary_color }}"></div>
                                                <div class="w-4 h-4 rounded-full border border-gray-200" style="background: {{ $template->accent_color }}"></div>
                                            </div>
                                            <span class="text-xs text-gray-400 uppercase">{{ $template->bg_style }}</span>
                                        </div>
                                        <p class="font-medium text-ddu-dark text-sm">{{ $template->name }}</p>
                                        <p class="text-xs text-gray-400 mt-0.5">{{ $template->header_text }}</p>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Score Override --}}
                    <div>
                        <label class="block text-sm font-bold text-ddu-dark mb-2">Score Override (optional)</label>
                        <p class="text-xs text-gray-400 mb-2">If set, all certificates will use this score. Leave empty to use each student's actual progress.</p>
                        <input type="number" name="score_override" min="0" max="100" value="{{ old('score_override') }}"
                               placeholder="Leave empty for actual scores"
                               class="w-48 rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue text-sm">
                    </div>
                </div>

                <div class="flex items-center gap-4 mt-8 pt-6 border-t border-gray-100">
                    <button type="submit" class="bg-ddu-green text-white hover:bg-ddu-green/90 px-8 py-3 rounded-lg font-bold transition-all"
                            onclick="return confirm('Generate certificates for all enrolled students?')">
                        🎓 Generate All Certificates
                    </button>
                    <a href="{{ route('admin.certificates.templates.gallery') }}" class="text-gray-500 hover:text-ddu-blue text-sm font-medium">Cancel</a>
                </div>
            </form>
        </div>

        {{-- Info Box --}}
        <div class="mt-6 bg-ddu-blue-50 border border-ddu-blue/20 rounded-xl p-6">
            <h3 class="font-bold text-ddu-blue mb-2">📋 How Bulk Generation Works</h3>
            <ul class="text-sm text-gray-600 space-y-1">
                <li>• Select a course to see all enrolled students</li>
                <li>• Choose a certificate template design</li>
                <li>• Students who already have a certificate for this course are skipped</li>
                <li>• Each certificate gets a unique verification number and QR code</li>
                <li>• Students can download/print their certificates from their dashboard</li>
            </ul>
        </div>
    </div>
</x-app-layout>
