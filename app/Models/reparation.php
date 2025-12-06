<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class reparation extends Model
{
    use HasFactory;
    protected $table = 'reparation';

    protected $fillable = [
        'descriptionProblem',
        'date_demand',
        'date_debuit',
        'date_fin',
        'cout_service',
        'cout_piece',
    ];
}
