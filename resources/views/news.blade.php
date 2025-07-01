@extends('layouts.app')

@section('content')
<style>
    /* Style pour l'image de fond */
    .bg-news {
        background-image: url("{{ asset('image/news.jpeg') }}");
        background-size: cover;
        background-position: center;
        height: 600px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-align: center;
        margin-bottom: 40px;
        position: relative;
    }

    /* Overlay semi-transparent */
    .bg-news::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 1;
    }

    /* Contenu centré */
    .bg-news .container {
        position: relative;
        z-index: 2;
    }

    /* Style pour les images des actualités */
    .news-image {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 10px 10px 0 0;
        transition: transform 0.3s ease-in-out;
    }

    /* Effet de zoom au survol */
    .card:hover .news-image {
        transform: scale(1.1);
    }

    /* Conteneur pour les images */
    .image-container {
        overflow: hidden;
        border-radius: 10px 10px 0 0;
    }

    /* Style pour le titre des cartes */
    .card-title {
        color: #633C1C;
        background-color: #E5C6A6;
        padding: 10px;
        border-radius: 5px;
    }
</style>

<!-- Section avec l'image de fond et la description -->
<div class="bg-news">
    <div class="container">
        <h1 class="fw-bold display-4">Découvrez les dernières actualités</h1>
        <p class="lead fs-4">Restez informé des dernières nouvelles et tendances dans l'immobilier avec notre équipe d'experts.</p>
    </div>
</div>

<!-- Section des actualités -->
<div class="container my-5">
    <h1 class="fw-bold" style="color: #633C1C; font-size: 3rem;"></h1>
    <br><br><br>
    <div class="row">
        @foreach( $news as $new)
        <div class="col-md-4 mb-4">
            <div class="card h-100 d-flex flex-column overflow-hidden shadow-lg">
                <!-- Conteneur pour l'image -->
                <div class="image-container">
                    <img src="{{ asset('storage/' . $new->photo) }}" class="news-image" alt="{{ $new->title }}">
                </div>
                <!-- Corps de la carte -->
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $new->title }}</h5>
                    <p class="card-text flex-grow-1" style="color: #000000;">{{ $new->description }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection