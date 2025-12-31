<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historique_retour extends Model
{
    protected $table = 'historiques_retour'; 

    protected $fillable = [
        'Date',
        'id_affectation',
        'id_user',
        'id_materiel',
        'Etats',
        'action',
        
        
    ];
    protected $casts = [
        'details' => 'array',
    ];

    

    // protected $casts = [
    //     'etat' => StatRetour::class,
    //     'Date' => 'Date',
    // ];

    // Relations (adapte les noms de classes si différents)
    public function affectation()
    {
        return $this->belongsTo(Affectation::class, 'id_affectation');
    }

    public function materiel()
    {
        return $this->belongsTo(Materiel::class, 'id_materiel');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
    //
}
