<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Log Harian</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            color: #333;
        }

        .container {
            width: 90%;
            max-width: 800px;
            margin: 40px auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        h1 {
            margin-top: 0;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .button {
            display: inline-block;
            padding: 11px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .button-primary {
            background: #2563eb;
            color: white;
        }

        .button-secondary {
            background: #6b7280;
            color: white;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .info {
            background: #eff6ff;
            color: #1e40af;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        @media (max-width: 600px) {
            .row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h1>Tambah Log Harian</h1>

        <p>
            Isi kegiatan yang kamu lakukan selama magang.
        </p>

        <div class="info">
            Waktu input log akan dicatat otomatis oleh sistem.
        </div>


        @if ($errors->any())

            <div class="error">

                <strong>Terjadi kesalahan:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif


        <form
            action="{{ route('peserta.log.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf


            <div class="form-group">

                <label for="tanggal">
                    Tanggal Kegiatan
                </label>

                <input
                    type="date"
                    id="tanggal"
                    name="tanggal"
                    value="{{ old('tanggal', date('Y-m-d')) }}"
                    required
                >

            </div>


            <div class="row">

                <div class="form-group">

                    <label for="jam_mulai">
                        Jam Mulai
                    </label>

                    <input
                        type="time"
                        id="jam_mulai"
                        name="jam_mulai"
                        value="{{ old('jam_mulai') }}"
                    >

                </div>


                <div class="form-group">

                    <label for="jam_selesai">
                        Jam Selesai
                    </label>

                    <input
                        type="time"
                        id="jam_selesai"
                        name="jam_selesai"
                        value="{{ old('jam_selesai') }}"
                    >

                </div>

            </div>


            <div class="form-group">

                <label for="kegiatan">
                    Kegiatan
                </label>

                <textarea
                    id="kegiatan"
                    name="kegiatan"
                    placeholder="Tuliskan kegiatan yang dilakukan..."
                    required
                >{{ old('kegiatan') }}</textarea>

            </div>


            <div class="form-group">

                <label for="hasil_pekerjaan">
                    Hasil Pekerjaan
                </label>

                <textarea
                    id="hasil_pekerjaan"
                    name="hasil_pekerjaan"
                    placeholder="Tuliskan hasil pekerjaan..."
                >{{ old('hasil_pekerjaan') }}</textarea>

            </div>


            <div class="form-group">

                <label for="kendala">
                    Kendala
                </label>

                <textarea
                    id="kendala"
                    name="kendala"
                    placeholder="Tuliskan kendala jika ada..."
                >{{ old('kendala') }}</textarea>

            </div>


            <div class="form-group">

                <label for="lampiran">
                    Lampiran
                </label>

                <input
                    type="file"
                    id="lampiran"
                    name="lampiran"
                >

                <small>
                    Opsional.
                </small>

            </div>


            <div>

                <a
                    href="{{ route('peserta.log.index') }}"
                    class="button button-secondary"
                >
                    Kembali
                </a>

                <button
                    type="submit"
                    class="button button-primary"
                >
                    Simpan Log
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>