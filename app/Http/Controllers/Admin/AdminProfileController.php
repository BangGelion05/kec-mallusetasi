<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminProfileController extends Controller
{ 
    /**
     * Tampilkan laman profil dan pengelolaan akun administrator
     */
    public function index(): View
    {
        $admin = Auth::user();

        $recentActivities = ActivityLog::where('user_id', $admin->id_user)
            ->latest()
            ->take(5)
            ->get();

        return view('admin.account.profile', compact('admin', 'recentActivities'));
    }

    /**
     * Perbarui data informasi profil administrator (nama, email, nomor WA, avatar)
     */
    public function update(Request $request): RedirectResponse
    {
        $admin = Auth::user();
        $userId = $admin->id_user ?? $admin->id;
        $keyName = $admin->getKeyName();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'username' => ['nullable', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($userId, $keyName),
                Rule::unique('users', 'alamat_email')->ignore($userId, $keyName),
            ],
            'no_wa' => ['nullable', 'string', 'max:25'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'delete_avatar' => ['nullable', 'in:0,1'],
        ], [
            'nama.required' => 'Nama lengkap administrator wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Alamat email sudah digunakan oleh pengguna lain.',
            'avatar.image' => 'Berkas avatar harus berupa gambar.',
            'avatar.mimes' => 'Format foto avatar harus berupa JPG, PNG, atau WebP.',
            'avatar.max' => 'Ukuran avatar maksimal adalah 2MB.',
        ]);

        // Kelola upload atau hapus avatar
        if ($request->hasFile('avatar')) {
            if ($admin->avatar && str_starts_with($admin->avatar, '/storage/')) {
                $oldRelPath = str_replace('/storage/', '', $admin->avatar);
                Storage::disk('public')->delete($oldRelPath);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $admin->avatar = '/storage/' . $path;
        } elseif ($request->input('delete_avatar') === '1') {
            if ($admin->avatar && str_starts_with($admin->avatar, '/storage/')) {
                $oldRelPath = str_replace('/storage/', '', $admin->avatar);
                Storage::disk('public')->delete($oldRelPath);
            }
            $admin->avatar = null;
        }

        $admin->nama = $validated['nama'];
        $admin->name = !empty($validated['username']) ? $validated['username'] : $validated['nama'];
        $admin->email = $validated['email'];
        $admin->alamat_email = $validated['email'];
        $admin->no_wa = $validated['no_wa'] ?? null;
        $admin->save();

        // Sinkronisasi foto ke entitas Admin bila tersedia
        if ($admin->admin) {
            $admin->admin->foto = $admin->avatar;
            $admin->admin->save();
        }

        ActivityLog::record(
            module: 'Admin',
            action: 'Update Profil Admin',
            description: "Informasi profil administrator {$admin->nama} berhasil diperbarui.",
            status: 'Sukses',
            user: $admin
        );

        return redirect()->route('admin.account.profile')
            ->with('success', 'Profil Administrator berhasil diperbarui.');
    }

    /**
     * Perbarui kata sandi akun administrator
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $admin = Auth::user();

        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors([
                'current_password' => 'Kata sandi saat ini yang Anda masukkan tidak sesuai.',
            ]);
        }

        $admin->password = Hash::make($request->password);
        $admin->save();

        ActivityLog::record(
            module: 'Admin',
            action: 'Ganti Kata Sandi Admin',
            description: "Kata sandi akun administrator {$admin->nama} berhasil diperbarui.",
            status: 'Sukses',
            user: $admin
        );

        return redirect()->route('admin.account.profile')
            ->with('success', 'Kata sandi Administrator berhasil diperbarui.');
    }
}

