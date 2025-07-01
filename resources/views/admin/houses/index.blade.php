@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Liste des Maisons</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.houses.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Ajouter une Maison
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Photo</th>
                                    <th>Titre</th>
                                    
                                    <th>Agent</th>
                                    <th>Date de création</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($houses as $house)
                                <tr>
                                    <td>{{ $house->id }}</td>
                                    <td>
                                        @if($house->photo)
                                            <img src="{{ asset('storage/'.$house->photo) }}" alt="{{ $house->title }}" class="img-thumbnail" width="80">
                                        @else
                                            <span class="text-muted">Aucune photo</span>
                                        @endif
                                    </td>
                                    <td>{{ $house->title }}</td>
                                    <td>
                                        @if($house->agent)
                                            {{ $house->agent->name }}
                                        @else
                                            <span class="text-danger">Agent non assigné</span>
                                        @endif
                                    </td>
                                    <td>{{ $house->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                                
                                            </a>
                                            <a href="{{ route('admin.houses.edit', $house->id) }}" class="btn btn-primary" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.houses.destroy', $house->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette maison ?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">Aucune maison trouvée</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
              
            </div>
        </div>
    </div>
</div>
@endsection