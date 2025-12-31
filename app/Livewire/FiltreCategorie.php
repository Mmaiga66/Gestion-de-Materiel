<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Type;
use App\Models\Categorie;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FiltreCategorie extends Component
{

    public $types = [];
    public $categories = [];
    public $selectedType = null;
    public $selectedCategorie = null;
    public $utilsateur;


    
    // public function mount()
    // {
    //     $utilsateur = Auth::User();
    //     compact('utilsateur');


    
    //     // Charger tous les types au chargement
    //     $this->types = Type::all();
    // }

    public function updatedSelectedType($typeId)
    {
        // Charger les catégories correspondant au type sélectionné
        $this->categories = Categorie::where('type_id', $typeId)->get();
        // Réinitialiser la catégorie sélectionnée
        $this->selectedCategorie = null;
    }

    public function render()
    {
        $utilsateur = Auth::User();
        return view('partials.Ajouter', compact('utilsateur'));
    }




    // public $type_id;
    // public $showForm = false;
    // public $categories = [];
    // public $utilsateur;

    // public function mount($id = null)
    // {
    //     $utilsateur = User::all();
    //     // $this->utilsateur = User::find(1);

    //     // if (! $this->utilsateur) {
    //     //     $this->utilsateur = (object) ['name' => 'Utilisateur inconnu'];
    //     // }
    //     //   if ($id) {
    //     //     $this->type_id = Type::find($id)?->id;
    //     //     if ($this->type_id) {
    //     //         // Charge les catégories liées au type
    //     //         $this->categories = Categorie::where('type_id', $this->type_id)->get();
    //     //     }
    //     // }
    //     //         $type_id = Type::findOrfail($id);
    //     // $utilsateur = User::find(1);
    //     compact('utilsateur');
    // }

    // public function updatedTypeId()
    // {
    //     $this->categories = Categorie::where('type_id', $this->type_id)->get();
    // }

    // public function continuer()
    // {
    //     $this->showForm = true;
    // }

    // public function render()
    // {
    //     // $utilsateur = User::find(1);
    //     return view('partials.Ajouter', [
    //         'type' => Type::all(),
    //     ]);
    // }


    // public function render()
    // {
    //     return view('livewire.filtre-categorie');
    // }
}
