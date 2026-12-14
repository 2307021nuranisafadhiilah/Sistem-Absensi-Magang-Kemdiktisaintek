<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Log Harian</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 30px;
            color: #1f2937;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .header {
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 28px;
            color: #1f2937;
        }

        .header p {
            margin: 0;
            color: #6b7280;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .row {
            margin-bottom: 20px;
        }

        .label {
            font-weight: bold;
            color: #555;
            margin-bottom: 7px;
            font-size: 14px;
        }

        .value {
            background: #f8fafc;
            padding: 13px 15px;
            border-radius: 8px;
            color: #1f2937;
            line-height: 1.6;
            border: 1px solid #e5e7eb;
        }

        .activity {
            min-height: 80px;
            white-space: pre-line;
        }

        .time-wrapper {
            display: flex;
            gap: 15px;
        }

        .time-box {
            flex: 1;
        }

        .btn {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 18px;
            background: #075eb1;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn:hover {
            background: #054d91;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #6b7280;
            margin-left: 8px;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            background: #e0f2fe;
            color: #075eb1;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .card {
                padding: 20px;
            }

            .time-wrapper {
                flex-direction: column;
                gap: 0;
            }

            .btn {
                display: block;
                text-align: center;
                margin-left: 0;
                margin-bottom: 8px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Detail Log Harian</h1>
        <p>Informasi lengkap aktivitas harian peserta magang.</p>
    </div>

    <div class="card">

        {{-- Nama Peserta --}}
        <div class="row">
            <div class="label">
                Nama Peserta
            </div>

            <div class="value">
                {{ $log->nama_peserta }}
            </div>
        </div>

        {{-- Email --}}
        <div class="row">
            <div class="label">
                Email
            </div>

            <div class="value">
                {{ $log->email ?? '-' }}
            </div>
        </div>

        {{-- Tanggal --}}
        <div class="row">
            <div class="label">
                Tanggal
            </div>

            <div class="value">
                {{ \Carbon\Carbon::parse($log->tanggal)->format('d-m-Y') }}
            </div>
        </div>

        {{-- Jam --}}
        <div class="row">
            <div class="label">
                Waktu Kegiatan
            </div>

            <div class="time-wrapper">

                <div class="time-box">
                    <div class="value">
                        <strong>Mulai</strong><br>
                        {{ $log->jam_mulai ?? '-' }}
                    </div>
                </div>

                <div class="time-box">
                    <div class="value">
                        <strong>Selesai</strong><br>
                        {{ $log->jam_selesai ?? '-' }}
                    </div>
                </div>

            </div>
        </div>

        {{-- Kegiatan --}}
        <div class="row">
            <div class="label">
                Aktivitas / Kegiatan
            </div>

            <div class="value activity">
                {{ $log->kegiatan ?? '-' }}
            </div>
        </div>

        {{-- Hasil Pekerjaan --}}
        <div class="row">
            <div class="label">
                Hasil Pekerjaan
            </div>

            <div class="value activity">
                {{ $log->hasil_pekerjaan ?? '-' }}
            </div>
        </div>

        {{-- Kendala --}}
        <div class="row">
            <div class="label">
                Kendala
            </div>

            <div class="value activity">
                {{ $log->kendala ?? '-' }}
            </div>
        </div>

        {{-- Lampiran --}}
        <div class="row">
            <div class="label">
                Lampiran
            </div>

            <div class="value">

                @if($log->lampiran)

                    <a
                        href="{{ asset('storage/' . $log->lampiran) }}"
                        target="_blank"
                        class="badge"
                        style="text-decoration: none;"
                    >
                        Lihat Lampiran
                    </a>

                @else

                    <span>-</span>

                @endif

            </div>
        </div>

        {{-- Tombol --}}
        <div>

            <a
                href="{{ route('admin.log.index') }}"
                class="btn"
            >
                ← Kembali
            </a>

        </div>

    </div>

</div>

</body>
</html>