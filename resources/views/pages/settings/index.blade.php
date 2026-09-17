@extends('layouts.dashboard')

@section('sidebar')
    <x-sidebar.admin-sidebar />
@endsection

@section('navbar')
    <x-navbar-dashboard></x-navbar-dashboard>
@endsection

@section('content')
<div class="p-4 bg-white block sm:flex items-center justify-between border-b border-gray-200 lg:mt-1.5 dark:bg-gray-800 dark:border-gray-700">
    <div class="w-full mb-1">
        <h1 class="text-xl font-semibold text-gray-900 sm:text-2xl dark:text-white">Pengaturan Sistem</h1>
        <p class="text-sm font-normal text-gray-500 dark:text-gray-400">Kelola identitas gudang dan logo visual aplikasi</p>

        @if (session('success'))
        <div class="mt-4 p-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-700 dark:text-green-400 border border-green-200 dark:border-green-800" role="alert">
            <span class="font-medium">Berhasil!</span> {{ session('success') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="mt-4 p-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-700 dark:text-red-400 border border-red-200 dark:border-red-800" role="alert">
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

<div class="p-4 max-w-2xl">
    <div class="p-6 bg-white rounded-xl shadow-sm border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- NAMA APLIKASI -->
            <div>
                <label for="app_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Nama Gudang / Sistem <span class="text-red-500">*</span>
                </label>
                <input type="text" name="app_name" id="app_name" value="{{ old('app_name', $setting->app_name) }}" required
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>

            <!-- LOGO APLIKASI -->
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Logo Sistem</label>
                
                <div class="flex items-center space-x-6 mb-4">
                    <div class="shrink-0 w-20 h-20 rounded-lg border border-gray-300 dark:border-gray-600 flex items-center justify-center bg-gray-50 dark:bg-gray-700 overflow-hidden">
                        @if ($setting->app_logo && file_exists(public_path($setting->app_logo)))
                            <img src="{{ asset($setting->app_logo) }}" alt="Logo App" class="w-full h-full object-contain p-2">
                        @else
                            <span class="text-xs text-gray-400">Tanpa Logo</span>
                        @endif
                    </div>
                    <div class="flex-1">
                        <input type="file" name="app_logo" accept="image/*"
                               class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Format PNG, JPG, atau WebP (Maks. 2MB).</p>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg focus:ring-4 focus:ring-blue-300">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection