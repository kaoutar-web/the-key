@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Liste des Propriétés</h6>
                <a href="{{ route('admin.properties.create') }}" class="btn btn-primary btn-sm">+ Ajouter</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                        <tr>
                            <th>Image</th>
                            <th>Titre</th>
                            <th>Type de contrat</th>
                            <th>Type d'immobilier</th>
                            <th>Chambres</th>
                            <th>Prix</th>
                            <th>Localisation</th>
                            <th>Agent</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($properties as $property)
                            <tr>
                                <td>
                                    @if($property->photo)
                                        <img src="{{ asset('storage/'.$property->photo) }}" width="80" class="img-thumbnail">
                                    @else
                                        <span class="text-muted">Aucune image</span>
                                    @endif
                                </td>
                                <td>{{ $property->title }}</td>
                                <td>{{ $property->type_contrat }}</td>
                                <td>{{ $property->type_bien }}</td>
                                <td>{{ $property->bedrooms }}</td>
                                <td>{{ number_format($property->price, 2) }} MAD</td>
                                <td>{{ $property->location }}</td>
                                <td>{{ $property->agent->name ?? 'Non assigné' }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.properties.edit', $property->id) }}" class="btn btn-primary" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.properties.destroy', $property->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette propriété ?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
