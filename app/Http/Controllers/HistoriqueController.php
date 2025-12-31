<?php

namespace App\Http\Controllers;

use App\Models\Historique;
use App\Models\Historique_retour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoriqueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $utilsateur = Auth::User();
        $historique = Historique::with('materiel', 'employer', 'demande')
                             ->orderBy('created_at', 'desc') // optionnel
                             ->paginate(10);
                             
        return view('partials.Historique', compact('utilsateur', 'historique'));
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $utilsateur = Auth::User();
        
        $historique = Historique_retour::with(['affectation.materiel', 'affectation.employer'])->paginate(10); 
        return view('partials.Historique_retour', compact('historique', 'utilsateur'));
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function Supp($id)
    {
       $hist = Historique_retour::findOrFail($id);

       

        $hist->delete();

        return redirect()->route('historiques_retour.index')
                         ->with('Status', 'Entrée d\'historique supprimée.');
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $historiques = Historique::findOrFail($id);
        
        $historiques->delete();
        return redirect()->route('partial.historique')->with('Status', 'Historique Supprimer avec succés');
        //

        //
    }
}
