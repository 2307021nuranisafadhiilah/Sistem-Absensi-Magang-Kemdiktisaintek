<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Peserta</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 30px;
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
        }

        .header p {
            margin: 0;
            color: #8293a8;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #16365c;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d9e1ea;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #075eb1;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .btn-area {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: #075eb1;
            color: white;
        }

        .btn-danger {
            background: #d62828;
            color: white;
        }

        .btn-secondary {
            background: #e9eef5;
            color: #16365c;
        }

        .error {
            background: #ffe8e8;
            color: #c62828;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .info {
            background: #eef6ff;
            color: #075eb1;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .danger-box {
            background: #fff1f1;
            border: 1px solid #ffd1d1;
            padding: 18px;
            border-radius: 10px;
            margin-top: 30px;
        }

        .danger-box h3 {
            margin-top: 0;
            color: #c62828;
        }

        .danger-box p {
            color: #666;
            font-size: 13px;
            line-height: 1.5;
        }

        @media (max-width: 700px) {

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

        <h1>Edit Peserta Magang</h1>

        <p>
            Perbarui data peserta magang.
        </p>

    </div>


    <div class="card">

        <!-- INFO -->

        <div class="info">

            <strong>Edit Data Peserta</strong><br>

            Perubahan nama dan email akan diperbarui pada akun login.
            Data NIM, universitas, divisi, dan periode akan diperbarui
            pada data peserta.

        </div>


        <!-- ERROR -->

        @if ($errors->any())

            <div class="error">

                <strong>Terjadi kesalahan:</strong>

                <ul style="margin-bottom:0;">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        <!-- FORM EDIT -->

        <form
            action="{{ route('admin.peserta.update', $peserta->id) }}"
            method="POST"
        >

            @csrf

            @method('PUT')


            <!-- NAMA -->

            <div class="form-group">

                <label>
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $peserta->name) }}"
                    required
                >

            </div>


            <!-- EMAIL -->

            <div class="form-group">

                <label>
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email', $peserta->email) }}"
                    required
                >

            </div>


            <!-- NIM + UNIVERSITAS -->

            <div class="row">

                <div class="form-group">

                    <label>
                        NIM
                    </label>

                    <input
                        type="text"
                        name="nim"
                        value="{{ old('nim', $peserta->nim) }}"
                        placeholder="Masukkan NIM"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Universitas
                    </label>

                    <input
                        type="text"
                        name="universitas"
                        value="{{ old('universitas', $peserta->universitas) }}"
                        placeholder="Masukkan nama universitas"
                    >

                </div>

            </div>


            <!-- DIVISI -->

            <div class="form-group">

                <label>
                    Divisi / Bagian
                </label>

                <input
                    type="text"
                    name="divisi"
                    value="{{ old('divisi', $peserta->divisi) }}"
                    placeholder="Contoh: IT Development"
                >

            </div>


            <!-- PERIODE -->

            <div class="row">

                <div class="form-group">

                    <label>
                        Periode Mulai
                    </label>

                    <input
                        type="date"
                        name="periode_mulai"
                        value="{{ old('periode_mulai', $peserta->periode_mulai) }}"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Periode Selesai
                    </label>

                    <input
                        type="date"
                        name="periode_selesai"
                        value="{{ old('periode_selesai', $peserta->periode_selesai) }}"
                    >

                </div>

            </div>


            <!-- BUTTON -->

            <div class="btn-area">

                <a
                    href="{{ route('admin.peserta.index') }}"
                    class="btn btn-secondary"
                >
                    ← Kembali
                </a>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    💾 Simpan Perubahan
                </button>

            </div>

        </form>


        <!-- HAPUS PESERTA -->

        <div class="danger-box">

            <h3>⚠ Hapus Peserta</h3>

            <p>
                Menghapus peserta akan menghapus data peserta sekaligus
                akun login peserta tersebut.
            </p>

            <form
                action="{{ route('admin.peserta.destroy', $peserta->id) }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin menghapus peserta {{ $peserta->name }}? Data peserta dan akun loginnya akan dihapus.')"
            >

                @csrf

                @method('DELETE')

                <button
                    type="submit"
                    class="btn btn-danger"
                >
                    🗑 Hapus Peserta
                </button>

            </form>

        </div>

    </div>

</div>

</body>

</html>