<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use App\Models\User;
use App\Models\Materiel;
use App\Models\Marque;
use App\Models\Models;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use function PHPUnit\Framework\returnSelf;

class DemandeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $demandes = Demande::with(['Marque', 'Models', 'materiel', 'user'])->get();
        $utilsateur = Auth::User();
        $demande = Demande::with('materiel', 'user')->get();
        $demande = Demande::paginate(10);
        return view('partials.Demande', compact('utilsateur', 'utilsateur', 'demandes'));
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $marque = Marque::all();
        $models = Models::all();
        $utilsateur = Auth::User();
        $emp = User::all();
        $mat = Materiel::whereHas('stock', function($query) {
        $query->where('quantite', '>', 0);
            })->get();
        return view('partials.dem_emp', compact('emp', 'mat', 'utilsateur' , 'models', 'marque'));
        //
    }

    /**
     * Faire une demande
     */
    public function store(Request $request)
    {
        
        $data = $request->validate([
            'motif' => 'required',
            'description' => 'nullable',
            'Date' => 'required',
            'id_marque' => 'nullable|exists:Marque,id',
            'id_model' => 'nullable|exists:Models,id',
            'id_materiel' => 'nullable|exists:materiels,id',
            'id_employer' => 'required|exists:users,id',            
        ]);
        // dd($request->all());
        
        Demande::create($data);

        return redirect('/dem')->with('Status', 'Demande envoyée avec succès');
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Demande $demande)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Demande $demande)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Demande $demande)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Demande $demande, $id)
    {

        $utilsateur = Auth::User();
        $demande = Demande::findOrFail($id);
        $demande->delete();
        return redirect('/demandes')->with('success', 'Demande Supprimer avec succés');
        //
    }
}
