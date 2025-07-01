@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card edit-house-card">
        <div class="card-header">
            <h5 class="card-title">Modifier la Maison</h5>
            <a href="{{ route('admin.houses.index') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.houses.update', $house->id) }}" method="POST" enctype="multipart/form-data" class="house-form">
                @csrf
                @method('PUT')
                
                <div class="form-row">
                    <div class="form-group col-md-8">
                        <label for="title" class="form-label">Titre <span class="required">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $house->title) }}" required>
                    </div>

                    <div class="form-group col-md-4">
                        <label for="agent_id" class="form-label">Agent <span class="required">*</span></label>
                        <select class="form-control" id="agent_id" name="agent_id" required>
                            @foreach($agents as $agent)
                                <option value="{{ $agent->id }}" {{ $house->agent_id == $agent->id ? 'selected' : '' }}>
                                    {{ $agent->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="photo" class="form-label">Photo</label>
                    <div class="file-upload-wrapper">
                        <input type="file" id="photo" name="photo" class="file-upload-input">
                        <label for="photo" class="file-upload-label">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span class="file-upload-text">Choisir un fichier</span>
                        </label>
                    </div>
                    @if($house->photo)
                        <div class="current-photo mt-3">
                            <img src="{{ asset('storage/'.$house->photo) }}" alt="Photo actuelle" class="img-thumbnail">
                            <div class="photo-caption">Photo actuelle</div>
                        </div>
                    @endif
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-update">
                        <i class="fas fa-save"></i> Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Styles généraux */
    .edit-house-card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 20px;
        background-color: #4e73df;
        color: white;
        border-bottom: none;
    }

    .card-title {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 600;
    }

    .back-btn {
        color: white;
        font-size: 0.9rem;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .back-btn:hover {
        color: #e9ecef;
    }

    .card-body {
        padding: 25px;
        background-color: #f8fafc;
    }

    /* Formulaire */
    .form-label {
        font-weight: 500;
        color: #495057;
        margin-bottom: 8px;
        display: block;
    }

    .required {
        color: #e53e3e;
    }

    .form-control {
        border: 1px solid #ced4da;
        border-radius: 6px;
        padding: 10px 12px;
        font-size: 0.9rem;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
    }

    select.form-control {
        appearance: none;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 16px 12px;
    }

    /* Upload de fichier */
    .file-upload-wrapper {
        position: relative;
        margin-top: 5px;
    }

    .file-upload-input {
        opacity: 0;
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        cursor: pointer;
    }

    .file-upload-label {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 15px;
        background-color: #f8f9fa;
        border: 1px dashed #ced4da;
        border-radius: 6px;
        color: #495057;
        cursor: pointer;
        transition: all 0.3s;
    }

    .file-upload-label:hover {
        background-color: #e9ecef;
        border-color: #adb5bd;
    }

    /* Photo actuelle */
    .current-photo {
        text-align: center;
    }

    .current-photo img {
        max-width: 200px;
        max-height: 150px;
        border-radius: 4px;
        border: 1px solid #dee2e6;
    }

    .photo-caption {
        margin-top: 5px;
        font-size: 0.8rem;
        color: #6c757d;
    }

    /* Boutons */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 25px;
        padding-top: 15px;
        border-top: 1px solid #e9ecef;
    }

    .btn-update {
        background-color: #4e73df;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 500;
        transition: background-color 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-update:hover {
        background-color: #3a56b7;
        color: white;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .card-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
        
        .form-row {
            flex-direction: column;
        }
        
        .form-group {
            width: 100%;
        }
    }
</style>

<script>
// Afficher le nom du fichier sélectionné
document.getElementById('photo').addEventListener('change', function(e) {
    const fileName = e.target.files[0] ? e.target.files[0].name : 'Choisir un fichier';
    document.querySelector('.file-upload-text').textContent = fileName;
});
</script>
@endsection