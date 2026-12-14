<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FaceRegistrationController extends Controller
{
    /**
     * Halaman pendaftaran wajah peserta
     */
    public function create($pesertaId)
    {
        $peserta = DB::table('peserta')
            ->join('users', 'peserta.user_id', '=', 'users.id')
            ->select(
                'peserta.id',
                'peserta.nim',
                'peserta.universitas',
                'peserta.divisi',
                'users.name',
                'users.email'
            )
            ->where('peserta.id', $pesertaId)
            ->first();

        abort_if(!$peserta, 404);

        return view(
            'admin.peserta.face-register',
            compact('peserta')
        );
    }


    /**
     * Simpan face embedding
     */
    public function store(Request $request, $pesertaId)
    {
        $peserta = DB::table('peserta')
            ->where('id', $pesertaId)
            ->first();

        abort_if(!$peserta, 404);

        $request->validate([
            'face_embedding' => 'required|string',
        ], [
            'face_embedding.required' =>
                'Data wajah belum berhasil dideteksi.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Validasi embedding
        |--------------------------------------------------------------------------
        */

        $embedding = json_decode(
            $request->face_embedding,
            true
        );

        if (!is_array($embedding) || count($embedding) === 0) {
            return back()
                ->with('error', 'Data wajah tidak valid.');
        }


        /*
        |--------------------------------------------------------------------------
        | Simpan / update wajah
        |--------------------------------------------------------------------------
        */

        DB::table('face_registrations')->updateOrInsert(
            [
                'peserta_id' => $pesertaId,
            ],
            [
                'face_embedding' => json_encode($embedding),
                'is_active' => 1,
                'registered_at' => now(),
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );


        return redirect()
            ->route('admin.peserta.index')
            ->with(
                'success',
                'Wajah peserta berhasil didaftarkan.'
            );
    }
}