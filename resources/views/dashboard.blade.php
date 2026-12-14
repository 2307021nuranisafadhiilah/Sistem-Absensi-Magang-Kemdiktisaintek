<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Dashboard - Absensi Magang
    </title>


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
        }


        .menu a:hover,
        .menu a.active {
            background: rgba(255, 255, 255, .15);
        }


        .logout {
            margin-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, .15);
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


        .logout button:hover {
            background: rgba(255, 255, 255, .10);
            border-radius: 9px;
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


        /* ================= PROFILE ================= */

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
            overflow: hidden;
            flex-shrink: 0;
            border: 2px solid #e7f1ff;
        }


        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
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


        .welcome {
            background: linear-gradient(110deg, #075eb1, #0878d4);
            color: white;
            padding: 30px;
            border-radius: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 30px rgba(0, 80, 160, .15);
            margin-bottom: 30px;
        }


        .welcome small {
            opacity: .85;
        }


        .welcome h2 {
            font-size: 27px;
            margin: 10px 0;
        }


        .welcome p {
            opacity: .9;
            font-size: 14px;
        }


        .date-box {
            background: rgba(255, 255, 255, .14);
            padding: 15px 20px;
            border-radius: 12px;
            text-align: center;
        }


        .date-box small {
            display: block;
            margin-bottom: 5px;
        }


        /* ================= STATISTIC ================= */

        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }


        .section-title h3 {
            font-size: 18px;
        }


        .year {
            font-size: 12px;
            color: #8293a8;
        }


        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 20px;
        }


        .card {
            background: white;
            border: 1px solid #e5ebf2;
            border-radius: 15px;
            padding: 22px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .025);
        }


        .card-label {
            color: #8495a8;
            font-size: 12px;
        }


        .card-value {
            font-size: 27px;
            font-weight: bold;
            margin-top: 22px;
            color: #123f6d;
        }


        .card-description {
            color: #8b9bad;
            font-size: 11px;
            margin-top: 5px;
        }


        .icon {
            float: right;
            width: 40px;
            height: 40px;
            background: #edf5ff;
            color: #075eb1;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }


        /* ================= LOWER ================= */

        .bottom {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 18px;
        }


        .panel {
            background: white;
            border: 1px solid #e5ebf2;
            border-radius: 15px;
            padding: 22px;
            overflow: hidden;
        }


        .panel h3 {
            margin-bottom: 20px;
        }


        /* ================= ABSENSI TERBARU ================= */

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }


        .panel-header-left {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }


        .panel-header-left h3 {
            margin-bottom: 0;
        }


        .panel-subtitle {
            color: #8b9bad;
            font-size: 11px;
        }


        .view-all {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 9px 14px;
            background: #edf5ff;
            color: #075eb1;
            border: 1px solid #d8eaff;
            border-radius: 8px;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
            transition: all .2s ease;
        }


        .view-all:hover {
            background: #075eb1;
            color: white;
            border-color: #075eb1;
            transform: translateY(-1px);
        }


        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }


        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }


        th {
            text-align: left;
            color: #8495a8;
            font-size: 11px;
            padding: 10px;
            border-bottom: 1px solid #edf0f4;
            white-space: nowrap;
        }


        td {
            padding: 12px 10px;
            font-size: 12px;
            border-bottom: 1px solid #edf0f4;
            white-space: nowrap;
        }


        td:first-child {
            white-space: normal;
            min-width: 170px;
        }


        tbody tr:hover {
            background: #f8fbff;
        }


        /* ================= STATUS ================= */

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #e6f8ef;
            color: #159447;
            font-size: 10px;
            font-weight: 600;
            text-transform: capitalize;
        }


        .status.izin,
        .status.menunggu {
            background: #fff3d8;
            color: #d18b00;
        }


        .status.alpha {
            background: #ffe5e5;
            color: #d33;
        }


        .status.hadir {
            background: #e6f8ef;
            color: #159447;
        }


        .status.terlambat {
            background: #fff3d8;
            color: #c87800;
        }


        .empty-data {
            text-align: center;
            color: #8b9bad;
            padding: 20px !important;
        }


        /* ================= QUICK ACTION ================= */

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }


        .quick-action {
            border: 1px solid #e5ebf2;
            border-radius: 12px;
            padding: 18px;
            text-decoration: none;
            color: #153e68;
            transition: .2s;
        }


        .quick-action:hover {
            border-color: #0b6fc8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 80, 160, .08);
        }


        .quick-icon {
            width: 38px;
            height: 38px;
            background: #edf5ff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }


        .quick-action strong {
            display: block;
            font-size: 12px;
        }


        .quick-action span {
            display: block;
            color: #8b9bad;
            font-size: 10px;
            margin-top: 5px;
        }


        /* ================= RESPONSIVE ================= */

        @media(max-width: 1100px) {

            .cards {
                grid-template-columns: repeat(2, 1fr);
            }


            .bottom {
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


            .page-title p {
                display: none;
            }


            .cards {
                grid-template-columns: 1fr;
            }


            .welcome {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }


            .date-box {
                width: 100%;
            }


            .panel-header {
                align-items: flex-start;
            }


            .view-all {
                padding: 8px 10px;
                font-size: 10px;
            }


            .panel-subtitle {
                font-size: 10px;
            }

        }

    </style>

</head>


<body>


<div class="layout">


    <!-- ===================================================== -->
    <!-- SIDEBAR -->
    <!-- ===================================================== -->

    <aside class="sidebar">


        <!-- ================= BRAND ================= -->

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


        <!-- ================= MENU ================= -->

        <div class="menu">


            <!-- ================= ADMIN ================= -->

            @if($user->role === 'admin')


                <div class="menu-title">
                    Menu Admin
                </div>


                <a
                    href="{{ route('dashboard') }}"
                    class="active"
                >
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


                <!-- ================= PESERTA ================= -->

                <div class="menu-title">
                    Menu Peserta
                </div>


                <a
                    href="{{ route('dashboard') }}"
                    class="active"
                >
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


            <!-- ================= AKUN ================= -->

            <div class="menu-title">
                Akun
            </div>


            <a href="{{ route('profile.index') }}">
                ⚙️ Profil
            </a>


        </div>


        <!-- ================= LOGOUT ================= -->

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



    <!-- ===================================================== -->
    <!-- CONTENT -->
    <!-- ===================================================== -->

    <main class="content">


        <!-- ================= TOPBAR ================= -->

        <header class="topbar">


            <div class="page-title">


                @if($user->role === 'admin')


                    <h1>
                        Dashboard Admin
                    </h1>


                    <p>
                        Pusat pengelolaan sistem absensi magang
                    </p>


                @else


                    <h1>
                        Dashboard Peserta
                    </h1>


                    <p>
                        Ringkasan aktivitas dan kehadiran Anda
                    </p>


                @endif


            </div>



            <!-- ================= PROFILE ================= -->

            <div class="profile">


                <div class="avatar">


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



        <!-- ================= MAIN ================= -->

        <section class="main">


            <!-- ================= WELCOME ================= -->

            <div class="welcome">


                <div>


                    <small>
                        Selamat datang kembali 👋
                    </small>


                    <h2>
                        Halo, {{ $user->name }}!
                    </h2>


                    <p>


                        @if($user->role === 'admin')


                            Kelola dan pantau aktivitas peserta magang melalui sistem ini.


                        @else


                            Semoga aktivitas magang hari ini berjalan lancar.


                        @endif


                    </p>


                </div>



                <div class="date-box">


                    <small>
                        Hari ini
                    </small>


                    <strong>
                        {{ now()->translatedFormat('l, d F Y') }}
                    </strong>


                </div>


            </div>



            <!-- ================================================= -->
            <!-- ADMIN -->
            <!-- ================================================= -->

            @if($user->role === 'admin')


                <!-- ================= RINGKASAN ================= -->

                <div class="section-title">


                    <h3>
                        Ringkasan Sistem
                    </h3>


                    <span class="year">
                        Tahun {{ now()->year }}
                    </span>


                </div>



                <!-- ================= CARDS ================= -->

                <div class="cards">


                    <!-- TOTAL PESERTA -->

                    <div class="card">


                        <div class="icon">
                            👥
                        </div>


                        <div class="card-label">
                            Total Peserta
                        </div>


                        <div class="card-value">
                            {{ $totalPeserta }}
                        </div>


                        <div class="card-description">
                            Peserta magang aktif
                        </div>


                    </div>



                    <!-- HADIR HARI INI -->

                    <div class="card">


                        <div class="icon">
                            ✓
                        </div>


                        <div class="card-label">
                            Hadir Hari Ini
                        </div>


                        <div class="card-value">
                            {{ $hadirHariIni }}
                        </div>


                        <div class="card-description">
                            Peserta sudah melakukan absensi
                        </div>


                    </div>



                    <!-- PENGAJUAN IZIN -->

                    <div class="card">


                        <div class="icon">
                            📝
                        </div>


                        <div class="card-label">
                            Pengajuan Izin
                        </div>


                        <div class="card-value">
                            {{ $pengajuanIzin }}
                        </div>


                        <div class="card-description">
                            Menunggu pemeriksaan
                        </div>


                    </div>



                    <!-- PERSENTASE -->

                    <div class="card">


                        <div class="icon">
                            %
                        </div>


                        <div class="card-label">
                            Persentase Hadir
                        </div>


                        <div class="card-value">
                            {{ $persentaseHadir }}%
                        </div>


                        <div class="card-description">
                            Kehadiran hari ini
                        </div>


                    </div>


                </div>



                <!-- ================================================= -->
                <!-- BOTTOM ADMIN -->
                <!-- ================================================= -->

                <div class="bottom">


                    <!-- ================================================= -->
                    <!-- ABSENSI TERBARU -->
                    <!-- ================================================= -->

                    <div class="panel">


                        <div class="panel-header">


                            <div class="panel-header-left">


                                <h3>
                                    Absensi Terbaru
                                </h3>


                                <span class="panel-subtitle">


                                    Menampilkan
                                    {{ $absensiTerbaru->count() }}
                                    dari
                                    {{ $totalAbsensi }}
                                    data absensi


                                </span>


                            </div>



                            <!-- LIHAT SEMUA -->

                            <a
                                href="{{ route('admin.absensi.index') }}"
                                class="view-all"
                            >

                                Lihat Semua →

                            </a>


                        </div>



                        <!-- ================= TABLE ================= -->

                        <div class="table-wrapper">


                            <table>


                                <thead>


                                    <tr>


                                        <th>
                                            PESERTA
                                        </th>


                                        <th>
                                            TANGGAL
                                        </th>


                                        <th>
                                            WAKTU
                                        </th>


                                        <th>
                                            STATUS
                                        </th>


                                    </tr>


                                </thead>



                                <tbody>


                                    @forelse($absensiTerbaru as $absensi)


                                        <tr>


                                            <!-- PESERTA -->

                                            <td>
                                                {{ $absensi->name }}
                                            </td>



                                            <!-- TANGGAL -->

                                            <td>


                                                @if($absensi->tanggal)


                                                    {{ \Carbon\Carbon::parse($absensi->tanggal)->translatedFormat('d F Y') }}


                                                @else


                                                    -


                                                @endif


                                            </td>



                                            <!-- WAKTU -->

                                            <td>


                                                @if($absensi->check_in)


                                                    {{ \Carbon\Carbon::parse($absensi->check_in)->format('H:i:s') }}


                                                @else


                                                    -


                                                @endif


                                            </td>



                                            <!-- STATUS -->

                                            <td>


                                                @php

                                                    $statusClass = strtolower(
                                                        $absensi->status ?? ''
                                                    );

                                                @endphp


                                                <span class="status {{ $statusClass }}">


                                                    {{ ucfirst($absensi->status ?? '-') }}


                                                </span>


                                            </td>


                                        </tr>


                                    @empty


                                        <tr>


                                            <td
                                                colspan="4"
                                                class="empty-data"
                                            >

                                                Belum ada data absensi.

                                            </td>


                                        </tr>


                                    @endforelse


                                </tbody>


                            </table>


                        </div>


                    </div>



                    <!-- ================================================= -->
                    <!-- AKSI CEPAT ADMIN -->
                    <!-- ================================================= -->

                    <div class="panel">


                        <h3>
                            Aksi Cepat
                        </h3>



                        <div class="quick-actions">


                            <!-- PESERTA -->

                            <a
                                href="{{ route('admin.peserta.index') }}"
                                class="quick-action"
                            >


                                <div class="quick-icon">
                                    👥
                                </div>


                                <strong>
                                    Peserta
                                </strong>


                                <span>
                                    Kelola peserta
                                </span>


                            </a>



                            <!-- ABSENSI -->

                            <a
                                href="{{ route('admin.absensi.index') }}"
                                class="quick-action"
                            >


                                <div class="quick-icon">
                                    ✓
                                </div>


                                <strong>
                                    Absensi
                                </strong>


                                <span>
                                    Pantau kehadiran
                                </span>


                            </a>



                            <!-- IZIN -->

                            <a
                                href="{{ route('admin.izin.index') }}"
                                class="quick-action"
                            >


                                <div class="quick-icon">
                                    📝
                                </div>


                                <strong>
                                    Izin
                                </strong>


                                <span>
                                    Periksa pengajuan
                                </span>


                            </a>



                            <!-- LAPORAN -->

                            <a
                                href="{{ route('admin.laporan.index') }}"
                                class="quick-action"
                            >


                                <div class="quick-icon">
                                    📊
                                </div>


                                <strong>
                                    Laporan
                                </strong>


                                <span>
                                    Lihat laporan
                                </span>


                            </a>


                        </div>


                    </div>


                </div>



            <!-- ================================================= -->
            <!-- PESERTA -->
            <!-- ================================================= -->

            @else


                <!-- ================= RINGKASAN KEHADIRAN ================= -->

                <div class="section-title">


                    <h3>
                        Ringkasan Kehadiran
                    </h3>


                    <span class="year">
                        Tahun {{ now()->year }}
                    </span>


                </div>



                <!-- ================= CARDS PESERTA ================= -->

                <div class="cards">


                    <!-- TOTAL HADIR -->

                    <div class="card">


                        <div class="icon">
                            ✓
                        </div>


                        <div class="card-label">
                            Total Hadir
                        </div>


                        <div class="card-value">
                            {{ $totalHadir }}
                        </div>


                        <div class="card-description">
                            Hari kehadiran
                        </div>


                    </div>



                    <!-- TOTAL IZIN -->

                    <div class="card">


                        <div class="icon">
                            📝
                        </div>


                        <div class="card-label">
                            Total Izin
                        </div>


                        <div class="card-value">
                            {{ $totalIzin }}
                        </div>


                        <div class="card-description">
                            Pengajuan izin
                        </div>


                    </div>



                    <!-- TIDAK HADIR -->

                    <div class="card">


                        <div class="icon">
                            —
                        </div>


                        <div class="card-label">
                            Tidak Hadir
                        </div>


                        <div class="card-value">
                            {{ $totalTidakHadir }}
                        </div>


                        <div class="card-description">
                            Tanpa keterangan
                        </div>


                    </div>



                    <!-- PERSENTASE -->

                    <div class="card">


                        <div class="icon">
                            %
                        </div>


                        <div class="card-label">
                            Persentase
                        </div>


                        <div class="card-value">
                            {{ $persentase }}%
                        </div>


                        <div class="card-description">
                            Tingkat kehadiran
                        </div>


                    </div>


                </div>



                <!-- ================================================= -->
                <!-- BOTTOM PESERTA -->
                <!-- ================================================= -->

                <div class="bottom">


                    <!-- ================================================= -->
                    <!-- AKTIVITAS TERBARU -->
                    <!-- ================================================= -->

                    <div class="panel">


                        <h3>
                            Aktivitas Terbaru
                        </h3>


                        <div class="table-wrapper">


                            <table>


                                <thead>


                                    <tr>


                                        <th>
                                            AKTIVITAS
                                        </th>


                                        <th>
                                            TANGGAL
                                        </th>


                                        <th>
                                            WAKTU
                                        </th>


                                        <th>
                                            STATUS
                                        </th>


                                    </tr>


                                </thead>



                                <tbody>


                                    @forelse($aktivitasTerbaru as $aktivitas)


                                        <tr>


                                            <!-- AKTIVITAS -->

                                            <td>
                                                Kehadiran
                                            </td>



                                            <!-- TANGGAL -->

                                            <td>


                                                @if($aktivitas->tanggal)


                                                    {{ \Carbon\Carbon::parse($aktivitas->tanggal)->translatedFormat('d F Y') }}


                                                @else


                                                    -


                                                @endif


                                            </td>



                                            <!-- WAKTU -->

                                            <td>


                                                @if($aktivitas->check_in)


                                                    {{ \Carbon\Carbon::parse($aktivitas->check_in)->format('H:i:s') }}


                                                @else


                                                    -


                                                @endif


                                            </td>



                                            <!-- STATUS -->

                                            <td>


                                                @php

                                                    $statusClass = strtolower(
                                                        $aktivitas->status ?? ''
                                                    );

                                                @endphp


                                                <span class="status {{ $statusClass }}">


                                                    {{ ucfirst($aktivitas->status ?? '-') }}


                                                </span>


                                            </td>


                                        </tr>


                                    @empty


                                        <tr>


                                            <td
                                                colspan="4"
                                                class="empty-data"
                                            >

                                                Belum ada aktivitas.

                                            </td>


                                        </tr>


                                    @endforelse


                                </tbody>


                            </table>


                        </div>


                    </div>



                    <!-- ================================================= -->
                    <!-- AKSI CEPAT PESERTA -->
                    <!-- ================================================= -->

                    <div class="panel">


                        <h3>
                            Aksi Cepat
                        </h3>


                        <div class="quick-actions">


                            <!-- ABSEN -->

                            <a
                                href="{{ route('peserta.absensi.index') }}"
                                class="quick-action"
                            >


                                <div class="quick-icon">
                                    ✓
                                </div>


                                <strong>
                                    Absen Hari Ini
                                </strong>


                                <span>
                                    Catat kehadiran
                                </span>


                            </a>



                            <!-- AJUKAN IZIN -->

                            <a
                                href="{{ route('peserta.izin.create') }}"
                                class="quick-action"
                            >


                                <div class="quick-icon">
                                    📝
                                </div>


                                <strong>
                                    Ajukan Izin
                                </strong>


                                <span>
                                    Buat pengajuan izin
                                </span>


                            </a>



                            <!-- RIWAYAT ABSENSI -->

                            <a
                                href="{{ route('peserta.riwayat.index') }}"
                                class="quick-action"
                            >


                                <div class="quick-icon">
                                    🕘
                                </div>


                                <strong>
                                    Riwayat Absensi
                                </strong>


                                <span>
                                    Lihat riwayat kehadiran
                                </span>


                            </a>



                            <!-- LOG HARIAN -->

                            <a
                                href="{{ route('peserta.log.create') }}"
                                class="quick-action"
                            >


                                <div class="quick-icon">
                                    📖
                                </div>


                                <strong>
                                    Log Harian
                                </strong>


                                <span>
                                    Catat aktivitas magang
                                </span>


                            </a>


                        </div>


                    </div>


                </div>


            @endif


        </section>


    </main>


</div>


</body>

</html>