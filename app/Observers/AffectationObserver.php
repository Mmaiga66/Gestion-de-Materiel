<?php

namespace App\Observers;

use App\Models\Affectation;
use App\Models\Historique;

class AffectationObserver
{
    /**
     * Handle the Affectation "created" event.
     */
    public function created(Affectation $affectation): void
    { 
        Historique::create([
            'Date' => $affectation->Date,
            'id_employer' => $affectation->id_employer,
            'id_materiel' => $affectation->id_materiel,
            'id_type' => $affectation->id_type,
            'id_categorie' => $affectation->id_categorie,
            'id_demande' => $affectation->id_demande,
            'action' => 'created',
        ]);
        //
    }

    /**
     * Handle the Affectation "updated" event.
     */
    public function updated(Affectation $affectation): void
    {
         Historique::create([
            'Date' => $affectation->Date,
            'id_employer' => $affectation->id_employer,
            'id_materiel' => $affectation->id_materiel,
            'id_type' => $affectation->id_type,
            'id_categorie' => $affectation->id_categorie,
            'id_demande' => $affectation->id_demande,
            'action' => 'updated',
        ]);
        //
    }

    /**
     * Handle the Affectation "deleted" event.
     */
    public function deleted(Affectation $affectation): void
    {
         Historique::create([
            'Date' => $affectation->Date,
            'id_employer' => $affectation->id_employer,
            'id_materiel' => $affectation->id_materiel,
            'id_type' => $affectation->id_type,
            'id_categorie' => $affectation->id_categorie,
            'id_demande' => $affectation->id_demande,
            'action' => 'deleted',
        ]);
        //
    }

    /**
     * Handle the Affectation "restored" event.
     */
    public function restored(Affectation $affectation): void
    {
        //
    }

    /**
     * Handle the Affectation "force deleted" event.
     */
    public function forceDeleted(Affectation $affectation): void
    {
        //
    }
}
