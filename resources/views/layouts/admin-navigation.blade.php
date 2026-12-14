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

        @if(Auth::user()->role === 'admin')

            <!-- ================= ADMIN ================= -->

            <div class="menu-title">
                Menu Admin
            </div>

            <a
                href="{{ route('dashboard') }}"
                class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
            >
                🏠
                <span>Dashboard</span>
            </a>

            <a
                href="{{ route('admin.peserta.index') }}"
                class="{{ request()->routeIs('admin.peserta.*') ? 'active' : '' }}"
            >
                👥
                <span>Data Peserta</span>
            </a>

            <a
                href="{{ route('admin.absensi.index') }}"
                class="{{ request()->routeIs('admin.absensi.*') ? 'active' : '' }}"
            >
                ✓
                <span>Data Absensi</span>
            </a>

            <a
                href="{{ route('admin.izin.index') }}"
                class="{{ request()->routeIs('admin.izin.*') ? 'active' : '' }}"
            >
                📝
                <span>Pengajuan Izin</span>
            </a>

            <a
                href="{{ route('admin.log.index') }}"
                class="{{ request()->routeIs('admin.log.*') ? 'active' : '' }}"
            >
                📖
                <span>Log Harian</span>
            </a>

            <a
                href="{{ route('admin.laporan.index') }}"
                class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}"
            >
                📊
                <span>Laporan</span>
            </a>


        @else

            <!-- ================= PESERTA ================= -->

            <div class="menu-title">
                Menu Peserta
            </div>

            <a
                href="{{ route('dashboard') }}"
                class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
            >
                🏠
                <span>Dashboard</span>
            </a>

            <a
                href="{{ route('peserta.absensi.index') }}"
                class="{{ request()->routeIs('peserta.absensi.*') ? 'active' : '' }}"
            >
                ✓
                <span>Absensi</span>
            </a>

            <a
                href="{{ route('peserta.riwayat.index') }}"
                class="{{ request()->routeIs('peserta.riwayat.*') ? 'active' : '' }}"
            >
                🕘
                <span>Riwayat Absensi</span>
            </a>

            <a
                href="{{ route('peserta.izin.index') }}"
                class="{{ request()->routeIs('peserta.izin.*') ? 'active' : '' }}"
            >
                📝
                <span>Pengajuan Izin</span>
            </a>

            <a
                href="{{ route('peserta.log.index') }}"
                class="{{ request()->routeIs('peserta.log.*') ? 'active' : '' }}"
            >
                📖
                <span>Log Harian</span>
            </a>

        @endif


        <!-- ================= AKUN ================= -->

        <div class="menu-title">
            Akun
        </div>

        <a
            href="{{ route('profile.index') }}"
            class="{{ request()->routeIs('profile.*') ? 'active' : '' }}"
        >
            ⚙️
            <span>Profil</span>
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