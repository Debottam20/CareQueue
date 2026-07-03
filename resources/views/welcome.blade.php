<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CareQueue - Your Health, Your Schedule</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #0A6E5C;
            --primary-light: #0F9178;
            --primary-dark: #084E42;
            --accent: #FF6B6B;
            --accent-light: #FF8E8E;
            --cream: #FFF8F0;
            --warm-white: #FFFBF7;
            --text-dark: #1A3A34;
            --text-muted: #5A6F6A;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
            overflow-x: hidden;
            height: 100vh;
        }

        .main-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            height: 100vh;
            position: relative;
        }

        /* Left Side - Visual/Brand Section */
        .visual-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--primary-dark) 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 4rem;
        }

        .grain-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            opacity: 0.05;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 400 400' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='4' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
        }

        .floating-shapes {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.15;
            animation: float 25s infinite ease-in-out;
        }

        .shape-1 {
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            top: -150px;
            right: -100px;
            animation-delay: 0s;
        }

        .shape-2 {
            width: 300px;
            height: 300px;
            background: rgba(255, 107, 107, 0.2);
            bottom: -80px;
            left: -50px;
            animation-delay: -8s;
        }

        .shape-3 {
            width: 250px;
            height: 250px;
            background: rgba(255, 255, 255, 0.08);
            top: 30%;
            left: 20%;
            animation-delay: -15s;
        }

        @keyframes float {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            25% {
                transform: translate(40px, -40px) scale(1.1);
            }
            50% {
                transform: translate(-30px, 30px) scale(0.9);
            }
            75% {
                transform: translate(30px, 40px) scale(1.05);
            }
        }

        .visual-content {
            position: relative;
            z-index: 2;
            animation: fadeInLeft 1s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .logo {
            font-family: 'DM Serif Display', serif;
            font-size: 5rem;
            font-weight: 400;
            color: white;
            margin-bottom: 1.5rem;
            letter-spacing: -0.02em;
            line-height: 1;
        }

        .logo-accent {
            display: inline-block;
            color: var(--accent-light);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        .tagline {
            font-size: 1.5rem;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 300;
            margin-bottom: 3rem;
            letter-spacing: 0.02em;
        }

        .hero-description {
            font-size: 1.125rem;
            line-height: 1.8;
            color: rgba(255, 255, 255, 0.85);
            max-width: 500px;
            margin-bottom: 3rem;
        }

        .features-list {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            animation: fadeInLeft 1s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .feature-item:nth-child(1) { animation-delay: 0.2s; opacity: 0; animation-fill-mode: forwards; }
        .feature-item:nth-child(2) { animation-delay: 0.4s; opacity: 0; animation-fill-mode: forwards; }
        .feature-item:nth-child(3) { animation-delay: 0.6s; opacity: 0; animation-fill-mode: forwards; }

        .feature-icon-box {
            width: 56px;
            height: 56px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .feature-item:hover .feature-icon-box {
            transform: scale(1.1) rotate(-5deg);
        }

        .feature-text {
            color: white;
        }

        .feature-title {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .feature-desc {
            font-size: 0.875rem;
            color: rgba(255, 255, 255, 0.7);
        }

        /* Right Side - Auth Section */
        .auth-section {
            background: linear-gradient(135deg, var(--cream) 0%, var(--warm-white) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 4rem;
            position: relative;
        }

        .auth-content {
            width: 100%;
            max-width: 460px;
            animation: fadeInRight 1s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .auth-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .auth-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 0.75rem;
            letter-spacing: -0.02em;
        }

        .auth-subtitle {
            font-size: 1.125rem;
            color: var(--text-muted);
            font-weight: 400;
            line-height: 1.6;
        }

        .button-group {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            margin-bottom: 3rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem 2rem;
            border-radius: 16px;
            font-weight: 600;
            font-size: 1.0625rem;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
            border: none;
            cursor: pointer;
            letter-spacing: 0.01em;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.25);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn:hover::before {
            width: 400px;
            height: 400px;
        }

        .btn span {
            position: relative;
            z-index: 1;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            box-shadow: 0 8px 32px -8px rgba(10, 110, 92, 0.5);
            animation: fadeIn 1s cubic-bezier(0.16, 1, 0.3, 1) 0.3s both;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px -8px rgba(10, 110, 92, 0.6);
        }

        .btn-primary:active {
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: white;
            color: var(--primary);
            border: 2px solid var(--primary);
            box-shadow: 0 4px 24px -4px rgba(10, 110, 92, 0.2);
            animation: fadeIn 1s cubic-bezier(0.16, 1, 0.3, 1) 0.4s both;
        }

        .btn-secondary:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 32px -4px rgba(10, 110, 92, 0.4);
        }

        .btn-secondary:active {
            transform: translateY(-1px);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 2rem 0;
            opacity: 0;
            animation: fadeIn 1s cubic-bezier(0.16, 1, 0.3, 1) 0.5s forwards;
        }

        .divider-line {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(10, 110, 92, 0.2), transparent);
        }

        .divider-text {
            font-size: 0.875rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            padding: 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 24px -4px rgba(10, 110, 92, 0.1);
            opacity: 0;
            animation: fadeIn 1s cubic-bezier(0.16, 1, 0.3, 1) 0.6s forwards;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 0.25rem;
            line-height: 1;
        }

        .stat-label {
            font-size: 0.8125rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Mobile Responsive */
        @media (max-width: 1024px) {
            .main-container {
                grid-template-columns: 1fr;
                height: auto;
                min-height: 100vh;
            }

            .visual-section {
                padding: 3rem 2rem;
                min-height: 60vh;
            }

            .logo {
                font-size: 3.5rem;
            }

            .tagline {
                font-size: 1.25rem;
            }

            .auth-section {
                padding: 3rem 2rem;
            }

            .auth-title {
                font-size: 2rem;
            }

            .stats-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 1rem;
                padding: 1.5rem;
            }

            .stat-number {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 640px) {
            .visual-section {
                padding: 2rem 1.5rem;
            }

            .logo {
                font-size: 2.75rem;
            }

            .tagline {
                font-size: 1.125rem;
            }

            .hero-description {
                font-size: 1rem;
            }

            .auth-section {
                padding: 2rem 1.5rem;
            }

            .auth-title {
                font-size: 1.75rem;
            }

            .auth-subtitle {
                font-size: 1rem;
            }

            .btn {
                padding: 1.125rem 1.75rem;
                font-size: 1rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 1.25rem;
            }

            .features-list {
                gap: 1.25rem;
            }

            .feature-icon-box {
                width: 48px;
                height: 48px;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Left Side - Visual/Brand -->
        <div class="visual-section">
            <div class="grain-overlay"></div>
            <div class="floating-shapes">
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="shape shape-3"></div>
            </div>

            <div class="visual-content">
                <h1 class="logo">Care<span class="logo-accent">Queue</span></h1>
                <p class="tagline">Your Health, Your Schedule</p>

                <p class="hero-description">
                    Modern healthcare booking made simple. Connect with doctors, manage appointments, and take control of your health journey.
                </p>

                <div class="features-list">
                    <div class="feature-item">
                        <div class="feature-icon-box">📅</div>
                        <div class="feature-text">
                            <div class="feature-title">Instant Booking</div>
                            <div class="feature-desc">Schedule appointments in seconds</div>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon-box">⏰</div>
                        <div class="feature-text">
                            <div class="feature-title">Real-Time Availability</div>
                            <div class="feature-desc">See doctor schedules updated live</div>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon-box">✨</div>
                        <div class="feature-text">
                            <div class="feature-title">Unified Dashboard</div>
                            <div class="feature-desc">Manage all visits in one place</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Auth -->
        <div class="auth-section">
            <div class="auth-content">
                <div class="auth-header">
                    <h2 class="auth-title">Get Started Today</h2>
                    <p class="auth-subtitle">Join thousands who've simplified their healthcare scheduling</p>
                </div>

                <div class="button-group">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            <span>Create Free Account</span>
                        </a>
                    @endif
                    <a href="{{ route('login') }}" class="btn btn-secondary">
                        <span>Sign In</span>
                    </a>
                </div>

                <div class="divider">
                    <div class="divider-line"></div>
                    <span class="divider-text">Trusted by patients everywhere</span>
                    <div class="divider-line"></div>
                </div>

                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-number">50K+</div>
                        <div class="stat-label">Appointments</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Doctors</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">4.9★</div>
                        <div class="stat-label">Rating</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
