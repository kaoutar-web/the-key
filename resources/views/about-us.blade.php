@extends('layouts.app')

@section('content')
<style>
    /* Import Google Fonts pour une typographie élégante */
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap');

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
    .about-container {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, var(--swan-wing) 0%, #ffffff 100%);
        padding: 80px 0;
    }

    /* Titre principal avec effet de soulignement élégant */
    .about-title {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: 3.5rem;
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 2rem;
        position: relative;
        display: inline-block;
    }

    .about-title::after {
        content: '';
        position: absolute;
        bottom: -15px;
        left: 0;
        width: 80px;
        height: 4px;
        background: var(--gradient-secondary);
        border-radius: 2px;
    }

    /* Contenu principal */
    .about-content {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #333;
        margin-bottom: 2rem;
    }

    /* Mission */
    .about-mission {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #333;
        padding: 1.5rem;
        background: linear-gradient(145deg, #ffffff 0%, var(--swan-wing) 100%);
        border-left: 5px solid var(--sapphire);
        border-radius: 0 15px 15px 0;
        box-shadow: var(--shadow-elegant);
        margin-bottom: 2rem;
    }

    /* Citation */
    .about-quote-container {
        position: relative;
        padding: 2rem 3rem;
        margin: 3rem 0;
        background: linear-gradient(145deg, rgba(17, 34, 80, 0.03) 0%, rgba(60, 96, 125, 0.05) 100%);
        border-radius: 15px;
    }

    .about-quote {
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-weight: 500;
        font-size: 1.4rem;
        color: var(--royal-blue);
        line-height: 1.6;
        position: relative;
    }

    .about-quote::before,
    .about-quote::after {
        content: '"';
        font-family: 'Playfair Display', serif;
        font-size: 4rem;
        color: var(--quicksand);
        position: absolute;
        opacity: 0.6;
    }

    .about-quote::before {
        top: -2rem;
        left: -1.5rem;
    }

    .about-quote::after {
        bottom: -3rem;
        right: -1.5rem;
    }

    .about-signature {
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-weight: 500;
        font-size: 1.2rem;
        color: var(--sapphire);
        text-align: right;
        margin-top: 1.5rem;
    }

    /* Image principale */
    .about-image-container {
        position: relative;
        margin-bottom: 2rem;
    }

    .about-image {
        width: 100%;
        height: auto;
        border-radius: 20px;
        box-shadow: var(--shadow-elegant);
        transition: all 0.5s ease;
    }

    .about-image-frame {
        position: absolute;
        top: -20px;
        left: -20px;
        right: 20px;
        bottom: 20px;
        border: 3px solid var(--quicksand);
        border-radius: 20px;
        z-index: -1;
    }

    .about-image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(17, 34, 80, 0.2) 0%, rgba(60, 96, 125, 0.1) 100%);
        border-radius: 20px;
        transition: all 0.5s ease;
    }

    .about-image-container:hover .about-image {
        transform: scale(1.02);
        box-shadow: var(--shadow-hover);
    }

    .about-image-container:hover .about-image-overlay {
        background: linear-gradient(135deg, rgba(17, 34, 80, 0.1) 0%, rgba(60, 96, 125, 0.05) 100%);
    }

    /* Sections Vision et Valeurs */
    .about-section {
        margin-top: 5rem;
    }

    .about-section-title {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        font-size: 2rem;
        color: var(--royal-blue);
        margin-bottom: 1.5rem;
        position: relative;
        display: inline-block;
    }

    .about-section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 50px;
        height: 3px;
        background: var(--gradient-secondary);
        border-radius: 2px;
    }

    /* Cartes pour Vision et Valeurs */
    .about-card {
        background: linear-gradient(145deg, #ffffff 0%, var(--swan-wing) 100%);
        border-radius: 20px;
        padding: 2.5rem;
        height: 100%;
        box-shadow: var(--shadow-elegant);
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .about-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: var(--gradient-primary);
        transition: all 0.4s ease;
    }

    .about-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-hover);
    }

    .about-card:hover::before {
        width: 10px;
    }

    .about-card-content {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #333;
    }

    /* Icônes pour Vision et Valeurs */
    .about-icon {
        font-size: 2.5rem;
        color: var(--sapphire);
        margin-bottom: 1.5rem;
        transition: all 0.4s ease;
    }

    .about-card:hover .about-icon {
        transform: scale(1.1);
        color: var(--royal-blue);
    }

    /* Animation d'apparition */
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

    .animate-fade-in {
        animation: fadeInUp 0.8s ease forwards;
    }

    .delay-1 {
        animation-delay: 0.2s;
    }

    .delay-2 {
        animation-delay: 0.4s;
    }

    .delay-3 {
        animation-delay: 0.6s;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .about-title {
            font-size: 2.5rem;
        }
        
        .about-quote {
            font-size: 1.2rem;
        }
        
        .about-section-title {
            font-size: 1.8rem;
        }
        
        .about-image-frame {
            display: none;
        }
    }

    /* Séparateur élégant */
    .elegant-divider {
        height: 1px;
        background: linear-gradient(to right, transparent, var(--quicksand), transparent);
        margin: 4rem 0;
    }

    /* Liste de valeurs */
    .values-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .values-list li {
        position: relative;
        padding-left: 2rem;
        margin-bottom: 1rem;
        font-size: 1.1rem;
        line-height: 1.6;
    }

    .values-list li::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0.7rem;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--gradient-secondary);
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="about-container">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 animate-fade-in">
                <h1 class="about-title">{{ $about->title }}</h1>
                <div class="about-content">
                    {!! $about->content !!}
                </div>
                
                <div class="about-mission">
                    <h4 class="mb-3" style="color: var(--royal-blue);">Notre Mission</h4>
                    {{ $about->mission }}
                </div>
                
                <div class="about-quote-container">
                    <p class="about-quote">{{ $about->quote }}</p>
                    <p class="about-signature">{{ $about->signature }}</p>
                </div>
            </div>
            
            <div class="col-lg-6 animate-fade-in delay-1">
                <div class="about-image-container">
                    <img src="{{ asset('storage/'.$about->image) }}" class="about-image" alt="À propos de notre agence">
                    <div class="about-image-frame"></div>
                    <div class="about-image-overlay"></div>
                </div>
            </div>
        </div>
        
        <div class="elegant-divider"></div>
        
        <!-- Section Vision et Valeurs avec design amélioré -->
        <div class="about-section">
            <div class="row">
                <div class="col-lg-6 mb-4 animate-fade-in delay-2">
                    <div class="about-card">
                        <i class="fas fa-eye about-icon"></i>
                        <h3 class="about-section-title">Notre Vision</h3>
                        <div class="about-card-content">
                            <p>{{ $about->vision }}</p>
                            
                            <!-- Contenu supplémentaire pour enrichir la section Vision -->
                            <p class="mt-4">
                                Notre vision est de devenir la référence incontournable dans notre domaine, en offrant des solutions innovantes qui transforment positivement la vie de nos clients. Nous aspirons à créer un impact durable et significatif dans chaque projet que nous entreprenons.
                            </p>
                            
                            <p class="mt-3">
                                Nous nous efforçons constamment d'anticiper les tendances futures et d'adapter nos services pour répondre aux besoins évolutifs du marché, tout en maintenant notre engagement envers l'excellence et la satisfaction client.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 mb-4 animate-fade-in delay-3">
                    <div class="about-card">
                        <i class="fas fa-gem about-icon"></i>
                        <h3 class="about-section-title">Nos Valeurs</h3>
                        <div class="about-card-content">
                            <p>{{ $about->values }}</p>
                            
                            <!-- Liste de valeurs pour enrichir la section -->
                            <ul class="values-list mt-4">
                                <li><strong>Excellence</strong> - Nous visons l'excellence dans chaque aspect de notre travail</li>
                                <li><strong>Intégrité</strong> - Nous agissons avec honnêteté et transparence dans toutes nos relations</li>
                                <li><strong>Innovation</strong> - Nous recherchons constamment de nouvelles idées et solutions créatives</li>
                                <li><strong>Respect</strong> - Nous valorisons chaque individu et respectons la diversité des perspectives</li>
                                <li><strong>Engagement</strong> - Nous nous engageons pleinement dans la réussite de nos clients</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Section supplémentaire: Notre Équipe -->
        <div class="about-section animate-fade-in delay-3">
            <h2 class="about-section-title mb-5">Notre Approche</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div style="width: 80px; height: 80px; background: var(--gradient-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                            <i class="fas fa-lightbulb" style="font-size: 2rem; color: white;"></i>
                        </div>
                        <h4 style="color: var(--royal-blue); font-family: 'Playfair Display', serif;">Comprendre</h4>
                        <p>Nous prenons le temps de comprendre vos besoins spécifiques et vos objectifs pour créer des solutions personnalisées.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div style="width: 80px; height: 80px; background: var(--gradient-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                            <i class="fas fa-pencil-ruler" style="font-size: 2rem; color: white;"></i>
                        </div>
                        <h4 style="color: var(--royal-blue); font-family: 'Playfair Display', serif;">Concevoir</h4>
                        <p>Notre équipe d'experts conçoit des stratégies innovantes et efficaces adaptées à vos exigences particulières.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div style="width: 80px; height: 80px; background: var(--gradient-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                            <i class="fas fa-rocket" style="font-size: 2rem; color: white;"></i>
                        </div>
                        <h4 style="color: var(--royal-blue); font-family: 'Playfair Display', serif;">Réaliser</h4>
                        <p>Nous mettons en œuvre les solutions avec précision et attention aux détails pour garantir des résultats exceptionnels.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Appel à l'action -->
        <div class="text-center mt-5 pt-4 animate-fade-in">
            <div style="background: linear-gradient(145deg, var(--royal-blue) 0%, var(--sapphire) 100%); padding: 3rem; border-radius: 20px; color: white;">
                <h3 class="mb-4" style="font-family: 'Playfair Display', serif; font-size: 2rem;">Prêt à collaborer avec nous?</h3>
                <p class="mb-4" style="font-size: 1.1rem;">Découvrez comment notre expertise peut transformer votre projet en succès.</p>
                <a href="{{ route('contact.index') }}" class="btn btn-lg" style="background: var(--quicksand); color: var(--royal-blue); font-weight: 600; padding: 0.8rem 2rem; border-radius: 50px; transition: all 0.3s ease;">
                    Contactez-nous
                </a>
            </div>
        </div>
    </div>
</div>
@endsection