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

        /* Style général */
        body {
            background-color: var(--swan-wing);
            font-family: 'Montserrat', sans-serif;
        }

        /* Animation d'entrée */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .container {
            animation: fadeIn 0.6s ease-out forwards;
        }

        /* Image principale */
        .main-property-image {
            border-radius: 16px;
            box-shadow: 0 15px 30px rgba(17, 34, 80, 0.1);
            transition: transform 0.5s ease, box-shadow 0.5s ease;
            height: 500px;
            object-fit: cover;
            width: 100%;
        }

        .main-property-image:hover {
            transform: scale(1.01);
            box-shadow: 0 20px 40px rgba(17, 34, 80, 0.15);
        }

        /* Titre */
        .property-title {
            color: var(--royal-blue);
            font-weight: 700;
            margin-top: 30px;
            position: relative;
            padding-bottom: 15px;
        }

        .property-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 80px;
            height: 3px;
            background: var(--quicksand);
        }

        /* Description */
        .property-description {
            color: var(--royal-blue);
            line-height: 1.8;
            margin-top: 20px;
            opacity: 0.9;
        }

        /* Galerie photos */
        .gallery-title {
            color: var(--royal-blue);
            font-weight: 600;
            margin: 40px 0 20px;
            display: flex;
            align-items: center;
        }

        .gallery-title::before {
            content: '';
            display: inline-block;
            width: 30px;
            height: 2px;
            background: var(--quicksand);
            margin-right: 15px;
        }

        .gallery-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
            box-shadow: 0 8px 20px rgba(17, 34, 80, 0.08);
            height: 100%;
        }

        .gallery-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(17, 34, 80, 0.15);
        }

        .gallery-img {
            height: 200px;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .gallery-card:hover .gallery-img {
            transform: scale(1.1);
        }

        /* Carte de détails */
        .details-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 15px 30px rgba(17, 34, 80, 0.1);
            overflow: hidden;
            background: white;
            position: sticky;
            top: 20px;
        }

        .details-header {
            background: linear-gradient(135deg, var(--royal-blue), var(--sapphire));
            color: white;
            padding: 20px;
        }

        .details-body {
            padding: 25px;
        }

        .detail-item {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(17, 34, 80, 0.05);
        }

        .detail-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .detail-label {
            color: var(--royal-blue);
            font-weight: 600;
            opacity: 0.7;
            margin-bottom: 5px;
        }

        .detail-value {
            color: var(--royal-blue);
            font-weight: 500;
        }

        .price-value {
            color: var(--sapphire);
            font-weight: 700;
            font-size: 1.5rem;
        }

        /* Section agent */
        .agent-section {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid rgba(17, 34, 80, 0.1);
        }

        .agent-title {
            color: var(--royal-blue);
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .agent-title::before {
            content: '';
            display: inline-block;
            width: 30px;
            height: 2px;
            background: var(--quicksand);
            margin-right: 15px;
        }

        .agent-info {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .agent-icon {
            color: var(--quicksand);
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        /* Bouton contact */
        .contact-btn {
            background: linear-gradient(135deg, var(--royal-blue), var(--sapphire));
            color: white;
            border: none;
            border-radius: 30px;
            padding: 12px 25px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(17, 34, 80, 0.15);
            position: relative;
            overflow: hidden;
        }

        .contact-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(17, 34, 80, 0.25);
        }

        .contact-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: all 0.6s ease;
        }

        .contact-btn:hover::before {
            left: 100%;
        }

        /* Modal de contact */
        .contact-modal .modal-content {
            border-radius: 16px;
            border: none;
            overflow: hidden;
        }

        .contact-modal .modal-header {
            background: linear-gradient(135deg, var(--royal-blue), var(--sapphire));
            color: white;
            border-bottom: none;
        }

        .contact-modal .btn-close {
            filter: invert(1);
        }

        .contact-modal .form-control {
            border-radius: 10px;
            border: 1px solid rgba(17, 34, 80, 0.1);
            padding: 12px 15px;
        }

        .contact-modal .form-control:focus {
            border-color: var(--quicksand);
            box-shadow: 0 0 0 4px rgba(224, 197, 143, 0.2);
        }

        .contact-modal .btn-secondary {
            background: var(--shellstone);
            border: none;
            border-radius: 30px;
            padding: 10px 20px;
        }

        .contact-modal .btn-primary {
            background: linear-gradient(135deg, var(--royal-blue), var(--sapphire));
            border: none;
            border-radius: 30px;
            padding: 10px 20px;
        }

        /* Message d'alerte */
        .no-photos-alert {
            background: rgba(60, 80, 125, 0.1);
            border: 1px solid rgba(60, 80, 125, 0.2);
            color: var(--royal-blue);
            border-radius: 12px;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .main-property-image {
                height: 400px;
            }
        }

        @media (max-width: 767px) {
            .main-property-image {
                height: 300px;
            }
            
            .details-card {
                margin-top: 40px;
                position: static;
            }
        }
    </style>

    <div class="container my-5">
        <div class="row">
            <div class="col-lg-8">
                <!-- Image principale -->
                <img src="{{ asset('storage/' . $property->photo) }}" class="main-property-image" alt="{{ $property->title }}">

                <!-- Titre et description -->
                <h1 class="property-title">{{ $property->title }}</h1>
                <p class="property-description">{{ $property->description }}</p>

                <!-- Galerie photos -->
                @if($property->interior_photos)
                    <h3 class="gallery-title">Galerie photos</h3>
                    <div class="row">
                        @foreach(json_decode($property->interior_photos) as $photo)
                            <div class="col-md-4 mb-4">
                                <div class="gallery-card">
                                    <img src="{{ asset('storage/' . $photo) }}" class="gallery-img w-100" alt="Intérieur">
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert no-photos-alert mt-4">Aucune photo de l'intérieur disponible pour cette propriété.</div>
                @endif
            </div>

            <div class="col-lg-4">
                <!-- Carte de détails -->
                <div class="details-card">
                    <div class="details-header">
                        <h4 class="mb-0">Détails de la propriété</h4>
                    </div>
                    <div class="details-body">
                        <div class="detail-item">
                            <div class="detail-label">Prix</div>
                            <div class="price-value">
                                @if ($property->price == (int)$property->price)
                                    {{ number_format($property->price, 0) }} MAD
                                @else
                                    {{ number_format($property->price, 2) }} MAD
                                @endif
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Type de bien</div>
                            <div class="detail-value">{{ $property->type_bien }}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Chambres</div>
                            <div class="detail-value">{{ $property->bedrooms }}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Localisation</div>
                            <div class="detail-value">{{ $property->location }}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Type de contrat</div>
                            <div class="detail-value">{{ $property->type_contrat }}</div>
                        </div>

                        @if($agent)
                            <div class="agent-section">
                                <h5 class="agent-title">Promoteur immobilier</h5>

                                <div class="agent-info">
                                    <i class="fas fa-user agent-icon"></i>
                                    <span>{{ $agent->name }}</span>
                                </div>

                                <div class="agent-info">
                                    <i class="fas fa-phone agent-icon"></i>
                                    <span>{{ $agent->phone }}</span>
                                </div>

                                <div class="agent-info">
                                    <i class="fas fa-envelope agent-icon"></i>
                                    <span>{{ $agent->email }}</span>
                                </div>

                                @if($agent->bio)
                                    <div class="agent-info">
                                        <i class="fas fa-info-circle agent-icon"></i>
                                        <span>{{ $agent->bio }}</span>
                                    </div>
                                @endif

                                <button id="contactAgentBtn" class="contact-btn mt-4">
                                    <i class="fas fa-paper-plane me-2"></i> Contacter l'agent
                                </button>
                            </div>
                        @else
                            <div class="alert alert-warning mt-3">Aucun agent associé à cette propriété.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de contact -->
    <div class="modal fade contact-modal" id="contactAgentModal" tabindex="-1" aria-labelledby="contactAgentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('notifications.store') }}">
                @csrf
                <input type="hidden" name="property_id" value="{{ $property->id }}">
                <input type="hidden" name="agent_id" value="{{ $agent->id ?? '' }}">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="contactAgentModalLabel">Contacter {{ $agent->name ?? 'l\'agent' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-4">
                            <label for="content" class="form-label">Votre message</label>
                            <textarea class="form-control" id="content" name="content" rows="5" required placeholder="Bonjour, je suis intéressé par cette propriété..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Votre numéro de téléphone</label>
                            <input type="tel" class="form-control" id="phone" name="phone" placeholder="Ex: 0600000000" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i> Envoyer
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('contactAgentBtn');
            if (btn) {
                btn.addEventListener('click', function () {
                    @if(Auth::check())
                    // Animation du bouton
                    this.classList.add('animate__animated', 'animate__pulse');
                    setTimeout(() => {
                        this.classList.remove('animate__animated', 'animate__pulse');
                    }, 500);

                    // Affiche le modal
                    var myModal = new bootstrap.Modal(document.getElementById('contactAgentModal'));
                    myModal.show();
                    @else
                    // Redirection si non connecté
                    window.location.href = "{{ url('/user/login') }}";
                    @endif
                });
            }

            // Animation des cartes de la galerie
            document.querySelectorAll('.gallery-card').forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('animate__animated', 'animate__fadeInUp');
            });
        });
    </script>
@endsection