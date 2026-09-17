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

    .print-only {
        display: none;
    }

    /* =========================================================
       TOMBOL FILTER - LIGHT & DARK MODE
       ========================================================= */

    .activity-filter-btn {
        background-color: #2563eb !important;
        color: #ffffff !important;
        border: 1px solid #2563eb !important;
        font-weight: 500 !important;
        cursor: pointer !important;
    }

    .activity-filter-btn:hover {
        background-color: #1d4ed8 !important;
        border-color: #1d4ed8 !important;
        color: #ffffff !important;
    }

    .activity-reset-btn {
        background-color: #f3f4f6 !important;
        color: #374151 !important;
        border: 1px solid #d1d5db !important;
        font-weight: 500 !important;
        cursor: pointer !important;
    }

    .activity-reset-btn:hover {
        background-color: #e5e7eb !important;
        color: #111827 !important;
    }

    /* DARK MODE */

    .dark .activity-filter-btn {
        background-color: #2563eb !important;
        color: #ffffff !important;
        border-color: #2563eb !important;
    }

    .dark .activity-filter-btn:hover {
        background-color: #1d4ed8 !important;
        color: #ffffff !important;
    }

    .dark .activity-reset-btn {
        background-color: #374151 !important;
        color: #f9fafb !important;
        border-color: #4b5563 !important;
    }

    .dark .activity-reset-btn:hover {
        background-color: #4b5563 !important;
        color: #ffffff !important;
    }

    /* =========================================================
       INPUT & SELECT LIGHT/DARK MODE
       ========================================================= */

    .activity-input,
    .activity-select {
        background-color: #f9fafb !important;
        color: #111827 !important;
        border-color: #d1d5db !important;
    }

    .activity-input:focus,
    .activity-select:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 1px #2563eb !important;
        outline: none !important;
    }

    .dark .activity-input,
    .dark .activity-select {
        background-color: #374151 !important;
        color: #ffffff !important;
        border-color: #4b5563 !important;
    }

    .dark .activity-input:focus,
    .dark .activity-select:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 1px #3b82f6 !important;
    }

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
            font-size: 10px !important;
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

        .center-print {
            text-align: center !important;
        }
    }

</style>


<!-- =========================================================
     KOP CETAK
     ========================================================= -->

<div class="print-only mb-4 border-b-2 border-black pb-2">

    <div class="flex justify-between items-end">

        <div>

            <h1 class="text-xl font-bold uppercase tracking-wider text-black">
                Stockify Inventory
            </h1>

            <p class="text-xs text-black mt-0.5">
                Laporan Rekam Aktivitas Pengguna
            </p>

        </div>

        <div class="text-right text-xs text-black leading-tight">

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
        Laporan Aktivitas Pengguna
    </h1>

    <p class="text-sm font-normal text-gray-500 dark:text-gray-400 mt-1">
        Audit trail seluruh rekam jejak operasi data pengguna pada sistem
    </p>

    <div class="flex items-center justify-center gap-3 mt-4">

        <!-- TOMBOL CETAK -->

        <button
            type="button"
            onclick="window.print()"
            class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition shadow-sm dark:bg-gray-700 dark:text-white dark:border-gray-600 dark:hover:bg-gray-600"
        >

            <svg
                class="w-4 h-4 mr-2"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 002 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"
                />

            </svg>

            Cetak Log

        </button>

    </div>

</div>


