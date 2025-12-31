<?php

namespace App\Http\Controllers;

use App\Models\Marque;
use Illuminate\Http\Request;
use PHPUnit\Framework\MockObject\ReturnValueNotConfiguredException;
use Illuminate\Support\Facades\Auth;

class MarqueController extends Controller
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
        return view('partials.ajout_marque' , compact('utilsateur'));
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $message = [
            'Nom.required' => 'Marque deja enregistré.',
        ];

        $request->validate([
            'Nom' => 'required|string|max:255|unique:Marque,Nom',
            // 'id_categorie' => 'nullable',
        ], $message);
        Marque::create($request->all());
       

        return redirect('dem_emp')->with('Status', 'Marque créée avec succés');
        //
    }
        //
    

    /**
     * Display the specified resource.
     */
    public function show(Marque $marque)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Marque $marque)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Marque $marque)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Marque $marque)
    {
        //
    }
}
