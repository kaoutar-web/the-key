<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

use App\Models\Property;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;
use Illuminate\Support\Facades\Storage;

class AgentAgentController extends Controller
{

    // Tableau de bord de l'agent

    public function dashboard()
    {
        $user = Auth::user();
        $agent = $user->agent;

        if (!$agent) {
            return redirect()->back()->withErrors(['error' => 'Agent non trouvé.']);
        }

        // Exemple : compter notifications par mois sur l'année en cours
        $notificationsParMois = \DB::table('agent_notification')
            ->selectRaw('MONTH(created_at) as mois, COUNT(*) as total')
            ->where('agent_id', $agent->id)
            ->whereYear('created_at', date('Y'))
            ->groupBy('mois')
            ->orderBy('mois')
            ->pluck('total', 'mois')
            ->toArray();

        // Pour que chaque mois soit présent, même sans notifications (0)
        $labels = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'];
        $data = [];
        for ($i = 1; $i <= 12; $i++) {
            $data[] = $notificationsParMois[$i] ?? 0;
        }

        return view('agent.dashboard', compact('user', 'data', 'labels'));
    }



    // Maisons de l'agent
    public function mesMaisons()
    {
        $properties = Property::where('agent_id', Auth::id())->get();
        return view('agent.mes-maisons', compact('properties'));
    }


    public function createMaison()
    {
        return view('agent.create-maison');
    }

    public function storeMaison(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'bedrooms' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'type_contrat' => 'required|in:À vendre,À louer',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'interior_photos.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'type_bien' => 'required',
        ]);

        // Ajouter l'ID de l'agent connecté
        $validated['agent_id'] = Auth::id();
//        $validated['agent_id'] = Auth::user()->agent->id;

        // Gérer la photo principale
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('image_house/image', 'public');
        }

        // Gérer les photos intérieures
        if ($request->hasFile('interior_photos')) {
            $interiorPhotos = [];
            foreach ($request->file('interior_photos') as $file) {
                $interiorPhotos[] = $file->store('image_house/image', 'public');
            }
            $validated['interior_photos'] = json_encode($interiorPhotos);
        }

        // Créer la maison
        Property::create($validated);

        return redirect()->route('agent.maisons')->with('success', 'Maison ajoutée avec succès.');
//        return dd($validated);
    }

public function editMaison(Property $property)
{
    

    return view('agent.edit-maison', compact('property'));
}

public function updateMaison(Request $request, Property $property)
{
    // Vérifier que l'agent est bien le propriétaire
    if ($property->agent_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'bedrooms' => 'required|integer|min:0',
        'price' => 'required|numeric|min:0',
        'location' => 'required|string|max:255',
        'type_contrat' => 'required|in:À vendre,À louer',
        'lat' => 'nullable|numeric',
        'lng' => 'nullable|numeric',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'interior_photos.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'type_bien' => 'required',
    ]);

    // Gestion de la photo principale
    if ($request->hasFile('photo')) {
        // Supprimer l'ancienne photo
        if ($property->photo) {
            Storage::disk('public')->delete($property->photo);
        }
        $validated['photo'] = $request->file('photo')->store('image_house/image', 'public');
    }

    // Gestion des photos intérieures
    if ($request->hasFile('interior_photos')) {
        // Supprimer les anciennes photos
        if ($property->interior_photos) {
            $oldPhotos = json_decode($property->interior_photos, true);
            foreach ($oldPhotos as $photo) {
                Storage::disk('public')->delete($photo);
            }
        }

        $interiorPhotos = [];
        foreach ($request->file('interior_photos') as $file) {
            $interiorPhotos[] = $file->store('image_house/image', 'public');
        }
        $validated['interior_photos'] = json_encode($interiorPhotos);
    }

    $property->update($validated);

    return redirect()->route('agent.maisons')->with('success', 'Maison mise à jour avec succès.');
}

    // Notifications
    public function notifications()
    {
        $user = Auth::user();
        $agent = $user->agent;

        if (!$agent) {
            return redirect()->back()->withErrors(['error' => 'Agent non trouvé pour cet utilisateur.']);
        }

        $notifications = Notification::where('agent_id', $agent->id)
            ->with('user', 'property')
            ->latest()
            ->get();
        return view('agent.notifications', compact('notifications'));
//        return dd($notifications);
    }

    public function showNotification($id)
    {
        // Récupérer la notification
        $notification = Notification::find($id);

        if (!$notification) {
            return redirect()->route('agent.notifications')->withErrors(['error' => 'Notification non trouvée.']);
        }

        // Récupérer l'utilisateur lié manuellement
        $user = User::find($notification->user_id);

        // Récupérer la propriété liée manuellement
        $property = Property::find($notification->property_id);

        // Passer tout à la vue
        return view('agent.notification_details', compact('notification', 'user', 'property'));
    }

    // Profil de l'agent
    public function profile()
    {
        $user = Auth::user()->with('agent');
        return view('agent.profile', compact('user'));
    }

    // Supprimer une maison
    public function supprimerMaison(Property $property)
    {
        if ($property->agent_id === Auth::id()) {
            $property->delete();
            return back()->with('success', 'Maison supprimée');
        }
        abort(403);
    }

    // Supprimer une notification
    public function supprimerNotification($id)
    {
        $notif = Notification::findOrFail($id);
        if ($notif->user_id === Auth::id()) {
            $notif->delete();
            return back()->with('success', 'Notification supprimée');
        }
        abort(403);
    }


    public function toggleDisponible(Request $request, $id)
    {
        $request->validate([
            'disponible' => 'required|boolean',
        ]);

        $property = Property::findOrFail($id);

        // Vérifie que l'utilisateur est bien le propriétaire
        if ($property->agent_id !== Auth::id()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $property->disponible = $request->disponible;
        $property->save();

        return response()->json(['message' => 'Statut mis à jour']);
    }


}
