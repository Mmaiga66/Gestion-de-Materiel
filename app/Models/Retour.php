<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enum\StatRetour;

class Retour extends Model
{
    protected $table = 'retour_materiel'; 

    protected $fillable = [
        'Date',
        'id_affectation',
        'id_user',
        'id_materiel',
        'Etats',
        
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

    public function user() 
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function materiel() 
    {
        return $this->belongsTo(Materiel::class, 'id_materiel');
    }

    
}
