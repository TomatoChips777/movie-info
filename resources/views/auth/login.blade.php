<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="text-center mb-6">
        <h2 class="text-3xl font-bold text-white mb-2" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.8);">Welcome Back</h2>
        <p class="text-white/90 text-lg" style="text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.8); font-weight: 300;">Sign in to your account</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-white mb-3" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.8);">{{ __('Email') }}</label>
            <input id="email" class="block w-full px-4 py-4 bg-white/95 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-500 focus:ring-2 focus:ring-red-500 focus:border-red-500 text-base" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Enter your email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-300" />
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-white mb-3" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.8);">{{ __('Password') }}</label>
            <input id="password" class="block w-full px-4 py-4 bg-white/95 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-500 focus:ring-2 focus:ring-red-500 focus:border-red-500 text-base" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-300" />
        </div>

        <div class="flex items-center justify-between pt-2">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-red-600 shadow-sm focus:ring-red-500 w-4 h-4" name="remember">
                <span class="ms-2 text-sm text-white font-medium" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.8);">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="underline text-sm text-red-400 hover:text-red-300 font-medium" href="{{ route('password.request') }}" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.8);">
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        <div class="pt-6">
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-4 px-6 rounded-lg transition duration-200 shadow-lg hover:shadow-xl text-lg">
                {{ __('LOG IN') }}
            </button>
        </div>

        <div class="text-center pt-4">
            <p class="text-sm text-white/90" style="text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.8); font-weight: 300;">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-red-400 hover:text-red-300 font-semibold underline">
                    {{ __('Register here') }}
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
