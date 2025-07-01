@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid px-4 py-4">
    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-10">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom">
                    <h4 class="mb-0 text-primary font-weight-bold">
                        <i class="fas fa-user-plus mr-2"></i>Ajouter un Nouvel Agent
                    </h4>
                    <a href="{{ route('admin.demandes.index') }}" class="btn btn-elegant-back">
                        <i class="fas fa-arrow-left mr-1"></i> Retour
                    </a>
                </div>

                <div class="card-body px-5 pt-4 pb-5">
                    <!-- Messages d'erreur -->
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show mb-4 rounded">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <h5 class="alert-heading mb-2">
                                <i class="fas fa-exclamation-circle mr-2"></i>Corrigez les erreurs suivantes
                            </h5>
                            <ul class="mb-0 pl-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.agents.store.new') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="demande_id" value="{{ $demande_id ?? '' }}">
                        <div class="row">
                            <!-- Colonne Gauche -->
                            <div class="col-md-6 pr-md-3">
                                <!-- Nom Complet -->
                                <div class="form-group mb-4">
                                    <label for="name" class="form-label font-weight-bold text-dark">Nom Complet</label>
                                    <input type="text" class="form-control rounded-lg @error('name') is-invalid @enderror"
                                           id="name" name="name" value="{{ old('name', $name ?? '') }}" required>
                                    @error('name')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="form-group mb-4">
                                    <label for="email" class="form-label font-weight-bold text-dark">Email</label>
                                    <input type="email" class="form-control rounded-lg @error('email') is-invalid @enderror"
                                           id="email" name="email" value="{{ old('email', $email ?? '') }}" required>
                                    @error('email')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <!-- Mot de passe -->
                                <div class="form-group mb-4">
                                    <label for="password" class="form-label font-weight-bold text-dark">Modifier le mot de passe</label>
                                    <div class="input-group">
                                        <input class="form-control rounded-lg @error('password') is-invalid @enderror"
                                               id="password" name="password" type="password" >
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    @error('password')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Colonne Droite -->
                            <div class="col-md-6 pl-md-3">
                                <!-- Téléphone -->
                                <div class="form-group mb-4">
                                    <label for="phone" class="form-label font-weight-bold text-dark">Téléphone</label>
                                    <input type="text" class="form-control rounded-lg @error('phone') is-invalid @enderror"
                                           id="phone" name="phone" value="{{ old('phone', $telephone ?? '') }}" required>
                                    @error('phone')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <!-- CIN -->
                                <div class="form-group mb-4">
                                    <label for="cin" class="form-label font-weight-bold text-dark">CIN</label>
                                    <input type="text" class="form-control rounded-lg @error('cin') is-invalid @enderror"
                                           id="cin" name="cin" value="{{ old('cin', $cin ?? '') }}">
                                    @error('cin')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <!-- Photo -->
                                <div class="form-group mb-4">
{{--                                     afficher l'image de demande--}}
                                    @if(isset($photo) && $photo)
                                        <div class="mb-3">
                                            <img src="{{ asset('storage/' . $photo) }}" alt="Photo de profil"
                                                 class="img-thumbnail rounded-lg" style="max-width: 150px;">
                                        </div>

                                    @endif
                                    <label for="photo" class="form-label font-weight-bold text-dark">Modifier l'image de profile</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input @error('photo') is-invalid @enderror"
                                               id="photo" name="photo">
                                        <label class="custom-file-label rounded-lg" for="photo">Choisir un fichier</label>
                                    </div>
                                    @error('photo')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Bio -->
                        <div class="form-group mb-4">
                            <label for="bio" class="form-label font-weight-bold text-dark">Bio</label>
                            <textarea class="form-control rounded-lg @error('bio') is-invalid @enderror"
                                      id="bio" name="bio" rows="3">{{ old('bio', $bio ?? '') }}</textarea>
                            @error('bio')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <!-- Boutons -->
                        <div class="d-flex justify-content-end mt-4 pt-2">
                            <a href="{{ route('admin.agents.index') }}"
                               class="text-dark btn rounded-pill mr-3 text-decoration-none"
                               style="background-color: #ff0000; border-color: #cc0000; color: white; padding: 0.2rem 1rem;">
                                Annuler
                            </a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4">
                                <i class="fas fa-save mr-2"></i>Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

    <style>
        /* Styles améliorés */
        .card {
            border-radius: 10px;
            overflow: hidden;
        }

        .card-header {
            padding: 1.25rem 1.5rem;
        }

        .card-body {
            padding: 2rem;
        }

        .form-label {
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .form-control, .custom-file-label {
            padding: 0.75rem 1rem;
            border: 1px solid #e0e0e0;
            transition: all 0.3s;
        }

        .form-control:focus, .custom-file-input:focus ~ .custom-file-label {
            border-color: #4a6cf7;
            box-shadow: 0 0 0 0.2rem rgba(74, 108, 247, 0.15);
        }

        .rounded-lg {
            border-radius: 8px !important;
        }

        .rounded-pill {
            border-radius: 50px !important;
        }

        .btn-primary {
            background-color: #4a6cf7;
            border-color: #4a6cf7;
        }

        .btn-primary:hover {
            background-color: #3a5bd9;
            border-color: #3a5bd9;
        }

        .btn-light {
            background-color: #f8f9fa;
            border-color: #f8f9fa;
        }

        .toggle-password {
            border-top-left-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
        }

        .invalid-feedback {
            font-size: 0.8rem;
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
    </style>

    <script>
        // Toggle password visibility
        document.querySelectorAll('.toggle-password').forEach(function(button) {
            button.addEventListener('click', function() {
                const input = this.closest('.input-group').querySelector('input');
                const icon = this.querySelector('i');

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                }
            });
        });

        // Update file input label
        document.querySelector('.custom-file-input').addEventListener('change', function(e) {
            let fileName = e.target.files[0] ? e.target.files[0].name : 'Choisir un fichier';
            document.querySelector('.custom-file-label').textContent = fileName;
        });
    </script>
@endsection
