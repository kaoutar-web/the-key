@extends('layouts.app')

@section('content')
<style>
    /* Style pour l'image de fond */
    .bg-agents {
        background-image: url("{{ asset('image/agents.png') }}");
        background-size: cover;
        background-position: center;
        height: 900px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-align: center;
        margin-bottom: 40px;
    }

    /* Effet de zoom au survol */
    .card-img-top {
        transition: transform 0.3s ease-in-out;
    }

    .card-img-top:hover {
        transform: scale(1.1);
    }

    /* Style pour les images des maisons */
    .house-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 10px 10px 0 0;
    }
    .house-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 10px 10px 0 0;
    transition: transform 0.3s ease-in-out; /* Animation fluide */
}

.house-image:hover {
    transform: scale(1.05); /* Zoom de 5% */
}
</style>

<!-- Section avec l'image de fond et la description -->
<div class="bg-agents">
    <div class="container">
        <!-- Contenu de la section -->
    </div>
</div>

<!-- Section Agents -->
<div class="container my-5">
    <h1 class="fw-bold text-center" style="color: #633C1C;">AGENTS</h1>
    <div class="row">
        @foreach($agents as $agent)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-lg border-0">
                <!-- Photo de l'agent -->
                <img src="{{ asset('storage/'.$agent->photo) }}" class="card-img-top" alt="{{ $agent->name }}" style="height: 300px; object-fit: cover; border-radius: 15px 15px 0 0;">
                
                <div class="card-body text-center" style="background-color:rgb(255, 255, 255); color: #FFFFFF;">
                    <h5 class="card-title" style="color: #E5C6A6;">{{ $agent->name }}</h5>
                    <p class="card-text" style="color:rgb(1, 1, 1);">📞 {{ $agent->phone }}</p>
                    <p class="card-text" style="color:rgb(1, 1, 1);">{{ $agent->bio }}</p>
                    <a href="mailto:{{ $agent->email }}" class="btn btn-dark">✉️ Contact</a>
                </div>

                <!-- Maisons gérées par l'agent -->
                <div class="card-footer" style="background-color: #E5C6A6;">
                    <h6 class="fw-bold text-center" style="color: #633C1C;">Maisons gérées</h6>
                    
                    <div class="row g-4">
                        @foreach($agent->houses as $house)
                        <div class="col-md-6">
                            <div class="card h-100">
                                <!-- Image de la maison -->
                                <img src="{{ asset('storage/'.$house->photo) }}" class="house-image" alt="{{ $house->title }}">
                                <div class="card-body">
                                    <h5 class="card-title" style="color: #633C1C;">{{ $house->title }}</h5>
                                    <p class="card-text" style="color: #000000;">{{ $house->description }}</p>
                                    
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection