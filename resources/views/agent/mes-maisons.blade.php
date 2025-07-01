@extends('layouts.agent')

@section('title', 'Mes Maisons')

@section('content')
    <style>
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.03); }
            100% { transform: scale(1); }
        }
        
        /* Styles des cartes */
        .property-card {
            border: none;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(17, 34, 80, 0.1);
            transition: all 0.3s ease;
            animation: fadeIn 0.5s ease-out;
            background-color: var(--swan-wing);
        }
        
        .property-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(17, 34, 80, 0.15);
        }
        
        .property-card img {
            transition: transform 0.5s ease;
        }
        
        .property-card:hover img {
            transform: scale(1.05);
        }
        
        /* Boutons et interactions */
        .btn-primary {
            background-color: var(--royal-blue);
            border-color: var(--royal-blue);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: var(--sapphire);
            border-color: var(--sapphire);
            transform: translateY(-2px);
        }
        
        .btn-warning {
            background-color: var(--quicksand);
            border-color: var(--quicksand);
            color: var(--royal-blue);
            transition: all 0.3s ease;
        }
        
        .btn-warning:hover {
            background-color: #d4b16a;
            border-color: #d4b16a;
            color: var(--royal-blue);
        }
        
        /* Badge */
        .badge.bg-info {
            background-color: var(--sapphire) !important;
            color: white;
        }
        
        /* Switch personnalisé */
        .form-check-input:checked {
            background-color: var(--quicksand);
            border-color: var(--quicksand);
        }
        
        .form-switch .form-check-input {
            width: 2.5em;
            height: 1.4em;
            cursor: pointer;
        }
        
        /* Message vide */
        .empty-message {
            color: var(--sapphire);
            font-size: 1.2rem;
            animation: pulse 2s infinite;
        }
    </style>

    <div class="container mt-4" style="background-color: var(--swan-wing); min-height: 100vh; padding: 2rem;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 style="color: var(--royal-blue); font-weight: 600;">Mes maisons</h2>
            <a href="{{ route('agent.maisons.create') }}" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-circle me-2"></i>Ajouter une maison
            </a>
        </div>
        
        <div class="row g-4">
            @forelse ($properties as $property)
                <div class="col-md-4 col-lg-3">
                    <div class="card h-100 property-card">
                        <div style="height: 200px; overflow: hidden;">
                            <img src="{{ asset('storage/' . $property->photo) }}" class="card-img-top w-100 h-100" style="object-fit: cover;" alt="Maison">
                        </div>
                        
                        <div class="card-body">
                            <h5 class="card-title" style="color: var(--royal-blue);">
                                {{ $property->title }} 
                                <span class="badge bg-info">{{ $property->type_contrat }}</span>
                            </h5>
                            
                            <p class="card-text text-muted mb-3">
                                {{ Str::limit($property->description, 100) }}
                            </p>

                            {{-- Checkbox disponible --}}
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input disponible-toggle" type="checkbox" 
                                       data-id="{{ $property->id }}" id="disponible-{{ $property->id }}" 
                                       {{ $property->disponible ? 'checked' : '' }}>
                                <label class="form-check-label" for="disponible-{{ $property->id }}" 
                                       style="color: var(--sapphire);">
                                    Disponible
                                </label>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('agent.maisons.edit', $property) }}" 
                                   class="btn btn-sm btn-warning shadow-sm">
                                    <i class="bi bi-pencil-square me-1"></i>Modifier
                                </a>
                                
                                <form action="{{ route('agent.properties.destroy', $property->id) }}" method="POST" class="d-inline-block">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger shadow-sm" 
                                            onclick="return confirm('Supprimer cette maison ?')">
                                        <i class="bi bi-trash me-1"></i>Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="empty-message">
                        <i class="bi bi-house-x me-2"></i>Aucune maison ajoutée pour l'instant.
                    </p>
                </div>
            @endforelse
        </div>
    </div>

    <script>
        document.querySelectorAll('.disponible-toggle').forEach(checkbox => {
            checkbox.addEventListener('change', function () {
                const propertyId = this.dataset.id;
                const isChecked = this.checked;
                const label = this.nextElementSibling;
                
                // Animation visuelle pendant le chargement
                label.innerHTML = isChecked ? 
                    '<span class="spinner-border spinner-border-sm me-1"></span> Activation...' : 
                    '<span class="spinner-border spinner-border-sm me-1"></span> Désactivation...';
                
                fetch(`/agent/properties/${propertyId}/disponible`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        disponible: isChecked ? 1 : 0
                    })
                })
                .then(res => {
                    if (!res.ok) throw new Error("Erreur lors de la mise à jour");
                    return res.json();
                })
                .then(data => {
                    label.innerHTML = isChecked ? 'Disponible' : 'Indisponible';
                    // Feedback visuel
                    const card = this.closest('.property-card');
                    card.style.boxShadow = isChecked ? 
                        '0 0 0 2px var(--quicksand)' : 
                        '0 0 0 2px var(--shellstone)';
                    setTimeout(() => {
                        card.style.boxShadow = '0 4px 6px rgba(17, 34, 80, 0.1)';
                    }, 1000);
                })
                .catch(err => {
                    alert("Erreur de mise à jour");
                    this.checked = !isChecked;
                    label.innerHTML = isChecked ? 'Indisponible' : 'Disponible';
                });
            });
        });
    </script>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
@endsection