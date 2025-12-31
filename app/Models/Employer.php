<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employer extends Model
{
    protected $fillable = [
            'Nom',
            'Prenom',
            'Num',
            'Email',
            'Service',
            'genre',
            'matricule',
            'id_user'
    ];
    //
    public function employer()
{
    return $this->belongsTo(Employer::class, 'id_employer', 'id');
}

public function affectations()
{
    return $this->hasMany(Affectation::class, 'id_employer');
}
 public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

}
