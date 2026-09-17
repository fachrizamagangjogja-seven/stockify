@extends('layouts.dashboard')

@section('sidebar')
<x-sidebar-dashboard>
    <x-sidebar-menu-dashboard routeName="dashboard" tittle="Dashboard"/>
    <x-sidebar-menu-dashboard routeName="categories.index" tittle="Kategori"/>
    <x-sidebar-menu-dashboard routeName="suppliers.index" tittle="Supplier"/>
    <x-sidebar-menu-dashboard routeName="products.index" tittle="Produk"/>
    <x-sidebar-menu-dashboard routeName="stock-in.index" tittle="Barang Masuk"/>
    <x-sidebar-menu-dashboard routeName="stock-out.index" tittle="Barang Keluar"/>
    <x-sidebar-menu-dashboard routeName="reports.index" tittle="Riwayat Transaksi"/>
    <x-sidebar-menu-dashboard routeName="reports.stock" tittle="Laporan Stok"/>
    <x-sidebar-menu-dashboard routeName="reports.activities" tittle="Log Aktivitas"/>
</x-sidebar-dashboard>
@endsection

@section('navbar')
    <x-navbar-dashboard></x-navbar-dashboard>
@endsection

@section('content')

<style>
    /* =========================================================
       GENERAL
    ========================================================= */
    .print-only {
        display: none;
    }

    /* =========================================================
       SKU BADGE
       Sama seperti tampilan SKU pada gambar ke-3
    ========================================================= */
    .sku-badge {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        padding: 4px 10px !important;
        border-radius: 8px !important;
        border: 1px solid #bfdbfe !important;
        background-color: #eff6ff !important;
        color: #2563eb !important;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace !important;
        font-size: 12px !important;
        font-weight: 500 !important;
        line-height: 1.4 !important;
        white-space: nowrap !important;
    }

    /* SKU saat dark mode */
    .dark .sku-badge {
        background-color: #1e293b !important;
        border-color: #3b82f6 !important;
        color: #60a5fa !important;
    }

    /* =========================================================
       STATUS STOK
    ========================================================= */
    .stock-safe {
        color: #16a34a !important;
        font-weight: 700 !important;
    }

    .stock-low {
        color: #dc2626 !important;
        font-weight: 700 !important;
    }

    .stock-empty {
        color: #dc2626 !important;
        font-weight: 700 !important;
    }

    .status-safe {
        color: #16a34a !important;
        font-weight: 600 !important;
    }

    .status-low {
        color: #dc2626 !important;
        font-weight: 600 !important;
    }

    .status-empty {
        color: #dc2626 !important;
        font-weight: 600 !important;
    }

    /* =========================================================
       TIGA KARTU METRIK
       Selalu horizontal pada layar desktop
    ========================================================= */
    .stock-summary {
        display: flex !important;
        flex-direction: row !important;
        gap: 16px !important;
        width: 100% !important;
    }

    .stock-summary-card {
        flex: 1 1 0% !important;
        min-width: 0 !important;
    }

    /* =========================================================
       FILTER BUTTON
       Dipaksa terlihat baik pada light maupun dark mode
    ========================================================= */
    .filter-button {
        width: 100% !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        color: #ffffff !important;
        background-color: #2563eb !important;
        border: 1px solid #2563eb !important;
        font-weight: 600 !important;
        border-radius: 8px !important;
        font-size: 14px !important;
        padding: 10px 16px !important;
        transition: all 0.2s ease !important;
        cursor: pointer !important;
    }

    .filter-button:hover {
        background-color: #1d4ed8 !important;
        border-color: #1d4ed8 !important;
    }

    .reset-button {
        width: 100% !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        color: #374151 !important;
        background-color: #f3f4f6 !important;
        border: 1px solid #d1d5db !important;
        font-weight: 600 !important;
        border-radius: 8px !important;
        font-size: 14px !important;
        padding: 10px 16px !important;
        transition: all 0.2s ease !important;
        text-decoration: none !important;
    }

    .reset-button:hover {
        background-color: #e5e7eb !important;
        color: #111827 !important;
    }

    .dark .reset-button {
        color: #e5e7eb !important;
        background-color: #374151 !important;
        border-color: #4b5563 !important;
    }

    .dark .reset-button:hover {
        background-color: #4b5563 !important;
        color: #ffffff !important;
    }

    /* =========================================================
       FILTER INPUT
    ========================================================= */
    .stock-filter-select {
        width: 100% !important;
        background-color: #f9fafb !important;
        border: 1px solid #d1d5db !important;
        color: #111827 !important;
        border-radius: 8px !important;
        font-size: 14px !important;
        padding: 10px 12px !important;
        outline: none !important;
    }

    .stock-filter-select:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.15) !important;
    }

    .dark .stock-filter-select {
        background-color: #374151 !important;
        border-color: #4b5563 !important;
        color: #ffffff !important;
    }

    /* =========================================================
       RESPONSIVE
       Pada HP baru turun menjadi vertikal
    ========================================================= */
    @media (max-width: 767px) {
        .stock-summary {
            flex-direction: column !important;
        }

        .stock-summary-card {
            width: 100% !important;
        }
    }

    /* =========================================================
       PRINT
    ========================================================= */
    @media print {

        @page {
            size: A4 portrait;
            margin: 12mm 10mm;
        }

        aside,
        nav,
        header,
        footer,
        .web-only,
        [class*="footer"],
        p.text-center,
        #main-content ~ * {
            display: none !important;
        }

        html,
        body,
        main,
        #main-content,
        div[class*="ml-"] {
            margin: 0 !important;
            padding: 0 !important;
            margin-left: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            background: #ffffff !important;
            color: #000000 !important;
            position: static !important;
            overflow: visible !important;
        }

        .print-only {
            display: block !important;
        }

        table {
            width: 100% !important;
            table-layout: fixed !important;
            border-collapse: collapse !important;
            margin-top: 10px !important;
        }

        th,
        td {
            border: 1px solid #000000 !important;
            padding: 6px 4px !important;
            font-size: 10.5px !important;
            color: #000000 !important;
            vertical-align: middle !important;
            word-wrap: break-word !important;
        }

        th {
            background-color: #f3f4f6 !important;
            font-weight: bold !important;
            text-align: center !important;
            white-space: nowrap !important;
            text-transform: uppercase !important;
        }

        td span {
            display: inline !important;
            padding: 0 !important;
            margin: 0 !important;
            background: transparent !important;
            border: none !important;
            font-weight: 600 !important;
        }

        .sku-badge {
            display: inline !important;
            padding: 0 !important;
            border: none !important;
            background: transparent !important;
            color: #000000 !important;
            font-family: inherit !important;
            font-size: 10.5px !important;
            font-weight: 600 !important;
        }

        .stock-safe,
        .stock-low,
        .stock-empty,
        .status-safe,
        .status-low,
        .status-empty {
            color: #000000 !important;
        }

        .center-print {
            text-align: center !important;
        }

        .right-print {
            text-align: right !important;
        }
    }
