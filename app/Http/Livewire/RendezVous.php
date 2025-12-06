<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\rendez_vous;

class RendezVous extends Component
{
    public $nom;
    public $prenom;
    public $num_tel;
    public $date;
    public $marque;
    public $model;
    public $service;

    protected $rules = [
        'nom' => 'required',
        'prenom' => 'required',
        'num_tel' => 'required',
        'date' => 'required',
        'marque' => 'required',
        'model' => 'required',
        'service' => 'required',
    ];

    public function submitForm()
    {
        $validatedData = $this->validate();

        // Store the form data in the MongoDB collection
        $rendezVous = new rendez_vous();
        $rendezVous->nom = $validatedData['nom'];
        $rendezVous->prenom = $validatedData['prenom'];
        $rendezVous->num_tel = $validatedData['num_tel'];
        $rendezVous->date = $validatedData['date'];
        $rendezVous->marque = $validatedData['marque'];
        $rendezVous->model = $validatedData['model'];
        $rendezVous->service = $validatedData['service'];
        $rendezVous->save();

        // Reset the form fields
        $this->reset();

        // Redirect or perform any additional actions after saving the data
    }
    
    public function render()
    {
        return view('livewire.rendez-vous');
    }
}
