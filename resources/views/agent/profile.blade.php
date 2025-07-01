@extends('layouts.agent')

@section('title', 'Profil Agent')

@section('content')
    <style>
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes subtlePulse {
            0% { transform: scale(1); box-shadow: 0 5px 15px rgba(17, 34, 80, 0.1); }
            50% { transform: scale(1.02); box-shadow: 0 8px 25px rgba(17, 34, 80, 0.15); }
            100% { transform: scale(1); box-shadow: 0 5px 15px rgba(17, 34, 80, 0.1); }
        }

        /* Structure principale */
        .profile-container {
            max-width: 700px;
            margin: 2rem auto;
            animation: fadeIn 0.6s ease-out;
        }

        /* Carte de profil */
        .profile-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(17, 34, 80, 0.12);
            transition: all 0.3s ease;
        }

        .profile-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(17, 34, 80, 0.18);
        }

        .profile-header {
            background: linear-gradient(135deg, var(--royal-blue) 0%, var(--sapphire) 100%);
            color: white;
            padding: 1.75rem;
            text-align: center;
        }

        .profile-body {
            padding: 2.5rem;
            background-color: var(--swan-wing);
        }

        /* Photo de profil */
        .profile-img-container {
            position: relative;
            margin: 0 auto 1.5rem;
            width: 180px;
            height: 180px;
        }

        .profile-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 5px 20px rgba(17, 34, 80, 0.15);
            transition: all 0.4s ease;
        }

        .profile-img:hover {
            transform: scale(1.05);
            border-color: var(--quicksand);
        }

        /* QR Code */
        .qr-section {
            margin: 1.5rem 0;
            padding: 1.5rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(17, 34, 80, 0.08);
            animation: subtlePulse 6s infinite;
        }

        .qr-img {
            width: 120px;
            height: 120px;
            margin: 0 auto;
            display: block;
        }

        /* Informations */
        .profile-name {
            color: var(--royal-blue);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .profile-email {
            color: var(--sapphire);
            opacity: 0.85;
            margin-bottom: 1.25rem;
        }

        .profile-badge {
            background-color: var(--quicksand);
            color: var(--royal-blue);
            font-weight: 500;
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 1.5rem;
            box-shadow: 0 3px 10px rgba(224, 197, 143, 0.3);
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.25rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px dashed var(--shellstone);
        }

        .info-icon {
            color: var(--quicksand);
            font-size: 1.25rem;
            min-width: 30px;
            margin-top: 0.25rem;
        }

        .info-content {
            flex: 1;
        }

        .info-label {
            color: var(--sapphire);
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        /* Bouton */
        .edit-btn {
            background: linear-gradient(135deg, var(--royal-blue) 0%, var(--sapphire) 100%);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 0.75rem 2rem;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-top: 1.5rem;
            box-shadow: 0 5px 15px rgba(17, 34, 80, 0.2);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .edit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(17, 34, 80, 0.3);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .profile-body {
                padding: 1.75rem;
            }
            
            .profile-img-container {
                width: 150px;
                height: 150px;
            }
        }

        @media (max-width: 576px) {
            .profile-container {
                padding: 0 1rem;
            }
            
            .profile-header {
                padding: 1.5rem;
            }
            
            .profile-img-container {
                width: 130px;
                height: 130px;
            }
            
            .qr-img {
                width: 100px;
                height: 100px;
            }
        }
    </style>

    <div class="profile-container">
        <div class="card profile-card">
            <div class="profile-header">
                <h3 class="mb-0"><i class="bi bi-person-badge me-2"></i>Mon Profil</h3>
            </div>
            
            <div class="profile-body text-center">
                <div class="profile-img-container">
                    @if(Auth::user()->agent->photo)
                        <img src="{{ asset('storage/' . Auth::user()->agent->photo) }}" 
                             alt="Photo de profil"
                             class="profile-img rounded-circle">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=112250&color=fff"
                             alt="Avatar" 
                             class="profile-img rounded-circle">
                    @endif
                </div>
                
                <h4 class="profile-name">{{ Auth::user()->name }}</h4>
                <p class="profile-email">{{ Auth::user()->email }}</p>
                <span class="profile-badge">Promoteur</span>
                
                <div class="qr-section">
                    <h6 class="text-muted mb-3"><i class="bi bi-qr-code me-2"></i>QR Code</h6>
                    @if(Auth::user()->qr_code_image && file_exists(public_path('storage/' . Auth::user()->qr_code_image)))
                        <img src="{{ asset('storage/' . Auth::user()->qr_code_image) }}"
                             alt="QR Code de {{ Auth::user()->name }}"
                             class="qr-img mb-3">
                        <a href="{{ asset('storage/' . Auth::user()->qr_code_image) }}" download
                           class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1">
                            <i class="bi bi-download me-1"></i> Télécharger
                        </a>
                    @else
                        <div class="alert alert-light">
                            <i class="bi bi-exclamation-circle me-2"></i>QR Code non disponible
                        </div>
                    @endif
                </div>
                
                <div class="text-start mt-4">
                    <div class="info-item">
                        <i class="bi bi-person-vcard info-icon"></i>
                        <div class="info-content">
                            <p class="info-label">CIN</p>
                            <p class="mb-0">{{ Auth::user()->agent->cin ?? '-' }}</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <i class="bi bi-telephone info-icon"></i>
                        <div class="info-content">
                            <p class="info-label">Téléphone</p>
                            <p class="mb-0">{{ Auth::user()->agent->phone ?? '-' }}</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <i class="bi bi-info-circle info-icon"></i>
                        <div class="info-content">
                            <p class="info-label">Description</p>
                            <p class="mb-0">{{ Auth::user()->agent->bio ?? 'Aucune description' }}</p>
                        </div>
                    </div>
                </div>
                
                
            </div>
        </div>
    </div>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection