<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AvisModl extends Model
{
    use HasFactory;
    protected $table = 'avis';
    protected $fillable = [
        'name',
        'numero_tel',
        'email',
        'message',
    ];
}
