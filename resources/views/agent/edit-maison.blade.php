@extends('layouts.agent')

@section('title', 'Modifier une maison')

@section('content')
    <style>
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Conteneur principal */
        .containerr {
            max-width: 800px;
            margin: 2rem auto;
            background-color: var(--swan-wing);
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(17, 34, 80, 0.1);
            border: 1px solid var(--shellstone);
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
        
        /* Formulaires */
        .form-label {
            font-weight: 600;
            color: var(--sapphire);
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            border: 1px solid var(--shellstone);
            border-radius: 6px;
            padding: 0.75rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--quicksand);
            box-shadow: 0 0 0 0.25rem rgba(224, 197, 143, 0.25);
        }
        
        /* Boutons */
        .btn {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            font-weight: 500;
            border-radius: 6px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-primary {
            background-color: var(--royal-blue);
            border-color: var(--royal-blue);
        }
        
        .btn-primary:hover {
            background-color: var(--sapphire);
            border-color: var(--sapphire);
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background-color: white;
            border-color: var(--shellstone);
            color: var(--sapphire);
        }
        
        .btn-secondary:hover {
            background-color: var(--swan-wing);
            border-color: var(--quicksand);
            color: var(--royal-blue);
            transform: translateY(-2px);
        }
        
        /* Alertes */
        .alert-danger {
            background-color: rgba(220, 53, 69, 0.1);
            border-color: rgba(220, 53, 69, 0.3);
            color: var(--royal-blue);
            border-radius: 6px;
            animation: fadeIn 0.3s ease-out;
        }
        
        /* Images actuelles */
        .current-photo {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            border: 2px solid var(--shellstone);
            margin: 0.5rem 0;
            transition: transform 0.3s ease;
        }
        
        .current-photo:hover {
            transform: scale(1.02);
            border-color: var(--quicksand);
        }
        
        .photo-container {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .photo-item {
            position: relative;
        }
        
        .photo-remove {
            position: absolute;
            top: 5px;
            right: 5px;
            background: rgba(220, 53, 69, 0.8);
            color: white;
            border: none;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        
        /* Sélecteurs */
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%233C507D' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px 12px;
        }
        
        /* File input */
        .form-control[type="file"] {
            padding: 0.5rem;
        }
        
        .text-muted {
            color: var(--sapphire);
            opacity: 0.7;
        }
    </style>

    <div class="containerr mt-4">
        <h2><i class="bi bi-house-gear me-2"></i>Modifier la maison</h2>

        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('agent.maisons.update', $property) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="title" class="form-label">Titre</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $property->title) }}" required placeholder="Ex: Belle villa avec piscine">
            </div>

            <div class="mb-4">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" required placeholder="Décrivez la propriété en détail...">{{ old('description', $property->description) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="bedrooms" class="form-label">Nombre de chambres</label>
                    <input type="number" name="bedrooms" class="form-control" min="0" value="{{ old('bedrooms', $property->bedrooms) }}" required>
                </div>
                
                <div class="col-md-6 mb-4">
                    <label for="price" class="form-label">Prix (MAD)</label>
                    <input type="number" step="0.01" name="price" class="form-control" min="0" value="{{ old('price', $property->price) }}" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="location" class="form-label">Emplacement</label>
                <input type="text" name="location" class="form-control" value="{{ old('location', $property->location) }}" required placeholder="Adresse complète">
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="type_contrat" class="form-label">Type Contrat</label>
                    <select name="type_contrat" class="form-control" required>
                        <option value="">-- Choisir Type de contrat --</option>
                        <option value="À vendre" {{ old('type_contrat', $property->type_contrat) == 'À vendre' ? 'selected' : '' }}>À vendre</option>
                        <option value="À louer" {{ old('type_contrat', $property->type_contrat) == 'À louer' ? 'selected' : '' }}>À louer</option>
                    </select>
                </div>

                <div class="col-md-6 mb-4">
                    <label for="type_bien" class="form-label">Type d'immobilier</label>
                    <select name="type_bien" class="form-control" required>
                        <option value="">-- Choisir type de bien immobilier --</option>
                        <option value="Maison" {{ old('type_bien', $property->type_bien) == 'Maison' ? 'selected' : '' }}>Maison</option>
                        <option value="Appartement" {{ old('type_bien', $property->type_bien) == 'Appartement' ? 'selected' : '' }}>Appartement</option>
                        <option value="Villa" {{ old('type_bien', $property->type_bien) == 'Villa' ? 'selected' : '' }}>Villa</option>
                        <option value="Riad" {{ old('type_bien', $property->type_bien) == 'Riad' ? 'selected' : '' }}>Riad</option>
                        <option value="Duplex" {{ old('type_bien', $property->type_bien) == 'Duplex' ? 'selected' : '' }}>Duplex</option>
                        <option value="Studio" {{ old('type_bien', $property->type_bien) == 'Studio' ? 'selected' : '' }}>Studio</option>
                        <option value="Immeuble" {{ old('type_bien', $property->type_bien) == 'Immeuble' ? 'selected' : '' }}>Immeuble</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="lat" class="form-label">Latitude (entre -90 et 90)</label>
                    <input type="number" name="lat" step="any" class="form-control" value="{{ old('lat', $property->lat) }}" placeholder="Ex: 33.573110">
                </div>

                <div class="col-md-6 mb-4">
                    <label for="lng" class="form-label">Longitude (entre -180 et 180)</label>
                    <input type="number" name="lng" step="any" class="form-control" value="{{ old('lng', $property->lng) }}" placeholder="Ex: -7.589843">
                </div>
            </div>

            <div class="mb-4">
                <label for="photo" class="form-label">Photo principale</label>
                @if($property->photo)
                    <div class="photo-container">
                        <div class="photo-item">
                            <img src="{{ asset('storage/'.$property->photo) }}" alt="Photo actuelle" class="current-photo"width="60%">
                        </div>
                    </div>
                @endif
                <input type="file" name="photo" class="form-control" accept="image/*">
                <small class="text-muted">Laissez vide pour conserver l'image actuelle</small>
            </div>

            <div class="mb-4">
                <label for="interior_photos" class="form-label">Photos intérieures</label>
                @if($property->interior_photos)
                    <div class="photo-container">
                        @foreach(json_decode($property->interior_photos) as $photo)
                            <div class="photo-item">
                                <img src="{{ asset('storage/'.$photo) }}" alt="Photo intérieure" class="current-photo"width="40%">
                            </div>
                        @endforeach
                    </div>
                @endif
                <input type="file" name="interior_photos[]" class="form-control" accept="image/*" multiple>
                <small class="text-muted">Laissez vide pour conserver les images actuelles</small>
            </div>

            <div class="d-flex justify-content-between mt-5">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i> Mettre à jour
                </button>
                <a href="{{ route('agent.maisons') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-1"></i> Annuler
                </a>
            </div>
        </form>
    </div>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
@endsection