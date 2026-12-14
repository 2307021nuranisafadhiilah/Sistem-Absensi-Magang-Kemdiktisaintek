<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IzinController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR PENGAJUAN IZIN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $izin = DB::table('izin')
            ->join(
                'peserta',
                'izin.peserta_id',
                '=',
                'peserta.id'
            )
            ->join(
                'users',
                'peserta.user_id',
                '=',
                'users.id'
            )
            ->select(
                'izin.*',
                'users.name',
                'peserta.nim',
                'peserta.universitas',
                'peserta.divisi'
            )
            ->orderByDesc('izin.id')
            ->paginate(15);

        return view(
            'admin.izin.index',
            compact('izin')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE STATUS IZIN
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        $id
    ) {

        /*
        |--------------------------------------------------------------------------
        | VALIDASI STATUS
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'status' =>
                'required|in:Disetujui,Ditolak',
        ]);


        /*
        |--------------------------------------------------------------------------
        | CEK DATA IZIN
        |--------------------------------------------------------------------------
        */

        $data = DB::table('izin')
            ->where('id', $id)
            ->first();

        if (!$data) {

            return back()
                ->with(
                    'error',
                    'Data pengajuan izin tidak ditemukan.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE STATUS
        |--------------------------------------------------------------------------
        */

        DB::table('izin')
            ->where('id', $id)
            ->update([

                'status' =>
                    $request->status,

                'updated_at' =>
                    now(),
            ]);


        /*
        |--------------------------------------------------------------------------
        | PESAN
        |--------------------------------------------------------------------------
        */

        $message =
            $request->status === 'Disetujui'
                ? 'Pengajuan izin berhasil disetujui.'
                : 'Pengajuan izin berhasil ditolak.';


        return back()
            ->with(
                'success',
                $message
            );
    }
}