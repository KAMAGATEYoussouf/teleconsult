<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $table = 'patients';

    protected $fillable = [
        'utilisateur_id', 'numero_dossier_medical', 'montre_associee',
    ];

    protected $casts = [
        'montre_associee' => 'boolean',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateur_id');
    }

    public function dossierMedical()
    {
        return $this->hasOne(DossierMedical::class, 'patient_id');
    }

    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class, 'patient_id');
    }

    public function teleconsultations()
    {
        return $this->hasMany(Teleconsultation::class, 'patient_id');
    }

    public function factures()
    {
        return $this->hasMany(Facture::class, 'patient_id');
    }

    public function ordonnances()
    {
        return $this->hasMany(Ordonnance::class, 'patient_id');
    }
}
