<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();

        $relations = ['division', 'employee'];

        if (method_exists($user, 'leaderProfile')) {
            $relations[] = 'leaderProfile';
        }

        $user->load($relations);

        return view('profile.show', compact('user'));
    }

    public function edit()
    {
        $user = auth()->user();

        $relations = ['division', 'employee'];

        if (method_exists($user, 'leaderProfile')) {
            $relations[] = 'leaderProfile';
        }

        $user->load($relations);

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validatedUser = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'address.max' => 'Alamat maksimal 255 karakter.',
            'profile_photo.image' => 'File harus berupa gambar.',
            'profile_photo.mimes' => 'Foto profil harus berformat JPG, JPEG, PNG, atau WEBP.',
            'profile_photo.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $profilePhotoPath = $user->profile_photo;

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }

            $profilePhotoPath = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        $user->update([
            'name' => $validatedUser['name'],
            'profile_photo' => $profilePhotoPath,
        ]);

        if ($user->employee) {
            $user->employee->update([
                'phone' => $validatedUser['phone'] ?? null,
                'address' => $validatedUser['address'] ?? null,
            ]);
        }

        if (method_exists($user, 'leaderProfile') && $user->leaderProfile) {
            $user->leaderProfile->update([
                'phone' => $validatedUser['phone'] ?? null,
                'address' => $validatedUser['address'] ?? null,
            ]);
        }

        return redirect('/profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function password()
    {
        return view('profile.password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sesuai.',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()
                ->withErrors(['current_password' => 'Password lama tidak sesuai.'])
                ->withInput();
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect('/profile')
            ->with('success', 'Password berhasil diperbarui.');
    }
}