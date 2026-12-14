<style>
    /* =====================================================
       SIDEBAR
    ===================================================== */

    .sidebar {
        width: 240px;
        min-width: 240px;
        height: 100vh;

        background: linear-gradient(
            180deg,
            #07549a 0%,
            #003f7d 100%
        );

        color: white;

        position: fixed;
        left: 0;
        top: 0;
        bottom: 0;

        padding: 20px 16px;

        overflow-y: auto;

        z-index: 9999;

        box-sizing: border-box;
    }


    /* =====================================================
       BRAND
    ===================================================== */

    .sidebar .brand {
        display: flex;
        align-items: center;

        gap: 12px;

        padding: 10px;

        margin-bottom: 25px;
    }


    .sidebar .brand-logo {
        width: 48px;
        height: 48px;

        min-width: 48px;

        background: white;

        border-radius: 12px;

        display: flex;
        align-items: center;
        justify-content: center;

        overflow: hidden;

        flex-shrink: 0;
    }


    .sidebar .brand-logo img {
        width: 100%;
        height: 100%;

        object-fit: contain;

        display: block;
    }


    /* Jika logo gagal dimuat */
    .sidebar .brand-logo .logo-fallback {
        width: 100%;
        height: 100%;

        display: flex;
        align-items: center;
        justify-content: center;

        color: #07549a;

        font-size: 24px;
        font-weight: bold;
    }


    .sidebar .brand-title {
        font-size: 16px;

        font-weight: bold;

        color: white;

        white-space: nowrap;
    }


    .sidebar .brand-subtitle {
        font-size: 11px;

        margin-top: 4px;

        color: #d8ebff;

        white-space: nowrap;
    }


    /* =====================================================
       MENU TITLE
    ===================================================== */

    .sidebar .menu-title {
        font-size: 11px;

        color: #b9d8f5;

        margin: 20px 12px 10px;

        text-transform: uppercase;

        letter-spacing: 1px;
    }


    /* =====================================================
       MENU
    ===================================================== */

    .sidebar .menu {
        display: block;

        width: 100%;
    }


    .sidebar .menu a {
        display: flex;

        align-items: center;

        width: 100%;

        gap: 10px;

        padding: 12px;

        margin-bottom: 5px;

        color: white;

        text-decoration: none;

        border-radius: 9px;

        font-size: 14px;

        line-height: 1.4;

        transition: all .2s ease;

        box-sizing: border-box;
    }


    .sidebar .menu a:hover {
        background: rgba(255, 255, 255, .12);

        color: white;

        transform: translateX(2px);
    }


    .sidebar .menu a.active {
        background: rgba(255, 255, 255, .18);

        color: white;

        font-weight: 600;
    }


    .sidebar .menu a .menu-icon {
        width: 18px;
        min-width: 18px;

        text-align: center;

        font-size: 14px;
    }


    /* =====================================================
       LOGOUT
    ===================================================== */

    .sidebar .logout {
        margin-top: 30px;

        padding-top: 20px;

        border-top: 1px solid rgba(255, 255, 255, .15);
    }


    .sidebar .logout form {
        width: 100%;
    }


    .sidebar .logout button {
        width: 100%;

        display: flex;

        align-items: center;

        gap: 10px;

        background: transparent;

        border: none;

        color: white;

        text-align: left;

        cursor: pointer;

        padding: 12px;

        border-radius: 9px;

        font-size: 14px;

        transition: all .2s ease;
    }


    .sidebar .logout button:hover {
        background: rgba(255, 255, 255, .10);
    }


    /* =====================================================
       SCROLLBAR SIDEBAR
    ===================================================== */

    .sidebar::-webkit-scrollbar {
        width: 5px;
    }


    .sidebar::-webkit-scrollbar-track {
        background: transparent;
    }


    .sidebar::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,.25);

        border-radius: 10px;
    }


    /* =====================================================
       MOBILE
    ===================================================== */

    @media(max-width: 600px) {

        .sidebar {
            width: 220px;

            min-width: 220px;
        }

    }
</style>


