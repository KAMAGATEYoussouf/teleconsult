<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    protected $table = 'regions';
    protected $fillable = ['nom'];

    public function medecins()
    {
        return $this->hasMany(Medecin::class, 'region_id');
    }
}
