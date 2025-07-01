@extends('layouts.app')

@section('content')
    <style>
        .qr-container {
            background: #F5F0E9; /* swan-wing */
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            max-width: 400px;
            margin: 3rem auto;
            text-align: center;
            border: 1px solid #D9C8C2; /* shellstone */
        }

        .qr-container h2 {
            margin-bottom: 1.5rem;
            color: #112250; /* royal-blue */
            font-weight: 700;
            font-size: 1.6rem;
        }

        #reader {
            width: 100%;
            margin: 0 auto;
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #D9C8C2; /* shellstone */
        }

        .error {
            background: #F5F0E9; /* swan-wing */
            color: #b30000;
            padding: 12px;
            margin-top: 1rem;
            border-radius: 6px;
            font-size: 0.95rem;
            border: 1px solid rgba(179, 0, 0, 0.2);
        }

        .back-btn {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 8px 16px;
            text-decoration: none;
            color: #3C507D; /* sapphire */
            font-weight: 600;
            transition: all 0.3s;
            border: 1px solid #3C507D; /* sapphire */
            border-radius: 6px;
            background: transparent;
        }

        .back-btn:hover {
            color: #F5F0E9; /* swan-wing */
            background-color: #3C507D; /* sapphire */
            text-decoration: none;
        }

        #qrForm {
            display: none; /* Hidden form for submission */
        }
        
      body {
            background-color: #D9C8C2; /* swan-wing */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

    </style>

    <div class="qr-container">
        <h2>Scanner votre QR Code</h2>

        <div id="reader"></div>

        <form id="qrForm" method="POST" action="{{ route('login.qr.submit') }}">
            @csrf
            <input type="hidden" name="qr_token" id="qr_token">
        </form>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <a href="{{ route('user.login') }}" class="back-btn">← Retour à la connexion classique</a>
    </div>

    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <script>
        function onScanSuccess(decodedText, decodedResult) {
            html5QrcodeScanner.clear();
            document.getElementById('qr_token').value = decodedText;
            document.getElementById('qrForm').submit();
        }

        function onScanFailure(error) {
            // Erreur silencieuse
        }

        const html5QrcodeScanner = new Html5QrcodeScanner(
            "reader",
            { fps: 10, qrbox: 250 }
        );

        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    </script>
@endsection