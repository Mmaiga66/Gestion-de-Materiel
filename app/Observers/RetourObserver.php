<?php

namespace App\Observers;

use App\Models\Historique_retour;
use App\Models\Retour;

class RetourObserver
{
    /**
     * Handle the Retour "created" event.
     */
    public function created(Retour $retour): void
    {
         Historique_retour::create([
            'Date' => $retour->Date,
            'id_affectation'=> $retour->id_affectation,
            'id_user'=> $retour->id_user,
            'id_materiel'=> $retour->id_materiel,
            'Etats'=> $retour->Etats,
            'action' => 'created',
        ]);
        //
    }

    /**
     * Handle the Retour "updated" event.
     */
    public function updated(Retour $retour): void
    {
         Historique_retour::create([
            'Date' => $retour->Date,
            'id_affectation'=> $retour->id_affectation,
            'id_user'=> $retour->id_user,
            'id_materiel'=> $retour->id_materiel,
            'Etats'=> $retour->Etats,
            'action' => 'updated',
        ]);
        //
    }

    /**
     * Handle the Retour "deleted" event.
     */
    public function deleted(Retour $retour): void
    {
         Historique_retour::create([
            'Date' => $retour->Date,
            'id_affectation'=> $retour->id_affectation,
            'id_user'=> $retour->id_user,
            'id_materiel'=> $retour->id_materiel,
            'Etats'=> $retour->Etats,
            'action' => 'deleted',
        ]);
        //
    }

    /**
     * Handle the Retour "restored" event.
     */
    public function restored(Retour $retour): void
    {
        //
    }

    /**
     * Handle the Retour "force deleted" event.
     */
    public function forceDeleted(Retour $retour): void
    {
        //
    }
}
