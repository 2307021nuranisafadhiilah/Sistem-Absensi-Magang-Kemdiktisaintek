<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // =====================================================
        // CEK LOGIN
        // =====================================================

        if (!$user) {
            return redirect()->route('login');
        }


        // =====================================================
        // DASHBOARD ADMIN
        // =====================================================

        if ($user->role === 'admin') {

            /*
            |--------------------------------------------------------------------------
            | TOTAL PESERTA
            |--------------------------------------------------------------------------
            */

            $totalPeserta = DB::table('users')
                ->where('role', 'peserta')
                ->count();


            /*
            |--------------------------------------------------------------------------
            | PESERTA YANG SUDAH ABSEN HARI INI
            |--------------------------------------------------------------------------
            */

            $hadirHariIni = DB::table('absensi')
                ->whereDate('tanggal', today())
                ->whereNotNull('check_in')
                ->count();


            /*
            |--------------------------------------------------------------------------
            | PENGAJUAN IZIN YANG MASIH MENUNGGU
            |--------------------------------------------------------------------------
            |
            | Status di database:
            | Diajukan
            | Disetujui
            | Ditolak
            |
            */

            $pengajuanIzin = DB::table('izin')
                ->where('status', 'Diajukan')
                ->count();


            /*
            |--------------------------------------------------------------------------
            | PERSENTASE KEHADIRAN
            |--------------------------------------------------------------------------
            */

            $persentaseHadir = $totalPeserta > 0
                ? round(($hadirHariIni / $totalPeserta) * 100)
                : 0;


            /*
            |--------------------------------------------------------------------------
            | TOTAL SELURUH DATA ABSENSI
            |--------------------------------------------------------------------------
            |
            | Digunakan untuk menampilkan informasi:
            | "Menampilkan 5 dari X data absensi"
            |
            */

            $totalAbsensi = DB::table('absensi')
                ->count();


            /*
            |--------------------------------------------------------------------------
            | ABSENSI TERBARU
            |--------------------------------------------------------------------------
            |
            | Dashboard hanya menampilkan 5 data terbaru.
            |
            | Relasi:
            |
            | absensi.peserta_id
            |       ↓
            | peserta.id
            |       ↓
            | peserta.user_id
            |       ↓
            | users.id
            |
            */

            $absensiTerbaru = DB::table('absensi')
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
                    'users.name',
                    'users.email',
                    'absensi.tanggal',
                    'absensi.check_in',
                    'absensi.check_out',
                    'absensi.status'
                )
                ->orderByDesc('absensi.id')
                ->limit(5)
                ->get();


            /*
            |--------------------------------------------------------------------------
            | DASHBOARD ADMIN
            |--------------------------------------------------------------------------
            */

            return view('dashboard', compact(
                'user',
                'totalPeserta',
                'hadirHariIni',
                'pengajuanIzin',
                'persentaseHadir',
                'totalAbsensi',
                'absensiTerbaru'
            ));
        }


        // =====================================================
        // DASHBOARD PESERTA
        // =====================================================


        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA PESERTA
        |--------------------------------------------------------------------------
        |
        | users.id TIDAK SAMA dengan peserta.id
        |
        | Relasi:
        |
        | users.id
        |    ↓
        | peserta.user_id
        |    ↓
        | peserta.id
        |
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

            return view('dashboard', [
                'user' => $user,

                'totalHadir' => 0,

                'totalIzin' => 0,

                'totalTidakHadir' => 0,

                'persentase' => 0,

                'aktivitasTerbaru' => collect(),
            ]);
        }


        // =====================================================
        // TOTAL HADIR
        // =====================================================

        /*
        |--------------------------------------------------------------------------
        | Hadir dan Terlambat sama-sama merupakan kehadiran
        |--------------------------------------------------------------------------
        */

        $totalHadir = DB::table('absensi')
            ->where('peserta_id', $peserta->id)
            ->whereIn('status', [
                'Hadir',
                'Terlambat'
            ])
            ->count();


        // =====================================================
        // TOTAL IZIN
        // =====================================================

        $totalIzin = DB::table('izin')
            ->where('peserta_id', $peserta->id)
            ->count();


        // =====================================================
        // TOTAL TIDAK HADIR
        // =====================================================

        $totalTidakHadir = DB::table('absensi')
            ->where('peserta_id', $peserta->id)
            ->whereIn('status', [
                'Tidak Hadir',
                'tidak hadir',
                'Alpha',
                'alpha'
            ])
            ->count();


        // =====================================================
        // TOTAL HARI
        // =====================================================

        $totalHari =
            $totalHadir +
            $totalIzin +
            $totalTidakHadir;


        // =====================================================
        // PERSENTASE KEHADIRAN
        // =====================================================

        $persentase = $totalHari > 0
            ? round(($totalHadir / $totalHari) * 100)
            : 0;


        // =====================================================
        // AKTIVITAS TERBARU
        // =====================================================

        $aktivitasTerbaru = DB::table('absensi')
            ->where('peserta_id', $peserta->id)
            ->select(
                'tanggal',
                'check_in',
                'check_out',
                'status'
            )
            ->orderByDesc('id')
            ->limit(5)
            ->get();


        // =====================================================
        // KIRIM DATA KE DASHBOARD
        // =====================================================

        return view('dashboard', compact(
            'user',
            'totalHadir',
            'totalIzin',
            'totalTidakHadir',
            'persentase',
            'aktivitasTerbaru'
        ));
    }
}