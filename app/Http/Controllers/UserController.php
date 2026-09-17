<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('pages.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6'],
            'role'     => ['required', Rule::in(['admin', 'manager', 'staff'])],
        ]);

        $newUser = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        // Catat ke Log Aktivitas
        ActivityLog::record(
            'USER',
            'Manajemen Pengguna',
            "Menambahkan pengguna baru: {$newUser->name} ({$newUser->email}) dengan peran " . ucfirst($newUser->role)
        );

        return redirect()->route('users.index')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role'     => ['required', Rule::in(['admin', 'manager', 'staff'])],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Isi data ke model tanpa langsung menyimpannya ke database
        $user->fill($data);

        // Deteksi kolom mana saja yang benar-benar mengalami perubahan
        $changes = [];
        if ($user->isDirty('name')) {
            $changes[] = 'nama';
        }
        if ($user->isDirty('email')) {
            $changes[] = 'email';
        }
        if ($user->isDirty('role')) {
            $changes[] = 'peran menjadi ' . ucfirst($user->role);
        }
        if ($user->isDirty('password')) {
            $changes[] = 'kata sandi';
        }

        // Simpan perubahan ke database
        $user->save();

        // Rangkai deskripsi log sesuai perubahan riil
        if (!empty($changes)) {
            $detailPerubahan = implode(', ', $changes);
            $logMessage = "Memperbarui data pengguna {$user->name}: mengubah {$detailPerubahan}";
        } else {
            $logMessage = "Menyimpan ulang data pengguna {$user->name} tanpa perubahan data";
        }

        // Catat ke Log Aktivitas
        ActivityLog::record(
            'USER',
            'Manajemen Pengguna',
            $logMessage
        );

        return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return redirect()->route('users.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $userName  = $user->name;
        $userEmail = $user->email;

        $user->delete();

        // Catat ke Log Aktivitas
        ActivityLog::record(
            'USER',
            'Manajemen Pengguna',
            "Menghapus akun pengguna: {$userName} ({$userEmail})"
        );

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}