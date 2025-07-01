<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\House;
use App\Models\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HouseController extends Controller
{
    /**
     * Afficher la liste des maisons
     */
    public function index()
    {
        $houses = House::with('agent')->get();
        return view('admin.houses.index', compact('houses'));
    }

    /**
     * Afficher le formulaire de création d'une maison
     */
    public function create()
    {
        $agents = Agent::all();
        return view('admin.houses.create', compact('agents'));
    }

    /**
     * Enregistrer une nouvelle maison
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'agent_id' => 'required|exists:agents,id',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('houses', 'public');
        }

        House::create($validated);

        return redirect()->route('admin.houses.index')->with('success', 'Maison ajoutée avec succès');
    }

    /**
     * Afficher les détails d'une maison
     */
    public function show(House $house)
    {
        return view('admin.houses.show', compact('house'));
    }

    /**
     * Afficher le formulaire d'édition d'une maison
     */
   public function edit(House $house)
{
    $agents = Agent::all();
    return view('admin.houses.edit', compact('house', 'agents'));
}

    /**
     * Mettre à jour une maison
     */
    public function update(Request $request, House $house)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'agent_id' => 'required|exists:agents,id',
        ]);

        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($house->photo) {
                Storage::disk('public')->delete($house->photo);
            }
            $validated['photo'] = $request->file('photo')->store('houses', 'public');
        }

        $house->update($validated);

        return redirect()->route('admin.houses.index')->with('success', 'Maison mise à jour avec succès');
    }

    /**
     * Supprimer une maison
     */
    public function destroy(House $house)
    {
        // Supprimer la photo si elle existe
        if ($house->photo) {
            Storage::disk('public')->delete($house->photo);
        }

        $house->delete();

        return redirect()->route('admin.houses.index')->with('success', 'Maison supprimée avec succès');
    }
}