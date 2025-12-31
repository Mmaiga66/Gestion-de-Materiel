<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $fillable = [
    
        'Date',
        'type_id',
        'categorie_id',
        'materiel_id',
        'quantite',
        'prix_unitaire',
        'montant_total'
    ];

    public function materiel()
    {
        return $this->belongsTo(Materiel::class);
    }

    public function type()
    {
    return $this->belongsTo(Type::class, 'type_id');
    }

    public function categorie()
    {
    return $this->belongsTo(Categorie::class, 'categorie_id');
    }


    //
}
