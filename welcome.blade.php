<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>TitanVaultGym - Premium Fitness Hub</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                background: #090d16 !important;
                background-image: radial-gradient(circle at top, rgba(37, 99, 235, 0.25), transparent 50%), 
                                  radial-gradient(circle at bottom, rgba(168, 85, 247, 0.1), transparent 50%) !important;
                color: #e2e8f0 !important;
                font-family: 'Figtree', sans-serif;
                min-height: 100vh;
                margin: 0;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                box-sizing: border-box;
            }
            .container-gym {
                width: 100%;
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 24px;
                box-sizing: border-box;
            }
            .navbar-gym {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 24px 0;
            }
            .logo-text {
                font-weight: 800;
                font-size: 1.5rem;
                letter-spacing: 0.05em;
                background: linear-gradient(to right, #60a5fa, #818cf8);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }
            .hero-gym {
                text-align: center;
                max-width: 800px;
                margin: auto;
                padding: 60px 24px;
                box-sizing: border-box;
            }
            .badge-gym {
                display: inline-block;
                padding: 6px 16px;
                border-radius: 9999px;
                background: rgba(59, 130, 246, 0.1);
                border: 1px solid rgba(59, 130, 246, 0.2);
                color: #60a5fa;
                font-size: 0.875rem;
                font-weight: 600;
                text-transform: uppercase;
                margin-bottom: 24px;
            }
            .title-gym {
                font-size: 4rem;
                font-weight: 900;
                color: #ffffff;
                line-height: 1.1;
                margin-top: 0;
                margin-bottom: 24px;
                letter-spacing: -0.02em;
            }
            .highlight-text {
                background: linear-gradient(to right, #3b82f6, #22d3ee);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }
            .desc-gym {
                font-size: 1.25rem;
                color: #94a3b8;
                line-height: 1.6;
                margin-bottom: 40px;
            }
            .btn-primary-gym {
                display: inline-block;
                padding: 16px 36px;
                border-radius: 12px;
                background: linear-gradient(to right, #2563eb, #4f46e5);
                color: #ffffff !important;
                font-weight: 700;
                font-size: 1.125rem;
                text-decoration: none;
                box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.4);
                transition: all 0.2s;
            }
            .btn-primary-gym:hover {
                opacity: 0.95;
                transform: translateY(-2px);
            }
            .btn-nav {
                padding: 10px 20px;
                border-radius: 8px;
                text-decoration: none;
                font-weight: 600;
                font-size: 0.95rem;
                transition: all 0.2s;
            }
            .btn-nav-outline {
                border: 1px solid #334155;
                color: #cbd5e1 !important;
            }
            .btn-nav-outline:hover {
                background: #1e293b;
            }
            .btn-nav-solid {
                background: #2563eb;
                color: #ffffff !important;
            }
            .btn-nav-solid:hover {
                background: #1d4ed8;
            }
            .footer-gym {
                text-align: center;
                padding: 24px;
                border-top: 1px solid rgba(255, 255, 255, 0.05);
                font-size: 0.875rem;
                color: #64748b;
            }
            @media (max-width: 768px) {
                .title-gym { font-size: 2.5rem; }
                .desc-gym { font-size: 1.1rem; }
            }
        </style>
    </head>
    <body>
        
        <div class="container-gym">
            <nav class="navbar-gym">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <x-application-logo style="width: 44px; height: 44px;" />
                    <span class="logo-text">TITANVAULT</span>
                </div>
                
                <div style="display: flex; gap: 12px;">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-nav btn-nav-solid">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn-nav btn-nav-outline">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn-nav btn-nav-solid">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </nav>
        </div>

        <main class="hero-gym">
            <div class="badge-gym">
                ⚡ Welcome to the Vault
            </div>
            
            <h1 class="title-gym">
                FORGE YOUR <span class="highlight-text">IRON WILL</span>
            </h1>
            
            <p class="desc-gym">
                Sistem manajemen keanggotaan pintar TitanVaultGym. Kelola paket latihan, pantau member, dan akses kartu digital kamu dalam satu platform premium.
            </p>

            <div>
                <a href="{{ route('login') }}" class="btn-primary-gym">
                    Masuk Member & Admin Area →
                </a>
            </div>
        </main>

        <footer class="footer-gym">
            &copy; 2026 TitanVaultGym. Built for Peak Performance.
        </footer>

    </body>
</html>