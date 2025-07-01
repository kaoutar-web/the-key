<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationCodeMail;
use Illuminate\Support\Facades\Auth;



class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register.register');
    }

    public function showVerificationForm()
    {
        return view('auth.register.registerVerify'); // La vue pour saisir le code de vérification
    }


    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $code = rand(1000, 9999);

        // Stocke les infos utilisateur temporairement dans la session
        session([
            'register_data' => [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'], // Non hashé pour le moment
                'code' => $code
            ]
        ]);

        // Envoie du mail
        Mail::to($validated['email'])->send(new VerificationCodeMail((object) $validated, $code));

        return redirect()->route('register.verify')->with('success', 'Un code vous a été envoyé par e-mail.');
    }
    public function verifyCode(Request $request)
    {
        $request->validate([
            'verification_code' => 'required|string|size:4',
        ]);

        $data = session('register_data');

        if (!$data) {
            return redirect()->route('register.form')->withErrors([
                'email' => 'Session expirée. Veuillez vous réinscrire.',
            ]);
        }

        if ($data['code'] != $request->verification_code) {
            return redirect()->route('register.verify')->withErrors([
                'verification_code' => 'Code de vérification incorrect.',
            ]);
        }
        $qrCodeToken = bin2hex(random_bytes(16));

        // Générer le QR code avec Builder
        $result = Builder::create()
            ->writer(new PngWriter())
            ->data($qrCodeToken)
            ->size(300)
            ->build();

        $qrCodeImageName = $qrCodeToken . '.png';
        $qrCodeImagePath = 'qrcodes/' . $qrCodeImageName;

        // Sauvegarder le QR code dans storage/app/public/qrcodes
        $result->saveToFile(storage_path('app/public/' . $qrCodeImagePath));
        // Crée l'utilisateur
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'user',
            'qr_code' => $qrCodeToken,
            'qr_code_image' => $qrCodeImagePath,
        ]);

        $emailContent = "
        <h3>Bienvenue {$user->name}</h3>
        <p>Voici votre QR Code unique :</p>

    ";

        // Envoi mail
        Mail::send([], [], function ($mail) use ($data, $emailContent, $qrCodeImagePath) {
            $mail->to($data['email'])
                ->subject('Confirmation de création de votre compte avec QR Code')
                ->html($emailContent)  // <-- ici, on utilise html() au lieu de setBody()
                ->attach(storage_path('app/public/' . $qrCodeImagePath), [
                    'as' => 'qr_code.png',
                    'mime' => 'image/png',
                    'content_id' => 'qr_code_image'  // correspond à cid:qr_code_image dans le HTML
                ]);
        });

        Auth::login($user);

        $request->session()->forget('register_data');

        return redirect()->route('home')->with('success', 'Votre compte a été vérifié et créé avec succès.');
    }



}
