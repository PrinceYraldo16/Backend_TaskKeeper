<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject; // Ajoute sa
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Project;
use App\Models\Task;

class User extends Authenticatable implements JWTSubject // Ajoute "implements JWTSubject"
{
    use Notifiable, HasApiTokens;


    protected $fillable = [
        'name',
        'email',
        'password',
    ];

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
     * Metòd sa a di JWT ki idantifyan pou itilizatè a (id anjeneral).
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Metòd sa a pèmèt ou ajoute lòt done nan token an (si ou vle).
     */
    public function getJWTCustomClaims()
    {
        return [];
    }
    public function projects()
    {

        return $this->hasMany(Project::class);

    }
    public function Tasks()
    {

        return $this->hasMany(Task::class);

    }
}