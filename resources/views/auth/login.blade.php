<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="البريد الإلكتروني" class="text-slate-800 font-semibold" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="كلمة المرور" class="text-slate-800 font-semibold" />

            <div class="relative mt-1">
                <x-text-input id="password" class="block w-full pl-10"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />
                
                <button type="button" onclick="togglePassword()" class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 hover:text-slate-600 focus:outline-none">
                    <span id="eye-icon">👁️</span>
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-amber-600 shadow-sm focus:ring-amber-500" name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">تذكرني</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-amber-600 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 cursor-pointer transition-colors" href="{{ route('password.request') }}">
                    نسيت كلمة المرور؟
                </a>
            @endif

            <x-primary-button class="ms-3 cursor-pointer">
                تسيجل الدخول
            </x-primary-button>
        </div>
    </form>

    <div class="mt-8 border-t border-gray-100 pt-6">
        <p class="text-center text-sm font-medium text-slate-600 mb-4">الدخول السريع لتجربة النظام:</p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <button type="button" onclick="fillLogin('admin@example.com', 'password')" class="flex flex-col items-center p-3 rounded-xl border border-gray-100 bg-white hover:border-amber-400 hover:shadow-md transition-all group">
                <span class="text-xl mb-1">👑</span>
                <span class="text-xs font-bold text-slate-700">المدير</span>
            </button>
            
            <button type="button" onclick="fillLogin('super@example.com', 'password')" class="flex flex-col items-center p-3 rounded-xl border border-gray-100 bg-white hover:border-amber-400 hover:shadow-md transition-all group">
                <span class="text-xl mb-1">👨‍🏫</span>
                <span class="text-xs font-bold text-slate-700">المشرف</span>
            </button>

            <button type="button" onclick="fillLogin('student@example.com', 'password')" class="flex flex-col items-center p-3 rounded-xl border border-gray-100 bg-white hover:border-amber-400 hover:shadow-md transition-all group">
                <span class="text-xl mb-1">🎓</span>
                <span class="text-xs font-bold text-slate-700">الطالب</span>
            </button>
        </div>
    </div>

    <script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eye-icon');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.innerHTML = '👁️‍🗨️'; 
        } else {
            passwordInput.type = 'password';
            eyeIcon.innerHTML = '👁️';
        }
    }

    function fillLogin(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
        
        // Optional: Add a subtle glow effect to show it's filled
        const btn = document.querySelector('button[type="submit"]');
        if (btn) {
            btn.classList.add('ring-4', 'ring-amber-200');
            setTimeout(() => btn.classList.remove('ring-4', 'ring-amber-200'), 1000);
        }
    }
    </script>
</x-guest-layout>
