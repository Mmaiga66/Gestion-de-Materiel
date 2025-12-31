<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Affectation;
use App\Models\Employer;
use App\Models\Materiel;
use App\Models\Categorie;
use App\Models\Demande;
use App\Models\Type;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;



class AffectationController extends Controller
{
    /**
     * afficher la liste des affectations
     */
    public function index()
    {
       
        $utilsateur = Auth::User();
        $affectations = Affectation::with('materiel', 'user','demande')->get();
        $affectations = Affectation::paginate(10);
        return view('partials.Affectation', compact('affectations', 'utilsateur'));
      
    }

    


   public function getMaterielsByCategorie($id_categorie)
{
    
    $materiels = \App\Models\Materiel::where('id_categorie', $id_categorie)
                   ->select('id', 'Marque', 'Model')
                   ->get();

    return response()->json($materiels);
}


      public function getCategoriesByType($typeId)
{
    
    $categories = Categorie::where('id_type', $typeId)->get();

   

    return response()->json($categories);
}




 public function create_non_demande()
    {
        $dem = Demande::with('user')->get();
        $cat = Categorie::all();
        $utilsateur = Auth::User();
        $aff = User::role('employer')->get();
        $emp = Materiel::all();
        $type = Type::all();
        return view('partials.ajout_aff_non_demande', compact('aff', 'emp', 'utilsateur', 'cat','type','dem'));
       
        //
    }
    /**
     * vue create
     */
    public function create()
    {
        $dem = Demande::with('user')->get();
        $cat = Categorie::all();
        $utilsateur = Auth::User();
        $aff = Employer::all();
        $emp = Materiel::all();
        $type = Type::all();
        return view('partials.ajout_aff', compact('aff', 'emp', 'utilsateur', 'cat','type','dem'));
       
        //
    }

    /**
     * Ajouter
     */
    public function store(Request $request)
    {
        $request->validate([
            'Date'         => 'required|date',
            'id_employer'  => 'nullable|exists:users,id',
            'id_materiel'  => 'required|exists:materiels,id',
            'id_categorie' => 'nullable|exists:categories,id',
            'id_type'      => 'nullable|exists:types,id',
            'id_demande'   => 'nullable|exists:demandes,id',
        ]);

         $idEmployer = $request->id_employer;

    if (!$idEmployer && $request->id_demande) {
        $demande = Demande::with('user')->find($request->id_demande);

        if ($demande && $demande->user) {
            $idEmployer = $demande->user->id;
        }
    }

    if (!$idEmployer) {
        return back()->withErrors([
            'id_employer' => 'Aucun employeur trouvé (ni sélectionné, ni lié à la demande).'
        ]);
    }
        
        $materiel_id = $request->id_materiel;
        
        // Récupération du stock
        $stock = Stock::firstOrCreate(['materiel_id' => $materiel_id], [
        'Date' => now()->toDateString(),
        'quantite' => 0
        ]);
        
        if ($stock->quantite <= 0) {
            return back()->withErrors(['id_materiel' => 'Stock épuisé, affectation impossible.']);
        }
        
        //  Décrémentation du stock
        $stock->decrement('quantite', 1);
        
        // Historique affectation
        StockMovement::create([
            'Date'       => now()->toDateString(),
            'materiel_id' => $materiel_id,
            'type'        => 'affectation',
            'quantite'    => 1,
            'motif'       => 'Affectation matériel',
        ]);

        //  Enregistrement affectation
        Affectation::create([
        'Date'         => $request->Date,
        'id_employer'  => $idEmployer,
        'id_materiel'  => $request->id_materiel,
        'id_categorie' => $request->id_categorie,
        'id_type'      => $request->id_type,
        'id_demande'   => $request->id_demande,
    ]);

        return redirect()->route('partials.Affectation')
                         ->with('Status', 'Affectation réalisée avec succès');
    }


    /**
     * Display the specified resource.
     */
    public function show(Affectation $affectation, $id)
    {
       
        $utilsateur = Auth::User();
        $affectation = Affectation::with('user', 'materiel')->findOrFail($id);
        $aff = User::role('employer')->get();
        $emp = Materiel::all();
        return view('partials.edite_aff', compact('affectation', 'aff', 'emp', 'utilsateur'));
       
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {

        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // dd($request->all());
        $request->validate([
            'Date' => 'required',
            'id_employer' => 'nullable|exists:users,id',
            'id_materiel' => 'nullable|exists:materiels,id',
            'id_demande' => 'nullable|exists:demandes,id',
            
        ]);

        $affectation = Affectation::findOrFail($id);
        $affectation->update($request->all());
        return redirect('/affect')->with('Status', 'Modifier avec succes');

        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Affectation $affectation, $id)
    {
        $affectation = Affectation::findOrFail($id);
        $affectation->delete();
        return redirect('/affect')->with('Status','Supprimer avec succes');
        //
    }
}
