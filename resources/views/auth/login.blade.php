<x-app-layout title="Login">
    <div class="min-h-[60vh] flex items-center justify-center py-12 px-4">
        <div class="max-w-md w-full">
            <div class="text-center mb-8">
                <img src="{{ asset('ddu-logo.png') }}" alt="DDU Logo" class="w-20 h-20 rounded-full mx-auto mb-4 shadow-lg">
                <h1 class="font-serif text-2xl font-bold text-ddu-dark">Welcome Back</h1>
                <p class="text-gray-600 mt-1">Sign in to your bootcamp account</p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    <div class="mt-4">
                        <x-input-label for="password" :value="__('Password')" />
                        <x-text-input id="password" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue" type="password" name="password" required autocomplete="current-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
                    <div class="block mt-4">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-ddu-blue focus:ring-ddu-blue" name="remember">
                            <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between mt-6">
                        @if (Route::has('password.request'))
                            <a class="underline text-sm text-ddu-blue hover:text-ddu-blue-dark" href="{{ route('password.request') }}">{{ __('Forgot password?') }}</a>
                        @endif
                        <button type="submit" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-6 py-2 rounded-lg font-bold transition-all">{{ __('Log in') }}</button>
                    </div>
                </form>

                <div class="mt-6 text-center text-sm text-gray-500">
                    Don't have an account? <a href="{{ route('register') }}" class="text-ddu-blue font-medium hover:underline">Register</a>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-400 mb-2">Demo Accounts (password: <code class="bg-gray-50 px-1 rounded">password</code>)</p>
                    <div class="grid grid-cols-3 gap-2 text-xs">
                        <div class="bg-ddu-blue-50 rounded-lg p-2 text-center">
                            <div class="font-medium text-ddu-blue">Admin</div>
                            <div class="text-gray-500">admin@bootcamp.com</div>
                        </div>
                        <div class="bg-ddu-yellow-50 rounded-lg p-2 text-center">
                            <div class="font-medium text-ddu-bronze">Lecturer</div>
                            <div class="text-gray-500">lecturer@bootcamp.com</div>
                        </div>
                        <div class="bg-ddu-green-50 rounded-lg p-2 text-center">
                            <div class="font-medium text-ddu-green">Student</div>
                            <div class="text-gray-500">student1@bootcamp.com</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
