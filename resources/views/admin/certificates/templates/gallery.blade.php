<x-app-layout title="Certificate Template Gallery">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="font-serif text-3xl font-bold text-ddu-dark">🎨 Certificate Template Gallery</h1>
                <p class="text-gray-500 mt-1">Browse and preview {{ $templates->count() }} certificate designs. Click any template to see a full preview with demo data.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.certificates.bulk.form') }}" class="bg-ddu-green text-white hover:bg-ddu-green/90 px-4 py-2 rounded-lg font-bold text-sm transition-all">📦 Bulk Generate</a>
                <a href="{{ route('admin.certificates.import.form') }}" class="bg-ddu-bronze text-white hover:bg-ddu-bronze/90 px-4 py-2 rounded-lg font-bold text-sm transition-all">📊 Import Excel</a>
                <a href="{{ route('admin.certificates.templates.create') }}" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-4 py-2 rounded-lg font-bold text-sm transition-all">+ New Template</a>
            </div>
        </div>

        {{-- Style Legend --}}
        <div class="flex gap-4 mb-6 text-sm">
            <span class="px-3 py-1 rounded-full bg-ddu-blue-50 text-ddu-blue font-medium">Classic — Traditional borders & corners</span>
            <span class="px-3 py-1 rounded-full bg-purple-50 text-purple-700 font-medium">Modern — Gradient accents</span>
            <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 font-medium">Minimal — Clean & simple</span>
            <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 font-medium">Elegant — Decorative & refined</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($templates as $template)
                @php
                    // Build demo data for each template
                    $demoCert = (object) [
                        'id' => 0,
                        'certificate_number' => 'DDU-BC-2025-GALLERY',
                        'final_score' => 88,
                        'lessons_completed' => 9,
                        'total_lessons' => 10,
                        'issued_at' => now(),
                        'user' => (object) ['name' => 'Abebe Kebede'],
                        'course' => (object) ['title' => 'Web Development Bootcamp'],
                    ];
                    $rendered = $template->renderFor($demoCert);
                @endphp

                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-2xl transition-all duration-300 group">
                    {{-- Mini Certificate Preview --}}
                    <div class="relative overflow-hidden" style="aspect-ratio: 1.414/1;">
                        {{-- Top color band --}}
                        <div class="h-2 absolute top-0 left-0 right-0" style="background: linear-gradient(90deg, {{ $rendered['primary_color'] }}, {{ $rendered['secondary_color'] }}, {{ $rendered['accent_color'] }})"></div>

                        <div class="absolute inset-0 pt-6 pb-4 px-6 flex flex-col items-center justify-center text-center scale-[0.45] origin-top" style="transform: scale(0.45) translateY(10%);">
                            @if($rendered['show_border'])
                                <div class="absolute top-3 left-3 w-12 h-12 border-t-3 border-l-3 rounded-tl" style="border-color: {{ $rendered['primary_color'] }}; border-width: 3px;"></div>
                                <div class="absolute top-3 right-3 w-12 h-12 border-t-3 border-r-3 rounded-tr" style="border-color: {{ $rendered['primary_color'] }}; border-width: 3px;"></div>
                                <div class="absolute bottom-3 left-3 w-12 h-12 border-b-3 border-l-3 rounded-bl" style="border-color: {{ $rendered['primary_color'] }}; border-width: 3px;"></div>
                                <div class="absolute bottom-3 right-3 w-12 h-12 border-b-3 border-r-3 rounded-br" style="border-color: {{ $rendered['primary_color'] }}; border-width: 3px;"></div>
                            @endif

                            @if($rendered['show_seal'])
                                <div class="w-14 h-14 rounded-full border-2 mb-2 flex items-center justify-center text-xs font-bold" style="border-color: {{ $rendered['primary_color'] }}; color: {{ $rendered['primary_color'] }}">
                                    DDU
                                </div>
                            @endif

                            <h3 class="font-serif font-bold mb-1" style="color: {{ $rendered['primary_color'] }}; font-size: 1.6rem;">
                                {{ $rendered['header_text'] }}
                            </h3>

                            <div class="w-24 h-0.5 my-2" style="background: {{ $rendered['secondary_color'] }}"></div>

                            <p class="text-gray-500 mb-1" style="font-size: 0.8rem;">This is to certify that</p>
                            <p class="font-serif font-bold mb-1" style="color: {{ $rendered['primary_color'] }}; font-size: 1.4rem;">
                                {{ $rendered['student_name'] }}
                            </p>
                            <p class="text-gray-500 max-w-md leading-relaxed" style="font-size: 0.7rem;">
                                {{ \Illuminate\Support\Str::limit($rendered['body_text'], 100) }}
                            </p>

                            <div class="flex items-center gap-8 my-3">
                                <div class="text-center">
                                    <p class="font-bold" style="color: {{ $rendered['accent_color'] }}; font-size: 1.6rem;">{{ $rendered['certificate']->final_score }}%</p>
                                    <p style="font-size: 0.6rem;" class="text-gray-400">Final Score</p>
                                </div>
                                <div class="text-center">
                                    <p class="font-bold" style="color: {{ $rendered['primary_color'] }}; font-size: 1.6rem;">{{ $rendered['certificate']->lessons_completed }}/{{ $rendered['certificate']->total_lessons }}</p>
                                    <p style="font-size: 0.6rem;" class="text-gray-400">Lessons</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-8 mb-2">
                                <div class="text-center">
                                    <div class="w-24 border-b border-gray-400 mb-1 mx-auto"></div>
                                    <p class="text-gray-400" style="font-size: 0.55rem;">Program Director</p>
                                </div>
                                <div class="text-center">
                                    <div class="w-24 border-b border-gray-400 mb-1 mx-auto"></div>
                                    <p class="text-gray-400" style="font-size: 0.55rem;">University Dean</p>
                                </div>
                            </div>

                            <p class="font-medium" style="color: {{ $rendered['primary_color'] }}; font-size: 0.7rem;">{{ $rendered['footer_text'] }}</p>
                            @if($rendered['show_qr_code'])
                                <div class="mt-2 w-10 h-10 border border-gray-300 rounded flex items-center justify-center text-gray-400" style="font-size: 0.5rem;">QR</div>
                            @endif
                        </div>

                        {{-- Bottom color band --}}
                        <div class="h-2 absolute bottom-0 left-0 right-0" style="background: linear-gradient(90deg, {{ $rendered['accent_color'] }}, {{ $rendered['secondary_color'] }}, {{ $rendered['primary_color'] }})"></div>

                        {{-- Style badge overlay --}}
                        <div class="absolute top-4 right-4 z-10">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide
                                @if($rendered['bg_style'] === 'classic') bg-ddu-blue-50 text-ddu-blue
                                @elseif($rendered['bg_style'] === 'modern') bg-purple-50 text-purple-700
                                @elseif($rendered['bg_style'] === 'minimal') bg-gray-100 text-gray-600
                                @else bg-amber-50 text-amber-700
                                @endif">
                                {{ $rendered['bg_style'] }}
                            </span>
                        </div>
                    </div>

                    {{-- Template Info --}}
                    <div class="p-4 border-t border-gray-100">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-serif font-bold text-ddu-dark">{{ $template->name }}</h3>
                            @if($template->course)
                                <span class="text-[10px] bg-ddu-blue-50 text-ddu-blue px-2 py-0.5 rounded-full font-medium">{{ $template->course->title }}</span>
                            @else
                                <span class="text-[10px] bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full font-medium">All Courses</span>
                            @endif
                        </div>

                        {{-- Color swatches --}}
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-5 h-5 rounded-full border-2 border-white shadow" style="background: {{ $rendered['primary_color'] }}" title="Primary"></div>
                            <div class="w-5 h-5 rounded-full border-2 border-white shadow" style="background: {{ $rendered['secondary_color'] }}" title="Secondary"></div>
                            <div class="w-5 h-5 rounded-full border-2 border-white shadow" style="background: {{ $rendered['accent_color'] }}" title="Accent"></div>
                            <span class="text-[10px] text-gray-400 ml-2">
                                @if($rendered['show_qr_code']) ✅ QR @endif
                                @if($rendered['show_seal']) ✅ Seal @endif
                                @if($rendered['show_border']) ✅ Border @endif
                            </span>
                        </div>

                        {{-- Actions --}}
                        <div class="flex gap-2">
                            <a href="{{ route('admin.certificates.templates.preview', $template) }}"
                               class="flex-1 text-center bg-ddu-blue text-white hover:bg-ddu-blue-dark py-2 rounded-lg text-sm font-bold transition-all">
                                👁️ Full Preview
                            </a>
                            <a href="{{ route('admin.certificates.templates.edit', $template) }}"
                               class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm transition-all">
                                ✏️
                            </a>
                            <form method="POST" action="{{ route('admin.certificates.templates.destroy', $template) }}" onsubmit="return confirm('Delete this template?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-2 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-sm transition-all">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
