@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Détails du message #{{ $contact->id }}</h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Nom :</strong> {{ $contact->name }}</p>
                </div>
                <div class="col-md-6">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Email :</strong> {{ $contact->email }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Téléphone :</strong> {{ $contact->phone ?? 'Non renseigné' }}</p>
                </div>
            </div>
            <div class="mb-3">
                <p><strong>Adresse :</strong> {{ $contact->address ?? 'Non renseignée' }}</p>
            </div>
            <div class="mb-3">
                <p><strong>Sujet :</strong> {{ $contact->subject }}</p>
            </div>
            <div class="mb-3">
                <p><strong>Message :</strong></p>
                <div class="border p-3 bg-light rounded">
                    {{ $contact->message }}
                </div>
            </div>
            <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary">
                Retour à la liste
            </a>
        </div>
    </div>
</div>
@endsection