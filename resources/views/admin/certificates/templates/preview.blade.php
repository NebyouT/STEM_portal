<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-ddu-dark">👁️ Template Preview</h1>
                <p class="text-gray-500 mt-1">Preview of "{{ $template->name }}"</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.certificates.templates.edit', $template) }}" class="bg-gray-100 text-gray-600 hover:bg-gray-200 px-4 py-2 rounded-lg font-medium text-sm transition-all">✏️ Edit</a>
                <a href="{{ route('admin.certificates.templates.gallery') }}" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-4 py-2 rounded-lg font-medium text-sm transition-all">← Gallery</a>
            </div>
        </div>

        {{-- Certificate Preview --}}
        <div class="bg-white rounded-xl shadow-xl overflow-hidden border-2" style="border-color: {{ $data['primary_color'] }}">
            {{-- Top Color Band --}}
            <div class="h-2" style="background: linear-gradient(90deg, {{ $data['primary_color'] }}, {{ $data['secondary_color'] }}, {{ $data['accent_color'] }})"></div>

            <div class="p-8 sm:p-12 text-center relative">
                {{-- Decorative corner accents --}}
                @if($data['show_border'])
                    <div class="absolute top-4 left-4 w-16 h-16 border-t-4 border-l-4 rounded-tl-lg" style="border-color: {{ $data['primary_color'] }}"></div>
                    <div class="absolute top-4 right-4 w-16 h-16 border-t-4 border-r-4 rounded-tr-lg" style="border-color: {{ $data['primary_color'] }}"></div>
                    <div class="absolute bottom-4 left-4 w-16 h-16 border-b-4 border-l-4 rounded-bl-lg" style="border-color: {{ $data['primary_color'] }}"></div>
                    <div class="absolute bottom-4 right-4 w-16 h-16 border-b-4 border-r-4 rounded-br-lg" style="border-color: {{ $data['primary_color'] }}"></div>
                @endif

                {{-- Seal --}}
                @if($data['show_seal'])
                    <img src="{{ asset('ddu-logo.png') }}" alt="DDU Seal" class="w-20 h-20 mx-auto mb-4 rounded-full shadow-md">
                @endif

                {{-- Header --}}
                <h1 class="text-2xl sm:text-3xl font-serif font-bold mb-2" style="color: {{ $data['primary_color'] }}">
                    {{ $data['header_text'] }}
                </h1>

                <div class="w-32 h-1 mx-auto my-4" style="background: {{ $data['secondary_color'] }}"></div>

                {{-- Body --}}
                <div class="max-w-lg mx-auto mb-6">
                    <p class="text-gray-600 leading-relaxed mb-4">This is to certify that</p>
                    <p class="text-2xl sm:text-3xl font-serif font-bold mb-4" style="color: {{ $data['primary_color'] }}">
                        {{ $data['student_name'] }}
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        {{ $data['body_text'] }}
                    </p>
                </div>

                {{-- Score & Completion --}}
                <div class="flex items-center justify-center gap-8 mb-8">
                    <div class="text-center">
                        <p class="text-3xl font-bold" style="color: {{ $data['accent_color'] }}">{{ $data['certificate']->final_score ?? 85 }}%</p>
                        <p class="text-xs text-gray-500">Final Score</p>
                    </div>
                    <div class="w-px h-12 bg-gray-200"></div>
                    <div class="text-center">
                        <p class="text-3xl font-bold" style="color: {{ $data['primary_color'] }}">{{ $data['certificate']->lessons_completed ?? 8 }}/{{ $data['certificate']->total_lessons ?? 10 }}</p>
                        <p class="text-xs text-gray-500">Lessons Completed</p>
                    </div>
                </div>

                {{-- Signatures --}}
                <div class="flex items-center justify-center gap-12 mb-6">
                    <div class="text-center">
                        <div class="w-32 border-b border-gray-400 mb-2 mx-auto"></div>
                        <p class="text-xs text-gray-500">Program Director</p>
                    </div>
                    <div class="text-center">
                        <div class="w-32 border-b border-gray-400 mb-2 mx-auto"></div>
                        <p class="text-xs text-gray-500">University Dean</p>
                    </div>
                </div>

                {{-- Footer --}}
                <p class="text-sm font-medium" style="color: {{ $data['primary_color'] }}">{{ $data['footer_text'] }}</p>
                <p class="text-xs text-gray-400 mt-1">Issued: {{ $data['completion_date'] }}</p>

                {{-- QR Code --}}
                @if($data['show_qr_code'] && !empty($data['qr_svg']))
                    <div class="mt-4 inline-block bg-white p-3 rounded-xl border border-gray-200 shadow-sm">
                        {!! $data['qr_svg'] !!}
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Scan to verify</p>
                @elseif($data['show_qr_code'])
                    <div class="mt-4 inline-block bg-white p-2 rounded border border-gray-200">
                        <div class="w-16 h-16 bg-gray-200 flex items-center justify-center text-xs text-gray-500 rounded">QR</div>
                    </div>
                @endif
            </div>

            {{-- Bottom Color Band --}}
            <div class="h-2" style="background: linear-gradient(90deg, {{ $data['accent_color'] }}, {{ $data['secondary_color'] }}, {{ $data['primary_color'] }})"></div>
        </div>

        {{-- Template Info --}}
        <div class="mt-6 bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-bold text-ddu-dark mb-3">Template Details</h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                <div>
                    <p class="text-gray-400">Style</p>
                    <p class="font-medium text-ddu-dark">{{ ucfirst($data['bg_style']) }}</p>
                </div>
                <div>
                    <p class="text-gray-400">QR Code</p>
                    <p class="font-medium text-ddu-dark">{{ $data['show_qr_code'] ? '✅ Enabled' : '❌ Disabled' }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Seal</p>
                    <p class="font-medium text-ddu-dark">{{ $data['show_seal'] ? '✅ Enabled' : '❌ Disabled' }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Border</p>
                    <p class="font-medium text-ddu-dark">{{ $data['show_border'] ? '✅ Enabled' : '❌ Disabled' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
