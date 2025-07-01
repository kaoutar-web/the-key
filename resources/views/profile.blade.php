@extends('layouts.app')

@section('content')
    <div class="profile-container">
        <div class="profile-card">
            <h2>Profil Utilisateur</h2>

            <div class="profile-info">
                <p><strong>Nom :</strong> {{ $user->name }}</p>
                <p><strong>Email :</strong> {{ $user->email }}</p>
            </div>

            <div class="qr-section">
                <h4>QR Code d'authentification</h4>
                @if($user->qr_code_image && file_exists(public_path('storage/' . $user->qr_code_image)))
                    <img src="{{ asset('storage/' . $user->qr_code_image) }}" alt="QR Code" class="qr-image">
                    <a href="{{ asset('storage/' . $user->qr_code_image) }}" download class="download-btn">📥 Télécharger QR Code</a>
                @else
                    <p style="color:red;">QR Code non disponible.</p>
                @endif
            </div>
        </div>
    </div>

    <style>
        .profile-container {
            display: flex;
            justify-content: center;
            margin-top: 3rem;
        }

        .profile-card {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            max-width: 500px;
            width: 100%;
            text-align: center;
        }

        .profile-card h2 {
            margin-bottom: 1.5rem;
            color: #333;
        }

        .profile-info p {
            margin: 0.5rem 0;
            font-size: 1rem;
        }

        .qr-section {
            margin-top: 2rem;
        }

        .qr-image {
            width: 200px;
            height: 200px;
            object-fit: contain;
            margin: 1rem auto;
        }

        .download-btn {
            display: inline-block;
            margin-top: 1rem;
            padding: 8px 16px;
            background-color: #633C1C;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .download-btn:hover {
            background-color: #8a5a34;
        }
    </style>
@endsection
