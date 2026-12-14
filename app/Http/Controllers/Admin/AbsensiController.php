<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    /**
     * ============================================================
     * DAFTAR ABSENSI
     * ============================================================
     */
    public function index(Request $request)
    {
        $query = DB::table('absensi')
            ->join('peserta', 'absensi.peserta_id', '=', 'peserta.id')
            ->join('users', 'peserta.user_id', '=', 'users.id')
            ->select(
                'absensi.*',
                'users.name',
                'users.email',
                'peserta.nim',
                'peserta.universitas',
                'peserta.divisi'
            );

        /*
        |--------------------------------------------------------------------------
        | FILTER TANGGAL
        |--------------------------------------------------------------------------
        */

        if ($request->filled('tanggal')) {
            $query->whereDate(
                'absensi.tanggal',
                $request->tanggal
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER STATUS
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {
            $query->where(
                'absensi.status',
                $request->status
            );
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA
        |--------------------------------------------------------------------------
        */

        $absensi = $query
            ->orderByDesc('absensi.tanggal')
            ->orderByDesc('absensi.id')
            ->paginate(15)
            ->withQueryString();

        return view(
            'admin.absensi.index',
            compact('absensi')
        );
    }


    /**
     * ============================================================
     * DETAIL ABSENSI
     * ============================================================
     */
    public function show($id)
    {
        $absensi = DB::table('absensi')
            ->join('peserta', 'absensi.peserta_id', '=', 'peserta.id')
            ->join('users', 'peserta.user_id', '=', 'users.id')
            ->select(
                'absensi.*',
                'users.name',
                'users.email',
                'peserta.nim',
                'peserta.universitas',
                'peserta.divisi',
                'peserta.periode_mulai',
                'peserta.periode_selesai'
            )
            ->where('absensi.id', $id)
            ->first();

        abort_if(!$absensi, 404);

        return view(
            'admin.absensi.show',
            compact('absensi')
        );
    }
}