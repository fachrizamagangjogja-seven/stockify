@extends('layouts.dashboard')

@section('sidebar')
<x-sidebar-dashboard>
    <x-sidebar-menu-dashboard routeName="categories.index" tittle="Kategori"/>
    <x-sidebar-menu-dashboard routeName="suppliers.index" tittle="Supplier"/>
    <x-sidebar-menu-dashboard routeName="products.index" tittle="Produk"/>
    <x-sidebar-menu-dashboard routeName="stock-in.index" tittle="Barang Masuk"/>
    <x-sidebar-menu-dashboard routeName="stock-out.index" tittle="Barang Keluar"/>
</x-sidebar-dashboard>
@endsection

@section('navbar')
    <x-navbar-dashboard></x-navbar-dashboard>
@endsection

@section('content')

<style>
    /* ==========================================================================
       BADGE SKU
       Disamakan dengan Menu Produk, Stock Opname & Stock In
       ========================================================================== */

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
       HOVER TABEL MODE TERANG
       ========================================================================== */

    tbody.stock-out-body tr.stock-out-row:hover,
    tbody.stock-out-body tr.stock-out-row:hover td {
        background-color: #f9fafb !important;
    }


    /* ==========================================================================
       HOVER TABEL MODE GELAP
       Memastikan seluruh baris dan semua <td> tidak menjadi putih
       ========================================================================== */

    html.dark tbody.stock-out-body tr.stock-out-row:hover,
    html.dark tbody.stock-out-body tr.stock-out-row:hover td,
    .dark tbody.stock-out-body tr.stock-out-row:hover,
    .dark tbody.stock-out-body tr.stock-out-row:hover td {
        background-color: #374151 !important;
    }


    /* ==========================================================================
       TRANSISI HOVER
       ========================================================================== */

    .stock-out-row {
        transition: background-color 0.15s ease-in-out;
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
                    Transaksi Barang Keluar (Stock Out)
                </h1>

                <p class="text-sm font-normal text-gray-500 dark:text-gray-400">
                    Pencatatan pengeluaran atau distribusi inventaris gudang
                </p>

            </div>


            <!-- TOMBOL CATAT BARANG KELUAR -->
            <button type="button"
                    data-modal-target="modal-tambah-stock-out"
                    data-modal-toggle="modal-tambah-stock-out"
                    class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium text-white rounded-lg bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 dark:bg-red-600 dark:hover:bg-red-700 shadow-sm transition">

                <svg class="w-4 h-4 mr-2"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24"
                     xmlns="http://www.w3.org/2000/svg">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                    </path>

                </svg>

                Catat Barang Keluar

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
                Gagal mencatat transaksi:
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
     TABEL TRANSAKSI BARANG KELUAR
     ========================================================================== -->

<div class="p-4 flex flex-col">

    <div class="overflow-x-auto">

        <div class="inline-block min-w-full align-middle">

            <div class="overflow-hidden shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">

                <table class="min-w-full divide-y divide-gray-200 table-fixed dark:divide-gray-700">


                    <!-- HEADER TABEL -->
                    <thead class="bg-gray-50 dark:bg-gray-700">

                        <tr>

                            <th scope="col"
                                class="p-4 text-xs font-semibold text-left text-gray-500 uppercase tracking-wider dark:text-gray-300 w-14">
                                No
                            </th>

                            <th scope="col"
                                class="p-4 text-xs font-semibold text-left text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Tanggal
                            </th>

                            <th scope="col"
                                class="p-4 text-xs font-semibold text-left text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                SKU
                            </th>

                            <th scope="col"
                                class="p-4 text-xs font-semibold text-left text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Nama Produk
                            </th>

                            <th scope="col"
                                class="p-4 text-xs font-semibold text-left text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Jumlah Keluar
                            </th>

                            <th scope="col"
                                class="p-4 text-xs font-semibold text-left text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Petugas
                            </th>

                            <th scope="col"
                                class="p-4 text-xs font-semibold text-left text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                Catatan/Alasan
                            </th>

                            <th scope="col"
                                class="p-4 text-xs font-semibold text-left text-gray-500 uppercase tracking-wider dark:text-gray-300 w-32">
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <!-- BODY TABEL -->
                    <tbody class="stock-out-body bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">

                        @forelse ($transactions as $index => $transaction)


                        <!-- BARIS TRANSAKSI -->
                        <tr class="stock-out-row">


                            <!-- 1. NO -->
                            <td class="p-4 text-sm font-medium text-gray-900 dark:text-white">

                                {{ $index + 1 }}

                            </td>


                            <!-- 2. TANGGAL -->
                            <td class="p-4 text-sm font-normal text-gray-500 dark:text-gray-400">

                                {{ date('d M Y', strtotime($transaction->date)) }}

                            </td>


                            <!-- 3. SKU -->
                            <td class="p-4 text-left">

                                <span class="badge-sku">

                                    {{ $transaction->product->sku ?? '-' }}

                                </span>

                            </td>


                            <!-- 4. NAMA PRODUK -->
                            <td class="p-4 text-sm font-semibold text-gray-900 dark:text-white">

                                {{ $transaction->product->name ?? '-' }}

                            </td>


                            <!-- 5. JUMLAH KELUAR -->
                            <td class="p-4 text-sm font-bold text-red-600 dark:text-red-400">

                                -{{ $transaction->quantity }}

                            </td>


                            <!-- 6. PETUGAS -->
                            <td class="p-4 text-sm font-normal text-gray-500 dark:text-gray-400">

                                {{ $transaction->user->name ?? 'Admin' }}

                            </td>


                            <!-- 7. CATATAN / ALASAN -->
                            <td class="p-4 text-sm font-normal text-gray-500 dark:text-gray-400">

                                {{ $transaction->notes ?? '-' }}

                            </td>


                            <!-- 8. AKSI -->
                            <td class="p-4 whitespace-nowrap">

                                <form action="{{ route('stock-out.destroy', $transaction->id) }}"
                                      method="POST"
                                      class="inline-block"
                                      onsubmit="return confirm('Apakah Anda yakin ingin membatalkan/menghapus riwayat pengeluaran ini?');">

                                    @csrf

                                    @method('DELETE')


                                    <button type="submit"
                                            class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-center text-white bg-red-600 rounded-lg hover:bg-red-700 focus:ring-4 focus:ring-red-300 transition">

                                        Hapus

                                    </button>

                                </form>

                            </td>


                        </tr>


                        @empty


                        <!-- DATA KOSONG -->
                        <tr>

                            <td colspan="8"
                                class="p-6 text-center text-gray-500 dark:text-gray-400">

                                Belum ada riwayat transaksi barang keluar.

                            </td>

                        </tr>


                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<!-- ==========================================================================
     MODAL TAMBAH TRANSAKSI BARANG KELUAR
     ========================================================================== -->

<div id="modal-tambah-stock-out"
     tabindex="-1"
     aria-hidden="true"
     class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">

    <div class="relative p-4 w-full max-w-lg max-h-full">

        <div class="relative bg-white rounded-xl shadow-lg dark:bg-gray-800 border border-gray-200 dark:border-gray-700">


            <!-- HEADER MODAL -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 rounded-t dark:border-gray-700">

                <h3 class="text-base font-semibold text-gray-900 dark:text-white">

                    Catat Transaksi Barang Keluar

                </h3>


                <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-700 dark:hover:text-white"
                        data-modal-toggle="modal-tambah-stock-out">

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
            <form action="{{ route('stock-out.store') }}" method="POST">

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

                                -- Pilih Produk --

                            </option>


                            @foreach ($products as $prod)

                                <option value="{{ $prod->id }}">

                                    {{ $prod->sku }} - {{ $prod->name }}
                                    (Sisa Stok: {{ $prod->current_stock }})

                                </option>

                            @endforeach

                        </select>

                    </div>


                    <!-- JUMLAH & TANGGAL -->
                    <div class="grid grid-cols-2 gap-4">


                        <!-- JUMLAH KELUAR -->
                        <div>

                            <label for="quantity"
                                   class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-200">

                                Jumlah Keluar

                                <span class="text-red-500">
                                    *
                                </span>

                            </label>


                            <input type="number"
                                   name="quantity"
                                   id="quantity"
                                   min="1"
                                   placeholder="Contoh: 5"
                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                                   required>

                        </div>


                        <!-- TANGGAL KELUAR -->
                        <div>

                            <label for="date"
                                   class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-200">

                                Tanggal Keluar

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

                            Alasan / Catatan Pengeluaran

                        </label>


                        <textarea name="notes"
                                  id="notes"
                                  rows="3"
                                  class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                                  placeholder="Contoh: Penjualan langsung ke customer / Barang rusak / Distribusi divisi IT"></textarea>

                    </div>

                </div>


                <!-- FOOTER MODAL -->
                <div class="flex items-center justify-end px-6 py-4 space-x-3 border-t border-gray-200 rounded-b dark:border-gray-700 bg-gray-50 dark:bg-gray-800">


                    <!-- BATAL -->
                    <button type="button"
                            data-modal-toggle="modal-tambah-stock-out"
                            class="py-2 px-4 text-sm font-medium text-gray-700 bg-white rounded-lg border border-gray-300 hover:bg-gray-100 hover:text-gray-900 focus:z-10 focus:ring-2 focus:ring-gray-300 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-600">

                        Batal

                    </button>


                    <!-- SIMPAN -->
                    <button type="submit"
                            class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-4 py-2 text-center dark:bg-red-600 dark:hover:bg-red-700">

                        Keluarkan Barang

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection