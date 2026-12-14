<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil - Absensi Magang</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #16365c;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* ================= SIDEBAR ================= */

        .sidebar {
            width: 240px;
            background: linear-gradient(180deg, #07549a, #003f7d);
            color: white;

            padding: 20px 16px;

            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;

            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;

            padding: 10px;
            margin-bottom: 30px;
        }

        .brand-logo {
            width: 48px;
            height: 48px;

            background: white;
            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            overflow: hidden;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-title {
            font-size: 16px;
            font-weight: bold;
        }

        .brand-subtitle {
            font-size: 11px;
            margin-top: 4px;
            opacity: .8;
        }

        .menu-title {
            font-size: 11px;
            color: #b9d8f5;

            margin: 20px 12px 10px;

            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;

            padding: 12px;
            margin-bottom: 5px;

            color: white;
            text-decoration: none;

            border-radius: 9px;

            font-size: 14px;

            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,.15);
        }

        .logout {
            margin-top: 30px;

            border-top: 1px solid rgba(255,255,255,.15);

            padding-top: 20px;
        }

        .logout button {
            width: 100%;

            background: none;
            border: none;

            color: white;
            text-align: left;

            cursor: pointer;

            padding: 12px;

            font-size: 14px;

            border-radius: 9px;
        }

        .logout button:hover {
            background: rgba(255,255,255,.10);
        }


        /* ================= CONTENT ================= */

        .content {
            margin-left: 240px;

            width: calc(100% - 240px);
        }


        /* ================= TOPBAR ================= */

        .topbar {
            height: 74px;

            background: white;

            display: flex;
            justify-content: space-between;
            align-items: center;

            padding: 0 35px;

            border-bottom: 1px solid #e7edf4;
        }

        .page-title h1 {
            font-size: 23px;
        }

        .page-title p {
            color: #8293a8;

            font-size: 13px;

            margin-top: 5px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 40px;
            height: 40px;

            border-radius: 50%;

            background: #e7f1ff;
            color: #0767c8;

            display: flex;
            align-items: center;
            justify-content: center;

            font-weight: bold;
        }

        .profile-name {
            font-weight: bold;
            font-size: 14px;
        }

        .profile-role {
            font-size: 11px;

            color: #8a99aa;

            margin-top: 3px;
        }


        /* ================= MAIN ================= */

        .main {
            padding: 30px 35px;
        }


        /* ================= HEADER ================= */

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h2 {
            font-size: 25px;

            margin-bottom: 6px;
        }

        .page-header p {
            color: #8293a8;

            font-size: 13px;
        }


        /* ================= ALERT ================= */

        .alert {
            padding: 14px 18px;

            border-radius: 10px;

            margin-bottom: 20px;

            font-size: 13px;
        }

        .alert.success {
            background: #e6f8ef;
            color: #168448;

            border: 1px solid #c8eedb;
        }

        .alert.error {
            background: #ffe7e7;
            color: #c52d2d;

            border: 1px solid #f4caca;
        }

        .alert ul {
            margin: 0;
            padding-left: 20px;
        }


        /* ================= PROFILE GRID ================= */

        .profile-grid {
            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 20px;
        }


        /* ================= CARD ================= */

        .card {
            background: white;

            border: 1px solid #e5ebf2;

            border-radius: 16px;

            padding: 25px;

            box-shadow: 0 5px 18px rgba(0,0,0,.035);
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 10px;

            font-size: 17px;

            font-weight: bold;

            padding-bottom: 15px;

            border-bottom: 1px solid #edf0f4;

            margin-bottom: 20px;
        }

        .card-title-icon {
            width: 38px;
            height: 38px;

            border-radius: 10px;

            background: #edf5ff;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 18px;
        }


        /* ================= PROFILE HEADER ================= */

        .profile-header {
            text-align: center;

            padding: 10px 0 25px;

            border-bottom: 1px solid #edf0f4;

            margin-bottom: 20px;
        }

        .big-avatar {
            width: 90px;
            height: 90px;

            border-radius: 50%;

            background: linear-gradient(135deg, #075eb1, #0878d4);

            color: white;

            display: flex;
            align-items: center;
            justify-content: center;

            margin: 0 auto 15px;

            font-size: 32px;

            font-weight: bold;

            box-shadow: 0 8px 20px rgba(7,94,177,.20);
        }

        .profile-header h2 {
            font-size: 20px;

            margin-bottom: 6px;
        }

        .role-badge {
            display: inline-block;

            padding: 6px 13px;

            background: #e7f1ff;

            color: #075eb1;

            border-radius: 20px;

            font-size: 11px;

            font-weight: bold;
        }


        /* ================= FORM ================= */

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;

            font-size: 12px;

            font-weight: bold;

            margin-bottom: 8px;

            color: #52677f;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;

            left: 13px;
            top: 50%;

            transform: translateY(-50%);

            font-size: 15px;

            color: #8b9bad;
        }

        .form-control {
            width: 100%;

            padding: 12px 13px 12px 40px;

            border: 1px solid #dce4ed;

            border-radius: 10px;

            font-size: 13px;

            color: #16365c;

            background: #fff;

            transition: .2s;
        }

        .form-control:focus {
            outline: none;

            border-color: #075eb1;

            box-shadow: 0 0 0 3px rgba(7,94,177,.08);
        }


        /* ================= BUTTON ================= */

        .btn {
            border: none;

            padding: 12px 18px;

            border-radius: 10px;

            background: linear-gradient(135deg, #075eb1, #0878d4);

            color: white;

            cursor: pointer;

            font-size: 13px;

            font-weight: bold;

            transition: .2s;
        }

        .btn:hover {
            transform: translateY(-1px);

            box-shadow: 0 5px 15px rgba(7,94,177,.20);
        }


        /* ================= PASSWORD INFO ================= */

        .password-info {
            background: #f5f9ff;

            border: 1px solid #dcecff;

            border-radius: 10px;

            padding: 12px 14px;

            margin-bottom: 20px;

            font-size: 11px;

            color: #647b94;

            line-height: 1.6;
        }


        /* ================= BACK ================= */

        .back {
            display: inline-flex;

            align-items: center;

            gap: 7px;

            margin-top: 25px;

            text-decoration: none;

            color: #075eb1;

            font-size: 13px;

            font-weight: bold;
        }

        .back:hover {
            text-decoration: underline;
        }


        /* ================= RESPONSIVE ================= */

        @media(max-width: 900px) {

            .sidebar {
                width: 200px;
            }

            .content {
                margin-left: 200px;

                width: calc(100% - 200px);
            }

            .profile-grid {
                grid-template-columns: 1fr;
            }

        }


        @media(max-width: 600px) {

            .sidebar {
                display: none;
            }

            .content {
                margin-left: 0;

                width: 100%;
            }

            .topbar {
                padding: 0 20px;
            }

            .main {
                padding: 20px;
            }

            .page-title p {
                display: none;
            }

        }

    </style>

</head>


<body>

<div class="layout">


    <!-- ================================================= -->
    <!-- SIDEBAR -->
    <!-- ================================================= -->

    <aside class="sidebar">

        <div class="brand">

            <div class="brand-logo">

                <img
                    src="{{ asset('images/tutwuri.png') }}"
                    alt="Tut Wuri Handayani"
                >

            </div>

            <div>

                <div class="brand-title">
                    Absensi Magang
                </div>

                <div class="brand-subtitle">
                    Kemdiktisaintek
                </div>

            </div>

        </div>


        <div class="menu">

            @if($user->role === 'admin')

                <div class="menu-title">
                    Menu Admin
                </div>

                <a href="{{ route('dashboard') }}">
                    🏠 Dashboard
                </a>

                <a href="{{ route('admin.peserta.index') }}">
                    👥 Data Peserta
                </a>

                <a href="{{ route('admin.absensi.index') }}">
                    ✓ Data Absensi
                </a>

                <a href="{{ route('admin.izin.index') }}">
                    📝 Pengajuan Izin
                </a>

                <a href="{{ route('admin.log.index') }}">
                    📖 Log Harian
                </a>

                <a href="{{ route('admin.laporan.index') }}">
                    📊 Laporan
                </a>

            @else

                <div class="menu-title">
                    Menu Peserta
                </div>

                <a href="{{ route('dashboard') }}">
                    🏠 Dashboard
                </a>

                <a href="{{ route('peserta.absensi.index') }}">
                    ✓ Absensi
                </a>

                <a href="{{ route('peserta.riwayat.index') }}">
                    🕘 Riwayat Absensi
                </a>

                <a href="{{ route('peserta.izin.index') }}">
                    📝 Pengajuan Izin
                </a>

                <a href="{{ route('peserta.log.index') }}">
                    📖 Log Harian
                </a>

            @endif


            <div class="menu-title">
                Akun
            </div>

            <a
                href="{{ route('profile.index') }}"
                class="active"
            >
                ⚙️ Profil
            </a>

        </div>


        <!-- LOGOUT -->

        <div class="logout">

            <form
                action="{{ route('logout') }}"
                method="POST"
            >

                @csrf

                <button type="submit">
                    ← &nbsp; Keluar
                </button>

            </form>

        </div>

    </aside>



    <!-- ================================================= -->
    <!-- CONTENT -->
    <!-- ================================================= -->

    <main class="content">


        <!-- TOPBAR -->

        <header class="topbar">

            <div class="page-title">

                <h1>
                    Profil
                </h1>

                <p>
                    Kelola informasi akun dan keamanan Anda
                </p>

            </div>


            <div class="profile">

                <div class="avatar">

                    {{ strtoupper(substr($user->name, 0, 1)) }}

                </div>

                <div>

                    <div class="profile-name">
                        {{ $user->name }}
                    </div>

                    <div class="profile-role">

                        @if($user->role === 'admin')
                            Administrator
                        @else
                            Peserta Magang
                        @endif

                    </div>

                </div>

            </div>

        </header>



        <!-- ================================================= -->
        <!-- MAIN -->
        <!-- ================================================= -->

        <section class="main">


            <div class="page-header">

                <h2>
                    Pengaturan Profil
                </h2>

                <p>
                    Perbarui informasi akun dan password Anda melalui halaman ini.
                </p>

            </div>



            <!-- SUCCESS -->

            @if(session('success'))

                <div class="alert success">
                    ✅ {{ session('success') }}
                </div>

            @endif


            @if(session('success_password'))

                <div class="alert success">
                    🔐 {{ session('success_password') }}
                </div>

            @endif



            <!-- ERROR -->

            @if($errors->any())

                <div class="alert error">

                    <ul>

                        @foreach($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif



            <div class="profile-grid">


                <!-- ================================================= -->
                <!-- INFORMASI PROFIL -->
                <!-- ================================================= -->

                <div class="card">


                    <div class="profile-header">

                        <div class="big-avatar">

                            {{ strtoupper(substr($user->name, 0, 1)) }}

                        </div>


                        <h2>
                            {{ $user->name }}
                        </h2>


                        <span class="role-badge">

                            @if($user->role === 'admin')
                                Administrator
                            @else
                                Peserta Magang
                            @endif

                        </span>

                    </div>



                    <div class="card-title">

                        <div class="card-title-icon">
                            👤
                        </div>

                        Informasi Profil

                    </div>



                    <form
                        method="POST"
                        action="{{ route('admin.profil.update') }}"
                    >

                        @csrf

                        @method('PUT')


                        <!-- NAMA -->

                        <div class="form-group">

                            <label>
                                Nama Lengkap
                            </label>

                            <div class="input-wrapper">

                                <span class="input-icon">
                                    👤
                                </span>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    value="{{ old('name', $user->name) }}"
                                    placeholder="Masukkan nama lengkap"
                                    required
                                >

                            </div>

                        </div>



                        <!-- EMAIL -->

                        <div class="form-group">

                            <label>
                                Email
                            </label>

                            <div class="input-wrapper">

                                <span class="input-icon">
                                    ✉️
                                </span>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    value="{{ old('email', $user->email) }}"
                                    placeholder="Masukkan email"
                                    required
                                >

                            </div>

                        </div>



                        <button
                            type="submit"
                            class="btn"
                        >
                            💾 Simpan Perubahan
                        </button>

                    </form>

                </div>



                <!-- ================================================= -->
                <!-- PASSWORD -->
                <!-- ================================================= -->

                <div class="card">


                    <div class="card-title">

                        <div class="card-title-icon">
                            🔐
                        </div>

                        Keamanan Akun

                    </div>


                    <div class="password-info">

                        🔒
                        Gunakan password yang kuat dan jangan berikan
                        password kepada orang lain.

                    </div>



                    <form
                        method="POST"
                        action="{{ route('admin.profil.password') }}"
                    >

                        @csrf

                        @method('PUT')


                        <!-- PASSWORD LAMA -->

                        <div class="form-group">

                            <label>
                                Password Lama
                            </label>

                            <div class="input-wrapper">

                                <span class="input-icon">
                                    🔑
                                </span>

                                <input
                                    type="password"
                                    name="current_password"
                                    class="form-control"
                                    placeholder="Masukkan password lama"
                                    required
                                >

                            </div>

                        </div>



                        <!-- PASSWORD BARU -->

                        <div class="form-group">

                            <label>
                                Password Baru
                            </label>

                            <div class="input-wrapper">

                                <span class="input-icon">
                                    🔒
                                </span>

                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Masukkan password baru"
                                    required
                                >

                            </div>

                        </div>



                        <!-- KONFIRMASI -->

                        <div class="form-group">

                            <label>
                                Konfirmasi Password Baru
                            </label>

                            <div class="input-wrapper">

                                <span class="input-icon">
                                    ✓
                                </span>

                                <input
                                    type="password"
                                    name="password_confirmation"
                                    class="form-control"
                                    placeholder="Ulangi password baru"
                                    required
                                >

                            </div>

                        </div>



                        <button
                            type="submit"
                            class="btn"
                        >
                            🔒 Ubah Password
                        </button>

                    </form>

                </div>

            </div>



            <!-- BACK -->

            <a
                href="{{ route('dashboard') }}"
                class="back"
            >
                ← Kembali ke Dashboard
            </a>


        </section>

    </main>

</div>

</body>

</html>