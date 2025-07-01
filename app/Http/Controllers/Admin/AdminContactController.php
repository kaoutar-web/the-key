<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class AdminContactController extends Controller
{
    /**
     * Afficher la liste des messages de contact
     */
    public function index()
    {
        $contacts = Contact::latest()->get();
        return view('admin.contact.index', compact('contacts'));
    }

    /**
     * Afficher un message de contact
     */
    public function show($id)
    {
        // Récupération du contact avec vérification d'existence
        $contact = Contact::findOrFail($id);
        
        // Vérification supplémentaire (optionnelle)
        if (!$contact) {
            abort(404, 'Contact introuvable');
        }
    
        return view('admin.contact.show', compact('contact'));
    }

    /**
     * Supprimer un message de contact
     */
   // Changez la méthode destroy pour être plus explicite
public function destroy($id)
{
    $contact = Contact::findOrFail($id);
    $contact->delete();
    
    return redirect()->route('admin.contacts.index')
           ->with('success', 'Message supprimé avec succès');
}

    /**
     * Mettre à jour les informations de contact du site
     */
    public function updateSiteContact(Request $request)
    {
        // Ici vous pouvez implémenter la logique pour mettre à jour
        // les informations de contact affichées sur le site
        // (adresse, téléphone, email, etc.)
        // Cela dépendra de comment vous stockez ces informations
        
        return redirect()->back()->with('success', 'Informations de contact mises à jour');
    }
}