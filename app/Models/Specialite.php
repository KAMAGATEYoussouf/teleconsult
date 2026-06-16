<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Specialite extends Model
{
    protected $table = 'specialites';
    protected $fillable = ['nom'];

    public function medecins()
    {
        return $this->hasMany(Medecin::class, 'specialite_id');
    }
}
