<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class QrLoginController extends Controller
{
    // Affiche la page de scan QR
    public function showScanner()
    {
        return view('auth.login-qr');
    }

    // Traite la connexion via QR code
    public function loginWithQr(Request $request)
    {
        $request->validate([
            'qr_token' => 'required|string',
        ]);

        $qrToken = $request->input('qr_token');

        // Trouver utilisateur avec ce token QR (ici on suppose que qr_code est stocké dans la table users)
        $user = User::where('qr_code', $qrToken)->first();

        if (!$user) {
            return redirect()->route('login.qr')->withErrors(['qr_token' => 'QR Code invalide ou utilisateur non trouvé']);
        }

        // Authentifier l'utilisateur
        Auth::login($user);

        return redirect()->intended('/agent/dashboard'); // ou la route de ton dashboard
    }
}
