<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teleconsultation extends Model
{
    use HasFactory;

    protected $table = 'teleconsultations';

    protected $fillable = [
        'rendez_vous_id', 'medecin_id', 'patient_id',
        'lien_visio', 'statut', 'montant',
        'debut_at', 'fin_at',
        'diagnostic', 'notes', 'conseils',
    ];

    protected $casts = [
        'debut_at' => 'datetime',
        'fin_at'   => 'datetime',
        'montant'  => 'decimal:2',
    ];

    // ── Relations ──────────────────────────────────────────────────────────────

    public function rendezVous()
    {
        return $this->belongsTo(RendezVous::class, 'rendez_vous_id');
    }

    public function medecin()
    {
        return $this->belongsTo(Medecin::class, 'medecin_id');
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function facture()
    {
        return $this->hasOne(Facture::class, 'teleconsultation_id');
    }

    public function ordonnances()
    {
        return $this->hasMany(Ordonnance::class, 'teleconsultation_id');
    }
}
