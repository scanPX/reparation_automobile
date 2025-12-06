<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class technicien extends Model
{
    use HasFactory;
    protected $table = 'technicien';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'password',
        'diplome',
        'annee_expair',
    ];
}
