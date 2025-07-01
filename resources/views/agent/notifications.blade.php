@extends('layouts.agent')

@section('title', 'Mes réclamations')
@section('content')
    <style>
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }
        
        /* Conteneur principal */
        .notification-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 2rem;
            background-color: var(--swan-wing);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(17, 34, 80, 0.1);
            animation: fadeIn 0.5s ease-out;
        }
        
        /* Titre */
        h2 {
            text-align: center;
            margin-bottom: 2rem;
            color: var(--royal-blue);
            font-weight: 600;
            position: relative;
            padding-bottom: 10px;
        }
        
        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: var(--quicksand);
            border-radius: 3px;
        }
        
        /* Tableau */
        .notification-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(17, 34, 80, 0.1);
        }
        
        .notification-table th,
        .notification-table td {
            padding: 1rem;
            text-align: left;
            border: none;
        }
        
        .notification-table thead {
            background: linear-gradient(135deg, var(--royal-blue) 0%, var(--sapphire) 100%);
            color: white;
        }
        
        .notification-table th {
            font-weight: 500;
            letter-spacing: 0.5px;
        }
        
        .notification-table tbody tr {
            transition: all 0.3s ease;
            background-color: white;
        }
        
        .notification-table tbody tr:nth-child(even) {
            background-color: var(--swan-wing);
        }
        
        .notification-table tbody tr:hover {
            background-color: rgba(224, 197, 143, 0.1);
            transform: translateX(4px);
        }
        
        /* Bouton */
        .btn-view {
            background-color: var(--quicksand);
            color: var(--royal-blue);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
            font-size: 0.9rem;
        }
        
        .btn-view:hover {
            background-color: var(--royal-blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(17, 34, 80, 0.2);
        }
        
        /* Message vide */
        .empty-message {
            text-align: center;
            padding: 2rem;
            color: var(--sapphire);
            font-size: 1.1rem;
            animation: pulse 2s infinite;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .notification-container {
                padding: 1.5rem;
            }
            
            .notification-table th,
            .notification-table td {
                padding: 0.75rem;
            }
        }
        
        @media (max-width: 768px) {
            .notification-table {
                display: block;
                overflow-x: auto;
            }
            
            .btn-view {
                padding: 0.4rem 0.8rem;
                font-size: 0.8rem;
            }
        }
        
        @media (max-width: 576px) {
            .notification-container {
                padding: 1rem;
                margin: 1rem;
            }
            
            .notification-table,
            .notification-table thead,
            .notification-table tbody,
            .notification-table th,
            .notification-table td,
            .notification-table tr {
                display: block;
            }
            
            .notification-table thead {
                display: none;
            }
            
            .notification-table tr {
                margin-bottom: 1rem;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 2px 6px rgba(17, 34, 80, 0.1);
                animation: fadeIn 0.5s ease-out;
            }
            
            .notification-table td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.75rem 1rem;
                border-bottom: 1px solid var(--shellstone);
            }
            
            .notification-table td::before {
                content: attr(data-label);
                font-weight: 600;
                color: var(--sapphire);
                margin-right: 1rem;
            }
            
            .notification-table td:last-child {
                border-bottom: none;
            }
            
            .btn-view {
                margin-left: auto;
            }
        }
    </style>

    <div class="notification-container">
        <h2><i class="bi bi-bell me-2"></i>Mes réclamations</h2>

        @if($notifications->isEmpty())
            <div class="empty-message">
                <i class="bi bi-bell-slash me-2"></i>Aucune réclamation pour le moment
            </div>
        @else
            <table class="notification-table">
                <thead>
                    <tr>
                        <th><i class="bi bi-person me-1"></i>Utilisateur</th>
                        <th><i class="bi bi-telephone me-1"></i>Téléphone</th>
                        <th><i class="bi bi-house me-1"></i>Propriété</th>
                        <th><i class="bi bi-chat-left-text me-1"></i>Message</th>
                        <th><i class="bi bi-calendar me-1"></i>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($notifications as $notification)
                        @php
                            $property = \App\Models\Property::find($notification->property_id);
                        @endphp
                        <tr>
                            <td data-label="Utilisateur">
                                <i class="bi bi-person-fill me-1 d-none d-sm-inline"></i>
                                {{ $notification->user->name ?? 'N/A' }}
                            </td>
                            <td data-label="Téléphone">
                                <i class="bi bi-telephone-fill me-1 d-none d-sm-inline"></i>
                                {{ $notification->phone }}
                            </td>
                            <td data-label="Propriété">
                                <i class="bi bi-house-fill me-1 d-none d-sm-inline"></i>
                                {{ $property->title ?? 'N/A' }}
                            </td>
                            <td data-label="Message">
                                <i class="bi bi-chat-left-text-fill me-1 d-none d-sm-inline"></i>
                                {{ Str::limit($notification->content, 50) }}
                            </td>
                            <td data-label="Date">
                                <i class="bi bi-calendar-fill me-1 d-none d-sm-inline"></i>
                                {{ $notification->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td data-label="Action">
                                <a href="{{ url('/agent/reclamations/' . $notification->id) }}" class="btn-view">
                                    <i class="bi bi-eye me-1"></i>
                                    <span class="d-none d-md-inline">Voir</span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
@endsection