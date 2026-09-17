<nav class="fixed z-50 w-full bg-blue-700 border-b border-blue-800 dark:bg-gray-800 dark:border-gray-700 transition-colors">
    <div class="px-3 py-3 lg:px-5 lg:pl-3">
        <div class="flex items-center justify-between">
            
            {{-- SISI KIRI: HAMBURGER & LOGO SISTEM --}}
            <div class="flex items-center justify-start">
                <button id="toggleSidebarMobile" aria-expanded="true" aria-controls="sidebar" 
                        class="p-2 rounded-lg cursor-pointer lg:hidden hover:bg-blue-800 dark:hover:bg-gray-700 transition"
                        style="color: #ffffff !important;">
                    <svg id="toggleSidebarMobileHamburger" class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h6a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                    <svg id="toggleSidebarMobileClose" class="hidden w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </button>

                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 ms-2 lg:ms-0">
                    @if (!empty($appSetting->app_logo) && file_exists(public_path($appSetting->app_logo)))
                        <img src="{{ asset($appSetting->app_logo) }}" class="h-8 w-auto object-contain" alt="Logo">
                    @else
                        <img src="https://flowbite.com/docs/images/logo.svg" class="h-8 mr-1" alt="Logo Default">
                    @endif

                    <span class="self-center text-lg font-bold sm:text-xl whitespace-nowrap text-white dark:text-white tracking-tight">
                        {{ $appSetting->app_name ?? 'Stockify' }}
                    </span>
                </a>
            </div>

            {{-- SISI KANAN: NOTIFIKASI, APPS, TEMA, & PROFIL --}}
            <div class="flex items-center gap-1.5 sm:gap-2">

                <!-- 1. Tombol Notifikasi (Putih Terang) -->
                <button type="button" data-dropdown-toggle="notification-dropdown" 
                        class="p-2 rounded-lg hover:bg-blue-800 dark:hover:bg-gray-700 transition"
                        style="color: #ffffff !important;">
                    <span class="sr-only">Lihat notifikasi</span>
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"></path>
                    </svg>
                </button>
                
                {{-- Dropdown Notifikasi --}}
                <div class="z-50 hidden max-w-sm my-4 overflow-hidden text-base list-none bg-white divide-y divide-gray-100 rounded-xl shadow-xl dark:divide-gray-600 dark:bg-gray-700" id="notification-dropdown">
                    <div class="block px-4 py-2 text-sm font-semibold text-center text-gray-700 bg-gray-50 dark:bg-gray-700 dark:text-gray-300 border-b border-gray-100 dark:border-gray-600">
                        Notifikasi Sistem
                    </div>
                    <div>
                        <a href="{{ route('dashboard') }}" class="flex px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <div class="w-full pl-1">
                                <div class="text-gray-800 font-semibold text-sm mb-0.5 dark:text-gray-200">Sistem Inventaris Aktif</div>
                                <div class="text-xs text-blue-600 dark:text-blue-400">Semua servis berjalan normal</div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- 2. Tombol Navigasi Cepat (Putih Terang) -->
                <button type="button" data-dropdown-toggle="apps-dropdown" 
                        class="hidden sm:flex p-2 rounded-lg hover:bg-blue-800 dark:hover:bg-gray-700 transition"
                        style="color: #ffffff !important;">
                    <span class="sr-only">Menu Cepat</span>
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                </button>
                
                {{-- Dropdown Navigasi Cepat (Produk Biru, Masuk Hijau, Keluar Merah) --}}
                <div class="z-50 hidden max-w-sm my-4 overflow-hidden text-base list-none bg-white divide-y divide-gray-100 rounded-xl shadow-xl dark:bg-gray-700 dark:divide-gray-600" id="apps-dropdown">
                    <div class="block px-4 py-2 text-sm font-semibold text-center text-gray-700 bg-gray-50 dark:bg-gray-700 dark:text-gray-300 border-b border-gray-100 dark:border-gray-600">
                        Navigasi Cepat
                    </div>
                    <div class="grid grid-cols-3 gap-3 p-4">
                        {{-- Produk (Biru) --}}
                        <a href="{{ route('products.index') }}" class="block p-3 text-center rounded-xl hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                            <svg class="mx-auto mb-1.5 w-6 h-6" style="color: #2563eb !important; fill: currentColor;" viewBox="0 0 20 20">
                                <path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z"></path>
                                <path fill-rule="evenodd" d="M3 8h14v7a2 2 0 01-2 2H5a2 2 0 01-2-2V8zm5 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            <div class="text-xs font-semibold text-gray-900 dark:text-white">Produk</div>
                        </a>

                        {{-- Masuk (Hijau Menyala) --}}
                        <a href="{{ route('stock-in.index') }}" class="block p-3 text-center rounded-xl hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                            <svg class="mx-auto mb-1.5 w-6 h-6" style="stroke: #10b981 !important; color: #10b981 !important;" fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <div class="text-xs font-semibold text-gray-900 dark:text-white">Masuk</div>
                        </a>

                        {{-- Keluar (Merah Menyala) --}}
                        <a href="{{ route('stock-out.index') }}" class="block p-3 text-center rounded-xl hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                            <svg class="mx-auto mb-1.5 w-6 h-6" style="stroke: #ef4444 !important; color: #ef4444 !important;" fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"></path>
                            </svg>
                            <div class="text-xs font-semibold text-gray-900 dark:text-white">Keluar</div>
                        </a>
                    </div>
                </div>

                <!-- 3. Tombol Dark Mode (Kuning Emas) -->
                <button id="theme-toggle" type="button" 
                        class="p-2 rounded-lg cursor-pointer transition focus:outline-none hover:bg-blue-800 dark:hover:bg-gray-700"
                        style="color: #facc15 !important;"
                        title="Ubah tema mode terang / gelap">
                    
                    {{-- Ikon Bulan (Mode Terang) --}}
                    <svg id="theme-toggle-dark-icon" class="w-5 h-5 block dark:hidden" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                    </svg>
                    
                    {{-- Ikon Matahari (Mode Gelap) --}}
                    <svg id="theme-toggle-light-icon" class="w-5 h-5 hidden dark:block" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path>
                    </svg>
                </button>

                <!-- 4. Profil User -->
                <div class="flex items-center ml-1">
                    <button type="button" 
                            class="flex text-sm rounded-full ring-2 ring-blue-300 dark:ring-gray-600 focus:ring-4 focus:ring-blue-400 dark:focus:ring-gray-600 transition" 
                            id="user-menu-button-2" 
                            aria-expanded="false" 
                            data-dropdown-toggle="dropdown-2">
                        <span class="sr-only">Buka menu pengguna</span>
                        <img class="w-8 h-8 rounded-full object-cover" 
                             src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Admin') }}&background=1d4ed8&color=fff&bold=true" 
                             alt="Avatar Pengguna">
                    </button>

                    {{-- Dropdown Profil --}}
                    <div class="z-50 hidden my-4 text-base list-none bg-white divide-y divide-gray-100 rounded-xl shadow-xl dark:bg-gray-700 dark:divide-gray-600 min-w-[200px]" id="dropdown-2">
                        <div class="px-4 py-3" role="none">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white" role="none">
                                {{ Auth::user()->name ?? 'Administrator' }}
                            </p>
                            <p class="text-xs font-medium text-gray-500 truncate dark:text-gray-300 mt-0.5" role="none">
                                {{ Auth::user()->email ?? 'admin@stockify.com' }}
                            </p>
                        </div>

                        <ul class="py-1" role="none">
                            <li>
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-600 transition" role="menuitem">
                                    Dashboard
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-600 transition" role="menuitem">
                                    Pengaturan Profil
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('reports.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-600 transition" role="menuitem">
                                    Laporan Mutasi
                                </a>
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="block m-0">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-gray-600 transition" role="menuitem">
                                        Keluar (Sign out)
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>
</nav>

{{-- SCRIPT TOGGLE DARK/LIGHT MODE --}}
<script>
    (function() {
        const toggleBtn = document.getElementById('theme-toggle');
        if (toggleBtn) {
            toggleBtn.onclick = function() {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                }
            };
        }
    })();
</script>