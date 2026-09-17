@extends('layouts.dashboard')

@section('sidebar')
    <x-sidebar.admin-sidebar />
@endsection

@section('navbar')
    <x-navbar-dashboard></x-navbar-dashboard>
@endsection

@section('content')
<style>
    /* MODE TERANG: Biru muda lembut & teks biru kontras */
    .badge-sku {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.65rem;
        font-size: 0.75rem;
        font-family: ui-monospace, monospace;
        font-weight: 700;
        border-radius: 0.5rem;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    /* MODE GELAP: Navy pekat & teks biru terang menyala */
    html.dark .badge-sku,
    .dark .badge-sku {
        background-color: #172554 !important;
        color: #60a5fa !important;
        border: 1px solid #1d4ed8 !important;
    }
</style>

<!-- HEADER HALAMAN -->
<div class="p-4 bg-white block sm:flex items-center justify-between border-b border-gray-200 lg:mt-1.5 dark:bg-gray-800 dark:border-gray-700">
    <div class="w-full mb-1">
        <div class="flex items-center justify-between mb-4 flex-wrap gap-3">
            <div>
                <h1 class="text-xl font-semibold text-gray-900 sm:text-2xl dark:text-white">Daftar Produk Barang</h1>
                <p class="text-sm font-normal text-gray-500 dark:text-gray-400">Master data persediaan & kontrol saldo barang gudang</p>
            </div>

            <!-- Tombol Aksi di Kanan -->
            <div class="flex items-center gap-2">
                {{-- Tombol Export --}}
                <a href="{{ route('products.export') }}" 
                   class="inline-flex items-center justify-center px-3.5 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600 dark:hover:bg-gray-600 shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export
                </a>

                {{-- Tombol Import --}}
                <button type="button" 
                        data-modal-target="modal-import-produk" 
                        data-modal-toggle="modal-import-produk"
                        class="inline-flex items-center justify-center px-3.5 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600 dark:hover:bg-gray-600 shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    Import
                </button>

                {{-- Tombol Tambah Produk --}}
                @if (in_array(auth()->user()->role, ['admin', 'manager']))
                <button type="button" 
                        data-modal-target="modal-tambah-produk" 
                        data-modal-toggle="modal-tambah-produk" 
                        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium rounded-lg shadow-sm transition hover:opacity-90 cursor-pointer text-white"
                        style="background-color: #2563eb !important;">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Produk
                </button>
                @endif
            </div>
        </div>

        {{-- NOTIFIKASI BERHASIL --}}
        @if (session('success'))
        <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 border border-green-200 dark:border-green-800" role="alert">
            <span class="font-medium">Berhasil!</span> {{ session('success') }}
        </div>
        @endif

        {{-- NOTIFIKASI GAGAL --}}
        @if (session('error'))
        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 border border-red-200 dark:border-red-800" role="alert">
            <span class="font-medium">Gagal!</span> {{ session('error') }}
        </div>
        @endif

        {{-- NOTIFIKASI VALIDASI ERROR --}}
        @if ($errors->any())
        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 border border-red-200 dark:border-red-800" role="alert">
            <span class="font-medium">Periksa kembali:</span>
            <ul class="mt-1 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
</div>

<!-- TABEL PRODUK BARANG -->
<div class="p-4 flex flex-col">
    <div class="overflow-x-auto">
        <div class="inline-block min-w-full align-middle">
            <div class="overflow-hidden shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col" class="p-4 text-xs font-semibold text-center text-gray-500 uppercase tracking-wider dark:text-gray-300 w-12">NO</th>
                            <th scope="col" class="p-4 text-xs font-semibold text-left text-gray-500 uppercase tracking-wider dark:text-gray-300">SKU</th>
                            <th scope="col" class="p-4 text-xs font-semibold text-left text-gray-500 uppercase tracking-wider dark:text-gray-300">NAMA PRODUK</th>
                            <th scope="col" class="p-4 text-xs font-semibold text-left text-gray-500 uppercase tracking-wider dark:text-gray-300">KATEGORI</th>
                            <th scope="col" class="p-4 text-xs font-semibold text-left text-gray-500 uppercase tracking-wider dark:text-gray-300">SUPPLIER</th>
                            <th scope="col" class="p-4 text-xs font-semibold text-left text-gray-500 uppercase tracking-wider dark:text-gray-300">HARGA BELI</th>
                            <th scope="col" class="p-4 text-xs font-semibold text-left text-gray-500 uppercase tracking-wider dark:text-gray-300">HARGA JUAL</th>
                            <th scope="col" class="p-4 text-xs font-semibold text-center text-gray-500 uppercase tracking-wider dark:text-gray-300">MIN. STOK</th>
                            <th scope="col" class="p-4 text-xs font-semibold text-center text-gray-500 uppercase tracking-wider dark:text-gray-300">SISA STOK</th>
                            @if (in_array(auth()->user()->role, ['admin', 'manager']))
                            <th scope="col" class="p-4 text-xs font-semibold text-center text-gray-500 uppercase tracking-wider dark:text-gray-300 w-36">AKSI</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                        @forelse ($products as $index => $product)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            {{-- NO --}}
                            <td class="p-4 text-sm font-medium text-gray-900 dark:text-white text-center">
                                {{ $index + 1 }}
                            </td>

                            {{-- SKU --}}
                            <td class="p-4 text-left">
                                <span class="badge-sku">
                                    {{ $product->sku }}
                                </span>
                            </td>

                            {{-- NAMA PRODUK & THUMBNAIL --}}
                            <td class="p-4 text-sm font-semibold text-gray-900 dark:text-white text-left">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg overflow-hidden shrink-0 flex items-center justify-center bg-gray-100 dark:bg-gray-700 border border-gray-200 dark:border-gray-600">
                                        @if (!empty($product->image) && file_exists(public_path('storage/' . $product->image)))
                                            <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover" alt="{{ $product->name }}">
                                        @elseif (!empty($product->image) && file_exists(public_path($product->image)))
                                            <img src="{{ asset($product->image) }}" class="w-full h-full object-cover" alt="{{ $product->name }}">
                                        @else
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <span>{{ $product->name }}</span>
                                </div>
                            </td>

                            {{-- KATEGORI --}}
                            <td class="p-4 text-sm font-normal text-gray-600 dark:text-gray-300 text-left">
                                {{ $product->category->name ?? '-' }}
                            </td>

                            {{-- SUPPLIER --}}
                            <td class="p-4 text-sm font-normal text-gray-600 dark:text-gray-300 text-left">
                                {{ $product->supplier->name ?? 'Umum' }}
                            </td>

                            {{-- HARGA BELI --}}
                            <td class="p-4 text-sm font-semibold text-gray-900 dark:text-white text-left">
                                Rp {{ number_format($product->purchase_price ?? 0, 0, ',', '.') }}
                            </td>

                            {{-- HARGA JUAL --}}
                            <td class="p-4 text-sm font-semibold text-gray-900 dark:text-white text-left">
                                Rp {{ number_format($product->selling_price ?? 0, 0, ',', '.') }}
                            </td>

                            {{-- MIN. STOK --}}
                            <td class="p-4 text-sm font-medium text-center text-gray-600 dark:text-gray-300">
                                {{ $product->minimum_stock ?? 0 }}
                            </td>

                            {{-- SISA STOK --}}
                            <td class="p-4 text-center">
                                @if ($product->stock <= $product->minimum_stock)
                                    <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-bold rounded-full bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-400 border border-red-200 dark:border-red-800">
                                        {{ $product->stock }} unit
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-bold rounded-full bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-400 border border-green-200 dark:border-green-800">
                                        {{ $product->stock }} unit
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            @if (in_array(auth()->user()->role, ['admin', 'manager']))
                            <td class="p-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    {{-- Tombol Buka Modal Edit --}}
                                    <button type="button" 
                                            data-modal-target="modal-edit-{{ $product->id }}" 
                                            data-modal-toggle="modal-edit-{{ $product->id }}" 
                                            class="inline-flex items-center justify-center px-3 py-1.5 text-xs font-semibold rounded-lg shadow-sm transition hover:opacity-90 cursor-pointer text-white"
                                            style="background-color: #2563eb !important;">
                                        Edit
                                    </button>

                                    @if (auth()->user()->role === 'admin')
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline-block m-0 p-0" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk {{ $product->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="inline-flex items-center justify-center px-3 py-1.5 text-xs font-semibold rounded-lg shadow-sm transition hover:opacity-90 cursor-pointer text-white"
                                                style="background-color: #dc2626 !important;">
                                            Hapus
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ in_array(auth()->user()->role, ['admin', 'manager']) ? 10 : 9 }}" class="p-6 text-center text-gray-500 dark:text-gray-400">
                                Belum ada data produk barang yang terdaftar.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ========================================================================= --}}
{{-- MODAL EDIT PRODUK (LOOP UNTUK SETIAP PRODUK) --}}
{{-- ========================================================================= --}}
@foreach ($products as $product)
<div id="modal-edit-{{ $product->id }}" tabindex="-1" aria-hidden="true" 
     class="fixed top-0 left-0 right-0 z-50 items-center justify-center hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative w-full max-w-2xl max-h-full">
        <div class="relative bg-white rounded-xl shadow-2xl dark:bg-gray-800 border border-gray-100 dark:border-gray-700">
            <!-- Modal Header -->
            <div class="flex items-start justify-between p-4 border-b rounded-t dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Edit Produk: <span class="text-blue-600 dark:text-blue-400">{{ $product->name }}</span>
                </h3>
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="modal-edit-{{ $product->id }}">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                </button>
            </div>
            
            <!-- Modal Form Body -->
            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- SKU --}}
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Kode SKU</label>
                            <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required 
                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>

                        {{-- Nama Produk --}}
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Nama Produk</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" required 
                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>

                        {{-- Kategori --}}
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Kategori</label>
                            <select name="category_id" required 
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ (old('category_id', $product->category_id) == $cat->id) ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Supplier --}}
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Supplier</label>
                            <select name="supplier_id" required 
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                @foreach ($suppliers as $sup)
                                    <option value="{{ $sup->id }}" {{ (old('supplier_id', $product->supplier_id) == $sup->id) ? 'selected' : '' }}>
                                        {{ $sup->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Harga Beli --}}
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Harga Beli (Rp)</label>
                            <input type="number" step="any" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}" required 
                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>

                        {{-- Harga Jual --}}
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Harga Jual (Rp)</label>
                            <input type="number" step="any" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" required 
                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>

                        {{-- Minimum Stok --}}
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Batas Minimum Stok</label>
                            <input type="number" name="minimum_stock" value="{{ old('minimum_stock', $product->minimum_stock) }}" required 
                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>

                        {{-- Gambar Produk --}}
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Foto Produk (Opsional)</label>
                            <input type="file" name="image" accept="image/*" 
                                   class="block w-full text-xs text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600">
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Deskripsi / Keterangan</label>
                        <textarea name="description" rows="2" 
                                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex items-center justify-end p-4 space-x-2 border-t border-gray-200 rounded-b dark:border-gray-700">
                    <button type="button" data-modal-hide="modal-edit-{{ $product->id }}" 
                            class="px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-5 py-2 text-sm font-medium text-white rounded-lg transition hover:opacity-90"
                            style="background-color: #2563eb !important;">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

