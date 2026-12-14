<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Pengajuan Izin</title>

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

        .main {
            padding: 30px 35px;
        }

        /* ================= RESPONSIVE SHELL ================= */

        @media(max-width: 900px) {

            .sidebar {
                width: 200px;
            }

            .content {
                margin-left: 200px;
                width: calc(100% - 200px);
            }

            .main {
                padding: 25px;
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

            .profile-role {
                display: none;
            }
        }

        /* ================= HALAMAN IZIN (ASLI) ================= */

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .page-header h2 {
            margin: 0 0 7px;
            font-size: 22px;
        }

        .page-header p {
            margin: 0;
            color: #8293a8;
            font-size: 13px;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-primary {
            background: #075eb1;
            color: white;
        }

        .btn-secondary {
            background: #e9eef5;
            color: #16365c;
        }

        .panel {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,.04);
            overflow-x: auto;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #e6f8ef;
            color: #159447;
        }

        .alert-error {
            background: #ffe8e8;
            color: #c62828;
        }

        .izin-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .izin-table th {
            text-align: left;
            padding: 13px 10px;
            border-bottom: 1px solid #edf0f4;
            color: #8495a8;
            font-size: 11px;
        }

        .izin-table td {
            padding: 14px 10px;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .badge-diajukan {
            background: #fff4d6;
            color: #a66b00;
        }

        .badge-disetujui {
            background: #e6f8ef;
            color: #159447;
        }

        .badge-ditolak {
            background: #ffe9e9;
            color: #c62828;
        }

        .empty {
            text-align: center;
            padding: 50px;
            color: #8293a8;
        }

        .pagination-wrapper {
            margin-top: 20px;
        }

        @media(max-width:700px) {

            .page-header {
                flex-direction: column;
                align-items: flex-start;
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

            <a href="{{ route('peserta.izin.index') }}" class="active">
                📝 Pengajuan Izin
            </a>

            <a href="{{ route('peserta.log.index') }}">
                📖 Log Harian
            </a>

            <div class="menu-title">
                Akun
            </div>

            <a href="{{ route('profile.index') }}">
                ⚙️ Profil
            </a>

        </div>

        <!-- LOGOUT -->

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

                <h1>
                    Pengajuan Izin
                </h1>

                <p>
                    Ajukan dan pantau status izin Anda
                </p>

            </div>

            <div class="profile">

                <div class="avatar">
                    {{ strtoupper(substr($user->nama ?? 'P', 0, 1)) }}
                </div>

                <div>

                    <div class="profile-name">
                        {{ $user->nama ?? 'Peserta' }}
                    </div>

                    <div class="profile-role">
                        Peserta Magang
                    </div>

                </div>

            </div>

        </header>


        <!-- ================= MAIN ================= -->

        <section class="main">

            <!-- HEADER HALAMAN -->

            <div class="page-header">

                <div>

                    <h2>
                        Pengajuan Izin
                    </h2>

                    <p>
                        Riwayat pengajuan izin kamu
                    </p>

                </div>


                <a
                    href="{{ route('peserta.izin.create') }}"
                    class="btn btn-primary"
                >
                    + Ajukan Izin
                </a>

            </div>


            <!-- SUCCESS -->

            @if(session('success'))

                <div class="alert alert-success">

                    ✓ {{ session('success') }}

                </div>

            @endif


            <!-- ERROR -->

            @if(session('error'))

                <div class="alert alert-error">

                    {{ session('error') }}

                </div>

            @endif


            <!-- TABLE -->

            <div class="panel">

                <table class="izin-table">

                    <thead>

                        <tr>

                            <th>NO</th>

                            <th>JENIS IZIN</th>

                            <th>TANGGAL MULAI</th>

                            <th>TANGGAL SELESAI</th>

                            <th>ALASAN</th>

                            <th>STATUS</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($izin as $item)

                            <tr>

                                <td>

                                    {{
                                        $loop->iteration
                                        + (
                                            ($izin->currentPage() - 1)
                                            * $izin->perPage()
                                        )
                                    }}

                                </td>


                                <td>

                                    {{ $item->jenis_izin }}

                                </td>


                                <td>

                                    {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d-m-Y') }}

                                </td>


                                <td>

                                    {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d-m-Y') }}

                                </td>


                                <td>

                                    {{ $item->alasan }}

                                </td>


                                <td>

                                    @if($item->status === 'Diajukan')

                                        <span class="badge badge-diajukan">
                                            Diajukan
                                        </span>

                                    @elseif($item->status === 'Disetujui')

                                        <span class="badge badge-disetujui">
                                            Disetujui
                                        </span>

                                    @elseif($item->status === 'Ditolak')

                                        <span class="badge badge-ditolak">
                                            Ditolak
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="6"
                                    class="empty"
                                >

                                    Belum ada pengajuan izin.

                                    <br><br>

                                    <a
                                        href="{{ route('peserta.izin.create') }}"
                                        class="btn btn-primary"
                                    >
                                        Ajukan Izin
                                    </a>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>


                <div class="pagination-wrapper">

                    {{ $izin->links() }}

                </div>

            </div>

        </section>

    </main>

</div>

</body>

</html>
