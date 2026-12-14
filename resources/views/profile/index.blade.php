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

        /* =====================================================
           SIDEBAR
        ===================================================== */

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

        /* =====================================================
           CONTENT
        ===================================================== */

        .content {
            margin-left: 240px;
            width: calc(100% - 240px);
        }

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

        /* =====================================================
           TOP PROFILE
        ===================================================== */

        .top-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .top-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0878d4, #07549a);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 17px;
            box-shadow: 0 4px 12px rgba(7,84,154,.25);
            overflow: hidden;
        }

        .top-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .top-name {
            font-size: 14px;
            font-weight: bold;
        }

        .top-email {
            color: #8a99aa;
            font-size: 11px;
            margin-top: 3px;
        }

        /* =====================================================
           MAIN
        ===================================================== */

        .main {
            padding: 30px 35px;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #075eb1;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 22px;
        }

        .back-button:hover {
            text-decoration: underline;
        }

        /* =====================================================
           PROFILE HERO
        ===================================================== */

        .profile-hero {
            background: linear-gradient(110deg, #07549a, #0878d4);
            border-radius: 20px;
            padding: 30px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            box-shadow: 0 10px 30px rgba(0,80,160,.15);
            position: relative;
            overflow: hidden;
        }

        .profile-hero::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
            right: -60px;
            top: -90px;
        }

        .hero-left {
            display: flex;
            align-items: center;
            gap: 20px;
            position: relative;
            z-index: 2;
        }

        /* =====================================================
           BIG PROFILE PHOTO
        ===================================================== */

        .avatar-wrapper {
            position: relative;
            width: 100px;
            height: 100px;
        }

        .big-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: white;
            color: #075eb1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            font-weight: bold;
            border: 4px solid rgba(255,255,255,.45);
            box-shadow: 0 8px 20px rgba(0,0,0,.12);
            overflow: hidden;
        }

        .big-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Tombol kamera */

        .photo-camera {
            position: absolute;
            right: -3px;
            bottom: -3px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: white;
            color: #075eb1;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 2px solid white;
            box-shadow: 0 3px 8px rgba(0,0,0,.2);
            font-size: 14px;
            transition: .2s;
        }

        .photo-camera:hover {
            transform: scale(1.08);
        }

        .hero-info h2 {
            font-size: 25px;
            margin-bottom: 7px;
        }

        .hero-info p {
            font-size: 13px;
            opacity: .88;
        }

        .role-badge {
            display: inline-block;
            margin-top: 10px;
            padding: 6px 12px;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 20px;
            font-size: 11px;
        }

        /* =====================================================
           PHOTO CARD
        ===================================================== */

        .photo-card {
            background: white;
            border: 1px solid #e5ebf2;
            border-radius: 17px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,.025);
        }

        .photo-card-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .photo-card-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .small-photo {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            overflow: hidden;
            background: #edf5ff;
            color: #075eb1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .small-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-title {
            font-size: 14px;
            font-weight: bold;
            color: #16365c;
        }

        .photo-description {
            color: #8998a9;
            font-size: 11px;
            margin-top: 5px;
        }

        .photo-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .upload-button {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 14px;
            background: #075eb1;
            color: white;
            border-radius: 9px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .upload-button:hover {
            background: #064f96;
            transform: translateY(-1px);
        }

        .delete-photo {
            padding: 10px 14px;
            background: #fff0f0;
            color: #c93636;
            border: 1px solid #ffd5d5;
            border-radius: 9px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .delete-photo:hover {
            background: #ffe1e1;
        }

        /* =====================================================
           GRID
        ===================================================== */

        .profile-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .card {
            background: white;
            border: 1px solid #e5ebf2;
            border-radius: 17px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,.025);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 18px;
            border-bottom: 1px solid #edf0f4;
            margin-bottom: 20px;
        }

        .card-icon {
            width: 42px;
            height: 42px;
            background: #edf5ff;
            color: #075eb1;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .card-header h3 {
            font-size: 16px;
        }

        .card-header p {
            color: #8998a9;
            font-size: 11px;
            margin-top: 4px;
        }

        /* =====================================================
           ACCOUNT
        ===================================================== */

        .account-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .account-item {
            background: #f8fafc;
            border-radius: 11px;
            padding: 14px 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .account-label {
            color: #8a99aa;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .account-value {
            font-size: 13px;
            font-weight: bold;
            color: #16365c;
            text-align: right;
        }

        .role-value {
            background: #e8f3ff;
            color: #075eb1;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
        }

        /* =====================================================
           FORM
        ===================================================== */

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 7px;
            color: #365775;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 14px;
            color: #8ca0b4;
        }

        .form-group input {
            width: 100%;
            padding: 12px 13px 12px 39px;
            border: 1px solid #dfe6ee;
            border-radius: 10px;
            font-size: 13px;
            color: #16365c;
            background: #fff;
            transition: .2s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #0878d4;
            box-shadow: 0 0 0 3px rgba(8,120,212,.08);
        }

        .password-info {
            background: #f4f8fd;
            border-radius: 10px;
            padding: 11px 13px;
            margin-bottom: 18px;
            color: #71859a;
            font-size: 11px;
            line-height: 1.5;
        }

        .button {
            width: 100%;
            border: none;
            padding: 12px 18px;
            border-radius: 10px;
            background: linear-gradient(110deg, #075eb1, #0878d4);
            color: white;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
            box-shadow: 0 5px 12px rgba(7,94,177,.15);
        }

        .button:hover {
            transform: translateY(-1px);
            box-shadow: 0 7px 16px rgba(7,94,177,.22);
        }

        .success {
            background: #e8f8ef;
            color: #16834a;
            border: 1px solid #cceedd;
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .error {
            background: #fff0f0;
            color: #c93636;
            border: 1px solid #ffd6d6;
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .error ul {
            margin: 0;
            padding-left: 20px;
        }

        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media(max-width: 1000px) {

            .profile-grid {
                grid-template-columns: 1fr;
            }

        }

        @media(max-width: 900px) {

            .sidebar {
                width: 200px;
            }

            .content {
                margin-left: 200px;
                width: calc(100% - 200px);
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

            .main {
                padding: 20px;
            }

            .topbar {
                padding: 0 20px;
            }

            .top-email {
                display: none;
            }

            .profile-hero {
                padding: 22px;
            }

            .hero-left {
                gap: 14px;
            }

            .avatar-wrapper,
            .big-avatar {
                width: 70px;
                height: 70px;
            }

            .big-avatar {
                font-size: 26px;
            }

            .hero-info h2 {
                font-size: 20px;
            }

            .photo-card-content {
                flex-direction: column;
                align-items: flex-start;
            }

            .photo-actions {
                width: 100%;
            }

            .upload-button,
            .delete-photo {
                flex: 1;
                text-align: center;
                justify-content: center;
            }

            .account-item {
                flex-direction: column;
                align-items: flex-start;
            }

            .account-value {
                text-align: left;
            }

        }

    </style>

</head>


<body>


<div class="layout">


    <!-- =====================================================
         SIDEBAR
    ====================================================== -->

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

            <a href="{{ route('profile.index') }}" class="active">
                ⚙️ Profil
            </a>

        </div>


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



    <!-- =====================================================
         CONTENT
    ====================================================== -->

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


            <div class="top-profile">

                <div class="top-avatar">

                    @if($user->profile_photo)

                        <img
                            src="{{ asset('storage/' . $user->profile_photo) }}"
                            alt="Foto Profil"
                        >

                    @else

                        {{ strtoupper(substr($user->name, 0, 1)) }}

                    @endif

                </div>


                <div>

                    <div class="top-name">
                        {{ $user->name }}
                    </div>

                    <div class="top-email">
                        {{ $user->email }}
                    </div>

                </div>

            </div>

        </header>



        <!-- =====================================================
             MAIN
        ====================================================== -->

        <section class="main">


            <!-- BACK -->

            <a
                href="{{ route('dashboard') }}"
                class="back-button"
            >
                ← Kembali ke Dashboard
            </a>



            <!-- =================================================
                 HERO PROFILE
            ================================================== -->

            <div class="profile-hero">

                <div class="hero-left">


                    <!-- FOTO PROFIL -->

                    <div class="avatar-wrapper">

                        <div class="big-avatar">

                            @if($user->profile_photo)

                                <img
                                    src="{{ asset('storage/' . $user->profile_photo) }}"
                                    alt="Foto Profil"
                                >

                            @else

                                {{ strtoupper(substr($user->name, 0, 1)) }}

                            @endif

                        </div>


                        <!-- KAMERA -->

                        <label
                            for="profilePhotoInput"
                            class="photo-camera"
                            title="Ganti foto profil"
                        >
                            📷
                        </label>

                    </div>


                    <div class="hero-info">

                        <h2>
                            {{ $user->name }}
                        </h2>

                        <p>
                            {{ $user->email }}
                        </p>


                        <span class="role-badge">

                            @if($user->role === 'admin')

                                Administrator

                            @else

                                Peserta Magang

                            @endif

                        </span>

                    </div>

                </div>

            </div>



            <!-- =================================================
                 ALERT
            ================================================== -->

            @if(session('success'))

                <div class="success">
                    ✅ {{ session('success') }}
                </div>

            @endif


            @if(session('success_password'))

                <div class="success">
                    🔐 {{ session('success_password') }}
                </div>

            @endif


            @if(session('success_photo'))

                <div class="success">
                    📸 {{ session('success_photo') }}
                </div>

            @endif


            @if($errors->any())

                <div class="error">

                    <ul>

                        @foreach($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif



            <!-- =================================================
                 FOTO PROFIL
            ================================================== -->

            <div class="photo-card">

                <div class="photo-card-content">


                    <div class="photo-card-left">

                        <div class="small-photo">

                            @if($user->profile_photo)

                                <img
                                    src="{{ asset('storage/' . $user->profile_photo) }}"
                                    alt="Foto Profil"
                                >

                            @else

                                {{ strtoupper(substr($user->name, 0, 1)) }}

                            @endif

                        </div>


                        <div>

                            <div class="photo-title">
                                Foto Profil
                            </div>

                            <div class="photo-description">
                                Gunakan foto yang jelas agar profil Anda mudah dikenali.
                                Format JPG, JPEG, PNG maksimal 2 MB.
                            </div>

                        </div>

                    </div>


                    <div class="photo-actions">


                        <!-- FORM UPLOAD -->

                        <form
                            action="{{ route('profile.photo') }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >

                            @csrf

                            <input
                                type="file"
                                id="profilePhotoInput"
                                name="profile_photo"
                                accept="image/png,image/jpeg,image/jpg"
                                style="display:none;"
                                onchange="this.form.submit();"
                            >

                            <label
                                for="profilePhotoInput"
                                class="upload-button"
                            >
                                📷 Ganti Foto
                            </label>

                        </form>


                        <!-- HAPUS FOTO -->

                        @if($user->profile_photo)

                            <form
                                action="{{ route('profile.photo.delete') }}"
                                method="POST"
                            >

                                @csrf

                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="delete-photo"
                                    onclick="return confirm('Yakin ingin menghapus foto profil?')"
                                >
                                    🗑️ Hapus Foto
                                </button>

                            </form>

                        @endif


                    </div>

                </div>

            </div>



            <!-- =================================================
                 PROFILE GRID
            ================================================== -->

            <div class="profile-grid">


                <!-- =================================================
                     INFORMASI AKUN
                ================================================== -->

                <div class="card">

                    <div class="card-header">

                        <div class="card-icon">
                            👤
                        </div>

                        <div>

                            <h3>
                                Informasi Akun
                            </h3>

                            <p>
                                Informasi dasar akun Anda
                            </p>

                        </div>

                    </div>


                    <div class="account-list">


                        <div class="account-item">

                            <div class="account-label">
                                Nama Lengkap
                            </div>

                            <div class="account-value">
                                {{ $user->name }}
                            </div>

                        </div>


                        <div class="account-item">

                            <div class="account-label">
                                Email
                            </div>

                            <div class="account-value">
                                {{ $user->email }}
                            </div>

                        </div>


                        <div class="account-item">

                            <div class="account-label">
                                Role
                            </div>

                            <div class="account-value">

                                <span class="role-value">

                                    @if($user->role === 'admin')

                                        Administrator

                                    @else

                                        Peserta Magang

                                    @endif

                                </span>

                            </div>

                        </div>


                        <div class="account-item">

                            <div class="account-label">
                                ID Pengguna
                            </div>

                            <div class="account-value">
                                #{{ $user->id }}
                            </div>

                        </div>


                    </div>

                </div>



                <!-- =================================================
                     EDIT PROFIL
                ================================================== -->

                <div class="card">

                    <div class="card-header">

                        <div class="card-icon">
                            ✏️
                        </div>

                        <div>

                            <h3>
                                Edit Informasi Profil
                            </h3>

                            <p>
                                Perbarui nama dan email akun
                            </p>

                        </div>

                    </div>


                    <form
                        method="POST"
                        action="{{ route('profile.update') }}"
                    >

                        @csrf

                        @method('PUT')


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
                                    value="{{ old('name', $user->name) }}"
                                    placeholder="Masukkan nama lengkap"
                                    required
                                >

                            </div>

                        </div>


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
                                    value="{{ old('email', $user->email) }}"
                                    placeholder="Masukkan email"
                                    required
                                >

                            </div>

                        </div>


                        <button
                            type="submit"
                            class="button"
                        >
                            💾 Simpan Perubahan
                        </button>

                    </form>

                </div>



                <!-- =================================================
                     PASSWORD
                ================================================== -->

                <div class="card">

                    <div class="card-header">

                        <div class="card-icon">
                            🔐
                        </div>

                        <div>

                            <h3>
                                Ubah Password
                            </h3>

                            <p>
                                Tingkatkan keamanan akun Anda
                            </p>

                        </div>

                    </div>


                    <div class="password-info">

                        🔒 Gunakan password minimal 8 karakter
                        dan jangan berikan password kepada orang lain.

                    </div>


                    <form
                        method="POST"
                        action="{{ route('profile.password') }}"
                    >

                        @csrf

                        @method('PUT')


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
                                    placeholder="Masukkan password lama"
                                    required
                                >

                            </div>

                        </div>


                        <div class="form-group">

                            <label>
                                Password Baru
                            </label>

                            <div class="input-wrapper">

                                <span class="input-icon">
                                    🔐
                                </span>

                                <input
                                    type="password"
                                    name="password"
                                    placeholder="Masukkan password baru"
                                    required
                                >

                            </div>

                        </div>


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
                                    placeholder="Ulangi password baru"
                                    required
                                >

                            </div>

                        </div>


                        <button
                            type="submit"
                            class="button"
                        >
                            🔒 Ubah Password
                        </button>

                    </form>

                </div>


            </div>


        </section>


    </main>


</div>


</body>

</html>