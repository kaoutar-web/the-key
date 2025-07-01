@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h1>Détails de la demande</h1>
    
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h2>{{ $demande->prenom }} {{ $demande->nom }}</h2>
                    <p><strong>Email:</strong> {{ $demande->email }}</p>
                    <p><strong>Téléphone:</strong> {{ $demande->telephone }}</p>
                    <p><strong>CIN:</strong> {{ $demande->cin }}</p>
                    <p><strong>Biographie:</strong></p>
                    <p>{{ $demande->bio }}</p>
                    <p><strong>Photo</strong><p>
                    <img src="{{ asset('storage/'.$demande->photo) }}" alt="Photo" width="70" class="img-fluid mb-3"></p></p>
                    <p><strong>img_cin</strong><p>
                    <img src="{{ asset('storage/'.$demande->image_cin) }}" alt="CIN" width="500" class="img-fluid"></p></p>
                    
                    <div class="mt-4">
                        <form action="{{ route('admin.demandes.approuver', $demande->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success">Approuver</button>
                        </form>
                        <form action="{{ route('admin.demandes.rejeter', $demande->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger">Rejeter</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection