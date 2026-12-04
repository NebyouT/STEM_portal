<x-app-layout title="My Profile">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Profile Header --}}
        <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-8">
            <div class="h-32 bg-gradient-to-r from-ddu-blue to-blue-500 relative">
                <div class="absolute -bottom-12 left-8">
                    <div class="w-24 h-24 bg-white rounded-full shadow-lg flex items-center justify-center border-4 border-white">
                        <span class="text-ddu-blue font-serif font-bold text-3xl">{{ substr($user->name, 0, 1) }}</span>
                    </div>
                </div>
            </div>
            <div class="pt-16 px-8 pb-6">
                <div class="flex items-start justify-between">
                    <div>
                        <h1 class="font-serif text-2xl font-bold text-ddu-dark">{{ $user->name }}</h1>
                        <p class="text-gray-600">{{ $user->email }}</p>
                        @if($user->school_name)
                            <p class="text-sm text-gray-500 mt-1">{{ $user->school_name }} • Grade {{ $user->grade }}</p>
                        @endif
                    </div>
                    <a href="{{ route('student.profile.edit') }}" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-4 py-2 rounded-lg text-sm font-bold transition-all">
                        Edit Profile
                    </a>
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            {{-- Personal Information --}}
            <div class="bg-white rounded-2xl shadow-md p-6">
                <h2 class="font-serif text-lg font-bold text-ddu-dark mb-4">📋 Personal Information</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Full Name</span>
                        <span class="font-medium text-ddu-dark">{{ $user->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Email</span>
                        <span class="font-medium text-ddu-dark">{{ $user->email }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Phone</span>
                        <span class="font-medium text-ddu-dark">{{ $user->phone ?: 'Not set' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">School</span>
                        <span class="font-medium text-ddu-dark">{{ $user->school_name ?: 'Not set' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Grade</span>
                        <span class="font-medium text-ddu-dark">{{ $user->grade ?: 'Not set' }}</span>
                    </div>
                    @if($user->father_name)
                        <div class="flex justify-between">
                            <span class="text-gray-500">Father's Name</span>
                            <span class="font-medium text-ddu-dark">{{ $user->father_name }}</span>
                        </div>
                    @endif
                    @if($user->address)
                        <div class="flex justify-between">
                            <span class="text-gray-500">Address</span>
                            <span class="font-medium text-ddu-dark">{{ $user->address }}</span>
                        </div>
                    @endif
                    @if($user->date_of_birth)
                        <div class="flex justify-between">
                            <span class="text-gray-500">Date of Birth</span>
                            <span class="font-medium text-ddu-dark">{{ $user->date_of_birth->format('M j, Y') }}</span>
                        </div>
                    @endif
                </div>
                @if($user->about_me)
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <h3 class="text-sm font-medium text-gray-500 mb-1">About Me</h3>
                        <p class="text-sm text-ddu-dark">{{ $user->about_me }}</p>
                    </div>
                @endif
            </div>

            {{-- Applications --}}
            <div class="bg-white rounded-2xl shadow-md p-6">
                <h2 class="font-serif text-lg font-bold text-ddu-dark mb-4">📝 My Applications</h2>
                @if($user->applications->count())
                    <div class="space-y-3">
                        @foreach($user->applications as $app)
                        <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50">
                            <div>
                                <h4 class="font-medium text-ddu-dark text-sm">{{ $app->cohort->name ?? 'Bootcamp' }}</h4>
                                <span class="text-xs text-gray-500">Applied {{ $app->created_at->diffForHumans() }}</span>
                            </div>
                            @if($app->status === 'accepted')
                                <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full font-medium">✅ Accepted</span>
                            @elseif($app->status === 'rejected')
                                <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full font-medium">❌ Rejected</span>
                            @else
                                <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full font-medium">⏳ Pending</span>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    <a href="{{ route('public.apply') }}" class="block mt-4 text-center text-ddu-blue hover:text-ddu-blue-dark text-sm font-medium hover:underline">
                        Apply for Another Cohort →
                    </a>
                @else
                    <p class="text-gray-500 text-sm mb-3">You haven't applied yet.</p>
                    <a href="{{ route('public.apply') }}" class="block text-center bg-ddu-blue text-white hover:bg-ddu-blue-dark py-2 rounded-lg text-sm font-bold">
                        Apply Now →
                    </a>
                @endif
            </div>

            {{-- Enrollments --}}
            <div class="bg-white rounded-2xl shadow-md p-6">
                <h2 class="font-serif text-lg font-bold text-ddu-dark mb-4">📚 My Enrollments</h2>
                @if($user->enrollments->count())
                    <div class="space-y-3">
                        @foreach($user->enrollments as $enrollment)
                        <div class="p-3 rounded-lg bg-gray-50">
                            <div class="flex items-center justify-between mb-1">
                                <h4 class="font-medium text-ddu-dark text-sm">{{ $enrollment->course->title ?? 'Unknown' }}</h4>
                                <span class="font-bold text-ddu-blue text-sm">{{ $enrollment->progress }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-1.5">
                                <div class="bg-ddu-blue h-1.5 rounded-full" style="width: {{ $enrollment->progress }}%"></div>
                            </div>
                            <span class="text-xs text-gray-500 mt-1 block">{{ $enrollment->cohort->name ?? '' }} • {{ ucfirst($enrollment->status) }}</span>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-sm">No enrollments yet.</p>
                @endif
            </div>

            {{-- My Certificates --}}
            <div class="bg-white rounded-2xl shadow-md p-6">
                <h2 class="font-serif text-lg font-bold text-ddu-dark mb-4">🎓 My Certificates</h2>
                @if($user->certificates->count())
                    <div class="space-y-3">
                        @foreach($user->certificates as $cert)
                        <div class="p-3 rounded-lg bg-ddu-green-50 border border-green-100">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="font-medium text-ddu-dark text-sm">{{ $cert->course->title }}</h4>
                                    <span class="text-xs text-gray-500 font-mono">{{ $cert->certificate_number }}</span>
                                </div>
                                <span class="font-bold text-ddu-green text-sm">{{ $cert->final_score }}%</span>
                            </div>
                            <div class="flex items-center gap-2 mt-2">
                                <a href="{{ route('admin.certificates.print', $cert) }}" target="_blank" class="text-xs bg-ddu-blue text-white px-3 py-1 rounded-lg hover:bg-ddu-blue-dark transition-all font-bold">
                                    🖨️ Download
                                </a>
                                <a href="{{ url('/verify/' . $cert->certificate_number) }}" target="_blank" class="text-xs bg-white text-ddu-blue px-3 py-1 rounded-lg border border-ddu-blue hover:bg-ddu-blue-50 transition-all font-bold">
                                    ✅ Verify
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-sm">No certificates yet. Complete a course to earn your certificate!</p>
                @endif
            </div>
        </div>

        {{-- Change Password --}}
        <div class="bg-white rounded-2xl shadow-md p-6 mt-8">
            <h2 class="font-serif text-lg font-bold text-ddu-dark mb-4">🔒 Change Password</h2>
            <form method="POST" action="{{ route('student.profile.password') }}" class="max-w-md">
                @csrf
                @method('PATCH')
                <div class="mb-4">
                    <label class="block text-sm font-medium text-ddu-dark mb-1">Current Password</label>
                    <input type="password" name="current_password" required class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue text-sm">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-ddu-dark mb-1">New Password</label>
                    <input type="password" name="password" required class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue text-sm">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-ddu-dark mb-1">Confirm New Password</label>
                    <input type="password" name="password_confirmation" required class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue text-sm">
                </div>
                <button type="submit" class="bg-ddu-dark text-white hover:bg-gray-800 px-4 py-2 rounded-lg text-sm font-bold transition-all">Update Password</button>
            </form>
        </div>
    </div>
</x-app-layout>
