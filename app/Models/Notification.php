<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{

    use HasFactory ;

    protected $table = 'agent_notification';
    protected $fillable = ['user_id', 'agent_id', 'content', 'phone', 'property_id'];
    // Relation vers l'utilisateur qui a envoyé la notification
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relation vers la propriété liée à la notification
    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }
}
