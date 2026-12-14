<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\LogHarianExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LogHarianController extends Controller
{
    /**
     * ==========================================================
     * DAFTAR LOG HARIAN PESERTA
     * ==========================================================
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | DAFTAR PESERTA UNTUK FILTER
        |--------------------------------------------------------------------------
        */

        $peserta = DB::table('peserta')
            ->join(
                'users',
                'peserta.user_id',
                '=',
                'users.id'
            )
            ->where('users.role', 'peserta')
            ->select(
                'peserta.id',
                'peserta.nim',
                'users.name'
            )
            ->orderBy('users.name', 'asc')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | QUERY LOG HARIAN
        |--------------------------------------------------------------------------
        */

        $query = DB::table('log_harian')
            ->join(
                'peserta',
                'log_harian.peserta_id',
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
                'log_harian.*',
                'peserta.id as peserta_id',
                'peserta.nim',
                'users.name as nama_peserta',
                'users.email'
            );


        /*
        |--------------------------------------------------------------------------
        | FILTER PESERTA
        |--------------------------------------------------------------------------
        */

        if ($request->filled('peserta_id')) {

            $query->where(
                'log_harian.peserta_id',
                $request->peserta_id
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FILTER TANGGAL
        |--------------------------------------------------------------------------
        */

        if ($request->filled('tanggal')) {

            $query->whereDay(
                'log_harian.tanggal',
                $request->tanggal
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FILTER BULAN
        |--------------------------------------------------------------------------
        */

        if ($request->filled('bulan')) {

            $query->whereMonth(
                'log_harian.tanggal',
                $request->bulan
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FILTER TAHUN
        |--------------------------------------------------------------------------
        */

        if ($request->filled('tahun')) {

            $query->whereYear(
                'log_harian.tanggal',
                $request->tahun
            );
        }


        /*
        |--------------------------------------------------------------------------
        | URUTKAN DATA
        |--------------------------------------------------------------------------
        */

        $logs = $query
            ->orderBy(
                'log_harian.tanggal',
                'desc'
            )
            ->orderBy(
                'log_harian.id',
                'desc'
            )
            ->paginate(10)
            ->withQueryString();


        /*
        |--------------------------------------------------------------------------
        | KIRIM DATA KE VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.log.index',
            compact(
                'user',
                'peserta',
                'logs'
            )
        );
    }


    /**
     * ==========================================================
     * DETAIL LOG HARIAN
     * ==========================================================
     */
    public function show($id)
    {
        $log = DB::table('log_harian')
            ->join(
                'peserta',
                'log_harian.peserta_id',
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
                'log_harian.*',
                'peserta.id as peserta_id',
                'peserta.nim',
                'users.name as nama_peserta',
                'users.email'
            )
            ->where(
                'log_harian.id',
                $id
            )
            ->first();

        abort_if(
            !$log,
            404
        );

        return view(
            'admin.log.show',
            compact('log')
        );
    }


    /**
     * ==========================================================
     * EXPORT LOG HARIAN KE EXCEL
     * ==========================================================
     */
    public function export(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | AMBIL SEMUA FILTER DARI URL
        |--------------------------------------------------------------------------
        */

        $pesertaId = $request->input('peserta_id');
        $tanggal   = $request->input('tanggal');
        $bulan     = $request->input('bulan');
        $tahun     = $request->input('tahun');


        /*
        |--------------------------------------------------------------------------
        | KIRIM SEMUA FILTER KE EXPORT
        |--------------------------------------------------------------------------
        */

        return (new LogHarianExport(
            $pesertaId,
            $tanggal,
            $bulan,
            $tahun
        ))->download();
    }
}
