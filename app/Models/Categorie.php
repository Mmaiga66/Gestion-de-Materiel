<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $fillable = [
        'Nom',
        'description',
        'id_type',
    ];
    //

    public function type()
    {
        return $this->belongsTo(Type::class, 'id_type');
    }

    public function materiels()
    {
        return $this->hasMany(Materiel::class, 'id_categorie', 'id');
    }
}
