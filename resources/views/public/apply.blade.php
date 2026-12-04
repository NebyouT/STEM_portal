<x-app-layout title="Apply - Summer Bootcamp">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-10">
            <h1 class="font-serif text-3xl md:text-4xl font-bold text-ddu-dark mb-3">Apply for Summer Bootcamp</h1>
            @if($cohort)
                <p class="text-gray-600">Applying for: <span class="font-semibold text-ddu-blue">{{ $cohort->name }}</span></p>
                @if($cohort->application_deadline)
                    <p class="text-sm text-ddu-green mt-1">⏰ Deadline: {{ $cohort->application_deadline->format('F j, Y') }}</p>
                @endif
            @endif
            <div class="w-24 h-1 bg-ddu-yellow mx-auto mt-4"></div>
        </div>

        @auth
            @if($existingApplication)
                {{-- Student already has a pending/accepted application --}}
                <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100 text-center">
                    <div class="text-5xl mb-4">
                        @if($existingApplication->status === 'accepted')
                            🎉
                        @else
                            ⏳
                        @endif
                    </div>
                    <h2 class="font-serif text-2xl font-bold text-ddu-dark mb-2">
                        @if($existingApplication->status === 'accepted')
                            You're Already Accepted!
                        @else
                            Application Already Submitted
                        @endif
                    </h2>
                    <p class="text-gray-600 mb-4">
                        Your application for <strong>{{ $cohort?->name ?? 'this cohort' }}</strong> is currently
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold
                            @if($existingApplication->status === 'accepted') bg-ddu-green-50 text-ddu-green
                            @else bg-ddu-yellow-50 text-ddu-bronze
                            @endif">
                            {{ ucfirst($existingApplication->status) }}
                        </span>
                    </p>
                    @if($existingApplication->status === 'accepted')
                        <p class="text-ddu-green font-medium mb-4">You are enrolled! Check your dashboard for courses.</p>
                        <a href="{{ route('student.dashboard') }}" class="inline-block bg-ddu-blue text-white hover:bg-ddu-blue-dark px-6 py-3 rounded-lg font-bold transition-all">
                            Go to Dashboard →
                        @endif
                    </a>
                    @else
                        <a href="{{ route('student.dashboard') }}" class="inline-block bg-ddu-blue text-white hover:bg-ddu-blue-dark px-6 py-3 rounded-lg font-bold transition-all">
                            Check Status on Dashboard
                        </a>
                    @endif
                    <p class="text-xs text-gray-400 mt-6">You cannot submit another application for this cohort.</p>
                </div>
            @else
                @if($previousApplication)
                    <div class="bg-ddu-blue-50 border border-ddu-blue/20 rounded-xl p-4 mb-6 flex items-center">
                        <span class="text-ddu-blue text-lg mr-3">ℹ️</span>
                        <div>
                            <p class="text-sm text-ddu-dark font-medium">Your information has been auto-filled from your profile and previous application.</p>
                            <a href="{{ route('student.profile.edit') }}" class="text-xs text-ddu-blue hover:underline">Update your profile →</a>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('public.apply.submit') }}" class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
            @csrf

            <input type="hidden" name="cohort_id" value="{{ $cohort?->id }}">

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <h2 class="font-serif text-xl font-bold text-ddu-dark mb-4 pb-2 border-b border-gray-200">Personal Information</h2>

            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="applicant_name" class="block text-sm font-medium text-ddu-dark mb-1">Full Name *</label>
                    <input type="text" name="applicant_name" id="applicant_name"
                           value="{{ old('applicant_name', $user?->name ?? $previousApplication?->applicant_name ?? '') }}"
                           class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue" required>
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-ddu-dark mb-1">Email Address *</label>
                    <input type="email" name="email" id="email"
                           value="{{ old('email', $user?->email ?? $previousApplication?->email ?? '') }}"
                           class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue" required
                           {{ $user ? 'readonly style="background-color: #f3f4f6"' : '' }}>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="school_name" class="block text-sm font-medium text-ddu-dark mb-1">School Name *</label>
                    <select name="school_name" id="school_name" class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue" required>
                        <option value="">Select your school...</option>
                        @php
                            $schools = [
                                'Dire Dawa Preparatory School',
                                'Kefira Secondary School',
                                'Meshwalekia Secondary School',
                                'Jijiga Road Secondary School',
                                'Gende Gurandign Secondary School',
                                'Kezira Secondary School',
                                'Tewodros Secondary School',
                                'Ayder Secondary School',
                                'Samora Secondary School',
                                'Other',
                            ];
                            $currentSchool = old('school_name', $user?->school_name ?? $previousApplication?->school_name ?? '');
                        @endphp
                        @foreach($schools as $school)
                            <option value="{{ $school }}" {{ $currentSchool === $school ? 'selected' : '' }}>{{ $school }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="grade" class="block text-sm font-medium text-ddu-dark mb-1">Grade Level *</label>
                    <select name="grade" id="grade" class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue" required>
                        <option value="">Select grade...</option>
                        @php $currentGrade = old('grade', $user?->grade ?? $previousApplication?->grade ?? ''); @endphp
                        @for($g = 8; $g <= 12; $g++)
                            <option value="{{ $g }}" {{ $currentGrade == $g ? 'selected' : '' }}>Grade {{ $g }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="mb-6">
                <label for="phone" class="block text-sm font-medium text-ddu-dark mb-1">Phone Number</label>
                <input type="text" name="phone" id="phone"
                       value="{{ old('phone', $user?->phone ?? $previousApplication?->phone ?? '') }}"
                       placeholder="+251..."
                       class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
            </div>

            <h2 class="font-serif text-xl font-bold text-ddu-dark mb-4 pb-2 border-b border-gray-200 mt-8">Guardian Information</h2>

            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="guardian_name" class="block text-sm font-medium text-ddu-dark mb-1">Guardian Name</label>
                    <input type="text" name="guardian_name" id="guardian_name"
                           value="{{ old('guardian_name', $previousApplication?->guardian_name ?? '') }}"
                           class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
                </div>
                <div>
                    <label for="guardian_phone" class="block text-sm font-medium text-ddu-dark mb-1">Guardian Phone</label>
                    <input type="text" name="guardian_phone" id="guardian_phone"
                           value="{{ old('guardian_phone', $previousApplication?->guardian_phone ?? '') }}"
                           class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
                </div>
            </div>

            <h2 class="font-serif text-xl font-bold text-ddu-dark mb-4 pb-2 border-b border-gray-200 mt-8">Motivation Statement</h2>

            <div class="mb-6">
                <label for="motivation" class="block text-sm font-medium text-ddu-dark mb-1">
                    Why do you want to join the Summer Bootcamp? *
                </label>
                <textarea name="motivation" id="motivation" rows="5" required
                          class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue"
                          placeholder="Tell us about your interest in technology...">{{ old('motivation', $previousApplication?->motivation ?? '') }}</textarea>
                <p class="text-xs text-gray-400 mt-1">Minimum 20 characters</p>
            </div>

            <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('public.landing') }}" class="text-gray-500 hover:text-ddu-blue text-sm transition-colors">← Back to Home</a>
                <button type="submit"
                        class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-8 py-3 rounded-lg font-bold transition-all">
                    Submit Application →
                </button>
            </div>
        </form>
        @endif
    </div>
</x-app-layout>
