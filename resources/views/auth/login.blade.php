<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — Stockify</title>
    <script>
        if (localStorage.theme === 'dark' ||
            (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes scanwave {
            0%, 100% { opacity: 0.12; }
            50% { opacity: 1; }
        }
        .bin { animation: scanwave 3.2s ease-in-out infinite; }
    </style>
</head>

<body class="min-h-screen font-sans bg-stone-50 dark:bg-neutral-950 flex">

    {{-- LEFT: BRAND / SIGNATURE PANEL --}}
    <div class="hidden md:flex md:w-1/2 lg:w-[45%] flex-col justify-between
                bg-teal-950 dark:bg-black p-10 lg:p-14 relative overflow-hidden">

        {{-- wordmark --}}
        <div class="relative z-10">
            <span class="text-amber-400 text-xs font-bold uppercase tracking-[0.35em]">Stockify</span>
        </div>

        {{-- signature: scanning stock grid --}}
        <div class="relative z-10 grid grid-cols-8 gap-2.5 my-auto py-10">
            @for ($i = 0; $i < 48; $i++)
                <div class="bin w-full aspect-square rounded-[3px] bg-amber-400"
                     style="animation-delay: {{ number_format($i * 0.065, 3) }}s"></div>
            @endfor
        </div>

        <div class="relative z-10">
            <p class="text-teal-50 text-2xl lg:text-3xl font-bold leading-snug tracking-tight">
                Setiap stok,<br>selalu di bawah kendali.
            </p>
            <p class="text-teal-400 text-sm mt-3">Sistem Manajemen Inventori</p>
        </div>
    </div>

    {{-- RIGHT: LOGIN FORM --}}
    <div class="flex-1 flex items-center justify-center p-6 sm:p-10">
        <div class="w-full max-w-sm">

            {{-- mobile-only header (branding panel is hidden below md) --}}
            <div class="md:hidden text-center mb-8">
                <span class="text-teal-700 dark:text-amber-400 text-xs font-bold uppercase tracking-[0.35em]">Stockify</span>
            </div>

            <h1 class="text-3xl font-bold text-neutral-900 dark:text-white tracking-tight">Masuk</h1>
            <p class="text-neutral-500 dark:text-neutral-400 text-sm mt-2 mb-8">
                Masukkan detail akun untuk mengakses dasbor.
            </p>

            {{-- SESSION STATUS --}}
            @if(session('status'))
                <div class="mb-6 px-4 py-3 rounded-lg border border-teal-200 dark:border-teal-800 bg-teal-50 dark:bg-teal-900/20 text-teal-700 dark:text-teal-400 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- EMAIL --}}
                <div>
                    <label for="email" class="block mb-1.5 text-sm font-semibold text-neutral-700 dark:text-neutral-200">
                        Email
                    </label>
                    <input id="email" type="email" name="email"
                           value="{{ old('email') }}"
                           required autofocus autocomplete="username"
                           placeholder="nama@email.com"
                           class="w-full rounded-lg border border-neutral-300 dark:border-neutral-700
                                  bg-white dark:bg-neutral-900
                                  text-neutral-900 dark:text-white
                                  placeholder-neutral-400 dark:placeholder-neutral-500
                                  px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600 transition">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- PASSWORD --}}
                <div>
                    <label for="password" class="block mb-1.5 text-sm font-semibold text-neutral-700 dark:text-neutral-200">
                        Password
                    </label>
                    <input id="password" type="password" name="password"
                           required autocomplete="current-password"
                           placeholder="••••••••"
                           class="w-full rounded-lg border border-neutral-300 dark:border-neutral-700
                                  bg-white dark:bg-neutral-900
                                  text-neutral-900 dark:text-white
                                  placeholder-neutral-400 dark:placeholder-neutral-500
                                  px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600 transition">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- REMEMBER ME --}}
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember"
                               class="rounded border-neutral-300 text-teal-600 focus:ring-teal-600">
                        <span class="text-sm text-neutral-600 dark:text-neutral-400">Ingat saya</span>
                    </label>
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="text-sm text-teal-700 dark:text-amber-400 hover:underline font-medium">
                            Lupa password?
                        </a>
                    @endif
                </div>

                {{-- LOGIN BUTTON --}}
                <button type="submit"
                        class="w-full py-2.5 rounded-lg font-semibold text-teal-950 text-sm
                               bg-amber-400 hover:bg-amber-300
                               shadow-sm transition-colors duration-150">
                    Masuk ke Dasbor
                </button>

            </form>

            {{-- REGISTER LINK --}}
            @if(Route::has('register'))
                <p class="text-center mt-8 text-sm text-neutral-500 dark:text-neutral-400">
                    Belum punya akun?
                    <a href="{{ route('register') }}"
                       class="text-teal-700 dark:text-amber-400 font-semibold hover:underline">
                        Daftar sekarang
                    </a>
                </p>
            @endif

        </div>
    </div>

    {{-- DARK MODE TOGGLE --}}
    <div class="fixed bottom-6 right-6 z-50">
        <button onclick="toggleTheme()"
                class="w-10 h-10 flex items-center justify-center rounded-full shadow-lg
                       bg-white dark:bg-neutral-800
                       border border-neutral-200 dark:border-neutral-700
                       hover:scale-105 transition-transform duration-200">
            <span id="theme-icon" class="text-base">🌙</span>
        </button>
    </div>

    <script>
        function updateThemeIcon() {
            const el = document.getElementById('theme-icon');
            if (el) el.innerHTML = document.documentElement.classList.contains('dark') ? '☀️' : '🌙';
        }
        function toggleTheme() {
            document.documentElement.classList.toggle('dark');
            localStorage.theme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
            updateThemeIcon();
        }
        document.addEventListener('DOMContentLoaded', updateThemeIcon);
    </script>

</body>
</html>