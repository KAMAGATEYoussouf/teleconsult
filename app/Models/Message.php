<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $table = 'messages';

    protected $fillable = [
        'expediteur_id', 'destinataire_id', 'contenu', 'date_envoi', 'est_lu',
    ];

    protected $casts = [
        'date_envoi' => 'datetime',
        'est_lu'     => 'boolean',
    ];

    public function expediteur()
    {
        return $this->belongsTo(Utilisateur::class, 'expediteur_id');
    }

    public function destinataire()
    {
        return $this->belongsTo(Utilisateur::class, 'destinataire_id');
    }

    public function marquerLu(): void
    {
        if (!$this->est_lu) {
            $this->update(['est_lu' => true]);
        }
    }
}
