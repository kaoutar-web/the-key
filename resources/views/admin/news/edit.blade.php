@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card edit-news-card">
        <div class="card-header">
            <h5 class="card-title"><i class="fas fa-edit"></i> Modifier l'Actualité</h5>
            <a href="{{ route('admin.news.index') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data" class="news-edit-form">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="title" class="form-label">
                        <i class="fas fa-heading"></i> Titre <span class="required">*</span>
                    </label>
                    <input type="text" class="form-input" id="title" name="title" 
                           value="{{ old('title', $news->title) }}" required
                           placeholder="Modifier le titre de l'actualité">
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">
                        <i class="fas fa-align-left"></i> Description <span class="required">*</span>
                    </label>
                    <textarea class="form-textarea" id="description" name="description" rows="7" required
                              placeholder="Modifier le contenu de l'actualité">{{ old('description', $news->description) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="photo" class="form-label">
                        <i class="fas fa-image"></i> Photo
                    </label>
                    <div class="file-upload-wrapper">
                        <input type="file" id="photo" name="photo" class="file-upload-input" accept="image/*">
                        <label for="photo" class="file-upload-label">
                            <div class="upload-content">
                                <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                <span class="upload-text">Changer la photo (cliquez pour sélectionner)</span>
                                <span class="file-info">Formats acceptés: JPG, PNG (Max: 2MB)</span>
                            </div>
                        </label>
                    </div>
                    @if($news->photo)
                        <div class="current-photo mt-3">
                            <img src="{{ asset('storage/'.$news->photo) }}" alt="Photo actuelle" class="img-thumbnail">
                            <div class="photo-info">
                                <span>Photo actuelle</span>
                                <a href="#" class="remove-photo" data-id="{{ $news->id }}">
                                    <i class="fas fa-trash-alt"></i> Supprimer
                                </a>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-update">
                        <i class="fas fa-save"></i> Mettre à jour
                    </button>
                    <a href="{{ route('admin.news.index') }}" class="btn btn-cancel">
                        <i class="fas fa-times"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Variables */
    :root {
        --primary-color: #4e73df;
        --primary-hover: #3a56b7;
        --danger-color: #e74c3c;
        --light-gray: #f8f9fa;
        --border-color: #e0e0e0;
        --text-color: #495057;
    }

    /* Structure */
    .edit-news-card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.25rem 1.5rem;
        background-color: var(--primary-color);
        color: white;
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

    .back-link {
        color: white;
        font-size: 0.9rem;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: opacity 0.3s;
    }

    .back-link:hover {
        opacity: 0.8;
        color: white;
    }

    .card-body {
        padding: 1.75rem;
        background-color: white;
    }

    /* Formulaire */
    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.75rem;
        font-weight: 500;
        color: var(--text-color);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .required {
        color: var(--danger-color);
    }

    .form-input,
    .form-textarea {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background-color: white;
    }

    .form-input:focus,
    .form-textarea:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.2);
        outline: none;
    }

    .form-textarea {
        min-height: 200px;
        resize: vertical;
        line-height: 1.6;
    }

    /* Upload de fichier */
    .file-upload-wrapper {
        margin-top: 0.5rem;
    }

    .file-upload-input {
        opacity: 0;
        position: absolute;
        width: 0.1px;
        height: 0.1px;
    }

    .file-upload-label {
        display: block;
        padding: 1.5rem;
        border: 2px dashed var(--border-color);
        border-radius: 6px;
        background-color: var(--light-gray);
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .file-upload-label:hover {
        border-color: var(--primary-color);
        background-color: rgba(78, 115, 223, 0.05);
    }

    .upload-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.75rem;
    }

    .upload-icon {
        font-size: 1.75rem;
        color: var(--primary-color);
    }

    .upload-text {
        font-size: 0.95rem;
        color: var(--text-color);
        font-weight: 500;
    }

    .file-info {
        font-size: 0.8rem;
        color: #6c757d;
    }

    /* Photo actuelle */
    .current-photo {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .current-photo img {
        max-width: 100%;
        max-height: 200px;
        border-radius: 6px;
        border: 1px solid var(--border-color);
    }

    .photo-info {
        margin-top: 0.75rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .photo-info span {
        font-size: 0.9rem;
        color: var(--text-color);
    }

    .remove-photo {
        color: var(--danger-color);
        font-size: 0.85rem;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .remove-photo:hover {
        text-decoration: underline;
    }

    /* Boutons */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border-color);
    }

    .btn-update {
        background-color: var(--primary-color);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 6px;
        font-size: 0.95rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-update:hover {
        background-color: var(--primary-hover);
        transform: translateY(-1px);
    }

    .btn-cancel {
        background-color: white;
        color: var(--text-color);
        border: 1px solid var(--border-color);
        padding: 0.75rem 1.5rem;
        border-radius: 6px;
        font-size: 0.95rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-cancel:hover {
        background-color: var(--light-gray);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .card-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn-update,
        .btn-cancel {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<script>
// Afficher le nom du fichier sélectionné
document.getElementById('photo').addEventListener('change', function(e) {
    const fileName = e.target.files[0] ? e.target.files[0].name : 'Aucun fichier sélectionné';
    document.querySelector('.file-info').textContent = `Fichier sélectionné : ${fileName}`;
    
    // Feedback visuel
    const uploadLabel = document.querySelector('.file-upload-label');
    if (e.target.files.length > 0) {
        uploadLabel.style.borderColor = 'var(--primary-color)';
        uploadLabel.style.backgroundColor = 'rgba(78, 115, 223, 0.05)';
    } else {
        uploadLabel.style.borderColor = 'var(--border-color)';
        uploadLabel.style.backgroundColor = 'var(--light-gray)';
    }
});

// Suppression de la photo actuelle
document.querySelector('.remove-photo')?.addEventListener('click', function(e) {
    e.preventDefault();
    if (confirm('Voulez-vous vraiment supprimer cette photo ?')) {
        const newsId = this.getAttribute('data-id');
        // Ici vous devrez ajouter la logique pour supprimer la photo via AJAX
        console.log('Suppression de la photo pour l\'actualité ID:', newsId);
        // Après suppression, vous pouvez masquer la photo actuelle
        document.querySelector('.current-photo').style.display = 'none';
    }
});
</script>
@endsection