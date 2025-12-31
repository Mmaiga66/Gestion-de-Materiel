<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class CategorieController extends Controller
{


    // Acceuil
    public function index()
    {
        $type = Type::all();
        $utilsateur = Auth::User();
        $categories = Categorie::paginate(10);
        return view('partials.Categorie', compact('categories', 'utilsateur', 'type'));
        //
    }

    /**
     * creation de formulaire
     */
    public function create(Request $request)
    {
        $type = Type::all();
        $utilsateur = Auth::User();

        return view('partials.Ajout_cat', compact('utilsateur', 'type'));
    }

    /**
     * Enregistrer un nouveau materiel
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $message = [
            'Nom.required' => 'Categorie deja enregistré.',
        ];
        $request->validate([
            'Nom' => 'required|string|max:255|unique:categories,Nom',
            'description ' => 'nullable|string',
            'id_type' => 'required|exists:types,id',
        ]);
        Categorie::create($request->all());
        return redirect()->route('partials.Categorie')->with('Status', 'Categorie créée avec succés');
        //
    }

    /**
     * Display the specified resource.
     */


    public function show($id)
    {
        $utilsateur = Auth::User();
        $categorie = Categorie::findOrFail($id);
        return view('partials.edite_categorie', compact('categorie', 'utilsateur'));
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
       
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // dd($request->all());
        $request->validate([
            'Nom' => 'required|string|max:255',
            'description ' => 'nullable|string',
            'id_type' => 'required,'
        ]);
        $categorie = Categorie::findOrFail($id);
        $categorie->update($request->all());
        return redirect()->route('partials.Categorie')->with('Status', 'Categorie créée avec succés');
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categorie $categorie, $id)
    {

        $categorie = Categorie::findOrFail($id);
        if ($categorie->materiels()->count() > 0) {
            // On retourne avec un message d’erreur si des matériels existent
            return redirect()->back()->with('error', 'Impossible de supprimer : cette catégorie contient encore des matériels.');
        }
        $categorie->delete();
        return redirect()->route('partials.Categorie')->with('Status', 'Categorie Supprimer avec succés');
        //
    }
}
