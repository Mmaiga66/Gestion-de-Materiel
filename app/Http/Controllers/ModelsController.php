<?php

namespace App\Http\Controllers;

use App\Models\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ModelsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        $utilsateur = Auth::User();
        return view('partials.ajout_model' , compact('utilsateur'));
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $message = [
            'Nom.required' => 'Model deja enregistré.',
        ];

        $request->validate([
            'Nom' => 'required|string|max:255|unique:Models,Nom',
            // 'id_categorie' => 'nullable',
        ], $message);
        Models::create($request->all());
       

        return redirect('dem_emp')->with('Status', 'Model créée avec succés');
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Models $models)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Models $models)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Models $models)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Models $models)
    {
        //
    }
}
