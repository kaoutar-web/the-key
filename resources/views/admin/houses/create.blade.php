@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card add-house-card">
        <div class="card-header">
            <h5 class="card-title"><i class="fas fa-home"></i> Ajouter une Maison</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.houses.store') }}" method="POST" enctype="multipart/form-data" class="house-form">
                @csrf
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="title" class="form-label">
                            <i class="fas fa-heading"></i> Titre <span class="required">*</span>
                        </label>
                        <input type="text" class="form-input" id="title" name="title" required placeholder="Entrez le titre de la maison">
                    </div>

                    <div class="form-group">
                        <label for="agent_id" class="form-label">
                            <i class="fas fa-user-tie"></i> Agent <span class="required">*</span>
                        </label>
                        <select class="form-select" id="agent_id" name="agent_id" required>
                            <option value="" disabled selected>Sélectionnez un agent</option>
                            @foreach($agents as $agent)
                                <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label for="photo" class="form-label">
                            <i class="fas fa-camera"></i> Photo <span class="required">*</span>
                        </label>
                        <div class="file-upload-box">
                            <input type="file" id="photo" name="photo" required class="file-input">
                            <label for="photo" class="upload-label">
                                <div class="upload-content">
                                    <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                    <span class="upload-text">Glissez-déposez votre fichier ou cliquez pour parcourir</span>
                                    <span class="file-info"></span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-footer">
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-save"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Variables */
    :root {
        --primary-color: #4361ee;
        --secondary-color: #3f37c9;
        --light-gray: #f8f9fa;
        --border-color: #dee2e6;
        --text-color: #495057;
        --error-color: #e63946;
    }

    /* Structure */
    .add-house-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .card-header {
        background-color: var(--primary-color);
        color: white;
        padding: 1.25rem 1.5rem;
        border-bottom: none;
    }

    .card-title {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .card-body {
        padding: 1.5rem;
        background-color: var(--light-gray);
    }

    /* Formulaire */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-group.full-width {
        grid-column: span 2;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: var(--text-color);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .required {
        color: var(--error-color);
    }

    .form-input,
    .form-select {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        background-color: white;
    }

    .form-input:focus,
    .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
        outline: none;
    }

    .form-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23495057' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 16px 12px;
    }

    /* Upload de fichier */
    .file-upload-box {
        margin-top: 0.5rem;
    }

    .file-input {
        opacity: 0;
        position: absolute;
        width: 0.1px;
        height: 0.1px;
    }

    .upload-label {
        display: block;
        padding: 2rem;
        border: 2px dashed var(--border-color);
        border-radius: 6px;
        background-color: white;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .upload-label:hover {
        border-color: var(--primary-color);
        background-color: rgba(67, 97, 238, 0.03);
    }

    .upload-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
    }

    .upload-icon {
        font-size: 1.5rem;
        color: var(--primary-color);
    }

    .upload-text {
        font-size: 0.9rem;
        color: var(--text-color);
    }

    .file-info {
        font-size: 0.8rem;
        color: #6c757d;
        margin-top: 0.5rem;
    }

    /* Bouton */
    .form-footer {
        display: flex;
        justify-content: flex-end;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border-color);
    }

    .submit-btn {
        background-color: var(--primary-color);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 6px;
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .submit-btn:hover {
        background-color: var(--secondary-color);
        transform: translateY(-1px);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .form-group.full-width {
            grid-column: span 1;
        }
    }
</style>

<script>
// Afficher le nom du fichier sélectionné
document.getElementById('photo').addEventListener('change', function(e) {
    const fileName = e.target.files[0] ? e.target.files[0].name : 'Aucun fichier sélectionné';
    document.querySelector('.file-info').textContent = `Fichier sélectionné : ${fileName}`;
    
    // Ajout d'une classe pour feedback visuel
    const uploadLabel = document.querySelector('.upload-label');
    if (e.target.files.length > 0) {
        uploadLabel.classList.add('has-file');
        uploadLabel.style.borderColor = '#4361ee';
        uploadLabel.style.backgroundColor = 'rgba(67, 97, 238, 0.05)';
    } else {
        uploadLabel.classList.remove('has-file');
        uploadLabel.style.borderColor = '#dee2e6';
        uploadLabel.style.backgroundColor = 'white';
    }
});
</script>
@endsection