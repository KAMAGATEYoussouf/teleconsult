<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    use HasFactory;

    protected $table = 'rendez_vous';

    protected $fillable = [
        'patient_id', 'medecin_id', 'date_heure', 'statut', 'motif',
    ];

    protected $casts = [
        'date_heure' => 'datetime',
    ];

    // ── Scopes ─────────────────────────────────────────────────────────────────

    public function scopeAVenir($query)
    {
        return $query->where('date_heure', '>', now())
                     ->whereIn('statut', ['en_attente', 'confirme']);
    }

    public function scopeTermines($query)
    {
        return $query->where('statut', 'termine');
    }

    // ── Relations ──────────────────────────────────────────────────────────────

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function medecin()
    {
        return $this->belongsTo(Medecin::class, 'medecin_id');
    }

    public function teleconsultation()
    {
        return $this->hasOne(Teleconsultation::class, 'rendez_vous_id');
    }
}
