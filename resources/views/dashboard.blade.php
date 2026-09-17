@extends('layouts.dashboard')

@section('sidebar')
    <x-sidebar.admin-sidebar />
@endsection

@section('navbar')
    <x-navbar-dashboard></x-navbar-dashboard>
@endsection

@section('content')
<style>
    /* ==========================================================================
       SISTEM VARIABEL WARNA (100% KONSISTEN DI MODE TERANG & MODE GELAP)
       ========================================================================== */
    :root {
        /* Mode Terang (Light Mode) */
        --theme-card-bg: #ffffff;
        --theme-card-border: #e2e8f0;
        --theme-text-main: #0f172a;
        --theme-text-muted: #64748b;
        
        --theme-btn-sec-bg: #f1f5f9;
        --theme-btn-sec-text: #334155;
        --theme-btn-sec-border: #cbd5e1;

        --theme-badge-admin-bg: #eff6ff;
        --theme-badge-admin-text: #1d4ed8;
        --theme-badge-admin-border: #bfdbfe;

        --theme-stat1-icon-bg: #eff6ff;
        --theme-stat1-icon-text: #2563eb;
        --theme-stat1-icon-border: #bfdbfe;

        --theme-stat2-border: #93c5fd;
        --theme-stat2-text: #2563eb;

        --theme-stat3-icon-bg: #ecfdf5;
        --theme-stat3-icon-text: #059669;
        --theme-stat3-icon-border: #a7f3d0;

        --theme-stat4-border: #fecdd3;
        --theme-stat4-text: #e11d48;
        --theme-stat4-icon-bg: #fff1f2;
        --theme-stat4-icon-text: #e11d48;
        --theme-stat4-icon-border: #fecdd3;

        --theme-legend-in-bg: #eff6ff;
        --theme-legend-in-text: #1d4ed8;
        --theme-legend-in-border: #bfdbfe;

        --theme-legend-out-bg: #fff1f2;
        --theme-legend-out-text: #be123c;
        --theme-legend-out-border: #fecdd3;

        --theme-table-th-bg: #f8fafc;
        --theme-table-th-text: #475569;
        --theme-table-th-border: #e2e8f0;
        --theme-table-tr-border: #f1f5f9;
        --theme-table-tr-hover: #f1f5f9;
        --theme-sku-text: #94a3b8;
    }

    html.dark, .dark {
        /* Mode Gelap (Dark Mode) */
        --theme-card-bg: #1e293b;
        --theme-card-border: #334155;
        --theme-text-main: #f8fafc;
        --theme-text-muted: #94a3b8;

        --theme-btn-sec-bg: #334155;
        --theme-btn-sec-text: #f1f5f9;
        --theme-btn-sec-border: #475569;

        --theme-badge-admin-bg: rgba(37, 99, 235, 0.25);
        --theme-badge-admin-text: #93c5fd;
        --theme-badge-admin-border: #3b82f6;

        --theme-stat1-icon-bg: rgba(37, 99, 235, 0.2);
        --theme-stat1-icon-text: #60a5fa;
        --theme-stat1-icon-border: rgba(59, 130, 246, 0.4);

        --theme-stat2-border: rgba(37, 99, 235, 0.5);
        --theme-stat2-text: #38bdf8;

        --theme-stat3-icon-bg: rgba(16, 185, 129, 0.2);
        --theme-stat3-icon-text: #34d399;
        --theme-stat3-icon-border: rgba(16, 185, 129, 0.4);

        --theme-stat4-border: rgba(244, 63, 94, 0.4);
        --theme-stat4-text: #fb7185;
        --theme-stat4-icon-bg: rgba(244, 63, 94, 0.2);
        --theme-stat4-icon-text: #fb7185;
        --theme-stat4-icon-border: rgba(244, 63, 94, 0.4);

        --theme-legend-in-bg: rgba(37, 99, 235, 0.25);
        --theme-legend-in-text: #93c5fd;
        --theme-legend-in-border: #2563eb;

        --theme-legend-out-bg: rgba(244, 63, 94, 0.25);
        --theme-legend-out-text: #fda4af;
        --theme-legend-out-border: #e11d48;

        --theme-table-th-bg: #0f172a;
        --theme-table-th-text: #94a3b8;
        --theme-table-th-border: #334155;
        --theme-table-tr-border: #1e293b;
        --theme-table-tr-hover: #334155;
        --theme-sku-text: #64748b;
    }

    /* ==========================================================================
       KOMPONEN BADGE SKU (STANDAR KONSISTEN DENGAN MENU PRODUK)
       ========================================================================== */
    .badge-sku {
        display: inline-flex;
        align-items: center;
        padding: 0.18rem 0.55rem;
        font-size: 0.75rem;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-weight: 700;
        border-radius: 0.45rem;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        line-height: 1.25;
    }

    html.dark .badge-sku,
    .dark .badge-sku {
        background-color: #172554 !important;
        color: #60a5fa !important;
        border: 1px solid #1d4ed8 !important;
    }

    /* KELAS BANTUAN BERBASIS VARIABEL */
    .app-card {
        background-color: var(--theme-card-bg) !important;
        border: 1px solid var(--theme-card-border) !important;
    }
    .app-title {
        color: var(--theme-text-main) !important;
    }
    .app-muted {
        color: var(--theme-text-muted) !important;
    }
    .app-btn-sec {
        background-color: var(--theme-btn-sec-bg) !important;
        color: var(--theme-btn-sec-text) !important;
        border: 1px solid var(--theme-btn-sec-border) !important;
    }

    /* TABEL STYLING */
    .app-table th {
        background-color: var(--theme-table-th-bg) !important;
        color: var(--theme-table-th-text) !important;
        border-bottom: 1px solid var(--theme-table-th-border) !important;
    }
    .app-table td {
        border-bottom: 1px solid var(--theme-table-tr-border) !important;
        background-color: transparent !important;
    }
    .app-table tr:hover td {
        background-color: var(--theme-table-tr-hover) !important;
    }

    /* GRID RESPONSIVE 4 KOLOM */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat({{ in_array(auth()->user()->role, ['admin', 'manager']) ? 4 : 3 }}, minmax(0, 1fr));
        gap: 1.25rem;
    }
    @media (max-width: 1024px) {
        .stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .stat-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="p-4 sm:p-6 space-y-6">

    <!-- 1. BANNER SELAMAT DATANG -->
    <div class="app-card rounded-2xl p-6 sm:p-8 text-center flex flex-col items-center justify-center space-y-3 shadow-sm">
        <div class="flex items-center justify-center gap-2.5 flex-wrap">
            <h1 class="app-title text-2xl sm:text-3xl font-extrabold tracking-tight">
                Selamat Datang, {{ auth()->user()->name ?? 'Pengguna' }}!
            </h1>

            @php
                $role = auth()->user()->role ?? 'staff';
            @endphp
            @if ($role === 'admin')
                <span class="px-3 py-0.5 text-xs font-bold rounded-full"
                      style="background-color: var(--theme-badge-admin-bg) !important; color: var(--theme-badge-admin-text) !important; border: 1px solid var(--theme-badge-admin-border) !important;">
                    Admin
                </span>
            @elseif ($role === 'manager')
                <span class="px-3 py-0.5 text-xs font-bold rounded-full"
                      style="background-color: rgba(99, 102, 241, 0.2) !important; color: #a5b4fc !important; border: 1px solid #6366f1 !important;">
                    Manager Gudang
                </span>
            @else
                <span class="px-3 py-0.5 text-xs font-bold rounded-full"
                      style="background-color: rgba(16, 185, 129, 0.2) !important; color: #6ee7b7 !important; border: 1px solid #10b981 !important;">
                    Staf Gudang
                </span>
            @endif
        </div>

        <p class="app-muted text-sm max-w-xl text-center">
            Ringkasan operasional dan pemantauan pergerakan inventaris gudang secara <em>real-time</em>.
        </p>

        <!-- Tombol Aksi Cepat -->
        <div class="flex items-center justify-center gap-3 pt-2">
            <a href="{{ route('stock-in.index') }}" 
               class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold rounded-xl text-white shadow-md transition hover:opacity-95 active:scale-[0.98]"
               style="background-color: #2563eb !important; color: #ffffff !important;">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Barang Masuk
            </a>
            <a href="{{ route('stock-out.index') }}" 
               class="app-btn-sec inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold rounded-xl shadow-sm transition active:scale-[0.98]">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                </svg>
                Barang Keluar
            </a>
        </div>
    </div>

    <!-- 2. KARTU STATISTIK (4 KOLOM) -->
    <div class="stat-grid">
        
        <!-- Total Produk -->
        <div class="app-card p-5 rounded-2xl flex flex-col justify-between shadow-sm">
            <div class="flex items-center justify-between">
                <span class="app-muted text-xs font-bold uppercase tracking-wider">Total Produk</span>
                <span class="w-10 h-10 rounded-xl flex items-center justify-center"
                      style="background-color: var(--theme-stat1-icon-bg) !important; color: var(--theme-stat1-icon-text) !important; border: 1px solid var(--theme-stat1-icon-border) !important;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </span>
            </div>
            <div class="mt-4">
                <h3 class="app-title text-2xl font-extrabold">{{ $totalProducts }}</h3>
                <p class="app-muted text-xs mt-1">Item aktif terdaftar di katalog</p>
            </div>
        </div>

        <!-- Total Stok Fisik -->
        <div class="app-card p-5 rounded-2xl flex flex-col justify-between shadow-sm"
             style="border-color: var(--theme-stat2-border) !important;">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider"
                      style="color: var(--theme-stat2-text) !important;">Total Stok Fisik</span>
                <span class="w-10 h-10 rounded-xl flex items-center justify-center shadow-md text-white"
                      style="background-color: #2563eb !important;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </span>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-extrabold" style="color: var(--theme-stat2-text) !important;">
                    {{ number_format($totalStockUnits, 0, ',', '.') }}
                </h3>
                <p class="app-muted text-xs mt-1">Unit barang fisik di gudang</p>
            </div>
        </div>

        @if (in_array(auth()->user()->role, ['admin', 'manager']))
        <!-- Valuasi Nilai Aset -->
        <div class="app-card p-5 rounded-2xl flex flex-col justify-between shadow-sm">
            <div class="flex items-center justify-between">
                <span class="app-muted text-xs font-bold uppercase tracking-wider">Valuasi Nilai Aset</span>
                <span class="w-10 h-10 rounded-xl flex items-center justify-center"
                      style="background-color: var(--theme-stat3-icon-bg) !important; color: var(--theme-stat3-icon-text) !important; border: 1px solid var(--theme-stat3-icon-border) !important;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
            </div>
            <div class="mt-4">
                <h3 class="app-title text-2xl font-extrabold">Rp {{ number_format($totalValuation, 0, ',', '.') }}</h3>
                <p class="app-muted text-xs mt-1">Estimasi modal beli barang</p>
            </div>
        </div>
        @endif

        <!-- Perlu Restock -->
        <div class="app-card p-5 rounded-2xl flex flex-col justify-between shadow-sm"
             style="border-color: var(--theme-stat4-border) !important;">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider"
                      style="color: var(--theme-stat4-text) !important;">Perlu Restock</span>
                <span class="w-10 h-10 rounded-xl flex items-center justify-center"
                      style="background-color: var(--theme-stat4-icon-bg) !important; color: var(--theme-stat4-icon-text) !important; border: 1px solid var(--theme-stat4-icon-border) !important;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </span>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-extrabold" style="color: var(--theme-stat4-text) !important;">
                    {{ $criticalStockProducts->count() }}
                </h3>
                <p class="app-muted text-xs mt-1">Item di bawah stok minimum</p>
            </div>
        </div>

    </div>

    <!-- 3. GRAFIK TREN MUTASI STOK -->
    <div class="app-card p-6 rounded-2xl shadow-sm">
        <div class="flex flex-col items-center justify-center text-center mb-4 space-y-2">
            <h2 class="app-title text-lg font-bold">Tren Mutasi Stok Gudang</h2>
            <p class="app-muted text-xs">Volume barang masuk vs barang keluar dalam 7 hari terakhir</p>
            
            <div class="flex items-center justify-center gap-4 pt-1 text-xs font-semibold">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full"
                      style="background-color: var(--theme-legend-in-bg) !important; color: var(--theme-legend-in-text) !important; border: 1px solid var(--theme-legend-in-border) !important;">
                    <span class="w-2.5 h-2.5 rounded-full" style="background-color: #2563eb;"></span> Barang Masuk
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full"
                      style="background-color: var(--theme-legend-out-bg) !important; color: var(--theme-legend-out-text) !important; border: 1px solid var(--theme-legend-out-border) !important;">
                    <span class="w-2.5 h-2.5 rounded-full" style="background-color: #e11d48;"></span> Barang Keluar
                </span>
            </div>
        </div>
        
        <iframe id="chart-frame" class="w-full border-0" style="height: 300px; background: transparent;" scrolling="no"></iframe>
    </div>

    <!-- 4. DUA TABEL RINGKASAN -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        
        <!-- Peringatan Stok Kritis -->
        <div class="app-card p-5 rounded-2xl shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="app-title text-base font-bold">Peringatan Stok Kritis</h2>
                    <p class="app-muted text-xs">Produk yang mendekati atau menyentuh batas minimum</p>
                </div>
                @if (in_array(auth()->user()->role, ['admin', 'manager']))
                <a href="{{ route('reports.stock') }}?status=low" class="text-xs font-semibold hover:underline" style="color: #2563eb !important;">Lihat Semua</a>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="app-table w-full text-left text-sm">
                    <thead>
                        <tr>
                            <th class="p-3 rounded-l-lg">PRODUK</th>
                            <th class="p-3 text-center">SISA</th>
                            <th class="p-3 text-center">BATAS MIN</th>
                            <th class="p-3 text-center rounded-r-lg">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($criticalStockProducts->take(5) as $item)
                        <tr class="transition duration-150">
                            <td class="p-3">
                                <div class="app-title font-semibold mb-1">{{ $item->name }}</div>
                                <span class="badge-sku">
                                    {{ $item->sku }}
                                </span>
                            </td>
                            <td class="p-3 text-center font-extrabold text-sm" style="color: var(--theme-stat4-text) !important;">
                                {{ $item->stock }}
                            </td>
                            <td class="p-3 text-center app-muted font-medium">
                                {{ $item->minimum_stock }}
                            </td>
                            <td class="p-3 text-center">
                                @if ($item->stock <= 0)
                                    <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-bold rounded-full"
                                          style="background-color: rgba(239, 68, 68, 0.15) !important; color: #ef4444 !important; border: 1px solid rgba(239, 68, 68, 0.3) !important;">
                                        Habis
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-bold rounded-full"
                                          style="background-color: rgba(245, 158, 11, 0.15) !important; color: #f59e0b !important; border: 1px solid rgba(245, 158, 11, 0.3) !important;">
                                        Menipis
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center text-xs app-muted">Semua stok barang berada dalam kondisi aman.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Transaksi Mutasi Terakhir -->
        <div class="app-card p-5 rounded-2xl shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="app-title text-base font-bold">Transaksi Mutasi Terakhir</h2>
                    <p class="app-muted text-xs">5 transaksi mutasi stok terkini di gudang</p>
                </div>
                @if (in_array(auth()->user()->role, ['admin', 'manager']))
                <a href="{{ route('reports.index') }}" class="text-xs font-semibold hover:underline" style="color: #2563eb !important;">Lihat Semua</a>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="app-table w-full text-left text-sm">
                    <thead>
                        <tr>
                            <th class="p-3 rounded-l-lg">PRODUK</th>
                            <th class="p-3 text-center">JENIS</th>
                            <th class="p-3 text-center">JUMLAH</th>
                            <th class="p-3 text-right rounded-r-lg">TANGGAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentTransactions as $tx)
                        <tr class="transition duration-150">
                            <td class="p-3">
                                <div class="app-title font-semibold mb-1">{{ $tx->product->name ?? 'Produk' }}</div>
                                <div class="flex items-center gap-2">
                                    @if (!empty($tx->product->sku))
                                        <span class="badge-sku" style="font-size: 0.7rem; padding: 0.1rem 0.45rem;">
                                            {{ $tx->product->sku }}
                                        </span>
                                    @endif
                                    <span class="text-xs" style="color: var(--theme-sku-text) !important;">
                                        Oleh: {{ $tx->user->name ?? 'Petugas' }}
                                    </span>
                                </div>
                            </td>
                            <td class="p-3 text-center">
                                @if ($tx->type === 'in')
                                    <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-bold rounded-full"
                                          style="background-color: rgba(16, 185, 129, 0.15) !important; color: #10b981 !important; border: 1px solid rgba(16, 185, 129, 0.3) !important;">
                                        Masuk
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-bold rounded-full"
                                          style="background-color: rgba(244, 63, 94, 0.15) !important; color: #f43f5e !important; border: 1px solid rgba(244, 63, 94, 0.3) !important;">
                                        Keluar
                                    </span>
                                @endif
                            </td>
                            <!-- WARNA JUMLAH: HIJAU (+) & MERAH (-) -->
                            <td class="p-3 text-center font-extrabold text-sm"
                                style="color: {{ $tx->type === 'in' ? '#10b981' : '#f43f5e' }} !important;">
                                {{ $tx->type === 'in' ? '+' : '-' }}{{ $tx->quantity }}
                            </td>
                            <td class="p-3 text-right text-xs app-muted font-medium">
                                {{ \Carbon\Carbon::parse($tx->date)->format('d/m/Y') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center text-xs app-muted">Belum ada riwayat transaksi mutasi yang tercatat.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>

<!-- SKRIP APEXCHARTS OTOMATIS BERGANTI WARNA -->
<script>
    (function () {
        const inData = {!! json_encode($chartStockIn) !!};
        const outData = {!! json_encode($chartStockOut) !!};
        const dateLabels = {!! json_encode($chartDates) !!};

        function renderChart() {
            const frame = document.getElementById("chart-frame");
            if (!frame) return;

            const isDark = document.documentElement.classList.contains('dark');
            const textColor = isDark ? "#94a3b8" : "#64748b";
            const gridColor = isDark ? "#334155" : "#e2e8f0";

            const frameDoc = `
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="utf-8">
                    <script src="https://cdn.jsdelivr.net/npm/apexcharts"><` + `/script>
                    <style>
                        * { box-sizing: border-box; }
                        html, body {
                            margin: 0; padding: 0;
                            background: transparent;
                            overflow: hidden;
                            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                        }
                        #chart { width: 100%; height: 290px; }
                    </style>
                </head>
                <body>
                    <div id="chart"></div>
                    <script>
                        const options = {
                            series: [
                                { name: "Barang Masuk", data: ${JSON.stringify(inData)} },
                                { name: "Barang Keluar", data: ${JSON.stringify(outData)} }
                            ],
                            colors: ["#2563eb", "#f43f5e"],
                            chart: {
                                height: 280,
                                type: "area",
                                toolbar: { show: false },
                                background: "transparent"
                            },
                            legend: { show: false },
                            theme: { mode: "${isDark ? 'dark' : 'light'}" },
                            dataLabels: { enabled: false },
                            stroke: { curve: "smooth", width: 2.5 },
                            fill: {
                                type: "gradient",
                                gradient: {
                                    shadeIntensity: 1,
                                    opacityFrom: 0.45,
                                    opacityTo: 0.05,
                                    stops: [20, 100]
                                }
                            },
                            xaxis: {
                                categories: ${JSON.stringify(dateLabels)},
                                labels: { style: { colors: "${textColor}", fontSize: "12px" } },
                                axisBorder: { show: false },
                                axisTicks: { show: false }
                            },
                            yaxis: {
                                labels: {
                                    style: { colors: "${textColor}", fontSize: "12px" },
                                    formatter: function (val) { return Math.round(val || 0) + " unit"; }
                                }
                            },
                            grid: {
                                borderColor: "${gridColor}",
                                strokeDashArray: 4
                            },
                            tooltip: {
                                theme: "${isDark ? 'dark' : 'light'}",
                                y: {
                                    formatter: function (val) { return (val || 0) + " Unit"; }
                                }
                            }
                        };

                        const chart = new ApexCharts(document.getElementById("chart"), options);
                        chart.render();
                    <` + `/script>
                </body>
                </html>
            `;

            frame.srcdoc = frameDoc;
        }

        if (document.readyState === "loading") {
            document.addEventListener("DOMContentLoaded", renderChart);
        } else {
            renderChart();
        }

        // Pantau pergantian mode tema
        const observer = new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                if (mutation.attributeName === "class") {
                    renderChart();
                }
            });
        });
        observer.observe(document.documentElement, { attributes: true });
    })();
</script>
@endsection