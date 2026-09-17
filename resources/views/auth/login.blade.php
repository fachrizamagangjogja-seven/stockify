<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - {{ $appSetting->app_name ?? 'Stockify' }}</title>

    {{-- Favicon Dinamis --}}
    @if (!empty($appSetting->app_logo) && file_exists(public_path($appSetting->app_logo)))
        <link rel="icon" type="image/png" href="{{ asset($appSetting->app_logo) }}">
    @else
        <link rel="icon" type="image/svg+xml" href="https://flowbite.com/docs/images/logo.svg">
    @endif

    {{-- Tailwind CDN & Vite untuk kompatibilitas penuh --}}
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-slate-950 via-slate-900 to-blue-950 min-h-screen flex items-center justify-center p-4 font-sans text-slate-100">

    <div class="w-full max-w-md">
        {{-- Card Container --}}
        <div class="bg-slate-900/90 border border-slate-800/80 backdrop-blur-xl rounded-2xl shadow-2xl p-8 space-y-6">
            
            {{-- Header & Branding --}}
            <div class="text-center space-y-2">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-blue-600/10 border border-blue-500/20 text-blue-400 mb-1">
                    @if (!empty($appSetting->app_logo) && file_exists(public_path($appSetting->app_logo)))
                        <img src="{{ asset($appSetting->app_logo) }}" class="h-9 w-9 object-contain" alt="Logo">
                    @else
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    @endif
                </div>
                <h1 class="text-2xl font-extrabold text-white tracking-tight">
                    {{ $appSetting->app_name ?? 'Stockify' }}
                </h1>
                <p class="text-sm text-slate-400">
                    Sistem Manajemen Inventaris & Mutasi Gudang
                </p>
            </div>

            {{-- Notifikasi Sukses --}}
            @if (session('success'))
            <div class="p-3.5 text-sm text-emerald-300 bg-emerald-950/50 border border-emerald-800/80 rounded-xl flex items-center gap-2.5">
                <svg class="w-5 h-5 shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            {{-- Notifikasi Error --}}
            @if (session('error') || $errors->any())
            <div class="p-3.5 text-sm text-rose-300 bg-rose-950/50 border border-rose-800/80 rounded-xl space-y-1">
                <div class="flex items-center gap-2.5 font-medium text-rose-200">
                    <svg class="w-5 h-5 shrink-0 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Gagal masuk ke sistem</span>
                </div>
                @if (session('error'))
                    <p class="text-xs text-rose-300 pl-7">{{ session('error') }}</p>
                @endif
                @if ($errors->any())
                    <ul class="text-xs text-rose-300 pl-7 list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
            @endif

            {{-- Form Login --}}
            <form action="{{ url('/login') }}" method="POST" class="space-y-4">
                @csrf

                {{-- Input Email --}}
                <div class="space-y-1.5">
                    <label for="email" class="block text-sm font-medium text-slate-200">
                        Email Pengguna
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                            </svg>
                        </div>
                        <input type="email" name="email" id="email" value="{{ old('email', 'admin@stockify.com') }}" required autofocus
                               class="w-full pl-10 pr-4 py-2.5 bg-slate-800/90 border border-slate-700 rounded-xl text-white placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                               placeholder="nama@email.com">
                    </div>
                </div>

                {{-- Input Kata Sandi --}}
                <div class="space-y-1.5">
                    <label for="password" class="block text-sm font-medium text-slate-200">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input type="password" name="password" id="password" required
                               class="w-full pl-10 pr-4 py-2.5 bg-slate-800/90 border border-slate-700 rounded-xl text-white placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                               placeholder="••••••••">
                    </div>
                </div>

                {{-- Ingat Saya --}}
                <div class="flex items-center pt-1">
                    <input id="remember" name="remember" type="checkbox"
                           class="w-4 h-4 text-blue-600 bg-slate-800 border-slate-700 rounded focus:ring-blue-500 focus:ring-offset-slate-900 cursor-pointer">
                    <label for="remember" class="ml-2 text-sm text-slate-300 select-none cursor-pointer">
                        Ingat Saya
                    </label>
                </div>

                {{-- Tombol Submit --}}
                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-2.5 px-4 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-500 active:bg-blue-700 rounded-xl shadow-lg shadow-blue-600/30 transition duration-150 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 focus:ring-offset-slate-900 cursor-pointer">
                        Masuk ke Sistem
                    </button>
                </div>
            </form>
        </div>

        {{-- Footer teks --}}
        <p class="mt-6 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} {{ $appSetting->app_name ?? 'Stockify' }}. Seluruh hak cipta dilindungi.
        </p>
    </div>

</body>
</html>