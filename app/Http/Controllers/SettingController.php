<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        return view('pages.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:50',
            'app_logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ], [
            'app_name.required' => 'Nama aplikasi wajib diisi.',
            'app_logo.image' => 'Logo harus berupa berkas gambar.',
            'app_logo.max' => 'Ukuran logo maksimal 2MB.',
        ]);

        $setting = Setting::first();

        $data = [
            'app_name' => $request->app_name,
        ];

        if ($request->hasFile('app_logo')) {
            // Hapus logo lama jika ada
            if ($setting->app_logo && File::exists(public_path($setting->app_logo))) {
                File::delete(public_path($setting->app_logo));
            }

            // Simpan logo baru ke folder public/images/logo
            $file = $request->file('app_logo');
            $fileName = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/logo'), $fileName);
            $data['app_logo'] = 'images/logo/' . $fileName;
        }

        $setting->update($data);

        return redirect()->back()->with('success', 'Pengaturan sistem berhasil diperbarui!');
    }
}