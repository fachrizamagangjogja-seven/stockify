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
       STYLE KHUSUS SKU & STATUS SELISIH
       ========================================================================== */

    /* --------------------------------------------------------------------------
       1. BADGE SKU
       Sama dengan badge SKU pada Menu Produk
       -------------------------------------------------------------------------- */
    .badge-sku {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.65rem;
        font-size: 0.75rem;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-weight: 700;
        border-radius: 0.5rem;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    /* SKU MODE GELAP */
    html.dark .badge-sku,
    .dark .badge-sku {
        background-color: #172554 !important;
        color: #60a5fa !important;
        border: 1px solid #1d4ed8 !important;
    }


    /* ==========================================================================
       2. HOVER BARIS TABEL
       ========================================================================== */

    /* MODE TERANG */
    tbody tr.stock-opname-row:hover {
        background-color: #f9fafb !important;
    }

    /* MODE GELAP
       Sama dengan Menu Produk: dark:hover:bg-gray-700
    */
    html.dark tbody tr.stock-opname-row:hover,
    .dark tbody tr.stock-opname-row:hover {
        background-color: #374151 !important;
    }


    /* ==========================================================================
       3. SELISIH PLUS / SURPLUS
       ========================================================================== */

    .badge-diff-plus {
        background-color: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }

    html.dark .badge-diff-plus,
    .dark .badge-diff-plus {
        background-color: rgba(16, 185, 129, 0.2) !important;
        color: #34d399 !important;
        border: 1px solid rgba(16, 185, 129, 0.4) !important;
    }


    /* ==========================================================================
       4. SELISIH MINUS / HILANG / RUSAK
       ========================================================================== */

    .badge-diff-minus {
        background-color: #fff1f2;
        color: #e11d48;
        border: 1px solid #fecdd3;
    }

    html.dark .badge-diff-minus,
    .dark .badge-diff-minus {
        background-color: rgba(244, 63, 94, 0.2) !important;
        color: #fb7185 !important;
        border: 1px solid rgba(244, 63, 94, 0.4) !important;
    }


    /* ==========================================================================
       5. SELISIH ZERO / SESUAI
       ========================================================================== */

    .badge-diff-zero {
        background-color: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
    }

    html.dark .badge-diff-zero,
    .dark .badge-diff-zero {
        background-color: rgba(148, 163, 184, 0.15) !important;
        color: #94a3b8 !important;
        border: 1px solid rgba(148, 163, 184, 0.3) !important;
    }
</style>


<!-- ==========================================================================
     HEADER HALAMAN
     ========================================================================== -->

<div class="p-4 bg-white block sm:flex items-center justify-between border-b border-gray-200 lg:mt-1.5 dark:bg-gray-800 dark:border-gray-700">

    <div class="w-full mb-1">

        <div class="flex items-center justify-between mb-4">

            <div>
                <h1 class="text-xl font-semibold text-gray-900 sm:text-2xl dark:text-white">
                    Stock Opname
                </h1>

                <p class="text-sm font-normal text-gray-500 dark:text-gray-400">
                    Penyesuaian dan pencocokan stok sistem dengan stok fisik gudang
                </p>
            </div>


            <!-- Tombol Catat Stock Opname -->
            <button type="button"
                    data-modal-target="modal-tambah-opname"
                    data-modal-toggle="modal-tambah-opname"
                    class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium rounded-lg shadow-sm transition hover:opacity-90 cursor-pointer text-white"
                    style="background-color: #2563eb !important;">

                <svg class="w-4 h-4 mr-2"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 4v16m8-8H4"/>

                </svg>

                Catat Stock Opname

            </button>

        </div>


        <!-- NOTIFIKASI BERHASIL -->
        @if (session('success'))

        <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 border border-green-200 dark:border-green-800"
             role="alert">

            <span class="font-medium">
                Berhasil!
            </span>

            {{ session('success') }}

        </div>

        @endif


        <!-- VALIDASI ERROR -->
        @if ($errors->any())

        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 border border-red-200 dark:border-red-800"
             role="alert">

            <span class="font-medium">
                Periksa kembali data Anda:
            </span>

            <ul class="mt-1 list-disc list-inside">

                @foreach ($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

        @endif

    </div>

</div>


<!-- ==========================================================================
     TABEL STOCK OPNAME
     ========================================================================== -->

<div class="p-4 flex flex-col">

    <div class="overflow-x-auto">

        <div class="inline-block min-w-full align-middle">

            <div class="overflow-hidden shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">

                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">

                    <!-- HEADER TABEL -->
                    <thead class="bg-gray-50 dark:bg-gray-700">

                        <tr>

                            <th scope="col"
                                class="p-4 text-xs font-semibold text-center text-gray-500 uppercase tracking-wider dark:text-gray-300 w-14">
                                No
                            </th>

                            <th scope="col"
                                class="p-4 text-xs font-semibold text-center text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Tanggal
                            </th>

                            <th scope="col"
                                class="p-4 text-xs font-semibold text-left text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Produk
                            </th>

                            <th scope="col"
                                class="p-4 text-xs font-semibold text-center text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Stok Sistem
                            </th>

                            <th scope="col"
                                class="p-4 text-xs font-semibold text-center text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Stok Fisik
                            </th>

                            <th scope="col"
                                class="p-4 text-xs font-semibold text-center text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Selisih
                            </th>

                            <th scope="col"
                                class="p-4 text-xs font-semibold text-left text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Petugas
                            </th>

                            <th scope="col"
                                class="p-4 text-xs font-semibold text-left text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Catatan / Alasan
                            </th>

                        </tr>

                    </thead>


                    <!-- BODY TABEL -->
                    <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">

                        @forelse ($opnames as $index => $opname)

                        <!-- BARIS STOCK OPNAME -->
                        <tr class="stock-opname-row transition">


                            <!-- 1. NO -->
                            <td class="p-4 text-sm font-medium text-gray-900 dark:text-white text-center">

                                {{ method_exists($opnames, 'firstItem') && $opnames->firstItem()
                                    ? ($opnames->firstItem() + $index)
                                    : ($index + 1)
                                }}

                            </td>


                            <!-- 2. TANGGAL -->
                            <td class="p-4 text-sm text-gray-500 dark:text-gray-400 text-center">

                                {{ \Carbon\Carbon::parse($opname->date)->format('d/m/Y') }}

                            </td>


                            <!-- 3. PRODUK & SKU -->
                            <td class="p-4 text-sm font-semibold text-gray-900 dark:text-white text-left">

                                <div>
                                    {{ $opname->product->name ?? '-' }}
                                </div>


                                @if(!empty($opname->product->sku))

                                <div class="mt-1">

                                    <span class="badge-sku">

                                        {{ $opname->product->sku }}

                                    </span>

                                </div>

                                @endif

                            </td>


                            <!-- 4. STOK SISTEM -->
                            <td class="p-4 text-sm text-gray-600 dark:text-gray-300 text-center font-medium">

                                {{ $opname->system_stock }}

                            </td>


                            <!-- 5. STOK FISIK -->
                            <td class="p-4 text-sm text-gray-900 dark:text-white text-center font-bold">

                                {{ $opname->physical_stock }}

                            </td>


                            <!-- 6. SELISIH -->
                            @php

                                $diff = $opname->difference
                                    ?? ($opname->physical_stock - $opname->system_stock);

                                $diffNum = (int) $diff;

                            @endphp


                            <td class="p-4 text-center">


                                <!-- SURPLUS -->
                                @if ($diffNum > 0)

                                    <span class="badge-diff-plus inline-flex items-center px-2.5 py-1 text-xs font-bold rounded-full">

                                        +{{ $diffNum }} (Surplus)

                                    </span>


                                <!-- HILANG / RUSAK -->
                                @elseif ($diffNum < 0)

                                    <span class="badge-diff-minus inline-flex items-center px-2.5 py-1 text-xs font-bold rounded-full">

                                        {{ $diffNum }} (Hilang/Rusak)

                                    </span>


                                <!-- SESUAI -->
                                @else

                                    <span class="badge-diff-zero inline-flex items-center px-2.5 py-1 text-xs font-bold rounded-full">

                                        0 (Sesuai)

                                    </span>

                                @endif

                            </td>


                            <!-- 7. PETUGAS -->
                            <td class="p-4 text-sm text-gray-600 dark:text-gray-300">

                                {{ $opname->user->name ?? '-' }}

                            </td>


                            <!-- 8. CATATAN / ALASAN -->
                            <td class="p-4 text-sm text-gray-500 dark:text-gray-400">

                                {{ $opname->notes ?? '-' }}

                            </td>


                        </tr>


                        @empty


                        <!-- JIKA DATA KOSONG -->
                        <tr>

                            <td colspan="8"
                                class="p-6 text-center text-gray-500 dark:text-gray-400">

                                Belum ada riwayat stock opname yang tercatat.

                            </td>

                        </tr>


                        @endforelse

                    </tbody>

                </table>

            </div>


            <!-- PAGINATION -->
            <div class="p-4">

                {{ $opnames->links() }}

            </div>

        </div>

    </div>

</div>



<!-- ==========================================================================
     MODAL CATAT STOCK OPNAME
     ========================================================================== -->

<div id="modal-tambah-opname"
     tabindex="-1"
     aria-hidden="true"
     class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">

    <div class="relative p-4 w-full max-w-lg max-h-full">

        <div class="relative bg-white rounded-xl shadow-lg dark:bg-gray-800 border border-gray-200 dark:border-gray-700">


            <!-- HEADER MODAL -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 rounded-t dark:border-gray-700">

                <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                    Formulir Stock Opname
                </h3>


                <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-700 dark:hover:text-white"
                        data-modal-toggle="modal-tambah-opname">

                    <svg class="w-3 h-3"
                         fill="none"
                         viewBox="0 0 14 14">

                        <path stroke="currentColor"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>

                    </svg>

                </button>

            </div>


            <!-- FORM -->
            <form action="{{ route('stock-opname.store') }}" method="POST">

                @csrf


                <div class="p-6 space-y-4">


                    <!-- PILIH PRODUK -->
                    <div>

                        <label for="product_id"
                               class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-200">

                            Pilih Produk

                            <span class="text-red-500">
                                *
                            </span>

                        </label>


                        <select name="product_id"
                                id="product_id"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>

                            <option value=""
                                    disabled
                                    selected>

                                Pilih produk yang dihitung fisik

                            </option>


                            @foreach ($products as $p)

                                <option value="{{ $p->id }}">

                                    {{ $p->name }}
                                    (Stok Sistem: {{ $p->stock }} unit)

                                </option>

                            @endforeach

                        </select>

                    </div>


                    <!-- STOK FISIK & TANGGAL -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">


                        <!-- STOK FISIK -->
                        <div>

                            <label for="physical_stock"
                                   class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-200">

                                Jumlah Stok Fisik

                                <span class="text-red-500">
                                    *
                                </span>

                            </label>


                            <input type="number"
                                   name="physical_stock"
                                   id="physical_stock"
                                   min="0"
                                   placeholder="Hasil hitung riil"
                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                                   required>

                        </div>


                        <!-- TANGGAL -->
                        <div>

                            <label for="date"
                                   class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-200">

                                Tanggal Opname

                                <span class="text-red-500">
                                    *
                                </span>

                            </label>


                            <input type="date"
                                   name="date"
                                   id="date"
                                   value="{{ date('Y-m-d') }}"
                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                   required>

                        </div>

                    </div>


                    <!-- CATATAN -->
                    <div>

                        <label for="notes"
                               class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-200">

                            Keterangan / Alasan Selisih

                        </label>


                        <textarea name="notes"
                                  id="notes"
                                  rows="2"
                                  placeholder="Contoh: 2 unit rusak kemasan bocor saat dipindahkan"
                                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"></textarea>

                    </div>

                </div>


                <!-- FOOTER MODAL -->
                <div class="flex items-center justify-end px-6 py-4 space-x-3 border-t border-gray-200 rounded-b dark:border-gray-700 bg-gray-50 dark:bg-gray-800">


                    <!-- BATAL -->
                    <button type="button"
                            data-modal-toggle="modal-tambah-opname"
                            class="py-2 px-4 text-sm font-medium text-gray-700 bg-white rounded-lg border border-gray-300 hover:bg-gray-100 hover:text-gray-900 focus:z-10 focus:ring-2 focus:ring-gray-300 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-600">

                        Batal

                    </button>


                    <!-- SIMPAN -->
                    <button type="submit"
                            class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 text-center dark:bg-blue-600 dark:hover:bg-blue-700">

                        Simpan Penyesuaian

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection