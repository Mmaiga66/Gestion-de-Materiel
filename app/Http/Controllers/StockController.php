<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Materiel;
use App\Models\Type;
use App\Models\Stock;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 

class StockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stock=Stock::all();
        $utilsateur = Auth::User(); 
        return view('partials.Stock', compact('utilsateur' , 'stock'));
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $utilsateur = Auth::User();
        $cat=Categorie::all();
        $mat=Materiel::all();
        $type =Type::all();
        return view('partials.Ajout_stock', compact('mat','type', 'cat','utilsateur'));
        //
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
    {
        // Validation
        $request->validate([
            'Date'          => 'required|date',
            'type_id'       => 'required|exists:types,id',
            'categorie_id'  => 'required|exists:categories,id',
            'materiel_id'   => 'required|exists:materiels,id',
            'quantite'      => 'required|integer|min:1',
            'prix_unitaire' => 'required|integer|min:1',
        ]);

        // Calcul du montant total
        $montant = $request->quantite * $request->prix_unitaire;

        // 🔹 Ajout du stock
        $stock = Stock::create([
            'Date'          => $request->Date,
            'type_id'       => $request->type_id,
            'categorie_id'  => $request->categorie_id,
            'materiel_id'   => $request->materiel_id,
            'quantite'      => $request->quantite,
            'prix_unitaire' => $request->prix_unitaire,
            'montant_total' => $montant,
        ]);

        // 🔹 Ajout du mouvement de stock (ENTRÉE)
        StockMovement::create([
            'Date'        => now()->toDateString(),
            'materiel_id' => $request->materiel_id,
            'type'        => 'entree',
            'quantite'    => $request->quantite,
            'motif'       => 'Ajout de stock via formulaire',
        ]);

        return redirect()
            ->route('stock_index')
            ->with('Status', 'Stock ajouté avec succès');
    }


    /**
     * Display the specified resource.
     */
    public function show(Stock $stock)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Stock $stock)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Stock $stock)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Stock $stock, $id)
    {
        
    
        $stock = Stock::findOrFail($id);
        $materiel_id = $stock->materiel_id;

        StockMovement::create([
            'Date'        => now()->toDateString(),
            'materiel_id' => $materiel_id,
            'type' => 'sortie',
            'quantite' => $stock->quantite,
            'motif' => 'Suppression ligne stock'
        ]);

        $stock->delete();

        return back()->with('status','Stock supprimé et historisé.');
    
        //
    }
}
