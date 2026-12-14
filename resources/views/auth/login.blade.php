<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Sistem Absensi Magang</title>

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            position: relative;
            overflow-x: hidden;

            background:
                radial-gradient(
                    circle at 15% 20%,
                    rgba(255, 255, 255, 0.95) 0%,
                    rgba(255, 255, 255, 0.35) 25%,
                    transparent 45%
                ),
                radial-gradient(
                    circle at 85% 80%,
                    rgba(255, 255, 255, 0.45) 0%,
                    transparent 35%
                ),
                linear-gradient(
                    135deg,
                    #eef5ff 0%,
                    #cbdcf8 45%,
                    #6d98dd 100%
                );

            padding: 40px 20px;
        }

        /* =========================================
           LOGO BACKGROUND
        ========================================= */

        body::before {
            content: "";

            position: fixed;

            width: 900px;
            height: 900px;

            top: 50%;
            left: 50%;

            transform: translate(-50%, -50%);

            background-image: url("{{ asset('images/tutwuri.png') }}");

            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;

            opacity: 0.075;

            pointer-events: none;

            z-index: 0;
        }

        /* =========================================
           DEKORASI
        ========================================= */

        body::after {
            content: "";

            position: fixed;

            width: 500px;
            height: 500px;

            top: -180px;
            right: -150px;

            background: rgba(255, 255, 255, 0.18);

            transform: rotate(25deg);

            border-radius: 80px;

            pointer-events: none;

            z-index: 0;
        }

        .dot-pattern {
            position: fixed;

            width: 100px;
            height: 80px;

            background-image:
                radial-gradient(
                    rgba(255, 255, 255, 0.55) 1.5px,
                    transparent 1.5px
                );

            background-size: 12px 12px;

            opacity: 0.7;

            z-index: 0;
        }

        .dot-top {
            top: 55px;
            right: 55px;
        }

        .dot-bottom {
            bottom: 55px;
            left: 55px;
        }

        /* =========================================
           CONTAINER
        ========================================= */

        .login-container {
            width: 100%;
            max-width: 555px;

            position: relative;
            z-index: 2;
        }

        /* =========================================
           CARD
        ========================================= */

        .login-card {
            background: rgba(255, 255, 255, 0.97);

            border-radius: 24px;

            padding: 42px 40px 36px;

            box-shadow:
                0 30px 70px rgba(30, 72, 135, 0.22),
                0 10px 30px rgba(30, 72, 135, 0.10);

            border: 1px solid rgba(255, 255, 255, 0.8);

            backdrop-filter: blur(10px);

            animation: cardAppear 0.7s ease;
        }

        @keyframes cardAppear {
            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* =========================================
           LOGO
        ========================================= */

        .logo-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 15px;
        }

        .logo-box {
            width: 105px;
            height: 105px;

            background: white;

            border-radius: 20px;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 10px;

            box-shadow:
                0 8px 25px rgba(31, 82, 155, 0.12);

            border: 1px solid #edf2f8;
        }

        .logo-box img {
            width: 82px;
            height: 82px;

            object-fit: contain;
        }

        /* =========================================
           TITLE
        ========================================= */

        .logo {
            text-align: center;
        }

        .logo h1 {
            margin: 8px 0 6px;

            color: #17386b;

            font-size: 30px;

            font-weight: 750;

            letter-spacing: -0.5px;
        }

        .logo p {
            margin: 0;

            color: #71809a;

            font-size: 15px;

            line-height: 1.5;
        }

        /* =========================================
           DIVIDER
        ========================================= */

        .divider {
            display: flex;
            align-items: center;

            gap: 15px;

            margin: 28px 0 25px;
        }

        .divider-line {
            flex: 1;

            height: 1px;

            background: #e3eaf4;
        }

        .divider-dot {
            width: 10px;
            height: 10px;

            border-radius: 50%;

            background: #2775e8;

            box-shadow:
                0 0 0 5px rgba(39, 117, 232, 0.08);
        }

        /* =========================================
           ERROR
        ========================================= */

        .error {
            display: flex;
            align-items: center;

            gap: 10px;

            background: #fff1f1;

            color: #c62828;

            border: 1px solid #ffd6d6;

            padding: 12px 14px;

            border-radius: 11px;

            margin-bottom: 20px;

            font-size: 14px;
        }

        .error-icon {
            width: 23px;
            height: 23px;

            border-radius: 50%;

            background: #e53935;

            color: white;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 13px;
            font-weight: bold;

            flex-shrink: 0;
        }

        /* =========================================
           FORM
        ========================================= */

        .form-group {
            margin-bottom: 21px;
        }

        label {
            display: block;

            margin-bottom: 9px;

            color: #1c3155;

            font-size: 14px;

            font-weight: 700;
        }

        /* =========================================
           INPUT WRAPPER
        ========================================= */

        .input-wrapper {
            position: relative;

            width: 100%;

            height: 55px;
        }

        /* =========================================
           ICON KIRI
        ========================================= */

        .input-icon {
            position: absolute;

            left: 16px;
            top: 0;

            width: 22px;
            height: 55px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #5082cc;

            font-size: 17px;

            line-height: 1;

            z-index: 2;

            pointer-events: none;
        }

        /* =========================================
           INPUT
        ========================================= */

        .input-wrapper input {
            position: absolute;

            left: 0;
            top: 0;

            width: 100%;
            height: 55px;

            padding-top: 0;
            padding-bottom: 0;

            padding-left: 48px;
            padding-right: 60px;

            border: 1px solid #d8e2f0;

            border-radius: 11px;

            background: #ffffff;

            color: #263957;

            font-family: "Segoe UI", Arial, sans-serif;

            font-size: 14px;

            line-height: normal;

            outline: none;

            transition: all 0.25s ease;
        }

        .input-wrapper input::placeholder {
            color: #9aa7ba;
        }

        .input-wrapper input:focus {
            border-color: #3981eb;

            box-shadow:
                0 0 0 4px rgba(57, 129, 235, 0.10);

            background: #ffffff;
        }

        /* =========================================
           TOMBOL PASSWORD
        ========================================= */

        .toggle-password {
            position: absolute;

            right: 10px;
            top: 50%;

            transform: translateY(-50%);

            width: 36px;
            height: 36px;

            padding: 0;
            margin: 0;

            border: none;

            border-radius: 8px;

            background: transparent;

            display: flex;
            align-items: center;
            justify-content: center;

            cursor: pointer;

            z-index: 5;

            color: #70819b;

            transition:
                background 0.2s ease,
                color 0.2s ease;
        }

        .toggle-password:hover {
            background: #f0f6ff;

            color: #2775e8;
        }

        .toggle-password:focus {
            outline: none;
        }

        /* =========================================
           IKON MATA CSS
        ========================================= */

        .eye-icon {
            position: relative;

            width: 19px;
            height: 13px;

            border: 2px solid currentColor;

            border-radius: 70% 30%;

            transform: rotate(-45deg);

            display: block;
        }

        .eye-icon::after {
            content: "";

            position: absolute;

            width: 5px;
            height: 5px;

            background: currentColor;

            border-radius: 50%;

            top: 2px;
            left: 5px;
        }

        /* =========================================
           IKON MATA TERTUTUP
        ========================================= */

        .eye-icon.hidden {
            transform: rotate(0deg);

            border-radius: 50%;
        }

        .eye-icon.hidden::before {
            content: "";

            position: absolute;

            width: 23px;
            height: 2px;

            background: currentColor;

            top: 4px;
            left: -4px;

            transform: rotate(45deg);

            border-radius: 2px;
        }

        .eye-icon.hidden::after {
            display: none;
        }

        /* =========================================
           REMEMBER
        ========================================= */

        .remember-row {
            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-top: 3px;

            margin-bottom: 25px;
        }

        .remember {
            display: flex;

            align-items: center;

            gap: 9px;
        }

        .remember input {
            width: 17px;
            height: 17px;

            accent-color: #2775e8;

            cursor: pointer;
        }

        .remember label {
            margin: 0;

            color: #52627a;

            font-size: 13px;

            font-weight: 500;

            cursor: pointer;
        }

        .forgot-password {
            color: #1670df;

            text-decoration: none;

            font-size: 13px;

            font-weight: 600;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        /* =========================================
           BUTTON
        ========================================= */

        .login-button {
            width: 100%;
            height: 56px;

            border: none;

            border-radius: 11px;

            background:
                linear-gradient(
                    135deg,
                    #3c87ef,
                    #1557ce
                );

            color: white;

            font-size: 16px;

            font-weight: 700;

            cursor: pointer;

            display: flex;

            align-items: center;
            justify-content: center;

            gap: 11px;

            box-shadow:
                0 9px 20px rgba(37, 103, 213, 0.25);

            transition: all 0.25s ease;
        }

        .login-button:hover {
            transform: translateY(-2px);

            box-shadow:
                0 13px 25px rgba(37, 103, 213, 0.32);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .login-icon {
            font-size: 22px;

            line-height: 1;
        }

        /* =========================================
           SECURITY
        ========================================= */

        .security {
            display: flex;

            align-items: center;

            justify-content: center;

            gap: 10px;

            margin-top: 29px;

            color: #8190a8;

            font-size: 13px;

            font-weight: 500;
        }

        .security::before,
        .security::after {
            content: "";

            width: 65px;

            height: 1px;

            background: #e2e8f1;
        }

        .security-icon {
            font-size: 17px;

            color: #6e84a5;
        }

        .security-text {
            margin-top: 9px;

            text-align: center;

            color: #9aa7b9;

            font-size: 12px;
        }

        /* =========================================
           COPYRIGHT
        ========================================= */

        .copyright {
            text-align: center;

            margin-top: 24px;

            color: rgba(255, 255, 255, 0.90);

            font-size: 12px;

            line-height: 1.5;
        }

        /* =========================================
           RESPONSIVE
        ========================================= */

        @media (max-width: 600px) {

            body {
                padding: 25px 15px;
            }

            body::before {
                width: 600px;
                height: 600px;

                opacity: 0.06;
            }

            .login-container {
                max-width: 100%;
            }

            .login-card {
                padding: 32px 24px 28px;

                border-radius: 20px;
            }

            .logo-box {
                width: 90px;
                height: 90px;
            }

            .logo-box img {
                width: 70px;
                height: 70px;
            }

            .logo h1 {
                font-size: 25px;
            }

            .logo p {
                font-size: 13px;
            }

            .divider {
                margin: 23px 0;
            }

            .remember-row {
                align-items: flex-start;
            }

            .security::before,
            .security::after {
                width: 35px;
            }

            .dot-top {
                top: 20px;
                right: 15px;
            }

            .dot-bottom {
                bottom: 20px;
                left: 15px;
            }
        }

        @media (max-width: 380px) {

            .login-card {
                padding: 28px 19px 25px;
            }

            .logo h1 {
                font-size: 23px;
            }

            .remember-row {
                flex-direction: column;

                gap: 12px;
            }
        }
    </style>
</head>


<body>

    <!-- DEKORASI -->

    <div class="dot-pattern dot-top"></div>

    <div class="dot-pattern dot-bottom"></div>


    <!-- LOGIN -->

    <div class="login-container">

        <div class="login-card">


            <!-- LOGO -->

            <div class="logo-wrapper">

                <div class="logo-box">

                    <img
                        src="{{ asset('images/tutwuri.png') }}"
                        alt="Logo Tut Wuri Handayani"
                    >

                </div>

            </div>


            <!-- JUDUL -->

            <div class="logo">

                <h1>
                    Sistem Absensi Magang
                </h1>

                <p>
                    Silakan masuk untuk melanjutkan ke sistem
                </p>

            </div>


            <!-- DIVIDER -->

            <div class="divider">

                <div class="divider-line"></div>

                <div class="divider-dot"></div>

                <div class="divider-line"></div>

            </div>


            <!-- ERROR -->

            @if ($errors->any())

                <div class="error">

                    <div class="error-icon">
                        !
                    </div>

                    <div>
                        {{ $errors->first() }}
                    </div>

                </div>

            @endif


            <!-- FORM -->

            <form
                method="POST"
                action="{{ route('login.process') }}"
            >

                @csrf


                <!-- EMAIL -->

                <div class="form-group">

                    <label for="email">
                        Email
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">
                            ✉
                        </span>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email Anda"
                            autocomplete="email"
                            required
                            autofocus
                        >

                    </div>

                </div>


                <!-- PASSWORD -->

                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">
                            🔒
                        </span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password Anda"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                            aria-label="Tampilkan password"
                        >

                            <span
                                class="eye-icon"
                                id="eyeIcon"
                            ></span>

                        </button>

                    </div>

                </div>


                <!-- REMEMBER -->

                <div class="remember-row">

                    <div class="remember">

                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                            value="1"
                        >

                        <label for="remember">
                            Ingat saya
                        </label>

                    </div>


                    <a
                        href="#"
                        class="forgot-password"
                        onclick="return false;"
                    >
                        Lupa password?
                    </a>

                </div>


                <!-- LOGIN BUTTON -->

                <button
                    type="submit"
                    class="login-button"
                >

                    <span class="login-icon">
                        ➜
                    </span>

                    <span>
                        Masuk
                    </span>

                </button>

            </form>


            <!-- SECURITY -->

            <div class="security">

                <span class="security-icon">
                    🛡
                </span>

                <span>
                    Aman, Cepat, dan Terpercaya
                </span>

            </div>


            <div class="security-text">
                Sistem Absensi Magang
            </div>

        </div>


        <!-- COPYRIGHT -->

        <div class="copyright">

            © {{ date('Y') }}
            Sistem Absensi Magang.
            All rights reserved.

        </div>

    </div>


    <!-- JAVASCRIPT -->

    <script>

        function togglePassword() {

            const password =
                document.getElementById('password');

            const eyeIcon =
                document.getElementById('eyeIcon');

            const button =
                document.querySelector('.toggle-password');


            if (password.type === 'password') {

                password.type = 'text';

                eyeIcon.classList.add('hidden');

                button.setAttribute(
                    'aria-label',
                    'Sembunyikan password'
                );

            } else {

                password.type = 'password';

                eyeIcon.classList.remove('hidden');

                button.setAttribute(
                    'aria-label',
                    'Tampilkan password'
                );

            }

        }

    </script>

</body>

</html>