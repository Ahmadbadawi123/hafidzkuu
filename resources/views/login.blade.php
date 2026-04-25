
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Tahfidz Monitoring</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            overflow: hidden;
            position: relative;
        }

        /* ===== BACKGROUND ===== */
        .bg-wrapper {
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg, #1a6b2e 0%, #2d8a42 25%, #c8e6c9 55%, #e8f5e9 70%, #f1f8e9 85%, #c8e6c9 100%);
            z-index: 0;
        }

        /* Islamic geometric pattern overlay */
        .bg-pattern {
            position: absolute;
            inset: 0;
            opacity: 0.15;
            background-image:
                repeating-linear-gradient(
                    45deg,
                    transparent,
                    transparent 20px,
                    rgba(255,255,255,0.3) 20px,
                    rgba(255,255,255,0.3) 22px
                ),
                repeating-linear-gradient(
                    -45deg,
                    transparent,
                    transparent 20px,
                    rgba(255,255,255,0.3) 20px,
                    rgba(255,255,255,0.3) 22px
                );
        }

        /* Diamond/rhombus pattern like in the image */
        .bg-diamonds {
            position: absolute;
            inset: 0;
            opacity: 0.12;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60'%3E%3Cpath d='M30 5 L55 30 L30 55 L5 30 Z' fill='none' stroke='%23fff' stroke-width='1.5'/%3E%3Cpath d='M30 15 L45 30 L30 45 L15 30 Z' fill='none' stroke='%23fff' stroke-width='1'/%3E%3C/svg%3E");
            background-size: 60px 60px;
        }

        /* Top green border */
        .border-top {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 10px;
            background: linear-gradient(90deg, #1a5c2a, #2d8a42, #1a5c2a);
            z-index: 10;
        }

        /* Bottom green border */
        .border-bottom {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 10px;
            background: linear-gradient(90deg, #1a5c2a, #2d8a42, #1a5c2a);
            z-index: 10;
        }

        /* Mosque silhouette bottom */
        .mosque-silhouette {
            position: fixed;
            bottom: 10px;
            left: 0;
            right: 0;
            height: 200px;
            z-index: 1;
            overflow: hidden;
        }

        .mosque-silhouette svg {
            width: 100%;
            height: 100%;
        }

        /* ===== LOGO TOP LEFT ===== */
        .logo-area {
            position: fixed;
            top: 24px;
            left: 28px;
            z-index: 20;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 60px;
            height: 50px;
        }

        .logo-text {
            color: white;
            font-size: 18px;
            font-weight: 600;
            text-shadow: 0 1px 4px rgba(0,0,0,0.3);
            line-height: 1.2;
        }

        /* ===== DECORATIONS TOP RIGHT ===== */
        .deco-top-right {
            position: fixed;
            top: 10px;
            right: 20px;
            z-index: 20;
            display: flex;
            align-items: flex-start;
            gap: 6px;
        }

        .crescent {
            font-size: 56px;
            line-height: 1;
            filter: drop-shadow(0 2px 6px rgba(0,0,0,0.2));
        }

        .lantern {
            font-size: 38px;
            line-height: 1;
            filter: drop-shadow(0 2px 6px rgba(0,0,0,0.2));
        }

        .lantern-2 {
            font-size: 32px;
            line-height: 1;
            margin-top: 10px;
            filter: drop-shadow(0 2px 6px rgba(0,0,0,0.2));
        }

        /* ===== MAIN LAYOUT ===== */
        .page-wrapper {
            position: relative;
            z-index: 5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 80px 60px 60px;
        }

        .left-col {
            flex: 0 0 480px;
            max-width: 480px;
        }

        .right-col {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* ===== LOGIN CARD ===== */
        .login-card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 44px 40px 36px;
            box-shadow:
                0 8px 32px rgba(0, 80, 20, 0.18),
                0 2px 8px rgba(0,0,0,0.08);
            width: 100%;
        }

        .login-title {
            text-align: center;
            font-size: 32px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 6px;
            letter-spacing: -0.3px;
        }

        .login-subtitle {
            text-align: center;
            font-size: 13.5px;
            color: #666;
            margin-bottom: 32px;
            font-weight: 400;
        }

        /* Error box */
        .error-box {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #dc2626;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        /* ===== FORM FIELDS ===== */
        .field-group {
            margin-bottom: 16px;
        }

        .input-wrapper {
            display: flex;
            align-items: center;
            border: 1.5px solid #e0e0e0;
            border-radius: 12px;
            background: #fff;
            padding: 13px 16px;
            gap: 12px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .input-wrapper:focus-within {
            border-color: #2d8a42;
            box-shadow: 0 0 0 3px rgba(45, 138, 66, 0.12);
        }

        .input-icon {
            width: 22px;
            height: 22px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .input-icon svg {
            width: 20px;
            height: 20px;
        }

        .input-wrapper input {
            border: none;
            outline: none;
            background: transparent;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            color: #333;
            width: 100%;
        }

        .input-wrapper input::placeholder {
            color: #aaa;
            font-weight: 400;
        }

        /* ===== LOGIN BUTTON ===== */
        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #2d8a42 0%, #1a6b2e 60%, #145a26 100%);
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            margin-top: 8px;
            letter-spacing: 0.3px;
            box-shadow: 0 4px 15px rgba(29, 100, 50, 0.35);
            transition: transform 0.15s, box-shadow 0.15s;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(29, 100, 50, 0.45);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* ===== FORGOT PASSWORD ===== */
        .forgot-link {
            display: block;
            text-align: center;
            margin-top: 16px;
            font-size: 13.5px;
            color: #2d8a42;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .forgot-link:hover {
            color: #1a5c2a;
            text-decoration: underline;
        }

        /* Divider */
        .divider {
            border: none;
            border-top: 1px solid #e8e8e8;
            margin: 20px 0 14px;
        }

        /* ===== FOOTER COPYRIGHT ===== */
        .card-footer {
            text-align: center;
            font-size: 12px;
            color: #999;
        }

        /* Bottom page copyright */
        .page-footer {
            position: fixed;
            bottom: 18px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 13px;
            color: rgba(255,255,255,0.85);
            z-index: 10;
            text-shadow: 0 1px 3px rgba(0,0,0,0.3);
        }

        /* ===== QURAN ILLUSTRATION AREA ===== */
        .quran-illustration {
            position: relative;
            width: 500px;
            height: 440px;
        }

        /* Glow effect behind quran */
        .quran-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 380px;
            height: 380px;
            background: radial-gradient(circle, rgba(255,255,220,0.7) 0%, rgba(200,230,200,0.4) 50%, transparent 75%);
            border-radius: 50%;
            filter: blur(20px);
        }

        .quran-img-placeholder {
            position: relative;
            z-index: 2;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* SVG Quran on stand */
        .quran-svg-wrap {
            position: relative;
            z-index: 2;
            width: 100%;
            height: 100%;
        }

        /* ===== SPARKLES ===== */
        .sparkle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,150,0.8);
            animation: sparkle-anim 2.5s ease-in-out infinite;
        }
        .sparkle-1 { width:6px;height:6px; top:30%; left:20%; animation-delay:0s; }
        .sparkle-2 { width:4px;height:4px; top:60%; left:75%; animation-delay:0.8s; }
        .sparkle-3 { width:8px;height:8px; top:20%; left:65%; animation-delay:1.5s; }
        .sparkle-4 { width:5px;height:5px; top:75%; left:35%; animation-delay:0.4s; }

        @keyframes sparkle-anim {
            0%, 100% { opacity:0; transform:scale(0.5); }
            50% { opacity:1; transform:scale(1.2); }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 900px) {
            .page-wrapper { flex-direction: column; align-items: center; padding: 80px 20px 60px; }
            .left-col { max-width: 420px; width: 100%; }
            .right-col { display: none; }
        }
    </style>
</head>

<body>

<!-- Borders -->
<div class="border-top"></div>
<div class="border-bottom"></div>

<!-- Background -->
<div class="bg-wrapper">
    <div class="bg-pattern"></div>
    <div class="bg-diamonds"></div>
</div>

<!-- Mosque silhouette -->
<div class="mosque-silhouette">
    <svg viewBox="0 0 1440 200" preserveAspectRatio="xMidYMax meet" xmlns="http://www.w3.org/2000/svg">
        <g fill="rgba(20, 90, 40, 0.45)">
            <!-- Center large mosque -->
            <path d="M640 200 L640 80 Q650 40 660 30 Q670 20 680 30 Q690 20 700 30 Q710 40 720 80 L720 200 Z"/>
            <ellipse cx="680" cy="30" rx="22" ry="30"/>
            <rect x="620" y="100" width="120" height="100"/>
            <path d="M600 200 L600 120 L640 120 L640 200 Z"/>
            <path d="M720 200 L720 120 L760 120 L760 200 Z"/>
            <!-- Left minaret -->
            <rect x="610" y="90" width="18" height="110"/>
            <ellipse cx="619" cy="90" rx="12" ry="16"/>
            <!-- Right minaret -->
            <rect x="732" y="90" width="18" height="110"/>
            <ellipse cx="741" cy="90" rx="12" ry="16"/>

            <!-- Left side mosque cluster -->
            <path d="M300 200 L300 110 Q310 75 320 65 Q330 55 340 65 Q350 75 360 110 L360 200 Z"/>
            <ellipse cx="330" cy="65" rx="18" ry="24"/>
            <rect x="275" y="130" width="110" height="70"/>
            <rect x="285" y="100" width="14" height="100"/>
            <ellipse cx="292" cy="100" rx="10" ry="14"/>
            <rect x="361" y="100" width="14" height="100"/>
            <ellipse cx="368" cy="100" rx="10" ry="14"/>

            <!-- Right side mosque cluster -->
            <path d="M1080 200 L1080 110 Q1090 75 1100 65 Q1110 55 1120 65 Q1130 75 1140 110 L1140 200 Z"/>
            <ellipse cx="1110" cy="65" rx="18" ry="24"/>
            <rect x="1055" y="130" width="110" height="70"/>
            <rect x="1065" y="100" width="14" height="100"/>
            <ellipse cx="1072" cy="100" rx="10" ry="14"/>
            <rect x="1141" y="100" width="14" height="100"/>
            <ellipse cx="1148" cy="100" rx="10" ry="14"/>

            <!-- Far left small domes -->
            <rect x="50" y="150" width="80" height="50"/>
            <ellipse cx="90" cy="150" rx="40" ry="30"/>
            <rect x="155" y="160" width="60" height="40"/>
            <ellipse cx="185" cy="160" rx="30" ry="22"/>

            <!-- Far right small domes -->
            <rect x="1310" y="150" width="80" height="50"/>
            <ellipse cx="1350" cy="150" rx="40" ry="30"/>
            <rect x="1225" y="160" width="60" height="40"/>
            <ellipse cx="1255" cy="160" rx="30" ry="22"/>
        </g>
    </svg>
</div>

<!-- Logo top left -->
<div class="logo-area">
    <svg class="logo-icon" viewBox="0 0 70 60" fill="none" xmlns="http://www.w3.org/2000/svg">
        <!-- Mosque dome icon -->
        <ellipse cx="35" cy="22" rx="22" ry="22" fill="rgba(255,255,255,0.25)"/>
        <path d="M13 22 Q13 4 35 4 Q57 4 57 22" stroke="white" stroke-width="2.5" fill="rgba(255,255,255,0.15)"/>
        <!-- Main dome -->
        <path d="M18 28 Q18 12 35 12 Q52 12 52 28" fill="rgba(255,255,255,0.9)"/>
        <rect x="18" y="28" width="34" height="22" rx="2" fill="rgba(255,255,255,0.9)"/>
        <!-- Minaret left -->
        <rect x="10" y="22" width="8" height="28" rx="2" fill="rgba(255,255,255,0.85)"/>
        <ellipse cx="14" cy="22" rx="6" ry="8" fill="rgba(255,255,255,0.9)"/>
        <!-- Minaret right -->
        <rect x="52" y="22" width="8" height="28" rx="2" fill="rgba(255,255,255,0.85)"/>
        <ellipse cx="56" cy="22" rx="6" ry="8" fill="rgba(255,255,255,0.9)"/>
        <!-- Crescent on top -->
        <path d="M32 4 Q35 0 38 4 Q36 2 34 4 Z" fill="rgba(255,220,50,0.9)"/>
        <!-- Door -->
        <path d="M29 50 L29 38 Q35 34 41 38 L41 50 Z" fill="rgba(45,138,66,0.5)"/>
    </svg>
    <div class="logo-text">Tahfidz Monitoring</div>
</div>

<!-- Decorations top right -->
<div class="deco-top-right">
    <span class="crescent">🌙</span>
    <span class="lantern">🪔</span>
    <span class="lantern-2">🏮</span>
</div>

<!-- Page content -->
<div class="page-wrapper">

    <!-- LEFT: Login Card -->
    <div class="left-col">
        <div class="login-card">
            <h1 class="login-title">Login</h1>
            <p class="login-subtitle">Selamat datang di Sistem Monitoring Ujiian Tahfidz</p>
           
            {{-- Eror Message--}}
            @if(session('error'))
                <div class="error-box">
                     {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="/login">
                @csrf

                <!-- Email / NIS -->
                <div class="field-group">
                    <div class="input-wrapper">
                        <div class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="2" y="5" width="20" height="14" rx="3" fill="#2d8a42" opacity="0.15"/>
                                <rect x="2" y="5" width="20" height="14" rx="3" stroke="#2d8a42" stroke-width="2"/>
                                <path d="M2 8 L12 14 L22 8" stroke="#2d8a42" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <input
                            type="text"
                            name="login"
                            placeholder="Email atau NIS"
                            value="{{ old('login') }}"
                            required
                        >
                    </div>
                </div>

                <!-- Password -->
                <div class="field-group">
                    <div class="input-wrapper">
                        <div class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="11" r="3" fill="#2d8a42" opacity="0.2"/>
                                <circle cx="12" cy="11" r="3" stroke="#2d8a42" stroke-width="2"/>
                                <path d="M12 14 L12 18" stroke="#2d8a42" stroke-width="2.5" stroke-linecap="round"/>
                                <path d="M8 8 Q8 4 12 4 Q16 4 16 8" stroke="#2d8a42" stroke-width="2" fill="none"/>
                                <rect x="5" y="10" width="14" height="11" rx="3" stroke="#2d8a42" stroke-width="2"/>
                            </svg>
                        </div>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Password"
                            required
                        >
                    </div>
                </div>

                <!-- Login Button -->
                 <button type="submit" class="btn-login">
                    Login
                </button>

            </form>

            <!-- Forgot Password -->
            <a href="#" class="forgot-link">Lupa Password?</a>

            <hr class="divider">

            <div class="card-footer">
                &copy; 2024 Tahfidz Monitoring. All rights reserved.
            </div>
        </div>
    </div>

    <!-- RIGHT: Quran Illustration -->
    <div class="right-col">
        <div class="quran-illustration">
            <div class="quran-glow"></div>

            <!-- Sparkles -->
            <div class="sparkle sparkle-1"></div>
            <div class="sparkle sparkle-2"></div>
            <div class="sparkle sparkle-3"></div>
            <div class="sparkle sparkle-4"></div>

            <!-- Quran on stand SVG -->
            <div class="quran-svg-wrap">
                <svg viewBox="0 0 420 400" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%;filter:drop-shadow(0 20px 40px rgba(0,80,20,0.25))">
                    <!-- Glow behind quran -->
                    <defs>
                        <radialGradient id="centerGlow" cx="50%" cy="45%" r="40%">
                            <stop offset="0%" stop-color="#fffff0" stop-opacity="0.9"/>
                            <stop offset="60%" stop-color="#d4edda" stop-opacity="0.5"/>
                            <stop offset="100%" stop-color="transparent" stop-opacity="0"/>
                        </radialGradient>
                        <radialGradient id="pageGlow" cx="50%" cy="50%" r="50%">
                            <stop offset="0%" stop-color="#fffff5"/>
                            <stop offset="100%" stop-color="#f0f7f0"/>
                        </radialGradient>
                        <linearGradient id="coverLeft" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#1a6b2e"/>
                            <stop offset="100%" stop-color="#2d8a42"/>
                        </linearGradient>
                        <linearGradient id="coverRight" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#2d8a42"/>
                            <stop offset="100%" stop-color="#1a6b2e"/>
                        </linearGradient>
                        <linearGradient id="standGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#2d8a42"/>
                            <stop offset="100%" stop-color="#1a5c2a"/>
                        </linearGradient>
                        <linearGradient id="pageLeft" x1="100%" y1="0%" x2="0%" y2="0%">
                            <stop offset="0%" stop-color="#fffef5"/>
                            <stop offset="100%" stop-color="#f5f5e8"/>
                        </linearGradient>
                        <linearGradient id="pageRight" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#fffef5"/>
                            <stop offset="100%" stop-color="#f0f0e0"/>
                        </linearGradient>
                        <filter id="softShadow">
                            <feDropShadow dx="0" dy="6" stdDeviation="8" flood-color="rgba(0,60,20,0.25)"/>
                        </filter>
                    </defs>

                    <!-- Background glow -->
                    <ellipse cx="210" cy="200" rx="190" ry="170" fill="url(#centerGlow)"/>

                    <!-- ===== BOOK STAND ===== -->
                    <!-- Main stand body -->
                    <path d="M130 310 Q145 285 210 280 Q275 285 290 310 Q310 340 315 360 L105 360 Q110 340 130 310 Z" fill="url(#standGrad)" opacity="0.9"/>
                    <!-- Stand legs -->
                    <path d="M150 355 L135 385 Q132 390 140 390 L145 390 L165 360 Z" fill="#1a5c2a"/>
                    <path d="M270 355 L285 385 Q288 390 280 390 L275 390 L255 360 Z" fill="#1a5c2a"/>
                    <!-- Stand horizontal bar -->
                    <path d="M140 375 L280 375" stroke="#145020" stroke-width="5" stroke-linecap="round"/>
                    <!-- Stand highlight -->
                    <path d="M155 305 Q210 296 265 305" stroke="rgba(255,255,255,0.25)" stroke-width="3" fill="none" stroke-linecap="round"/>
                    <!-- Stand decorative lines -->
                    <path d="M160 320 Q210 314 260 320" stroke="rgba(255,255,255,0.2)" stroke-width="2" fill="none"/>
                    <path d="M155 335 Q210 328 265 335" stroke="rgba(255,255,255,0.15)" stroke-width="2" fill="none"/>

                    <!-- ===== BOOK PAGES STACK (bottom layers) ===== -->
                    <!-- Page thickness layers -->
                    <path d="M110 90 Q210 75 310 90 L308 290 Q210 302 112 290 Z" fill="#e8e0c8" opacity="0.6"/>
                    <path d="M112 88 Q210 73 308 88 L306 288 Q210 300 114 288 Z" fill="#ede5cc" opacity="0.5"/>
                    <path d="M115 85 Q210 70 305 85 L303 285 Q210 297 117 285 Z" fill="#f2ebd4" opacity="0.4"/>

                    <!-- ===== LEFT PAGE (open book) ===== -->
                    <path d="M116 88 Q163 74 210 78 L210 292 Q163 295 116 285 Z" fill="url(#pageLeft)"/>
                    <!-- Left page border/binding shadow -->
                    <path d="M116 88 Q118 186 116 285" stroke="#d4c9a8" stroke-width="1" fill="none"/>
                    <!-- Left page inner border (gold) -->
                    <path d="M126 98 Q162 86 205 89 L205 282 Q162 284 126 276 Z"
                        fill="none" stroke="#c8a832" stroke-width="1.5" opacity="0.7"/>
                    <!-- Arabic text lines LEFT -->
                    <g opacity="0.65" fill="#2a2a2a">
                        <!-- Line 1 -->
                        <rect x="138" y="108" width="58" height="3" rx="1.5"/>
                        <rect x="142" y="108" width="12" height="3" rx="1.5" fill="#1a6b2e"/>
                        <!-- Line 2 -->
                        <rect x="132" y="118" width="68" height="3" rx="1.5"/>
                        <!-- Line 3 -->
                        <rect x="136" y="128" width="62" height="3" rx="1.5"/>
                        <rect x="180" y="128" width="10" height="3" rx="1.5" fill="#c8a832" opacity="0.8"/>
                        <!-- Line 4 -->
                        <rect x="134" y="138" width="64" height="3" rx="1.5"/>
                        <!-- Line 5 -->
                        <rect x="138" y="148" width="60" height="3" rx="1.5"/>
                        <!-- Line 6 -->
                        <rect x="132" y="158" width="68" height="3" rx="1.5"/>
                        <rect x="138" y="158" width="14" height="3" rx="1.5" fill="#1a6b2e"/>
                        <!-- Line 7 -->
                        <rect x="136" y="168" width="64" height="3" rx="1.5"/>
                        <!-- Line 8 -->
                        <rect x="134" y="178" width="60" height="3" rx="1.5"/>
                        <!-- Decorative dot divider -->
                        <circle cx="207" cy="188" r="2" fill="#c8a832" opacity="0.8"/>
                        <!-- Line 9 -->
                        <rect x="138" y="196" width="62" height="3" rx="1.5"/>
                        <!-- Line 10 -->
                        <rect x="132" y="206" width="68" height="3" rx="1.5"/>
                        <rect x="174" y="206" width="12" height="3" rx="1.5" fill="#1a6b2e"/>
                        <!-- Line 11 -->
                        <rect x="136" y="216" width="64" height="3" rx="1.5"/>
                        <!-- Line 12 -->
                        <rect x="138" y="226" width="58" height="3" rx="1.5"/>
                        <!-- Line 13 -->
                        <rect x="132" y="236" width="66" height="3" rx="1.5"/>
                        <!-- Line 14 -->
                        <rect x="136" y="246" width="62" height="3" rx="1.5"/>
                        <!-- Line 15 -->
                        <rect x="138" y="256" width="60" height="3" rx="1.5"/>
                        <!-- Line 16 -->
                        <rect x="134" y="266" width="64" height="3" rx="1.5"/>
                    </g>

                    <!-- ===== RIGHT PAGE (open book) ===== -->
                    <path d="M210 78 Q257 74 304 88 L304 285 Q257 295 210 292 Z" fill="url(#pageRight)"/>
                    <!-- Right page inner border (gold) -->
                    <path d="M215 89 Q248 86 294 98 L294 276 Q248 284 215 282 Z"
                        fill="none" stroke="#c8a832" stroke-width="1.5" opacity="0.7"/>
                    <!-- Arabic text lines RIGHT -->
                    <g opacity="0.65" fill="#2a2a2a">
                        <rect x="222" y="108" width="62" height="3" rx="1.5"/>
                        <rect x="264" y="108" width="12" height="3" rx="1.5" fill="#1a6b2e"/>
                        <rect x="220" y="118" width="68" height="3" rx="1.5"/>
                        <rect x="224" y="128" width="60" height="3" rx="1.5"/>
                        <rect x="220" y="138" width="64" height="3" rx="1.5"/>
                        <rect x="224" y="148" width="60" height="3" rx="1.5"/>
                        <rect x="220" y="158" width="66" height="3" rx="1.5"/>
                        <rect x="254" y="158" width="10" height="3" rx="1.5" fill="#c8a832" opacity="0.8"/>
                        <rect x="222" y="168" width="62" height="3" rx="1.5"/>
                        <rect x="220" y="178" width="60" height="3" rx="1.5"/>
                        <circle cx="213" cy="188" r="2" fill="#c8a832" opacity="0.8"/>
                        <rect x="224" y="196" width="64" height="3" rx="1.5"/>
                        <rect x="220" y="206" width="68" height="3" rx="1.5"/>
                        <rect x="220" y="216" width="14" height="3" rx="1.5" fill="#1a6b2e"/>
                        <rect x="222" y="226" width="60" height="3" rx="1.5"/>
                        <rect x="220" y="236" width="66" height="3" rx="1.5"/>
                        <rect x="224" y="246" width="62" height="3" rx="1.5"/>
                        <rect x="222" y="256" width="60" height="3" rx="1.5"/>
                        <rect x="220" y="266" width="64" height="3" rx="1.5"/>
                    </g>

                    <!-- Center spine -->
                    <path d="M208 78 L208 292" stroke="#c8a832" stroke-width="2.5" opacity="0.5"/>
                    <path d="M212 78 L212 292" stroke="#c8a832" stroke-width="1" opacity="0.3"/>

                    <!-- ===== BOOK COVERS ===== -->
                    <!-- Left cover (green, slightly open/showing) -->
                    <path d="M112 88 Q115 186 112 285 L108 288 Q105 186 108 85 Z" fill="url(#coverLeft)"/>
                    <!-- Right cover -->
                    <path d="M308 88 Q305 186 308 285 L312 288 Q315 186 312 85 Z" fill="url(#coverRight)"/>
                    <!-- Cover decorative border -->
                    <path d="M108 85 Q210 70 312 85" stroke="#c8a832" stroke-width="2" fill="none" opacity="0.6"/>
                    <path d="M108 288 Q210 302 312 288" stroke="#c8a832" stroke-width="2" fill="none" opacity="0.6"/>

                    <!-- ===== PAGE CURL shadow at bottom ===== -->
                    <path d="M116 282 Q162 290 210 292 Q258 290 304 282 Q258 298 210 300 Q162 298 116 282 Z" fill="rgba(0,0,0,0.07)"/>

                    <!-- ===== PRAYER BEADS (tasbih) ===== -->
                    <!-- String -->
                    <path d="M105 295 Q145 340 175 360 Q195 372 215 368 Q235 364 250 350" stroke="#5a8a3c" stroke-width="2" fill="none" opacity="0.8"/>
                    <!-- Beads -->
                    <circle cx="108" cy="298" r="5" fill="#3a7a4a"/>
                    <circle cx="115" cy="308" r="5" fill="#4a8a5a"/>
                    <circle cx="122" cy="318" r="5" fill="#3a7a4a"/>
                    <circle cx="130" cy="328" r="5" fill="#4a8a5a"/>
                    <circle cx="140" cy="336" r="5" fill="#3a7a4a"/>
                    <circle cx="150" cy="344" r="5" fill="#4a8a5a"/>
                    <circle cx="160" cy="350" r="5" fill="#3a7a4a"/>
                    <circle cx="172" cy="357" r="5" fill="#4a8a5a"/>
                    <circle cx="184" cy="362" r="5" fill="#3a7a4a"/>
                    <circle cx="197" cy="365" r="5" fill="#4a8a5a"/>
                    <circle cx="210" cy="366" r="5" fill="#3a7a4a"/>
                    <circle cx="223" cy="364" r="5" fill="#4a8a5a"/>
                    <circle cx="235" cy="360" r="5" fill="#3a7a4a"/>
                    <circle cx="246" cy="353" r="5" fill="#4a8a5a"/>
                    <!-- Tassel -->
                    <path d="M250 350 L258 356 L254 380" stroke="#5a8a3c" stroke-width="2" fill="none"/>
                    <path d="M254 380 L250 395" stroke="#5a8a3c" stroke-width="1.5" fill="none"/>
                    <path d="M254 380 L256 396" stroke="#3a6a3a" stroke-width="1.5" fill="none"/>
                    <path d="M254 380 L252 396" stroke="#6a9a5a" stroke-width="1.5" fill="none"/>
                    <!-- Gold accent coin -->
                    <circle cx="258" cy="356" r="6" fill="#c8a832" opacity="0.9"/>
                    <circle cx="258" cy="356" r="4" fill="#e8c840" opacity="0.7"/>

                    <!-- ===== SPARKLE STARS ===== -->
                    <g fill="#ffe066" opacity="0.7">
                        <path d="M85 180 L87 176 L89 180 L87 184 Z"/>
                        <path d="M83 180 L91 180"/>
                        <path d="M330 150 L332 146 L334 150 L332 154 Z"/>
                        <path d="M328 150 L336 150"/>
                        <path d="M340 230 L342 227 L344 230 L342 233 Z"/>
                        <path d="M338 230 L346 230"/>
                        <path d="M95 240 L97 237 L99 240 L97 243 Z"/>
                        <path d="M93 240 L101 240"/>
                    </g>
                </svg>
            </div>
        </div>
    </div>

</div>

<!-- Page footer -->
<div class="page-footer">
    &copy; 2024 Tahfidz Monitoring. All rights reserved.
</div>

<script>
function togglePassword() {
    let x = document.getElementById("password");
    x.type = (x.type === "password") ? "text" : "password";
}
</script>

</body>
</html>