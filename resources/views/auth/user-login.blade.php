@extends('layouts.app')

@section('content')
    <style>
        .login-box {
            background: #F5F0E9; /* swan-wing */
            padding: 2.5rem 3rem;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            width: 100vw;
            max-width: 500px;
            margin: 0 auto;
            margin-top: 3rem;
            border: 1px solid #D9C8C2; /* shellstone */
        }
        .login-box h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #112250; /* royal-blue */
            font-weight: 700;
        }
        .login-box label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #3C507D; /* sapphire */
        }
        .login-box input[type="email"],
        .login-box input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 1.2rem;
            border: 1.5px solid #D9C8C2; /* shellstone */
            border-radius: 6px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }
        .login-box input:focus {
            border-color: #3C507D; /* sapphire */
            outline: none;
            box-shadow: 0 0 0 2px rgba(60, 80, 125, 0.2); /* sapphire with opacity */
        }
        .login-box button {
            width: 100%;
            background-color: #3C507D; /* sapphire */
            color: #F5F0E9; /* swan-wing */
            border: none;
            padding: 14px;
            font-size: 1.1rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            margin-top: 0.5rem;
        }
        .login-box button:hover {
            background-color: #112250; /* royal-blue */
        }
        
      body {
            background-color: #D9C8C2; /* swan-wing */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .qr-login-btn {
            background-color: #E0C58F !important; /* quicksand */
            color: #112250 !important; /* royal-blue */
            margin-top: 1rem !important;
        }
        .qr-login-btn:hover {
            background-color: #d1b57d !important; /* darker quicksand */
        }
        .create-account {
            display: block;
            text-align: center;
            margin-top: 1.8rem;
            font-weight: 600;
            color: #3C507D; /* sapphire */
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .create-account:hover {
            color: #112250; /* royal-blue */
            text-decoration: underline;
        }
        .error div {
            padding: 12px 14px;
            border-radius: 6px;
            margin-bottom: 1.2rem;
            font-size: 0.95rem;
            background-color: #F5F0E9; /* swan-wing */
            color: #b30000;
            border: 1px solid rgba(179, 0, 0, 0.2);
        }
        .success {
            padding: 12px 14px;
            border-radius: 6px;
            margin-bottom: 1.2rem;
            background-color: #F5F0E9; /* swan-wing */
            color: #0f5132;
            border: 1px solid rgba(15, 81, 50, 0.2);
        }
    </style>

    <div class="login-box w-100">
        <h2>Connexion Utilisateur</h2>

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="error"><div>{{ session('error') }}</div></div>
        @endif

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('user.login.submit') }}">
            @csrf

            <label for="email">Adresse e-mail</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus>

            <label for="password">Mot de passe</label>
            <input type="password" name="password" id="password" required>

            <button type="submit">Se connecter</button>
        </form>
        
        <form method="GET" action="{{ route('login.qr') }}">
            <button type="submit" class="qr-login-btn">Se connecter avec QR code</button>
        </form>

        <a href="{{ route('register') }}" class="create-account">Créer un compte</a>
    </div>
@endsection