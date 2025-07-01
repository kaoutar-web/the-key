<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function edit()
    {
        $about = About::firstOrNew();
        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'mission' => 'nullable|string',
            'vision' => 'nullable|string',
            'values' => 'nullable|string',
            'quote' => 'nullable|string',
            'signature' => 'nullable|string'
        ]);

        $about = About::firstOrNew();
        
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($about->image) {
                Storage::delete($about->image);
            }
            $validated['image'] = $request->file('image')->store('image_houses/image', 'public');
        }

        $about->fill($validated);
        $about->save();

        return redirect()->route('admin.about.edit')
            ->with('success', 'Page "À propos" mise à jour avec succès');
    }
}