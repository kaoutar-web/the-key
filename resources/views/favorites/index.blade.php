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

        body {
            background-color: var(--swan-wing);
            color: var(--royal-blue);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Styles pour les cartes */
        .property-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
            background: white;
            height: 100%;
        }

        .property-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(17, 34, 80, 0.15);
        }

        .card-img-container {
            height: 200px;
            overflow: hidden;
            position: relative;
        }

        .card-img-top {
            height: 100%;
            width: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .property-card:hover .card-img-top {
            transform: scale(1.05);
        }

        /* Styles pour les favoris */
        .favorite-toggle {
            position: absolute;
            top: 15px;
            left: 15px;
            z-index: 10;
            cursor: pointer;
            background: rgba(255, 255, 255, 0.8);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .favorite-toggle i {
            transition: all 0.3s ease;
            font-size: 1.2rem;
            color: #ccc;
        }

        .favorite-toggle i.fas {
            color: red;
            text-shadow: 0 0 10px rgba(255, 0, 0, 0.3);
        }

        .favorite-toggle:hover i {
            transform: scale(1.2);
        }

        /* Styles pour le badge de type de contrat */
        .contract-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: var(--royal-blue);
            color: white;
            font-weight: 600;
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        /* Styles pour le bouton Voir plus */
        .see-more-btn {
            color: var(--royal-blue);
            border: 2px solid var(--royal-blue);
            border-radius: 20px;
            font-weight: 600;
            padding: 8px 20px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .see-more-btn:hover {
            background-color: var(--royal-blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(17, 34, 80, 0.2);
        }

        /* Styles pour les informations de la carte */
        .card-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            height: calc(100% - 200px);
        }

        .card-title {
            font-weight: 700;
            color: var(--royal-blue);
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }

        .card-location {
            color: var(--sapphire);
            opacity: 0.8;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .card-price {
            color: var(--sapphire);
            font-weight: 700;
            font-size: 1.1rem;
            margin-top: auto;
        }

        .card-features {
            display: flex;
            gap: 15px;
            margin: 1rem 0;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
        }

        .feature-item i {
            color: var(--quicksand);
        }
    </style>

    <div class="container py-5">
        <h1 class="mb-4">Mes favoris</h1>

        @if($favorites->isEmpty())
            <div class="alert alert-info">
                Vous n'avez pas encore d'annonces en favoris. Explorez nos <a href="{{ route('properties.index') }}">propriétés</a> pour en ajouter.
            </div>
        @else
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @foreach($favorites as $favorite)
                    <div class="col">
                        <div class="property-card shadow-sm">
                            <div class="card-img-container">
                                <img src="{{ asset('storage/'.$favorite->property->photo) }}"
                                     class="card-img-top"
                                     alt="{{ $favorite->property->title }}">
                                <span class="favorite-toggle"
                                      data-id="{{ $favorite->property_id }}">
                                    <i class="fas fa-heart"></i>
                                </span>
                                <span class="contract-badge">
                                    {{ $favorite->property->type_contrat }}
                                </span>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">{{ Str::limit($favorite->property->title, 40) }}</h5>
                                <p class="card-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ $favorite->property->location }}
                                </p>

                                <div class="card-features">
                                    <span class="feature-item">
                                        <i class="fas fa-home"></i>
                                        {{ $favorite->property->type_bien }}
                                    </span>
                                    <span class="feature-item">
                                        <i class="fas fa-bed"></i>
                                        {{ $favorite->property->bedrooms }} chambres
                                    </span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <span class="card-price">
                                        {{ number_format($favorite->property->price, 0, ',', ' ') }} MAD
                                    </span>
                                    <a href="{{ route('property.show', $favorite->property_id) }}"
                                       class="see-more-btn">
                                        Voir plus <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <h2 class="mt-5 mb-4">Suggestions pour vous</h2>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            @foreach($suggestions as $property)
                <div class="col">
                    <div class="property-card shadow-sm">
                        <div class="card-img-container">
                            <img src="{{ asset('storage/'.$property->photo) }}"
                                 class="card-img-top"
                                 alt="{{ $property->title }}">
                            <span class="favorite-toggle"
                                  data-id="{{ $property->id }}">
                                <i class="{{ $property->is_favorited ? 'fas' : 'far' }} fa-heart"></i>
                            </span>
                            <span class="contract-badge">
                                {{ $property->type_contrat }}
                            </span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ Str::limit($property->title, 30) }}</h5>
                            <p class="card-location">
                                <i class="fas fa-map-marker-alt"></i>
                                {{ Str::limit($property->location, 25) }}
                            </p>

                            <div class="card-features">
                                <span class="feature-item">
                                    <i class="fas fa-home"></i>
                                    {{ $property->type_bien }}
                                </span>
                                <span class="feature-item">
                                    <i class="fas fa-bed"></i>
                                    {{ $property->bedrooms }} ch.
                                </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="card-price">
                                    {{ number_format($property->price, 0, ',', ' ') }} MAD
                                </span>
                                <a href="{{ route('property.show', $property->id) }}"
                                   class="see-more-btn">
                                    Voir plus <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion des favoris
            document.querySelectorAll('.favorite-toggle').forEach(icon => {
                icon.addEventListener('click', function() {
                    const propertyId = this.getAttribute('data-id');
                    const heart = this.querySelector('i');

                    fetch(/favorites/toggle/${propertyId}, {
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

                                if (window.location.pathname.includes('/favorites') &&
                                    document.querySelector('.alert-info')) {
                                    document.querySelector('.alert-info').remove();
                                }
                            } else {
                                heart.classList.remove('fas');
                                heart.classList.add('far');
                                heart.style.color = '#ccc';

                                if (window.location.pathname.includes('/favorites')) {
                                    this.closest('.col').remove();

                                    if (document.querySelectorAll('.favorite-toggle').length === 0) {
                                        const row = document.createElement('div');
                                        row.className = 'col-12';
                                        row.innerHTML = `
                                        <div class="alert alert-info">
                                            Vous n'avez pas encore d'annonces en favoris. Explorez nos <a href="{{ route('properties.index') }}">propriétés</a> pour en ajouter.
                                        </div>
                                    `;
                                        document.querySelector('.row').prepend(row);
                                    }
                                }
                            }
                        })
                        .catch(err => console.error(err));
                });
            });
        });
    </script>
@endsection