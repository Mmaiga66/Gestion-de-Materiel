<?php

namespace App\Http\Controllers;

use App\Models\Type;
use App\Models\Materiel;
use App\Models\Categorie;
use App\Enum\StateMateriel;
use App\Enum\statesMateriel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use GrahamCampbell\ResultType\Success;
use Illuminate\Validation\Rules\Exists;
use Symfony\Contracts\Service\Attribute\Required;

class MaterielController extends Controller
{
    // afficher la liste
    public function index()
    {
        $select = Categorie::with('type');
        $utilsateur = Auth::User();
        $materiels = Materiel::with('categorie')->get();
        // $materiels = Materiel::with('types')->get();
        $materiels = Materiel::paginate(10);
        return view('partials.Materiel', compact('materiels', 'utilsateur', 'select'));
    }



   

    public function getCategoriesByType($typeId)
{
   
    $categories = Categorie::where('id_type', $typeId)->get();

    
    return response()->json($categories);
}

    public function create()
    {
        $type = Type::all();
        $cat = Categorie::all();
        $utilsateur = Auth::User();
        $mat = StateMateriel::cases();
        $etat = StatesMateriel::cases();
        return view('partials.Ajouter', compact('cat', 'mat', 'utilsateur', 'etat','type'));
    }

    // ajouter

    public function store(Request $request)
    {

        $message = [
            'Num_serie.required' => 'Num_serie deja enregistré.',
        ];
        $validated = $request->validate([
            'Type_id' => 'required|exists:types,id',
            'Marque' => 'required|string|max:255',
            'Model' => 'required|string|max:255',
            'Num_serie' => 'required|string|max:255|unique:materiels,Num_serie',
            'Date_acquisition' => 'required|date',
            'Etats' => 'required|string',
            'Status' => 'nullable|string',
            'id_categorie' => 'required|exists:categories,id',
        ], $message);

        Materiel::create($validated); // 

        return redirect()->route('partials.Materiel')
            ->with('Status', 'Matériel ajouté avec succès');
    }


    public function show(Request $request, $id)
    {
        // Si c'est une requête AJAX/JSON -> on renvoie du JSON (utile pour fetch)
        if ($request->ajax() || $request->wantsJson()) {

            // Si on demande explicitement les catégories d'un type (parametre type_id)
            if ($request->has('type_id')) {
                $typeId = $request->query('type_id');
                $categories = Categorie::where('id_type', $typeId)->get();
                return response()->json($categories);
            }

            // Sinon, renvoyer le materiel en JSON (optionnel)
            $materiel = Materiel::with(['categorie', 'type'])->findOrFail($id);
            return response()->json($materiel);
        }

        // Comportement normal : afficher la page d'édition du matériel
        $utilsateur = Auth::user();
        $mat = StateMateriel::cases();
        $Materiel = Materiel::with(['categorie', 'type'])->findOrFail($id);
        $cat = Categorie::all();
        $type = Type::all();

        return view('partials.edit_mat', compact('Materiel', 'cat', 'mat', 'utilsateur', 'type'));
    }

    

    // Modifier Materiel
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'Type_id' => 'required',
            'Marque' => 'required',
            'Model' => 'required',
            'Num_serie' => 'required',
            'Date_acquisition' => 'required',
            'Etats' => 'required',
            'Status' => 'nullable',
            'id_categorie' => 'nullable|exists:categories,id',
        ]);
        // dd($request->all()),
        $Materiel = Materiel::findOrFail($id);
        $Materiel->update($request->all());
        return redirect('/materiel')->with('Status', 'Modifier avce succes');
    }

    // Supprimer
    public function destroy(Materiel $Materiel, $id)
    {
        $Materiel = Materiel::findOrFail($id);
        if ($Materiel->affectations()->count() > 0) {
            return redirect()->back()->with('error', 'Impossible de supprimer : Ce matériel est affecté à un utilisateur.');
        }
        $Materiel->delete();
        return redirect('/materiel')->with('Status', 'Supprimer avec succes');
    }
}
