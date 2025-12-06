<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class rendez_vous extends Model
{
    use HasFactory;
    protected $table = 'rendez_vouses';

    protected $fillable = [
        'nom',
        'prenom',  
        'num_tel',
        'date',
        'marque',
        'model',
        'service',
    ];
}
