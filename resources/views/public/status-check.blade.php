<x-app-layout title="Check Application Status">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-10">
            <h1 class="font-serif text-3xl font-bold text-ddu-dark mb-3">Check Application Status</h1>
            <p class="text-gray-600">Enter your email address to see the status of your application(s).</p>
            <div class="w-24 h-1 bg-ddu-yellow mx-auto mt-4"></div>
        </div>

        <form method="POST" action="{{ route('public.status-check.post') }}" class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-ddu-yellow mb-8">
            @csrf
            <div class="flex gap-4">
                <div class="flex-1">
                    <label for="email" class="block text-sm font-medium text-ddu-dark mb-1">Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                           class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue"
                           placeholder="Enter the email you used in your application">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="bg-ddu-yellow text-ddu-blue hover:bg-yellow-400 px-6 py-3 rounded-lg font-bold transition-all">
                        Check Status
                    </button>
                </div>
            </div>
        </form>

        @if(isset($applications))
            @if($applications->count())
                <div class="space-y-4">
                    @foreach($applications as $app)
                        <div class="bg-white rounded-xl shadow p-6 ethiopian-border">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="font-serif font-bold text-lg text-ddu-dark">{{ $app->cohort->name ?? 'Bootcamp' }}</h3>
                                    <p class="text-sm text-gray-500 mt-1">Applied as: {{ $app->applicant_name }}</p>
                                    <p class="text-sm text-gray-500">School: {{ $app->school_name }} • Grade: {{ $app->grade }}</p>
                                </div>
                                <div>
                                    @if($app->status === 'accepted')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                            ✅ Accepted
                                        </span>
                                    @elseif($app->status === 'rejected')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                            ❌ Not Accepted
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                            ⏳ Pending Review
                                        </span>
                                    @endif
                                </div>
                            </div>
                            @if($app->admin_notes)
                                <div class="mt-3 text-sm text-gray-600 bg-gray-50 rounded-lg p-3">
                                    <strong>Notes:</strong> {{ $app->admin_notes }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-xl shadow p-8 text-center">
                    <p class="text-gray-500">No applications found for this email address.</p>
                    <a href="{{ route('public.apply') }}" class="text-ddu-blue hover:underline mt-2 inline-block font-medium">Apply now →</a>
                </div>
            @endif
        @endif
    </div>
</x-app-layout>
