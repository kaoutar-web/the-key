<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        // Récupérer toutes les actualités depuis la base de données
        $news = News::all();

        // Passer les données à la vue
        return view('news', compact('news'));
    }
}