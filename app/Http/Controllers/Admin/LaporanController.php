<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    /**
     * ==========================================================
     * LAPORAN ABSENSI
     * ==========================================================
     */
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | QUERY DATA ABSENSI
        |--------------------------------------------------------------------------
        |
        | Relasi yang benar:
        |
        | absensi.peserta_id
        |        ↓
        | peserta.id
        |        ↓
        | peserta.user_id
        |        ↓
        | users.id
        |
        */

        $query = DB::table('absensi')
            ->join(
                'peserta',
                'absensi.peserta_id',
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
                'absensi.id',
                'users.name as name',
                'absensi.tanggal',
                'absensi.check_in',
                'absensi.check_out',
                'absensi.status',
                'absensi.keterangan'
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
        |
        | LOWER() digunakan supaya filter tetap cocok apabila
        | database menyimpan status sebagai:
        |
        | hadir
        | HADIR
        | Hadir
        |
        */

        if ($request->filled('status')) {
            $query->whereRaw(
                'LOWER(absensi.status) = ?',
                [strtolower($request->status)]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA
        |--------------------------------------------------------------------------
        */

        $laporan = $query
            ->orderByDesc('absensi.tanggal')
            ->orderByDesc('absensi.check_in')
            ->get();

        return view(
            'admin.laporan.index',
            compact('laporan')
        );
    }


    /**
     * ==========================================================
     * DOWNLOAD LAPORAN CSV / EXCEL
     * ==========================================================
     */
    public function excel(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | QUERY YANG SAMA DENGAN HALAMAN LAPORAN
        |--------------------------------------------------------------------------
        */

        $query = DB::table('absensi')
            ->join(
                'peserta',
                'absensi.peserta_id',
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
                'absensi.id',
                'users.name as name',
                'absensi.tanggal',
                'absensi.check_in',
                'absensi.check_out',
                'absensi.status',
                'absensi.keterangan'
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
            $query->whereRaw(
                'LOWER(absensi.status) = ?',
                [strtolower($request->status)]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA
        |--------------------------------------------------------------------------
        */

        $laporan = $query
            ->orderByDesc('absensi.tanggal')
            ->orderByDesc('absensi.check_in')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | NAMA FILE
        |--------------------------------------------------------------------------
        */

        $filename = 'laporan-absensi-' . date('Y-m-d') . '.csv';

        /*
        |--------------------------------------------------------------------------
        | HEADER RESPONSE
        |--------------------------------------------------------------------------
        */

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        /*
        |--------------------------------------------------------------------------
        | BUAT FILE CSV
        |--------------------------------------------------------------------------
        */

        $callback = function () use ($laporan) {

            $file = fopen('php://output', 'w');

            /*
            | BOM UTF-8
            | Agar tulisan Indonesia terbaca dengan baik di Excel.
            */
            fprintf(
                $file,
                chr(0xEF) . chr(0xBB) . chr(0xBF)
            );

            /*
            |--------------------------------------------------------------------------
            | HEADER
            |--------------------------------------------------------------------------
            */

            fputcsv($file, [
                'No',
                'Nama Peserta',
                'Tanggal',
                'Check In',
                'Check Out',
                'Status'
            ]);

            /*
            |--------------------------------------------------------------------------
            | DATA
            |--------------------------------------------------------------------------
            */

            $no = 1;

            foreach ($laporan as $data) {

                fputcsv($file, [
                    $no++,
                    $data->name ?? '-',
                    $data->tanggal ?? '-',
                    $data->check_in ?? '-',
                    $data->check_out ?? '-',
                    strtoupper($data->status ?? '-')
                ]);
            }

            fclose($file);
        };

        return response()->stream(
            $callback,
            200,
            $headers
        );
    }
}