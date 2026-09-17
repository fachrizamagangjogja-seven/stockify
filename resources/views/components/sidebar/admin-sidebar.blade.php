<style>
    /* ==========================================================================
       1. HILANGKAN GARIS PUTIH & SCROLLBAR (TAMPILAN RINGKAS 1 LAYAR)
       ========================================================================== */
    nav, 
    nav.fixed,
    .fixed.z-50.w-full {
        border-bottom: 1px solid #1e3a8a !important;
        box-shadow: none !important;
    }

    aside, 
    aside > div,
    #sidebar,
    #sidebar > div {
        scrollbar-width: none !important;
        -ms-overflow-style: none !important;
    }
    aside::-webkit-scrollbar, 
    aside > div::-webkit-scrollbar,
    #sidebar::-webkit-scrollbar,
    #sidebar > div::-webkit-scrollbar {
        display: none !important;
    }

    /* ==========================================================================
       2. LATAR DEEP NAVY SOLID (#172554)
       ========================================================================== */
    html:not(.dark) aside,
    html:not(.dark) aside div,
    html:not(.dark) #sidebar,
    html:not(.dark) #sidebar div {
        background-color: #172554 !important;
        border-right-color: #1e3a8a !important;
    }

    /* ==========================================================================
       3. TIPOGRAFI & MENU KOMPAK
       ========================================================================== */
    .sidebar-section-title {
        display: block;
        padding: 0.35rem 0.5rem 0.15rem 0.5rem;
        font-size: 0.625rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #93c5fd !important;
    }
    html.dark .sidebar-section-title {
        color: #94a3b8 !important;
    }

    html:not(.dark) aside a,
    html:not(.dark) aside a span {
        color: #ffffff !important;
        font-size: 0.8125rem !important;
        font-weight: 500;
    }

    html:not(.dark) aside a svg {
        color: #93c5fd !important;
    }

    html:not(.dark) aside a:hover {
        background-color: rgba(255, 255, 255, 0.12) !important;
        color: #ffffff !important;
    }
    html:not(.dark) aside a:hover svg {
        color: #ffffff !important;
    }

    /* Menu Aktif Tunggal (Biru Terang Menyala) */
    html:not(.dark) aside a.stk-active-menu,
    html:not(.dark) #sidebar a.stk-active-menu {
        background-color: #2563eb !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.4) !important;
    }
    html:not(.dark) aside a.stk-active-menu svg {
        color: #ffffff !important;
    }

    aside ul li a {
        padding-top: 0.4rem !important;
        padding-bottom: 0.4rem !important;
        padding-left: 0.65rem !important;
        padding-right: 0.65rem !important;
        border-radius: 0.5rem !important;
    }
</style>

<x-sidebar-dashboard>
    {{-- 1. Dashboard --}}
    <x-sidebar-menu-dashboard routeName="dashboard" title="Dashboard"/>

    {{-- PEMISAH: MASTER DATA --}}
    @if(in_array(auth()->user()->role, ['admin', 'manager']))
        <li class="pt-1"><span class="sidebar-section-title">Master Data</span></li>
    @endif

    {{-- 2. Master Kategori --}}
    @if(auth()->user()->role === 'admin')
        <x-sidebar-menu-dashboard routeName="categories.index" title="Kategori"/>
    @endif

    {{-- 3. Master Supplier & Produk --}}
    @if(in_array(auth()->user()->role, ['admin', 'manager']))
        <x-sidebar-menu-dashboard routeName="suppliers.index" title="Supplier"/>
        <x-sidebar-menu-dashboard routeName="products.index" title="Produk"/>
    @endif

    {{-- PEMISAH: MUTASI & FISIK --}}
    <li class="pt-1"><span class="sidebar-section-title">Mutasi & Fisik</span></li>

    {{-- 4. Operasional Mutasi --}}
    <x-sidebar-menu-dashboard routeName="stock-in.index" title="Barang Masuk"/>
    <x-sidebar-menu-dashboard routeName="stock-out.index" title="Barang Keluar"/>
    <x-sidebar-menu-dashboard routeName="stock-opname.index" title="Stock Opname"/>

    {{-- PEMISAH: LAPORAN --}}
    @if(in_array(auth()->user()->role, ['admin', 'manager']))
        <li class="pt-1"><span class="sidebar-section-title">Laporan</span></li>
        <x-sidebar-menu-dashboard routeName="reports.index" title="Riwayat Transaksi"/>
        <x-sidebar-menu-dashboard routeName="reports.stock" title="Laporan Stok"/>
    @endif

    {{-- PEMISAH: SISTEM --}}
    @if(auth()->user()->role === 'admin')
        <li class="pt-1"><span class="sidebar-section-title">Sistem</span></li>
        <x-sidebar-menu-dashboard routeName="reports.activities" title="Log Aktivitas"/>
        <x-sidebar-menu-dashboard routeName="users.index" title="Manajemen Pengguna"/>
    @endif
</x-sidebar-dashboard>

{{-- SCRIPT HIGHLIGHT MENU AKTIF (HANYA MEMILIH SATU MENU YANG PALING TEPAT) --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const currentPath = window.location.pathname.replace(/\/$/, "");
        const allLinks = document.querySelectorAll('aside a');
        
        let targetLink = null;
        let maxMatchLength = -1;

        // Bersihkan state aktif sebelumnya
        allLinks.forEach(link => link.classList.remove('stk-active-menu'));

        allLinks.forEach(link => {
            try {
                const linkPath = new URL(link.href, window.location.origin).pathname.replace(/\/$/, "");
                
                // 1. Jika URL sama persis (Exact Match), jadikan pemenang mutlak
                if (linkPath === currentPath) {
                    targetLink = link;
                    maxMatchLength = 9999;
                } 
                // 2. Jika sub-halaman (misal: /products/create atau /products/1/edit)
                // Hanya berlaku jika belum ada menu yang cocok persis
                else if (maxMatchLength < 9999 && linkPath !== '' && linkPath !== '/dashboard') {
                    if (currentPath.startsWith(linkPath + '/') && linkPath.length > maxMatchLength) {
                        maxMatchLength = linkPath.length;
                        targetLink = link;
                    }
                }
            } catch(e) {}
        });

        // Hanya tandai satu menu yang terpilih
        if (targetLink) {
            targetLink.classList.add('stk-active-menu');
        }
    });
</script>