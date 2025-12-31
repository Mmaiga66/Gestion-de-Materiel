<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    protected $fillable = [
        'Nom',
    ];
    
    public function categories()
    {
        return $this->hasMany(Categorie::class, 'id_type');
    }
    public function materiels()
    {
        return $this->hasMany(\App\Models\Materiel::class, 'Type_id'); // ou 'id_type' selon ta colonne
    }
}
