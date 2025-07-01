@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h1>Demandes</h1>
    
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Photo</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($demandes as $demande)
                <tr>
                    <td>{{ $demande->id }}</td>
                    <td>
                        <img src="{{ asset('storage/'.$demande->photo) }}" width="70" class="rounded border border-promo-light">
                    </td>
                    <td>{{ $demande->nom }}</td>
                    <td>{{ $demande->prenom }}</td>
                    <td>{{ $demande->email }}</td>
                    <td>{{ $demande->telephone }}</td>
                    <td>{{ $demande->statut }}</td>
                    <td>
                        <a href="{{ route('admin.demandes.show', $demande->id) }}" class="btn btn-info btn-sm">Voir</a>
                        <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#responseModal{{ $demande->id }}">
                            Répondre
                        </button>
                        
                        <!-- Modal de réponse -->
                        <div class="modal fade" id="responseModal{{ $demande->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('admin.demandes.respond', $demande->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title">Réponse à {{ $demande->prenom }} {{ $demande->nom }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <textarea name="response" class="form-control" rows="5" 
                                                          placeholder="Votre réponse..." required></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                            <button type="submit" class="btn btn-primary">Envoyer</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection