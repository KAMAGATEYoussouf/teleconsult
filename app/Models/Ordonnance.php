<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ordonnance extends Model
{
    use HasFactory;

    protected $table = 'ordonnances';

    protected $fillable = [
        'teleconsultation_id', 'medecin_id', 'patient_id',
        'date_emission', 'liste_medicaments',
    ];

    protected $casts = [
        'date_emission'    => 'date',
        'liste_medicaments'=> 'array',
    ];

    public function teleconsultation()
    {
        return $this->belongsTo(Teleconsultation::class, 'teleconsultation_id');
    }

    public function medecin()
    {
        return $this->belongsTo(Medecin::class, 'medecin_id');
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }
}
