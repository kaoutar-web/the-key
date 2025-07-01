<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'messages';

    protected $fillable = [
        'id_user',
        'type_user',
        'nom',
        'email',
        'telephone',
        'message',
        'confirmed',
    ];

    /**
     * Relation avec l'utilisateur (si applicable)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
