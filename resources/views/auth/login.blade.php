
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#11152B">
    <title>Login - STAFFO</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --navy: #11152B;
            --purple: #6259CA;
            --purple-dark: #5148B5;
            --background: #F2F4F9;
            --text: #252944;
            --muted: #8589A3;
            --border: #E7E9F1;
            --coral: #F16D75;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            height: 100%;
            min-height: 0;
            margin: 0;
            padding: 0;
            overflow: hidden !important;
        }

        body {
            position: fixed;
            inset: 0;
            font-family: 'DM Sans', sans-serif;
            background: var(--background);
            color: var(--text);
        }

        /* ==========================================
           MAIN LAYOUT
        ========================================== */

        .login-wrapper {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            min-height: 0;
            max-width: none;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-radius: 0;
            box-shadow: none;
        }

        /* ==========================================
           BRAND PANEL
        ========================================== */

        .brand-panel {
            background: var(--navy);
            padding: clamp(25px, 5vw, 65px);
            color: white;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            min-height: 0;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 430px;
            height: 430px;
            border: 1px solid rgba(255,255,255,.09);
            border-radius: 50%;
            right: -170px;
            top: 100px;
            pointer-events: none;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 320px;
            height: 320px;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 50%;
            right: -110px;
            top: 155px;
            pointer-events: none;
        }

        .brand-content,
        .brand-footer {
            position: relative;
            z-index: 2;
        }

        /* ==========================================
           STAFFO BRANDING
        ========================================== */

        .brand-logo {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .brand-logo-image {
            display: block;
            height: clamp(52px, 7vh, 76px);
            width: auto;
            max-width: 100%;
            object-fit: contain;
            flex-shrink: 0;
        }

        /* ==========================================
           BRAND DESCRIPTION
        ========================================== */

        .brand-description {
            margin-top: clamp(35px, 12vh, 115px);
            max-width: 390px;
        }

        .brand-label {
            color: #A9A5FF;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .brand-description h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(28px, 3.5vw, 43px);
            line-height: 1.25;
            font-weight: 700;
            letter-spacing: -1.5px;
        }

        .brand-description h1 span {
            color: #A9A5FF;
        }

        .brand-description p {
            margin-top: 22px;
            color: #A9ADC2;
            line-height: 1.8;
            font-size: 14px;
            max-width: 340px;
        }

        .brand-decoration {
            margin-top: 55px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .decoration-line {
            width: 38px;
            height: 4px;
            border-radius: 10px;
            background: var(--purple);
        }

        .decoration-line:nth-child(2) {
            width: 18px;
            background: var(--coral);
        }

        .decoration-line:nth-child(3) {
            width: 9px;
            background: rgba(255,255,255,.3);
        }

        .brand-footer {
            color: #777D9C;
            font-size: 11px;
            letter-spacing: .3px;
        }

        /* ==========================================
           LOGIN PANEL
        ========================================== */

        .form-panel {
            padding: clamp(25px, 5vw, 65px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100%;
            min-height: 0;
            overflow: hidden;
            background: #fff;
        }

        .form-content {
            width: 100%;
            max-width: 430px;
            margin: auto;
        }

        .form-heading {
            margin-bottom: 38px;
        }

        .form-heading .welcome {
            color: var(--purple);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .form-heading h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--navy);
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .form-heading p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 10px;
            line-height: 1.7;
        }

        /* ==========================================
           INPUT
        ========================================== */

        .form-group {
            margin-bottom: 23px;
        }

        .form-group label {
            display: block;
            color: #373B58;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 100%;
            height: 49px;
            padding: 0 15px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: #FAFBFD;
            color: var(--text);
            font-family: inherit;
            font-size: 13px;
            outline: none;
            transition: .2s ease;
        }

        .input-wrapper input::placeholder {
            color: #B3B6C7;
        }

        .input-wrapper input:focus {
            border-color: var(--purple);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(98, 89, 202, .09);
        }

        .password-input {
            padding-right: 55px !important;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #999DB2;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            font-family: inherit;
        }

        .toggle-password:hover {
            color: var(--purple);
        }

        /* ==========================================
           OPTIONS
        ========================================== */

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 2px 0 29px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #777C96;
            font-size: 12px;
            cursor: pointer;
        }

        .remember input {
            accent-color: var(--purple);
            width: 15px;
            height: 15px;
            cursor: pointer;
        }

        /* ==========================================
           BUTTON
        ========================================== */

        .login-button {
            width: 100%;
            height: 50px;
            border: none;
            border-radius: 9px;
            background: var(--purple);
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
            box-shadow: 0 7px 18px rgba(98, 89, 202, .18);
        }

        .login-button:hover {
            background: var(--purple-dark);
            transform: translateY(-1px);
            box-shadow: 0 9px 22px rgba(98, 89, 202, .25);
        }

        .login-button:active {
            transform: translateY(0);
        }

        /* ==========================================
           SECURITY
        ========================================== */

        .secure-note {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            margin-top: 27px;
            color: #A0A3B6;
            font-size: 11px;
        }

        .secure-note span {
            color: #22A36A;
            font-size: 13px;
        }

        /* ==========================================
           STAFFO CUSTOM NOTIFICATION
        ========================================== */

        .staffo-notification-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(17, 21, 43, .38);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            opacity: 0;
            visibility: hidden;
            transition:
                opacity .25s ease,
                visibility .25s ease;
        }

        .staffo-notification-overlay.is-visible {
            opacity: 1;
            visibility: visible;
        }

        .staffo-notification-modal {
            position: relative;
            overflow: hidden;
            width: 100%;
            max-width: 390px;
            padding: 30px 28px 25px;
            border: 1px solid rgba(231, 233, 241, .9);
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 24px 70px rgba(17, 21, 43, .18);
            text-align: center;
            transform: translateY(12px) scale(.97);
            opacity: 0;
            transition:
                transform .3s cubic-bezier(.2,.8,.2,1),
                opacity .25s ease;
        }

        .staffo-notification-overlay.is-visible .staffo-notification-modal {
            transform: translateY(0) scale(1);
            opacity: 1;
        }

        .staffo-notification-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .staffo-notification-icon svg {
            width: 27px;
            height: 27px;
        }

        .staffo-notification-modal.success .staffo-notification-icon {
            background: #EAF8F0;
            color: #16834A;
        }

        .staffo-notification-modal.error .staffo-notification-icon {
            background: #FFF0F0;
            color: #C34E56;
        }

        .staffo-notification-modal.warning .staffo-notification-icon {
            background: #FFF7E8;
            color: #D28A20;
        }

        .staffo-notification-modal.info .staffo-notification-icon {
            background: #EEF0FF;
            color: #6259CA;
        }

        .staffo-notification-title {
            margin-bottom: 8px;
            color: #252944;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -.4px;
        }

        .staffo-notification-message {
            color: #8589A3;
            font-size: 12px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .staffo-notification-button {
            width: 100%;
            height: 43px;
            margin-top: 23px;
            border: none;
            border-radius: 9px;
            background: #6259CA;
            color: #fff;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s ease, transform .2s ease;
        }

        .staffo-notification-button:hover {
            background: #5148B5;
            transform: translateY(-1px);
        }

        .staffo-notification-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            width: 100%;
            overflow: hidden;
            border-radius: 0 0 18px 18px;
        }

        .staffo-notification-progress::after {
            content: "";
            display: block;
            height: 100%;
            width: 100%;
            background: #6259CA;
            transform-origin: left;
        }

        .staffo-notification-modal.success .staffo-notification-progress::after {
            background: #22A36A;
        }

        .staffo-notification-modal.error .staffo-notification-progress::after {
            background: #E45B65;
        }

        .staffo-notification-modal.warning .staffo-notification-progress::after {
            background: #E5A43B;
        }

        .staffo-notification-modal.info .staffo-notification-progress::after {
            background: #6259CA;
        }

        .staffo-notification-overlay.is-visible .staffo-notification-progress::after {
            animation: staffo-progress 4s linear forwards;
        }

        @keyframes staffo-progress {
            from { transform: scaleX(1); }
            to { transform: scaleX(0); }
        }

        /* ==========================================
           SHORT DESKTOP SCREEN
        ========================================== */

        @media (max-height: 700px) and (min-width: 851px) {
            .brand-description {
                margin-top: 35px;
            }

            .brand-description p {
                margin-top: 12px;
                font-size: 12px;
            }

            .brand-decoration {
                margin-top: 20px;
            }

            .form-heading {
                margin-bottom: 22px;
            }

            .form-group {
                margin-bottom: 15px;
            }

            .form-options {
                margin-bottom: 18px;
            }

            .secure-note {
                margin-top: 17px;
            }

            .input-wrapper input {
                height: 44px;
            }

            .login-button {
                height: 46px;
            }

            .brand-logo-image {
                height: 50px;
            }
        }

        /* ==========================================
           TABLET
        ========================================== */

        @media (max-width: 850px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                grid-template-rows: 35% 65%;
            }

            .brand-panel {
                height: 100%;
                min-height: 0;
                padding: 20px 30px;
            }

            .brand-logo-image {
                height: 50px;
            }

            .brand-description {
                margin-top: 20px;
            }

            .brand-description h1 {
                font-size: clamp(22px, 4vw, 30px);
            }

            .brand-description p {
                margin-top: 8px;
                font-size: 12px;
                line-height: 1.5;
            }

            .brand-decoration {
                margin-top: 15px;
            }

            .brand-footer {
                display: none;
            }

            .form-panel {
                height: 100%;
                min-height: 0;
                padding: 25px 35px;
            }

            .form-heading {
                margin-bottom: 22px;
            }

            .form-group {
                margin-bottom: 16px;
            }

            .form-options {
                margin-bottom: 20px;
            }

            .secure-note {
                margin-top: 18px;
            }
        }

        /* ==========================================
           MOBILE
        ========================================== */

        @media (max-width: 480px) {
            .login-wrapper {
                grid-template-rows: 32% 68%;
            }

            .brand-panel {
                padding: 18px 24px;
            }

            .brand-logo-image {
                height: 44px;
            }

            .brand-description {
                margin-top: 15px;
            }

            .brand-description h1 {
                font-size: 23px;
            }

            .brand-description p {
                font-size: 11px;
                line-height: 1.5;
            }

            .brand-decoration {
                margin-top: 10px;
            }

            .form-panel {
                padding: 20px 25px;
            }

            .form-heading h2 {
                font-size: 25px;
            }

            .form-heading p {
                font-size: 12px;
            }

            .form-heading {
                margin-bottom: 20px;
            }

            .form-group {
                margin-bottom: 14px;
            }

            .input-wrapper input {
                height: 45px;
            }

            .form-options {
                margin-bottom: 18px;
            }

            .login-button {
                height: 46px;
            }

            .secure-note {
                margin-top: 15px;
            }

            .staffo-notification-modal {
                max-width: 340px;
                padding: 26px 22px 22px;
            }
        }

        /* ==========================================
           VERY SHORT MOBILE SCREEN
        ========================================== */

        @media (max-height: 600px) and (max-width: 850px) {
            .login-wrapper {
                grid-template-rows: 30% 70%;
            }

            .brand-panel {
                padding-top: 12px;
                padding-bottom: 12px;
            }

            .brand-logo-image {
                height: 36px;
            }

            .brand-description {
                margin-top: 8px;
            }

            .brand-label {
                margin-bottom: 6px;
                font-size: 9px;
            }

            .brand-description h1 {
                font-size: 20px;
            }

            .brand-description p {
                margin-top: 5px;
                font-size: 10px;
            }

            .brand-decoration {
                display: none;
            }

            .form-panel {
                padding: 10px 25px;
            }

            .form-heading {
                margin-bottom: 12px;
            }

            .form-heading .welcome {
                margin-bottom: 5px;
                font-size: 10px;
            }

            .form-heading h2 {
                font-size: 21px;
            }

            .form-heading p {
                margin-top: 4px;
                font-size: 11px;
            }

            .form-group {
                margin-bottom: 9px;
            }

            .form-group label {
                margin-bottom: 5px;
                font-size: 11px;
            }

            .input-wrapper input {
                height: 38px;
            }

            .form-options {
                margin-bottom: 10px;
            }

            .login-button {
                height: 40px;
            }

            .secure-note {
                margin-top: 9px;
                font-size: 10px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .staffo-notification-overlay,
            .staffo-notification-modal,
            .staffo-notification-button {
                transition: none;
            }

            .staffo-notification-overlay.is-visible .staffo-notification-progress::after {
                animation: none;
            }
        }
    </style>
</head>

<body>

    <main class="login-wrapper">

        <!-- BRANDING PANEL -->
        <section class="brand-panel">

            <div class="brand-content">

                <div class="brand-logo">
                    <img
                        src="{{ asset('storage/img/logo2.png') }}"
                        alt="STAFFO Logo"
                        class="brand-logo-image"
                    >
                </div>

                <div class="brand-description">

                    <div class="brand-label">
                        Human Resource Information System
                    </div>

                    <h1>
                        Manage People.<br>
                        Empower <span>Growth.</span>
                    </h1>

                    <p>
                        Kelola sumber daya manusia dengan lebih mudah,
                        terstruktur, dan efisien melalui satu platform
                        terintegrasi.
                    </p>

                    <div class="brand-decoration">
                        <div class="decoration-line"></div>
                        <div class="decoration-line"></div>
                        <div class="decoration-line"></div>
                    </div>

                </div>

            </div>

            <div class="brand-footer">
                ©2026 STAFFO. Yogi - Dhasya - Furqan
            </div>

        </section>

        <!-- LOGIN FORM -->
        <section class="form-panel">

            <div class="form-content">

                <div class="form-heading">
                    <div class="welcome">Welcome Back</div>

                    <h2>Sign In</h2>

                    <p>
                        Masuk menggunakan akun Anda untuk melanjutkan
                        ke dashboard STAFFO.
                    </p>
                </div>

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="email">Email Address</label>

                        <div class="input-wrapper">
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="nama@email.com"
                                autocomplete="username"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>

                        <div class="input-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="password-input"
                                placeholder="Masukkan password Anda"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                id="togglePassword"
                            >
                                Show
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                {{ old('remember') ? 'checked' : '' }}
                            >

                            Ingat saya
                        </label>
                    </div>

                    <button type="submit" class="login-button">
                        Sign In to STAFFO
                    </button>

                </form>

                <div class="secure-note">
                    <span>●</span>
                    Secure access · Protected by STAFFO
                </div>

            </div>

        </section>

    </main>

    {{-- ==========================================
         STAFFO CUSTOM NOTIFICATION
    ========================================== --}}

    @php
        $notificationType = null;
        $notificationMessage = null;

        if ($errors->any()) {
            $notificationType = 'error';
            $notificationMessage = $errors->first();
        } elseif (session('success')) {
            $notificationType = 'success';
            $notificationMessage = session('success');
        } elseif (session('error')) {
            $notificationType = 'error';
            $notificationMessage = session('error');
        } elseif (session('warning')) {
            $notificationType = 'warning';
            $notificationMessage = session('warning');
        } elseif (session('info')) {
            $notificationType = 'info';
            $notificationMessage = session('info');
        }

        $notificationTitles = [
            'success' => 'Berhasil!',
            'error' => 'Terjadi Kesalahan!',
            'warning' => 'Perhatian!',
            'info' => 'Informasi',
        ];
    @endphp

    @if ($notificationType)

        <div
            class="staffo-notification-overlay"
            id="staffoNotificationOverlay"
        >

            <div
                class="staffo-notification-modal {{ $notificationType }}"
                id="staffoNotificationModal"
                role="alertdialog"
                aria-modal="true"
                aria-labelledby="staffoNotificationTitle"
            >

                {{-- Notification Icon --}}
                <div class="staffo-notification-icon">

                    @if ($notificationType === 'success')

                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2.2"
                                d="M5 13l4 4L19 7"
                            />
                        </svg>

                    @elseif ($notificationType === 'error')

                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>

                    @elseif ($notificationType === 'warning')

                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 9v4m0 4h.01M10.3 3.9L1.8 18.2A1.8 1.8 0 003.3 21h17.4a1.8 1.8 0 001.5-2.8L13.7 3.9a2 2 0 00-3.4 0z"
                            />
                        </svg>

                    @else

                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"
                            />
                        </svg>

                    @endif

                </div>

                <h3
                    class="staffo-notification-title"
                    id="staffoNotificationTitle"
                >
                    {{ $notificationTitles[$notificationType] }}
                </h3>

                <p class="staffo-notification-message">
                    {{ $notificationMessage }}
                </p>

                <button
                    type="button"
                    class="staffo-notification-button"
                    id="staffoNotificationClose"
                >
                    Mengerti
                </button>

                <div class="staffo-notification-progress"></div>

            </div>

        </div>

    @endif

    <!-- ==========================================
         JAVASCRIPT
    ========================================== -->

    <script>
        // Show / Hide Password
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', function () {
                const isPassword = passwordInput.type === 'password';

                passwordInput.type = isPassword ? 'text' : 'password';
                togglePassword.textContent = isPassword ? 'Hide' : 'Show';
            });
        }

        // STAFFO Notification
        document.addEventListener('DOMContentLoaded', function () {

            const overlay = document.getElementById('staffoNotificationOverlay');
            const closeButton = document.getElementById('staffoNotificationClose');

            if (!overlay || !closeButton) return;

            let closeTimer;

            function closeNotification() {
                overlay.classList.remove('is-visible');

                clearTimeout(closeTimer);

                setTimeout(() => {
                    overlay.remove();
                }, 300);
            }

            // Tampilkan popup dengan animasi
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    overlay.classList.add('is-visible');
                });
            });

            // Tombol Mengerti
            closeButton.addEventListener('click', closeNotification);

            // Klik area di luar popup
            overlay.addEventListener('click', function (event) {
                if (event.target === overlay) {
                    closeNotification();
                }
            });

            // Tombol Escape
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeNotification();
                }
            });

            // Otomatis tutup setelah 4 detik
            closeTimer = setTimeout(closeNotification, 4000);

        });
    </script>

</body>
</html>
