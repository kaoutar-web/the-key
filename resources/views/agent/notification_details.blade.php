@extends('layouts.agent')

@section('title', 'Détail de la notification')
@section('content')
    <style>
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Conteneur principal */
        .container {
            max-width: 800px;
            margin: 2rem auto;
            animation: fadeIn 0.5s ease-out;
        }
        
        /* Titre */
        h2 {
            color: var(--royal-blue);
            font-weight: 600;
            position: relative;
            padding-bottom: 10px;
            margin-bottom: 2rem;
        }
        
        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 80px;
            height: 3px;
            background: var(--quicksand);
            border-radius: 3px;
        }
        
        /* Carte */
        .card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(17, 34, 80, 0.1);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(17, 34, 80, 0.15);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--royal-blue) 0%, var(--sapphire) 100%);
            color: white;
            padding: 1.25rem;
            border-bottom: none;
        }
        
        .card-header h5 {
            margin: 0;
            font-weight: 500;
            letter-spacing: 0.5px;
        }
        
        .card-body {
            padding: 2rem;
            background-color: var(--swan-wing);
        }
        
        /* Liste de description */
        dl.row {
            margin: 0;
        }
        
        dt {
            color: var(--sapphire);
            font-weight: 600;
            padding: 0.75rem 0;
            border-bottom: 1px dashed var(--shellstone);
        }
        
        dd {
            padding: 0.75rem 0;
            border-bottom: 1px dashed var(--shellstone);
            color: var(--royal-blue);
        }
        
        dt.col-sm-3 {
            padding-right: 1rem;
        }
        
        dd.col-sm-9 {
            padding-left: 1rem;
        }
        
        /* Bouton */
        .btn-outline-primary {
            color: var(--royal-blue);
            border-color: var(--royal-blue);
            padding: 0.75rem 1.5rem;
            border-radius: 30px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-outline-primary:hover {
            background-color: var(--royal-blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(17, 34, 80, 0.2);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem;
            }
            
            dt, dd {
                padding: 0.5rem 0;
            }
        }
        
        @media (max-width: 576px) {
            .container {
                padding: 0 1rem;
            }
            
            h2 {
                font-size: 1.75rem;
            }
            
            .card-header {
                padding: 1rem;
            }
            
            .card-body {
                padding: 1.25rem;
            }
            
            dt.col-sm-3, dd.col-sm-9 {
                width: 100%;
                padding: 0.5rem 0;
            }
            
            dt {
                border-bottom: none;
                padding-bottom: 0;
            }
            
            dd {
                padding-top: 0.25rem;
                margin-bottom: 0.75rem;
            }
        }
    </style>

    <div class="container mt-5">
        <h2 class="mb-4">
            <i class="bi bi-bell-fill me-2"></i>Détail de la notification
        </h2>

        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>Informations de la notification
                </h5>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">
                        <i class="bi bi-person-fill me-2"></i>Utilisateur :
                    </dt>
                    <dd class="col-sm-9">{{ $notification->user->name ?? 'N/A' }}</dd>

                    <dt class="col-sm-3">
                        <i class="bi bi-telephone-fill me-2"></i>Téléphone :
                    </dt>
                    <dd class="col-sm-9">{{ $notification->phone ?? 'N/A' }}</dd>

                    <dt class="col-sm-3">
                        <i class="bi bi-house-fill me-2"></i>Propriété :
                    </dt>
                    <dd class="col-sm-9">{{ $property->title ?? 'N/A' }}</dd>

                    <dt class="col-sm-3">
                        <i class="bi bi-chat-left-text-fill me-2"></i>Message :
                    </dt>
                    <dd class="col-sm-9">{{ $notification->content }}</dd>

                    <dt class="col-sm-3">
                        <i class="bi bi-calendar-fill me-2"></i>Date :
                    </dt>
                    <dd class="col-sm-9">{{ $notification->created_at->format('d/m/Y H:i') }}</dd>
                </dl>

                <div class="text-center mt-4">
                    <a href="{{ route('agent.notifications') }}" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left me-1"></i>Retour aux réclamations
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
@endsection