</style>


<!-- =========================================================
     KOP DOKUMEN CETAK
========================================================= -->
<div class="print-only mb-4 border-b-2 border-black pb-2">
    <div class="flex justify-between items-end">

        <div>
            <h1 class="text-xl font-bold uppercase tracking-wider text-black">
                Stockify Inventory
            </h1>

            <p class="text-xs text-black mt-0.5">
                Laporan Posisi Saldo Stok Barang
            </p>
        </div>

        <div class="text-right text-xs text-black leading-tight">
            <p>
                <strong>Total Valuasi:</strong>
                Rp {{ number_format($totalValuation, 0, ',', '.') }}
            </p>

            <p>
                <strong>Waktu Cetak:</strong>
                {{ date('d/m/Y H:i') }}
            </p>
        </div>

    </div>
</div>


<!-- =========================================================
     HEADER WEB
========================================================= -->
<div class="p-6 bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 web-only text-center">

    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
        Laporan Stok Barang
    </h1>

    <p class="text-sm font-normal text-gray-500 dark:text-gray-400 mt-1">
        Monitoring posisi persediaan stok per kategori dan valuasi aset gudang
    </p>

    <div class="flex items-center justify-center gap-3 mt-4">

        <button
            type="button"
            onclick="window.print()"
            class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition shadow-sm dark:bg-gray-700 dark:text-white dark:border-gray-600 dark:hover:bg-gray-600"
        >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 002 2v4m8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"
                />
            </svg>

            Cetak Laporan
        </button>

    </div>
