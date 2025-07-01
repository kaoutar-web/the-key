<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
{
    $propertyTypes = Property::select('type_bien')
                            ->where('disponible', 1)
                            ->distinct()
                            ->pluck('type_bien');
    
    $properties = Property::where('disponible', 1)
                         ->latest()
                         ->take(6)
                         ->get();
    
    return view('home', compact('propertyTypes', 'properties'));
}

    public function search(Request $request)
    {
        $query = Property::query();

        // Filtrage par localisation
        if ($request->filled('location')) {
            $query->where('location', 'LIKE', '%' . $request->location . '%');
        }

        // Filtrage par type de propriété
        if ($request->filled('property_type')) {
            $query->where('property_type', $request->property_type);
        }

        // Filtrage par type de transaction
        if ($request->filled('transaction_type')) {
            $transactionType = $request->transaction_type === 'buy' ? 'À vendre' : 'À louer';
            $query->where('type', $transactionType);
        }

        // NOUVELLE LOGIQUE: Recherche étendue par mots-clés
        if ($request->filled('keywords')) {
            $keywords = explode(' ', $request->keywords);

            foreach ($keywords as $keyword) {
                $keyword = trim($keyword);
                if (!empty($keyword)) {
                    $query->where(function($q) use ($keyword) {
                        $q->where('title', 'LIKE', '%' . $keyword . '%')
                            ->orWhere('description', 'LIKE', '%' . $keyword . '%')
                            ->orWhere('location', 'LIKE', '%' . $keyword . '%')
                            ->orWhere('type', 'LIKE', '%' . $keyword . '%')
                            ->orWhere('keywords', 'LIKE', '%' . $keyword . '%')
                            // Recherche dans les données numériques converties en texte
                            ->orWhere('price', 'LIKE', '%' . $keyword . '%')
                            ->orWhere('bedrooms', 'LIKE', '%' . $keyword . '%')
                            ->orWhere('bathrooms', 'LIKE', '%' . $keyword . '%')
                            ->orWhere('surface_area', 'LIKE', '%' . $keyword . '%')
                            // Recherche dans les relations (agent)
                            ->orWhereHas('agent', function($agentQuery) use ($keyword) {
                                $agentQuery->where('name', 'LIKE', '%' . $keyword . '%')
                                    ->orWhere('bio', 'LIKE', '%' . $keyword . '%');
                            });
                    });
                }
            }
        }

        $properties = $query->paginate(12);
        $propertyTypes = Property::select('type_bien')->distinct()->pluck('type_bien');

        return view('properties.search-results', compact('properties', 'request','propertyTypes'));
    }
}
