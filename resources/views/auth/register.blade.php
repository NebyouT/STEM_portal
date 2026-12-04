<x-app-layout title="Register">
    <div class="min-h-[60vh] flex items-center justify-center py-12 px-4">
        <div class="max-w-md w-full">
            <div class="text-center mb-8">
                <img src="{{ asset('ddu-logo.png') }}" alt="DDU Logo" class="w-20 h-20 rounded-full mx-auto mb-4 shadow-lg">
                <h1 class="font-serif text-2xl font-bold text-ddu-dark">Create Account</h1>
                <p class="text-gray-600 mt-1">Join the Dire Dawa University Summer Bootcamp</p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div>
                        <x-input-label for="name" :value="__('Full Name')" />
                        <x-text-input id="name" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    <div class="mt-4">
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue" type="email" name="email" :value="old('email')" required autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    <div class="mt-4">
                        <x-input-label for="password" :value="__('Password')" />
                        <x-text-input id="password" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue" type="password" name="password" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
                    <div class="mt-4">
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                        <x-text-input id="password_confirmation" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue" type="password" name="password_confirmation" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>
                    <div class="flex items-center justify-end mt-6">
                        <button type="submit" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-6 py-2 rounded-lg font-bold transition-all">{{ __('Register') }}</button>
                    </div>
                </form>
                <div class="mt-6 text-center text-sm text-gray-500">
                    Already have an account? <a href="{{ route('login') }}" class="text-ddu-blue font-medium hover:underline">Login</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
