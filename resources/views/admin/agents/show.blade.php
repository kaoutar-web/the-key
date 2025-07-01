@extends('admin.layouts.app')

@section('content')
<div class="container-fluid ">
    <div class="row justify-content-center">
        <div class="col-xl-12">
            <div class="card elegant-card">
                <div class="card-header elegant-card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">
                            <i class="fas fa-user-tie mr-2"></i>Détails de promoteur
                        </h3>
                        <div>
                            <a href="{{ route('admin.agents.edit', $agent->id) }}" class="btn btn-elegant-edit mr-2"
                            >

                                <i class="fas fa-edit mr-1"></i> Modifier
                            </a>
                            <a href="{{ route('admin.agents.index') }}" class="btn btn-elegant-back">
                                <i class="fas fa-arrow-left mr-1"></i> Retour
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body px-5 py-4">
                    <div class="row">
                        <!-- Photo de profil -->
                        <div class="col-lg-4 text-center mb-4 mb-lg-0">
                            <div class="profile-card shadow-sm p-3 rounded-3 bg-light">
                                <div class="row align-items-center justify-content-center mb-3">
                                    <div class="col-6">
                                        @if($agent->photo)
                                            <img src="{{ asset('storage/'.$agent->photo) }}" alt="Photo de {{ $agent->name }}"
                                                 class="img-fluid rounded-circle border elegant-profile-img">
                                        @else
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($agent->name) }}&background=667eea&color=fff"
                                                 alt="Avatar généré pour {{ $agent->name }}"
                                                 class="img-fluid rounded-circle border elegant-profile-img">
                                        @endif
                                    </div>

                                    <div class="col-6 text-center">
                                        <h6 class="fw-bold mb-2">QR Code</h6>
                                        @if($agent->user->qr_code_image && file_exists(public_path('storage/' . $agent->user->qr_code_image)))
                                            <img src="{{ asset('storage/' . $agent->user->qr_code_image) }}" alt="QR Code de {{ $agent->name }}"
                                                 class="img-fluid qr-image mb-2" style="max-width: 100px;">
                                            <div>
                                                <a href="{{ asset('storage/' . $agent->user->qr_code_image) }}" download
                                                   class="btn btn-sm btn-outline-primary">
                                                    📥 Télécharger
                                                </a>
                                            </div>
                                        @else
                                            <p class="text-danger small">Non disponible</p>
                                        @endif
                                    </div>
                                </div>

                                <h4 class="elegant-agent-name fw-semibold mb-1">{{ $agent->name }}</h4>
                                <p class="elegant-agent-cin text-muted">{{ $agent->cin ?? 'CIN non spécifié' }}</p>
                            </div>
                        </div>

                        <!-- Informations -->
                        <div class="col-lg-8">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="elegant-info-card">
                                        <h5 class="elegant-info-title">
                                            <i class="fas fa-id-card mr-2"></i>Informations de Contact
                                        </h5>
                                        <ul class="elegant-info-list">
                                            <li>
                                                <i class="fas fa-envelope mr-2"></i>
                                                <strong>Email:</strong> {{ $agent->email }}
                                            </li>
                                            <li>
                                                <i class="fas fa-phone mr-2"></i>
                                                <strong>Téléphone:</strong> {{ $agent->phone }}
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <div class="elegant-info-card">
                                        <h5 class="elegant-info-title">
                                            <i class="fas fa-info-circle mr-2"></i>À propos
                                        </h5>
                                        <div class="elegant-bio">
                                            {{ $agent->bio ?? 'Aucune biographie disponible' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="elegant-divider my-4">

                    <!-- Propriétés gérées -->
                    <div class="elegant-properties-section">
                        <h4 class="elegant-section-title">
                            <i class="fas fa-home mr-2"></i>Propriétés gérées
                        </h4>

                        @if($properties->count() > 0)
                            <div class="table-responsive elegant-table-container">
                                <table class="table elegant-table">
                                    <thead class="elegant-table-header">
                                        <tr>
                                            <th style="width: 80px;">Image</th>
                                            <th>Titre</th>
                                            <th>Type</th>
                                            <th>Prix</th>
                                            <th>Localisation</th>
                                            <th>Chambres</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($properties as $property)
                                        <tr class="elegant-table-row">
                                            <td>
                                                @if($property->photo)
                                                    <img src="{{ asset('storage/'.$property->photo) }}"
                                                         alt="{{ $property->title }}" class="elegant-property-thumb">
                                                @else
                                                    <div class="elegant-no-image">
                                                        <i class="fas fa-home"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td>{{ $property->title }}</td>
                                            <td><span class="elegant-badge">{{ $property->type }}</span></td>
                                            <td>{{ number_format($property->price, 2) }} MAD</td>
                                            <td>{{ $property->location }}</td>
                                            <td>{{ $property->bedrooms }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="elegant-alert elegant-alert-info">
                                <i class="fas fa-info-circle mr-2"></i>
                                Cet agent ne gère actuellement aucune propriété.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Thème élégant */
    .elegant-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .elegant-card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.5rem 2rem;
        border-bottom: none;
    }

    .elegant-profile-pic-container {
        display: inline-block;
        position: relative;
        border-radius: 50%;
        padding: 8px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .elegant-profile-img {
        width: 200px;
        height: 200px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid white;
    }

    .elegant-agent-name {
        color: #2d3748;
        font-weight: 600;
        margin-top: 1rem;
    }

    .elegant-agent-cin {
        color: #718096;
        font-size: 0.9rem;
    }

    .elegant-info-card {
        background-color: white;
        border-radius: 10px;
        padding: 1.5rem;
        height: 100%;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .elegant-info-title {
        color: #4a5568;
        font-size: 1.1rem;
        margin-bottom: 1.25rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #edf2f7;
    }

    .elegant-info-list {
        list-style: none;
        padding-left: 0;
    }

    .elegant-info-list li {
        padding: 0.5rem 0;
        color: #4a5568;
    }

    .elegant-info-list i {
        color: #667eea;
        width: 20px;
        text-align: center;
    }

    .elegant-bio {
        color: #4a5568;
        line-height: 1.6;
    }

    .elegant-divider {
        border-top: 1px solid #edf2f7;
        margin: 2rem 0;
    }

    .elegant-section-title {
        color: #2d3748;
        margin-bottom: 1.5rem;
        font-weight: 600;
    }

    .elegant-table-container {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .elegant-table {
        margin-bottom: 0;
    }

    .elegant-table-header {
        background-color: #f7fafc;
    }

    .elegant-table-header th {
        border-bottom: none;
        color: #4a5568;
        font-weight: 600;
        padding: 1rem 1.5rem;
    }

    .elegant-table-row td {
        padding: 1rem 1.5rem;
        vertical-align: middle;
        border-top: 1px solid #edf2f7;
    }

    .elegant-table-row:hover {
        background-color: #f8fafc;
    }

    .elegant-property-thumb {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 6px;
    }

    .elegant-no-image {
        width: 50px;
        height: 50px;
        background-color: #edf2f7;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #a0aec0;
    }

    .elegant-badge {
        display: inline-block;
        padding: 0.35em 0.65em;
        font-size: 0.75em;
        font-weight: 600;
        line-height: 1;
        color: #fff;
        background-color: #667eea;
        border-radius: 50px;
        text-align: center;
        white-space: nowrap;
    }

    .elegant-alert {
        padding: 1rem 1.5rem;
        border-radius: 8px;
        margin-bottom: 0;
    }

    .elegant-alert-info {
        background-color: #ebf8ff;
        color: #2b6cb0;
        border-left: 4px solid #4299e1;
    }

    .btn-elegant-edit {
        background-color: #f6ad55;
        border-color: #f6ad55;
        color: white;
        border-radius: 8px;
        padding: 0.5rem 1.25rem;
        transition: all 0.3s;
        text-decoration: none;
    }

    .btn-elegant-edit:hover {
        background-color: #e69c42;
        border-color: #e69c42;
        color: white;
        transform: translateY(-1px);

    }

    .btn-elegant-back {
        background-color: #e2e8f0;
        border-color: #e2e8f0;
        color: #4a5568;
        border-radius: 8px;
        padding: 0.5rem 1.25rem;
        transition: all 0.3s;
        text-decoration: none;

    }

    .btn-elegant-back:hover {
        background-color: #cbd5e0;
        border-color: #cbd5e0;
        color: #4a5568;
        transform: translateY(-1px);
    }
</style>
@endsection
