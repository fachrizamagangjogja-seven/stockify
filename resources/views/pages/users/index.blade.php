@extends('layouts.dashboard')

@section('sidebar')
    <x-sidebar.admin-sidebar />
@endsection

@section('navbar')
    <x-navbar-dashboard></x-navbar-dashboard>
@endsection

@section('content')
<style>
    /* Warna badge role agar tetap terbaca di mode terang maupun gelap */
    .role-badge-admin {
        color: #9f1239 !important;
    }

    .role-badge-manager {
        color: #1d4ed8 !important;
    }

    .role-badge-staff {
        color: #047857 !important;
    }

    .dark .role-badge-admin {
        color: #fda4af !important;
    }

    .dark .role-badge-manager {
        color: #93c5fd !important;
    }

    .dark .role-badge-staff {
        color: #6ee7b7 !important;
    }
</style>
<div class="p-4 bg-white block sm:flex items-center justify-between border-b border-gray-200 lg:mt-1.5 dark:bg-gray-800 dark:border-gray-700">
    <div class="w-full mb-1">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h1 class="text-xl font-semibold text-gray-900 sm:text-2xl dark:text-white">Manajemen Pengguna</h1>
                <p class="text-sm font-normal text-gray-500 dark:text-gray-400">Kelola akun, peran wewenang, dan akses sistem</p>
            </div>
            <button type="button" 
                    data-modal-target="modal-tambah-user" 
                    data-modal-toggle="modal-tambah-user" 
                    class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium rounded-lg shadow-sm transition hover:opacity-90 cursor-pointer"
                    style="background-color: #2563eb !important; color: #ffffff !important;">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
                Tambah Pengguna
            </button>
        </div>

        @if (session('success'))
        <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 border border-green-200 dark:border-green-800" role="alert">
            <span class="font-medium">Berhasil!</span> {{ session('success') }}
        </div>
        @endif

        @if (session('error'))
        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 border border-red-200 dark:border-red-800" role="alert">
            <span class="font-medium">Peringatan:</span> {{ session('error') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 border border-red-200 dark:border-red-800" role="alert">
            <span class="font-medium">Periksa kembali data Anda:</span>
            <ul class="mt-1 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
</div>

<div class="p-4 flex flex-col">
    <div class="overflow-x-auto">
        <div class="inline-block min-w-full align-middle">
            <div class="overflow-hidden shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col" class="p-4 text-xs font-semibold text-center text-gray-500 uppercase tracking-wider dark:text-gray-300 w-14">No</th>
                            <th scope="col" class="p-4 text-xs font-semibold text-left text-gray-500 uppercase tracking-wider dark:text-gray-300">Nama Pengguna</th>
                            <th scope="col" class="p-4 text-xs font-semibold text-left text-gray-500 uppercase tracking-wider dark:text-gray-300">Email</th>
                            <th scope="col" class="p-4 text-xs font-semibold text-center text-gray-500 uppercase tracking-wider dark:text-gray-300">Peran (*Role*)</th>
                            <th scope="col" class="p-4 text-xs font-semibold text-center text-gray-500 uppercase tracking-wider dark:text-gray-300">Tanggal Terdaftar</th>
                            <th scope="col" class="p-4 text-xs font-semibold text-center text-gray-500 uppercase tracking-wider dark:text-gray-300 w-44">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                        @forelse ($users as $index => $user)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="p-4 text-sm font-medium text-gray-900 dark:text-white text-center">{{ $users->firstItem() + $index }}</td>
                            <td class="p-4 text-sm font-semibold text-gray-900 dark:text-white">
                                <div class="flex items-center gap-2">
                                    <span>{{ $user->name }}</span>
                                    @if (auth()->id() === $user->id)
                                        <span class="text-[10px] px-1.5 py-0.5 rounded bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300 font-semibold">Anda</span>
                                    @endif
                                </div>
                            </td>
                            <td class="p-4 text-sm text-gray-600 dark:text-gray-300">{{ $user->email }}</td>
                            <td class="p-4 text-center">
                                @if ($user->role === 'admin')
                                    <span class="role-badge-admin px-2.5 py-1 text-xs font-bold rounded-full bg-rose-100 dark:bg-rose-900/40">Admin</span>
                                @elseif ($user->role === 'manager')
                                    <span class="role-badge-manager px-2.5 py-1 text-xs font-bold rounded-full bg-blue-100 dark:bg-blue-900/40">Manager Gudang</span>
                                @else
                                    <span class="role-badge-staff px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-100 dark:bg-emerald-900/40">Staf Gudang</span>
                                @endif
                            </td>
                            <td class="p-4 text-sm text-gray-500 dark:text-gray-400 text-center">
                                {{ $user->created_at ? $user->created_at->format('d/m/Y') : '-' }}
                            </td>
                            <td class="p-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" 
                                            data-modal-target="modal-edit-{{ $user->id }}" 
                                            data-modal-toggle="modal-edit-{{ $user->id }}" 
                                            class="inline-flex items-center justify-center px-3 py-1.5 text-xs font-semibold rounded-lg shadow-sm transition hover:opacity-90 cursor-pointer"
                                            style="background-color: #2563eb !important; color: #ffffff !important;">
                                        Edit
                                    </button>

                                    @if (auth()->id() !== $user->id)
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline-block m-0 p-0" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna {{ $user->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="inline-flex items-center justify-center px-3 py-1.5 text-xs font-semibold rounded-lg shadow-sm transition hover:opacity-90 cursor-pointer"
                                                style="background-color: #dc2626 !important; color: #ffffff !important;">
                                            Hapus
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-500 dark:text-gray-400">Belum ada data pengguna yang terdaftar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>

<!-- KUMPULAN MODAL EDIT PENGGUNA -->
@foreach ($users as $user)
<div id="modal-edit-{{ $user->id }}" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-lg max-h-full">
        <div class="relative bg-white rounded-xl shadow-lg dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 rounded-t dark:border-gray-700">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                    Edit Pengguna: {{ $user->name }}
                </h3>
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-700 dark:hover:text-white" data-modal-toggle="modal-edit-{{ $user->id }}">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                </button>
            </div>
            <form action="{{ route('users.update', $user->id) }}" method="POST" autocomplete="off">
                @csrf
                @method('PUT')
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-200">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ $user->name }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-200">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ $user->email }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-200">Peran (*Role*) <span class="text-red-500">*</span></label>
                        <select name="role" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin (Akses Penuh)</option>
                            <option value="manager" {{ $user->role === 'manager' ? 'selected' : '' }}>Manager Gudang (Monitor & Laporan)</option>
                            <option value="staff" {{ $user->role === 'staff' ? 'selected' : '' }}>Staf Gudang (Operasional Mutasi)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-200">Kata Sandi Baru</label>
                        <input type="password" 
                               name="password" 
                               autocomplete="one-time-code" 
                               placeholder="Kosongkan jika tidak ingin mengubah sandi" 
                               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Minimal 6 karakter.</p>
                    </div>
                </div>
                <div class="flex items-center justify-end px-6 py-4 space-x-3 border-t border-gray-200 rounded-b dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                    <button type="button" data-modal-toggle="modal-edit-{{ $user->id }}" class="py-2 px-4 text-sm font-medium text-gray-700 bg-white rounded-lg border border-gray-300 hover:bg-gray-100 hover:text-gray-900 focus:z-10 focus:ring-2 focus:ring-gray-300 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-600">
                        Batal
                    </button>
                    <button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 text-center dark:bg-blue-600 dark:hover:bg-blue-700">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- MODAL TAMBAH PENGGUNA -->
<div id="modal-tambah-user" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-lg max-h-full">
        <div class="relative bg-white rounded-xl shadow-lg dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 rounded-t dark:border-gray-700">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                    Tambah Pengguna Baru
                </h3>
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-700 dark:hover:text-white" data-modal-toggle="modal-tambah-user">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                </button>
            </div>
            <form action="{{ route('users.store') }}" method="POST" autocomplete="off">
                @csrf
                <div class="p-6 space-y-4">
                    <div>
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-200">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" placeholder="Contoh: Budi Santoso" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required>
                    </div>

                    <div>
                        <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-200">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="email" placeholder="Contoh: user@stockify.com" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required>
                    </div>

                    <div>
                        <label for="role" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-200">Peran (*Role*) <span class="text-red-500">*</span></label>
                        <select name="role" id="role" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                            <option value="" disabled selected>Pilih Peran</option>
                            <option value="admin">Admin (Akses Penuh)</option>
                            <option value="manager">Manager Gudang (Monitor & Laporan)</option>
                            <option value="staff">Staf Gudang (Operasional Mutasi)</option>
                        </select>
                    </div>

                    <div>
                        <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-200">Kata Sandi Awal <span class="text-red-500">*</span></label>
                        <input type="password" 
                               name="password" 
                               id="password" 
                               autocomplete="one-time-code" 
                               placeholder="Minimal 6 karakter" 
                               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" 
                               required>
                    </div>
                </div>
                <div class="flex items-center justify-end px-6 py-4 space-x-3 border-t border-gray-200 rounded-b dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                    <button type="button" data-modal-toggle="modal-tambah-user" class="py-2 px-4 text-sm font-medium text-gray-700 bg-white rounded-lg border border-gray-300 hover:bg-gray-100 hover:text-gray-900 focus:z-10 focus:ring-2 focus:ring-gray-300 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-600">
                        Batal
                    </button>
                    <button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 text-center dark:bg-blue-600 dark:hover:bg-blue-700">
                        Simpan Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection