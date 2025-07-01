@extends('layouts.app')

@section('content')
    <style>
        .verify-box {
            background: white;
            padding: 2rem 2.5rem;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            max-width: 450px;
            margin: 3rem auto;
        }

        .verify-box h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #633C1C;
        }

        .verify-box label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: block;
        }

        .verify-box input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 1rem;
            border: 1.5px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
        }

        .verify-box button {
            width: 100%;
            background-color: #633C1C;
            color: white;
            border: none;
            padding: 12px;
            font-size: 1.1rem;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }

        .verify-box button:hover {
            background-color: #4a2b10;
        }

        .error div {
            background-color: #f8d7da;
            color: #842029;
            padding: 8px 12px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #f5c2c7;
        }

        .success {
            background-color: #d1e7dd;
            color: #0f5132;
            padding: 10px;
            border: 1px solid #badbcc;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
    </style>

    <div class="verify-box">
        <h2>Vérification par e-mail</h2>

        {{-- Message de succès --}}
        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Affichage des erreurs --}}
        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.verify.submit') }}" method="POST">
            @csrf

            {{-- Champ caché avec l'email depuis la session --}}
            <input type="hidden" name="email" value="{{ session('verification_email') }}">

            <label for="verification_code">Code de vérification</label>
            <input type="text" id="verification_code" name="verification_code" placeholder="Entrez le code reçu" maxlength="4" required>

            <button type="submit">Vérifier</button>
        </form>
    </div>
@endsection