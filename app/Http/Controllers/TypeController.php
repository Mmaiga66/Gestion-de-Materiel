<?php

namespace App\Http\Controllers;

use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $type=Type::all();
        $utilsateur = Auth::User();
        $tp = Type::all();
        $tp = Type::paginate(10);
        return view('partials.Type', compact('tp', 'utilsateur'));
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $utilsateur = Auth::User();
        return view('partials.ajout_type', compact('utilsateur'));
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());

        $message = [
            'Nom.required' => 'Type deja enregistré.',
        ];

        $request->validate([
            'Nom' => 'required|string|max:255|unique:types,Nom',
            'id_categorie' => 'nullable',
        ], $message);

        $type = new Type();
        $type->Nom = $request->Nom;
        $type->id_categorie = $request->id_categorie;
        $type->save();

        return redirect()->route('index.retour')->with('Status', 'Type créée avec succés');
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Type $type, $id)
    {
        $utilsateur = Auth::User();
        $type = Type::all()->findOrFail($id);
        return view('partials.edit_type', compact('utilsateur', 'type'));
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Type $type)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'Nom' => 'required|string|max:255',
        ]);
        $request = Type::findOrFail($id);
        $request->update($request->all());
        return redirect()->route('index.retour')->with('Status', 'Type créée avec succés');
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Type $type, $id)
    {
        $type = Type::findOrFail($id);
        if ($type->categories()->count() > 0) {
            // On retourne avec un message d’erreur si des matériels existent
            return redirect()->back()->with('error', 'Impossible de supprimer : Type contient encore des categories.');
        }
        $type->delete();
        // dd($type->all());
        return redirect()->route('index.retour')->with('Status', 'Type Supprimer avec succés');
        //
    }
}
