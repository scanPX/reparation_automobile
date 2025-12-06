<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Cookie;
use App\Models\emails;
class Footer extends Component
{
    public $email;

    protected $rules = [
        'email' => 'required|email',
    ];

    public function submitForm()
    {
        $validatedData = $this->validate();

        // Store the form data in the MongoDB database using the Emails model
        Emails::create($validatedData);

        // Reset the form field
        $this->reset('email');
    }
    
    public function render()
    {
        return view('livewire.footer');
    }

    public function setCookie()
    {
        $value = 'reparation_automobile';
        $minutes = 1440; 
        Cookie::queue('MOTORA', $valeur, $minutes);
    }
}
