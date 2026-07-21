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
            $dossier = $patient->dossierMedical()->create([
                'date_creation'        => now(),
                'derniere_mise_a_jour' => now(),
            ]);
        }

        return response()->json($dossier->load([
            'patient.utilisateur:id,nom,prenom,telephone,date_naissance,civilite',
            'teleconsultations.ordonnances',
            'teleconsultations.medecin.utilisateur:id,nom,prenom',
        ]));
    }

    // GET /api/medecin/patients/{patient}/dossier — médecin consulte le dossier d'un patient
    public function showPourMedecin(Request $request, \App\Models\Patient $patient): JsonResponse
    {
        $aDejaConsulte = \App\Models\RendezVous::where('medecin_id', $request->user()->medecin->id)
            ->where('patient_id', $patient->id)
            ->whereIn('statut', ['confirme', 'en_cours', 'termine'])
            ->exists();

        abort_unless($aDejaConsulte || $request->user()->estAdmin(), 403, 'Accès non autorisé à ce dossier.');

        return response()->json(
            $patient->dossierMedical?->load([
                'patient.utilisateur:id,nom,prenom,telephone,date_naissance,civilite',
                'teleconsultations.ordonnances',
                'teleconsultations.medecin.utilisateur:id,nom,prenom',
            ]) ?? ['message' => 'Aucun dossier.']
        );
    }

    // PUT /api/dossier-medical — patient met à jour son dossier
    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'antecedents'          => 'nullable|string',
            'allergies'            => 'nullable|string',
            'taille'               => 'nullable|numeric|min:50|max:250',
            'poids'                => 'nullable|numeric|min:10|max:300',
            'groupe_sanguin'       => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'maladies_chroniques'  => 'nullable|string',
            'traitements_en_cours' => 'nullable|string',
        ]);

        $patient = $request->user()->patient;
        $dossier = $patient->dossierMedical
            ?? $patient->dossierMedical()->create(['date_creation' => now()]);

        $dossier->update([...$data, 'derniere_mise_a_jour' => now()]);

        return response()->json($dossier->fresh()->load([
            'patient.utilisateur:id,nom,prenom,telephone,date_naissance,civilite',
            'teleconsultations.ordonnances',
            'teleconsultations.medecin.utilisateur:id,nom,prenom',
        ]));
    }

    // PUT /api/dossier-medical/montre — sauvegarder les données de la montre
    public function updateMontre(Request $request): JsonResponse
    {
        $user    = $request->user();
        $patient = $user?->patient;

        // ✅ Vérifier que l'utilisateur est bien un patient
        if (!$patient) {
            return response()->json(['message' => 'Profil patient non trouvé.'], 404);
        }

        $data = $request->validate([
            'heartrate'        => 'required|numeric',
            'spo2'             => 'required|numeric',
            'tension_systole'  => 'required|numeric',
            'tension_diastole' => 'required|numeric',
            'steps'            => 'required|numeric',
            'sleep'            => 'required|numeric',
            'temperature'      => 'required|numeric',
            'calories'         => 'required|numeric',
        ]);

        $dossier = $patient->dossierMedical
            ?? $patient->dossierMedical()->create(['date_creation' => now()]);

        $dossier->update([
            'donnees_montre'       => json_encode([...$data, 'updated_at' => now()]),
            'derniere_mise_a_jour' => now(),
        ]);

        return response()->json([
            'message' => 'Données montre sauvegardées.',
            'donnees' => $data,
        ]);
    }

    // PUT /api/medecin/patients/{patient}/dossier — médecin met à jour après consultation
    public function updateParMedecin(Request $request, \App\Models\Patient $patient): JsonResponse
    {
        abort_unless($request->user()->estMedecin(), 403, 'Non autorisé.');

        $data = $request->validate([
            'maladies_chroniques'  => 'nullable|string',
            'traitements_en_cours' => 'nullable|string',
            'antecedents'          => 'nullable|string',
        ]);

        $dossier = $patient->dossierMedical
            ?? $patient->dossierMedical()->create(['date_creation' => now()]);

        $dossier->update([...$data, 'derniere_mise_a_jour' => now()]);

        return response()->json($dossier->fresh()->load([
            'patient.utilisateur:id,nom,prenom,telephone,date_naissance,civilite',
            'teleconsultations.ordonnances',
            'teleconsultations.medecin.utilisateur:id,nom,prenom',
        ]));
    }
}
