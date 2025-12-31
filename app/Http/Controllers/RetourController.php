<?php 
namespace App\Http\Controllers; 

use App\Models\Retour; 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth; 
use App\Enum\StatRetour; 
use App\Models\Stock;
use App\Models\StockMovement;
use App\Enum\StateMateriel; 
use App\Models\Affectation; 
use App\Models\Employer; 
use App\Models\User; 
use Illuminate\Support\Facades\Log; 
use Carbon\Carbon; 
use App\Models\Materiel; 
class RetourController extends Controller 
{ 
    /** * Display a listing of the resource. */ 
    public function index() 
{ 
         $users = Employer::with('affectations.materiel')->get(); 
         $retourMat = Retour::with(['affectation.materiel', 'affectation.employer'])->get(); 
         $utilsateur = Auth::User(); 
         return view('partials.retour', compact('utilsateur', 'retourMat')); 
} 
         /** Show the form for creating a new resource. */ 
     public function create() 
{
             // les affectations avec l'utilisateur et le matériel liés 
             $affectation = Affectation::all(); 
             $etat = StatRetour::cases(); 
             $utilsateur = Auth::user();  
             $user= user::all(); 
             $users = User::whereHas('affectations')->with('affectations.materiel')->get();
             return view('partials.ajout_retour', compact('utilsateur', 'etat', 'affectation','users')); 
} 
            /** * Store a newly created resource in storage. */ 
    public function store(Request $request)
    {
        $request->validate([
            'Date' => 'required|date',
            'id_affectation' => 'required|exists:affectations,id',
            'Etats' => 'nullable',
        ]);

        /** Récupérer l'affectation */
        $affectation = Affectation::findOrFail($request->id_affectation);

        /**  Le matériel retourné */
        $materiel_id = $affectation->id_materiel;

        /** Mise à jour du stock */
        $stock = Stock::firstOrCreate(['materiel_id' => $materiel_id]);
        $stock->increment('quantite', 1);

        /**  Enregistrement du mouvement */
        StockMovement::create([
            'Date'        => now()->toDateString(),
            'materiel_id' => $materiel_id,
            'type'        => 'retour',
            'quantite'    => 1,
            'motif'       => 'Retour de matériel',
        ]);

        /** Sauvegarde du retour */
        Retour::create([
            'Date'           => $request->Date,
            'id_affectation' => $request->id_affectation,
            'id_user'        => $affectation->id_employer,
            'id_materiel'    => $materiel_id,
            'Etats'          => $request->Etats,
            
        ]);

        return redirect()->route('retour.index')->with('Status', 'Retour enregistré avec succès');
    }
        // /** * Display the specified resource. */
    public function show(Retour $retour, $id) 
    { 
            $editretour = Retour::with(['affectation.materiel', 'materiel'])->findOrFail($id);
             // on récupère tous les users avec leurs affectations + materiel  
            $users = User::whereHas('affectations')->with('affectations.materiel')->get();
             // cas/états 
             $etat = \App\Enum\StatRetour::cases(); $utilsateur = Auth::user(); 
             return view('partials.edite_retour', compact('utilsateur', 'editretour', 'users', 'etat')); 
    }
 /** * Show the form for editing the specified resource. */ 
    public function edit(Retour $retour) 
    { 

    }
     /** * Update the specified resource in storage. */
    public function update(Request $request, Retour $retour , $id) 
    {
                 $retour = Retour::findOrFail($id); 
                 $messages = [ 'Date.required' => 'Date obligatoire.', ];
                  $data = $request->validate([ 
                    'Date' => 'required|date', 
                  'id_affectation' => 'nullable|integer|exists:affectations,id', 
                  'id_user' => 'nullable|integer|exists:users,id', 
                  'id_materiel' => 'nullable|integer|exists:materiels,id', 
                  'Etats' => 'nullable|string', 
                ], $messages); 
                $retour->update($data); 
                return redirect()->route('retour.index')->with('Status', 'Retour mis à jour');  
    }
 /** * Remove the specified resource from storage. */ 
   public function destroy($id)
    {
                $retour = Retour::findOrFail($id);
                $retour->delete(); // déclenche l'observer->deleted()
                return redirect()->route('retour.index')->with('Status', 'Supprimé avec succès');
    }

                 
            }
