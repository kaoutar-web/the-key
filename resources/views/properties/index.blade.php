@extends('layouts.app')

@section('content')
    <style>
        :root {
            --sapphire: #3C507D;
            --royal-blue: #112250;
            --quicksand: #E0C58F;
            --swan-wing: #F5F0E9;
            --shellstone: #D9C8C2;
        }

        /* Fond de page élégant avec texture subtile */
        body {
            background-color: var(--swan-wing);
            background-image: radial-gradient(circle at 10% 20%, rgba(217, 200, 194, 0.1) 0%, rgba(245, 240, 233, 0) 50%);
            color: var(--royal-blue);
            font-family: 'Montserrat', 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        /* Animation d'entrée */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .container {
            animation: fadeIn 0.6s ease-out forwards;
        }

        /* === BARRE DE RECHERCHE PREMIUM === */
        .search-container {
            background: linear-gradient(135deg, rgba(255,255,255,0.98), rgba(245, 240, 233, 0.95));
            backdrop-filter: blur(12px);
            border-radius: 24px;
            padding: 30px;
            margin-bottom: 40px;
            box-shadow: 0 15px 35px rgba(17, 34, 80, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.4);
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .search-container:hover {
            box-shadow: 0 20px 45px rgba(17, 34, 80, 0.12);
            transform: translateY(-2px);
        }

        /* Toggle Acheter/Louer */
        .contract-toggle-section {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }

        .contract-toggle-buttons {
            display: flex;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 18px;
            padding: 6px;
            box-shadow: 0 4px 15px rgba(17, 34, 80, 0.05);
            max-width: 380px;
            width: 100%;
            border: 1px solid rgba(17, 34, 80, 0.05);
        }

        .contract-btn {
            flex: 1;
            border: none;
            background: transparent;
            padding: 14px 25px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: var(--royal-blue);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
            opacity: 0.8;
        }

        .contract-btn:hover {
            opacity: 1;
            background: rgba(60, 80, 125, 0.08);
            color: var(--royal-blue);
        }

        .contract-btn.active {
            background: linear-gradient(135deg, var(--royal-blue), var(--sapphire));
            color: white !important;
            box-shadow: 0 6px 20px rgba(17, 34, 80, 0.2);
            opacity: 1;
            transform: none;
        }

        .contract-btn.active:hover {
            background: linear-gradient(135deg, var(--sapphire), var(--royal-blue));
        }

        /* Champs de recherche */
        .search-fields-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr) auto;
            gap: 18px;
            align-items: end;
        }

        .search-field-group {
            position: relative;
        }

        .search-field-group::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--quicksand);
            transition: all 0.4s ease;
            transform: translateX(-50%);
        }

        .search-field-group:focus-within::after {
            width: 100%;
        }

        .search-input, .search-select {
            width: 100%;
            padding: 16px 22px;
            border: 1px solid rgba(17, 34, 80, 0.1);
            border-radius: 14px;
            font-size: 15px;
            font-weight: 500;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
            box-shadow: 0 2px 12px rgba(17, 34, 80, 0.03);
            color: var(--royal-blue);
        }

        .search-input:focus, .search-select:focus {
            border-color: rgba(224, 197, 143, 0.5);
            outline: none;
            box-shadow: 0 4px 16px rgba(224, 197, 143, 0.15);
            background: white;
        }

        .search-input::placeholder {
            color: rgba(17, 34, 80, 0.4);
            font-weight: 400;
        }

        /* Bouton Recherche */
        .search-btn {
            padding: 16px 32px;
            background: linear-gradient(135deg, var(--royal-blue), var(--sapphire));
            color: white;
            border: none;
            border-radius: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
            box-shadow: 0 6px 20px rgba(17, 34, 80, 0.15);
            position: relative;
            overflow: hidden;
        }

        .search-btn::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(rgba(255,255,255,0.1), transparent);
            transform: rotate(45deg);
            transition: all 0.6s ease;
        }

        .search-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(17, 34, 80, 0.25);
        }

        .search-btn:hover::before {
            left: 100%;
        }

        /* Alertes */
        .alert-info {
            background-color: rgba(60, 80, 125, 0.1);
            border: 1px solid rgba(60, 80, 125, 0.2);
            color: var(--royal-blue);
            border-radius: 12px;
        }

        /* === CARTES DE PROPRIÉTÉS === */
        .property-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
            background: white;
            box-shadow: 0 8px 25px rgba(17, 34, 80, 0.05);
            position: relative;
        }

        .property-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--royal-blue), var(--quicksand));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .property-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(17, 34, 80, 0.15);
        }

        .property-card:hover::before {
            opacity: 1;
        }

        .card-img-container {
            height: 220px;
            overflow: hidden;
            position: relative;
        }

        .card-img-top {
            height: 100%;
            width: 100%;
            object-fit: cover;
            transition: transform 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        .property-card:hover .card-img-top {
            transform: scale(1.1);
        }

        .property-badge {
            background-color: var(--royal-blue) !important;
            font-weight: 600;
            font-size: 0.8rem;
            padding: 6px 14px;
            border-radius: 20px;
            top: 15px !important;
            right: 15px !important;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            z-index: 2;
        }

        .card-body {
            padding: 1.75rem;
        }

        .card-title {
            font-weight: 700;
            color: var(--royal-blue);
            margin-bottom: 1rem;
            font-size: 1.25rem;
            line-height: 1.4;
            position: relative;
            padding-bottom: 10px;
        }

        .card-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background: var(--quicksand);
        }

        .property-location {
            color: rgba(17, 34, 80, 0.7);
            font-size: 0.95rem;
        }

        .property-features {
            border-top: 1px solid rgba(17, 34, 80, 0.05);
            border-bottom: 1px solid rgba(17, 34, 80, 0.05);
            padding: 1rem 0;
            margin: 1rem 0;
        }

        .feature-icon {
            color: var(--quicksand);
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .property-card:hover .feature-icon {
            color: var(--royal-blue);
            transform: scale(1.2);
        }

        .property-price {
            color: var(--sapphire);
            font-weight: 700;
            font-size: 1.3rem;
            letter-spacing: 0.5px;
        }

        .btn-details {
            color: var(--royal-blue);
            border: 2px solid var(--royal-blue);
            border-radius: 30px;
            font-weight: 600;
            padding: 8px 22px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-details::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(17, 34, 80, 0.1), transparent);
            transition: all 0.6s ease;
        }

        .btn-details:hover {
            background-color: var(--royal-blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(17, 34, 80, 0.2);
        }

        .btn-details:hover::before {
            left: 100%;
        }

        /* Favoris */
        .favorite-toggle {
            position: absolute;
            top: 15px;
            left: 15px;
            z-index: 10;
            background: rgba(255, 255, 255, 0.8);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(2px);
        }

        .favorite-toggle:hover {
            background: white;
            transform: scale(1.1);
        }

        .favorite-toggle i {
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }

        .favorite-toggle:hover i {
            color: red !important;
        }

        /* Pagination */
        .pagination {
            margin-top: 50px;
        }

        .page-item.active .page-link {
            background: linear-gradient(135deg, var(--royal-blue), var(--sapphire));
            border-color: transparent;
            box-shadow: 0 4px 10px rgba(17, 34, 80, 0.15);
        }

        .page-link {
            color: var(--royal-blue);
            border: 1px solid rgba(17, 34, 80, 0.1);
            margin: 0 5px;
            border-radius: 10px !important;
            padding: 8px 16px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .page-link:hover {
            background: rgba(224, 197, 143, 0.1);
            border-color: rgba(224, 197, 143, 0.3);
            color: var(--royal-blue);
        }

        /* Responsive Design */
        @media (max-width: 1199px) {
            .search-fields-grid {
                grid-template-columns: 1fr 1fr;
            }
            .search-btn {
                grid-column: span 2;
                justify-self: center;
                width: 100%;
                max-width: 300px;
            }
        }

        @media (max-width: 767px) {
            .search-container {
                padding: 20px;
                border-radius: 18px;
            }
            .search-fields-grid {
                grid-template-columns: 1fr;
            }
            .search-btn {
                grid-column: span 1;
                max-width: 100%;
            }
            .contract-toggle-buttons {
                max-width: 100%;
            }
            .contract-btn {
                padding: 12px 15px;
                font-size: 14px;
            }
        }

        /* Animation des cartes */
        @keyframes cardEntrance {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .col {
            animation: cardEntrance 0.6s ease-out forwards;
            animation-delay: calc(var(--order) * 0.1s);
        }
         .favorite-toggle i {
            transition: all 0.3s ease;
            font-size: 1.5rem;
            color: #ccc; /* Couleur par défaut */
        }

        .favorite-toggle i.fas {
            color: red; /* Couleur lorsqu'en favori */
            text-shadow: 0 0 10px rgba(255, 0, 0, 0.3);
        }

        .favorite-toggle:hover i {
            transform: scale(1.1);
        }

    </style>

    <div class="container py-5">
        @if(request('q'))
            <div class="alert alert-info mb-4">
                <strong>Résultats pour "{{ request('q') }}"</strong>
            </div>
        @endif
        <h1 class="property-section-title" style="
    color: var(--sapphire);
    border-bottom: 2px solid var(--quicksand);
    padding-bottom: 10px;
    display: inline-block;
">Nos Propriètés</h1>

        <!-- Barre de recherche premium -->
        <div class="search-container">
            <form method="GET" action="{{ route('proprietes.index') }}">
                <!-- Toggle Acheter/Louer -->
                <div class="contract-toggle-section">
                    <input type="hidden" name="type_contrat" id="transactionType" value="{{ request('type_contrat') }}">
                    <div class="contract-toggle-buttons">
                        <button type="button" class="contract-btn {{ !request('type_contrat') ? 'active' : '' }}" data-type="all">
                            🌟 Tous
                        </button>
                        <button type="button" class="contract-btn {{ request('type_contrat') == 'À vendre' ? 'active' : '' }}" data-type="buy">
                            🏠 Acheter
                        </button>
                        <button type="button" class="contract-btn {{ request('type_contrat') == 'À louer' ? 'active' : '' }}" data-type="rent">
                            🔑 Louer
                        </button>
                    </div>
                </div>

                <!-- Champs de recherche -->
                <div class="search-fields-grid">
                    <div class="search-field-group">
                        <input type="text"
                               name="location"
                               placeholder="📍 Ville, quartier ou adresse"
                               class="search-input"
                               value="{{ request('location') }}">
                    </div>

                    <div class="search-field-group">
                        @if(!empty($propertyTypes))
                            <input placeholder="🏢 Type de bien"
                                   list="types_biens"
                                   name="type_bien"
                                   value="{{ request('type_bien') }}"
                                   class="search-input">
                            <datalist id="types_biens">
                                @foreach($propertyTypes as $type)
                                    @if($type !== null)
                                        <option value="{{ $type }}">
                                    @endif
                                @endforeach
                            </datalist>
                        @endif
                    </div>

                    <button type="submit" class="search-btn">
                        <i class="fas fa-search"></i>
                        Rechercher
                    </button>
                </div>
            </form>
        </div>

        <!-- Liste des biens -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach($properties as $index => $property)
                <div class="col" style="--order: {{ $index % 6 }}">
                    <div class="card h-100 property-card">
                        @if($property->photo)
                            <div class="card-img-container">
                                <img src="{{ asset('storage/'.$property->photo) }}"
                                     class="card-img-top"
                                     alt="{{ $property->title }}">
                                <span class="position-absolute property-badge text-white">
                                    {{ $property->type_contrat }}
                                </span>
                              <span class="favorite-toggle position-absolute top-0 start-0 m-2"
                                      data-id="{{ $property->id }}"
                                      style="cursor:pointer; z-index:10;">
<i class="fa{{ in_array($property->id, $favoritedIds) ? 's' : 'r' }} fa-heart"></i></span>

                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ Str::limit($property->title, 40) }}</h5>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-map-marker-alt feature-icon me-2"></i>
                                <span class="property-location">{{ $property->location }}</span>
                            </div>

                            <div class="property-features">
                                <div class="row">
                                    <div class="col-6 mb-2">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-home feature-icon me-2"></i>
                                            <span>{{ $property->type_bien }}</span>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-bed feature-icon me-2"></i>
                                            <span>{{ $property->bedrooms }} chambres</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-calendar-alt feature-icon me-2"></i>
                                            <span>{{ $property->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div class="property-price">
                                    {{ number_format($property->price, 0, ',', ' ') }} MAD
                                </div>
                                <a href="{{ route('property.show', $property->id) }}"
                                   class="btn btn-details">
                                    Voir plus <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-5">
            <nav aria-label="Page navigation">
                {{ $properties->links('pagination::bootstrap-5') }}
            </nav>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Gestion des boutons Acheter/Louer/Tous
            const contractButtons = document.querySelectorAll('.contract-btn');
            const contractInput = document.getElementById('transactionType');
            const searchForm = document.querySelector('form');

            contractButtons.forEach(button => {
                button.addEventListener('click', function () {
                    contractButtons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    
                    if (this.dataset.type === 'all') {
                        contractInput.removeAttribute('name');
                        const baseUrl = window.location.href.split('?')[0];
                        window.location.href = baseUrl;
                    } else {
                        contractInput.name = 'type_contrat';
                        contractInput.value = this.dataset.type === 'buy' ? 'À vendre' : 'À louer';
                        searchForm.submit();
                    }
                });
            });

            // Gestion des favoris avec animation
            document.querySelectorAll('.favorite-toggle').forEach(icon => {
                icon.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const propertyId = this.getAttribute('data-id');
                    const heart = this.querySelector('i');

                    // Animation immédiate pour le feedback utilisateur
                    heart.classList.add('animate__animated', 'animate__heartBeat');
                    setTimeout(() => {
                        heart.classList.remove('animate__animated', 'animate__heartBeat');
                    }, 800);

                    fetch(`/favorites/toggle/${propertyId}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'added') {
                            heart.classList.remove('far');
                            heart.classList.add('fas');
                            heart.style.color = 'red';
                            this.setAttribute('title', 'Retirer des favoris');
                        } else {
                            heart.classList.remove('fas');
                            heart.classList.add('far');
                            heart.style.color = 'var(--royal-blue)';
                            this.setAttribute('title', 'Ajouter aux favoris');

                            if (window.location.pathname.includes('/favorites')) {
                                this.closest('.col').classList.add('animate__animated', 'animate__fadeOut');
                                setTimeout(() => {
                                    this.closest('.col').remove();
                                }, 500);
                            }
                        }
                    })
                    .catch(err => console.error(err));
                });
            });

            // Animation au survol des cartes
            document.querySelectorAll('.property-card').forEach(card => {
                card.addEventListener('mouseenter', function () {
                    this.style.transform = 'translateY(-10px)';
                });
                card.addEventListener('mouseleave', function () {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
@endsection