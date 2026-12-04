@php $template = $template ?? null; @endphp

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    {{-- Left: Form --}}
    <div>
        <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
            <h3 class="font-serif text-lg font-bold text-ddu-dark mb-4">📋 Basic Information</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-ddu-dark mb-1">Template Name *</label>
                    <input type="text" name="name" value="{{ old('name', $template?->name ?? '') }}" required
                           placeholder="e.g. Web Development Certificate"
                           class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
                </div>
                <div>
                    <label class="block text-sm font-medium text-ddu-dark mb-1">Course (optional)</label>
                    <select name="course_id" class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
                        <option value="">All Courses (default)</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ old('course_id', $template?->course_id) == $course->id ? 'selected' : '' }}>
                                {{ $course->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-ddu-dark mb-1">Background Style</label>
                    <select name="bg_style" class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
                        @foreach(['classic' => 'Classic — Traditional university style', 'modern' => 'Modern — Clean with gradient', 'minimal' => 'Minimal — Simple and elegant', 'elegant' => 'Elegant — Gold accents with ornamental'] as $val => $label)
                            <option value="{{ $val }}" {{ old('bg_style', $template?->bg_style ?? 'classic') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
            <h3 class="font-serif text-lg font-bold text-ddu-dark mb-4">🎨 Colors</h3>
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-ddu-dark mb-1">Primary</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="primary_color" value="{{ old('primary_color', $template?->primary_color ?? '#1B4DA1') }}" class="w-10 h-10 rounded border border-gray-200 cursor-pointer">
                        <input type="text" name="primary_color_hex" value="{{ old('primary_color', $template?->primary_color ?? '#1B4DA1') }}" class="w-full text-sm rounded border-gray-300" onchange="this.previousElementSibling.value=this.value">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-ddu-dark mb-1">Secondary</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="secondary_color" value="{{ old('secondary_color', $template?->secondary_color ?? '#FFD600') }}" class="w-10 h-10 rounded border border-gray-200 cursor-pointer">
                        <input type="text" value="{{ old('secondary_color', $template?->secondary_color ?? '#FFD600') }}" class="w-full text-sm rounded border-gray-300">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-ddu-dark mb-1">Accent</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="accent_color" value="{{ old('accent_color', $template?->accent_color ?? '#00A550') }}" class="w-10 h-10 rounded border border-gray-200 cursor-pointer">
                        <input type="text" value="{{ old('accent_color', $template?->accent_color ?? '#00A550') }}" class="w-full text-sm rounded border-gray-300">
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-serif text-lg font-bold text-ddu-dark mb-4">✏️ Text Content</h3>
            <p class="text-xs text-gray-400 mb-3">Use variables: <code>{student_name}</code>, <code>{course_name}</code>, <code>{completion_date}</code>, <code>{score}</code>, <code>{lessons}</code></p>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-ddu-dark mb-1">Header Text</label>
                    <input type="text" name="header_text" value="{{ old('header_text', $template?->header_text ?? 'Certificate of Completion') }}"
                           class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
                </div>
                <div>
                    <label class="block text-sm font-medium text-ddu-dark mb-1">Body Text</label>
                    <textarea name="body_text" rows="3"
                              class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue"
                              placeholder="This certifies that {student_name} has successfully completed the {course_name} program...">{{ old('body_text', $template?->body_text ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-ddu-dark mb-1">Footer Text</label>
                    <input type="text" name="footer_text" value="{{ old('footer_text', $template?->footer_text ?? 'Dire Dawa University Summer Bootcamp') }}"
                           class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
                </div>
            </div>
        </div>
    </div>

    {{-- Right: Options & Preview --}}
    <div>
        <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
            <h3 class="font-serif text-lg font-bold text-ddu-dark mb-4">⚙️ Options</h3>
            <div class="space-y-3">
                <label class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 cursor-pointer">
                    <input type="checkbox" name="show_qr_code" value="1" {{ old('show_qr_code', $template?->show_qr_code ?? 1) ? 'checked' : '' }}
                           class="w-4 h-4 text-ddu-blue rounded border-gray-300 focus:ring-ddu-blue">
                    <div>
                        <p class="text-sm font-medium text-ddu-dark">Show QR Code</p>
                        <p class="text-xs text-gray-400">Displays a QR code for certificate verification</p>
                    </div>
                </label>
                <label class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 cursor-pointer">
                    <input type="checkbox" name="show_seal" value="1" {{ old('show_seal', $template?->show_seal ?? 1) ? 'checked' : '' }}
                           class="w-4 h-4 text-ddu-blue rounded border-gray-300 focus:ring-ddu-blue">
                    <div>
                        <p class="text-sm font-medium text-ddu-dark">Show University Seal</p>
                        <p class="text-xs text-gray-400">Displays the DDU logo/seal on the certificate</p>
                    </div>
                </label>
                <label class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 cursor-pointer">
                    <input type="checkbox" name="show_border" value="1" {{ old('show_border', $template?->show_border ?? 1) ? 'checked' : '' }}
                           class="w-4 h-4 text-ddu-blue rounded border-gray-300 focus:ring-ddu-blue">
                    <div>
                        <p class="text-sm font-medium text-ddu-dark">Show Decorative Border</p>
                        <p class="text-xs text-gray-400">Adds an ornamental border to the certificate</p>
                    </div>
                </label>
            </div>
        </div>

        {{-- Live Preview Box --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-serif text-lg font-bold text-ddu-dark mb-4">👁️ Color Preview</h3>
            <div class="rounded-lg overflow-hidden border border-gray-200" style="background: white">
                <div class="h-2" style="background: {{ old('primary_color', $template?->primary_color ?? '#1B4DA1') }}"></div>
                <div class="p-6 text-center">
                    <p class="text-lg font-bold" style="color: {{ old('primary_color', $template?->primary_color ?? '#1B4DA1') }}">
                        {{ old('header_text', $template?->header_text ?? 'Certificate of Completion') }}
                    </p>
                    <div class="w-16 h-0.5 mx-auto my-3" style="background: {{ old('secondary_color', $template?->secondary_color ?? '#FFD600') }}"></div>
                    <p class="text-sm text-gray-600">This certifies that <strong>{student_name}</strong></p>
                    <p class="text-sm text-gray-600">has completed <strong>{course_name}</strong></p>
                    <div class="mt-4 flex justify-center gap-4">
                        <div class="w-8 h-8 rounded-full" style="background: {{ old('primary_color', $template?->primary_color ?? '#1B4DA1') }}"></div>
                        <div class="w-8 h-8 rounded-full" style="background: {{ old('secondary_color', $template?->secondary_color ?? '#FFD600') }}"></div>
                        <div class="w-8 h-8 rounded-full" style="background: {{ old('accent_color', $template?->accent_color ?? '#00A550') }}"></div>
                    </div>
                </div>
                <div class="h-2" style="background: {{ old('accent_color', $template?->accent_color ?? '#00A550') }}"></div>
            </div>
        </div>
    </div>
</div>
