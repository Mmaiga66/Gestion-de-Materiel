<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
   protected $fillable = [
        'Date',
        'materiel_id',
        'type',
        'quantite',
        'motif'
    ];

    public function materiel()
    {
        return $this->belongsTo(Materiel::class);
    }
    //
}
