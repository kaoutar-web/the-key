<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\Favorite;

class PropertyController extends Controller
{

    private function checkAdmin()
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            abort(403, 'Accès non autorisé');
        }
    }

public function index(Request $request)
{
    // Commencez avec tous les biens disponibles
    $query = Property::query()->where('disponible', 1);

    // Appliquez les filtres seulement si un paramètre est présent
    if ($request->has('type_contrat') && $request->type_contrat != '') {
        $query->where('type_contrat', $request->type_contrat);
    }

    if ($request->has('location') && $request->location != '') {
        $query->where('location', 'like', '%' . $request->location . '%');
    }

    if ($request->has('type_bien') && $request->type_bien != '') {
        $query->where('type_bien', $request->type_bien);
    }

    if ($request->has('q') && $request->q != '') {
        $query->where(function ($subQuery) use ($request) {
            $subQuery->where('title', 'like', '%' . $request->q . '%')
                ->orWhere('description', 'like', '%' . $request->q . '%')
                ->orWhere('location', 'like', '%' . $request->q . '%');
        });
    }

    $properties = $query->latest()->paginate(9);
    $propertyTypes = Property::select('type_bien')->where('disponible', 1)->distinct()->pluck('type_bien');

    $favoritedIds = auth()->check()
        ? auth()->user()->favorites->pluck('property_id')->toArray()
        : [];

    return view('properties.index', compact('properties', 'propertyTypes', 'favoritedIds'));
}

    public function show($id)
    {
        // Récupérer la propriété
        $property = Property::findOrFail($id);

        // Récupérer l'agent lié via agent_id de la propriété

        $user = User::find($property->agent_id);

        $agent = Agent::find($user->agent_id); // ou Agent::where('id', $user->agent_id)->first();

        // Passer les deux à la vue
        return view('properties.show', compact('property', 'agent'));
//        return dd($property, $agent);
//        return dd($user);
    }

    
    public function scopeSearchByKeywords($query, $keywords)
    {
        if (empty($keywords)) {
            return $query;
        }

        $keywordArray = explode(' ', $keywords);

        return $query->where(function($q) use ($keywordArray) {
            foreach ($keywordArray as $keyword) {
                $keyword = trim($keyword);
                if (!empty($keyword)) {
                    $q->orWhere('title', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('description', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('location', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('type_contrat', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('property_type', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('keywords', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('price', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('bedrooms', 'LIKE', '%' . $keyword . '%');


                }
            }
        });
    }


    public function adminIndex()
    {
        $this->checkAdmin();
        $properties = Property::latest()->paginate(10);
        return view('admin.properties.index', compact('properties'));
    }

    /**
     * Affiche le formulaire de création (admin)
     */
    public function create()
    {
        $this->checkAdmin();
        $agents = Agent::all();
        return view('admin.properties.create', compact('agents'));
    }

    /**
     * Enregistre une nouvelle propriété (admin)
     */
    public function store(Request $request)
    {
        $this->checkAdmin();

        // Validation modifiée pour correspondre au formulaire
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'bedrooms' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'interior_photos' => 'nullable|array',
            'interior_photos.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'type_contrat' => 'required|in:À vendre,À louer',
            'type_bien' => 'required|string',
            'disponible' => 'required|boolean',
            'agent_id' => 'required|exists:agents,id',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
        ]);

        // Traitement de la photo principale (nouvelle méthode)
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('image_house/image', 'public');
        }

        // Traitement des photos intérieures (nouvelle méthode)
        if ($request->hasFile('interior_photos')) {
            $interiorPaths = [];
            foreach ($request->file('interior_photos') as $file) {
                $interiorPaths[] = $file->store('image_house/image', 'public');
            }
            $validated['interior_photos'] = json_encode($interiorPaths);
        }

        // Création de la propriété
        Property::create($validated);

        return redirect()->route('admin.properties.index')
            ->with('success', 'Propriété créée avec succès');
    }

    /**
     * Affiche le formulaire d'édition (admin)
     */
    public function edit(Property $property)
    {
        $this->checkAdmin();
        $agents = Agent::all();
        return view('admin.properties.edit', compact('property', 'agents'));
    }

    /**
     * Met à jour une propriété (admin)
     */
    public function update(Request $request, Property $property)
    {
        $this->checkAdmin();

        // Validation adaptée au formulaire
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'bedrooms' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'interior_photos' => 'nullable|array',
            'interior_photos.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'type_contrat' => 'required|in:À vendre,À louer',
            'type_bien' => 'required|string',
            'disponible' => 'required|boolean',
            'agent_id' => 'required|exists:agents,id',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'remove_photo' => 'nullable|boolean'
        ]);

        // Gestion de la photo principale (nouvelle méthode)
        if ($request->has('remove_photo')) {
            Storage::disk('public')->delete($property->photo);
            $validated['photo'] = null;
        } elseif ($request->hasFile('photo')) {
            Storage::disk('public')->delete($property->photo);
            $validated['photo'] = $request->file('photo')->store('image_house/image', 'public');
        }

        // Gestion des photos intérieures (nouvelle méthode)
        if ($request->hasFile('interior_photos')) {
            // Supprimer les anciennes photos
            if ($property->interior_photos) {
                $oldPhotos = json_decode($property->interior_photos, true);
                foreach ($oldPhotos as $photo) {
                    Storage::disk('public')->delete($photo);
                }
            }

            // Ajouter les nouvelles
            $interiorPaths = [];
            foreach ($request->file('interior_photos') as $file) {
                $interiorPaths[] = $file->store('image_house/image', 'public');
            }
            $validated['interior_photos'] = json_encode($interiorPaths);
        }

        $property->update($validated);

        return redirect()->route('admin.properties.index')
            ->with('success', 'Propriété mise à jour avec succès');
    }

    /**
     * Supprime une propriété (admin)
     */
    public function destroy(Property $property)
    {
        $this->checkAdmin();

        // Suppression des photos
        Storage::disk('public')->delete($property->photo);

        if ($property->interior_photos) {
            $photos = json_decode($property->interior_photos, true);
            foreach ($photos as $photo) {
                Storage::disk('public')->delete($photo);
            }
        }

        $property->delete();

        return redirect()->route('admin.properties.index')
            ->with('success', 'Propriété supprimée avec succès');
    }

    // =============================================
    // MÉTHODES UTILITAIRES PRIVÉES
    // =============================================

    /**
     * Validation des données de propriété
     */
    private function validatePropertyData(Request $request, bool $requirePhoto)
    {
        $photoRule = $requirePhoto ? 'required|image|mimes:jpeg,png,jpg,gif|max:2048' : 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048';

        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'bedrooms' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'photo' => $photoRule,
            'interior_photos' => 'nullable|array',
            'interior_photos.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'type' => 'required|in:À vendre,À louer',
            'type_bien' => 'required|string',
            'disponible' => 'required|boolean',
            'agent_id' => 'required|exists:agents,id',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
        ]);
    }
    }
