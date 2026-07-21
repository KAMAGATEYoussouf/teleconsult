<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DossierMedical extends Model
{
    use HasFactory;

    protected $table = 'dossier_medicaux';

    protected $fillable = [
        'patient_id', 'antecedents', 'allergies',
        'taille', 'poids', 'groupe_sanguin',
        'maladies_chroniques', 'traitements_en_cours',
        'derniere_mise_a_jour', 'date_creation','donnees_montre',
    ];

    protected $casts = [
        'derniere_mise_a_jour' => 'datetime',
        'date_creation'        => 'datetime',
        'taille'               => 'float',
        'poids'                => 'float',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function teleconsultations()
    {
        return $this->hasManyThrough(
            Teleconsultation::class,
            Patient::class,
            'id',
            'patient_id',
            'patient_id',
            'id'
        );
    }
}
