<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function showAdminLoginForm()
    {
        return view('auth.admin-login');
    }

    public function showUserLoginForm()
    {
        return view('auth.user-login');
    }

    public function userLogin(Request $request)
    {
        // Validation des données
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6'
        ]);

        $user = User::where('email', $credentials['email'])->first();

        // Étape 1 : Vérification utilisateur
        if (!$user) {
            Log::error("Connexion échouée - Email inconnu: ".$credentials['email']);
            return back()->withErrors(['email' => 'Compte non trouvé'])->withInput();
        }

        // Étape 2 : Vérification mot de passe
        if (!Hash::check($credentials['password'], $user->password)) {
            Log::error("Connexion échouée - Mot de passe incorrect pour: ".$user->email);
            return back()->withErrors(['password' => 'Mot de passe incorrect'])->withInput();
        }

        // Étape 3 : Vérification du rôle autorisé
        if (!in_array($user->role, ['user', 'agent'])) {
            Log::warning("Connexion refusée - Rôle non autorisé: ".$user->role);
            return back()->withErrors(['email' => 'Accès non autorisé'])->withInput();
        }

        // Étape 4 : Connexion
        Auth::loginUsingId($user->id, $request->filled('remember'));
        $request->session()->regenerate();

        Log::info("Connexion réussie - Rôle: {$user->role} - Email: {$user->email}");

        // Étape 5 : Redirection en fonction du rôle
        if ($user->role === 'agent') {

            return redirect()->intended('/agent/dashboard');
        }

        // Par défaut, rediriger l'utilisateur normal
        return redirect()->intended('/');
    }


    public function adminLogin(Request $request)
    {
        // Validation des données
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6'
        ]);

        // Méthode ultra-fiable en 4 étapes
        $user = User::where('email', $credentials['email'])->first();

        // Étape 1: Vérification de l'existence de l'utilisateur
        if (!$user) {
            Log::error("Tentative de connexion - Email inexistant: ".$credentials['email']);
            return back()->withErrors(['email' => 'Compte non trouvé'])->withInput();
        }

        // Étape 2: Vérification PROFONDE du mot de passe
        $passwordMatch = Hash::check($credentials['password'], $user->password);

        if (!$passwordMatch) {
            // Debug avancé
            Log::error("Échec authentification - Comparaison mot de passe", [
                'user_id' => $user->id,
                'input_pass' => $credentials['password'],
                'stored_hash' => $user->password,
                'match' => $passwordMatch,
                'hash_alg' => password_get_info($user->password)['algo'] ?? 'inconnu'
            ]);

            return back()
                ->withErrors(['password' => 'Vérifiez votre mot de passe'])
                ->withInput();
        }

        // Étape 3: Vérification des droits admin
        if (!$user->is_admin) {
            Log::error("Tentative accès admin sans droits: ".$user->email);
            return back()->withErrors(['email' => 'Permissions insuffisantes'])->withInput();
        }

        // Étape 4: Authentification MANUELLE garantie
        Auth::loginUsingId($user->id, $request->filled('remember'));
        $request->session()->regenerate();

        Log::info("Connexion ADMIN réussie: ".$user->email);
        return redirect()->intended('/admin/dashboard');
    }

    public function Logout(Request $request)
    {
        $user = Auth::user(); // récupère l'utilisateur avant déconnexion
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirection selon le rôle
        if ($user) {
            switch ($user->role) {
                case 'admin':
                    return redirect('/admin/login');
                case 'agent':
                    return redirect('/');
                case 'user':
                    return redirect('/user/login');
                default:
                    return redirect('/');
            }
        }

        return redirect('/');
    }

}
