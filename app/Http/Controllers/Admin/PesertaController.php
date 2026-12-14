<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PesertaController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DATA PESERTA
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $peserta = DB::table('peserta')
            ->join(
                'users',
                'peserta.user_id',
                '=',
                'users.id'
            )

            /*
            |--------------------------------------------------------------------------
            | FACE ID
            |--------------------------------------------------------------------------
            | Mengambil data wajah peserta jika sudah terdaftar.
            | LEFT JOIN digunakan agar peserta yang belum memiliki Face ID
            | tetap tampil di halaman Data Peserta.
            |--------------------------------------------------------------------------
            */

            ->leftJoin(
                'face_registrations',
                'peserta.id',
                '=',
                'face_registrations.peserta_id'
            )

            ->select(
                'peserta.id',
                'peserta.user_id',
                'peserta.nim',
                'peserta.universitas',
                'peserta.divisi',
                'peserta.periode_mulai',
                'peserta.periode_selesai',
                'peserta.status_active',
                'peserta.created_at',

                'users.name',
                'users.email',
                'users.role',

                /*
                |--------------------------------------------------------------------------
                | DATA FACE ID
                |--------------------------------------------------------------------------
                */

                'face_registrations.id as face_registration_id',

                'face_registrations.is_active as face_registered',

                'face_registrations.registered_at as face_registered_at'
            )

            ->orderByDesc('peserta.id')
            ->paginate(10);

        return view(
            'admin.peserta.index',
            compact('peserta')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH PESERTA
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('admin.peserta.create');
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN PESERTA BARU
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required|string|max:255',

            'email' => 'required|email|unique:users,email',

            'password' => 'required|min:8|confirmed',

            'nim' => 'nullable|string|max:100',

            'universitas' => 'nullable|string|max:255',

            'divisi' => 'nullable|string|max:255',

            'periode_mulai' => 'nullable|date',

            'periode_selesai' =>
                'nullable|date|after_or_equal:periode_mulai',

        ], [

            'name.required' =>
                'Nama peserta wajib diisi.',

            'email.required' =>
                'Email wajib diisi.',

            'email.email' =>
                'Format email tidak valid.',

            'email.unique' =>
                'Email tersebut sudah digunakan.',

            'password.required' =>
                'Password wajib diisi.',

            'password.min' =>
                'Password minimal 8 karakter.',

            'password.confirmed' =>
                'Konfirmasi password tidak sesuai.',

            'periode_selesai.after_or_equal' =>
                'Periode selesai tidak boleh sebelum periode mulai.',

        ]);


        DB::transaction(function () use ($request) {

            /*
            |--------------------------------------------------------------------------
            | 1. BUAT AKUN USER
            |--------------------------------------------------------------------------
            */

            $userId = DB::table('users')->insertGetId([

                'name' =>
                    $request->name,

                'email' =>
                    $request->email,

                'password' =>
                    Hash::make($request->password),

                'role' =>
                    'peserta',

                'created_at' =>
                    now(),

                'updated_at' =>
                    now(),

            ]);


            /*
            |--------------------------------------------------------------------------
            | 2. BUAT DATA PESERTA
            |--------------------------------------------------------------------------
            */

            DB::table('peserta')->insert([

                'user_id' =>
                    $userId,

                'nim' =>
                    $request->nim,

                'universitas' =>
                    $request->universitas,

                'divisi' =>
                    $request->divisi,

                'periode_mulai' =>
                    $request->periode_mulai,

                'periode_selesai' =>
                    $request->periode_selesai,

                'status_active' =>
                    1,

                'created_at' =>
                    now(),

                'updated_at' =>
                    now(),

            ]);
        });


        return redirect()
            ->route('admin.peserta.index')
            ->with(
                'success',
                'Peserta berhasil ditambahkan dan akun login berhasil dibuat.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | FORM EDIT PESERTA
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $peserta = DB::table('peserta')
            ->join(
                'users',
                'peserta.user_id',
                '=',
                'users.id'
            )

            ->select(
                'peserta.*',
                'users.name',
                'users.email'
            )

            ->where(
                'peserta.id',
                $id
            )

            ->first();

        abort_if(!$peserta, 404);

        return view(
            'admin.peserta.edit',
            compact('peserta')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE PESERTA
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $peserta = DB::table('peserta')
            ->where(
                'id',
                $id
            )
            ->first();

        abort_if(!$peserta, 404);


        $request->validate([

            'name' =>
                'required|string|max:255',

            'email' =>
                'required|email|unique:users,email,' .
                $peserta->user_id,

            'nim' =>
                'nullable|string|max:100',

            'universitas' =>
                'nullable|string|max:255',

            'divisi' =>
                'nullable|string|max:255',

            'periode_mulai' =>
                'nullable|date',

            'periode_selesai' =>
                'nullable|date|after_or_equal:periode_mulai',

            'status_active' =>
                'nullable|boolean',

        ], [

            'name.required' =>
                'Nama peserta wajib diisi.',

            'email.required' =>
                'Email wajib diisi.',

            'email.email' =>
                'Format email tidak valid.',

            'email.unique' =>
                'Email tersebut sudah digunakan.',

            'periode_selesai.after_or_equal' =>
                'Periode selesai tidak boleh sebelum periode mulai.',

        ]);


        DB::transaction(function () use (
            $request,
            $peserta
        ) {

            /*
            |--------------------------------------------------------------------------
            | UPDATE USERS
            |--------------------------------------------------------------------------
            */

            DB::table('users')
                ->where(
                    'id',
                    $peserta->user_id
                )

                ->update([

                    'name' =>
                        $request->name,

                    'email' =>
                        $request->email,

                    'updated_at' =>
                        now(),

                ]);


            /*
            |--------------------------------------------------------------------------
            | UPDATE PESERTA
            |--------------------------------------------------------------------------
            */

            DB::table('peserta')
                ->where(
                    'id',
                    $peserta->id
                )

                ->update([

                    'nim' =>
                        $request->nim,

                    'universitas' =>
                        $request->universitas,

                    'divisi' =>
                        $request->divisi,

                    'periode_mulai' =>
                        $request->periode_mulai,

                    'periode_selesai' =>
                        $request->periode_selesai,

                    'status_active' =>
                        $request->has('status_active')
                            ? $request->status_active
                            : $peserta->status_active,

                    'updated_at' =>
                        now(),

                ]);
        });


        return redirect()
            ->route('admin.peserta.index')
            ->with(
                'success',
                'Data peserta berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS PESERTA
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $peserta = DB::table('peserta')
            ->where(
                'id',
                $id
            )
            ->first();

        abort_if(!$peserta, 404);


        DB::transaction(function () use ($peserta) {

            /*
            |--------------------------------------------------------------------------
            | HAPUS DATA PESERTA
            |--------------------------------------------------------------------------
            */

            DB::table('peserta')
                ->where(
                    'id',
                    $peserta->id
                )
                ->delete();


            /*
            |--------------------------------------------------------------------------
            | HAPUS AKUN USER
            |--------------------------------------------------------------------------
            */

            DB::table('users')
                ->where(
                    'id',
                    $peserta->user_id
                )

                ->where(
                    'role',
                    'peserta'
                )

                ->delete();
        });


        return redirect()
            ->route('admin.peserta.index')
            ->with(
                'success',
                'Peserta dan akun loginnya berhasil dihapus.'
            );
    }
}