</div>


<div class="p-4 space-y-4">


    <!-- =====================================================
         RINGKASAN METRIK
         3 KARTU HORIZONTAL SEPERTI DASHBOARD
    ====================================================== -->
    <div class="stock-summary web-only">

        <!-- TOTAL JENIS PRODUK -->
        <div class="stock-summary-card p-5 bg-white rounded-xl shadow-sm border border-gray-200 dark:bg-gray-800 dark:border-gray-700">

            <div class="flex items-start justify-between">

                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        Total Jenis Produk
                    </span>

                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mt-3">
                        {{ $totalProducts }}
                    </h3>

                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Item aktif terdaftar di katalog
                    </p>
                </div>

            </div>
        </div>


        <!-- TOTAL FISIK PERSEDIAAN -->
        <div class="stock-summary-card p-5 bg-white rounded-xl shadow-sm border border-blue-200 dark:bg-gray-800 dark:border-gray-700">

            <div class="flex items-start justify-between">

                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-blue-600 dark:text-blue-400">
                        Total Fisik Persediaan
                    </span>

                    <h3 class="text-2xl font-bold text-blue-600 dark:text-blue-400 mt-3">
                        {{ number_format($totalStockUnit, 0, ',', '.') }}
                    </h3>

                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Unit barang fisik di gudang
                    </p>
                </div>

            </div>
        </div>


        <!-- VALUASI TOTAL ASET -->
        <div class="stock-summary-card p-5 bg-white rounded-xl shadow-sm border border-gray-200 dark:bg-gray-800 dark:border-gray-700">

            <div class="flex items-start justify-between">

                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        Valuasi Total Aset
                    </span>

                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mt-3">
                        Rp {{ number_format($totalValuation, 0, ',', '.') }}
                    </h3>

                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Estimasi modal beli barang
                    </p>
                </div>

            </div>
        </div>

    </div>


    <!-- =====================================================
         FILTER
    ====================================================== -->
    <div class="p-4 bg-white rounded-xl shadow-sm border border-gray-200 dark:bg-gray-800 dark:border-gray-700 web-only">

        <form
            action="{{ route('reports.stock') }}"
            method="GET"
            class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end"
        >

            <!-- KATEGORI -->
            <div>

                <label class="block mb-2 text-xs font-semibold text-gray-700 uppercase tracking-wider dark:text-gray-300">
                    Kategori Barang
                </label>

                <select
                    name="category_id"
                    class="stock-filter-select"
                >
                    <option value="">
                        Semua Kategori
                    </option>

                    @foreach ($categories as $cat)

                        <option
                            value="{{ $cat->id }}"
                            {{ $categoryId == $cat->id ? 'selected' : '' }}
                        >
                            {{ $cat->name }}
                        </option>

                    @endforeach

                </select>

            </div>


            <!-- STATUS -->
            <div>

                <label class="block mb-2 text-xs font-semibold text-gray-700 uppercase tracking-wider dark:text-gray-300">
                    Status Saldo Stok
                </label>

                <select
                    name="status"
                    class="stock-filter-select"
                >

                    <option value="">
                        Semua Status
                    </option>

                    <option
                        value="safe"
                        {{ $stockStatus === 'safe' ? 'selected' : '' }}
                    >
                        Stok Aman
                    </option>

                    <option
                        value="low"
                        {{ $stockStatus === 'low' ? 'selected' : '' }}
                    >
                        Stok Menipis (Di bawah minimum)
                    </option>

                    <option
                        value="empty"
                        {{ $stockStatus === 'empty' ? 'selected' : '' }}
                    >
                        Stok Habis (0 unit)
                    </option>

                </select>

            </div>


            <!-- BUTTON -->
            <div class="flex gap-2">

                <button
                    type="submit"
                    class="filter-button"
                >
                    Filter
                </button>

                <a
                    href="{{ route('reports.stock') }}"
                    class="reset-button"
                >
                    Reset
                </a>

            </div>

        </form>

    </div>


    <!-- =====================================================
         TABEL DATA STOK
    ====================================================== -->
    <div class="overflow-x-auto">

        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">

            <colgroup>
                <col style="width: 5%;">
                <col style="width: 12%;">
                <col style="width: 25%;">
                <col style="width: 15%;">
                <col style="width: 14%;">
                <col style="width: 10%;">
                <col style="width: 19%;">
            </colgroup>


            <thead class="bg-gray-50 dark:bg-gray-700">

                <tr>

                    <th
                        scope="col"
                        class="p-3 text-xs font-semibold uppercase text-gray-500 dark:text-gray-300 center-print"
                    >
                        No
                    </th>

                    <th
                        scope="col"
                        class="p-3 text-xs font-semibold uppercase text-gray-500 dark:text-gray-300 center-print"
                    >
                        SKU
                    </th>

                    <th
                        scope="col"
                        class="p-3 text-xs font-semibold uppercase text-gray-500 dark:text-gray-300 text-left"
                    >
                        Nama Produk
                    </th>

                    <th
                        scope="col"
                        class="p-3 text-xs font-semibold uppercase text-gray-500 dark:text-gray-300 text-left"
                    >
                        Kategori
                    </th>

                    <th
                        scope="col"
                        class="p-3 text-xs font-semibold uppercase text-gray-500 dark:text-gray-300 text-right right-print"
                    >
                        Harga Beli
                    </th>

                    <th
                        scope="col"
                        class="p-3 text-xs font-semibold uppercase text-gray-500 dark:text-gray-300 center-print"
                    >
                        Sisa Stok
                    </th>

                    <th
                        scope="col"
                        class="p-3 text-xs font-semibold uppercase text-gray-500 dark:text-gray-300 text-right right-print"
                    >
                        Total Nilai
                    </th>

                </tr>

            </thead>


            <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">

                @forelse ($products as $index => $item)

                    @php

                        $valuation = $item->stock * ($item->purchase_price ?? 0);

                        /*
                         * STATUS STOK:
                         *
                         * 0                  = HABIS
                         * <= minimum_stock   = MENIPIS
                         * > minimum_stock    = AMAN
                         */

                        if ($item->stock <= 0) {

                            $stockClass = 'stock-empty';
                            $statusClass = 'status-empty';
                            $statusText = '[Habis]';

                        } elseif ($item->stock <= $item->minimum_stock) {

                            $stockClass = 'stock-low';
                            $statusClass = 'status-low';
                            $statusText = '[Menipis]';

                        } else {

                            $stockClass = 'stock-safe';
                            $statusClass = 'status-safe';
                            $statusText = '[Aman]';

                        }

                    @endphp


                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">

                        <!-- NO -->
                        <td class="p-3 text-sm text-center text-gray-900 dark:text-white center-print">
                            {{ $index + 1 }}
                        </td>


                        <!-- SKU -->
                        <td class="p-3 text-sm text-center center-print">

                            <span class="sku-badge">
                                {{ $item->sku }}
                            </span>

                        </td>


                        <!-- NAMA PRODUK -->
                        <td class="p-3 text-sm font-medium text-gray-900 dark:text-white">

                            {{ $item->name }}

                            <span class="{{ $statusClass }} ml-1 text-xs print:hidden">
                                {{ $statusText }}
                            </span>

                        </td>


                        <!-- KATEGORI -->
                        <td class="p-3 text-sm text-gray-500 dark:text-gray-400">

                            {{ $item->category->name ?? '-' }}

                        </td>


                        <!-- HARGA BELI -->
                        <td class="p-3 text-sm text-right text-gray-900 dark:text-white right-print">

                            Rp {{ number_format($item->purchase_price ?? 0, 0, ',', '.') }}

                        </td>


                        <!-- SISA STOK -->
                        <td class="p-3 text-sm text-center center-print">

                            <span class="{{ $stockClass }}">
                                {{ $item->stock }}
                            </span>

                        </td>


                        <!-- TOTAL NILAI -->
                        <td class="p-3 text-sm font-semibold text-right text-gray-900 dark:text-white right-print">

                            Rp {{ number_format($valuation, 0, ',', '.') }}

                        </td>

                    </tr>


                @empty

                    <tr>

                        <td
                            colspan="7"
                            class="p-6 text-center text-gray-500 dark:text-gray-400"
                        >
                            Tidak ada data stok yang sesuai filter.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection