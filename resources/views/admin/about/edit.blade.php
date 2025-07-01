@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h1>Éditer la page "À propos"</h1>
    
    <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-3">
            <label for="title" class="form-label">Titre</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $about->title) }}">
        </div>
        
        <div class="mb-3">
            <label for="content" class="form-label">Contenu principal</label>
            <textarea class="form-control" id="content" name="content" rows="5">{{ old('content', $about->content) }}</textarea>
        </div>
        
        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            <input type="file" class="form-control" id="image" name="image">
            @if($about->image)
                <img src="{{ asset('storage/'.$about->image) }}" alt="Image actuelle" class="img-thumbnail mt-2" style="max-width: 300px;">
            @endif
        </div>
        
        <div class="mb-3">
            <label for="mission" class="form-label">Mission</label>
            <textarea class="form-control" id="mission" name="mission" rows="3">{{ old('mission', $about->mission) }}</textarea>
        </div>
        
        <div class="mb-3">
            <label for="vision" class="form-label">Vision</label>
            <textarea class="form-control" id="vision" name="vision" rows="3">{{ old('vision', $about->vision) }}</textarea>
        </div>
        
        <div class="mb-3">
            <label for="values" class="form-label">Valeurs</label>
            <textarea class="form-control" id="values" name="values" rows="3">{{ old('values', $about->values) }}</textarea>
        </div>
        
        <div class="mb-3">
            <label for="quote" class="form-label">Citation</label>
            <input type="text" class="form-control" id="quote" name="quote" value="{{ old('quote', $about->quote) }}">
        </div>
        
        <div class="mb-3">
            <label for="signature" class="form-label">Signature</label>
            <input type="text" class="form-control" id="signature" name="signature" value="{{ old('signature', $about->signature) }}">
        </div>
        
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
</div>
@endsection