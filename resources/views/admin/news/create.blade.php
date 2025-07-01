@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card news-form-card">
        <div class="card-header">
            <h5 class="card-title"><i class="fas fa-newspaper"></i> Ajouter une Actualité</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="news-form">
                @csrf
                
                <div class="form-group">
                    <label for="title" class="form-label">
                        <i class="fas fa-heading"></i> Titre <span class="required">*</span>
                    </label>
                    <input type="text" class="form-input" id="title" name="title" required 
                           placeholder="Entrez le titre de l'actualité">
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">
                        <i class="fas fa-align-left"></i> Description <span class="required">*</span>
                    </label>
                    <textarea class="form-textarea" id="description" name="description" rows="5" required
                              placeholder="Rédigez le contenu de l'actualité"></textarea>
                </div>

                <div class="form-group">
                    <label for="photo" class="form-label">
                        <i class="fas fa-image"></i> Photo <span class="required">*</span>
                    </label>
                    <div class="file-upload-box">
                        <input type="file" id="photo" name="photo" required class="file-input" accept="image/*">
                        <label for="photo" class="upload-label">
                            <div class="upload-content">
                                <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                <span class="upload-text">Glissez-déposez votre image ou cliquez pour parcourir</span>
                                <span class="file-info">Formats acceptés: JPG, PNG (Max: 2MB)</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="form-footer">
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-save"></i> Publier l'actualité
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Variables */
    :root {
        --primary-color: #4e73df;
        --primary-dark: #3a56b7;
        --light-gray: #f8f9fa;
        --border-color: #e0e0e0;
        --text-color: #495057;
        --error-color: #e74c3c;
    }

    /* Structure */
    .news-form-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .card-header {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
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
        padding: 1.75rem;
        background-color: white;
    }

    /* Formulaire */
    .form-group {
        margin-bottom: 1.5rem;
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
        min-height: 150px;
        resize: vertical;
        line-height: 1.5;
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
        padding: 2.5rem;
        border: 2px dashed var(--border-color);
        border-radius: 6px;
        background-color: var(--light-gray);
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .upload-label:hover {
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
        font-size: 2rem;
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
        margin-top: 0.5rem;
    }

    /* Bouton */
    .form-footer {
        display: flex;
        justify-content: flex-end;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border-color);
    }

    .submit-btn {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
        border: none;
        padding: 0.875rem 2rem;
        border-radius: 6px;
        font-size: 0.95rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        box-shadow: 0 2px 10px rgba(78, 115, 223, 0.3);
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(78, 115, 223, 0.4);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .card-body {
            padding: 1.25rem;
        }
        
        .upload-label {
            padding: 1.5rem;
        }
        
        .submit-btn {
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
    const uploadLabel = document.querySelector('.upload-label');
    if (e.target.files.length > 0) {
        uploadLabel.classList.add('has-file');
        uploadLabel.style.borderColor = 'var(--primary-color)';
        uploadLabel.style.background = 'rgba(78, 115, 223, 0.05)';
    } else {
        uploadLabel.classList.remove('has-file');
        uploadLabel.style.borderColor = 'var(--border-color)';
        uploadLabel.style.background = 'var(--light-gray)';
    }
});

// Validation avant soumission
document.querySelector('.news-form').addEventListener('submit', function(e) {
    const fileInput = document.getElementById('photo');
    if (fileInput.files.length === 0) {
        e.preventDefault();
        alert('Veuillez sélectionner une photo');
        fileInput.focus();
    }
});
</script>
@endsection