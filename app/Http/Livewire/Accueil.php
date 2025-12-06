<?php

namespace App\Http\Livewire;

use Livewire\Component;

// modles :
use App\Models\AvisModl;
use App\Models\technicien;
use App\Models\client;
use App\Models\reparation;

use Illuminate\Support\Facades\Cookie;
// date fonction :
use Carbon\Carbon;

class Accueil extends Component
{
    public function render()
    {
        // Avis ------------
        // Get a random avis using SQL id field
        $this->randomDocument = AvisModl::inRandomOrder()->first();

        return view('livewire.accueil');
    }

    public function mount()
    {
        $this->exper = Carbon::now()->year - 2006;

        // cookies
        $value = 'reparation_automobile'; 
        $minutes = 1440; 
        Cookie::queue('MOTORA', $value, $minutes);
    }



}
