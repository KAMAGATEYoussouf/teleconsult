<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DossierMedicalController extends Controller
{
    // GET /api/dossier-medical — dossier du patient connecté
    public function show(Request $request): JsonResponse
    {
        $patient = $request->user()->patient;
        $dossier = $patient->dossierMedical;

        if (!$dossier) {
            // Crée un dossier vide si inexistant
            $dossier = $patient->dossierMedical()->create([
                'date_creation'        => now(),
                'derniere_mise_a_jour' => now(),
            ]);
        }

       return response()->json($dossier->load([
    'patient.utilisateur:id,nom,prenom',
    'teleconsultations' // ✅ ajouter les consultations
]));
    }

    // GET /api/medecin/patients/{patient}/dossier — médecin consulte le dossier d'un patient
    public function showPourMedecin(Request $request, \App\Models\Patient $patient): JsonResponse
    {
        // Vérifie que le médecin a déjà eu un RDV avec ce patient
        $aDejaConsulte = \App\Models\RendezVous::where('medecin_id', $request->user()->medecin->id)
            ->where('patient_id', $patient->id)
            ->whereIn('statut', ['confirme', 'en_cours', 'termine'])
            ->exists();

        abort_unless($aDejaConsulte || $request->user()->estAdmin(), 403, 'Accès non autorisé à ce dossier.');

        return response()->json(
            $patient->dossierMedical?->load('patient.utilisateur') ?? ['message' => 'Aucun dossier.']
        );
    }

    // PUT /api/dossier-medical — patient met à jour son dossier
    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'antecedents'         => 'nullable|string',
            'allergies'           => 'nullable|string',
            'taille'              => 'nullable|numeric|min:50|max:250',
            'poids'               => 'nullable|numeric|min:10|max:300',
            'groupe_sanguin'      => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'maladies_chroniques' => 'nullable|string',
            'traitements_en_cours'=> 'nullable|string',
        ]);

        $patient = $request->user()->patient;
        $dossier = $patient->dossierMedical ?? $patient->dossierMedical()->create(['date_creation' => now()]);

        $dossier->update([...$data, 'derniere_mise_a_jour' => now()]);

        return response()->json($dossier->fresh());
    }

    // PUT /api/medecin/dossier/{patient} — médecin met à jour après consultation
    public function updateParMedecin(Request $request, \App\Models\Patient $patient): JsonResponse
    {
        abort_unless($request->user()->estMedecin(), 403, 'Non autorisé.');

        $data = $request->validate([
            'maladies_chroniques' => 'nullable|string',
            'traitements_en_cours'=> 'nullable|string',
            'antecedents'         => 'nullable|string',
        ]);

        $dossier = $patient->dossierMedical ?? $patient->dossierMedical()->create(['date_creation' => now()]);
        $dossier->update([...$data, 'derniere_mise_a_jour' => now()]);

        return response()->json($dossier->fresh());
    }
}
