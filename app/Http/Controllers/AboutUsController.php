<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    /**
     * Affiche la page "À propos".
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $about = About::first();
        return view('about-us', compact('about'));
    }
}