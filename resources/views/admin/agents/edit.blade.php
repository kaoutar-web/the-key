@extends('admin.layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-xl-10">
            <div class="card elegant-shadow">
                <div class="card-header elegant-header">
                    <h3 class="mb-0">
                        <i class="fas fa-user-edit mr-2"></i>Modifier l'Agent: {{ $agent->name }}
                    </h3>
                </div>
                <div class="card-body px-5 py-4">
                    {{-- Messages d'erreur --}}
                    @if(session('error'))
                    <div class="alert alert-elegant alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                    @endif

                    @if ($errors->any())
                    <div class="alert alert-elegant alert-dismissible fade show">
                        <h5 class="alert-heading">
                            <i class="fas fa-exclamation-triangle mr-2"></i>Veuillez corriger les erreurs suivantes
                        </h5>
                        <ul class="mb-0 pl-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                    @endif

                    <form action="{{ route('admin.agents.update', $agent->id) }}" method="POST" enctype="multipart/form-data" class="elegant-form">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 pr-md-4">
                                {{-- Nom Complet --}}
                                <div class="form-group elegant-form-group">
                                    <label for="name" class="elegant-label">Nom Complet </label>
                                    <input type="text" class="form-control elegant-input @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $agent->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback elegant-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Email --}}
                                <div class="form-group elegant-form-group">
                                    <label for="email" class="elegant-label">Email </label>
                                    <input type="email" class="form-control elegant-input @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $agent->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback elegant-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Téléphone --}}
                                <div class="form-group elegant-form-group">
                                    <label for="phone" class="elegant-label">Téléphone </label>
                                    <input type="text" class="form-control elegant-input @error('phone') is-invalid @enderror" 
                                           id="phone" name="phone" value="{{ old('phone', $agent->phone) }}" required>
                                    @error('phone')
                                        <div class="invalid-feedback elegant-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 pl-md-4">
                                {{-- CIN --}}
                                <div class="form-group elegant-form-group">
                                    <label for="cin" class="elegant-label">CIN</label>
                                    <input type="text" class="form-control elegant-input @error('cin') is-invalid @enderror" 
                                           id="cin" name="cin" value="{{ old('cin', $agent->cin) }}">
                                    @error('cin')
                                        <div class="invalid-feedback elegant-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Photo --}}
                                <div class="form-group elegant-form-group">
                                    <label for="photo" class="elegant-label">Photo</label>
                                    <div class="elegant-file-upload">
                                        <input type="file" class="elegant-file-input @error('photo') is-invalid @enderror" 
                                               id="photo" name="photo">
                                        <label for="photo" class="elegant-file-label">
                                            <i class="fas fa-cloud-upload-alt mr-2"></i>
                                            <span class="elegant-file-text">Choisir un fichier</span>
                                        </label>
                                        <small class="elegant-file-info">Formats acceptés: jpeg, png, jpg, gif (max 2MB)</small>
                                        @error('photo')
                                            <div class="invalid-feedback elegant-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    @if($agent->photo)
                                        <div class="elegant-current-photo mt-3">
                                            <img src="{{ asset('storage/'.$agent->photo) }}" 
                                                 alt="Photo actuelle" class="elegant-thumbnail">
                                            <div class="elegant-photo-actions mt-2">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" 
                                                           id="remove_photo" name="remove_photo">
                                                    <label class="custom-control-label" for="remove_photo">
                                                        Supprimer la photo actuelle
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Bio --}}
                        <div class="form-group elegant-form-group">
                            <label for="bio" class="elegant-label">Bio</label>
                            <textarea class="form-control elegant-textarea @error('bio') is-invalid @enderror" 
                                      id="bio" name="bio" rows="3">{{ old('bio', $agent->bio) }}</textarea>
                            @error('bio')
                                <div class="invalid-feedback elegant-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Boutons --}}
                        <div class="d-flex justify-content-end mt-5 pt-2">
                            <a href="{{ route('admin.agents.index') }}" class="btn elegant-btn-cancel mr-3">
                                <i class="fas fa-arrow-left mr-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn elegant-btn-submit">
                                <i class="fas fa-save mr-2"></i>Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Thème élégant */
    .elegant-shadow {
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: none;
        border-radius: 12px;
        overflow: hidden;
    }
    
    .elegant-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.5rem 2rem;
        border-bottom: none;
    }
    
    .elegant-form-group {
        margin-bottom: 1.75rem;
    }
    
    .elegant-label {
        font-weight: 500;
        color: #4a5568;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }
    
    .elegant-input, .elegant-textarea {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        background-color: #f8fafc;
    }
    
    .elegant-input:focus, .elegant-textarea:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        background-color: white;
    }
    
    .elegant-file-upload {
        position: relative;
    }
    
    .elegant-file-input {
        width: 0.1px;
        height: 0.1px;
        opacity: 0;
        position: absolute;
    }
    
    .elegant-file-label {
        display: flex;
        align-items: center;
        padding: 0.75rem 1rem;
        border: 1px dashed #cbd5e0;
        border-radius: 8px;
        background-color: #f8fafc;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .elegant-file-label:hover {
        border-color: #667eea;
        background-color: rgba(102, 126, 234, 0.05);
    }
    
    .elegant-file-text {
        margin-left: 0.5rem;
    }
    
    .elegant-file-info {
        display: block;
        margin-top: 0.5rem;
        font-size: 0.8rem;
        color: #718096;
    }
    
    .elegant-thumbnail {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }
    
    .elegant-btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .elegant-btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }
    
    .elegant-btn-cancel {
        background-color: white;
        border: 1px solid #e2e8f0;
        color: #4a5568;
        padding: 0.75rem 2rem;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .elegant-btn-cancel:hover {
        background-color: #f8fafc;
        transform: translateY(-2px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }
    
    .alert-elegant {
        background-color: #fff5f5;
        border-left: 4px solid #fc8181;
        color: #c53030;
        border-radius: 6px;
        margin-bottom: 2rem;
    }
    
    .elegant-feedback {
        font-size: 0.85rem;
        margin-top: 0.25rem;
    }
</style>

<script>
    // Mise à jour du label du fichier
    document.querySelector('.elegant-file-input').addEventListener('change', function(e) {
        let fileName = e.target.files[0] ? e.target.files[0].name : 'Choisir un fichier';
        document.querySelector('.elegant-file-text').textContent = fileName;
    });
</script>
@endsection