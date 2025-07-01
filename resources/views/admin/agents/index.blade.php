@extends('admin.layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card elegant-card">
                <div class="card-header elegant-card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">
                        <i class="fas fa-user-tie mr-2"></i>Gestion des promoteurs
                    </h3>
                    <a href="{{ route('admin.agents.create') }}" class="btn btn-elegant-primary">
                        <i class="fas fa-plus mr-1"></i> Nouvel promoteur
                    </a>
                </div>

                <div class="card-body px-4 py-3">
                    @if (session('success'))
                        <div class="alert alert-elegant-success alert-dismissible fade show">
                            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-elegant-danger alert-dismissible fade show">
                            <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    @endif

                    <div class="table-responsive elegant-table-container">
                        <table class="table elegant-table">
                            <thead class="elegant-table-header">
                                <tr>
                                    <th style="width: 80px;">Photo</th>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Téléphone</th>
                                    <th>CIN</th>
                                    <th style="width: 120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($agents as $agent)
                                    <tr class="elegant-table-row">
                                        <td>
                                            @if($agent->photo)
                                                <img src="{{ asset('storage/'.$agent->photo) }}"
                                                     alt="{{ $agent->name }}" class="elegant-agent-thumb">
                                            @else
                                                <div class="elegant-no-image">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>{{ $agent->name }}</td>
                                        <td>{{ $agent->email }}</td>
                                        <td>{{ $agent->phone }}</td>
                                        <td>{{ $agent->cin ?? 'N/A' }}</td>
                                        <td class="text-center">
                                            <div class="d-inline-flex align-items-center" style="gap: 5px;">
                                                <!-- Bouton Voir -->
                                                <a href="{{ route('admin.agents.show', $agent->id) }}"
                                                   class="btn btn-action btn-view"
                                                   data-toggle="tooltip"
                                                   title="Voir détails">
                                                   <i class="fas fa-eye"></i>
                                                </a>

                                                <!-- Bouton Modifier -->
                                                <a href="{{ route('admin.agents.edit', $agent->id) }}"
                                                   class="btn btn-action btn-edit"
                                                   data-toggle="tooltip"
                                                   title="Modifier">
                                                   <i class="fas fa-pencil-alt"></i>
                                                </a>

                                                <!-- Bouton Supprimer -->
                                                <form action="{{ route('admin.agents.destroy', $agent->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn btn-action btn-delete"
                                                            data-toggle="tooltip"
                                                            title="Supprimer"
                                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet agent ?')">
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center elegant-no-data">
                                            <i class="fas fa-user-slash fa-2x mb-2"></i>
                                            <p>Aucun promoteur trouvé</p>
                                        </td>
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

<style>
    /* Thème élégant */
    .elegant-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .elegant-card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.25rem 1.5rem;
        border-bottom: none;
    }

    .btn-elegant-primary {
        background-color:rgba(244, 246, 249, 0.56);
        border-color:rgba(64, 156, 230, 0.86);
        color: white;
        border-radius: 8px;
        padding: 0.5rem 1.25rem;
        transition: all 0.3s;
        font-weight: 500;
        text-decoration: none;
    }

    .btn-elegant-primary:hover {
        background-color:rgb(83, 118, 207);
        border-color:rgb(86, 138, 212);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .alert-elegant-success {
        background-color: #f0fff4;
        border-left: 4px solid #48bb78;
        color: #2f855a;
        border-radius: 6px;
    }

    .alert-elegant-danger {
        background-color: #fff5f5;
        border-left: 4px solid #fc8181;
        color: #c53030;
        border-radius: 6px;
    }

    .elegant-table-container {
        border-radius: 10px;
        overflow: hidden;
    }

    .elegant-table {
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .elegant-table-header {
        background-color: #f7fafc;
    }

    .elegant-table-header th {
        border-bottom: none;
        color: #4a5568;
        font-weight: 600;
        padding: 1rem 1.25rem;
    }

    .elegant-table-row td {
        padding: 1rem 1.25rem;
        vertical-align: middle;
        border-top: 1px solid #edf2f7;
    }

    .elegant-table-row:hover {
        background-color: #f8fafc;
    }

    .elegant-agent-thumb {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 50%;
    }

    .elegant-no-image {
        width: 50px;
        height: 50px;
        background-color: #edf2f7;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #a0aec0;
    }

    /* Style des boutons d'action */
    .btn-action {
        width: 30px;
        height: 30px;
        padding: 0;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        border: none;
        color: white;
        font-size: 0.8rem;
    }

    .btn-view {
        background-color: #17a2b8; /* Bleu info */
        text-decoration: none;
    }

    .btn-view:hover {
        background-color: #138496;
        transform: translateY(-2px);
    }

    .btn-edit {
        background-color:rgb(7, 90, 255); /* Jaune warning */
        text-decoration: none;
    }

    .btn-edit:hover {
        background-color:rgb(190, 189, 186);
        transform: translateY(-2px);
    }

    .btn-delete {
        background-color: #dc3545; /* Rouge danger */
    }

    .btn-delete:hover {
        background-color: #c82333;
        transform: translateY(-2px);
    }

    /* Animation au survol */
    .btn-action:hover {
        box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    }

    /* Alignement des icônes */
    .btn-action i {
        line-height: 1;
    }

    .elegant-no-data {
        padding: 2rem;
        color: #a0aec0;
    }

    .elegant-no-data i {
        opacity: 0.5;
    }
</style>

<script>
    // Activer les tooltips
    $(function () {
        $('[data-toggle="tooltip"]').tooltip()
    })
</script>
@endsection
