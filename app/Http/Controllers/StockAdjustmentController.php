<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materiel;
use App\Models\Stock;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth; 

class StockAdjustmentController extends Controller
{
    public function create($materiel_id)
    {
         $utilsateur = Auth::User(); 
        $materiel = Materiel::with('stock')->findOrFail($materiel_id);
        return view('partials.Ajuster', compact('materiel','utilsateur'));
    }

    public function store(Request $request)
{
    $request->validate([
        'materiel_id' => 'required|exists:materiels,id',
        'type' => 'required|in:ajustement_plus,ajustement_moins',
        'quantite' => 'required|integer|min:1',
        'motif' => 'nullable|string',
        'Date' => 'required|date', // << corrigé (date en minuscule)
    ]);

    // Récupère ou crée le stock
    $stock = Stock::firstOrCreate(['materiel_id' => $request->materiel_id]);

    // -------- AJOUT ----------
    if ($request->type === 'ajustement_plus') {
        $stock->quantite = $stock->quantite + $request->quantite;
    } 
    
    // -------- DIMINUTION ----------
    else {
        if ($stock->quantite < $request->quantite) {
            return back()->withErrors([
                'quantite' => 'Stock insuffisant pour diminuer.'
            ]);
        }

        $stock->quantite = $stock->quantite - $request->quantite;
    }

    // Mettre à jour prix & montant total
    if ($request->filled('prix_unitaire')) {
        $stock->prix_unitaire = $request->prix_unitaire;
    }

    $stock->montant_total = $stock->quantite * ($stock->prix_unitaire ?? 0);
    $stock->save();

    // Enregistrer mouvement
    StockMovement::create([
        'materiel_id' => $request->materiel_id,
        'type' => $request->type,
        'quantite' => $request->quantite,
        'motif' => $request->motif ?? 'Ajustement',
        'Date' => $request->Date, // vraie date
    ]);

    return redirect()->route('stock_index')->with('status', 'Ajustement appliqué.');
}

}
