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
    /* ============================================================
       STYLE KHUSUS LAPORAN RIWAYAT TRANSAKSI
       ============================================================ */

    /* ------------------------------------------------------------
       1. BADGE SKU - SAMA SEPERTI MENU PRODUK
       ------------------------------------------------------------ */
    .badge-sku {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.2rem 0.6rem;
        font-size: 0.75rem;
        line-height: 1.25rem;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco,
                     Consolas, "Liberation Mono", "Courier New", monospace;
        font-weight: 700;
        border-radius: 0.5rem;

        background-color: #eff6ff !important;
        color: #1d4ed8 !important;
        border: 1px solid #bfdbfe !important;

        white-space: nowrap;
    }

    html.dark .badge-sku,
    .dark .badge-sku {
        background-color: #172554 !important;
        color: #60a5fa !important;
        border: 1px solid #1d4ed8 !important;
    }


    /* ------------------------------------------------------------
       2. HOVER TABEL
       ------------------------------------------------------------ */

    /* Mode terang */
    .report-table tbody tr {
        background-color: #ffffff;
        transition: background-color 0.15s ease;
    }

    .report-table tbody tr:hover {
        background-color: #f9fafb !important;
    }

    /* Mode gelap */
    html.dark .report-table tbody tr,
    .dark .report-table tbody tr {
        background-color: #1f2937 !important;
    }

    html.dark .report-table tbody tr:hover,
    .dark .report-table tbody tr:hover {
        background-color: #374151 !important;
    }

    /* Pastikan TD tidak memiliki background putih sendiri */
    html.dark .report-table tbody td,
    .dark .report-table tbody td {
        background-color: transparent !important;
    }

    /* ------------------------------------------------------------
       3. WARNA TEKS TABEL MODE GELAP
       ------------------------------------------------------------ */
    html.dark .report-table .text-gray-900,
    .dark .report-table .text-gray-900 {
        color: #f9fafb !important;
    }

    html.dark .report-table .text-gray-500,
    .dark .report-table .text-gray-500 {
        color: #9ca3af !important;
    }

    /* ------------------------------------------------------------
       4. TOMBOL EXPORT
       ------------------------------------------------------------ */
    .btn-export {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        color: #ffffff !important;
        background-color: #16a34a !important;
        border: 1px solid #16a34a !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    .btn-export:hover {
        background-color: #15803d !important;
        border-color: #15803d !important;
    }

    /* ------------------------------------------------------------
       5. TOMBOL CETAK
       ------------------------------------------------------------ */
    .btn-print {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        color: #111827 !important;
        background-color: #ffffff !important;
        border: 1px solid #d1d5db !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    .btn-print:hover {
        background-color: #f3f4f6 !important;
        color: #111827 !important;
    }

    html.dark .btn-print,
    .dark .btn-print {
        color: #ffffff !important;
        background-color: #374151 !important;
        border-color: #4b5563 !important;
    }

    html.dark .btn-print:hover,
    .dark .btn-print:hover {
        background-color: #4b5563 !important;
        color: #ffffff !important;
    }

    /* ------------------------------------------------------------
       6. TOMBOL FILTER
       ------------------------------------------------------------ */
    .btn-filter {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        color: #ffffff !important;
        background-color: #2563eb !important;
        border: 1px solid #2563eb !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    .btn-filter:hover {
        background-color: #1d4ed8 !important;
        border-color: #1d4ed8 !important;
    }

    /* ------------------------------------------------------------
       7. TOMBOL RESET
       ------------------------------------------------------------ */
    .btn-reset {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        color: #374151 !important;
        background-color: #f3f4f6 !important;
        border: 1px solid #d1d5db !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    .btn-reset:hover {
        background-color: #e5e7eb !important;
        color: #111827 !important;
    }

    html.dark .btn-reset,
    .dark .btn-reset {
        color: #e5e7eb !important;
        background-color: #374151 !important;
        border-color: #4b5563 !important;
    }

    html.dark .btn-reset:hover,
    .dark .btn-reset:hover {
        color: #ffffff !important;
        background-color: #4b5563 !important;
    }

    /* ------------------------------------------------------------
       8. INPUT FILTER
       ------------------------------------------------------------ */
    .report-filter-input {
        background-color: #f9fafb !important;
        color: #111827 !important;
        border-color: #d1d5db !important;
    }

    .report-filter-input:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15) !important;
        outline: none !important;
    }

    html.dark .report-filter-input,
    .dark .report-filter-input {
        background-color: #374151 !important;
        color: #ffffff !important;
        border-color: #4b5563 !important;
    }

    html.dark .report-filter-input:focus,
    .dark .report-filter-input:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2) !important;
    }


    /* ============================================================
       PRINT
       ============================================================ */

    .print-only {
        display: none;
    }

    @media print {

        @page {
            size: A4 portrait;
            margin: 12mm 10mm;
        }

        /* Sembunyikan elemen web */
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

        /* Hilangkan margin bawaan template */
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

        /* Tampilkan kop dokumen */
        .print-only {
            display: block !important;
        }

        /* Format tabel A4 */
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

        /* Badge saat dicetak */
        td span {
            display: inline !important;
            padding: 0 !important;
            margin: 0 !important;
            background: transparent !important;
            border: none !important;
            font-weight: 600 !important;
            white-space: nowrap !important;
            color: #000000 !important;
        }

        tr {
            page-break-inside: avoid !important;
        }

        .center-print {
            text-align: center !important;
        }

        .report-table tbody tr {
            background-color: #ffffff !important;
        }
    }
