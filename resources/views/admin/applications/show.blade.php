<x-app-layout title="Application - {{ $application->applicant_name }}">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('admin.applications.index') }}" class="text-ddu-blue hover:underline text-sm mb-4 inline-block">← Back to Applications</a>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            {{-- Header --}}
            <div class="bg-ddu-blue p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="font-serif text-2xl font-bold">{{ $application->applicant_name }}</h1>
                        <p class="text-green-200 mt-1">{{ $application->email }}</p>
                    </div>
                    @if($application->status === 'accepted')
                        <span class="px-4 py-2 bg-white/20 rounded-full font-bold">✅ Accepted</span>
                    @elseif($application->status === 'rejected')
                        <span class="px-4 py-2 bg-white/20 rounded-full font-bold">❌ Rejected</span>
                    @else
                        <span class="px-4 py-2 bg-white/20 rounded-full font-bold">⏳ Pending</span>
                    @endif
                </div>
            </div>

            <div class="p-8">
                {{-- Details --}}
                <div class="grid md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <h4 class="text-xs text-gray-500 uppercase tracking-wide">School</h4>
                        <p class="font-medium text-gray-900">{{ $application->school_name }}</p>
                    </div>
                    <div>
                        <h4 class="text-xs text-gray-500 uppercase tracking-wide">Grade</h4>
                        <p class="font-medium text-gray-900">{{ $application->grade }}</p>
                    </div>
                    <div>
                        <h4 class="text-xs text-gray-500 uppercase tracking-wide">Phone</h4>
                        <p class="font-medium text-gray-900">{{ $application->phone ?: 'Not provided' }}</p>
                    </div>
                    <div>
                        <h4 class="text-xs text-gray-500 uppercase tracking-wide">Cohort</h4>
                        <p class="font-medium text-gray-900">{{ $application->cohort->name ?? '-' }}</p>
                    </div>
                    <div>
                        <h4 class="text-xs text-gray-500 uppercase tracking-wide">Guardian Name</h4>
                        <p class="font-medium text-gray-900">{{ $application->guardian_name ?: 'Not provided' }}</p>
                    </div>
                    <div>
                        <h4 class="text-xs text-gray-500 uppercase tracking-wide">Guardian Phone</h4>
                        <p class="font-medium text-gray-900">{{ $application->guardian_phone ?: 'Not provided' }}</p>
                    </div>
                </div>

                {{-- Motivation --}}
                <div class="mb-8">
                    <h4 class="text-xs text-gray-500 uppercase tracking-wide mb-2">Motivation Statement</h4>
                    <div class="bg-gray-50 rounded-lg p-4 text-gray-700 whitespace-pre-line">{{ $application->motivation }}</div>
                </div>

                {{-- Review Actions --}}
                @if($application->status === 'pending')
                <div class="border-t pt-6">
                    <h4 class="font-serif font-bold text-gray-900 mb-4">Review Application</h4>
                    <form method="POST" action="{{ route('admin.applications.update', $application) }}">
                        @csrf
                        @method('PATCH')
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Admin Notes</label>
                            <textarea name="admin_notes" rows="3"
                                      class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-green"
                                      placeholder="Optional notes about this application...">{{ old('admin_notes', $application->admin_notes) }}</textarea>
                        </div>
                        <div class="flex gap-3">
                            <button type="submit" name="status" value="accepted"
                                    class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-6 py-3 rounded-lg font-bold transition-all">
                                ✅ Accept
                            </button>
                            <button type="submit" name="status" value="rejected"
                                    class="bg-ddu-green text-white hover:bg-ddu-blue-dark px-6 py-3 rounded-lg font-bold transition-all">
                                ❌ Reject
                            </button>
                        </div>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
