@extends('layouts.app')

@section('content')
    <style>
        body {
            background-color: #D9C8C2; /* swan-wing */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-box {
            max-width: 450px;
            margin: 50px auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
            border: 1px solid #D9C8C2; /* shellstone */
        }

        .login-box h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #112250; /* royal-blue */
            font-weight: 700;
            font-size: 28px;
        }

        label {
            display: block;
            margin-top: 20px;
            margin-bottom: 8px;
            font-weight: 600;
            color: #3C507D; /* sapphire */
            font-size: 15px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            border: 1.5px solid #D9C8C2; /* shellstone */
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
            background-color: #fff;
        }

        input:focus {
            border-color: #3C507D; /* sapphire */
            outline: none;
            box-shadow: 0 0 0 3px rgba(60, 80, 125, 0.15); /* sapphire with opacity */
        }

        .error {
            background-color: #F5F0E9; /* swan-wing */
            color: #b30000;
            padding: 14px;
            border: 1px solid rgba(179, 0, 0, 0.2);
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 15px;
        }

        .error div {
            margin: 5px 0;
        }

        button[type="submit"] {
            width: 100%;
            background-color: #3C507D; /* sapphire */
            color: #F5F0E9; /* swan-wing */
            padding: 16px;
            margin-top: 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }

        button[type="submit"]:hover {
            background-color: #112250; /* royal-blue */
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #3C507D; /* sapphire */
            font-weight: 500;
        }

        .login-link a {
            color: #3C507D; /* sapphire */
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .login-link a:hover {
            color: #112250; /* royal-blue */
            text-decoration: underline;
        }
    </style>

    <div class="login-box w-100">
        <h2>Créer un compte</h2>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}">
            @csrf

            <label for="name">Nom complet</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus>

            <label for="email">Adresse e-mail</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required>

            <label for="password">Mot de passe</label>
            <input type="password" name="password" id="password" required>

            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required>

            <button type="submit">S'inscrire</button>
        </form>

        <div class="login-link">
            Déjà un compte ? <a href="{{ route('user.login') }}">Se connecter</a>
        </div>
    </div>
@endsection