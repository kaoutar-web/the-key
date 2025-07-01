<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class House extends Model
{
    use HasFactory;

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title', 'photo', 'agent_id',
    ];

    /**
     * Obtenir l'agent associé à cette maison.
     */
    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}
