<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>Absensi Peserta - Absensi Magang</title>


    <style>

        /* =========================================================
           RESET
        ========================================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }


        html,
        body {
            width: 100%;
            min-height: 100%;
        }


        body {
            background: #f3f6fa;
            color: #16365c;
        }


        /* =========================================================
           LAYOUT
        ========================================================= */

        .layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }


        /* =========================================================
           SIDEBAR
        ========================================================= */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;

            width: 240px;
            min-width: 240px;

            background: linear-gradient(
                180deg,
                #07549a 0%,
                #064d8e 50%,
                #003f7d 100%
            );

            color: white;

            padding: 20px 16px;

            overflow-y: auto;

            z-index: 1000;
        }


        .brand {
            display: flex;
            align-items: center;
            gap: 12px;

            padding: 8px 10px 22px;

            margin-bottom: 15px;

            border-bottom:
                1px solid rgba(255,255,255,.13);
        }


        .brand-logo {
            width: 46px;
            height: 46px;

            flex-shrink: 0;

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
            font-size: 15px;
            font-weight: 700;

            line-height: 1.3;
        }


        .brand-subtitle {
            font-size: 10px;

            margin-top: 3px;

            opacity: .78;
        }


        .menu-title {
            font-size: 10px;

            color: #bcd8f3;

            margin:
                22px 10px 9px;

            text-transform: uppercase;

            letter-spacing: 1px;

            font-weight: 600;
        }


        .menu a {
            display: flex;
            align-items: center;

            gap: 10px;

            width: 100%;

            padding: 11px 12px;

            margin-bottom: 5px;

            color: white;

            text-decoration: none;

            border-radius: 9px;

            font-size: 13px;

            transition: .2s ease;
        }


        .menu a:hover {
            background:
                rgba(255,255,255,.10);
        }


        .menu a.active {
            background:
                rgba(255,255,255,.18);

            box-shadow:
                inset 3px 0 0 white;
        }


        .logout {
            margin-top: 25px;

            padding-top: 18px;

            border-top:
                1px solid rgba(255,255,255,.15);
        }


        .logout button {
            width: 100%;

            background: transparent;

            border: none;

            color: white;

            text-align: left;

            cursor: pointer;

            padding: 11px 12px;

            font-size: 13px;

            border-radius: 9px;

            transition: .2s ease;
        }


        .logout button:hover {
            background:
                rgba(255,255,255,.10);
        }


        /* =========================================================
           CONTENT
        ========================================================= */

        .content {
            width: calc(100% - 240px);

            min-height: 100vh;

            margin-left: 240px;

            display: flex;

            flex-direction: column;
        }


        /* =========================================================
           TOPBAR
        ========================================================= */

        .topbar {
            width: 100%;

            min-height: 74px;

            background: white;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 0 35px;

            border-bottom:
                1px solid #e7edf4;

            flex-shrink: 0;
        }


        .page-title h1 {
            font-size: 22px;

            font-weight: 700;

            color: #173b63;
        }


        .page-title p {
            color: #8293a8;

            font-size: 12px;

            margin-top: 4px;
        }


        .profile {
            display: flex;

            align-items: center;

            gap: 10px;
        }


        .avatar {
            width: 38px;
            height: 38px;

            border-radius: 50%;

            background: #e7f1ff;

            color: #0767c8;

            display: flex;

            align-items: center;

            justify-content: center;

            font-weight: 700;

            font-size: 13px;
        }


        .profile-name {
            font-weight: 700;

            font-size: 13px;

            color: #243f5d;
        }


        .profile-role {
            font-size: 10px;

            color: #8a99aa;

            margin-top: 2px;
        }


        /* =========================================================
           MAIN
        ========================================================= */

        .main {
            width: 100%;

            padding:
                30px 35px 45px;
        }


        /* =========================================================
           CONTAINER
        ========================================================= */

        .container {
            width: 100%;

            max-width: 1250px;

            margin: 0 auto;
        }


        /* =========================================================
           PAGE HEADER
        ========================================================= */

        .page-header {
            width: 100%;

            margin-bottom: 22px;
        }


        .page-header h2 {
            font-size: 21px;

            font-weight: 700;

            color: #16365c;

            margin-bottom: 5px;
        }


        .page-header p {
            color: #8293a8;

            font-size: 12px;
        }


        /* =========================================================
           CARD
        ========================================================= */

        .card {
            width: 100%;

            background: white;

            border:
                1px solid #e8edf3;

            border-radius: 16px;

            padding: 24px;

            margin-bottom: 18px;

            box-shadow:
                0 4px 16px
                rgba(30,70,110,.05);
        }


        .card h2 {
            color: #173b63;

            font-size: 18px;

            font-weight: 700;
        }


        /* =========================================================
           ALERT
        ========================================================= */

        .alert {
            width: 100%;

            padding:
                13px 16px;

            border-radius: 10px;

            margin-bottom: 18px;

            font-size: 13px;

            border:
                1px solid transparent;
        }


        .alert-success {
            background: #e9f8f0;

            color: #16894a;

            border-color: #ccefdc;
        }


        .alert-error {
            background: #fff0f0;

            color: #c62828;

            border-color: #ffd4d4;
        }


        /* =========================================================
           INFO LOKASI
        ========================================================= */

        .info {
            width: 100%;

            background: #edf5ff;

            border:
                1px solid #dcecff;

            border-radius: 13px;

            padding: 19px 20px;

            margin-bottom: 16px;

            color: #24486e;

            line-height: 1.6;
        }


        .info strong {
            display: block;

            margin-bottom: 5px;

            color: #123e6b;

            font-size: 14px;
        }


        /* =========================================================
           LOCATION STATUS
        ========================================================= */

        .location-status {
            width: 100%;

            margin-top: 14px;

            padding:
                13px 15px;

            border-radius: 10px;

            font-size: 12px;

            line-height: 1.6;

            border:
                1px solid transparent;
        }


        .location-status.inside {
            background: #e7f8ef;

            color: #159447;

            border-color: #ccefdc;
        }


        .location-status.outside {
            background: #ffeded;

            color: #c62828;

            border-color: #ffd3d3;
        }


        .location-status.loading {
            background: #fff8e8;

            color: #8a6200;

            border-color: #f5e4b5;
        }


        .location-coordinate {
            margin-top: 5px;

            font-size: 11px;

            opacity: .9;
        }


        .location-refresh {
            margin-top: 10px;

            border: none;

            background: transparent;

            color: #075eb1;

            font-size: 11px;

            cursor: pointer;

            padding: 3px 0;
        }


        .location-refresh:hover {
            text-decoration: underline;
        }


        /* =========================================================
           WARNING
        ========================================================= */

        .warning {
            width: 100%;

            background: #fff8e6;

            color: #8a6200;

            border:
                1px solid #f5e6bd;

            padding:
                13px 15px;

            border-radius: 10px;

            font-size: 11px;

            line-height: 1.6;
        }


        /* =========================================================
           STATUS ABSENSI
        ========================================================= */

        .status-box {
            width: 100%;

            text-align: center;

            padding: 17px 20px;

            background: #f7f9fc;

            border:
                1px solid #edf1f5;

            border-radius: 11px;

            margin-top: 13px;

            font-size: 13px;
        }


        .status-hadir {
            color: #159447;

            font-weight: 700;
        }


        .status-belum {
            color: #c77d00;

            font-weight: 700;
        }


        .data-row {
            width: 100%;

            display: flex;

            justify-content: space-between;

            align-items: center;

            padding: 13px 2px;

            border-bottom:
                1px solid #edf0f4;

            font-size: 13px;
        }


        .data-row:last-child {
            border-bottom: none;
        }


        .data-label {
            color: #8293a8;
        }


        .data-value {
            color: #16365c;

            font-weight: 700;
        }


        /* =========================================================
           CAMERA
        ========================================================= */

        .camera-box {
            display: none;

            width: 100%;

            text-align: center;
        }


        .camera-box.active {
            display: block;
        }


        .camera-wrapper {
            position: relative;

            width: 100%;

            max-width: 650px;

            margin:
                20px auto 0;

            overflow: hidden;

            border-radius: 16px;

            background: #101820;
        }


        video {
            display: block;

            width: 100%;

            max-width: 650px;

            border-radius: 16px;

            background: #101820;

            transform:
                scaleX(-1);
        }


        #faceOverlay {
            position: absolute;

            left: 0;

            top: 0;

            width: 100%;

            height: 100%;

            pointer-events: none;
        }


        canvas#canvas {
            display: none;
        }


        .face-status {
            width: 100%;

            margin-top: 14px;

            padding: 12px 14px;

            border-radius: 10px;

            background: #fff8e6;

            color: #8a6200;

            font-size: 12px;

            font-weight: 600;

            line-height: 1.5;
        }


        .face-status.success {
            background: #e6f8ef;

            color: #159447;
        }


        .face-status.error {
            background: #ffe9e9;

            color: #c62828;
        }


        .face-status.loading {
            background: #eef6ff;

            color: #075eb1;
        }


        /* =========================================================
           BUTTON
        ========================================================= */

        .btn {
            width: 100%;

            border: none;

            border-radius: 10px;

            padding:
                14px 18px;

            font-size: 13px;

            font-weight: 700;

            cursor: pointer;

            margin-top: 14px;

            transition:
                background .2s ease,
                transform .15s ease,
                box-shadow .2s ease;
        }


        .btn:hover {
            transform:
                translateY(-1px);
        }


        .btn:active {
            transform:
                translateY(0);
        }


        .btn:disabled {
            opacity: .6;

            cursor: not-allowed;

            transform: none;
        }


        .btn-checkin {
            background: #075eb1;

            color: white;

            box-shadow:
                0 5px 12px
                rgba(7,94,177,.18);
        }


        .btn-checkin:hover {
            background: #064d91;
        }


        .btn-checkout {
            background: #159447;

            color: white;

            box-shadow:
                0 5px 12px
                rgba(21,148,71,.18);
        }


        .btn-checkout:hover {
            background: #117c3b;
        }


        /* =========================================================
           LOADING
        ========================================================= */

        .loading-process {
            display: none;

            width: 100%;

            text-align: center;

            padding: 14px;

            color: #075eb1;

            font-size: 12px;
        }


        .loading-process.active {
            display: block;
        }


        /* =========================================================
           DESKTOP BESAR
        ========================================================= */

        @media (min-width: 1400px) {

            .main {
                padding-left: 45px;
                padding-right: 45px;
            }


            .container {
                max-width: 1350px;
            }


            .card {
                padding: 27px;
            }

        }


        /* =========================================================
           LAPTOP
        ========================================================= */

        @media (max-width: 1100px) {

            .sidebar {
                width: 220px;
                min-width: 220px;
            }


            .content {
                width:
                    calc(100% - 220px);

                margin-left: 220px;
            }


            .main {
                padding: 25px;
            }


            .topbar {
                padding: 0 25px;
            }

        }


        /* =========================================================
           TABLET
        ========================================================= */

        @media (max-width: 850px) {

            .sidebar {
                width: 200px;
                min-width: 200px;
            }


            .content {
                width:
                    calc(100% - 200px);

                margin-left: 200px;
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


        /* =========================================================
           HP
        ========================================================= */

        @media (max-width: 650px) {

            .sidebar {
                display: none;
            }


            .content {
                width: 100%;

                margin-left: 0;
            }


            .topbar {
                min-height: 65px;

                padding: 0 16px;
            }


            .page-title h1 {
                font-size: 18px;
            }


            .page-title p {
                font-size: 10px;
            }


            .profile-name {
                display: none;
            }


            .main {
                padding:
                    18px 14px 30px;
            }


            .container {
                width: 100%;

                max-width: 100%;
            }


            .page-header {
                margin-bottom: 18px;
            }


            .page-header h2 {
                font-size: 18px;
            }


            .card {
                padding: 17px;

                border-radius: 13px;

                margin-bottom: 14px;
            }


            .card h2 {
                font-size: 16px;
            }


            .info {
                padding: 15px;
            }


            .data-row {
                font-size: 12px;
            }


            .btn {
                padding:
                    13px 15px;
            }

        }


        /* =========================================================
           HP KECIL
        ========================================================= */

        @media (max-width: 400px) {

            .main {
                padding:
                    14px 10px 25px;
            }


            .card {
                padding: 14px;
            }


            .topbar {
                padding: 0 12px;
            }


            .avatar {
                width: 34px;
                height: 34px;
            }

        }

    </style>

</head>


<body>

<div class="layout">


    <!-- =========================================================
         SIDEBAR
    ========================================================= -->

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


            <a
                href="{{ route('peserta.absensi.index') }}"
                class="active"
            >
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


            <div class="menu-title">
                Akun
            </div>


            <a href="{{ route('profile.index') }}">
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



    <!-- =========================================================
         CONTENT
    ========================================================= -->

    <main class="content">


        <!-- TOPBAR -->

        <header class="topbar">

            <div class="page-title">

                <h1>
                    Absensi
                </h1>

                <p>
                    Lakukan check-in dan check-out harian Anda
                </p>

            </div>


            <div class="profile">

                <div class="avatar">

                    {{
                        strtoupper(
                            substr(
                                $peserta->nama ??
                                $user->name ??
                                'P',
                                0,
                                1
                            )
                        )
                    }}

                </div>


                <div>

                    <div class="profile-name">

                        {{
                            $peserta->nama ??
                            $user->name ??
                            'Peserta'
                        }}

                    </div>


                    <div class="profile-role">
                        Peserta Magang
                    </div>

                </div>

            </div>

        </header>



        <!-- =====================================================
             MAIN
        ====================================================== -->

        <section class="main">

            <div class="container">


                <!-- PAGE HEADER -->

                <div class="page-header">

                    <h2>
                        📍 Absensi Hari Ini
                    </h2>

                    <p>
                        Selamat datang,
                        {{
                            $peserta->nama ??
                            $user->name ??
                            'Peserta'
                        }}
                    </p>

                </div>



                <!-- ALERT SUCCESS -->

                @if(session('success'))

                    <div class="alert alert-success">
                        ✅ {{ session('success') }}
                    </div>

                @endif



                <!-- ALERT ERROR -->

                @if(session('error'))

                    <div class="alert alert-error">
                        ❌ {{ session('error') }}
                    </div>

                @endif



                <!-- =================================================
                     LOKASI
                ================================================== -->

                <div class="card">

                    <div class="info">

                        <strong>
                            📍 Lokasi Absensi
                        </strong>

                        <div>
                            Kemdiktisaintek
                        </div>

                        <div>
                            Gedung D, Jl. Jenderal Sudirman,
                            Senayan, Jakarta
                        </div>


                        <div
                            class="location-status loading"
                            id="locationStatus"
                        >
                            📡 Sedang memeriksa lokasi GPS...
                        </div>


                        <button
                            type="button"
                            class="location-refresh"
                            id="refreshLocation"
                        >
                            🔄 Periksa lokasi lagi
                        </button>

                    </div>


                    <div class="warning">

                        <strong>Perhatian:</strong><br>

                        Absensi hanya dapat dilakukan
                        <strong>
                            di dalam area Kemdiktisaintek yang telah ditentukan.
                        </strong>

                        Kamera dan GPS perangkat harus diizinkan.

                    </div>

                </div>



                <!-- =================================================
                     STATUS ABSENSI
                ================================================== -->

                <div class="card">

                    <h2 style="margin-bottom:15px;">
                        Status Absensi
                    </h2>


                    @if(!$absensiHariIni)

                        <div class="status-box">

                            <div class="status-belum">
                                ⏳ Belum melakukan check-in
                            </div>

                        </div>

                    @else

                        <div class="status-box">

                            <div class="status-hadir">
                                ✅ Sudah melakukan check-in
                            </div>

                        </div>


                        <div class="data-row">

                            <span class="data-label">
                                Check In
                            </span>

                            <span class="data-value">
                                {{ $absensiHariIni->check_in }}
                            </span>

                        </div>


                        @if($absensiHariIni->check_out)

                            <div class="data-row">

                                <span class="data-label">
                                    Check Out
                                </span>

                                <span class="data-value">
                                    {{ $absensiHariIni->check_out }}
                                </span>

                            </div>

                        @else

                            <div class="status-box">

                                <div class="status-belum">
                                    ⏳ Belum melakukan check-out
                                </div>

                            </div>

                        @endif

                    @endif

                </div>



                <!-- =================================================
                     CAMERA
                ================================================== -->

                <div
                    class="card camera-box"
                    id="cameraBox"
                >

                    <h2 style="margin-bottom:15px;">
                        📷 Kamera Absensi
                    </h2>


                    <div class="camera-wrapper">

                        <video
                            id="camera"
                            autoplay
                            muted
                            playsinline
                        ></video>


                        <canvas id="faceOverlay"></canvas>

                    </div>


                    <canvas id="canvas"></canvas>


                    <div
                        class="face-status loading"
                        id="faceStatus"
                    >
                        ⏳ Menyiapkan sistem pengenalan wajah...
                    </div>


                    <div
                        class="loading-process"
                        id="loading"
                    >
                        ⏳ Mengambil foto dan data wajah...
                    </div>

                </div>



                <!-- =================================================
                     CHECK IN
                ================================================== -->

                @if(!$absensiHariIni)

                    <div class="card">

                        <h2>
                            📥 Check In
                        </h2>


                        <p
                            style="
                                margin-top:8px;
                                color:#8293a8;
                                font-size:13px;
                                line-height:1.6;
                            "
                        >
                            Tekan tombol di bawah.
                            Kamera akan aktif, GPS dan wajah akan diperiksa.
                        </p>


                        <form
                            id="checkInForm"
                            action="{{ route('peserta.absensi.checkin') }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >

                            @csrf


                            <input
                                type="hidden"
                                name="check_in_lat"
                                id="check_in_lat"
                            >


                            <input
                                type="hidden"
                                name="check_in_lng"
                                id="check_in_lng"
                            >


                            <input
                                type="hidden"
                                name="face_embedding"
                                id="face_embedding_checkin"
                            >


                            <input
                                type="file"
                                name="foto_checkin"
                                id="foto_checkin"
                                accept="image/*"
                                style="display:none;"
                            >


                            <button
                                type="button"
                                class="btn btn-checkin"
                                id="startCheckIn"
                            >
                                📷 Check In Sekarang
                            </button>

                        </form>

                    </div>

                @endif



                <!-- =================================================
                     CHECK OUT
                ================================================== -->

                @if($absensiHariIni && !$absensiHariIni->check_out)

                    <div class="card">

                        <h2>
                            📤 Check Out
                        </h2>


                        <p
                            style="
                                margin-top:8px;
                                color:#8293a8;
                                font-size:13px;
                                line-height:1.6;
                            "
                        >
                            Pastikan Anda masih berada
                            di lokasi Kemdiktisaintek.
                        </p>


                        <form
                            id="checkOutForm"
                            action="{{ route('peserta.absensi.checkout') }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >

                            @csrf


                            <input
                                type="hidden"
                                name="check_out_lat"
                                id="check_out_lat"
                            >


                            <input
                                type="hidden"
                                name="check_out_lng"
                                id="check_out_lng"
                            >


                            <input
                                type="hidden"
                                name="face_embedding"
                                id="face_embedding_checkout"
                            >


                            <input
                                type="file"
                                name="foto_checkout"
                                id="foto_checkout"
                                accept="image/*"
                                style="display:none;"
                            >


                            <button
                                type="button"
                                class="btn btn-checkout"
                                id="startCheckOut"
                            >
                                📷 Check Out Sekarang
                            </button>

                        </form>

                    </div>

                @endif


            </div>

        </section>

    </main>

</div>



<!-- =========================================================
     FACE API
========================================================= -->

<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>


<script>

/* =========================================================
   ELEMENT
========================================================= */

const cameraBox =
    document.getElementById('cameraBox');

const video =
    document.getElementById('camera');

const canvas =
    document.getElementById('canvas');

const faceOverlay =
    document.getElementById('faceOverlay');

const loading =
    document.getElementById('loading');

const faceStatus =
    document.getElementById('faceStatus');

const locationStatus =
    document.getElementById('locationStatus');

const refreshLocation =
    document.getElementById('refreshLocation');


let currentStream = null;

let faceModelsLoaded = false;

let faceDetectionInterval = null;


/* =========================================================
   MODEL URL
========================================================= */

const MODEL_URL =
    'https://cdn.jsdelivr.net/gh/justadudewhohacks/face-api.js@0.22.2/weights';


/* =========================================================
   POLYGON AREA ABSENSI
========================================================= */

const attendancePolygon = [

    [-6.223981062714582, 106.8038110893361],

    [-6.223738428916223, 106.8036177774685],

    [-6.225449688382795, 106.8013741675666],

    [-6.226204685866151, 106.8019942632340],

    [-6.225655192216288, 106.8026832310990],

    [-6.225176337961875, 106.8022743578574]

];


/* =========================================================
   STATUS WAJAH
========================================================= */

function setFaceStatus(
    message,
    type = 'loading'
) {

    if (!faceStatus) {
        return;
    }

    faceStatus.textContent =
        message;

    faceStatus.className =
        'face-status ' + type;

}


/* =========================================================
   LOAD FACE MODELS
========================================================= */

async function loadFaceModels() {

    if (faceModelsLoaded) {
        return;
    }


    setFaceStatus(
        '⏳ Memuat sistem pengenalan wajah...',
        'loading'
    );


    try {

        await faceapi.nets.tinyFaceDetector.loadFromUri(
            MODEL_URL
        );

        await faceapi.nets.faceLandmark68Net.loadFromUri(
            MODEL_URL
        );

        await faceapi.nets.faceRecognitionNet.loadFromUri(
            MODEL_URL
        );


        faceModelsLoaded =
            true;


        setFaceStatus(
            '🟢 Sistem pengenalan wajah siap.',
            'success'
        );

    }

    catch(error) {

        console.error(
            'Gagal memuat face-api:',
            error
        );


        setFaceStatus(
            '❌ Sistem pengenalan wajah gagal dimuat. Periksa koneksi internet.',
            'error'
        );


        throw new Error(
            'Sistem pengenalan wajah gagal dimuat.'
        );

    }

}


/* =========================================================
   CEK TITIK DALAM POLYGON
========================================================= */

function isPointInsidePolygon(
    latitude,
    longitude,
    polygon
) {

    let inside = false;

    const count =
        polygon.length;


    if (count < 3) {
        return false;
    }


    for (
        let i = 0,
        j = count - 1;

        i < count;

        j = i++
    ) {

        const latI =
            polygon[i][0];

        const lngI =
            polygon[i][1];


        const latJ =
            polygon[j][0];

        const lngJ =
            polygon[j][1];


        const intersects =

            (
                (latI > latitude) !==
                (latJ > latitude)
            )

            &&

            (
                longitude <
                (
                    (
                        lngJ - lngI
                    )
                    *
                    (
                        latitude - latI
                    )
                    /
                    (
                        latJ - latI
                    )
                )
                +
                lngI
            );


        if (intersects) {

            inside =
                !inside;

        }

    }


    return inside;

}


/* =========================================================
   STATUS LOKASI
========================================================= */

function showLocationStatus(
    latitude,
    longitude,
    accuracy
) {

    const insidePolygon =
        isPointInsidePolygon(
            latitude,
            longitude,
            attendancePolygon
        );


    if (insidePolygon) {

        locationStatus.className =
            'location-status inside';


        locationStatus.innerHTML =

            '🟢 <strong>Anda berada di dalam area absensi.</strong>' +

            '<div class="location-coordinate">' +

            '📍 GPS: ' +

            latitude.toFixed(6) +

            ', ' +

            longitude.toFixed(6) +

            '<br>' +

            '🎯 Akurasi GPS: ±' +

            Math.round(accuracy) +

            ' meter' +

            '</div>';

    }

    else {

        locationStatus.className =
            'location-status outside';


        locationStatus.innerHTML =

            '🔴 <strong>Anda berada di luar area absensi.</strong>' +

            '<div class="location-coordinate">' +

            '📍 GPS: ' +

            latitude.toFixed(6) +

            ', ' +

            longitude.toFixed(6) +

            '<br>' +

            '🎯 Akurasi GPS: ±' +

            Math.round(accuracy) +

            ' meter' +

            '</div>';

    }


    return insidePolygon;

}


/* =========================================================
   GET LOCATION
========================================================= */

function getLocation() {

    return new Promise(
        (
            resolve,
            reject
        ) => {


            if (!navigator.geolocation) {

                locationStatus.className =
                    'location-status outside';

                locationStatus.innerHTML =
                    '❌ Browser Anda tidak mendukung GPS.';


                reject(
                    new Error(
                        'Browser Anda tidak mendukung GPS.'
                    )
                );

                return;

            }


            locationStatus.className =
                'location-status loading';


            locationStatus.innerHTML =
                '📡 Sedang mengambil lokasi GPS...';


            navigator.geolocation.getCurrentPosition(

                function(position) {

                    const latitude =
                        position.coords.latitude;

                    const longitude =
                        position.coords.longitude;

                    const accuracy =
                        position.coords.accuracy;


                    const insidePolygon =
                        showLocationStatus(
                            latitude,
                            longitude,
                            accuracy
                        );


                    resolve({

                        latitude:
                            latitude,

                        longitude:
                            longitude,

                        accuracy:
                            accuracy,

                        insidePolygon:
                            insidePolygon

                    });

                },


                function(error) {

                    let message =
                        '❌ Lokasi GPS tidak dapat ditemukan.';


                    if (error.code === 1) {

                        message =
                            '❌ Izin lokasi ditolak. Silakan izinkan GPS pada browser.';

                    }


                    if (error.code === 2) {

                        message =
                            '❌ Lokasi GPS tidak tersedia.';

                    }


                    if (error.code === 3) {

                        message =
                            '❌ Waktu mendapatkan lokasi habis.';

                    }


                    locationStatus.className =
                        'location-status outside';


                    locationStatus.innerHTML =
                        message;


                    reject(
                        new Error(message)
                    );

                },


                {

                    enableHighAccuracy:
                        true,

                    timeout:
                        15000,

                    maximumAge:
                        0

                }

            );

        }
    );

}


/* =========================================================
   CEK GPS SAAT HALAMAN DIBUKA
========================================================= */

window.addEventListener(
    'load',
    function() {

        getLocation()
            .catch(
                function(error) {

                    console.log(
                        'Pengecekan lokasi:',
                        error.message
                    );

                }
            );

    }
);


/* =========================================================
   REFRESH GPS
========================================================= */

if (refreshLocation) {

    refreshLocation.addEventListener(
        'click',
        function() {

            getLocation()
                .catch(
                    function(error) {

                        console.log(
                            'Refresh lokasi:',
                            error.message
                        );

                    }
                );

        }
    );

}


/* =========================================================
   START CAMERA
========================================================= */

async function startCamera() {

    if (
        !navigator.mediaDevices ||
        !navigator.mediaDevices.getUserMedia
    ) {

        throw new Error(
            'Browser tidak mendukung akses kamera.'
        );

    }


    currentStream =
        await navigator.mediaDevices.getUserMedia({

            video: {

                facingMode: {
                    ideal: 'user'
                },

                width: {
                    ideal: 1280
                },

                height: {
                    ideal: 720
                }

            },

            audio: false

        });


    video.srcObject =
        currentStream;


    cameraBox.classList.add(
        'active'
    );


    await video.play();


    await loadFaceModels();


    const displaySize = {

        width:
            video.clientWidth,

        height:
            video.clientHeight

    };


    faceapi.matchDimensions(
        faceOverlay,
        displaySize
    );


    startFaceDetection();

}


/* =========================================================
   DETEKSI WAJAH REAL-TIME
========================================================= */

function startFaceDetection() {

    stopFaceDetection();


    faceDetectionInterval =
        setInterval(
            async function() {

                if (
                    !video ||
                    video.paused ||
                    video.ended
                ) {

                    return;

                }


                try {

                    const detections =

                        await faceapi
                            .detectAllFaces(

                                video,

                                new faceapi.TinyFaceDetectorOptions({

                                    inputSize:
                                        320,

                                    scoreThreshold:
                                        0.5

                                })

                            )
                            .withFaceLandmarks()
                            .withFaceDescriptors();


                    const displaySize = {

                        width:
                            video.clientWidth,

                        height:
                            video.clientHeight

                    };


                    const resized =
                        faceapi.resizeResults(
                            detections,
                            displaySize
                        );


                    const context =
                        faceOverlay.getContext(
                            '2d'
                        );


                    context.clearRect(
                        0,
                        0,
                        faceOverlay.width,
                        faceOverlay.height
                    );


                    if (resized.length === 0) {

                        setFaceStatus(
                            '❌ Tidak ada wajah terdeteksi. Posisikan wajah menghadap kamera.',
                            'error'
                        );

                        return;

                    }


                    if (resized.length > 1) {

                        setFaceStatus(
                            '⚠️ Terdeteksi lebih dari 1 wajah. Hanya satu orang yang boleh berada di kamera.',
                            'error'
                        );

                        return;

                    }


                    const box =
                        resized[0].detection.box;


                    const drawBox =
                        new faceapi.draw.DrawBox(
                            box,
                            {
                                label:
                                    'Wajah terdeteksi'
                            }
                        );


                    drawBox.draw(
                        faceOverlay
                    );


                    setFaceStatus(
                        '🟢 1 wajah terdeteksi. Silakan tunggu kamera mengambil data wajah.',
                        'success'
                    );

                }

                catch(error) {

                    console.error(
                        'Face detection error:',
                        error
                    );

                }

            },
            500
        );

}


/* =========================================================
   STOP FACE DETECTION
========================================================= */

function stopFaceDetection() {

    if (faceDetectionInterval) {

        clearInterval(
            faceDetectionInterval
        );

        faceDetectionInterval =
            null;

    }

}


/* =========================================================
   AMBIL FACE DESCRIPTOR
========================================================= */

async function getFaceDescriptor() {

    const detections =

        await faceapi
            .detectAllFaces(

                video,

                new faceapi.TinyFaceDetectorOptions({

                    inputSize:
                        320,

                    scoreThreshold:
                        0.5

                })

            )
            .withFaceLandmarks()
            .withFaceDescriptors();


    if (detections.length === 0) {

        throw new Error(
            'Wajah tidak terdeteksi. Pastikan wajah terlihat jelas.'
        );

    }


    if (detections.length > 1) {

        throw new Error(
            'Terdeteksi lebih dari satu wajah. Pastikan hanya satu orang berada di depan kamera.'
        );

    }


    return Array.from(
        detections[0].descriptor
    );

}


/* =========================================================
   CAPTURE PHOTO
========================================================= */

function capturePhoto() {

    const width =
        video.videoWidth;

    const height =
        video.videoHeight;


    canvas.width =
        width;

    canvas.height =
        height;


    const context =
        canvas.getContext('2d');


    context.save();


    context.translate(
        width,
        0
    );


    context.scale(
        -1,
        1
    );


    context.drawImage(
        video,
        0,
        0,
        width,
        height
    );


    context.restore();


    return new Promise(
        function(resolve) {

            canvas.toBlob(

                function(blob) {

                    resolve(blob);

                },

                'image/jpeg',

                0.9

            );

        }
    );

}


/* =========================================================
   SET FILE
========================================================= */

function setFile(
    inputId,
    blob,
    filename
) {

    const input =
        document.getElementById(
            inputId
        );


    const file =
        new File(
            [blob],
            filename,
            {
                type:
                    'image/jpeg'
            }
        );


    const dataTransfer =
        new DataTransfer();


    dataTransfer.items.add(
        file
    );


    input.files =
        dataTransfer.files;

}


/* =========================================================
   STOP CAMERA
========================================================= */

function stopCamera() {

    stopFaceDetection();


    if (currentStream) {

        currentStream
            .getTracks()
            .forEach(
                track =>
                    track.stop()
            );


        currentStream =
            null;

    }

}


/* =========================================================
   PROSES CHECK IN
========================================================= */

const startCheckIn =
    document.getElementById(
        'startCheckIn'
    );


if (startCheckIn) {

    startCheckIn.addEventListener(
        'click',
        async function() {

            startCheckIn.disabled =
                true;


            try {

                const location =
                    await getLocation();


                if (!location.insidePolygon) {

                    throw new Error(
                        'Lokasi Anda berada di luar area absensi Kemdiktisaintek. Check-in tidak dapat dilakukan.'
                    );

                }


                document.getElementById(
                    'check_in_lat'
                ).value =
                    location.latitude;


                document.getElementById(
                    'check_in_lng'
                ).value =
                    location.longitude;


                await startCamera();


                loading.classList.add(
                    'active'
                );


                setFaceStatus(
                    '⏳ Menyiapkan kamera dan mendeteksi wajah...',
                    'loading'
                );


                await new Promise(
                    resolve =>
                        setTimeout(
                            resolve,
                            1500
                        )
                );


                const descriptor =
                    await getFaceDescriptor();


                document.getElementById(
                    'face_embedding_checkin'
                ).value =
                    JSON.stringify(
                        descriptor
                    );


                setFaceStatus(
                    '🟢 Wajah berhasil dideteksi dan data wajah siap diverifikasi.',
                    'success'
                );


                const photo =
                    await capturePhoto();


                setFile(

                    'foto_checkin',

                    photo,

                    'checkin-' +
                    Date.now() +
                    '.jpg'

                );


                stopCamera();


                loading.classList.remove(
                    'active'
                );


                document
                    .getElementById(
                        'checkInForm'
                    )
                    .submit();

            }


            catch(error) {

                console.error(
                    error
                );


                stopCamera();


                cameraBox.classList.remove(
                    'active'
                );


                loading.classList.remove(
                    'active'
                );


                setFaceStatus(
                    '❌ ' + error.message,
                    'error'
                );


                alert(
                    error.message
                );


                startCheckIn.disabled =
                    false;

            }

        }
    );

}


/* =========================================================
   PROSES CHECK OUT
========================================================= */

const startCheckOut =
    document.getElementById(
        'startCheckOut'
    );


if (startCheckOut) {

    startCheckOut.addEventListener(
        'click',
        async function() {

            startCheckOut.disabled =
                true;


            try {

                const location =
                    await getLocation();


                if (!location.insidePolygon) {

                    throw new Error(
                        'Lokasi Anda berada di luar area absensi Kemdiktisaintek. Check-out tidak dapat dilakukan.'
                    );

                }


                document.getElementById(
                    'check_out_lat'
                ).value =
                    location.latitude;


                document.getElementById(
                    'check_out_lng'
                ).value =
                    location.longitude;


                await startCamera();


                loading.classList.add(
                    'active'
                );


                setFaceStatus(
                    '⏳ Menyiapkan kamera dan mendeteksi wajah...',
                    'loading'
                );


                await new Promise(
                    resolve =>
                        setTimeout(
                            resolve,
                            1500
                        )
                );


                const descriptor =
                    await getFaceDescriptor();


                document.getElementById(
                    'face_embedding_checkout'
                ).value =
                    JSON.stringify(
                        descriptor
                    );


                setFaceStatus(
                    '🟢 Wajah berhasil dideteksi dan data wajah siap diverifikasi.',
                    'success'
                );


                const photo =
                    await capturePhoto();


                setFile(

                    'foto_checkout',

                    photo,

                    'checkout-' +
                    Date.now() +
                    '.jpg'

                );


                stopCamera();


                loading.classList.remove(
                    'active'
                );


                document
                    .getElementById(
                        'checkOutForm'
                    )
                    .submit();

            }


            catch(error) {

                console.error(
                    error
                );


                stopCamera();


                cameraBox.classList.remove(
                    'active'
                );


                loading.classList.remove(
                    'active'
                );


                setFaceStatus(
                    '❌ ' + error.message,
                    'error'
                );


                alert(
                    error.message
                );


                startCheckOut.disabled =
                    false;

            }

        }
    );

}

</script>


</body>

</html>