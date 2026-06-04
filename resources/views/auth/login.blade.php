<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="text-center mb-6">
        <div class="w-12 h-12 bg-orange-500 rounded-xl flex items-center justify-center mx-auto mb-3">
            <span class="text-white font-bold text-lg">SF</span>
        </div>
        <h2 class="text-xl font-bold text-slate-900">Welcome back</h2>
        <p class="text-sm text-slate-500">Sign in to your StockFlow account</p>
    </div>

    <form method="POST" action="{{ route('login') }}" data-ajax="true">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" class="text-slate-700" />
            <x-text-input id="email" class="block mt-1 w-full border-slate-300 focus:border-orange-500 focus:ring-orange-500/20 rounded-lg" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="admin@stockflow.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
            <p class="text-xs text-slate-400 mt-1"></p>
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="text-slate-700" />
            <x-text-input id="password" class="block mt-1 w-full border-slate-300 focus:border-orange-500 focus:ring-orange-500/20 rounded-lg" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-orange-500 focus:ring-orange-500/20" name="remember">
                <span class="ms-2 text-sm text-slate-600">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-orange-600 hover:text-orange-700 underline" href="{{ route('password.request') }}">{{ __('Forgot password?') }}</a>
            @endif
        </div>

        <div class="mt-6">
            <button type="submit" class="w-full px-4 py-2.5 bg-orange-500 hover:bg-orange-600 text-white font-semibold rounded-lg transition-colors shadow-lg shadow-orange-500/25">Sign In</button>
        </div>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-orange-600 hover:text-orange-700 font-medium">Register</a>
    </p>
</x-guest-layout>
