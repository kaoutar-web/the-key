<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = ['name', 'email','phone','address', 'subject', 'message', 'terms'];

    // Mutateur pour convertir 'terms' en booléen
    public function setTermsAttribute($value)
    {
        $this->attributes['terms'] = $value === 'on';
    }
}