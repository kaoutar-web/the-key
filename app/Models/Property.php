<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;


    protected $fillable = [
        'title',
        'description',
        'bedrooms',
        'price',
        'location',
        'photo',
        'type_contrat',
        'lat',
        'lng',
        'interior_photos',
        'agent_id',
        'disponible',
        'type_bien',
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }



}
