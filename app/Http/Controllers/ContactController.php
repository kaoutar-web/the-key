<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Http\Controllers\Controller; // Importez la classe Controller
class ContactController extends Controller
{


    public function index()
{
    // Affiche la vue contact.blade.php
    return view('contact');
}

public function store(Request $request)
{
    // Validation des données
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:255',
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
        'terms' => 'nullable|string',
    ]);

    // Créer un nouvel enregistrement
    Contact::create($validatedData);

    // Rediriger avec un message de succès
    return redirect()->back()->with('success', 'Votre message a été envoyé avec succès !');
}

}