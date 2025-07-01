<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>THE KEY - Excellence Immobilière</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --sapphire: #3C607D;
            --royal-blue: #112250;
            --quicksand: #E0C58F;
            --swan-wing: #F5F0E9;
            --shellstone: #D9CBC2;
            --gradient-primary: linear-gradient(135deg, var(--royal-blue) 0%, var(--sapphire) 100%);
            --gradient-secondary: linear-gradient(135deg, var(--quicksand) 0%, var(--shellstone) 100%);
            --shadow-elegant: 0 20px 40px rgba(17, 34, 80, 0.15);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--swan-wing);
            color: var(--royal-blue);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Navbar Améliorée */
        .navbar {
            background-color: rgba(245, 240, 233, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 4px 30px rgba(17, 34, 80, 0.08);
            border-bottom: 1px solid rgba(224, 197, 143, 0.2);
            padding: 0;
            height: 80px;
            transition: all 0.4s ease;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .navbar.scrolled {
            height: 70px;
            background-color: rgba(245, 240, 233, 0.98);
            box-shadow: 0 4px 20px rgba(17, 34, 80, 0.15);
        }

        .navbar-container {
            height: 100%;
            display: flex;
            align-items: center;
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--royal-blue) !important;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            height: 100%;
            padding: 0;
            margin-right: 2rem;
            position: relative;
        }

        .navbar-brand::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--gradient-secondary);
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.4s ease;
        }

        .navbar-brand:hover::after {
            transform: scaleX(1);
            transform-origin: left;
        }

        .navbar-brand img {
            height: 50px;
            width: auto;
            margin-right: 12px;
            transition: all 0.4s ease;
        }

        .navbar-nav {
            height: 100%;
            display: flex;
            align-items: center;
        }

        .nav-item {
            height: 100%;
            display: flex;
            align-items: center;
        }

        .nav-link {
            color: var(--royal-blue) !important;
            font-weight: 500;
            margin: 0;
            position: relative;
            font-size: 1rem;
            transition: all 0.3s ease;
            padding: 0 1.2rem;
            height: 100%;
            display: flex;
            align-items: center;
        }

        .nav-link:hover {
            color: var(--sapphire) !important;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 10%;
            width: 80%;
            height: 3px;
            background: var(--gradient-secondary);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .nav-link:hover::before {
            transform: scaleX(1);
        }

        .nav-link.active::before {
            transform: scaleX(1);
        }

        /* Boutons de la navbar */
        .navbar-buttons {
            display: flex;
            gap: 10px;
            margin-left: 1rem;
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
            border: none;
            font-weight: 600;
            padding: 0.6rem 1.2rem;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(17, 34, 80, 0.2);
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(17, 34, 80, 0.3);
            background: linear-gradient(135deg, var(--sapphire) 0%, var(--royal-blue) 100%);
        }

        .btn-gold {
            background: var(--gradient-secondary);
            color: var(--royal-blue);
            border: none;
            font-weight: 600;
            padding: 0.6rem 1.2rem;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(224, 197, 143, 0.3);
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .btn-gold:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(224, 197, 143, 0.4);
        }

        .btn-outline-blue {
            border: 2px solid var(--sapphire);
            color: var(--sapphire);
            background: transparent;
            font-weight: 600;
            padding: 0.6rem 1.2rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .btn-outline-blue:hover {
            background: var(--sapphire);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(60, 96, 125, 0.2);
        }

        /* Dropdown Menu */
        .dropdown-menu {
            background: rgba(245, 240, 233, 0.98);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(224, 197, 143, 0.2);
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(17, 34, 80, 0.1);
            padding: 1rem 0;
            margin-top: 0.5rem;
            min-width: 200px;
            animation: dropdownFade 0.3s ease;
        }

        @keyframes dropdownFade {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-item {
            color: var(--royal-blue);
            font-weight: 500;
            padding: 0.7rem 1.5rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .dropdown-item:hover {
            background: linear-gradient(90deg, rgba(224, 197, 143, 0.1) 0%, rgba(245, 240, 233, 0) 100%);
            color: var(--sapphire);
            padding-left: 2rem;
        }

        .dropdown-item::before {
            content: '';
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 2px;
            background: var(--quicksand);
            transition: width 0.3s ease;
        }

        .dropdown-item:hover::before {
            width: 10px;
        }

        /* Navbar Toggler */
        .navbar-toggler {
            border: none;
            background: transparent;
            padding: 0;
            width: 40px;
            height: 40px;
            position: relative;
            transition: all 0.3s ease;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        .navbar-toggler-icon {
            background-image: none !important;
            position: relative;
            height: 2px;
            width: 30px;
            background: var(--royal-blue);
            display: block;
            transition: all 0.3s ease;
            margin: 6px 0;
        }

        .navbar-toggler-icon::before,
        .navbar-toggler-icon::after {
            content: '';
            position: absolute;
            height: 2px;
            width: 30px;
            background: var(--royal-blue);
            display: block;
            transition: all 0.3s ease;
        }

        .navbar-toggler-icon::before {
            top: -8px;
        }

        .navbar-toggler-icon::after {
            bottom: -8px;
        }

        .navbar-toggler[aria-expanded="true"] .navbar-toggler-icon {
            background: transparent;
        }

        .navbar-toggler[aria-expanded="true"] .navbar-toggler-icon::before {
            transform: rotate(45deg);
            top: 0;
        }

        .navbar-toggler[aria-expanded="true"] .navbar-toggler-icon::after {
            transform: rotate(-45deg);
            bottom: 0;
        }

        /* Responsive Navbar */
        @media (max-width: 991.98px) {
            .navbar {
                height: auto;
                padding: 0.5rem 0;
            }
            
            .navbar-collapse {
                background: rgba(245, 240, 233, 0.98);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border-radius: 0 0 20px 20px;
                box-shadow: 0 10px 30px rgba(17, 34, 80, 0.1);
                padding: 1rem;
                max-height: 80vh;
                overflow-y: auto;
            }
            
            .nav-item {
                height: auto;
            }
            
            .nav-link {
                height: auto;
                padding: 1rem;
                border-radius: 10px;
            }
            
            .nav-link:hover {
                background: rgba(224, 197, 143, 0.1);
            }
            
            .nav-link::before {
                display: none;
            }
            
            .navbar-buttons {
                flex-direction: column;
                margin: 1rem 0;
                width: 100%;
            }
            
            .navbar-buttons .btn {
                width: 100%;
                margin: 0.5rem 0;
            }
        }

        /* Footer Amélioré */
        .footer {
            background: var(--gradient-primary);
            color: var(--swan-wing);
            padding: 0;
            position: relative;
            overflow: hidden;
        }

        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-secondary);
        }

        .footer-main {
            padding: 4rem 0 2rem;
            position: relative;
        }

        .footer-brand {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--quicksand);
            margin-bottom: 1.5rem;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .footer-description {
            font-size: 1.1rem;
            line-height: 1.8;
            color: rgba(245, 240, 233, 0.9);
            margin-bottom: 2rem;
            max-width: 350px;
        }

        .footer-section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--quicksand);
            margin-bottom: 1.5rem;
            position: relative;
            display: inline-block;
        }

        .footer-section-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 40px;
            height: 2px;
            background: var(--quicksand);
            border-radius: 1px;
        }

        .footer-link {
            color: rgba(245, 240, 233, 0.8);
            text-decoration: none;
            font-size: 1rem;
            line-height: 2.2;
            transition: all 0.3s ease;
            display: block;
            position: relative;
            padding-left: 0;
        }

        .footer-link:hover {
            color: var(--quicksand);
            padding-left: 10px;
            text-decoration: none;
        }

        .footer-link::before {
            content: '';
            position: absolute;
            left: -15px;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 1px;
            background: var(--quicksand);
            transition: width 0.3s ease;
        }

        .footer-link:hover::before {
            width: 8px;
        }

        /* Contact Info Styling */
        .contact-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.2rem;
            color: rgba(245, 240, 233, 0.9);
            font-size: 1rem;
            line-height: 1.6;
        }

        .contact-icon {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            margin-top: 2px;
            color: var(--quicksand);
            font-size: 1.1rem;
        }

        .contact-text {
            flex: 1;
        }

        /* Social Links */
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 2rem;
        }

        .social-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background: rgba(245, 240, 233, 0.1);
            border: 2px solid rgba(224, 197, 143, 0.3);
            border-radius: 50%;
            color: var(--quicksand);
            font-size: 1.2rem;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }

        .social-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--gradient-secondary);
            border-radius: 50%;
            transform: scale(0);
            transition: transform 0.4s ease;
            z-index: 0;
        }

        .social-link i {
            position: relative;
            z-index: 1;
            transition: all 0.3s ease;
        }

        .social-link:hover::before {
            transform: scale(1);
        }

        .social-link:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(224, 197, 143, 0.3);
            border-color: var(--quicksand);
        }

        .social-link:hover i {
            color: var(--royal-blue);
        }

        /* Footer Bottom */
        .footer-bottom {
            background: rgba(0, 0, 0, 0.2);
            padding: 1.5rem 0;
            border-top: 1px solid rgba(224, 197, 143, 0.2);
        }

        .footer-bottom-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .copyright {
            color: rgba(245, 240, 233, 0.8);
            font-size: 0.95rem;
            margin: 0;
        }

        .footer-bottom-links {
            display: flex;
            gap: 2rem;
        }

        .footer-bottom-link {
            color: rgba(245, 240, 233, 0.8);
            text-decoration: none;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .footer-bottom-link:hover {
            color: var(--quicksand);
            text-decoration: none;
        }

        /* Content Section */
        .content-section {
            padding: 100px 0 40px;
            min-height: calc(100vh - 200px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .footer-brand {
                font-size: 2rem;
                text-align: center;
            }
            
            .footer-description {
                text-align: center;
                max-width: 100%;
            }
            
            .social-links {
                justify-content: center;
            }
            
            .footer-bottom-content {
                flex-direction: column;
                text-align: center;
            }
            
            .footer-bottom-links {
                justify-content: center;
            }
        }

        /* Animation pour les éléments du footer */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .footer-animate {
            animation: fadeInUp 0.8s ease forwards;
        }

        .footer-animate:nth-child(1) { animation-delay: 0.1s; }
        .footer-animate:nth-child(2) { animation-delay: 0.2s; }
        .footer-animate:nth-child(3) { animation-delay: 0.3s; }
        .footer-animate:nth-child(4) { animation-delay: 0.4s; }
    </style>
</head>
<body>
    <!-- Navbar Améliorée -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container navbar-container">
            <a class="navbar-brand" href="/">
                <img src="{{ asset('image/lg2.png') }}" alt="THE KEY Logo">
                <span>THE KEY</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('properties*') ? 'active' : '' }}" href="/properties">Propriètés</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('favorites*') ? 'active' : '' }}" href="{{ route('favorites.index') }}">Favoris</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('about-us*') ? 'active' : '' }}" href="/about-us">À propos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('contact*') ? 'active' : '' }}" href="/contact">Contact</a>
                    </li>
                </ul>

                <div class="navbar-buttons">
                   <div class="ms-3 position-relative" style="display: inline-block;">
                @auth
                    <div class="custom-dropdown">
                        <button class="dropdown-toggle-btn" onclick="toggleDropdown(this)">
                            {{ Auth::user()->name ?? (Auth::user()->role === 'agent' ? 'Agent' : 'Profil') }} ▾
                        </button>
                        <ul class="dropdown-content">
                            @if (Auth::user()->role === 'agent')
                                <li><a href="{{ route('agent.dashboard') }}">Tableau de bord</a></li>
                            @else
                                <li><a href="/profile">Mon Profil</a></li>
                            @endif
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit">Déconnexion</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('devenir.agent') }}" class="btn btn-primary">Je suis promoteur</a>
                    <a href="/user/login" class="btn btn-outline-blue me-2">Connexion</a>
                    <a href="/register" class="btn btn-gold">Inscription</a>
                @endauth
            </div>

            <style>
                /* Bouton personnalisé */
                .dropdown-toggle-btn {
                    background-color: #f0c040;
                    color: #000;
                    border: none;
                    padding: 10px 16px;
                    border-radius: 6px;
                    cursor: pointer;
                    font-weight: 500;
                    transition: background-color 0.3s ease;
                    font-size: 16px;
                }

                .dropdown-toggle-btn:hover {
                    background-color: #e0b030;
                }

                /* Liste déroulante */
                .custom-dropdown {
                    position: relative;
                    display: inline-block;
                }

                .dropdown-content {
                    display: none;
                    position: absolute;
                    right: 0;
                    top: 110%;
                    background-color: #fff;
                    min-width: 180px;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                    z-index: 1000;
                    border-radius: 8px;
                    padding: 8px 0;
                    list-style: none;
                    margin: 0;
                }

                .dropdown-content li {
                    padding: 0;
                }

                .dropdown-content li a,
                .dropdown-content li form button {
                    display: block;
                    width: 100%;
                    padding: 10px 20px;
                    background: none;
                    border: none;
                    text-align: left;
                    text-decoration: none;
                    color: #333;
                    font-size: 15px;
                    cursor: pointer;
                    transition: background 0.3s;
                    font-family: inherit;
                }

                .dropdown-content li a:hover,
                .dropdown-content li form button:hover {
                    background-color: #f8f8f8;
                    color: #000;
                    font-weight: 500;
                }

                .show-dropdown {
                    display: block;
                }
            </style>

            <script>
                function toggleDropdown(button) {
                    const dropdown = button.nextElementSibling;
                    dropdown.classList.toggle('show-dropdown');

                    document.addEventListener('click', function handleOutsideClick(e) {
                        if (!button.parentNode.contains(e.target)) {
                            dropdown.classList.remove('show-dropdown');
                            document.removeEventListener('click', handleOutsideClick);
                        }
                    });
                }
            </script>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="content-section">
        @yield('content')
    </main>

    <!-- Footer Amélioré -->
    <footer class="footer">
        <div class="footer-main">
            <div class="container">
                <div class="row">
                    <!-- Colonne Marque et Description -->
                    <div class="col-lg-4 col-md-6 mb-4 mb-lg-0 footer-animate">
                        <h2 class="footer-brand">THE KEY</h2>
                        <p class="footer-description">
                            Votre partenaire de confiance en immobilier haut de gamme au Maroc. 
                            Nous vous accompagnons dans tous vos projets immobiliers avec expertise et professionnalisme.
                        </p>
                        <div class="social-links">
                            <a href="#" class="social-link" aria-label="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="social-link" aria-label="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="social-link" aria-label="LinkedIn">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="social-link" aria-label="WhatsApp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Colonne Navigation -->
                    <div class="col-lg-2 col-md-6 col-6 mb-4 mb-lg-0 footer-animate">
                        <h5 class="footer-section-title">Navigation</h5>
                        <nav>
                            <a href="/" class="footer-link">Accueil</a>
                            <a href="/properties" class="footer-link">Propriètés</a>
                            <a href="{{ route('favorites.index') }}" class="footer-link">Favoris</a>
                            <a href="/about-us" class="footer-link">À propos</a>
                            <a href="/contact" class="footer-link">Contact</a>
                        </nav>
                    </div>

                    <!-- Colonne Services -->
                    <div class="col-lg-2 col-md-6 col-6 mb-4 mb-lg-0 footer-animate">
                        <h5 class="footer-section-title">Services</h5>
                        <nav>
                            <a href="#" class="footer-link">Acheter</a>
                            <a href="#" class="footer-link">Vendre</a>
                            <a href="#" class="footer-link">Louer</a>
                            <a href="#" class="footer-link">Estimation</a>
                            <a href="#" class="footer-link">Gestion</a>
                        </nav>
                    </div>

                    <!-- Colonne Contact -->
                    <div class="col-lg-4 col-md-6 mb-4 mb-lg-0 footer-animate">
                        <h5 class="footer-section-title">Contact</h5>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-text">
                                Boulevard Mohammed V, Quartier Maarif<br>
                                Casablanca, Maroc
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-text">
                                +212 522 123 456<br>
                                +212 661 234 567
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-text">
                                thekeyservice@gmail.com
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="contact-text">
                                Lun - Ven: 9h00 - 18h00<br>
                                Sam: 9h00 - 13h00
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="footer-bottom-content">
                    <p class="copyright">
                        &copy; {{ date('Y') }} THE KEY. Tous droits réservés.
                    </p>
                    <div class="footer-bottom-links">
                        <a href="#" class="footer-bottom-link">Politique de confidentialité</a>
                        <a href="#" class="footer-bottom-link">Conditions d'utilisation</a>
                        <a href="#" class="footer-bottom-link">Mentions légales</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script pour la navbar -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Fonction pour détecter le scroll et ajouter la classe scrolled
            function checkScroll() {
                const navbar = document.querySelector('.navbar');
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            }
            
            // Vérifier au chargement
            checkScroll();
            
            // Ajouter l'événement de scroll
            window.addEventListener('scroll', checkScroll);
            
            // Ajouter la classe active au lien de navigation actuel
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                const href = link.getAttribute('href');
                if (href === currentPath || (href !== '/' && currentPath.startsWith(href))) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>