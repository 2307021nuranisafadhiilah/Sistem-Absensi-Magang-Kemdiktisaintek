<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Izin;
use App\Models\Peserta;

class IzinController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR PENGAJUAN IZIN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $user = Auth::user();

        // Ambil data peserta berdasarkan user yang sedang login
        $peserta = Peserta::where('user_id', $user->id)->first();

        if (!$peserta) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Data peserta tidak ditemukan.');
        }

        // Ambil semua pengajuan izin milik peserta
        $izin = Izin::where('peserta_id', $peserta->id)
            ->orderByDesc('id')
            ->paginate(10);

        return view(
            'peserta.izin.index',
            compact('user', 'peserta', 'izin')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | FORM PENGAJUAN IZIN
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $user = Auth::user();

        $peserta = Peserta::where('user_id', $user->id)->first();

        if (!$peserta) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Data peserta tidak ditemukan.');
        }

        return view(
            'peserta.izin.create',
            compact('user', 'peserta')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN PENGAJUAN IZIN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'jenis_izin' => 'required|in:Sakit,Izin,Cuti,Lainnya',

            'tanggal_mulai' => 'required|date',

            'tanggal_selesai' =>
                'required|date|after_or_equal:tanggal_mulai',

            'alasan' =>
                'required|string|max:1000',

            'file_lampiran' =>
                'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',

        ], [

            'jenis_izin.required' =>
                'Jenis izin wajib dipilih.',

            'jenis_izin.in' =>
                'Jenis izin tidak valid.',

            'tanggal_mulai.required' =>
                'Tanggal mulai wajib diisi.',

            'tanggal_mulai.date' =>
                'Format tanggal mulai tidak valid.',

            'tanggal_selesai.required' =>
                'Tanggal selesai wajib diisi.',

            'tanggal_selesai.date' =>
                'Format tanggal selesai tidak valid.',

            'tanggal_selesai.after_or_equal' =>
                'Tanggal selesai tidak boleh sebelum tanggal mulai.',

            'alasan.required' =>
                'Alasan wajib diisi.',

            'alasan.max' =>
                'Alasan maksimal 1000 karakter.',

            'file_lampiran.file' =>
                'Lampiran harus berupa file.',

            'file_lampiran.mimes' =>
                'Lampiran harus berupa JPG, JPEG, PNG, atau PDF.',

            'file_lampiran.max' =>
                'Ukuran lampiran maksimal 2 MB.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | AMBIL USER YANG LOGIN
        |--------------------------------------------------------------------------
        */

        $user = Auth::user();


        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA PESERTA
        |--------------------------------------------------------------------------
        */

        $peserta = Peserta::where('user_id', $user->id)->first();

        if (!$peserta) {
            return back()
                ->withInput()
                ->with('error', 'Data peserta tidak ditemukan.');
        }


        /*
        |--------------------------------------------------------------------------
        | UPLOAD FILE LAMPIRAN
        |--------------------------------------------------------------------------
        */

        $fileLampiran = null;

        if ($request->hasFile('file_lampiran')) {

            $fileLampiran = $request
                ->file('file_lampiran')
                ->store('lampiran-izin', 'public');
        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN DATA IZIN
        |--------------------------------------------------------------------------
        */

        Izin::create([

            'peserta_id' =>
                $peserta->id,

            'jenis_izin' =>
                $request->jenis_izin,

            'tanggal_mulai' =>
                $request->tanggal_mulai,

            'tanggal_selesai' =>
                $request->tanggal_selesai,

            'alasan' =>
                $request->alasan,

            'file_lampiran' =>
                $fileLampiran,

            /*
            | Status awal sesuai ENUM database
            */
            'status' =>
                'Diajukan',
        ]);


        /*
        |--------------------------------------------------------------------------
        | KEMBALI KE RIWAYAT IZIN
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('peserta.izin.index')
            ->with(
                'success',
                'Pengajuan izin berhasil dikirim dan sedang menunggu persetujuan admin.'
            );
    }
}