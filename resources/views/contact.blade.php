@extends('layouts.app')

@section('content')
<style>
    /* Import Google Fonts pour une typographie élégante */
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap');

    /* Variables CSS pour la palette de couleurs */
    :root {
        --sapphire: #3C607D;
        --royal-blue: #112250;
        --quicksand: #E0C58F;
        --swan-wing: #F5F0E9;
        --shellstone: #D9CBC2;
        --gradient-primary: linear-gradient(135deg, var(--royal-blue) 0%, var(--sapphire) 100%);
        --gradient-secondary: linear-gradient(135deg, var(--quicksand) 0%, var(--shellstone) 100%);
        --shadow-elegant: 0 20px 40px rgba(17, 34, 80, 0.15);
        --shadow-hover: 0 30px 60px rgba(17, 34, 80, 0.25);
    }

    /* Styles généraux */
    body {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, var(--swan-wing) 0%, #ffffff 100%);
        min-height: 100vh;
    }

    .contact-container {
        background: var(--swan-wing);
        min-height: 100vh;
        padding: 60px 0;
    }

    /* Titre principal */
    .main-title {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: 3.5rem;
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-align: center;
        margin-bottom: 3rem;
        position: relative;
    }

    .main-title::after {
        content: '';
        position: absolute;
        bottom: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 4px;
        background: var(--gradient-secondary);
        border-radius: 2px;
    }

    /* Cartes de contact */
    .contact-info-card {
        background: linear-gradient(145deg, #ffffff 0%, var(--swan-wing) 100%);
        border: none;
        border-radius: 20px;
        padding: 2.5rem 1.5rem;
        height: 100%;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: var(--shadow-elegant);
        position: relative;
        overflow: hidden;
    }

    .contact-info-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: var(--gradient-primary);
        transform: scaleX(0);
        transition: transform 0.4s ease;
    }

    .contact-info-card:hover {
        transform: translateY(-15px);
        box-shadow: var(--shadow-hover);
    }

    .contact-info-card:hover::before {
        transform: scaleX(1);
    }

    .contact-icon {
        width: 80px;
        height: 80px;
        background: var(--gradient-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        transition: all 0.3s ease;
    }

    .contact-info-card:hover .contact-icon {
        transform: scale(1.1);
        background: var(--gradient-secondary);
    }

    .contact-icon i {
        font-size: 2rem;
        color: white;
    }

    .contact-info-card:hover .contact-icon i {
        color: var(--royal-blue);
    }

    .contact-card-title {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        font-size: 1.5rem;
        color: var(--royal-blue);
        margin-bottom: 1rem;
    }

    .contact-card-text {
        color: var(--sapphire);
        font-weight: 500;
        line-height: 1.6;
    }

    /* Formulaire de contact */
    .contact-form-container {
        background: linear-gradient(145deg, #ffffff 0%, var(--swan-wing) 100%);
        border-radius: 25px;
        padding: 3rem;
        box-shadow: var(--shadow-elegant);
        border: 1px solid rgba(224, 197, 143, 0.3);
        position: relative;
        overflow: hidden;
    }

    .contact-form-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: var(--gradient-primary);
    }

    .form-section-title {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        font-size: 2.2rem;
        color: var(--royal-blue);
        text-align: center;
        margin-bottom: 2.5rem;
    }

    /* Styles des champs de formulaire */
    .form-label {
        font-weight: 600;
        color: var(--royal-blue);
        margin-bottom: 0.8rem;
        font-size: 1rem;
    }

    .input-group {
        margin-bottom: 1.5rem;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(17, 34, 80, 0.08);
        transition: all 0.3s ease;
    }

    .input-group:focus-within {
        box-shadow: 0 8px 25px rgba(17, 34, 80, 0.15);
        transform: translateY(-2px);
    }

    .input-group-text {
        background: var(--gradient-primary);
        border: none;
        color: white;
        font-size: 1.1rem;
        padding: 1rem 1.2rem;
        border-radius: 12px 0 0 12px;
    }

    .form-control {
        border: none;
        padding: 1rem 1.2rem;
        font-size: 1rem;
        background: white;
        border-radius: 0 12px 12px 0;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        box-shadow: none;
        background: var(--swan-wing);
        border: none;
    }

    textarea.form-control {
        border-radius: 12px;
        resize: vertical;
        min-height: 120px;
    }

    /* Checkbox personnalisée */
    .custom-checkbox {
        display: flex;
        align-items: center;
        margin: 2rem 0;
        cursor: pointer;
    }

    .custom-checkbox input[type="checkbox"] {
        display: none;
    }

    .custom-checkbox .checkmark {
        width: 24px;
        height: 24px;
        background: white;
        border: 2px solid var(--sapphire);
        border-radius: 6px;
        margin-right: 12px;
        position: relative;
        transition: all 0.3s ease;
    }

    .custom-checkbox input[type="checkbox"]:checked + .checkmark {
        background: var(--gradient-primary);
        border-color: var(--royal-blue);
    }

    .custom-checkbox input[type="checkbox"]:checked + .checkmark::after {
        content: '✓';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        font-weight: bold;
        font-size: 14px;
    }

    .custom-checkbox label {
        color: var(--royal-blue);
        font-weight: 500;
        cursor: pointer;
        user-select: none;
    }

    /* Bouton d'envoi */
    .submit-btn {
        background: var(--gradient-primary);
        border: none;
        border-radius: 15px;
        padding: 1.2rem 2rem;
        font-size: 1.1rem;
        font-weight: 600;
        color: white;
        width: 100%;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .submit-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: var(--gradient-secondary);
        transition: left 0.4s ease;
    }

    .submit-btn:hover::before {
        left: 0;
    }

    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(17, 34, 80, 0.3);
        color: var(--royal-blue);
    }

    .submit-btn span {
        position: relative;
        z-index: 1;
    }

    /* Animations et effets */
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

    .contact-info-card,
    .contact-form-container {
        animation: fadeInUp 0.8s ease forwards;
    }

    .contact-info-card:nth-child(2) {
        animation-delay: 0.2s;
    }

    .contact-info-card:nth-child(3) {
        animation-delay: 0.4s;
    }

    .contact-form-container {
        animation-delay: 0.6s;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .main-title {
            font-size: 2.5rem;
        }
        
        .contact-form-container {
            padding: 2rem 1.5rem;
        }
        
        .form-section-title {
            font-size: 1.8rem;
        }
    }

    /* Message de succès */
    .alert-success {
        background: linear-gradient(135deg, var(--quicksand) 0%, var(--swan-wing) 100%);
        border: 1px solid var(--quicksand);
        color: var(--royal-blue);
        border-radius: 12px;
        padding: 1rem 1.5rem;
        margin-bottom: 2rem;
        font-weight: 500;
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="contact-container">
    <div class="container">
        <h1 class="main-title">Contactez-Nous</h1>

        <!-- Messages de succès -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Informations de contact -->
        <div class="row mb-5">
            <!-- Bloc Appeler -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card contact-info-card text-center">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h5 class="contact-card-title">Appelez-Nous</h5>
                    <p class="contact-card-text">+212 123 456 789</p>
                    <p class="contact-card-text">+212 987 654 321</p>
                </div>
            </div>

            <!-- Bloc Mail -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card contact-info-card text-center">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h5 class="contact-card-title">Écrivez-Nous</h5>
                    <p class="contact-card-text">key@gmail.com</p>
                    <p class="contact-card-text">key10@outlook.com</p>
                </div>
            </div>

            <!-- Bloc Adresse -->
            <div class="col-lg-4 col-md-12 mb-4">
                <div class="card contact-info-card text-center">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h5 class="contact-card-title">Visitez-Nous</h5>
                    <p class="contact-card-text">Berrechid, Maroc</p>
                    <p class="contact-card-text">Avenue Mohammed V</p>
                </div>
            </div>
        </div>

        <!-- Formulaire de contact -->
        <div class="contact-form-container">
            <h2 class="form-section-title">Envoyez-nous un Message</h2>
            
            <form action="{{ route('contact.store') }}" method="POST">
                @csrf

                <div class="row">
                    <!-- Champ Nom -->
                    <div class="col-md-6">
                        <label for="name" class="form-label">Nom Complet</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-user"></i>
                            </span>
                            <input type="text" class="form-control" id="name" name="name" required 
                                   placeholder="Votre nom complet">
                        </div>
                    </div>

                    <!-- Champ Email -->
                    <div class="col-md-6">
                        <label for="email" class="form-label">Adresse Email</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input type="email" class="form-control" id="email" name="email" required 
                                   placeholder="votre@email.com">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Champ Téléphone -->
                    <div class="col-md-6">
                        <label for="phone" class="form-label">Numéro de Téléphone</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-phone"></i>
                            </span>
                            <input type="text" class="form-control" id="phone" name="phone" 
                                   placeholder="+212 123 456 789">
                        </div>
                    </div>

                    <!-- Champ Adresse -->
                    <div class="col-md-6">
                        <label for="address" class="form-label">Adresse</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-map-marked-alt"></i>
                            </span>
                            <input type="text" class="form-control" id="address" name="address" 
                                   placeholder="Votre adresse">
                        </div>
                    </div>
                </div>

                <!-- Champ Sujet -->
                <div class="mb-4">
                    <label for="subject" class="form-label">Sujet</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-tag"></i>
                        </span>
                        <input type="text" class="form-control" id="subject" name="subject" required 
                               placeholder="Objet de votre message">
                    </div>
                </div>

                <!-- Champ Message -->
                <div class="mb-4">
                    <label for="message" class="form-label">Votre Message</label>
                    <textarea class="form-control" id="message" name="message" rows="6" required 
                              placeholder="Décrivez votre demande en détail..."></textarea>
                </div>
                
                <!-- Checkbox Conditions -->
                <div class="custom-checkbox">
                    <input type="checkbox" name="terms" id="terms" value="on" required>
                    <div class="checkmark"></div>
                    <label for="terms">J'accepte les termes et conditions d'utilisation</label>
                </div>

                <!-- Bouton Envoyer -->
                <button type="submit" class="submit-btn">
                    <span>
                        <i class="fas fa-paper-plane me-2"></i>
                        Envoyer le Message
                    </span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection