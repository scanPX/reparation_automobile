<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\AvisModl;

class Avis extends Component
{

    public $name;
    public $email;
    public $numero_tel;
    public $message;

    protected $rules = [
        'name' => 'required',
        'email' => 'required',
        'numero_tel' => 'required',
        'message' => 'required',
    ];

    public function submitForm()
    {
        $validatedData = $this->validate();

        // Store the form data in the MongoDB collection
        $vosAvis = new AvisModl();
        $vosAvis->nom = $validatedData['name'];
        $vosAvis->prenom = $validatedData['email'];
        $vosAvis->num_tel = $validatedData['numero_tel'];
        $vosAvis->date = $validatedData['message'];
        $vosAvis->save();

        // Reset the form fields
        $this->reset();

        // Redirect or perform any additional actions after saving the data
    }
    
    public function render()
    {

        return view('livewire.avis');
    }

}
