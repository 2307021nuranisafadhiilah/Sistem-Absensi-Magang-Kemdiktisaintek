<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Absensi Magang')</title>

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
            z-index: 1000;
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
            flex-shrink: 0;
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
            border-radius: 9px;
        }

        .logout button:hover {
            background: rgba(255, 255, 255, .10);
        }

        /* ================= CONTENT ================= */

        .content {
            margin-left: 240px;
            width: calc(100% - 240px);
            min-height: 100vh;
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
            color: #16365c;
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

        /* ================= PAGE CONTENT ================= */

        .main {
            padding: 30px 35px;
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

        }
    </style>

    @stack('styles')
</head>

<body>

@php
    $user = auth()->user();
@endphp

<div class="layout">

    <!-- ===================================================== -->
    <!-- SIDEBAR -->
    <!-- ===================================================== -->

    <aside class="sidebar">

        <!-- LOGO -->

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


        <!-- MENU -->

        <div class="menu">

            @if($user->role === 'admin')

                <div class="menu-title">
                    Menu Admin
                </div>

                <a
                    href="{{ route('dashboard') }}"
                    class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
                >
                    🏠 Dashboard
                </a>

                <a
                    href="{{ route('admin.peserta.index') }}"
                    class="{{ request()->routeIs('admin.peserta.*') ? 'active' : '' }}"
                >
                    👥 Data Peserta
                </a>

                <a
                    href="{{ route('admin.absensi.index') }}"
                    class="{{ request()->routeIs('admin.absensi.*') ? 'active' : '' }}"
                >
                    ✓ Data Absensi
                </a>

                <a
                    href="{{ route('admin.izin.index') }}"
                    class="{{ request()->routeIs('admin.izin.*') ? 'active' : '' }}"
                >
                    📝 Pengajuan Izin
                </a>

                <a
                    href="{{ route('admin.log.index') }}"
                    class="{{ request()->routeIs('admin.log.*') ? 'active' : '' }}"
                >
                    📖 Log Harian
                </a>

                <a
                    href="{{ route('admin.laporan.index') }}"
                    class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}"
                >
                    📊 Laporan
                </a>

            @else

                <div class="menu-title">
                    Menu Peserta
                </div>

                <a
                    href="{{ route('dashboard') }}"
                    class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
                >
                    🏠 Dashboard
                </a>

                <a
                    href="{{ route('peserta.absensi.index') }}"
                    class="{{ request()->routeIs('peserta.absensi.*') ? 'active' : '' }}"
                >
                    ✓ Absensi
                </a>

                <a
                    href="{{ route('peserta.riwayat.index') }}"
                    class="{{ request()->routeIs('peserta.riwayat.*') ? 'active' : '' }}"
                >
                    🕘 Riwayat Absensi
                </a>

                <a
                    href="{{ route('peserta.izin.index') }}"
                    class="{{ request()->routeIs('peserta.izin.*') ? 'active' : '' }}"
                >
                    📝 Pengajuan Izin
                </a>

                <a
                    href="{{ route('peserta.log.index') }}"
                    class="{{ request()->routeIs('peserta.log.*') ? 'active' : '' }}"
                >
                    📖 Log Harian
                </a>

            @endif


            <!-- AKUN -->

            <div class="menu-title">
                Akun
            </div>

            <a
                href="{{ route('profile.index') }}"
                class="{{ request()->routeIs('profile.*') ? 'active' : '' }}"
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


    <!-- ===================================================== -->
    <!-- CONTENT -->
    <!-- ===================================================== -->

    <main class="content">

        <!-- TOPBAR -->

        <header class="topbar">

            <div class="page-title">

                <h1>
                    @yield('page-title', 'Absensi Magang')
                </h1>

                <p>
                    @yield('page-description', 'Sistem absensi magang')
                </p>

            </div>


            <!-- PROFILE -->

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


        <!-- ================================================= -->
        <!-- ISI HALAMAN -->
        <!-- ================================================= -->

        <section class="main">

            @yield('content')

        </section>

    </main>

</div>

@stack('scripts')

</body>
</html>