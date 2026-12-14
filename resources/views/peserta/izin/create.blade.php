<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Pengajuan Izin</title>


    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #f4f7fb;
            font-family: Arial, Helvetica, sans-serif;
            color: #16365c;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 26px;
        }

        .header p {
            margin: 0;
            color: #8293a8;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,.05);
        }

        .info {
            background: #eef6ff;
            color: #075eb1;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .alert {
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #ffe8e8;
            color: #c62828;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .required {
            color: #d62828;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d9e1ea;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            font-family: inherit;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #075eb1;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .help {
            display: block;
            margin-top: 7px;
            color: #8293a8;
            font-size: 12px;
        }

        .btn-area {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 11px 18px;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: #075eb1;
            color: white;
        }

        .btn-secondary {
            background: #e9eef5;
            color: #16365c;
        }

        @media(max-width:700px) {

            body {
                padding: 15px;
            }

            .row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .card {
                padding: 20px;
            }

        }

    </style>

</head>


<body>

<div class="container">


    <!-- HEADER -->

    <div class="header">

        <h1>Pengajuan Izin</h1>

        <p>
            Ajukan izin apabila kamu tidak dapat mengikuti kegiatan magang.
        </p>

    </div>


    <!-- CARD -->

    <div class="card">


        <!-- INFO -->

        <div class="info">

            <strong>Informasi</strong><br>

            Pengajuan akan berstatus
            <strong>Diajukan</strong>
            dan menunggu persetujuan admin.

        </div>


        <!-- ERROR -->

        @if ($errors->any())

            <div class="alert alert-error">

                <strong>Terjadi kesalahan:</strong>

                <ul style="margin-bottom:0;">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        <!-- ERROR SESSION -->

        @if(session('error'))

            <div class="alert alert-error">

                {{ session('error') }}

            </div>

        @endif


        <!-- FORM -->

        <form
            action="{{ route('peserta.izin.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf


            <!-- JENIS IZIN -->

            <div class="form-group">

                <label for="jenis_izin">

                    Jenis Izin

                    <span class="required">*</span>

                </label>

                <select
                    name="jenis_izin"
                    id="jenis_izin"
                    required
                >

                    <option value="">
                        -- Pilih Jenis Izin --
                    </option>

                    <option
                        value="Sakit"
                        {{ old('jenis_izin') == 'Sakit' ? 'selected' : '' }}
                    >
                        Sakit
                    </option>

                    <option
                        value="Izin"
                        {{ old('jenis_izin') == 'Izin' ? 'selected' : '' }}
                    >
                        Izin
                    </option>

                    <option
                        value="Cuti"
                        {{ old('jenis_izin') == 'Cuti' ? 'selected' : '' }}
                    >
                        Cuti
                    </option>

                    <option
                        value="Lainnya"
                        {{ old('jenis_izin') == 'Lainnya' ? 'selected' : '' }}
                    >
                        Lainnya
                    </option>

                </select>

            </div>


            <!-- TANGGAL -->

            <div class="row">


                <div class="form-group">

                    <label for="tanggal_mulai">

                        Tanggal Mulai

                        <span class="required">*</span>

                    </label>

                    <input
                        type="date"
                        name="tanggal_mulai"
                        id="tanggal_mulai"
                        value="{{ old('tanggal_mulai') }}"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="tanggal_selesai">

                        Tanggal Selesai

                        <span class="required">*</span>

                    </label>

                    <input
                        type="date"
                        name="tanggal_selesai"
                        id="tanggal_selesai"
                        value="{{ old('tanggal_selesai') }}"
                        required
                    >

                </div>


            </div>


            <!-- ALASAN -->

            <div class="form-group">

                <label for="alasan">

                    Alasan

                    <span class="required">*</span>

                </label>

                <textarea
                    name="alasan"
                    id="alasan"
                    placeholder="Jelaskan alasan pengajuan izin..."
                    required
                >{{ old('alasan') }}</textarea>

            </div>


            <!-- LAMPIRAN -->

            <div class="form-group">

                <label for="file_lampiran">

                    Lampiran

                </label>

                <input
                    type="file"
                    name="file_lampiran"
                    id="file_lampiran"
                    accept=".jpg,.jpeg,.png,.pdf"
                >

                <small class="help">
                    Opsional. Format JPG, JPEG, PNG, atau PDF.
                    Maksimal 2 MB.
                </small>

            </div>


            <!-- BUTTON -->

            <div class="btn-area">

                <a
                    href="{{ route('peserta.izin.index') }}"
                    class="btn btn-secondary"
                >
                    ← Kembali
                </a>


                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Ajukan Izin
                </button>

            </div>


        </form>


    </div>

</div>

</body>

</html>