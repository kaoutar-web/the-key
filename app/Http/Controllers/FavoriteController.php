<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    /**
     * Display the user's favorite properties.
     */
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route("user.login")->with("error", "Vous devez être connecté pour voir vos favoris.");
        }

        // Eager load the property details along with favorites
        $favorites = Favorite::where("user_id", $user->id)->with("property")->get();

        // Fetch suggestions (e.g., latest properties, excluding favorites)
        $favoritePropertyIds = $favorites->pluck("property_id")->toArray();
        $suggestions = Property::whereNotIn("id", $favoritePropertyIds)
            ->latest()
            ->take(4) // Get 4 suggestions
            ->get();

        return view("favorites.index", compact("favorites", "suggestions"));
    }

    /**
     * Add a property to the user's favorites.
     */
    public function add(Request $request, $propertyId)
    {
              $user = Auth::user();
        if (!$user) {
            return redirect()->route("user.login")->with("error", "Vous devez être connecté pour voir vos favoris.");
        }

        $property = Property::find($propertyId);
        if (!$property) {
            return response()->json(["error" => "Propriété non trouvée"], 404);
        }

        // Check if already favorited
        $existingFavorite = Favorite::where("user_id", $user->id)
            ->where("property_id", $propertyId)
            ->first();

        if ($existingFavorite) {
            return response()->json(["message" => "Déjà en favoris"], 200);
        }

        // Create new favorite
        Favorite::create([
            "user_id" => $user->id,
            "property_id" => $propertyId,
        ]);

        if ($request->expectsJson()) {
            return response()->json(["message" => "Ajouté aux favoris!"], 200);
        } else {
            return back()->with("success", "Ajouté aux favoris!");
        }
    }

    /**
     * Remove a property from the user's favorites.
     */
    public function remove(Request $request, $propertyId)
    {

        $user = Auth::user();
        if (!$user) {
            return redirect()->route("user.login")->with("error", "Vous devez être connecté pour voir vos favoris.");
        }
        $favorite = Favorite::where("user_id", $user->id)
            ->where("property_id", $propertyId)
            ->first();

        if ($favorite) {
            $favorite->delete();
            if ($request->expectsJson()) {
                return response()->json(["message" => "Retiré des favoris."], 200);
            } else {
                return back()->with("success", "Retiré des favoris.");
            }
        } else {
            if ($request->expectsJson()) {
                return response()->json(["error" => "Favori non trouvé."], 404);
            } else {
                return back()->with("error", "Favori non trouvé.");
            }
        }
    }

    /**
     * Toggle a property in the user's favorites (for AJAX calls).
     */
    public function toggle(Request $request, $propertyId)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route("user.login")->with("error", "Vous devez être connecté pour voir vos favoris.");
        }
        $favorite = Favorite::where("user_id", $user->id)
            ->where("property_id", $propertyId)
            ->first();

        if ($favorite) {
            // Remove from favorites
            $favorite->delete();
            return response()->json(["status" => "removed"]);
        } else {
            // Add to favorites
            Property::findOrFail($propertyId); // Ensure property exists
            Favorite::create([
                "user_id" => $user->id,
                "property_id" => $propertyId,
            ]);
            return response()->json(["status" => "added"]);
        }
    }

}
