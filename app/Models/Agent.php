<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use HasFactory;

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array
     */
   protected $fillable = ['name', 'email', 'phone', 'cin', 'photo', 'bio'];


    /**
     * Obtenir les maisons associées à cet agent.
     */


   public function user()
{
    return $this->hasOne(User::class, 'agent_id');
}

public function houses()
{
    return $this->hasMany(House::class);
}

public function properties()
{
    return $this->hasMany(Property::class);
}





//     public function properties()
// {
//     // return $this->hasMany(Property::class);
// }
}
