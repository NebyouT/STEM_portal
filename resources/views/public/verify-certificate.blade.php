<x-app-layout title="Verify Certificate">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-10">
            <h1 class="font-serif text-3xl font-bold text-ddu-dark mb-3">Certificate Verification</h1>
            <p class="text-gray-600">Verify the authenticity of a Dire Dawa University Bootcamp certificate.</p>
            <div class="w-24 h-1 bg-ddu-yellow mx-auto mt-4"></div>
        </div>

        @if(isset($certificate) && $certificate)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-ddu-green">
                <div class="bg-ddu-blue p-6 text-white text-center">
                    <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-3">
                        <span class="text-ddu-blue font-serif font-bold text-2xl">D</span>
                    </div>
                    <h2 class="font-serif text-xl font-bold">Certificate of Completion</h2>
                    <p class="text-blue-200 text-sm mt-1">Dire Dawa University Summer Bootcamp</p>
                </div>
                <div class="p-8 text-center">
                    <p class="text-gray-500 text-sm mb-2">This certifies that</p>
                    <h3 class="font-serif text-2xl font-bold text-ddu-dark mb-2">{{ $certificate->user->name }}</h3>
                    <p class="text-gray-500 text-sm mb-4">has successfully completed</p>
                    <h4 class="font-serif text-xl font-bold text-ddu-blue mb-2">{{ $certificate->course->title }}</h4>
                    <p class="text-gray-600 text-sm mb-6">{{ $certificate->cohort->name ?? 'Summer Bootcamp' }}</p>

                    <div class="grid grid-cols-3 gap-4 mb-6">
                        <div class="bg-gray-50 rounded-lg p-3">
                            <div class="text-lg font-bold text-ddu-blue">{{ $certificate->final_score }}%</div>
                            <div class="text-xs text-gray-500">Score</div>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3">
                            <div class="text-lg font-bold text-ddu-green">{{ $certificate->lessons_completed }}/{{ $certificate->total_lessons }}</div>
                            <div class="text-xs text-gray-500">Lessons</div>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3">
                            <div class="text-lg font-bold text-ddu-bronze">{{ $certificate->issued_at?->format('M j, Y') }}</div>
                            <div class="text-xs text-gray-500">Issued</div>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-xs text-gray-500">Certificate Number</p>
                        <p class="font-mono font-bold text-ddu-dark">{{ $certificate->certificate_number }}</p>
                    </div>

                    <div class="mt-4 flex items-center justify-center text-green-600">
                        <svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span class="font-medium text-sm">Verified — This certificate is authentic</span>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                <div class="text-5xl mb-4">❌</div>
                <h3 class="font-serif text-xl font-bold text-ddu-dark mb-2">Certificate Not Found</h3>
                <p class="text-gray-500">No certificate with this number was found in our system.</p>
            </div>
        @endif
    </div>
</x-app-layout>
