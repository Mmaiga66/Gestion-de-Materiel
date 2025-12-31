<?php

use App\Http\Controllers\CategorieController;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\MaterielController;
use App\Http\Controllers\AffectationController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\HistoriqueController;
use App\Http\Controllers\RetourController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\StockReportController;
use App\Http\Controllers\MaterielReportController;
use App\Http\Controllers\AffectationReportController;
use App\Http\Controllers\MarqueController;
use App\Http\Controllers\ModelsController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Models\Affectation;
use App\Models\Categorie;
use App\Models\Demande;
use App\Models\Materiel;
use App\Http\Controllers\TypeController;
use App\Models\Stock;
use Spatie\Permission\Middleware\RoleMiddleware;

// authentification
Route::post('/connecter', [UserController::class, 'connecter'])->name('connexion');
Route::get('/', function () {
    return view('welcome');
});





// Affichage Acceuil

Route::get('index', function () {
    $materiels = Materiel::orderBy('created_at', 'desc')->take(4)->get();
    $nombredemande = Demande::count();
    $nmbaff = Affectation::count();
    $nmbMat = Materiel::count();
    $nmbGat = Categorie::count();
    $utilsateur = Auth::User();
    return view('partials.index', compact('nombredemande', 'nmbaff', 'nmbMat', 'nmbGat', 'utilsateur', 'materiels'));
})->name('dashboard')->middleware('auth');

Route::get('/logout', function () {
    Auth::logout();
    return view('welcome');
});




// les route 
Route::middleware(['auth', RoleMiddleware::class . ':admin|gestionnaire'])->group(function () {


    // Stock
    Route::get('/index_Stock', [StockController::class, 'index'])->name('stock_index');
    Route::get('ajout_stock', [StockController::class, 'create'])->name('create_stock');
    Route::post('/ajout_stock', [StockController::class, 'store'])->name('ajout.stock');
    Route::delete('/stocks/{id}', [StockController::class, 'destroy'])->name('stock.destroy');

    //Stock Mouvement
    Route::get('/index_mouvement',[StockMovementController::class, 'index'])->name('mouvement_index');
    
    //Ajuster
    Route::get('/stocks/adjust/{materiel_id}', [StockAdjustmentController::class, 'create'])->name('stock.adjust.create');
    Route::post('/stocks/adjust/store', [StockAdjustmentController::class, 'store'])->name('stock.adjust.store');

    // Route pour Retour
    Route::get('/retour', [RetourController::class, 'index'])->name('retour.index');
    Route::get('/from_retour', [RetourController::class, 'create'])->name('form.retour');
    Route::post('/retour/store', [RetourController::class, 'store'])->name('retour.store');
    Route::get('edit/{id}/retour', [RetourController::class, 'show'])->name('edit_retour');
    Route::put('update_retour/{id}', [RetourController::class, 'update'])->name('update_retour');
    Route::delete('sup/{id}/retour', [RetourController::class, 'destroy'])->name('Supp_retour');

    
    // Route pour Historique
    // Historique
    Route::get('/historiques-retour', [HistoriqueController::class, 'show'])->name('historiques_retour.index');
    Route::get('/hist' ,[HistoriqueController::class, 'index'])->name('partial.historique');
    Route::delete('supp/{id}/hist', [HistoriqueController::class, 'destroy'])->name('supp.historique');
    Route::delete('/historiques-retour/{id}', [HistoriqueController::class, 'Supp'])->name('historiques_retour.destroy');


//  Route pour Types

    Route::get('/type', [TypeController::class, 'index'])->name('index.retour');
    Route::get('/ajouttype', [TypeController::class, 'create']);
    Route::post('/creetype', [TypeController::class, 'store'])->name('creeType.retour');
    Route::delete('sup/{id}/type', [TypeController::class, 'destroy'])->name('Supp_type');
    Route::get('edit/{id}/type', [TypeController::class, 'show'])->name('edit_type');
    Route::put('update_type/{id}', [TypeController::class, 'update'])->name('update_Type');
});

// Route::get('ajout_utilisateur', [UserController::class, 'vuecreate']);
Route::get('/utilisateur', [UserController::class, 'index']);

// Routes pour les demandes
Route::middleware(['auth', RoleMiddleware::class . ':admin|gestionnaire'])->group(function () {
    Route::delete('sup/{id}/demande', [AffectationController::class, 'destroy'])->name('Supp_Aff');
    Route::get('/demandes', function () {
        $utilsateur = Auth::User();
        $demandes = Demande::all();
        return view('partials.message', compact('demandes', 'utilsateur'));
       
    });

// Routes pour Materiels
    Route::get('materiel', [MaterielController::class, 'index'])->name('partials.Materiel');
    Route::get('/types/{typeId}/categories', [MaterielController::class, 'getCategoriesByType'])->name('types.categories');
    Route::get('/mate', [MaterielController::class, 'create']);
    Route::post('/ajout_mat', [MaterielController::class, 'store'])->name('materiel.store');
    Route::get('edit/{id}/materiel', [MaterielController::class, 'show'])->name('materiel_edit');
    Route::put('update_materiel/{id}', [MaterielController::class, 'update'])->name('update_Mat');
    Route::delete('Supp/{id}/materiel', [MaterielController::class, 'destroy'])->name('Supp_Mat');
});


