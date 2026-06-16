<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Utilisateur extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'utilisateurs';

    protected $fillable = [
        'nom', 'prenom', 'email', 'mot_de_passe',
        'telephone', 'date_naissance', 'civilite',
        'role', 'statut', 'adresse', 'photo_profil',
        'dernier_acces', 'date_creation',
    ];

    protected $hidden = ['mot_de_passe', 'remember_token'];

    protected $casts = [
        'date_naissance'  => 'date',
        'dernier_acces'   => 'datetime',
        'date_creation'   => 'datetime',
    ];

    // Auth override — Laravel attend "password"
    public function getAuthPassword(): string
    {
        return $this->mot_de_passe;
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    public function getNomCompletAttribute(): string
    {
        return "{$this->prenom} {$this->nom}";
    }

    public function estPatient(): bool  { return $this->role === 'patient';  }
    public function estMedecin(): bool  { return $this->role === 'medecin';  }
    public function estAdmin(): bool    { return $this->role === 'admin';    }

    // ── Relations ──────────────────────────────────────────────────────────────

    public function medecin()
    {
        return $this->hasOne(Medecin::class, 'utilisateur_id');
    }

    public function patient()
    {
        return $this->hasOne(Patient::class, 'utilisateur_id');
    }

    public function messagesEnvoyes()
    {
        return $this->hasMany(Message::class, 'expediteur_id');
    }

    public function messagesRecus()
    {
        return $this->hasMany(Message::class, 'destinataire_id');
    }
}
