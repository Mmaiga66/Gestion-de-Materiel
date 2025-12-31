<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marque extends Model
{

    protected $table = 'marque';
    protected $fillable = [
        'Nom',
    ];
    //

    //  public function demande()
    // {
    //     return $this->belongsTo(Demande::class , 'id_demande');
    // }

    public function demandes()
    {
        return $this->hasMany(Demande::class, 'id_marque');
    }
}
