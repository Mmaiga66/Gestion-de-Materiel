<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historique extends Model
{
     protected $fillable = [
        'Date', 
        'id_employer', 
        'id_materiel', 
        'id_type', 
        'id_categorie', 
        'id_demande',
        'action'
    ];


        public function materiel()
    {
        return $this->belongsTo(Materiel::class, 'id_materiel');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function type()
    {
        return $this->belongsTo(Type::class, 'id_type');
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'id_categorie');
    }

    public function demande()
    {
        return $this->belongsTo(Demande::class, 'id_demande' );
    }

    public function employer()
    {
        return $this->belongsTo(User::class, 'id_employer');
    }
    //
}