</style>


<!-- ============================================================
     KOP DOKUMEN CETAK
     ============================================================ -->
<div class="print-only mb-4 border-b-2 border-black pb-2">
    <div class="flex justify-between items-end">
        <div>
            <h1 class="text-xl font-bold uppercase tracking-wider text-black">
                Stockify Inventory
            </h1>

            <p class="text-xs text-black mt-0.5">
                Laporan Riwayat Transaksi Barang Masuk & Keluar
            </p>
        </div>

        <div class="text-right text-xs text-black leading-tight">
            <p>
                <strong>Periode:</strong>
                {{ request('start_date') ? date('d/m/Y', strtotime(request('start_date'))) : 'Awal' }}
                s/d
                {{ request('end_date') ? date('d/m/Y', strtotime(request('end_date'))) : date('d/m/Y') }}
            </p>

            <p>
                <strong>Waktu Cetak:</strong>
                {{ date('d/m/Y H:i') }}
            </p>
        </div>
    </div>
</div>


<!-- ============================================================
     HEADER TAMPILAN WEB
     ============================================================ -->
<div class="p-6 bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 web-only text-center">

    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
        Laporan Riwayat Transaksi
    </h1>

    <p class="text-sm font-normal text-gray-500 dark:text-gray-400 mt-1">
        Rekapitulasi riwayat arus keluar-masuk barang pergudangan
    </p>

    <!-- TOMBOL EXPORT & CETAK -->
    <div class="flex items-center justify-center gap-3 mt-4">

        <!-- EXPORT EXCEL / CSV -->
        <a href="{{ route('reports.export', request()->query()) }}"
           class="btn-export inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition shadow-sm">

            <svg class="w-4 h-4 mr-2"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>

            Unduh Excel / CSV
        </a>


        <!-- CETAK -->
        <button type="button"
                onclick="window.print()"
                class="btn-print inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition shadow-sm">

            <svg class="w-4 h-4 mr-2"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H9v4a2 2 0 002 2zm6-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>

            Cetak Laporan
        </button>

    </div>
</div>


<!-- ============================================================
     AREA FILTER
     ============================================================ -->
