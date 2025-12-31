<?php

namespace App\Http\Controllers;

use App\Models\Employer;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\New_;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class EmployerController extends Controller
{
    /**
     *  Afficher la vue Employers.
     */
    public function index()
    {
        $utilsateur = Auth::User();
        $employers = Employer::paginate(10);
        return view('partials.Employer', compact('employers', 'utilsateur'));
        //
    }

   

    public function create()
    {   
        $users = User::all();
        $utilsateur = Auth::User();
        $emp = Employer::all();
        return view('partials.ajout_emp', compact('emp', 'utilsateur','users'));
    }

    /**
     * Ajout d'employers.
     */
    public function store(Request $request)
{
     $message = [
            'Num_serie.required' => 'Num_serie deja enregistré.',
            'Num.required' => 'Numero existant.',
            'Email.required' => 'Email existant.',
        ];
    $request->validate([
        'Nom' => 'required|string|max:255',
        'Prenom' => 'required|string|max:255',
        'Num' => 'required|unique:employers,Num',
        'Email' => 'required|email|max:255|unique:employers,Email',
        'Service' => 'required|string|max:255',
        'genre' => 'required|in:H,F',
        'id_user' => 'required|exists:users,id'
    ],$message);

    // Génération du matricule unique
    do {
        $nombre = random_int(0, 999999);
        $numero = str_pad($nombre, 6, '0', STR_PAD_LEFT);
        $matricule = 'MAT' . $numero . $request->genre;
    } while (Employer::where('matricule', $matricule)->exists());

    // Création de l'employé
    Employer::create([
        'Nom' => $request->Nom,
        'Prenom' => $request->Prenom,
        'Num' => $request->Num,
        'Email' => $request->Email,
        'Service' => $request->Service,
        'genre' => $request->genre,
        'matricule' => $matricule,
        'id_user' => $request->id_user,
    ]);

    return redirect('/employer')->with('Status', "Employé créé avec succès (Matricule : $matricule)");
}

  
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $users = User::with('employer')->paginate(10);
        $utilsateur = Auth::User();
        $employer= Employer::findOrFail($id);
        return view('partials.edit_emp', compact('employer', 'utilsateur','users'));
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employer $employer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $employer = Employer::findOrFail($id);

    // Validation
    $request->validate([
        'Nom' => 'required|string|max:255',
        'Prenom' => 'required|string|max:255',
        'Num' => 'required|unique:employers,Num,' . $employer->id, // ignore l'employé actuel
        'Email' => 'required|email|max:255|unique:employers,Email,' . $employer->id,
        'Service' => 'required|string|max:255',
        'genre' => 'required|in:H,F',
        'id_user' => 'required|exists:users,id',
    ]);

    // Vérifier si le genre a changé pour mettre à jour le matricule
    if ($request->genre !== $employer->genre) {
        // Générer un nouveau matricule basé sur le nouveau genre
        do {
            $nombre = random_int(0, 999999);
            $numero = str_pad($nombre, 6, '0', STR_PAD_LEFT);
            $matricule = 'MAT' . $numero . $request->genre;
        } while (Employer::where('matricule', $matricule)->exists());

        $employer->matricule = $matricule;
    }

    // Mettre à jour les autres champs
    $employer->Nom = $request->Nom;
    $employer->Prenom = $request->Prenom;
    $employer->Num = $request->Num;
    $employer->Email = $request->Email;
    $employer->Service = $request->Service;
    $employer->genre = $request->genre;
    $employer->id_user = $request->id_user;

    $employer->save();

    return redirect('/employer')->with('Status', 'Employé modifié avec succès');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employer $employer, $id)
    {
        $employer=Employer::findOrFail($id);
         if ($employer->affectations()->count() > 0) {
        return redirect()->back()->with('error', 'Impossible de supprimer : Employer a déja une affectation.');
    }
        $employer->delete();
        return redirect()->route('employer.index')->with('Status', 'Employers Supprimer avec succés');
        //
    }
}
