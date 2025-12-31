<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materiel extends Model
{
    protected $fillable = [
        'Type_id',
        'Marque',
        'Model',
        'Num_serie',
        'Date_acquisition',
        'Etats',
        'Status',
        'id_categorie',
    ];
    //

  
public function categorie()
{
    return $this->belongsTo(Categorie::class, 'id_categorie', 'id');
}

public function affectations()
{
    return $this->hasMany(Affectation::class, 'id_materiel');
} 
// public function type(){
//     return $this->belongsTo(Type::class);
// }
public function type()
{
    return $this->belongsTo(\App\Models\Type::class, 'Type_id', 'id');
}

public function stock()
{
    return $this->hasOne(Stock::class, 'materiel_id');
}

public function mouvements()
{
    return $this->hasMany(StockMovement::class, 'materiel_id');
}


}

