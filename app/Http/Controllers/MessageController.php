<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class MessageController extends Controller
{

    public function index()
    {
        $messages = Message::orderBy('confirmed', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.contact.index', compact('messages'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'phone' => 'nullable|string|max:20',
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
        ]);

        $message = new Message();
        if (Auth::check()) {
            $message->id_user = Auth::id();
            $message->type_user = Auth::user()->role ?? null; // facultatif selon ta logique
            $message->nom = Auth::user()->name ?? $request->name; // Utilise le nom de l'utilisateur connecté ou le nom du formulaire
            $message->email = Auth::user()->email ?? $request->email; // Utilise l'email de l'utilisateur connecté ou celui du formulaire
        } else {
            $message->nom = $request->name;
            $message->email = $request->email;
        }

        $message->telephone = $request->phone;
        $message->message = $request->message;
        $message->confirmed = 0;
        $message->save();


        $emailContent = "
        <h3>Nouveau message de contact</h3>
        <p><strong>Nom:</strong> {$message->nom}</p>
        <p><strong>Email:</strong> {$message->email}</p>
        <p><strong>Téléphone:</strong> {$message->telephone}</p>
        <p><strong>Message:</strong><br>{$message->message}</p>
    ";

        // Adresse de destination (à adapter selon ton besoin)
        $destinataire = 'mouadharimech1@gmail.com'; // ou $agent->email si tu l'as

        // Envoi du mail
        Mail::send([], [], function ($mail) use ($destinataire, $emailContent) {
            $mail->to($destinataire)
                ->subject('Nouvelle demande de contact')
                ->html($emailContent);
        });


        return back()->with('success', 'Votre message a bien été envoyé.');
    }


    public function marquerLu(Request $request, $id)
    {
        $message = Message::findOrFail($id);
        $message->confirmed = $request->lu;
        $message->save();

        return response()->json(['message' => 'Statut mis à jour.']);
    }

    public function repondre(Request $request)
    {
        $request->validate([
            'message_id' => 'required|exists:messages,id',
            'reponse' => 'required|string',
        ]);

        $message = Message::findOrFail($request->message_id);

        $destinataire = $message->email ?? ($message->user->email ?? null);

        if (!$destinataire) {
            return redirect()->back()->with('error', 'Adresse email introuvable pour ce message.');
        }

        $emailContent = "
        <p>Bonjour " . ($message->nom ?? $message->user->name ?? '') . ",</p>
        <p>Vous avez reçu une réponse à votre message :</p>
        <blockquote>" . nl2br(e($request->reponse)) . "</blockquote>
        <p>Cordialement,<br>L'équipe d'administration</p>
    ";

        Mail::send([], [], function ($mail) use ($destinataire, $emailContent) {
            $mail->to($destinataire)
                ->subject('Réponse à votre message')
                ->html($emailContent);
        });
        $message->confirmed = 1;
        $message->save();

        return redirect()->back()->with('success', 'Réponse envoyée par email avec succès.');
    }








}
