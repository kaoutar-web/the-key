<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminNewsController extends Controller
{
    /**
     * Afficher la liste des actualités
     */
    public function index()
    {
        $news = News::all();
        return view('admin.news.index', compact('news'));
    }

    /**
     * Afficher le formulaire de création d'une actualité
     */
    public function create()
    {
        return view('admin.news.create');
    }

    /**
     * Enregistrer une nouvelle actualité
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('news', 'public');
        }

        News::create($validated);

        return redirect()->route('admin.news.index')->with('success', 'Actualité ajoutée avec succès');
    }

    /**
     * Afficher les détails d'une actualité
     */
    public function show(News $news)
    {
        return view('admin.news.show', compact('news'));
    }

    /**
     * Afficher le formulaire d'édition d'une actualité
     */
    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    /**
     * Mettre à jour une actualité
     */
    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($news->photo) {
                Storage::disk('public')->delete($news->photo);
            }
            $validated['photo'] = $request->file('photo')->store('news', 'public');
        }

        $news->update($validated);

        return redirect()->route('admin.news.index')->with('success', 'Actualité mise à jour avec succès');
    }

    /**
     * Supprimer une actualité
     */
    public function destroy(News $news)
    {
        // Supprimer la photo si elle existe
        if ($news->photo) {
            Storage::disk('public')->delete($news->photo);
        }

        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'Actualité supprimée avec succès');
    }
}