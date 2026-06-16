<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Teleconsultation\StoreTeleconsultationRequest;
use App\Models\RendezVous;
use App\Models\Teleconsultation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TeleconsultationController extends Controller
{
    // POST /api/rendez-vous/{rendezVous}/teleconsultation — démarrer
    public function demarrer(Request $request, RendezVous $rendezVous): JsonResponse
    {
        abort_unless(
            $request->user()->estMedecin() && $request->user()->medecin->id === $rendezVous->medecin_id,
            403, 'Seul le médecin concerné peut démarrer la téléconsultation.'
        );

        if ($rendezVous->teleconsultation) {
            return response()->json($rendezVous->teleconsultation->load('ordonnances'), 200);
        }

        if (!in_array($rendezVous->statut, ['confirme', 'en_attente'])) {
            return response()->json(['message' => 'Le rendez-vous doit être confirmé.'], 422);
        }

        $teleconsultation = Teleconsultation::create([
            'rendez_vous_id' => $rendezVous->id,
            'medecin_id'     => $rendezVous->medecin_id,
            'patient_id'     => $rendezVous->patient_id,
            'lien_visio'     => 'https://meet.kibarasante.bf/' . Str::uuid(),
            'statut'         => 'en_cours',
            'montant'        => 5000, // tarif par défaut (FCFA)
            'debut_at'       => now(),
        ]);

        $rendezVous->update(['statut' => 'en_cours']);

        return response()->json(
            $teleconsultation->load('medecin.utilisateur', 'patient.utilisateur', 'patient.dossierMedical'),
            201
        );
    }

    // GET /api/teleconsultations/{teleconsultation}
    public function show(Request $request, Teleconsultation $teleconsultation): JsonResponse
    {
        $this->autoriser($request, $teleconsultation);
        return response()->json(
            $teleconsultation->load('medecin.utilisateur', 'patient.utilisateur', 'patient.dossierMedical', 'ordonnances', 'facture')
        );
    }

    // PUT /api/teleconsultations/{teleconsultation} — sauvegarder diagnostic/notes
    public function update(StoreTeleconsultationRequest $request, Teleconsultation $teleconsultation): JsonResponse
    {
        abort_unless(
            $request->user()->estMedecin() && $request->user()->medecin->id === $teleconsultation->medecin_id,
            403, 'Non autorisé.'
        );

        $teleconsultation->update(
            $request->only('diagnostic', 'notes', 'conseils', 'montant')
        );

        // Gestion des ordonnances
        if ($request->filled('ordonnances')) {
            foreach ($request->ordonnances as $ord) {
                $teleconsultation->ordonnances()->create([
                    'medecin_id'        => $teleconsultation->medecin_id,
                    'patient_id'        => $teleconsultation->patient_id,
                    'date_emission'     => now()->toDateString(),
                    'liste_medicaments' => $ord['liste_medicaments'],
                ]);
            }
        }

        return response()->json($teleconsultation->load('ordonnances'));
    }

    // POST /api/teleconsultations/{teleconsultation}/terminer
    public function terminer(Request $request, Teleconsultation $teleconsultation): JsonResponse
    {
        abort_unless(
            $request->user()->estMedecin() && $request->user()->medecin->id === $teleconsultation->medecin_id,
            403, 'Non autorisé.'
        );

        $teleconsultation->update([
            'statut' => 'terminee',
            'fin_at' => now(),
        ]);

        $teleconsultation->rendezVous->update(['statut' => 'termine']);

        // Génère la facture automatiquement
        $teleconsultation->facture()->create([
            'patient_id'    => $teleconsultation->patient_id,
            'date_facture'  => now()->toDateString(),
            'montant'       => $teleconsultation->montant,
            'statut_paiement' => 'en_attente',
        ]);

        return response()->json(['message' => 'Téléconsultation terminée.']);
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    private function autoriser(Request $request, Teleconsultation $tc): void
    {
        $user = $request->user();
        $ok   = ($user->estMedecin() && $user->medecin->id === $tc->medecin_id)
             || ($user->estPatient() && $user->patient->id === $tc->patient_id)
             || $user->estAdmin();
        abort_unless($ok, 403, 'Non autorisé.');
    }
}
