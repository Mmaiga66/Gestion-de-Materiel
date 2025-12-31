<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materiel;
use Illuminate\Support\Facades\Auth; 

class MaterielReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 
    public function index(Request $request)
    {
        $utilsateur = Auth::User();
        $logoUrl = asset('assets/img/kaiadmin/icon.png'); 
        $query = Materiel::query();

        if ($request->filled('debut') && $request->filled('fin')) {
            $query->whereBetween('created_at', [$request->debut, $request->fin]);
        }

        $materiels = $query->paginate(10);

        return view('partials.Rapport_Materiel', compact('materiels', 'utilsateur','logoUrl'));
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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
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
        //
    }
}
