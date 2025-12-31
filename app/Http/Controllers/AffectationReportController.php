<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Affectation;
use App\Models\Employer;
use Illuminate\Support\Facades\Auth;

class AffectationReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $utilsateur = Auth::User();
        $logoUrl = asset('assets/img/kaiadmin/icon.png');

        $query = Affectation::with('materiel', 'employer');

        if ($request->filled('employer_id')) {
            $query->where('employer_id', $request->employer_id);
        }

        $affectations = $query->paginate(10);
        $employers = Employer::all();

        return view('partials.Rapport_Affectation', compact('affectations', 'employers','utilsateur','logoUrl'));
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
