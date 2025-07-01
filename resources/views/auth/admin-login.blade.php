@extends('layouts.app')

@section('content')
<style>
      body {
            background-color: #D9C8C2; /* swan-wing */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
</style>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow" style="border: none; border-radius: 10px; overflow: hidden;">
                <div class="card-header py-3" style="background-color: #112250;">
                    <h4 class="mb-0 text-center" style="color: #F5F0E9; font-weight: 600;">Connexion Administrateur</h4>
                </div>

                <div class="card-body" style="background-color: #F5F0E9; padding: 2rem;">
                    <form method="POST" action="{{ route('admin.login') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label" style="color: #112250; font-weight: 500;">Adresse Email</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                                   name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                                   style="border-radius: 5px; border: 1px solid #D9C8C2; padding: 0.75rem;">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label" style="color: #112250; font-weight: 500;">Mot de passe</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                                   name="password" required autocomplete="current-password"
                                   style="border-radius: 5px; border: 1px solid #D9C8C2; padding: 0.75rem;">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn py-3" 
                                    style="background-color: #3C507D; color: #F5F0E9; font-weight: 600; border-radius: 5px; border: none;">
                                <i class="fas fa-sign-in-alt me-2"></i> Se connecter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection