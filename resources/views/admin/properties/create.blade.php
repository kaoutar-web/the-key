@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="card shadow mb-4" style="border-radius: 10px; border: 1px solid #e0e6ed;">
            <div class="card-header py-3" style="background-color: #4e73df; border-radius: 9px 9px 0 0;">
                <h6 class="m-0 font-weight-bold" style="color: white; font-size: 1.1rem;">
                    Ajouter une Propriété
                </h6>
            </div>
            <div class="card-body" style="padding: 25px;">
                <form action="{{ route('admin.properties.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    @php
                        $agents = App\Models\Agent::orderBy('name')->get();
                        $hasAgents = $agents->isNotEmpty();
                    @endphp

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                <label for="title" style="font-weight: 600; margin-bottom: 0.5rem; color: #4a5568;">Titre *</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                                       value="{{ old('title') }}" required
                                       style="border-radius: 6px; border: 1px solid #d1d5db; padding: 10px 15px;">
                                @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                <label for="description" style="font-weight: 600; margin-bottom: 0.5rem; color: #4a5568;">Description *</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5"
                                          style="border-radius: 6px; border: 1px solid #d1d5db; padding: 10px 15px; min-height: 120px;"
                                          required>{{ old('description') }}</textarea>
                                @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                <label for="bedrooms" style="font-weight: 600; margin-bottom: 0.5rem; color: #4a5568;">Nombre de chambres *</label>
                                <input type="number" class="form-control @error('bedrooms') is-invalid @enderror" id="bedrooms" name="bedrooms" min="1"
                                       value="{{ old('bedrooms') }}" required
                                       style="border-radius: 6px; border: 1px solid #d1d5db; padding: 10px 15px;">
                                @error('bedrooms')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                <label for="type_bien" style="font-weight: 600; margin-bottom: 0.5rem; color: #4a5568;">Type de bien *</label>
                                <select class="form-control @error('type_bien') is-invalid @enderror" id="type_bien" name="type_bien" required>
                                    <option value="">Sélectionnez un type</option>
                                    <option value="Maison" {{ old('type_bien') == 'Maison' ? 'selected' : '' }}>Maison</option>
                                    <option value="Appartement" {{ old('type_bien') == 'Appartement' ? 'selected' : '' }}>Appartement</option>
                                    <option value="Villa" {{ old('type_bien') == 'Villa' ? 'selected' : '' }}>Villa</option>
                                    <option value="Riad" {{ old('type_bien') == 'Riad' ? 'selected' : '' }}>Riad</option>
                                    <option value="Duplex" {{ old('type_bien') == 'Duplex' ? 'selected' : '' }}>Duplex</option>
                                    <option value="Studio" {{ old('type_bien') == 'Studio' ? 'selected' : '' }}>Studio</option>
                                    <option value="Immeuble" {{ old('type_bien') == 'Immeuble' ? 'selected' : '' }}>Immeuble</option>
                                </select>
                                @error('type_bien')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                <label for="price" style="font-weight: 600; margin-bottom: 0.5rem; color: #4a5568;">Prix (MAD) *</label>
                                <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" id="price" name="price" min="0"
                                       value="{{ old('price') }}" required
                                       style="border-radius: 6px; border: 1px solid #d1d5db; padding: 10px 15px;">
                                @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                <label for="location" style="font-weight: 600; margin-bottom: 0.5rem; color: #4a5568;">Localisation *</label>
                                <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location"
                                       value="{{ old('location') }}" required
                                       style="border-radius: 6px; border: 1px solid #d1d5db; padding: 10px 15px;">
                                @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                <label for="type_contrat" style="font-weight: 600; margin-bottom: 0.5rem; color: #4a5568;">Type de contrat *</label>
                                <select class="form-control @error('type_contrat') is-invalid @enderror" id="type_contrat" name="type_contrat" required>
                                    <option value="">Sélectionnez un type</option>
                                    <option value="À vendre" {{ old('type_contrat') == 'À vendre' ? 'selected' : '' }}>À vendre</option>
                                    <option value="À louer" {{ old('type_contrat') == 'À louer' ? 'selected' : '' }}>À louer</option>
                                </select>
                                @error('type_contrat')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                <label for="disponible" style="font-weight: 600; margin-bottom: 0.5rem; color: #4a5568;">Disponibilité *</label>
                                <select class="form-control @error('disponible') is-invalid @enderror" id="disponible" name="disponible" required>
                                    <option value="1" {{ old('disponible') == '1' ? 'selected' : '' }}>Disponible</option>
                                    <option value="0" {{ old('disponible') == '0' ? 'selected' : '' }}>Non disponible</option>
                                </select>
                                @error('disponible')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                <label for="agent_id" style="font-weight: 600; margin-bottom: 0.5rem; color: #4a5568;">Agent responsable *</label>
                                <select class="form-control @error('agent_id') is-invalid @enderror" id="agent_id" name="agent_id" required>
                                    <option value="">Sélectionnez un agent</option>
                                    @foreach($agents as $agent)
                                        <option value="{{ $agent->id }}" {{ old('agent_id') == $agent->id ? 'selected' : '' }}>
                                            {{ $agent->name }} ({{ $agent->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('agent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @if(!$hasAgents)
                                    <small class="text-danger mt-2 d-block">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                        Aucun agent disponible. Veuillez d'abord créer des agents.
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                <label for="lat" style="font-weight: 600; margin-bottom: 0.5rem; color: #4a5568;">Latitude</label>
                                <input type="text" class="form-control @error('lat') is-invalid @enderror" id="lat" name="lat"
                                       value="{{ old('lat') }}"
                                       style="border-radius: 6px; border: 1px solid #d1d5db; padding: 10px 15px;">
                                @error('lat')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                <label for="lng" style="font-weight: 600; margin-bottom: 0.5rem; color: #4a5568;">Longitude</label>
                                <input type="text" class="form-control @error('lng') is-invalid @enderror" id="lng" name="lng"
                                       value="{{ old('lng') }}"
                                       style="border-radius: 6px; border: 1px solid #d1d5db; padding: 10px 15px;">
                                @error('lng')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label for="photo" style="font-weight: 600; margin-bottom: 0.5rem; color: #4a5568;">Photo principale *</label>
                        <input type="file" class="form-control-file @error('photo') is-invalid @enderror" id="photo" name="photo"
                               style="border-radius: 6px; border: 1px solid #d1d5db; padding: 8px; width: 100%;"
                               required>
                        @error('photo')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label for="interior_photos" style="font-weight: 600; margin-bottom: 0.5rem; color: #4a5568;">Photos intérieures</label>
                        <input type="file" class="form-control-file @error('interior_photos') is-invalid @enderror"
                               id="interior_photos" name="interior_photos[]" multiple
                               style="border-radius: 6px; border: 1px solid #d1d5db; padding: 8px; width: 100%;">
                        @error('interior_photos')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Vous pouvez sélectionner plusieurs fichiers</small>
                    </div>

                    <div class="form-group text-right">
                        <button type="submit" class="btn btn-primary"
                                style="padding: 10px 25px; border-radius: 6px; font-weight: 600; background-color: #4e73df; border: none;">
                            <i class="fas fa-save mr-2"></i>Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @section('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Géocodage automatique de l'adresse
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
                        })
                        .catch(error => console.error('Erreur de géocodage:', error));
                });
            });
        </script>
    @endsection

@endsection