// Routes Affectations
Route::middleware(['auth', RoleMiddleware::class . ':admin|gestionnaire'])->group(function () {
    

    // Marque
    Route::get('/marque', [MarqueController::class, 'create'])->name('create_marque');
    Route::post('/ajoute_marque', [MarqueController::class, 'store'])->name('ajout_marque');

    //Model
    Route::get('/model', [ModelsController::class , 'create'])->name('creat_model');
    Route::post('/ajout_model', [ModelsController::class, 'store'])->name('ajout_model');

    // Routes Affectation

    // Récupérer les matériels pour une catégorie : GET /categories/{categoryId}/materiels
    Route::get('/categories/{id}/materiels', [AffectationController::class, 'getMaterielsByCategorie'])->name('categories.materiels');
    
    Route::get('affect', [AffectationController::class, 'index'])->name('partials.Affectation');
    Route::get('/types/{typeId}', [MaterielController::class, 'getCategoriesByType'])->name('types.categories');
    Route::get('/ajout_aff', [AffectationController::class, 'create'])->name('ajout_aff.create');
    Route::post('/affect', [AffectationController::class, 'store'])->name('affectation.retour');
    Route::get('edit/{id}/affectation', [AffectationController::class, 'show'])->name('edite_affect');
    Route::put('update/{id}/affectation', [AffectationController::class, 'update'])->name('update_aff');
    Route::delete('sup/{id}/affectation', [AffectationController::class, 'destroy'])->name('Supp_Aff');



    //NOn_demande
    Route::get('non_demande', [AffectationController::class, 'create_non_demande'])->name('partials_non_demande');

    // Route::get('/filter', [AffectationController::class, 'all'])->name('Filter.Type');
    // Route::get('/aff/{id}',[AffectationController::class, 'all1'])->name('Filter.cat');
    

});

//Routes categories
Route::middleware(['auth', RoleMiddleware::class . ':admin'])->group(function () {
    Route::get('cat', [CategorieController::class, 'index'])->name('partials.Categorie');
    Route::get('/categorie', [CategorieController::class, 'index']);
    Route::get('ajout_cat', [CategorieController::class, 'create']);
    Route::post('ajout_categorie', [CategorieController::class, 'store']);
    Route::put('update_categorie/{id}', [CategorieController::class, 'update'])->name('categorie.update');
    Route::get('edit/{id}/categorie', [CategorieController::class, 'show'])->name('categorie.edit');
    Route::get('supp/{id}/categorie', [CategorieController::class, 'destroy'])->name('categorie.supp');
});

//Rapports
// RAPPORT STOCK
Route::get('/rapports/stock', [StockReportController::class, 'index'])
    ->name('rapport.stock');

//  RAPPORT MATERIEL
Route::get('/rapports/materiel', [MaterielReportController::class, 'index'])
    ->name('rapport.materiel');

//  RAPPORT AFFECTATION
Route::get('/rapports/affectation', [AffectationReportController::class, 'index'])
    ->name('rapport.affectation');


//Routes employers
Route::middleware(['auth', RoleMiddleware::class . ':admin'])->group(function () {
    Route::get('supp/{id}/user', [UserController::class, 'destroy'])->name('supp_user');
    Route::get('edit/{id}/user', [UserController::class, 'show'])->name('user_edite');
    Route::put('update/{id}/user', [UserController::class, 'update'])->name('user_edit');
    Route::put('/password/{id}', [UserController::class, 'passe'])->name('utilisateur.passe');
    Route::post('/creeUser', [UserController::class, 'store'])->name('utilisateur.store');
    Route::get('/users', [UserController::class, 'index'])->name('partials.index');
    Route::get('/ajoutUse', [UserController::class, 'create']);

    // Routes employer
    Route::get('ajoutemp', [EmployerController::class, 'create']);
    Route::post('ajoutemp', [EmployerController::class, 'store'])->name('employer.store');
    Route::get('/employer', [EmployerController::class, 'index'])->name('employer.index');
    Route::get('/emp', function () {
        return view('partials.Employer');
    });
    Route::get('edit/{id}/employer', [EmployerController::class, 'show'])->name('employer.edit');
    Route::put('employer/{id}', [EmployerController::class, 'update'])->name('employer_update');
    Route::delete('empl/{id}/employer', [EmployerController::class, 'destroy'])->name('employer_supp');
});

// Routes demande

Route::middleware(['auth', RoleMiddleware::class . ':admin|employer|gestionnaire'])->group(function () {
    Route::post('ajout-dem', [DemandeController::class, 'store'])->name('partials.dem');
    Route::get('dem_emp', [DemandeController::class, 'create']);
    Route::get('dem', [DemandeController::class, 'index']);
    Route::delete('sup/{id}/dem', [DemandeController::class, 'destroy'])->name('dem.destroy');
});
