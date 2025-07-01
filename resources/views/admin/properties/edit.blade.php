@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="card shadow mb-4" style="border-radius: 10px; border: none; box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);">
            <div class="card-header py-3" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); border-radius: 10px 10px 0 0;">
                <h6 class="m-0 font-weight-bold" style="color: white; font-size: 1.1rem; letter-spacing: 0.5px;">
                    <i class="fas fa-edit mr-2"></i>Modifier une Propriété
                </h6>
            </div>
            <div class="card-body" style="padding: 2rem;">
                <form action="{{ route('admin.properties.update', $property->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @php
                        $agents = App\Models\Agent::orderBy('name')->get();
                        $hasAgents = $agents->isNotEmpty();
                    @endphp

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-4">
                                <label for="title" class="font-weight-bold text-dark">Titre *</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                                       value="{{ old('title', $property->title) }}" required>
                                @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label for="description" class="font-weight-bold text-dark">Description *</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" required>{{ old('description', $property->description) }}</textarea>
                                @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label for="bedrooms" class="font-weight-bold text-dark">Nombre de chambres *</label>
                                <input type="number" class="form-control @error('bedrooms') is-invalid @enderror" id="bedrooms" name="bedrooms" min="1"
                                       value="{{ old('bedrooms', $property->bedrooms) }}" required>
                                @error('bedrooms')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-4">
                                <label for="price" class="font-weight-bold text-dark">Prix (MAD) *</label>
                                <div class="input-group">
                                    <span class="input-group-text">MAD</span>
                                    <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" id="price" name="price" min="0"
                                           value="{{ old('price', $property->price) }}" required>
                                </div>
                                @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label for="location" class="font-weight-bold text-dark">Localisation *</label>
                                <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location"
                                       value="{{ old('location', $property->location) }}" required>
                                @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label for="type_contrat" class="font-weight-bold text-dark">Type de contrat *</label>
                                <select class="form-control @error('type_contrat') is-invalid @enderror" id="type_contrat" name="type_contrat" required>
                                    <option value="À vendre" {{ old('type_contrat', $property->type_contrat) == 'À vendre' ? 'selected' : '' }}>À vendre</option>
                                    <option value="À louer" {{ old('type_contrat', $property->type_contrat) == 'À louer' ? 'selected' : '' }}>À louer</option>
                                </select>
                                @error('type_contrat')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label for="type_bien" class="font-weight-bold text-dark">Type de bien *</label>
                                <select class="form-control @error('type_bien') is-invalid @enderror" id="type_bien" name="type_bien" required>
                                    <option value="">-- Sélectionnez --</option>
                                    <option value="Maison" {{ old('type_bien', $property->type_bien) == 'Maison' ? 'selected' : '' }}>Maison</option>
                                    <option value="Appartement" {{ old('type_bien', $property->type_bien) == 'Appartement' ? 'selected' : '' }}>Appartement</option>
                                    <option value="Villa" {{ old('type_bien', $property->type_bien) == 'Villa' ? 'selected' : '' }}>Villa</option>
                                    <option value="Riad" {{ old('type_bien', $property->type_bien) == 'Riad' ? 'selected' : '' }}>Riad</option>
                                    <option value="Duplex" {{ old('type_bien', $property->type_bien) == 'Duplex' ? 'selected' : '' }}>Duplex</option>
                                    <option value="Studio" {{ old('type_bien', $property->type_bien) == 'Studio' ? 'selected' : '' }}>Studio</option>
                                    <option value="Immeuble" {{ old('type_bien', $property->type_bien) == 'Immeuble' ? 'selected' : '' }}>Immeuble</option>
                                </select>
                                @error('type_bien')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-4">
                                <label for="disponible" class="font-weight-bold text-dark">Disponibilité *</label>
                                <select class="form-control @error('disponible') is-invalid @enderror" id="disponible" name="disponible" required>
                                    <option value="1" {{ old('disponible', $property->disponible) == 1 ? 'selected' : '' }}>Disponible</option>
                                    <option value="0" {{ old('disponible', $property->disponible) == 0 ? 'selected' : '' }}>Non disponible</option>
                                </select>
                                @error('disponible')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label for="lat" class="font-weight-bold text-dark">Latitude</label>
                                <input type="text" class="form-control @error('lat') is-invalid @enderror"
                                       id="lat" name="lat" value="{{ old('lat', $property->lat) }}">
                                @error('lat')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-4">
                                <label for="lng" class="font-weight-bold text-dark">Longitude</label>
                                <input type="text" class="form-control @error('lng') is-invalid @enderror"
                                       id="lng" name="lng" value="{{ old('lng', $property->lng) }}">
                                @error('lng')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label for="agent_id" class="font-weight-bold text-dark">Agent responsable *</label>
                                <select class="form-control @error('agent_id') is-invalid @enderror" id="agent_id" name="agent_id" required>
                                    <option value="">Sélectionnez un agent</option>
                                    @foreach($agents as $agent)
                                        <option value="{{ $agent->id }}" {{ old('agent_id', $property->agent_id) == $agent->id ? 'selected' : '' }}>
                                            {{ $agent->name }} ({{ $agent->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('agent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label for="photo" class="font-weight-bold text-dark">Photo principale</label>
                        <input type="file" class="form-control-file @error('photo') is-invalid @enderror" id="photo" name="photo">
                        @if($property->photo)
                            <div class="mt-3 d-flex align-items-center">
                                <img src="{{ asset('storage/'.$property->photo) }}" width="120" class="img-thumbnail rounded mr-3">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="remove_photo" name="remove_photo" value="1">
                                    <label class="form-check-label" for="remove_photo">Supprimer la photo actuelle</label>
                                </div>
                            </div>
                        @endif
                        @error('photo')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-4">
                        <label for="interior_photos" class="font-weight-bold text-dark">Photos intérieures</label>
                        <input type="file" class="form-control-file @error('interior_photos') is-invalid @enderror"
                               id="interior_photos" name="interior_photos[]" multiple>
                        @if($property->interior_photos)
                            <div class="row mt-3">
                                @foreach(json_decode($property->interior_photos) as $photo)
                                    <div class="col-md-2 mb-3 position-relative">
                                        <img src="{{ asset('storage/'.$photo) }}" class="img-thumbnail rounded" style="width: 100%; height: 100px; object-fit: cover;">
                                        <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 remove-photo"
                                                data-photo="{{ $photo }}" style="transform: translate(50%, -50%);">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        @error('interior_photos')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <input type="hidden" name="removed_interior_photos" id="removed_interior_photos" value="">
                    </div>

                    <div class="form-group d-flex justify-content-end mt-5">
                        <a href="{{ route('admin.properties.index') }}" class="btn btn-outline-secondary mr-3">
                            <i class="fas fa-times mr-2"></i>Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @section('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Géocodage automatique
                document.getElementById('location').addEventListener('blur', function() {
                    const address = this.value;
                    if (address.length < 5) return;

                    fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(address)}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.length > 0) {
                                document.getElementById('lat').value = data[0].lat;
                                document.getElementById('lng').value = data[0].lon;
                            }
                        });
                });

                // Gestion de la suppression des photos intérieures
                const removedPhotos = [];
                document.querySelectorAll('.remove-photo').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const photoPath = this.getAttribute('data-photo');
                        removedPhotos.push(photoPath);
                        document.getElementById('removed_interior_photos').value = JSON.stringify(removedPhotos);
                        this.closest('.col-md-2').remove();
                    });
                });
            });
        </script>
    @endsection
@endsection
