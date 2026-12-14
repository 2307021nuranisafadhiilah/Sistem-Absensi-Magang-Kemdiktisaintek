<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RiwayatAbsensiController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA PESERTA BERDASARKAN USER YANG LOGIN
        |--------------------------------------------------------------------------
        */

        $peserta = DB::table('peserta')
            ->where('user_id', $user->id)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | JIKA DATA PESERTA TIDAK DITEMUKAN
        |--------------------------------------------------------------------------
        */

        if (!$peserta) {
            return back()->with(
                'error',
                'Data peserta Anda belum ditemukan.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL RIWAYAT ABSENSI
        |--------------------------------------------------------------------------
        |
        | PENTING:
        | absensi.peserta_id = peserta.id
        | BUKAN users.id
        |
        */

        $riwayat = DB::table('absensi')
            ->where('peserta_id', $peserta->id)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(10);

        /*
        |--------------------------------------------------------------------------
        | KIRIM KE VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'peserta.absensi.riwayat',
            compact(
                'user',
                'peserta',
                'riwayat'
            )
        );
    }
}