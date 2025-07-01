<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\Property;
use App\Models\Agent;

class NotificationController extends Controller
{
    public function store(Request $request)
    {
        // Vérification de l'authentification
        if (!Auth::check()) {
            return redirect('/user/login');
        }

        // Validation des données du formulaire
        $validated = $request->validate([
            'agent_id' => 'required|exists:agents,id',
            'content' => 'required|string|max:1000',
            'phone' => 'required|string|max:20',
            'property_id' => 'required|exists:properties,id',
        ]);

        // Récupération des modèles
        $user = Auth::user();
        $agent = Agent::findOrFail($validated['agent_id']);
        $property = Property::findOrFail($validated['property_id']);

        // Enregistrement de la notification
        Notification::create([
            'user_id' => $user->id,
            'agent_id' => $agent->id,
            'content' => $validated['content'],
            'phone' => $validated['phone'],
            'property_id' => $validated['property_id'],
        ]);

        // Création du contenu de l'email
        $emailContent = "
            <p>Bonjour {$agent->name},</p>

            <p>Vous avez reçu un nouveau message d'un utilisateur intéressé par la propriété suivante :</p>

            <ul>
                <li><strong>Propriété :</strong> {$property->title}</li>
                <li><strong>Nom de l'utilisateur :</strong> {$user->name}</li>
                <li><strong>Téléphone :</strong> {$validated['phone']}</li>
            </ul>

            <p><strong>Message :</strong><br>
            {$validated['content']}</p>

            <p>Cordialement,<br>L'équipe de la plateforme</p>
        ";

        // Envoi de l'e-mail
        Mail::send([], [], function ($message) use ($agent, $emailContent) {
            $message->to($agent->email)
                ->subject('Nouvelle demande de contact pour votre propriété')
                ->html($emailContent);
        });

        return back()->with('success', 'Message envoyé à l\'agent avec succès et email envoyé.');
    }





}
