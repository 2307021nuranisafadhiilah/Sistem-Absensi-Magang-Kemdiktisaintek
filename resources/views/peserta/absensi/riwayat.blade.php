<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Absensi - Absensi Magang</title>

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

        /* ================= MAIN ================= */

        .main {
            padding: 30px 35px;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header-section h2 {
            font-size: 22px;
            color: #16365c;
        }

        .header-section p {
            color: #8293a8;
            font-size: 13px;
            margin-top: 6px;
        }

        .back-button {
            background: #075eb1;
            color: white;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 8px;
            font-size: 13px;
        }

        .back-button:hover {
            background: #064f95;
        }

        /* ================= CARD ================= */

        .panel {
            background: white;
            border: 1px solid #e5ebf2;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,.025);
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .panel-header h3 {
            font-size: 17px;
        }

        .total {
            font-size: 12px;
            color: #8293a8;
        }

        /* ================= TABLE ================= */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th {
            text-align: left;
            color: #8495a8;
            font-size: 11px;
            padding: 13px 12px;
            border-bottom: 1px solid #edf0f4;
            background: #fafcff;
        }

        td {
            padding: 15px 12px;
            font-size: 13px;
            border-bottom: 1px solid #edf0f4;
        }

        tbody tr:hover {
            background: #f8fbff;
        }

        /* ================= STATUS ================= */

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .status.hadir {
            background: #e6f8ef;
            color: #159447;
        }

        .status.izin {
            background: #fff3d8;
            color: #d18b00;
        }

        .status.alpha {
            background: #ffe5e5;
            color: #d33;
        }

        .status.pending {
            background: #fff3d8;
            color: #d18b00;
        }

        .status.default {
            background: #edf5ff;
            color: #075eb1;
        }

        .empty-data {
            text-align: center;
            color: #8b9bad;
            padding: 40px !important;
        }

        /* ================= PAGINATION ================= */

        .pagination-wrapper {
            margin-top: 25px;
            display: flex;
            justify-content: center;
        }

        .pagination-wrapper nav {
            display: flex;
            justify-content: center;
        }

        .pagination-wrapper svg {
            width: 18px;
            height: 18px;
        }

        .pagination-wrapper a,
        .pagination-wrapper span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            margin: 0 3px;
            border: 1px solid #e1e7ee;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
            color: #075eb1;
            background: white;
        }

        .pagination-wrapper span[aria-current="page"] {
            background: #075eb1;
            color: white;
            border-color: #075eb1;
        }

        .pagination-wrapper span[aria-disabled="true"] {
            color: #aaa;
            background: #f5f5f5;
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

            .header-section {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .back-button {
                width: 100%;
                text-align: center;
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

            <a href="{{ route('peserta.riwayat.index') }}" class="active">
                🕘 Riwayat Absensi
            </a>

            <a href="{{ route('peserta.izin.index') }}">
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
                    Riwayat Absensi
                </h1>

                <p>
                    Riwayat kehadiran Anda selama mengikuti kegiatan magang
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

            <div class="header-section">

                <div>

                    <h2>
                        Riwayat Kehadiran
                    </h2>

                    <p>
                        Berikut adalah daftar absensi yang telah Anda lakukan.
                    </p>

                </div>

                <a
                    href="{{ route('peserta.absensi.index') }}"
                    class="back-button"
                >
                    ← Kembali ke Absensi
                </a>

            </div>


            <!-- ================= TABLE ================= -->

            <div class="panel">

                <div class="panel-header">

                    <h3>
                        Data Absensi
                    </h3>

                    <span class="total">
                        Total data:
                        {{ $riwayat->total() }}
                    </span>

                </div>


                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>

                                <th>
                                    NO
                                </th>

                                <th>
                                    TANGGAL
                                </th>

                                <th>
                                    CHECK IN
                                </th>

                                <th>
                                    CHECK OUT
                                </th>

                                <th>
                                    STATUS
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse($riwayat as $index => $data)

                                <tr>

                                    <td>
                                        {{ $riwayat->firstItem() + $index }}
                                    </td>

                                    <td>

                                        {{ \Carbon\Carbon::parse($data->tanggal)->translatedFormat('d F Y') }}

                                    </td>

                                    <td>

                                        {{ $data->check_in ?? '-' }}

                                    </td>

                                    <td>

                                        {{ $data->check_out ?? '-' }}

                                    </td>

                                    <td>

                                        @php

                                            $status = strtolower(
                                                $data->status ?? ''
                                            );

                                            $statusClass = match($status) {

                                                'hadir' => 'hadir',

                                                'izin' => 'izin',

                                                'alpha' => 'alpha',

                                                'pending' => 'pending',

                                                default => 'default'

                                            };

                                        @endphp

                                        <span class="status {{ $statusClass }}">

                                            {{ ucfirst($data->status ?? 'Belum ada status') }}

                                        </span>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="5"
                                        class="empty-data"
                                    >

                                        📭

                                        <br><br>

                                        Belum ada riwayat absensi.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                <!-- ================= PAGINATION ================= -->

                @if($riwayat->hasPages())

                    <div class="pagination-wrapper">

                        {{ $riwayat->links() }}

                    </div>

                @endif

            </div>

        </section>

    </main>

</div>

</body>

</html>