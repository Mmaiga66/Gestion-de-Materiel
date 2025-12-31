<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    protected $fillable = [
        'motif',
        'description',
        'Date',
        'id_marque',
        'id_model',
        'id_materiel',
        'id_employer',
    ];
    //
    public function user()
    {
        return $this->belongsTo(User::class, 'id_employer');
    }

    public function materiel()
    {
        return $this->belongsTo(Materiel::class, 'id_materiel');
    }
     public function affectations()
    {
        return $this->hasMany(Affectation::class, 'id_demande');
    }

   public function marque()
    {
        return $this->belongsTo(Marque::class, 'id_marque');
    }

    public function models()
    {
        return $this->belongsTo(Models::class, 'id_model');
    }
    
}
