<x-app-layout title="Certificate Details">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="{{ route('admin.certificates.index') }}" class="hover:text-ddu-blue">Certificates</a>
            <span>›</span>
            <span class="text-ddu-dark font-medium">{{ $certificate->certificate_number }}</span>
        </div>

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="font-serif text-2xl font-bold text-ddu-dark">🏆 Certificate {{ $certificate->certificate_number }}</h1>
                <p class="text-gray-500 mt-1">Issued to {{ $certificate->user->name }} for {{ $certificate->course->title }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.certificates.print', $certificate) }}" target="_blank"
                   class="bg-ddu-green text-white hover:bg-ddu-green/90 px-4 py-2 rounded-lg font-bold text-sm transition-all">🖨️ Print</a>
                <form method="POST" action="{{ route('admin.certificates.destroy', $certificate) }}" onsubmit="return confirm('Revoke this certificate?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 px-4 py-2 rounded-lg font-bold text-sm transition-all">🗑️ Revoke</button>
                </form>
            </div>
        </div>

        @if($certificate->template)
            {{-- Render with template --}}
            @php
                $rendered = $certificate->template->renderFor($certificate);
                $rendered['qr_svg'] = $qrSvg;
            @endphp

            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border-2" style="border-color: {{ $rendered['primary_color'] }}">
                <div class="h-3" style="background: linear-gradient(90deg, {{ $rendered['primary_color'] }}, {{ $rendered['secondary_color'] }}, {{ $rendered['accent_color'] }})"></div>

                <div class="p-10 sm:p-14 text-center relative">
                    @if($rendered['show_border'])
                        <div class="absolute top-5 left-5 w-20 h-20 border-t-4 border-l-4 rounded-tl-lg" style="border-color: {{ $rendered['primary_color'] }}"></div>
                        <div class="absolute top-5 right-5 w-20 h-20 border-t-4 border-r-4 rounded-tr-lg" style="border-color: {{ $rendered['primary_color'] }}"></div>
                        <div class="absolute bottom-5 left-5 w-20 h-20 border-b-4 border-l-4 rounded-bl-lg" style="border-color: {{ $rendered['primary_color'] }}"></div>
                        <div class="absolute bottom-5 right-5 w-20 h-20 border-b-4 border-r-4 rounded-br-lg" style="border-color: {{ $rendered['primary_color'] }}"></div>
                    @endif

                    @if($rendered['show_seal'])
                        <img src="{{ asset('ddu-logo.png') }}" alt="DDU Seal" class="w-24 h-24 mx-auto mb-4 rounded-full shadow-lg">
                    @endif

                    <h1 class="text-3xl sm:text-4xl font-serif font-bold mb-2" style="color: {{ $rendered['primary_color'] }}">
                        {{ $rendered['header_text'] }}
                    </h1>

                    <div class="w-40 h-1 mx-auto my-5" style="background: linear-gradient(90deg, {{ $rendered['secondary_color'] }}, {{ $rendered['accent_color'] }})"></div>

                    <div class="max-w-lg mx-auto mb-8">
                        <p class="text-gray-500 mb-4">This is to certify that</p>
                        <p class="text-3xl sm:text-4xl font-serif font-bold mb-4" style="color: {{ $rendered['primary_color'] }}">
                            {{ $rendered['student_name'] }}
                        </p>
                        <p class="text-gray-600 leading-relaxed">{{ $rendered['body_text'] }}</p>
                    </div>

                    <div class="flex items-center justify-center gap-10 mb-8">
                        <div class="text-center">
                            <p class="text-4xl font-bold" style="color: {{ $rendered['accent_color'] }}">{{ $certificate->final_score }}%</p>
                            <p class="text-xs text-gray-500 mt-1">Final Score</p>
                        </div>
                        <div class="w-px h-14 bg-gray-200"></div>
                        <div class="text-center">
                            <p class="text-4xl font-bold" style="color: {{ $rendered['primary_color'] }}">{{ $certificate->lessons_completed }}/{{ $certificate->total_lessons }}</p>
                            <p class="text-xs text-gray-500 mt-1">Lessons Completed</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-center gap-16 mb-6">
                        <div class="text-center">
                            <div class="w-40 border-b-2 border-gray-400 mb-2 mx-auto"></div>
                            <p class="text-sm text-gray-500">Program Director</p>
                        </div>
                        <div class="text-center">
                            <div class="w-40 border-b-2 border-gray-400 mb-2 mx-auto"></div>
                            <p class="text-sm text-gray-500">University Dean</p>
                        </div>
                    </div>

                    <p class="text-base font-medium" style="color: {{ $rendered['primary_color'] }}">{{ $rendered['footer_text'] }}</p>

                    @if($rendered['show_qr_code'] && $qrSvg)
                        <div class="mt-6 inline-block bg-white p-3 rounded-xl border border-gray-200 shadow-sm">
                            {!! $qrSvg !!}
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Scan to verify at {{ url('/verify/' . $certificate->certificate_number) }}</p>
                    @endif
                </div>

                <div class="h-3" style="background: linear-gradient(90deg, {{ $rendered['accent_color'] }}, {{ $rendered['secondary_color'] }}, {{ $rendered['primary_color'] }})"></div>
            </div>
        @else
            {{-- Fallback: no template assigned --}}
            <div class="bg-white rounded-2xl shadow-xl p-12 text-center border border-gray-200">
                <div class="text-5xl mb-4">🏆</div>
                <h2 class="font-serif text-2xl font-bold text-ddu-dark mb-2">{{ $certificate->certificate_number }}</h2>
                <p class="text-gray-500 mb-4">No template assigned. Edit this certificate to select a template.</p>
                @if($qrSvg)
                    <div class="inline-block bg-white p-3 rounded-xl border border-gray-200 shadow-sm mt-4">
                        {!! $qrSvg !!}
                    </div>
                @endif
            </div>
        @endif

        {{-- Certificate Info --}}
        <div class="mt-8 bg-gray-50 rounded-xl p-6">
            <h3 class="font-bold text-ddu-dark mb-3">📋 Certificate Details</h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                <div>
                    <p class="text-gray-400">Student</p>
                    <p class="font-medium text-ddu-dark">{{ $certificate->user->name }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Course</p>
                    <p class="font-medium text-ddu-dark">{{ $certificate->course->title }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Template</p>
                    <p class="font-medium text-ddu-dark">{{ $certificate->template?->name ?? 'None' }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Issued</p>
                    <p class="font-medium text-ddu-dark">{{ $certificate->issued_at?->format('M j, Y') ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