<div class="p-4 space-y-4">


    <!-- =========================================================
         FORM FILTER
         ========================================================= -->

    <div class="p-4 bg-white rounded-xl shadow-sm border border-gray-200 dark:bg-gray-800 dark:border-gray-700 web-only">

        <form
            action="{{ route('reports.activities') }}"
            method="GET"
            class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end"
        >

            <!-- MULAI -->

            <div>

                <label
                    class="block mb-2 text-xs font-semibold text-gray-700 uppercase tracking-wider dark:text-gray-300"
                >
                    Mulai
                </label>

                <input
                    type="date"
                    name="start_date"
                    value="{{ $startDate }}"
                    class="activity-input block w-full p-2.5 text-sm border rounded-lg"
                >

            </div>


            <!-- SELESAI -->

            <div>

                <label
                    class="block mb-2 text-xs font-semibold text-gray-700 uppercase tracking-wider dark:text-gray-300"
                >
                    Selesai
                </label>

                <input
                    type="date"
                    name="end_date"
                    value="{{ $endDate }}"
                    class="activity-input block w-full p-2.5 text-sm border rounded-lg"
                >

            </div>


            <!-- PENGGUNA -->

            <div>

                <label
                    class="block mb-2 text-xs font-semibold text-gray-700 uppercase tracking-wider dark:text-gray-300"
                >
                    Pengguna
                </label>

                <select
                    name="user_id"
                    class="activity-select block w-full p-2.5 text-sm border rounded-lg"
                >

                    <option value="">
                        Semua Petugas
                    </option>

                    @foreach ($users as $u)

                        <option
                            value="{{ $u->id }}"
                            {{ $userId == $u->id ? 'selected' : '' }}
                        >
                            {{ $u->name }}
                        </option>

                    @endforeach

                </select>

            </div>


            <!-- MODUL -->

            <div>

                <label
                    class="block mb-2 text-xs font-semibold text-gray-700 uppercase tracking-wider dark:text-gray-300"
                >
                    Modul
                </label>

                <select
                    name="module"
                    class="activity-select block w-full p-2.5 text-sm border rounded-lg"
                >

                    <option value="">
                        Semua Modul
                    </option>

                    <option
                        value="Produk"
                        {{ $module == 'Produk' ? 'selected' : '' }}
                    >
                        Produk
                    </option>

                    <option
                        value="Kategori"
                        {{ $module == 'Kategori' ? 'selected' : '' }}
                    >
                        Kategori
                    </option>

                    <option
                        value="Supplier"
                        {{ $module == 'Supplier' ? 'selected' : '' }}
                    >
                        Supplier
                    </option>

                    <option
                        value="Transaksi Stok"
                        {{ $module == 'Transaksi Stok' ? 'selected' : '' }}
                    >
                        Transaksi Stok
                    </option>

                </select>

            </div>


            <!-- TOMBOL -->

            <div class="flex gap-2 mt-3 md:mt-0">

                <!-- FILTER -->

                <button
                    type="submit"
                    class="activity-filter-btn inline-flex items-center justify-center w-full rounded-lg text-sm px-3 py-2.5 transition shadow-sm"
                >

                    <svg
                        class="w-4 h-4 mr-2"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M3 5h18M6 12h12M10 19h4"
                        />

                    </svg>

                    Filter

                </button>


                <!-- RESET -->

                <a
                    href="{{ route('reports.activities') }}"
                    class="activity-reset-btn inline-flex items-center justify-center w-full rounded-lg text-sm px-3 py-2.5 transition shadow-sm"
                >
                    Reset
                </a>

            </div>

        </form>

    </div>


    <!-- =========================================================
         TABEL AKTIVITAS
         ========================================================= -->

    <div class="overflow-x-auto">

        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">

            <colgroup>

                <col style="width: 5%;">
                <col style="width: 15%;">
                <col style="width: 15%;">
                <col style="width: 10%;">
                <col style="width: 15%;">
                <col style="width: 40%;">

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
                        Waktu
                    </th>

                    <th
                        scope="col"
                        class="p-3 text-xs font-semibold uppercase text-gray-500 dark:text-gray-300 text-left"
                    >
                        Nama Petugas
                    </th>

                    <th
                        scope="col"
                        class="p-3 text-xs font-semibold uppercase text-gray-500 dark:text-gray-300 center-print"
                    >
                        Aksi
                    </th>

                    <th
                        scope="col"
                        class="p-3 text-xs font-semibold uppercase text-gray-500 dark:text-gray-300 text-left"
                    >
                        Modul
                    </th>

                    <th
                        scope="col"
                        class="p-3 text-xs font-semibold uppercase text-gray-500 dark:text-gray-300 text-left"
                    >
                        Deskripsi Aktivitas
                    </th>

                </tr>

            </thead>


            <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">

                @forelse ($activities as $index => $item)

                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">

                    <td class="p-3 text-sm text-center text-gray-900 dark:text-white center-print">
                        {{ $activities->firstItem() + $index }}
                    </td>

                    <td class="p-3 text-sm text-gray-500 dark:text-gray-400 center-print">
                        {{ $item->created_at->format('d/m/Y H:i') }}
                    </td>

                    <td class="p-3 text-sm font-semibold text-gray-900 dark:text-white">
                        {{ $item->user->name ?? 'Sistem' }}
                    </td>

                    <td class="p-3 text-sm text-center center-print">

                        @if ($item->action === 'CREATE')

                            <span class="px-2 py-0.5 text-xs font-semibold rounded bg-green-100 text-green-800">
                                BUAT
                            </span>

                        @elseif ($item->action === 'UPDATE')

                            <span class="px-2 py-0.5 text-xs font-semibold rounded bg-blue-100 text-blue-800">
                                UBAH
                            </span>

                        @elseif ($item->action === 'DELETE')

                            <span class="px-2 py-0.5 text-xs font-semibold rounded bg-red-100 text-red-800">
                                HAPUS
                            </span>

                        @else

                            <span class="px-2 py-0.5 text-xs font-semibold rounded bg-gray-100 text-gray-800">
                                {{ $item->action }}
                            </span>

                        @endif

                    </td>

                    <td class="p-3 text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ $item->module }}
                    </td>

                    <td class="p-3 text-sm text-gray-600 dark:text-gray-400">
                        {{ $item->description }}
                    </td>

                </tr>

                @empty

                <tr>

                    <td
                        colspan="6"
                        class="p-6 text-center text-gray-500 dark:text-gray-400"
                    >
                        Belum ada catatan aktivitas tercatat.
                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    <!-- =========================================================
         PAGINATION
         ========================================================= -->

    <div class="web-only mt-4">
        {{ $activities->links() }}
    </div>

</div>

@endsection