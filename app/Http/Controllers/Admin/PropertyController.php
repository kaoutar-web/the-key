<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Agent; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    /**
     * Afficher la liste des propriétés
     */
    public function index()
    {
        $properties = Property::all();
        return view('admin.properties.index', compact('properties'));
    }

    /**
     * Afficher le formulaire de création d'une propriété
     */
    public function create()
{
    $agents = Agent::all(); // Récupère tous les agents
    return view('properties.create', compact('agents'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'bedrooms' => 'required|integer|min:1',
        'price' => 'required|numeric|min:0',
        'location' => 'required|string|max:255',
        'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        'interior_photos' => 'nullable|array',
        'interior_photos.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        'type' => 'required|in:À vendre,À louer',
        'lat' => 'nullable|numeric',
        'lng' => 'nullable|numeric',
        'agent_id' => 'required',
    ]);

    // Gestion des fichiers
    $photoPath = $request->file('photo')->store('image_houses', 'public');
    
    $interiorPaths = [];
    if ($request->hasFile('interior_photos')) {
        foreach ($request->file('interior_photos') as $file) {
            $interiorPaths[] = $file->store('image_property/image_interior', 'public');
        }
    }

    // Création avec TOUS les champs (correction clé ici)
    $propertyData = $validated;
    $propertyData['photo'] = $photoPath;
    $propertyData['interior_photos'] = !empty($interiorPaths) ? json_encode($interiorPaths) : null;
    
   return dd($propertyData); // Pour déboguer et vérifier les données avant la création


}

    /**
     * Afficher les détails d'une propriété
     */
    public function show(Property $property)
    {
        return view('admin.properties.show', compact('property'));
    }

    /**
     * Afficher le formulaire d'édition d'une propriété
     */
  public function edit(Property $property)
{
    $agents = Agent::all();
    return view('admin.properties.edit', compact('property', 'agents'));
}


    /**
     * Mettre à jour une propriété
     */
    public function update(Request $request, Property $property)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'bedrooms' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'interior_photos' => 'nullable|array',
            'interior_photos.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'type' => 'required|in:À vendre,À louer',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'agent_id' => 'required|exists:agents,id'

        ]);

        // Gérer la photo principale
        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($property->photo) {
                Storage::disk('public')->delete($property->photo);
            }
            $validated['photo'] = $request->file('photo')->store('image_property/image_interior', 'public');
        }

        // Gérer les photos intérieures
        if ($request->hasFile('interior_photos')) {
            // Supprimer les anciennes photos si elles existent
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

        return redirect()->route('admin.properties.index')->with('success', 'Propriété mise à jour avec succès');
    }

    /**
     * Supprimer une propriété
     */
    public function destroy(Property $property)
    {
        // Supprimer la photo principale si elle existe
        if ($property->photo) {
            Storage::disk('public')->delete($property->photo);
        }

        // Supprimer les photos intérieures si elles existent
        if ($property->interior_photos) {
            $photos = json_decode($property->interior_photos, true);
            foreach ($photos as $photo) {
                Storage::disk('public')->delete($photo);
            }
        }

        $property->delete();

        return redirect()->route('admin.properties.index')->with('success', 'Propriété supprimée avec succès');
    }
}
