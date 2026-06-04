<x-guest-layout>
    <div class="text-center mb-6">
        <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center mx-auto mb-3 shadow-lg shadow-blue-600/25">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 0a5 5 0 11-7.072 0 5 5 0 017.072 0zM3 21v-2a4 4 0 014-4h4a4 4 0 014 4v2"/>
            </svg>
        </div>
        <h2 class="text-xl font-bold text-slate-900">Create Account</h2>
        <p class="text-sm text-slate-500">Join StockFlow Pro as a new user</p>
    </div>

    <form method="POST" action="{{ route('register') }}" data-ajax="true" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Full Name')" class="text-slate-700" />
            <x-text-input id="name" class="block mt-1 w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500/20 rounded-lg" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="John Doe" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email Address')" class="text-slate-700" />
            <x-text-input id="email" class="block mt-1 w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500/20 rounded-lg" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <x-input-label for="password" :value="__('Password')" class="text-slate-700" />
                <x-text-input id="password" class="block mt-1 w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500/20 rounded-lg" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-slate-700" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500/20 rounded-lg" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        {{-- Role Selection --}}
        <div>
            <div class="relative py-2">
                <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-200"></div></div>
                <div class="relative flex justify-center"><span class="bg-white px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Register as</span></div>
            </div>
            <div class="grid grid-cols-2 gap-3" id="role-selector">
                <label class="role-option flex flex-col items-center gap-1.5 px-4 py-3.5 rounded-xl border-2 cursor-pointer transition-all duration-150 border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:bg-slate-50 active:scale-[0.97]" data-value="admin">
                    <input type="radio" name="role" value="admin" class="hidden" {{ old('role') === 'admin' ? 'checked' : '' }}>
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                    <span class="text-sm font-semibold">Admin</span>
                    <span class="text-[10px] text-slate-400 text-center leading-tight">Full system access</span>
                </label>
                <label class="role-option flex flex-col items-center gap-1.5 px-4 py-3.5 rounded-xl border-2 cursor-pointer transition-all duration-150 border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:bg-slate-50 active:scale-[0.97]" data-value="staff">
                    <input type="radio" name="role" value="staff" class="hidden" {{ old('role') === 'staff' ? 'checked' : '' }}>
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                    <span class="text-sm font-semibold">Staff</span>
                    <span class="text-[10px] text-slate-400 text-center leading-tight">Limited warehouse view</span>
                </label>
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <button type="submit" class="w-full px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors shadow-lg shadow-blue-600/25 flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM3 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 019.374 21c-2.331 0-4.512-.645-6.374-1.766z"/></svg>
            Create Account
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Already have an account?
        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-medium">Sign in</a>
    </p>
</x-guest-layout>

<script>
(function() {
    var options = document.querySelectorAll('.role-option');
    options.forEach(function(el) {
        var radio = el.querySelector('input[type="radio"]');
        function update() {
            options.forEach(function(o) {
                o.classList.remove('border-blue-500', 'bg-blue-50', 'text-blue-700', 'shadow-md', 'ring-2', 'ring-blue-200');
                o.classList.add('border-slate-200', 'bg-white', 'text-slate-600');
            });
            if (radio.checked) {
                el.classList.remove('border-slate-200', 'bg-white', 'text-slate-600');
                el.classList.add('border-blue-500', 'bg-blue-50', 'text-blue-700', 'shadow-md', 'ring-2', 'ring-blue-200');
            }
        }
        el.addEventListener('click', function(e) {
            radio.checked = true;
            update();
        });
        if (radio.checked) update();
    });
})();
</script>
