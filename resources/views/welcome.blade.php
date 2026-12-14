<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Absensi Magang | Kemdiktisaintek</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f5f8fc;
            color: #172b4d;
        }

        /* ================= NAVBAR ================= */

        .navbar {
            width: 100%;
            background: #ffffff;
            border-bottom: 1px solid #e5eaf1;
            padding: 18px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo {
            width: 48px;
            height: 48px;
            background: #ffffff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 1px solid #e4eaf2;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 5px;
        }

        .brand-text h2 {
            font-size: 18px;
            color: #0756a6;
            font-weight: 700;
        }

        .brand-text p {
            font-size: 11px;
            color: #7b8798;
            margin-top: 2px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-menu a {
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 18px;
            border-radius: 9px;
            color: #0756a6;
        }

        .nav-menu .login {
            border: 1px solid #0756a6;
        }

        .nav-menu .login:hover {
            background: #0756a6;
            color: white;
        }

        /* ================= HERO ================= */

        .hero {
            min-height: 590px;
            padding: 70px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 60px;

            background:
                radial-gradient(circle at 90% 20%, rgba(255, 193, 7, 0.13), transparent 25%),
                linear-gradient(135deg, #eef6ff 0%, #ffffff 55%, #f7fbff 100%);
        }

        .hero-content {
            max-width: 650px;
        }

        .badge {
            display: inline-block;
            background: #e4f0ff;
            color: #0756a6;
            font-size: 13px;
            font-weight: 700;
            padding: 8px 15px;
            border-radius: 30px;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: 52px;
            line-height: 1.12;
            color: #12345b;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: #0867c7;
        }

        .hero-description {
            color: #66758a;
            font-size: 17px;
            line-height: 1.8;
            max-width: 580px;
            margin-bottom: 32px;
        }

        .hero-buttons {
            display: flex;
            gap: 14px;
        }

        .btn-primary {
            text-decoration: none;
            background: #0867c7;
            color: white;
            padding: 14px 26px;
            border-radius: 10px;
            font-weight: 700;
            box-shadow: 0 8px 20px rgba(8, 103, 199, 0.22);
        }

        .btn-primary:hover {
            background: #0756a6;
        }

        .btn-secondary {
            text-decoration: none;
            background: white;
            color: #0756a6;
            border: 1px solid #d8e1ed;
            padding: 14px 26px;
            border-radius: 10px;
            font-weight: 700;
        }

        /* ================= HERO CARD ================= */

        .hero-card {
            width: 390px;
            min-width: 330px;
            background: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 20px 50px rgba(35, 73, 110, 0.12);
            border: 1px solid #edf1f6;
        }

        .card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .card-title {
            font-weight: 700;
            color: #263b59;
        }

        .status {
            background: #e7f8ee;
            color: #159447;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .attendance-circle {
            width: 145px;
            height: 145px;
            margin: 10px auto 25px;

            border-radius: 50%;
            border: 13px solid #e4f0ff;
            border-top-color: #0867c7;

            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .attendance-circle strong {
            display: block;
            font-size: 30px;
            color: #0756a6;
        }

        .attendance-circle small {
            color: #8794a6;
            font-size: 11px;
        }

        .quick-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .info-box {
            background: #f7f9fc;
            border-radius: 12px;
            padding: 15px;
        }

        .info-box small {
            display: block;
            color: #8794a6;
            margin-bottom: 5px;
            font-size: 11px;
        }

        .info-box strong {
            color: #263b59;
            font-size: 14px;
        }

        /* ================= FEATURES ================= */

        .features {
            padding: 75px 7%;
            background: white;
            text-align: center;
        }

        .section-label {
            color: #0867c7;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .features h2 {
            font-size: 32px;
            color: #17365d;
            margin-bottom: 12px;
        }

        .section-description {
            color: #7b8798;
            max-width: 600px;
            margin: auto;
            line-height: 1.7;
        }

        .feature-grid {
            margin-top: 42px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            text-align: left;
        }

        .feature-card {
            padding: 28px;
            border: 1px solid #e8edf4;
            border-radius: 16px;
            background: #ffffff;
            transition: 0.2s;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(25, 65, 105, 0.08);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #eaf3ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 18px;
        }

        .feature-card h3 {
            font-size: 17px;
            margin-bottom: 9px;
            color: #243b5a;
        }

        .feature-card p {
            font-size: 13px;
            line-height: 1.7;
            color: #7b8798;
        }

        /* ================= FOOTER ================= */

        footer {
            background: #083f78;
            color: white;
            padding: 28px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
        }

        footer span {
            color: #d7e7f8;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 900px) {

            .hero {
                flex-direction: column;
                text-align: center;
            }

            .hero-description {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-buttons {
                justify-content: center;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .hero-card {
                width: 100%;
                max-width: 390px;
            }
        }

        @media (max-width: 600px) {

            .navbar {
                padding: 15px 5%;
            }

            .brand-text p {
                display: none;
            }

            .nav-menu a:not(.login) {
                display: none;
            }

            .hero {
                padding: 55px 5%;
            }

            .hero h1 {
                font-size: 38px;
            }

            .hero-description {
                font-size: 15px;
            }

            footer {
                flex-direction: column;
                gap: 8px;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">

        <div class="brand">

            <div class="brand-logo">
                <img src="{{ asset('img/tut-wuri-handayani.png') }}"
                     alt="Tut Wuri Handayani">
            </div>

            <div class="brand-text">
                <h2>Absensi Magang</h2>
                <p>Kemdiktisaintek</p>
            </div>

        </div>

        <div class="nav-menu">
            <a href="#fitur">Fitur</a>
            <a href="#tentang">Tentang</a>
            <a href="{{ route('login') }}" class="login">Masuk</a>
        </div>

    </nav>


    <!-- HERO -->
    <section class="hero">

        <div class="hero-content">

            <div class="badge">
                ✦ Sistem Informasi Absensi Magang
            </div>

            <h1>
                Kelola Kehadiran Magang
                <span>Lebih Mudah.</span>
            </h1>

            <p class="hero-description">
                Platform digital untuk membantu pengelolaan kehadiran,
                izin, dan aktivitas peserta magang secara lebih
                terstruktur, mudah, dan terintegrasi.
            </p>

            <div class="hero-buttons">

                <a href="{{ route('login') }}" class="btn-primary">
                    Masuk ke Sistem →
                </a>

                <a href="#fitur" class="btn-secondary">
                    Lihat Fitur
                </a>

            </div>

        </div>


        <!-- DASHBOARD PREVIEW -->
        <div class="hero-card">

            <div class="card-top">
                <div class="card-title">
                    Ringkasan Kehadiran
                </div>

                <div class="status">
                    ● Aktif
                </div>
            </div>

            <div class="attendance-circle">
                <div>
                    <strong>92%</strong>
                    <small>Kehadiran</small>
                </div>
            </div>

            <div class="quick-info">

                <div class="info-box">
                    <small>Hadir</small>
                    <strong>23 Hari</strong>
                </div>

                <div class="info-box">
                    <small>Izin</small>
                    <strong>2 Hari</strong>
                </div>

                <div class="info-box">
                    <small>Alpha</small>
                    <strong>0 Hari</strong>
                </div>

                <div class="info-box">
                    <small>Total</small>
                    <strong>25 Hari</strong>
                </div>

            </div>

        </div>

    </section>


    <!-- FEATURES -->
    <section class="features" id="fitur">

        <div class="section-label">
            Fitur Sistem
        </div>

        <h2>
            Semua kebutuhan dalam satu sistem
        </h2>

        <p class="section-description">
            Sistem dirancang untuk mempermudah peserta magang
            maupun pengelola dalam memantau aktivitas dan
            kehadiran selama pelaksanaan magang.
        </p>


        <div class="feature-grid">

            <div class="feature-card">

                <div class="feature-icon">
                    📋
                </div>

                <h3>
                    Absensi Digital
                </h3>

                <p>
                    Melakukan pencatatan kehadiran peserta magang
                    secara digital dan terstruktur.
                </p>

            </div>


            <div class="feature-card">

                <div class="feature-icon">
                    🗓️
                </div>

                <h3>
                    Pengajuan Izin
                </h3>

                <p>
                    Mempermudah peserta mengajukan izin serta
                    membantu admin melakukan pemantauan.
                </p>

            </div>


            <div class="feature-card">

                <div class="feature-icon">
                    📊
                </div>

                <h3>
                    Monitoring
                </h3>

                <p>
                    Menampilkan informasi kehadiran dan aktivitas
                    peserta secara ringkas dan mudah dipahami.
                </p>

            </div>

        </div>

    </section>


    <!-- FOOTER -->
    <footer id="tentang">

        <span>
            © 2026 Sistem Informasi Absensi Magang
        </span>

        <span>
            Kemdiktisaintek
        </span>

    </footer>

</body>
</html>