<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar - Absensi Magang</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f1f5f9;
        }

        .register-container {
            width: 900px;
            max-width: 95%;
            display: grid;
            grid-template-columns: 42% 58%;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }

        .left {
            background: linear-gradient(145deg, #064e89, #0b6bc5);
            color: white;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            width: 90px;
            height: 90px;
            background: white;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
        }

        .logo img {
            max-width: 75px;
            max-height: 75px;
        }

        .left h1 {
            font-size: 30px;
            margin-bottom: 15px;
        }

        .left p {
            line-height: 1.7;
            opacity: 0.95;
        }

        .right {
            padding: 45px;
        }

        .right h2 {
            font-size: 28px;
            margin-bottom: 8px;
            color: #172033;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #0b6bc5;
            box-shadow: 0 0 0 3px rgba(11, 107, 197, 0.12);
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .button {
            width: 100%;
            border: none;
            padding: 14px;
            background: #0b6bc5;
            color: white;
            font-weight: bold;
            border-radius: 10px;
            cursor: pointer;
            font-size: 15px;
            margin-top: 8px;
        }

        .button:hover {
            background: #07579f;
        }

        .login-link {
            text-align: center;
            margin-top: 22px;
            color: #64748b;
            font-size: 14px;
        }

        .login-link a {
            color: #0b6bc5;
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 700px) {
            .register-container {
                grid-template-columns: 1fr;
            }

            .left {
                display: none;
            }

            .right {
                padding: 30px;
            }
        }
    </style>
</head>

<body>

<div class="register-container">

    <div class="left">

        <div class="logo">
            <img src="{{ asset('img/tut-wuri-handayani.png') }}"
                 alt="Tut Wuri Handayani">
        </div>

        <h1>Absensi Magang</h1>

        <p>
            Sistem Informasi Absensi Peserta Magang
            untuk membantu pengelolaan kehadiran,
            izin, dan aktivitas peserta secara terintegrasi.
        </p>

    </div>


    <div class="right">

        <h2>Buat Akun 👋</h2>

        <p class="subtitle">
            Daftarkan akun untuk mulai menggunakan sistem.
        </p>


        <form action="{{ route('register.store') }}" method="POST">

            @csrf


            <div class="form-group">

                <label for="name">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>


            <div class="form-group">

                <label for="email">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                >

                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>


            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >

                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>


            <div class="form-group">

                <label for="password_confirmation">
                    Konfirmasi Password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    required
                >

            </div>


            <button type="submit" class="button">
                DAFTAR
            </button>

        </form>


        <div class="login-link">

            Sudah punya akun?

            <a href="{{ route('login') }}">
                Login di sini
            </a>

        </div>

    </div>

</div>

</body>
</html>