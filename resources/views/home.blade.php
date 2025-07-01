<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil | THE KEY</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- AOS Animation -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

    <!-- Style personnalisé -->
    <style>
        :root {
            --sapphire: #3C507D;
            --royal-blue: #112250;
            --quicksand: #E0C58F;
            --swan-wing: #F5F0E9;
            --shellstone: #D9C8C2;
            --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--swan-wing);
            color: var(--royal-blue);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Correction de l'espacement entre navbar et vidéo */
        .bg-hero {
            position: relative;
            height: 100vh; /* Changé de 80vh à 100vh */
            margin-top: -80px; /* Ajouté pour éliminer l'espace avec la navbar */
            padding-top: 80px; /* Ajouté pour compenser le margin négatif */
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            padding-left: 20px;
            padding-right: 20px;
            overflow: hidden;
        }

        .video-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }

        .bg-hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(17, 34, 80, 0.6);
            z-index: 0;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            color: var(--royal-blue);
            font-weight: 700;
            position: relative;
            display: inline-block;
            margin-bottom: 30px;
        }

        .section-title:after {
            content: '';
            position: absolute;
            width: 50%;
            height: 3px;
            background: linear-gradient(90deg, var(--quicksand), var(--sapphire));
            bottom: -10px;
            left: 0;
        }

        .why-choose-us {
            background-color: white;
            padding: 80px 20px;
            margin: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .why-choose-us:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 10px;
            background: linear-gradient(90deg, var(--quicksand), var(--sapphire));
        }

        .features {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
            margin-top: 60px;
        }

        .feature-card {
            background: white;
            border-radius: 16px;
            padding: 40px 25px;
            width: 320px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(60, 80, 125, 0.08);
            transition: var(--transition);
            position: relative;
            border: 1px solid rgba(217, 200, 194, 0.3);
            overflow: hidden;
            z-index: 1;
        }

        .feature-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--quicksand), var(--sapphire));
            z-index: 2;
        }

        .feature-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 15px 35px rgba(60, 80, 125, 0.15);
        }

        .icon {
            background: var(--swan-wing);
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            transition: var(--transition);
            color: var(--sapphire);
            font-size: 30px;
            border: 2px solid var(--quicksand);
        }

        .feature-card:hover .icon {
            background: var(--quicksand);
            color: var(--royal-blue);
            transform: rotateY(180deg);
        }

        .feature-card h2 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            font-weight: 600;
            color: var(--royal-blue);
        }

        .feature-card p {
            font-size: 1rem;
            color: var(--sapphire);
            line-height: 1.6;
        }

        .property-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            transition: var(--transition);
            box-shadow: 0 8px 25px rgba(17, 34, 80, 0.08);
            margin-bottom: 30px;
            background: white;
        }

        .property-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(17, 34, 80, 0.15);
        }

        .property-image {
            height: 250px;
            width: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .property-card:hover .property-image {
            transform: scale(1.05);
        }

        .card-body {
            padding: 25px;
        }

        .card-title {
            color: var(--royal-blue);
            font-weight: 600;
            font-size: 1.3rem;
            margin-bottom: 10px;
        }

        .card-text {
            color: var(--sapphire);
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .btn-primary {
            background-color: var(--sapphire);
            border: none;
            padding: 10px 25px;
            border-radius: 6px;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-primary:hover {
            background-color: var(--royal-blue);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(60, 80, 125, 0.3);
        }

        .lead {
            color: var(--sapphire);
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 40px;
            line-height: 1.7;
        }

        /* Responsive pour mobile */
        @media (max-width: 768px) {
            .bg-hero {
                margin-top: -70px; /* Ajusté pour mobile */
                padding-top: 70px;
            }
        }

    .villas-section {
    padding: 80px 0;
    background-color: var(--swan-wing); /* Fond beige clair */
    background-image: url('chemin/vers/votre/image-de-fond.jpg');
    background-size: cover;
    background-position: center;
    position: relative;
}

.villas-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(60, 80, 125, 0.6); /* Overlay sapphire avec transparence */
    z-index: 0;
}

.villas-container {
    position: relative;
    z-index: 1;
}

.villa-card {
    border: none;
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.4s ease;
    box-shadow: 0 4px 20px rgba(17, 34, 80, 0.1); /* Ombre royal-blue atténuée */
    margin-bottom: 25px;
    background: transparent;
    height: 0;
    padding-bottom: 100%;
    position: relative;
    cursor: pointer;
    border: 1px solid rgba(224, 197, 143, 0.3); /* Bordure quicksand subtile */
}

.villa-image-container {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.villa-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: all 0.5s ease;
    filter: brightness(0.95);
}

.villa-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(17, 34, 80, 0.5); /* Overlay royal-blue */
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    color: var(--swan-wing); /* Texte beige clair */
    transition: all 0.4s ease;
    padding: 20px;
}

.villa-card:hover {
    box-shadow: 0 8px 30px rgba(17, 34, 80, 0.2);
    border-color: var(--quicksand); /* Bordure dorée au survol */
}

.villa-card:hover .villa-image {
    transform: scale(1.05);
    filter: brightness(1);
}

.villa-card:hover .villa-overlay {
    background: rgba(17, 34, 80, 0.7); /* Overlay plus foncé */
}

.villa-card-title {
    color: var(--swan-wing);
    font-weight: 700;
    font-size: 1.5rem;
    margin-bottom: 5px;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.villa-properties {
    color: var(--quicksand); /* Texte doré */
    font-size: 0.9rem;
    background: rgba(60, 80, 125, 0.7); /* Fond sapphire */
    padding: 5px 15px;
    border-radius: 20px;
    margin-top: 10px;
    border: 1px solid var(--quicksand);
}

/* Responsive Grid */
.row-villas {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
}

@media (max-width: 992px) {
    .row-villas {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .row-villas {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 576px) {
    .row-villas {
        grid-template-columns: 1fr;
    }
    .villa-card {
        padding-bottom: 80%;
    }
    .villa-card-title {
        font-size: 1.3rem;
    }
}

/* Responsive Grid */
.row-villas {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
}

@media (max-width: 992px) {
    .row-villas {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .row-villas {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 576px) {
    .row-villas {
        grid-template-columns: 1fr;
    }
    .villa-card {
        padding-bottom: 80%; /* Plus rectangulaire sur mobile */
    }
}
         .services-section {
        padding: 80px 0;
        position: relative;
    }

    .service-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        transition: var(--transition);
        box-shadow: 0 5px 15px rgba(17, 34, 80, 0.08);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(17, 34, 80, 0.15);
    }

    .service-image-container {
        height: 200px;
        overflow: hidden;
    }

    .service-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }

    .service-card:hover .service-image {
        transform: scale(1.05);
    }

    .service-card-body {
        padding: 25px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .service-title {
        color: var(--royal-blue);
        font-weight: 700;
        font-size: 1.5rem;
        margin-bottom: 15px;
        text-align: center;
        font-family: 'Playfair Display', serif;
    }

    .service-text {
        color: var(--sapphire);
        line-height: 1.7;
        text-align: center;
        flex-grow: 1;
    }

    .services-section {
        padding: 80px 0;
        background-color: #f9fafc;
    }

    .service-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        height: 100%;
        display: flex;
        flex-direction: column;
        border: 1px solid rgba(0, 0, 0, 0.05);
        /* Suppression de la transition générale */
    }

    .service-image-container {
        height: 220px;
        overflow: hidden;
        position: relative;
        transition: all 0.4s ease; /* Transition uniquement sur le conteneur d'image */
    }

    .service-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: all 0.6s ease;
        filter: brightness(0.95);
    }

    /* Animation uniquement sur l'image au survol de la carte */
    .service-card:hover .service-image-container {
        transform: translateY(-5px);
    }

    .service-card:hover .service-image {
        transform: scale(1.08);
        filter: brightness(1.05);
    }

    .service-card-body {
        padding: 28px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .service-title {
        color: #2a4365;
        font-weight: 700;
        font-size: 1.5rem;
        margin-bottom: 18px;
        text-align: center;
        font-family: 'Montserrat', sans-serif;
        position: relative;
        padding-bottom: 10px;
    }

    .service-title:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, #4299e1, #3182ce);
        border-radius: 3px;
    }

    .service-text {
        color: #4a5568;
        line-height: 1.7;
        text-align: center;
        flex-grow: 1;
        font-size: 0.95rem;
        margin-top: 15px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .service-card {
            margin-bottom: 30px;
        }
        
        .service-image-container {
            height: 180px;
        }
        
        .service-title {
            font-size: 1.3rem;
        }
    }
    </style>
</head>
<body>
@extends('layouts.app')

@section('content')
    <!-- Hero avec vidéo et section de recherche -->
    <section class="bg-hero" data-aos="fade">
        <video autoplay muted loop playsinline class="video-background">
            <source src="{{ asset('image/vidio.mov') }}" type="video/mp4">
            <!-- Fallback si la vidéo ne charge pas -->
            <img src="{{ asset('images/fallback.jpg') }}" alt="Arrière-plan immobilier">
        </video>

        <!-- Section de recherche intégrée -->
        <!-- <x-property-search-form /> -->
        <!-- <x-property-search-form :propertyTypes="$propertyTypes" /> -->
        @include('components.property-search-form', ['propertyTypes' => $propertyTypes])


    </section>

   <section class="services-section py-5" style="background-color: var(--swan-wing);">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">Nos Services Immobiliers</h2>
            <p class="section-subtitle">Découvrez comment nous pouvons vous accompagner dans votre projet immobilier</p>
        </div>

        <div class="row g-4 justify-content-center">
            <!-- Carte Location -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="service-card h-100">
                    <div class="service-image-container">
                        <img src="{{ asset('image interior/bois1.jpeg') }}" alt="Service Location" class="service-image">
                    </div>
                    <div class="service-card-body">
                        <h3 class="service-title">Location</h3>
                        <p class="service-text">
                            Vous cherchez à louer un appartement, une villa ou/et local commercial, c'est sur the key que vous trouverez votre bonheur.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Carte Achat -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="service-card h-100">
                    <div class="service-image-container">
                        <img src="{{ asset('image interior/piscine3.jpeg') }}" alt="Service Achat" class="service-image">
                    </div>
                    <div class="service-card-body">
                        <h3 class="service-title">Achat</h3>
                        <p class="service-text">
                            Acheter un appartement, villa ou local commercial, présente un investissement important. Sur the key vous avez un large choix via des professionnels ainsi que des experts vous offrant un panel de possibilités favorisant votre prise de décision quant à votre futur Siège social, votre local d'affaires ou encore votre demeure.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Carte Vente -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="service-card h-100">
                    <div class="service-image-container">
                        <img src="{{ asset('image interior/piscine13.jpeg') }}" alt="Service Vente" class="service-image">
                    </div>
                    <div class="service-card-body">
                        <h3 class="service-title">Vente</h3>
                        <p class="service-text">
                            the key est le trait d'union entre vos offres de vente et des milliers d'internautes intéressés par leur achat tant sur le plan national qu'international.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
    <!-- Section Propriétés Premium -->
    <section class="property-section">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h2 class="section-title">Nos Propriétés Premium</h2>
                <p class="section-subtitle">Découvrez notre sélection exclusive de biens immobiliers soigneusement choisis.</p>
            </div>

            <div class="property-carousel">
                <div id="propertyCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach($properties->chunk(4) as $chunk)
                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                <div class="row">
                                    @foreach($chunk as $property)
                                        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                                            <div class="card property-card h-100">
                                                <img src="{{ asset('storage/' . $property->photo) }}" alt="{{ $property->title }}" class="property-image">
                                                <div class="card-body">
                                                    <span class="price-tag">
                                                        @if(isset($property->for_rent) && $property->for_rent)
                                                            {{ $property->price }} €/mois
                                                        @else
                                                            {{ $property->price }} €
                                                        @endif
                                                    </span>
                                                    <h5 class="card-title">{{ $property->title }}</h5>
                                                    
                                                    <a href="{{ route('properties.show', $property->id) }}" class="btn btn-primary">Voir détails</a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#propertyCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#propertyCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>

            <a href="{{ route('properties.index') }}" class="btn btn-view-all" data-aos="fade-up">
                Voir toutes nos propriétés <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </section>

            
         
  
    <!-- Why Choose Us -->
    <section class="why-choose-us">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title" data-aos="fade-up">Pourquoi Nous Choisir</h2>
                <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">
                    Notre engagement envers l'excellence et notre approche personnalisée font toute la différence.
                </p>
            </div>

            <div class="features">
                <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="icon"><i class="fas fa-medal"></i></div>
                    <h2>Excellence Inégalée</h2>
                    <p>Une réputation bâtie sur des années d'expertise et de satisfaction client inégalée dans le secteur immobilier.</p>
                </div>
                <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="icon"><i class="fas fa-user-tie"></i></div>
                    <h2>Experts Locaux</h2>
                    <p>Nos conseillers, fins connaisseurs de leur marché local, vous guident avec précision et transparence.</p>
                </div>
                <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="icon"><i class="fas fa-handshake"></i></div>
                    <h2>Approche Sur Mesure</h2>
                    <p>Un service entièrement personnalisé qui s'adapte à vos besoins spécifiques et à vos aspirations.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,
        easing: 'ease-in-out-quart'
    });

    // Optimisation pour mobile : réduire la qualité vidéo
    if(window.innerWidth < 768) {
        document.querySelector('.video-background').poster = '{{ asset("videos/video-mobile-poster.jpg") }}';
    }

    // Initialisation des carrousels avec intervalle
    document.querySelectorAll('.carousel').forEach(carousel => {
        new bootstrap.Carousel(carousel, {
            interval: 5000,
            wrap: true
        });
    });
</script>
</body>
</html>