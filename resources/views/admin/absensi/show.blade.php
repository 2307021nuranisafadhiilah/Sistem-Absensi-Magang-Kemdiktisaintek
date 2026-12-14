<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Absensi - Absensi Magang</title>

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
            background: linear-gradient(
                180deg,
                #07549a,
                #003f7d
            );

            color: white;
            padding: 20px 16px;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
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
        }

        /* ================= CONTENT ================= */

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

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            text-decoration: none;
            color: #075eb1;

            font-size: 13px;
            font-weight: bold;

            margin-bottom: 20px;
        }

        .back-button:hover {
            text-decoration: underline;
        }

        .page-header {
            margin-bottom: 20px;
        }

        .page-header h2 {
            font-size: 24px;
            margin-bottom: 6px;
        }

        .page-header p {
            color: #8293a8;
            font-size: 13px;
        }

        /* ================= CARD ================= */

        .detail-card {
            background: white;
            border: 1px solid #e5ebf2;
            border-radius: 16px;
            padding: 25px;

            box-shadow: 0 4px 15px rgba(0,0,0,.025);

            margin-bottom: 20px;
        }

        .card-title {
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 20px;

            padding-bottom: 15px;
            border-bottom: 1px solid #edf0f4;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .info-item {
            background: #f8fafc;
            border-radius: 10px;
            padding: 15px;
        }

        .info-label {
            color: #8495a8;
            font-size: 11px;
            margin-bottom: 7px;
            text-transform: uppercase;
        }

        .info-value {
            color: #16365c;
            font-size: 14px;
            font-weight: bold;
        }

        /* ================= STATUS ================= */

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;

            font-size: 11px;
            font-weight: bold;

            background: #e6f8ef;
            color: #159447;
        }

        .status.izin {
            background: #fff3d8;
            color: #d18b00;
        }

        .status.alpha,
        .status.tidak-hadir {
            background: #ffe6e6;
            color: #d93636;
        }

        .status.pending,
        .status.menunggu {
            background: #fff3d8;
            color: #d18b00;
        }

        /* ================= PHOTO ================= */

        .photo-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .photo-box {
            border: 1px solid #e5ebf2;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
        }

        .photo-box h4 {
            font-size: 13px;
            margin-bottom: 12px;
        }

        .photo-box img {
            width: 100%;
            max-height: 300px;
            object-fit: contain;
            border-radius: 10px;
            background: #f4f7fb;
        }

        .no-photo {
            height: 180px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #f4f7fb;
            border-radius: 10px;

            color: #8293a8;
            font-size: 12px;
        }

        /* ================= LOCATION ================= */

        .location-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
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

            .info-grid,
            .photo-grid,
            .location-grid {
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

            .profile-role {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- ================= SIDEBAR ================= -->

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

            <div class="menu-title">
                Menu Admin
            </div>

            <a href="{{ route('dashboard') }}">
                🏠 Dashboard
            </a>

            <a href="{{ route('admin.peserta.index') }}">
                👥 Data Peserta
            </a>

            <a href="{{ route('admin.absensi.index') }}" class="active">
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

            <div class="menu-title">
                Akun
            </div>

            <a href="#">
                ⚙️ Profil
            </a>

        </div>

        <div class="logout">

            <form action="{{ route('logout') }}" method="POST">

                @csrf

                <button type="submit">
                    ← &nbsp; Keluar
                </button>

            </form>

        </div>

    </aside>


    <!-- ================= CONTENT ================= -->

    <main class="content">

        <!-- TOPBAR -->

        <header class="topbar">

            <div class="page-title">

                <h1>Detail Absensi</h1>

                <p>
                    Informasi lengkap absensi peserta magang
                </p>

            </div>

            <div class="profile">

                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>

                    <div class="profile-name">
                        {{ auth()->user()->name }}
                    </div>

                    <div class="profile-role">
                        Administrator
                    </div>

                </div>

            </div>

        </header>


        <!-- ================= MAIN ================= -->

        <section class="main">

            <a
                href="{{ route('admin.absensi.index') }}"
                class="back-button"
            >
                ← Kembali ke Data Absensi
            </a>


            <div class="page-header">

                <h2>
                    Detail Absensi
                </h2>

                <p>
                    Data absensi peserta yang telah tercatat dalam sistem.
                </p>

            </div>


            <!-- ================= DATA PESERTA ================= -->

            <div class="detail-card">

                <div class="card-title">
                    👤 Informasi Peserta
                </div>

                <div class="info-grid">

                    <div class="info-item">

                        <div class="info-label">
                            Nama Peserta
                        </div>

                        <div class="info-value">
                            {{ $absensi->name }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Email
                        </div>

                        <div class="info-value">
                            {{ $absensi->email ?? '-' }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Tanggal Absensi
                        </div>

                        <div class="info-value">
                            {{ $absensi->tanggal
                                ? \Carbon\Carbon::parse($absensi->tanggal)->translatedFormat('l, d F Y')
                                : '-'
                            }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Status
                        </div>

                        <div class="info-value">

                            @php
                                $status = strtolower($absensi->status ?? '');
                            @endphp

                            <span class="status {{ $status }}">
                                {{ ucfirst($absensi->status ?? '-') }}
                            </span>

                        </div>

                    </div>

                </div>

            </div>


            <!-- ================= WAKTU ABSENSI ================= -->

            <div class="detail-card">

                <div class="card-title">
                    🕐 Waktu Absensi
                </div>

                <div class="info-grid">

                    <div class="info-item">

                        <div class="info-label">
                            Check In
                        </div>

                        <div class="info-value">
                            {{ $absensi->check_in ?? '-' }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Check Out
                        </div>

                        <div class="info-value">
                            {{ $absensi->check_out ?? '-' }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Metode Absensi
                        </div>

                        <div class="info-value">
                            {{ ucfirst($absensi->metode ?? '-') }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Keterangan
                        </div>

                        <div class="info-value">
                            {{ $absensi->keterangan ?? '-' }}
                        </div>

                    </div>

                </div>

            </div>


            <!-- ================= LOKASI ================= -->

            <div class="detail-card">

                <div class="card-title">
                    📍 Informasi Lokasi
                </div>

                <div class="location-grid">

                    <div class="info-item">

                        <div class="info-label">
                            Latitude Check In
                        </div>

                        <div class="info-value">
                            {{ $absensi->check_in_lat ?? '-' }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Longitude Check In
                        </div>

                        <div class="info-value">
                            {{ $absensi->check_in_lng ?? '-' }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Latitude Check Out
                        </div>

                        <div class="info-value">
                            {{ $absensi->check_out_lat ?? '-' }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Longitude Check Out
                        </div>

                        <div class="info-value">
                            {{ $absensi->check_out_lng ?? '-' }}
                        </div>

                    </div>

                </div>

            </div>


            <!-- ================= FOTO ================= -->

            <div class="detail-card">

                <div class="card-title">
                    📷 Foto Absensi
                </div>

                <div class="photo-grid">

                    <!-- FOTO CHECK IN -->

                    <div class="photo-box">

                        <h4>
                            Foto Check In
                        </h4>

                        @if(!empty($absensi->foto_checkin))

                            <img
                                src="{{ asset('storage/' . $absensi->foto_checkin) }}"
                                alt="Foto Check In"
                            >

                        @else

                            <div class="no-photo">
                                Belum ada foto check in
                            </div>

                        @endif

                    </div>


                    <!-- FOTO CHECK OUT -->

                    <div class="photo-box">

                        <h4>
                            Foto Check Out
                        </h4>

                        @if(!empty($absensi->foto_checkout))

                            <img
                                src="{{ asset('storage/' . $absensi->foto_checkout) }}"
                                alt="Foto Check Out"
                            >

                        @else

                            <div class="no-photo">
                                Belum ada foto check out
                            </div>

                        @endif

                    </div>

                </div>

            </div>


            <!-- ================= TIMESTAMP ================= -->

            <div class="detail-card">

                <div class="card-title">
                    🕘 Informasi Sistem
                </div>

                <div class="info-grid">

                    <div class="info-item">

                        <div class="info-label">
                            Dibuat
                        </div>

                        <div class="info-value">
                            {{ $absensi->created_at ?? '-' }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Diperbarui
                        </div>

                        <div class="info-value">
                            {{ $absensi->updated_at ?? '-' }}
                        </div>

                    </div>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>