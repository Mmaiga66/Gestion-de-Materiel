<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockMovement;
use App\Models\Materiel;
use App\Models\Stock;
use Illuminate\Support\Facades\Auth; 

class StockReportController extends Controller
{
    public function index(Request $request)
    {
        // Widgets
         $utilsateur = Auth::User(); 
         $logoUrl = asset('assets/img/kaiadmin/icon.png');
        //
         $debut = $request->debut;
        $fin = $request->fin;

    // Base de la requête
        $query = StockMovement::query();

    // Filtre par date
        if ($debut) {
            $query->whereDate('Date', '>=', $debut);
        }

        if ($fin) {
            $query->whereDate('Date', '<=', $fin);
        }

    

    // Calculs des widgets (avec ou sans filtre)
        $totalStock = Stock::sum('quantite');
        $totalEntrees = StockMovement::where('type','entree')->sum('quantite');
        $totalSorties = StockMovement::where('type','sortie')->sum('quantite');
        $totalAjustements = StockMovement::whereIn('type',['Ajustement_plus','Ajustement_moins'])->count();
        // $debut = $debut->min('created_at')->format('Y-m-d');
        // $fin   = $fin->max('created_at')->format('Y-m-d');

//Pagination
        $mouvements = $query->orderBy('Date', 'desc')->paginate(10);

        return view('partials.Rapport_Stock', compact(
            'totalStock',
            'totalEntrees',
            'totalSorties',
            'totalAjustements',
            'mouvements',
            'utilsateur',
            'logoUrl',
            // 'historique', 
            // 'debut', 
            // 'fin'
        ));
    }
}