{{-- ========================================================================= --}}
{{-- MODAL TAMBAH PRODUK --}}
{{-- ========================================================================= --}}
<div id="modal-tambah-produk" tabindex="-1" aria-hidden="true" 
     class="fixed top-0 left-0 right-0 z-50 items-center justify-center hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative w-full max-w-2xl max-h-full">
        <div class="relative bg-white rounded-xl shadow-2xl dark:bg-gray-800 border border-gray-100 dark:border-gray-700">
            <div class="flex items-start justify-between p-4 border-b rounded-t dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Tambah Data Produk Baru
                </h3>
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="modal-tambah-produk">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                </button>
            </div>

            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Kode SKU</label>
                            <input type="text" name="sku" placeholder="Contoh: BRG-100" required 
                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Nama Produk</label>
                            <input type="text" name="name" placeholder="Nama barang" required 
                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Kategori</label>
                            <select name="category_id" required 
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="" disabled selected>Pilih Kategori</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Supplier</label>
                            <select name="supplier_id" required 
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="" disabled selected>Pilih Supplier</option>
                                @foreach ($suppliers as $sup)
                                    <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Harga Beli (Rp)</label>
                            <input type="number" step="any" name="purchase_price" placeholder="0" required 
                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Harga Jual (Rp)</label>
                            <input type="number" step="any" name="selling_price" placeholder="0" required 
                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Batas Minimum Stok</label>
                            <input type="number" name="minimum_stock" value="5" required 
                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Foto Produk (Opsional)</label>
                            <input type="file" name="image" accept="image/*" 
                                   class="block w-full text-xs text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600">
                        </div>
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Deskripsi / Keterangan</label>
                        <textarea name="description" rows="2" placeholder="Catatan opsional..." 
                                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end p-4 space-x-2 border-t border-gray-200 rounded-b dark:border-gray-700">
                    <button type="button" data-modal-hide="modal-tambah-produk" 
                            class="px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-5 py-2 text-sm font-medium text-white rounded-lg transition hover:opacity-90"
                            style="background-color: #2563eb !important;">
                        Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ========================================================================= --}}
{{-- MODAL IMPORT PRODUK --}}
{{-- ========================================================================= --}}
<div id="modal-import-produk" tabindex="-1" aria-hidden="true" 
     class="fixed top-0 left-0 right-0 z-50 items-center justify-center hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-xl shadow-2xl dark:bg-gray-800 border border-gray-100 dark:border-gray-700">
            <div class="flex items-start justify-between p-4 border-b rounded-t dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Import Data Produk (CSV)
                </h3>
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="modal-import-produk">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                </button>
            </div>

            <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pilih File CSV</label>
                        <input type="file" name="file" accept=".csv,.txt" required 
                               class="block w-full text-xs text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600">
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                            Pastikan format file sesuai dengan template CSV Stockify.
                        </p>
                    </div>

                    @if (Route::has('products.template-import') || Route::has('products.template'))
                    <div class="pt-2">
                        <a href="{{ Route::has('products.template-import') ? route('products.template-import') : route('products.template') }}" 
                           class="inline-flex items-center text-xs font-semibold text-blue-600 hover:underline dark:text-blue-400">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            Unduh Contoh Template CSV
                        </a>
                    </div>
                    @endif
                </div>

                <div class="flex items-center justify-end p-4 space-x-2 border-t border-gray-200 rounded-b dark:border-gray-700">
                    <button type="button" data-modal-hide="modal-import-produk" 
                            class="px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-5 py-2 text-sm font-medium text-white rounded-lg transition hover:opacity-90"
                            style="background-color: #2563eb !important;">
                        Mulai Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection