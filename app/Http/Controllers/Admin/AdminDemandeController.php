<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Demande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
//use App\Mail\DemandeResponseMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Agent;
use App\Models\User;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;







class AdminDemandeController extends Controller
{
    public function index()
    {
    $demandes = Demande::all();
    return view('admin.demandes.index', compact('demandes'));
    }

    public function create()
    {
        return view('devenir-agent');
    }

    public function show(Demande $demande)
    {
        return view('admin.demandes.show', compact('demande'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:demandes',
            'telephone' => 'required|string|max:20',
            'bio' => 'required|string',
            'cin' => 'required|string|max:255|unique:demandes',
            'photo' => 'required|image|max:2048',
            'image_cin' => 'required|image|max:2048',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Stockage des fichiers
        $photoPath = $request->file('photo')->store('photos', 'public');
        $cinPath = $request->file('image_cin')->store('cins', 'public');

        $demande = Demande::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
            'telephone' => $validated['telephone'],
            'bio' => $validated['bio'],
            'cin' => $validated['cin'],
            'photo' => $photoPath,
            'image_cin' => $cinPath,
            'password' => Hash::make($validated['password']),
            'statut' => 'en_attente'
        ]);

        return redirect()->route('devenir.agent')
                         ->with('success', 'Votre demande a été soumise avec succès. Vous recevrez une réponse par email.');
    }

    public function approve(Demande $demande)
    {
        $demande->update(['statut' => 'approuve']);

        return redirect()->route('admin.agents.create.old', ['demande_id' => $demande->id])
                         ->with('success', 'La demande a été approuvée avec succès. Vous pouvez maintenant créer l\'agent.');

    }


   public function create_old(Request $request)
   {
       $demande = Demande::findOrFail($request->query('demande_id'));


        return view('admin.agents.create_old', [
            'demande_id' => $demande->id,
            'name' => $demande->nom . ' ' . $demande->prenom,
            'email' => $demande->email,
            'telephone' => $demande->telephone,
            'bio' => $demande->bio,
            'password' => '',
            'photo' => $demande->photo,
            'cin' => $demande->cin,
        ]);
   }




    public function storeNew(Request $request) {
        $demande = Demande::findOrFail($request->demande_id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'required|string|max:20',
            'bio' => 'required|string',
            'password' => 'nullable|string|min:8',
            'photo' => 'nullable|image|max:2048',
            'cin' => 'required|string|max:255',
        ]);

        // Préparer les données pour l'agent
        $agentData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'bio' => $validated['bio'],
            'cin' => $validated['cin'],
        ];

        if ($request->hasFile('photo')) {
            $agentData['photo'] = $request->file('photo')->store('image_agent', 'public');
        } else {
            // Garde la photo de la demande si pas de nouvelle photo uploadée
            $agentData['photo'] = $demande->photo;
        }

        $agent = Agent::create($agentData);

        // Générer le token QR code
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

        // Préparer les données utilisateur (doit venir AVANT la création utilisateur)
        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => 'agent',
            'agent_id' => $agent->id,
            'qr_code' => $qrCodeToken,
            'qr_code_image' => $qrCodeImagePath,
        ];

        if (!empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        } else {
            // Attention : ici on prend le password de $demande, qui doit être hashé ou non ?
            $userData['password'] = $demande->password;
        }

        // Créer l'utilisateur lié à l'agent (assure-toi que la relation user() existe dans Agent)
        $user = $agent->user()->create($userData);

        // Préparer le contenu email avec affichage inline du QR code
        $emailContent = "
        <h3>Bienvenue {$agent->name}</h3>
        <p>Voici votre QR Code unique :</p>

    ";

        // Envoi mail
        Mail::send([], [], function ($mail) use ($agent, $emailContent, $qrCodeImagePath) {
            $mail->to($agent->email)
                ->subject('Confirmation de création de votre compte avec QR Code')
                ->html($emailContent)  // <-- ici, on utilise html() au lieu de setBody()
                ->attach(storage_path('app/public/' . $qrCodeImagePath), [
                    'as' => 'qr_code.png',
                    'mime' => 'image/png',
                    'content_id' => 'qr_code_image'  // correspond à cid:qr_code_image dans le HTML
                ]);
        });


        return redirect()->route('admin.agents.index')
            ->with('success', 'L\'agent a été créé avec succès.');
    }



    /**
     * Reject the specified demande.
     *
     * @param  \App\Models\Demande  $demande
     * @return \Illuminate\Http\Response
     */
    public function reject(Demande $demande)
    {
        $demande->update(['statut' => 'rejete']);

        // Ici vous pouvez envoyer un email d'information

        return redirect()->route('admin.demandes.index')
                         ->with('success', 'La demande a été rejetée avec succès.');
    }

    public function respond(Request $request, Demande $demande)
    {
    $request->validate([
        'response' => 'required|string'
    ]);

    // Envoi direct sans stockage en base
    Mail::to($demande->email)
        ->send(new DemandeResponseMail($demande, $request->response));

    return redirect()->route('admin.demandes.index')
        ->with('success', 'Réponse envoyée avec succès');
    }
}
