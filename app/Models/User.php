<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Contracts\Role;
use Spatie\Permission\Traits\HasRoles;
// use App\Models\User;

class User extends Authenticatable
{

   

       
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;
 

    
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'name',
        'email',
        'password',
        'Num',
        'Service',
        'genre',
        'matricule',
    ];
//     public function categorie()
// {
//     return $this->belongsTo(Role::class, 'id');
// }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    public function demandes()
    {
        return $this->hasMany(Demande::class, 'id_employer');
    }
    public function affectations()
    {
        return $this->hasMany(Affectation::class, 'id_employer'); 
        // 'id_employer' doit correspondre à la FK dans affectations
    }
   // User.php
public function employer()
{
    return $this->hasOne(User::class, 'matricule');
}

    //  public function affectations()
    // {
    //     return $this->hasMany(Affectation::class, 'id_user'); 
    //     // 'id_user' = la clé étrangère dans la table affectations qui pointe sur users.id
    // }
}
