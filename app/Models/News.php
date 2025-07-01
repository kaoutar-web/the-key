<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    // Les champs autorisés à être remplis via des requêtes massives
    protected $fillable = ['title', 'description', 'photo'];
}