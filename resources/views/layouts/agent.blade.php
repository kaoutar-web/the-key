<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Espace Agent</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="{{ asset('js/app.js') }}" defer></script>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body>
<style>
    :root {
        --sapphire: #3C507D;
        --royal-blue: #112250;
        --quicksand: #E0C58F;
        --swan-wing: #F5F0E9;
        --shellstone: #D9C8C2;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--swan-wing);
        color: var(--royal-blue);
        margin: 0;
        padding: 0;
        overflow-x: hidden;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    /* Navbar stylisée */
    .navbar {
        background-color: var(--quicksand);
        box-shadow: 0 4px 12px rgba(17, 34, 80, 0.15);
        border-bottom: 2px solid rgba(17, 34, 80, 0.1);
        padding: 0.5rem 0;
        height: 60px;
        transition: all 0.3s ease;
    }

    .navbar.scrolled {
        height: 70px;
        box-shadow: 0 2px 10px rgba(17, 34, 80, 0.1);
    }

    .navbar-brand {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: 1.7rem;
        color: var(--royal-blue) !important;
        letter-spacing: 1px;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .navbar-brand:hover {
        transform: translateX(5px);
    }

    .navbar-brand img {
        height: 55px;
        width: auto;
        margin-right: 12px;
        transition: all 0.3s ease;
    }

    .navbar-brand:hover img {
        transform: rotate(-5deg) scale(1.05);
    }

    .nav-link {
        color: var(--royal-blue) !important;
        font-weight: 600;
        margin: 0 10px;
        position: relative;
        font-size: 1rem;
        transition: all 0.3s ease;
        padding: 10px 0;
        letter-spacing: 0.5px;
    }

    .nav-link:hover {
        color: var(--sapphire) !important;
        transform: translateY(-2px);
    }

    .nav-link::after {
        content: '';
        position: absolute;
        width: 0;
        height: 3px;
        background: var(--sapphire);
        bottom: 0;
        left: 0;
        transition: width 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        border-radius: 3px;
    }

    .nav-link:hover::after,
    .nav-link.active::after {
        width: 100%;
    }

    /* Bouton dropdown amélioré */
    .dropdown-agent {
        margin-left: 1rem;
    }

    .dropdown-agent .btn {
        background-color: var(--royal-blue);
        color: var(--quicksand) !important;
        border-radius: 8px;
        padding: 8px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: 2px solid var(--royal-blue);
        box-shadow: 0 4px 8px rgba(17, 34, 80, 0.2);
    }

    .dropdown-agent .btn:hover {
        background-color: var(--sapphire);
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(17, 34, 80, 0.3);
    }

    .dropdown-agent .dropdown-menu {
        background-color: var(--swan-wing);
        border: 1px solid var(--shellstone);
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(17, 34, 80, 0.15);
        padding: 0.5rem 0;
        animation: fadeInDown 0.3s ease-out;
        min-width: 200px;
    }

    .dropdown-agent .dropdown-item {
        color: var(--royal-blue);
        padding: 0.5rem 1.5rem;
        font-weight: 500;
        transition: all 0.2s ease;
        position: relative;
    }

    .dropdown-agent .dropdown-item:hover {
        background-color: var(--quicksand);
        color: var(--royal-blue);
        padding-left: 1.75rem;
    }

    .dropdown-agent .dropdown-item::before {
        content: '';
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        width: 5px;
        height: 5px;
        background-color: var(--royal-blue);
        border-radius: 50%;
        opacity: 0;
        transition: all 0.2s ease;
    }

    .dropdown-agent .dropdown-item:hover::before {
        opacity: 1;
        left: 1.25rem;
    }

    .dropdown-divider {
        border-color: var(--shellstone);
        margin: 0.5rem 0;
    }

    /* Contenu principal */
    main {
        flex: 1;
        padding: 2rem 0;
        animation: fadeIn 0.5s ease-out;
    }

    /* Footer amélioré */
    .footer {
        background: linear-gradient(135deg, var(--royal-blue), var(--sapphire));
        color: var(--swan-wing);
        padding: 3rem 0 1.5rem;
        border-top: 3px solid var(--quicksand);
    }

    .footer h5 {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        margin-bottom: 1.5rem;
        position: relative;
        display: inline-block;
    }

    .footer h5::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 50px;
        height: 3px;
        background-color: var(--quicksand);
        border-radius: 3px;
    }

    .footer a {
        color: var(--shellstone);
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
    }

    .footer a:hover {
        color: var(--quicksand);
        transform: translateX(5px);
    }

    .social-links a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background-color: rgba(245, 240, 233, 0.1);
        border-radius: 50%;
        color: var(--quicksand);
        margin: 0 8px;
        transition: all 0.1s ease;
        font-size: 1.1rem;
    }

    .social-links a:hover {
        background-color: var(--quicksand);
        color: var(--royal-blue);
        transform: translateY(-3px) scale(1.1);
    }

    .copyright {
        border-top: 1px solid rgba(245, 240, 233, 0.2);
        padding-top: 1.5rem;
        margin-top: 2rem;
        font-size: 0.9rem;
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Effet de vague optionnel */
    .wave-divider {
        height: 50px;
        overflow: hidden;
        transform: rotate(180deg);
    }

    .wave-divider svg {
        height: 100%;
        width: 100%;
    }

    .wave-divider path {
        fill: var(--swan-wing);
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <!-- Logo avec animation -->
        <a class="navbar-brand animate__animated animate__fadeInLeft" href="/">
            <img src="{{ asset('image/logo3.png') }}"alt="Logo" class="animate__animated animate__rotateIn">
            Espace Promoteur
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#agentNavbar" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="agentNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item animate__animated animate__fadeInDown animate__delay-1s">
                    <a class="nav-link {{ request()->routeIs('agent.dashboard') ? 'active' : '' }}" href="{{ route('agent.dashboard') }}">
                        <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item animate__animated animate__fadeInDown animate__delay-2s">
                    <a class="nav-link {{ request()->routeIs('agent.maisons') ? 'active' : '' }}" href="{{ route('agent.maisons') }}">
                        <i class="fas fa-home me-1"></i> Mes Maisons
                    </a>
                </li>
                <li class="nav-item animate__animated animate__fadeInDown animate__delay-3s">
                    <a class="nav-link {{ request()->routeIs('agent.notifications') ? 'active' : '' }}" href="{{ route('agent.notifications') }}">
                        <i class="fas fa-bell me-1"></i> Réclamations
                    </a>
                </li>
                <li class="nav-item animate__animated animate__fadeInDown animate__delay-4s">
                    <a class="nav-link {{ request()->routeIs('agent.profile') ? 'active' : '' }}" href="{{ route('agent.profile') }}">
                        <i class="fas fa-user me-1"></i> Profil
                    </a>
                </li>
            </ul>

            <div class="ms-3 dropdown-agent animate__animated animate__fadeInRight animate__delay-5s">
                @auth
                    <div class="dropdown">
                        <button class="btn dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                            <img src="{{ Auth::user()->agent->photo ? asset('storage/' . Auth::user()->agent->photo) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=112250&color=F5F0E9' }}" 
                                 alt="Photo profil" 
                                 class="rounded-circle me-2" 
                                 style="width: 32px; height: 32px; object-fit: cover; border: 2px solid var(--quicksand);">
                            {{ Auth::user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('agent.profile') }}">
                                    <i class="fas fa-user-circle me-2"></i> Mon profil
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt me-2"></i> Se déconnecter
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light">
                        <i class="fas fa-sign-in-alt me-1"></i> Se connecter
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Contenu principal -->
<main class="py-4 mt-5">
    @yield('content')
</main>


<!-- Footer -->
<footer class="footer">
    <div class="wave-divider">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25"></path>
            <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".5"></path>
            <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z"></path>
        </svg>
    </div>
    
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5>Espace Promoteur</h5>
                <p>Plateforme professionnelle pour la gestion de vos propriétés et clients.</p>
                <div class="social-links mt-3">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <h5>Liens rapides</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('agent.dashboard') }}">Dashboard</a></li>
                    <li class="mb-2"><a href="{{ route('agent.maisons') }}">Mes maisons</a></li>
                    <li class="mb-2"><a href="{{ route('agent.notifications') }}">Réclamations</a></li>
                    <li class="mb-2"><a href="{{ route('agent.profile') }}">Mon profil</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h5>Contact</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-phone me-2"></i> {{ Auth::user()->agent->phone ?? '-' }}</li>
                    <li class="mb-2"><i class="fas fa-envelope me-2"></i> {{ Auth::user()->email }}</li>
                </ul>
            </div>
            
        </div>
        <div class="copyright text-center">
            &copy; {{ date('Y') }} Espace Agent. Tous droits réservés.
        </div>
    </div>
</footer>

<!-- Bootstrap JS avec Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Animation navbar au scroll
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Animation des éléments au chargement
    document.addEventListener('DOMContentLoaded', function() {
        // Active l'animation des éléments
        const animatedElements = document.querySelectorAll('.animate__animated');
        animatedElements.forEach(el => {
            el.style.opacity = '1';
        });
    });
</script>
</body>
</html>