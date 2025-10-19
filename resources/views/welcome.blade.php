<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>EasyStock - Gestion de Stock Professionnelle</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon-192x192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="msapplication-TileImage" content="{{ asset('favicon-192x192.png') }}">
    <meta name="msapplication-TileColor" content="#ff6b35">

    <!-- PWA Meta Tags -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#ff6b35">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="EasyStock">
    <meta name="application-name" content="EasyStock">
    <meta name="msapplication-TileColor" content="#ff6b35">
    <meta name="msapplication-config" content="{{ asset('browserconfig.xml') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <style>
        :root {
            --primary-color: #ff6b35;
            --secondary-color: #2c3e50;
            --accent-color: #3498db;
            --success-color: #27ae60;
            --text-dark: #2c3e50;
            --text-light: #7f8c8d;
            --bg-light: #f8f9fa;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            padding: 0;
        }

        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            z-index: -1;
        }

        .hero-bg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .container-custom {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            min-height: 100vh;
        }

        .hero-text {
            z-index: 2;
        }

        .hero-logo {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .logo-img {
            width: 80px;
            height: 80px;
            margin-right: 20px;
            filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.2));
        }

        .logo-text {
            font-size: 3.5rem;
            font-weight: 800;
            color: white;
            text-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .logo-easy {
            color: #ffffff;
        }

        .logo-stock {
            color: var(--primary-color);
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 20px;
            line-height: 1.2;
            text-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
        }

        .hero-subtitle {
            font-size: 1.3rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 40px;
            line-height: 1.6;
            font-weight: 400;
        }

        .features-list {
            list-style: none;
            margin-bottom: 50px;
        }

        .features-list li {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.1rem;
        }

        .features-list i {
            color: var(--primary-color);
            margin-right: 15px;
            font-size: 1.2rem;
            width: 20px;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .btn-primary-custom {
            background: linear-gradient(45deg, var(--primary-color), #ff8c42);
            border: none;
            padding: 18px 40px;
            font-size: 1.2rem;
            font-weight: 600;
            color: white;
            border-radius: 50px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
            color: white;
            text-decoration: none;
        }

        .btn-primary-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary-custom:hover::before {
            left: 100%;
        }

        .btn-secondary-custom {
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.3);
            padding: 16px 38px;
            font-size: 1.2rem;
            font-weight: 600;
            color: white;
            border-radius: 50px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .btn-secondary-custom:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.5);
            color: white;
            text-decoration: none;
            transform: translateY(-2px);
        }

        .hero-visual {
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .dashboard-preview {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--shadow-hover);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            max-width: 500px;
            width: 100%;
        }

        .dashboard-header {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }

        .dashboard-logo {
            width: 40px;
            height: 40px;
            margin-right: 15px;
        }

        .dashboard-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: linear-gradient(135deg, var(--accent-color), #5dade2);
            color: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .features-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            padding: 15px;
            background: var(--bg-light);
            border-radius: 10px;
            font-size: 0.9rem;
            color: var(--text-dark);
        }

        .feature-item i {
            color: var(--primary-color);
            margin-right: 10px;
            font-size: 1.1rem;
        }

        .floating-elements {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .floating-element {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .floating-element:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            width: 60px;
            height: 60px;
            top: 60%;
            left: 80%;
            animation-delay: 2s;
        }

        .floating-element:nth-child(3) {
            width: 40px;
            height: 40px;
            top: 80%;
            left: 20%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-content {
                grid-template-columns: 1fr;
                gap: 40px;
                text-align: center;
                padding: 40px 0;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .logo-text {
                font-size: 2.5rem;
            }

            .cta-buttons {
                justify-content: center;
            }

            .dashboard-preview {
                max-width: 350px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 2rem;
            }

            .logo-text {
                font-size: 2rem;
            }

            .btn-primary-custom,
            .btn-secondary-custom {
                padding: 15px 30px;
                font-size: 1rem;
                width: 100%;
                justify-content: center;
            }

            .cta-buttons {
                flex-direction: column;
            }
        }

        /* Animation Classes */
        .animate-fade-in {
            animation: fadeIn 1s ease-out;
        }

        .animate-slide-up {
            animation: slideUp 0.8s ease-out;
        }

        .animate-slide-right {
            animation: slideRight 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideRight {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="hero-bg"></div>
        
        <div class="floating-elements">
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
        </div>

        <div class="container-custom">
            <div class="hero-content">
                <!-- Hero Text -->
                <div class="hero-text animate-slide-right">
                    <div class="hero-logo">
                        <img src="{{ asset('images/EasyLogo.png') }}" alt="EasyStock Logo" class="logo-img">
                        <div class="logo-text">
                            <span class="logo-easy">Easy</span><span class="logo-stock">Stock</span>
                        </div>
                    </div>
                    
                    <h1 class="hero-title animate-fade-in">Gestion de Stock<br><span style="color: var(--primary-color);">Intelligente</span></h1>
                    
                    <p class="hero-subtitle animate-slide-up">
                        Simplifiez votre gestion d'inventaire avec notre solution professionnelle. 
                        Suivez vos stocks en temps réel, gérez vos ventes et optimisez vos profits.
                    </p>
                    
                    <ul class="features-list animate-slide-up">
                        <li><i class="fas fa-chart-line"></i> Suivi en temps réel</li>
                        <li><i class="fas fa-users"></i> Gestion multi-utilisateurs</li>
                        <li><i class="fas fa-file-invoice"></i> Facturation automatique</li>
                        <li><i class="fas fa-mobile-alt"></i> Interface responsive</li>
                    </ul>
                    
                    <div class="cta-buttons animate-slide-up">
                        <a href="{{ url('/login') }}" class="btn-primary-custom">
                            <i class="fas fa-sign-in-alt"></i>
                            Commencer
                        </a>
                        <a href="#features" class="btn-secondary-custom">
                            <i class="fas fa-play"></i>
                            Découvrir
                        </a>
                    </div>
                </div>

                <!-- Hero Visual -->
                <div class="hero-visual animate-slide-up">
                    <div class="dashboard-preview">
                        <div class="dashboard-header">
                            <img src="{{ asset('images/EasyLogo.png') }}" alt="Logo" class="dashboard-logo">
                            <div class="dashboard-title">Tableau de Bord</div>
                        </div>
                        
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-number">145</div>
                                <div class="stat-label">Produits</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number">12K</div>
                                <div class="stat-label">Chiffre d'affaires</div>
                            </div>
                        </div>
                        
                        <div class="features-grid">
                            <div class="feature-item">
                                <i class="fas fa-box"></i>
                                Stock
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-shopping-cart"></i>
                                Ventes
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-file-alt"></i>
                                Factures
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-chart-bar"></i>
                                Rapports
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- PWA Script -->
    <script src="{{ asset('js/pwa.js') }}"></script>
    
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add animation delay to elements
        document.addEventListener('DOMContentLoaded', function() {
            const animatedElements = document.querySelectorAll('.animate-slide-up, .animate-slide-right, .animate-fade-in');
            animatedElements.forEach((element, index) => {
                element.style.animationDelay = `${index * 0.2}s`;
            });
        });
    </script>
</body>
</html>
