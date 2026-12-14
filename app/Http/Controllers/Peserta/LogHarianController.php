<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\LogHarian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LogHarianController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR LOG HARIAN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | Ambil data peserta berdasarkan user yang sedang login
        |--------------------------------------------------------------------------
        */

        $peserta = DB::table('peserta')
            ->where('user_id', $user->id)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | Jika data peserta tidak ditemukan
        |--------------------------------------------------------------------------
        */

        if (!$peserta) {
            return redirect()
                ->route('dashboard')
                ->with(
                    'error',
                    'Data peserta tidak ditemukan.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Ambil log harian milik peserta
        |--------------------------------------------------------------------------
        */

        $logs = LogHarian::where(
                'peserta_id',
                $peserta->id
            )
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(10);

        return view(
            'peserta.log.index',
            compact(
                'user',
                'peserta',
                'logs'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH LOG HARIAN
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | Ambil data peserta
        |--------------------------------------------------------------------------
        */

        $peserta = DB::table('peserta')
            ->where('user_id', $user->id)
            ->first();

        if (!$peserta) {
            return redirect()
                ->route('dashboard')
                ->with(
                    'error',
                    'Data peserta tidak ditemukan.'
                );
        }

        return view(
            'peserta.log.create',
            compact(
                'user',
                'peserta'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN LOG HARIAN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | Validasi
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'tanggal' => [
                'required',
                'date'
            ],

            'jam_mulai' => [
                'nullable',
                'date_format:H:i'
            ],

            'jam_selesai' => [
                'nullable',
                'date_format:H:i',
                'after_or_equal:jam_mulai'
            ],

            'kegiatan' => [
                'required',
                'string'
            ],

            'hasil_pekerjaan' => [
                'nullable',
                'string'
            ],

            'kendala' => [
                'nullable',
                'string'
            ],

            'lampiran' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf,doc,docx',
                'max:2048'
            ],
        ], [

            'tanggal.required' =>
                'Tanggal wajib diisi.',

            'jam_mulai.date_format' =>
                'Format jam mulai tidak valid.',

            'jam_selesai.date_format' =>
                'Format jam selesai tidak valid.',

            'jam_selesai.after_or_equal' =>
                'Jam selesai tidak boleh sebelum jam mulai.',

            'kegiatan.required' =>
                'Kegiatan wajib diisi.',

            'lampiran.mimes' =>
                'Lampiran harus berupa JPG, JPEG, PNG, PDF, DOC, atau DOCX.',

            'lampiran.max' =>
                'Ukuran lampiran maksimal 2 MB.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Ambil data peserta
        |--------------------------------------------------------------------------
        */

        $peserta = DB::table('peserta')
            ->where('user_id', $user->id)
            ->first();

        if (!$peserta) {
            return redirect()
                ->route('dashboard')
                ->with(
                    'error',
                    'Data peserta tidak ditemukan.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Upload lampiran
        |--------------------------------------------------------------------------
        */

        $lampiran = null;

        if ($request->hasFile('lampiran')) {

            $file = $request->file('lampiran');

            $lampiran = $file->store(
                'log-harian',
                'public'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Simpan log harian
        |--------------------------------------------------------------------------
        */

        LogHarian::create([
            'peserta_id' =>
                $peserta->id,

            'tanggal' =>
                $request->tanggal,

            'jam_mulai' =>
                $request->jam_mulai,

            'jam_selesai' =>
                $request->jam_selesai,

            'kegiatan' =>
                $request->kegiatan,

            'hasil_pekerjaan' =>
                $request->hasil_pekerjaan,

            'kendala' =>
                $request->kendala,

            'lampiran' =>
                $lampiran,
        ]);


        /*
        |--------------------------------------------------------------------------
        | Kembali ke halaman log
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('peserta.log.index')
            ->with(
                'success',
                'Log harian berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DOWNLOAD LOG HARIAN KE EXCEL
    |--------------------------------------------------------------------------
    */

    public function excel()
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | Ambil data peserta
        |--------------------------------------------------------------------------
        */

        $peserta = DB::table('peserta')
            ->where('user_id', $user->id)
            ->first();

        if (!$peserta) {
            return redirect()
                ->route('dashboard')
                ->with(
                    'error',
                    'Data peserta tidak ditemukan.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Ambil semua log peserta
        |--------------------------------------------------------------------------
        */

        $logs = LogHarian::where(
                'peserta_id',
                $peserta->id
            )
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Buat Spreadsheet
        |--------------------------------------------------------------------------
        */

        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Log Harian');


        /*
        |--------------------------------------------------------------------------
        | Judul
        |--------------------------------------------------------------------------
        */

        $sheet->setCellValue(
            'A1',
            'LAPORAN LOG HARIAN PESERTA MAGANG'
        );

        $sheet->mergeCells('A1:H1');


        /*
        |--------------------------------------------------------------------------
        | Informasi Peserta
        |--------------------------------------------------------------------------
        */

        $sheet->setCellValue(
            'A2',
            'Nama Peserta'
        );

        $sheet->setCellValue(
            'B2',
            $user->nama
        );

        $sheet->mergeCells('B2:H2');


        $sheet->setCellValue(
            'A3',
            'Email'
        );

        $sheet->setCellValue(
            'B3',
            $user->email
        );

        $sheet->mergeCells('B3:H3');


        /*
        |--------------------------------------------------------------------------
        | Header tabel
        |--------------------------------------------------------------------------
        */

        $sheet->setCellValue('A5', 'No');
        $sheet->setCellValue('B5', 'Tanggal');
        $sheet->setCellValue('C5', 'Jam Mulai');
        $sheet->setCellValue('D5', 'Jam Selesai');
        $sheet->setCellValue('E5', 'Kegiatan');
        $sheet->setCellValue('F5', 'Hasil Pekerjaan');
        $sheet->setCellValue('G5', 'Kendala');
        $sheet->setCellValue('H5', 'Lampiran');


        /*
        |--------------------------------------------------------------------------
        | Isi data
        |--------------------------------------------------------------------------
        */

        $row = 6;

        foreach ($logs as $index => $log) {

            $sheet->setCellValue(
                'A' . $row,
                $index + 1
            );

            $sheet->setCellValue(
                'B' . $row,
                $log->tanggal
            );

            $sheet->setCellValue(
                'C' . $row,
                $log->jam_mulai ?? '-'
            );

            $sheet->setCellValue(
                'D' . $row,
                $log->jam_selesai ?? '-'
            );

            $sheet->setCellValue(
                'E' . $row,
                $log->kegiatan
            );

            $sheet->setCellValue(
                'F' . $row,
                $log->hasil_pekerjaan ?? '-'
            );

            $sheet->setCellValue(
                'G' . $row,
                $log->kendala ?? '-'
            );

            $sheet->setCellValue(
                'H' . $row,
                $log->lampiran ?? '-'
            );

            $row++;
        }


        /*
        |--------------------------------------------------------------------------
        | Styling
        |--------------------------------------------------------------------------
        */

        $headerStyle = [
            'font' => [
                'bold' => true,
            ],

            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center',
            ],
        ];

        $sheet
            ->getStyle('A5:H5')
            ->applyFromArray($headerStyle);


        $sheet
            ->getStyle('A1:H1')
            ->getFont()
            ->setBold(true);

        $sheet
            ->getStyle('A1:H1')
            ->getAlignment()
            ->setHorizontal('center');


        /*
        |--------------------------------------------------------------------------
        | Lebar kolom otomatis
        |--------------------------------------------------------------------------
        */

        foreach (range('A', 'H') as $column) {

            $sheet
                ->getColumnDimension($column)
                ->setAutoSize(true);
        }


        /*
        |--------------------------------------------------------------------------
        | Wrap text
        |--------------------------------------------------------------------------
        */

        if ($row > 6) {

            $sheet
                ->getStyle('E6:G' . ($row - 1))
                ->getAlignment()
                ->setWrapText(true);
        }


        /*
        |--------------------------------------------------------------------------
        | Nama file
        |--------------------------------------------------------------------------
        */

        $namaFile = 'Log_Harian_' .
            preg_replace(
                '/[^A-Za-z0-9_-]/',
                '_',
                $user->nama
            ) .
            '_' .
            date('Y-m-d_H-i-s') .
            '.xlsx';


        /*
        |--------------------------------------------------------------------------
        | Download
        |--------------------------------------------------------------------------
        */

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(
            function () use ($writer) {
                $writer->save('php://output');
            },
            $namaFile,
            [
                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]
        );
    }
}