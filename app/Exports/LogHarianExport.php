<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class LogHarianExport
{
    protected $pesertaId;
    protected $tanggal;
    protected $bulan;
    protected $tahun;

    public function __construct(
        $pesertaId = null,
        $tanggal = null,
        $bulan = null,
        $tahun = null
    ) {
        $this->pesertaId = $pesertaId;
        $this->tanggal = $tanggal;
        $this->bulan = $bulan;
        $this->tahun = $tahun;
    }

    public function download()
    {
        /*
        |--------------------------------------------------------------------------
        | QUERY DATA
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
                'users.name as nama_peserta',
                'users.email',
                'peserta.nim',
                'log_harian.tanggal',
                'log_harian.jam_mulai',
                'log_harian.jam_selesai',
                'log_harian.kegiatan',
                'log_harian.hasil_pekerjaan',
                'log_harian.kendala',
                'log_harian.lampiran'
            );

        /*
        |--------------------------------------------------------------------------
        | FILTER PESERTA
        |--------------------------------------------------------------------------
        */

        if ($this->pesertaId !== null && $this->pesertaId !== '') {
            $query->where(
                'log_harian.peserta_id',
                $this->pesertaId
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER TANGGAL
        |--------------------------------------------------------------------------
        */

        if ($this->tanggal !== null && $this->tanggal !== '') {
            $query->whereDay(
                'log_harian.tanggal',
                $this->tanggal
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER BULAN
        |--------------------------------------------------------------------------
        */

        if ($this->bulan !== null && $this->bulan !== '') {
            $query->whereMonth(
                'log_harian.tanggal',
                $this->bulan
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER TAHUN
        |--------------------------------------------------------------------------
        */

        if ($this->tahun !== null && $this->tahun !== '') {
            $query->whereYear(
                'log_harian.tanggal',
                $this->tahun
            );
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA
        |--------------------------------------------------------------------------
        */

        $data = $query
            ->orderBy('log_harian.tanggal', 'desc')
            ->orderBy('log_harian.id', 'desc')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | BUAT SPREADSHEET
        |--------------------------------------------------------------------------
        */

        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Log Harian');

        /*
        |--------------------------------------------------------------------------
        | JUDUL
        |--------------------------------------------------------------------------
        */

        $sheet->setCellValue(
            'A1',
            'LAPORAN LOG HARIAN PESERTA MAGANG'
        );

        $sheet->mergeCells('A1:J1');

        $sheet->getStyle('A1:J1')
            ->getFont()
            ->setBold(true)
            ->setSize(14);

        $sheet->getStyle('A1:J1')
            ->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_CENTER
            )
            ->setVertical(
                Alignment::VERTICAL_CENTER
            );

        $sheet->getRowDimension(1)
            ->setRowHeight(25);

        /*
        |--------------------------------------------------------------------------
        | INFORMASI FILTER
        |--------------------------------------------------------------------------
        */

        $filterText = 'Filter: ';

        if ($this->pesertaId !== null && $this->pesertaId !== '') {

            $peserta = DB::table('peserta')
                ->join(
                    'users',
                    'peserta.user_id',
                    '=',
                    'users.id'
                )
                ->where(
                    'peserta.id',
                    $this->pesertaId
                )
                ->select('users.name')
                ->first();

            $filterText .=
                'Peserta = ' .
                ($peserta->name ?? '-');

        } else {

            $filterText .= 'Semua Peserta';
        }

        if ($this->tanggal !== null && $this->tanggal !== '') {

            $filterText .=
                ' | Tanggal = ' .
                $this->tanggal;
        }

        if ($this->bulan !== null && $this->bulan !== '') {

            $filterText .=
                ' | Bulan = ' .
                $this->bulan;
        }

        if ($this->tahun !== null && $this->tahun !== '') {

            $filterText .=
                ' | Tahun = ' .
                $this->tahun;
        }

        $sheet->setCellValue(
            'A2',
            $filterText
        );

        $sheet->mergeCells('A2:J2');

        /*
        |--------------------------------------------------------------------------
        | HEADER
        |--------------------------------------------------------------------------
        */

        $headers = [
            'Nama Peserta',
            'Email',
            'NIM',
            'Tanggal',
            'Jam Mulai',
            'Jam Selesai',
            'Kegiatan',
            'Hasil Pekerjaan',
            'Kendala',
            'Lampiran'
        ];

        $column = 'A';

        foreach ($headers as $header) {

            $sheet->setCellValue(
                $column . '4',
                $header
            );

            $column++;
        }

        /*
        |--------------------------------------------------------------------------
        | STYLE HEADER
        |--------------------------------------------------------------------------
        */

        $sheet->getStyle('A4:J4')
            ->getFont()
            ->setBold(true);

        $sheet->getStyle('A4:J4')
            ->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_CENTER
            )
            ->setVertical(
                Alignment::VERTICAL_CENTER
            )
            ->setWrapText(true);

        $sheet->getStyle('A4:J4')
            ->getFill()
            ->setFillType(
                Fill::FILL_SOLID
            );

        /*
        |--------------------------------------------------------------------------
        | DATA
        |--------------------------------------------------------------------------
        */

        $row = 5;

        foreach ($data as $item) {

            $sheet->setCellValue(
                'A' . $row,
                $item->nama_peserta ?? '-'
            );

            $sheet->setCellValue(
                'B' . $row,
                $item->email ?? '-'
            );

            $sheet->setCellValue(
                'C' . $row,
                $item->nim ?? '-'
            );

            $sheet->setCellValue(
                'D' . $row,
                $item->tanggal
                    ? date(
                        'd-m-Y',
                        strtotime($item->tanggal)
                    )
                    : '-'
            );

            $sheet->setCellValue(
                'E' . $row,
                $item->jam_mulai ?? '-'
            );

            $sheet->setCellValue(
                'F' . $row,
                $item->jam_selesai ?? '-'
            );

            $sheet->setCellValue(
                'G' . $row,
                $item->kegiatan ?? '-'
            );

            $sheet->setCellValue(
                'H' . $row,
                $item->hasil_pekerjaan ?? '-'
            );

            $sheet->setCellValue(
                'I' . $row,
                $item->kendala ?? '-'
            );

            $sheet->setCellValue(
                'J' . $row,
                $item->lampiran ?? '-'
            );

            $row++;
        }

        /*
        |--------------------------------------------------------------------------
        | LEBAR KOLOM
        |--------------------------------------------------------------------------
        */

        $widths = [
            'A' => 30,
            'B' => 30,
            'C' => 18,
            'D' => 16,
            'E' => 16,
            'F' => 16,
            'G' => 45,
            'H' => 45,
            'I' => 35,
            'J' => 30,
        ];

        foreach ($widths as $column => $width) {

            $sheet
                ->getColumnDimension($column)
                ->setWidth($width);
        }

        /*
        |--------------------------------------------------------------------------
        | STYLE DATA
        |--------------------------------------------------------------------------
        */

        $lastRow = max($row - 1, 4);

        $sheet->getStyle(
            'A4:J' . $lastRow
        )
            ->getAlignment()
            ->setVertical(
                Alignment::VERTICAL_TOP
            )
            ->setWrapText(true);

        if ($lastRow >= 5) {

            $sheet->getStyle(
                'C5:F' . $lastRow
            )
                ->getAlignment()
                ->setHorizontal(
                    Alignment::HORIZONTAL_CENTER
                );
        }

        /*
        |--------------------------------------------------------------------------
        | BORDER
        |--------------------------------------------------------------------------
        */

        $sheet->getStyle(
            'A4:J' . $lastRow
        )
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(
                Border::BORDER_THIN
            );

        /*
        |--------------------------------------------------------------------------
        | FREEZE HEADER
        |--------------------------------------------------------------------------
        */

        $sheet->freezePane('A5');

        /*
        |--------------------------------------------------------------------------
        | NAMA PESERTA
        |--------------------------------------------------------------------------
        */

        $namaPeserta = null;

        if ($this->pesertaId !== null && $this->pesertaId !== '') {

            $peserta = DB::table('peserta')
                ->join(
                    'users',
                    'peserta.user_id',
                    '=',
                    'users.id'
                )
                ->where(
                    'peserta.id',
                    $this->pesertaId
                )
                ->select('users.name')
                ->first();

            if ($peserta) {

                $namaPeserta = preg_replace(
                    '/[^A-Za-z0-9_\-]/',
                    '_',
                    $peserta->name
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | NAMA FILE
        |--------------------------------------------------------------------------
        */

        if ($namaPeserta) {

            $filename =
                'laporan_log_harian_' .
                $namaPeserta .
                '_' .
                date('Y-m-d_H-i-s') .
                '.xlsx';

        } else {

            $filename =
                'laporan_log_harian_semua_peserta_' .
                date('Y-m-d_H-i-s') .
                '.xlsx';
        }

        /*
        |--------------------------------------------------------------------------
        | BUAT FILE SEMENTARA
        |--------------------------------------------------------------------------
        */

        $tempFile = tempnam(
            storage_path('app'),
            'log_harian_'
        );

        /*
        |--------------------------------------------------------------------------
        | TULIS XLSX
        |--------------------------------------------------------------------------
        */

        $writer = new Xlsx($spreadsheet);

        $writer->save($tempFile);

        /*
        |--------------------------------------------------------------------------
        | VALIDASI FILE
        |--------------------------------------------------------------------------
        */

        if (!file_exists($tempFile)) {

            abort(
                500,
                'File Excel gagal dibuat.'
            );
        }

        if (filesize($tempFile) === 0) {

            unlink($tempFile);

            abort(
                500,
                'File Excel kosong.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | BERSIHKAN OUTPUT BUFFER
        |--------------------------------------------------------------------------
        */

        while (ob_get_level() > 0) {

            ob_end_clean();
        }

        /*
        |--------------------------------------------------------------------------
        | RELEASE SPREADSHEET
        |--------------------------------------------------------------------------
        */

        $spreadsheet->disconnectWorksheets();

        unset($spreadsheet);

        /*
        |--------------------------------------------------------------------------
        | DOWNLOAD FILE
        |--------------------------------------------------------------------------
        */

        return response()
            ->download(
                $tempFile,
                $filename,
                [
                    'Content-Type' =>
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',

                    'Content-Disposition' =>
                        'attachment; filename="' .
                        $filename .
                        '"',

                    'Cache-Control' =>
                        'no-cache, no-store, must-revalidate',

                    'Pragma' =>
                        'no-cache',

                    'Expires' =>
                        '0',
                ]
            )
            ->deleteFileAfterSend(true);
    }
}