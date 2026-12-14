<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN PROFIL
    |--------------------------------------------------------------------------
    */

    public function edit(Request $request): View
    {
        return view('profile.index', [
            'user' => $request->user(),
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE NAMA DAN EMAIL
    |--------------------------------------------------------------------------
    */

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();


        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',

            'name.max' => 'Nama maksimal 255 karakter.',

            'email.required' => 'Email wajib diisi.',

            'email.email' => 'Format email tidak valid.',

            'email.unique' => 'Email tersebut sudah digunakan oleh akun lain.',
        ]);


        // Update data
        $user->name = $request->name;
        $user->email = $request->email;

        $user->save();


        return redirect()
            ->route('profile.index')
            ->with(
                'success',
                'Informasi profil berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE PASSWORD
    |--------------------------------------------------------------------------
    */

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'current_password.required' =>
                'Password lama wajib diisi.',

            'current_password.current_password' =>
                'Password lama yang Anda masukkan salah.',

            'password.required' =>
                'Password baru wajib diisi.',

            'password.min' =>
                'Password baru minimal 8 karakter.',

            'password.confirmed' =>
                'Konfirmasi password tidak cocok.',
        ]);


        $user = $request->user();


        // Simpan password baru
        $user->password = Hash::make(
            $request->password
        );

        $user->save();


        return redirect()
            ->route('profile.index')
            ->with(
                'success_password',
                'Password berhasil diubah.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | UPLOAD / GANTI FOTO PROFIL
    |--------------------------------------------------------------------------
    */

    public function updatePhoto(Request $request): RedirectResponse
    {
        $request->validate([
            'profile_photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'profile_photo.required' =>
                'Silakan pilih foto terlebih dahulu.',

            'profile_photo.image' =>
                'File yang dipilih harus berupa gambar.',

            'profile_photo.mimes' =>
                'Foto harus berformat JPG, JPEG, atau PNG.',

            'profile_photo.max' =>
                'Ukuran foto maksimal 2 MB.',
        ]);


        $user = $request->user();


        /*
        |--------------------------------------------------------------------------
        | HAPUS FOTO LAMA
        |--------------------------------------------------------------------------
        */

        if (!empty($user->profile_photo)) {

            Storage::disk('public')->delete(
                $user->profile_photo
            );
        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN FOTO BARU
        |--------------------------------------------------------------------------
        */

        $path = $request
            ->file('profile_photo')
            ->store(
                'profile-photos',
                'public'
            );


        /*
        |--------------------------------------------------------------------------
        | SIMPAN PATH KE DATABASE
        |--------------------------------------------------------------------------
        */

        $user->profile_photo = $path;

        $user->save();


        return redirect()
            ->route('profile.index')
            ->with(
                'success_photo',
                'Foto profil berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS FOTO PROFIL
    |--------------------------------------------------------------------------
    */

    public function deletePhoto(Request $request): RedirectResponse
    {
        $user = $request->user();


        if (!empty($user->profile_photo)) {

            // Hapus file dari storage
            Storage::disk('public')->delete(
                $user->profile_photo
            );


            // Kosongkan database
            $user->profile_photo = null;

            $user->save();
        }


        return redirect()
            ->route('profile.index')
            ->with(
                'success_photo',
                'Foto profil berhasil dihapus.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS AKUN
    |--------------------------------------------------------------------------
    |
    | Belum kita pasang route-nya.
    | Method ini disiapkan jika nanti ingin fitur hapus akun.
    |
    */

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => [
                'required',
                'current_password',
            ],
        ]);


        $user = $request->user();


        /*
        |--------------------------------------------------------------------------
        | Hapus foto profil
        |--------------------------------------------------------------------------
        */

        if (!empty($user->profile_photo)) {

            Storage::disk('public')->delete(
                $user->profile_photo
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Logout
        |--------------------------------------------------------------------------
        */

        Auth::logout();


        /*
        |--------------------------------------------------------------------------
        | Hapus akun
        |--------------------------------------------------------------------------
        */

        $user->delete();


        /*
        |--------------------------------------------------------------------------
        | Hapus session
        |--------------------------------------------------------------------------
        */

        $request->session()->invalidate();

        $request->session()->regenerateToken();


        return redirect()
            ->route('login');
    }
}