<aside class="sidebar">

    {{-- =================================================
         BRAND
    ================================================== --}}

    <div class="brand">

        <div class="brand-logo">

            @if(file_exists(public_path('images/tutwuri.png')))

                <img
                    src="{{ asset('images/tutwuri.png') }}"
                    alt="Tut Wuri Handayani"
                >

            @else

                <div class="logo-fallback">
                    T
                </div>

            @endif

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


    {{-- =================================================
         MENU
    ================================================== --}}

    <div class="menu">

        {{-- =================================================
             ADMIN
        ================================================== --}}

        @if(auth()->check() && auth()->user()->role === 'admin')

            <div class="menu-title">
                Menu Admin
            </div>


            {{-- DASHBOARD --}}

            <a
                href="{{ route('dashboard') }}"
                class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
            >

                <span class="menu-icon">🏠</span>

                <span>
                    Dashboard
                </span>

            </a>


            {{-- DATA PESERTA --}}

            <a
                href="{{ route('admin.peserta.index') }}"
                class="{{ request()->routeIs('admin.peserta.*') ? 'active' : '' }}"
            >

                <span class="menu-icon">👥</span>

                <span>
                    Data Peserta
                </span>

            </a>


            {{-- DATA ABSENSI --}}

            <a
                href="{{ route('admin.absensi.index') }}"
                class="{{ request()->routeIs('admin.absensi.*') ? 'active' : '' }}"
            >

                <span class="menu-icon">✓</span>

                <span>
                    Data Absensi
                </span>

            </a>


            {{-- PENGAJUAN IZIN --}}

            <a
                href="{{ route('admin.izin.index') }}"
                class="{{ request()->routeIs('admin.izin.*') ? 'active' : '' }}"
            >

                <span class="menu-icon">📝</span>

                <span>
                    Pengajuan Izin
                </span>

            </a>


            {{-- LOG HARIAN --}}

            <a
                href="{{ route('admin.log.index') }}"
                class="{{ request()->routeIs('admin.log.*') ? 'active' : '' }}"
            >

                <span class="menu-icon">📖</span>

                <span>
                    Log Harian
                </span>

            </a>


            {{-- LAPORAN --}}

            <a
                href="{{ route('admin.laporan.index') }}"
                class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}"
            >

                <span class="menu-icon">📊</span>

                <span>
                    Laporan
                </span>

            </a>


        {{-- =================================================
             PESERTA
        ================================================== --}}

        @elseif(auth()->check())

            <div class="menu-title">
                Menu Peserta
            </div>


            {{-- DASHBOARD --}}

            <a
                href="{{ route('dashboard') }}"
                class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
            >

                <span class="menu-icon">🏠</span>

                <span>
                    Dashboard
                </span>

            </a>


            {{-- ABSENSI --}}

            <a
                href="{{ route('peserta.absensi.index') }}"
                class="{{ request()->routeIs('peserta.absensi.*') ? 'active' : '' }}"
            >

                <span class="menu-icon">✓</span>

                <span>
                    Absensi
                </span>

            </a>


            {{-- RIWAYAT ABSENSI --}}

            <a
                href="{{ route('peserta.riwayat.index') }}"
                class="{{ request()->routeIs('peserta.riwayat.*') ? 'active' : '' }}"
            >

                <span class="menu-icon">🕘</span>

                <span>
                    Riwayat Absensi
                </span>

            </a>


            {{-- PENGAJUAN IZIN --}}

            <a
                href="{{ route('peserta.izin.index') }}"
                class="{{ request()->routeIs('peserta.izin.*') ? 'active' : '' }}"
            >

                <span class="menu-icon">📝</span>

                <span>
                    Pengajuan Izin
                </span>

            </a>


            {{-- LOG HARIAN --}}

            <a
                href="{{ route('peserta.log.index') }}"
                class="{{ request()->routeIs('peserta.log.*') ? 'active' : '' }}"
            >

                <span class="menu-icon">📖</span>

                <span>
                    Log Harian
                </span>

            </a>

        @endif


        {{-- =================================================
             AKUN
        ================================================== --}}

        @if(auth()->check())

            <div class="menu-title">
                Akun
            </div>


            {{-- PROFIL --}}

            <a
                href="{{ route('profile.index') }}"
                class="{{ request()->routeIs('profile.*') ? 'active' : '' }}"
            >

                <span class="menu-icon">⚙️</span>

                <span>
                    Profil
                </span>

            </a>

        @endif

    </div>


    {{-- =================================================
         LOGOUT
    ================================================== --}}

    @if(auth()->check())

        <div class="logout">

            <form
                action="{{ route('logout') }}"
                method="POST"
            >

                @csrf

                <button type="submit">

                    <span class="menu-icon">←</span>

                    <span>
                        Keluar
                    </span>

                </button>

            </form>

        </div>

    @endif


</aside>