<div class="p-4 space-y-4">

    <div class="p-4 bg-white rounded-xl shadow-sm border border-gray-200 dark:bg-gray-800 dark:border-gray-700 web-only">

        <form action="{{ route('reports.index') }}"
              method="GET"
              class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">

            <!-- TANGGAL MULAI -->
            <div>
                <label class="block mb-2 text-xs font-semibold text-gray-700 uppercase tracking-wider dark:text-gray-300">
                    Tanggal Mulai
                </label>

                <input type="date"
                       name="start_date"
                       value="{{ request('start_date') }}"
                       class="report-filter-input block w-full p-2.5 text-sm rounded-lg border"
                       style="color-scheme: light;">

            </div>


            <!-- TANGGAL SELESAI -->
            <div>
                <label class="block mb-2 text-xs font-semibold text-gray-700 uppercase tracking-wider dark:text-gray-300">
                    Tanggal Selesai
                </label>

                <input type="date"
                       name="end_date"
                       value="{{ request('end_date') }}"
                       class="report-filter-input block w-full p-2.5 text-sm rounded-lg border"
                       style="color-scheme: light;">

            </div>


            <!-- JENIS TRANSAKSI -->
            <div>
                <label class="block mb-2 text-xs font-semibold text-gray-700 uppercase tracking-wider dark:text-gray-300">
                    Jenis Transaksi
                </label>

                <select name="type"
                        class="report-filter-input block w-full p-2.5 text-sm rounded-lg border">

                    <option value="">
                        Semua Transaksi
                    </option>

                    <option value="in"
                        {{ request('type') === 'in' ? 'selected' : '' }}>
                        Barang Masuk (In)
                    </option>

                    <option value="out"
                        {{ request('type') === 'out' ? 'selected' : '' }}>
                        Barang Keluar (Out)
                    </option>

                </select>
            </div>


            <!-- TOMBOL FILTER -->
            <div class="flex space-x-2">

                <button type="submit"
                        class="btn-filter w-full font-medium rounded-lg text-sm px-4 py-2.5 transition">

                    Filter
                </button>

                <a href="{{ route('reports.index') }}"
                   class="btn-reset w-full text-center font-medium rounded-lg text-sm px-4 py-2.5 transition">

                    Reset
                </a>

            </div>

        </form>
    </div>


    <!-- ========================================================
         TABEL TRANSAKSI
         ======================================================== -->
    <div class="overflow-x-auto">

        <table class="report-table min-w-full divide-y divide-gray-200 dark:divide-gray-700">

            <!-- PEMBAGIAN LEBAR KOLOM -->
            <colgroup>
                <col style="width: 5%;">
                <col style="width: 13%;">
                <col style="width: 9%;">
                <col style="width: 20%;">
                <col style="width: 14%;">
                <col style="width: 11%;">
                <col style="width: 12%;">
                <col style="width: 16%;">
            </colgroup>


            <!-- HEADER -->
            <thead class="bg-gray-50 dark:bg-gray-700">

                <tr>

                    <th scope="col"
                        class="p-3 text-xs font-semibold uppercase text-gray-500 dark:text-gray-300 center-print">
                        No
                    </th>

                    <th scope="col"
                        class="p-3 text-xs font-semibold uppercase text-gray-500 dark:text-gray-300 center-print">
                        Tanggal
                    </th>

                    <th scope="col"
                        class="p-3 text-xs font-semibold uppercase text-gray-500 dark:text-gray-300 center-print">
                        SKU
                    </th>

                    <th scope="col"
                        class="p-3 text-xs font-semibold uppercase text-gray-500 dark:text-gray-300 text-left">
                        Nama Produk
                    </th>

                    <th scope="col"
                        class="p-3 text-xs font-semibold uppercase text-gray-500 dark:text-gray-300 center-print">
                        Jenis
                    </th>

                    <th scope="col"
                        class="p-3 text-xs font-semibold uppercase text-gray-500 dark:text-gray-300 center-print">
                        Jumlah
                    </th>

                    <th scope="col"
                        class="p-3 text-xs font-semibold uppercase text-gray-500 dark:text-gray-300 text-left">
                        Petugas
                    </th>

                    <th scope="col"
                        class="p-3 text-xs font-semibold uppercase text-gray-500 dark:text-gray-300 text-left">
                        Keterangan
                    </th>

                </tr>

            </thead>


            <!-- BODY -->
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                @forelse ($transactions as $index => $item)

                <tr>

                    <!-- NO -->
                    <td class="p-3 text-sm text-center text-gray-900 dark:text-white center-print">
                        {{ $index + 1 }}
                    </td>


                    <!-- TANGGAL -->
                    <td class="p-3 text-sm text-gray-500 dark:text-gray-400 center-print">
                        {{ date('d/m/Y', strtotime($item->date ?? $item->created_at)) }}
                    </td>


                    <!-- SKU -->
                    <td class="p-3 text-sm text-center center-print">

                        @if(!empty($item->product->sku))

                            <span class="badge-sku">
                                {{ $item->product->sku }}
                            </span>

                        @else

                            <span class="text-gray-500 dark:text-gray-400">
                                -
                            </span>

                        @endif

                    </td>


                    <!-- NAMA PRODUK -->
                    <td class="p-3 text-sm font-medium text-gray-900 dark:text-white">
                        {{ $item->product->name ?? 'Produk Dihapus' }}
                    </td>


                    <!-- JENIS -->
                    <td class="p-3 text-sm text-center center-print">

                        @if ($item->type === 'in')

                            <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-green-100 text-green-800 whitespace-nowrap">
                                Barang Masuk
                            </span>

                        @else

                            <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-red-100 text-red-800 whitespace-nowrap">
                                Barang Keluar
                            </span>

                        @endif

                    </td>


                    <!-- JUMLAH -->
                    <td class="p-3 text-sm font-bold text-center center-print
                        {{ $item->type === 'in'
                            ? 'text-green-600 dark:text-green-400'
                            : 'text-red-600 dark:text-red-400' }}">

                        {{ $item->type === 'in' ? '+' : '-' }}{{ $item->quantity }}

                    </td>


                    <!-- PETUGAS -->
                    <td class="p-3 text-sm text-gray-500 dark:text-gray-400">
                        {{ $item->user->name ?? 'Admin' }}
                    </td>


                    <!-- KETERANGAN -->
                    <td class="p-3 text-sm text-gray-500 dark:text-gray-400">
                        {{ $item->notes ?? '-' }}
                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="8"
                        class="p-6 text-center text-gray-500 dark:text-gray-400">

                        Tidak ada riwayat transaksi pada filter ini.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection