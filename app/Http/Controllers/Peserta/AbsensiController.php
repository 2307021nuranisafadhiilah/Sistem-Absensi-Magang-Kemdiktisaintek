<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | POLYGON AREA ABSENSI
    |--------------------------------------------------------------------------
    */

    private const ATTENDANCE_POLYGON = [
        [-6.223981062714582, 106.8038110893361],
        [-6.223738428916223, 106.8036177774685],
        [-6.225449688382795, 106.8013741675666],
        [-6.226204685866151, 106.8019942632340],
        [-6.225655192216288, 106.8026832310990],
        [-6.225176337961875, 106.8022743578574],
    ];

    /*
    |--------------------------------------------------------------------------
    | JAM ABSENSI
    |--------------------------------------------------------------------------
    */

    private const START_TIME = '08:00:00';
    private const END_TIME   = '16:00:00';

    /*
    |--------------------------------------------------------------------------
    | THRESHOLD FACE MATCH
    |--------------------------------------------------------------------------
    |
    | Semakin kecil distance = semakin mirip.
    |
    | 0.50 digunakan sebagai nilai awal.
    |
    */

    private const FACE_MATCH_THRESHOLD = 0.50;

    /*
    |--------------------------------------------------------------------------
    | TIMEZONE
    |--------------------------------------------------------------------------
    */

    private const TIMEZONE = 'Asia/Jakarta';


    /*
    |--------------------------------------------------------------------------
    | HALAMAN ABSENSI
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | CARI DATA PESERTA
        |--------------------------------------------------------------------------
        */

        $peserta = DB::table('peserta')
            ->where('user_id', $user->id)
            ->first();

        abort_if(!$peserta, 404);

        /*
        |--------------------------------------------------------------------------
        | TANGGAL HARI INI
        |--------------------------------------------------------------------------
        */

        $today = Carbon::now(self::TIMEZONE)->toDateString();

        /*
        |--------------------------------------------------------------------------
        | CARI ABSENSI HARI INI
        |--------------------------------------------------------------------------
        |
        | PENTING:
        | absensi.peserta_id menggunakan peserta.id
        |
        */

        $absensiHariIni = DB::table('absensi')
            ->where('peserta_id', $peserta->id)
            ->where('tanggal', $today)
            ->first();

        return view(
            'peserta.absensi.index',
            compact(
                'user',
                'peserta',
                'absensiHariIni'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CHECK IN
    |--------------------------------------------------------------------------
    */

    public function checkIn(Request $request)
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | CARI DATA PESERTA
        |--------------------------------------------------------------------------
        */

        $peserta = DB::table('peserta')
            ->where('user_id', $user->id)
            ->first();

        if (!$peserta) {

            return back()->with(
                'error',
                'Data peserta tidak ditemukan.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | WAKTU SEKARANG
        |--------------------------------------------------------------------------
        */

        $now = Carbon::now(self::TIMEZONE);

        $today = $now->toDateString();


        /*
        |--------------------------------------------------------------------------
        | CEK ABSENSI HARI INI
        |--------------------------------------------------------------------------
        |
        | PENTING:
        | Gunakan peserta.id, bukan user.id
        |
        */

        $existingAttendance = DB::table('absensi')
            ->where('peserta_id', $peserta->id)
            ->where('tanggal', $today)
            ->first();

        if ($existingAttendance) {

            return back()->with(
                'error',
                'Anda sudah melakukan check-in hari ini.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | CEK JAM ABSENSI
        |--------------------------------------------------------------------------
        */

        if ($now->format('H:i:s') > self::END_TIME) {

            return back()->with(
                'error',
                'Check-in sudah ditutup karena telah melewati pukul 16:00.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDASI REQUEST
        |--------------------------------------------------------------------------
        */

        $request->validate([

            'check_in_lat' => [
                'required',
                'numeric',
                'between:-90,90'
            ],

            'check_in_lng' => [
                'required',
                'numeric',
                'between:-180,180'
            ],

            'foto_checkin' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120'
            ],

            'face_embedding' => [
                'required',
                'string'
            ],

        ], [

            'check_in_lat.required' =>
                'Lokasi GPS belum tersedia.',

            'check_in_lng.required' =>
                'Lokasi GPS belum tersedia.',

            'foto_checkin.required' =>
                'Foto check-in belum tersedia.',

            'foto_checkin.image' =>
                'File check-in harus berupa gambar.',

            'face_embedding.required' =>
                'Data wajah belum tersedia.',

        ]);


        /*
        |--------------------------------------------------------------------------
        | AMBIL KOORDINAT
        |--------------------------------------------------------------------------
        */

        $latitude = (float) $request->check_in_lat;

        $longitude = (float) $request->check_in_lng;


        /*
        |--------------------------------------------------------------------------
        | CEK POLYGON SERVER
        |--------------------------------------------------------------------------
        */

        $insidePolygon = $this->isPointInsidePolygon(
            $latitude,
            $longitude,
            self::ATTENDANCE_POLYGON
        );

        if (!$insidePolygon) {

            return back()->with(
                'error',
                'Lokasi Anda berada di luar area absensi Kemdiktisaintek. Check-in tidak dapat dilakukan.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | VERIFIKASI WAJAH
        |--------------------------------------------------------------------------
        */

        $faceVerification = $this->verifyFace(
            $peserta->id,
            $request->face_embedding
        );

        if (!$faceVerification['success']) {

            return back()->with(
                'error',
                $faceVerification['message']
            );
        }


        /*
        |--------------------------------------------------------------------------
        | TENTUKAN STATUS
        |--------------------------------------------------------------------------
        */

        $status = 'Hadir';

        if ($now->format('H:i:s') > self::START_TIME) {

            $status = 'Terlambat';
        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN FOTO CHECK-IN
        |--------------------------------------------------------------------------
        */

        $fotoPath = null;

        if ($request->hasFile('foto_checkin')) {

            $fotoPath =
                $request
                    ->file('foto_checkin')
                    ->store(
                        'absensi/checkin',
                        'public'
                    );
        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN DATA ABSENSI
        |--------------------------------------------------------------------------
        |
        | PENTING:
        | absensi.peserta_id = peserta.id
        |
        */

        DB::table('absensi')->insert([

            'peserta_id' =>
                $peserta->id,

            'tanggal' =>
                $today,

            'check_in' =>
                $now->format('H:i:s'),

            'check_in_lat' =>
                $latitude,

            'check_in_lng' =>
                $longitude,

            'foto_checkin' =>
                $fotoPath,

            'metode' =>
                'WFO',

            'status' =>
                $status,

            'keterangan' =>
                'Check-in berhasil dengan verifikasi wajah.',

            'created_at' =>
                now(),

            'updated_at' =>
                now(),

        ]);


        /*
        |--------------------------------------------------------------------------
        | BERHASIL
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('peserta.absensi.index')
            ->with(
                'success',
                'Check-in berhasil. Wajah terverifikasi dan lokasi berada di dalam area absensi.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | CHECK OUT
    |--------------------------------------------------------------------------
    */

    public function checkOut(Request $request)
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | CARI DATA PESERTA
        |--------------------------------------------------------------------------
        */

        $peserta = DB::table('peserta')
            ->where('user_id', $user->id)
            ->first();

        if (!$peserta) {

            return back()->with(
                'error',
                'Data peserta tidak ditemukan.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | WAKTU SEKARANG
        |--------------------------------------------------------------------------
        */

        $now = Carbon::now(self::TIMEZONE);

        $today = $now->toDateString();


        /*
        |--------------------------------------------------------------------------
        | CARI ABSENSI HARI INI
        |--------------------------------------------------------------------------
        |
        | PENTING:
        | Gunakan peserta.id
        |
        */

        $absensi = DB::table('absensi')
            ->where('peserta_id', $peserta->id)
            ->where('tanggal', $today)
            ->first();

        if (!$absensi) {

            return back()->with(
                'error',
                'Anda belum melakukan check-in hari ini.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | CEK CHECK OUT
        |--------------------------------------------------------------------------
        */

        if ($absensi->check_out) {

            return back()->with(
                'error',
                'Anda sudah melakukan check-out hari ini.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDASI REQUEST
        |--------------------------------------------------------------------------
        */

        $request->validate([

            'check_out_lat' => [
                'required',
                'numeric',
                'between:-90,90'
            ],

            'check_out_lng' => [
                'required',
                'numeric',
                'between:-180,180'
            ],

            'foto_checkout' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120'
            ],

            'face_embedding' => [
                'required',
                'string'
            ],

        ], [

            'check_out_lat.required' =>
                'Lokasi GPS belum tersedia.',

            'check_out_lng.required' =>
                'Lokasi GPS belum tersedia.',

            'foto_checkout.required' =>
                'Foto check-out belum tersedia.',

            'face_embedding.required' =>
                'Data wajah belum tersedia.',

        ]);


        /*
        |--------------------------------------------------------------------------
        | AMBIL KOORDINAT
        |--------------------------------------------------------------------------
        */

        $latitude = (float) $request->check_out_lat;

        $longitude = (float) $request->check_out_lng;


        /*
        |--------------------------------------------------------------------------
        | CEK POLYGON SERVER
        |--------------------------------------------------------------------------
        */

        $insidePolygon = $this->isPointInsidePolygon(
            $latitude,
            $longitude,
            self::ATTENDANCE_POLYGON
        );

        if (!$insidePolygon) {

            return back()->with(
                'error',
                'Lokasi Anda berada di luar area absensi Kemdiktisaintek. Check-out tidak dapat dilakukan.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | VERIFIKASI WAJAH
        |--------------------------------------------------------------------------
        */

        $faceVerification = $this->verifyFace(
            $peserta->id,
            $request->face_embedding
        );

        if (!$faceVerification['success']) {

            return back()->with(
                'error',
                $faceVerification['message']
            );
        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN FOTO CHECK-OUT
        |--------------------------------------------------------------------------
        */

        $fotoPath = null;

        if ($request->hasFile('foto_checkout')) {

            $fotoPath =
                $request
                    ->file('foto_checkout')
                    ->store(
                        'absensi/checkout',
                        'public'
                    );
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE ABSENSI
        |--------------------------------------------------------------------------
        */

        DB::table('absensi')
            ->where('id', $absensi->id)
            ->update([

                'check_out' =>
                    $now->format('H:i:s'),

                'check_out_lat' =>
                    $latitude,

                'check_out_lng' =>
                    $longitude,

                'foto_checkout' =>
                    $fotoPath,

                'keterangan' =>
                    'Check-out berhasil dengan verifikasi wajah.',

                'updated_at' =>
                    now(),

            ]);


        /*
        |--------------------------------------------------------------------------
        | BERHASIL
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('peserta.absensi.index')
            ->with(
                'success',
                'Check-out berhasil. Wajah terverifikasi dan lokasi berada di dalam area absensi.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | VERIFIKASI FACE EMBEDDING
    |--------------------------------------------------------------------------
    */

    private function verifyFace(
        $pesertaId,
        $submittedEmbedding
    ) {

        /*
        |--------------------------------------------------------------------------
        | AMBIL WAJAH TERDAFTAR
        |--------------------------------------------------------------------------
        */

        $registration = DB::table('face_registrations')
            ->where('peserta_id', $pesertaId)
            ->where('is_active', 1)
            ->first();

        if (!$registration) {

            return [
                'success' => false,
                'message' =>
                    'Wajah Anda belum terdaftar. Silakan hubungi admin untuk melakukan pendaftaran wajah.'
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | DECODE EMBEDDING DARI REQUEST
        |--------------------------------------------------------------------------
        */

        $currentEmbedding =
            json_decode(
                $submittedEmbedding,
                true
            );

        if (
            !is_array($currentEmbedding) ||
            count($currentEmbedding) !== 128
        ) {

            return [
                'success' => false,
                'message' =>
                    'Data wajah tidak valid. Silakan coba kembali.'
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDASI NILAI EMBEDDING
        |--------------------------------------------------------------------------
        */

        foreach ($currentEmbedding as $value) {

            if (
                !is_numeric($value) ||
                !is_finite((float) $value)
            ) {

                return [
                    'success' => false,
                    'message' =>
                        'Data wajah tidak valid. Silakan coba kembali.'
                ];
            }
        }


        /*
        |--------------------------------------------------------------------------
        | DECODE EMBEDDING TERDAFTAR
        |--------------------------------------------------------------------------
        */

        $registeredEmbedding =
            json_decode(
                $registration->face_embedding,
                true
            );

        if (
            !is_array($registeredEmbedding) ||
            count($registeredEmbedding) !== 128
        ) {

            return [
                'success' => false,
                'message' =>
                    'Data wajah terdaftar tidak valid. Silakan daftar ulang wajah melalui admin.'
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDASI NILAI EMBEDDING TERDAFTAR
        |--------------------------------------------------------------------------
        */

        foreach ($registeredEmbedding as $value) {

            if (
                !is_numeric($value) ||
                !is_finite((float) $value)
            ) {

                return [
                    'success' => false,
                    'message' =>
                        'Data wajah terdaftar tidak valid. Silakan daftar ulang wajah melalui admin.'
                ];
            }
        }


        /*
        |--------------------------------------------------------------------------
        | HITUNG EUCLIDEAN DISTANCE
        |--------------------------------------------------------------------------
        */

        $sum = 0;

        for (
            $i = 0;
            $i < 128;
            $i++
        ) {

            $current =
                (float) $currentEmbedding[$i];

            $registered =
                (float) $registeredEmbedding[$i];

            $difference =
                $current - $registered;

            $sum +=
                $difference * $difference;
        }


        $distance = sqrt($sum);


        /*
        |--------------------------------------------------------------------------
        | CEK THRESHOLD
        |--------------------------------------------------------------------------
        */

        if (
            $distance >
            self::FACE_MATCH_THRESHOLD
        ) {

            return [
                'success' => false,
                'message' =>
                    'Wajah tidak sesuai dengan wajah yang terdaftar. Absensi tidak dapat dilakukan.'
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | WAJAH COCOK
        |--------------------------------------------------------------------------
        */

        return [
            'success' => true,
            'distance' => $distance,
            'message' =>
                'Wajah berhasil diverifikasi.'
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | CEK TITIK DI DALAM POLYGON
    |--------------------------------------------------------------------------
    */

    private function isPointInsidePolygon(
        $latitude,
        $longitude,
        $polygon
    ) {

        $inside = false;

        $count =
            count($polygon);

        if ($count < 3) {

            return false;
        }


        for (
            $i = 0,
            $j = $count - 1;

            $i < $count;

            $j = $i++
        ) {

            $latI =
                $polygon[$i][0];

            $lngI =
                $polygon[$i][1];

            $latJ =
                $polygon[$j][0];

            $lngJ =
                $polygon[$j][1];


            $intersects =

                (
                    ($latI > $latitude) !==
                    ($latJ > $latitude)
                )

                &&

                (
                    $longitude <
                    (
                        (
                            $lngJ - $lngI
                        )
                        *
                        (
                            $latitude - $latI
                        )
                        /
                        (
                            $latJ - $latI
                        )
                    )
                    +
                    $lngI
                );


            if ($intersects) {

                $inside =
                    !$inside;
            }
        }


        return $inside;
    }
}