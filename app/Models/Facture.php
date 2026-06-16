<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    use HasFactory;

    protected $table = 'factures';

    protected $fillable = [
        'teleconsultation_id', 'patient_id',
        'date_facture', 'montant',
        'statut_paiement', 'mode_paiement',
        'reference_paiement', 'numero_telephone_paiement',
    ];

    protected $casts = [
        'date_facture' => 'date',
        'montant'      => 'decimal:2',
    ];

    public function teleconsultation()
    {
        return $this->belongsTo(Teleconsultation::class, 'teleconsultation_id');
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }
}
