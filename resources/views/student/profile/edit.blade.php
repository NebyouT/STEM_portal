<x-app-layout title="Edit Profile">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('student.profile.show') }}" class="text-ddu-blue hover:underline text-sm mb-4 inline-block">← Back to Profile</a>
        <h1 class="font-serif text-3xl font-bold text-ddu-dark mb-6">Edit Profile</h1>

        <div class="bg-white rounded-2xl shadow-md p-8 border-t-4 border-ddu-blue">
            <form method="POST" action="{{ route('student.profile.update') }}">
                @csrf
                @method('PATCH')

                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                        <ul class="list-disc list-inside text-sm">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-ddu-dark mb-1">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ddu-dark mb-1">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                               class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue" placeholder="+251...">
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-ddu-dark mb-1">School Name</label>
                        <input type="text" name="school_name" value="{{ old('school_name', $user->school_name) }}"
                               class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ddu-dark mb-1">Grade</label>
                        <select name="grade" class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
                            <option value="">Select grade...</option>
                            @for($g = 8; $g <= 12; $g++)
                                <option value="{{ $g }}" {{ old('grade', $user->grade) == $g ? 'selected' : '' }}>Grade {{ $g }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-ddu-dark mb-1">Father's Name</label>
                        <input type="text" name="father_name" value="{{ old('father_name', $user->father_name) }}"
                               class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ddu-dark mb-1">Date of Birth</label>
                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}"
                               class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-ddu-dark mb-1">Address</label>
                    <input type="text" name="address" value="{{ old('address', $user->address) }}"
                           class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue" placeholder="Dire Dawa, Ethiopia">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-ddu-dark mb-1">About Me</label>
                    <textarea name="about_me" rows="4"
                              class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue"
                              placeholder="Tell us about yourself, your interests, and goals...">{{ old('about_me', $user->about_me) }}</textarea>
                </div>

                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <a href="{{ route('student.profile.show') }}" class="text-gray-500 hover:text-gray-700">Cancel</a>
                    <button type="submit" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-8 py-3 rounded-lg font-bold transition-all">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
