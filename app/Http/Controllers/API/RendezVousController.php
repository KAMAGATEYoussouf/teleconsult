<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Appointment\StoreRendezVousRequest;
use App\Models\RendezVous;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RendezVousController extends Controller
{
    // GET /api/rendez-vous
    public function index(Request $request): JsonResponse
    {
        $user  = $request->user();
        $query = RendezVous::query();

        if ($user->estPatient()) {
            $query->where('patient_id', $user->patient->id)
                  ->with('medecin.utilisateur:id,nom,prenom,photo_profil', 'medecin.specialite:id,nom');
        } elseif ($user->estMedecin()) {
            $query->where('medecin_id', $user->medecin->id)
                  ->with('patient.utilisateur:id,nom,prenom,photo_profil');
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        return response()->json(
            $query->orderByDesc('date_heure')->paginate(20)
        );
    }

    // POST /api/rendez-vous
    public function store(StoreRendezVousRequest $request): JsonResponse
    {
        $patient = $request->user()->patient;

        // Vérifie qu'il n'y a pas déjà un RDV à cette heure avec ce médecin
        $conflit = RendezVous::where('medecin_id', $request->medecin_id)
            ->where('date_heure', $request->date_heure)
            ->whereIn('statut', ['en_attente', 'confirme'])
            ->exists();

        if ($conflit) {
            return response()->json(['message' => 'Ce créneau est déjà réservé.'], 422);
        }

        $rdv = RendezVous::create([
            'patient_id' => $patient->id,
            'medecin_id' => $request->medecin_id,
            'date_heure' => $request->date_heure,
            'motif'      => $request->motif,
            'statut'     => 'en_attente',
        ]);

        return response()->json(
            $rdv->load('medecin.utilisateur', 'medecin.specialite', 'patient.utilisateur'),
            201
        );
    }

    // GET /api/rendez-vous/{rendezVous}
    public function show(Request $request, RendezVous $rendezVous): JsonResponse
    {
        $this->autoriser($request, $rendezVous);
        return response()->json(
            $rendezVous->load('medecin.utilisateur', 'patient.utilisateur', 'teleconsultation.ordonnances')
        );
    }

    // PATCH /api/rendez-vous/{rendezVous}/confirmer
    public function confirmer(Request $request, RendezVous $rendezVous): JsonResponse
    {
        $this->verifierMedecin($request, $rendezVous);
        $rendezVous->update(['statut' => 'confirme']);
        return response()->json($rendezVous);
    }

    // PATCH /api/rendez-vous/{rendezVous}/refuser
    public function refuser(Request $request, RendezVous $rendezVous): JsonResponse
    {
        $this->verifierMedecin($request, $rendezVous);
        $rendezVous->update(['statut' => 'refuse']);
        return response()->json($rendezVous);
    }

    // PATCH /api/rendez-vous/{rendezVous}/annuler
    public function annuler(Request $request, RendezVous $rendezVous): JsonResponse
    {
        $user = $request->user();

        $estPatient = $user->estPatient() && $user->patient->id === $rendezVous->patient_id;
        $estMedecin = $user->estMedecin() && $user->medecin->id === $rendezVous->medecin_id;

        abort_unless($estPatient || $estMedecin, 403, 'Non autorisé.');

        if (!in_array($rendezVous->statut, ['en_attente', 'confirme'])) {
            return response()->json(['message' => 'Ce rendez-vous ne peut plus être annulé.'], 422);
        }

        $rendezVous->update(['statut' => 'annule']);
        return response()->json($rendezVous);
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    private function autoriser(Request $request, RendezVous $rdv): void
    {
        $user = $request->user();
        $ok   = ($user->estPatient() && $user->patient->id === $rdv->patient_id)
             || ($user->estMedecin() && $user->medecin->id === $rdv->medecin_id)
             || $user->estAdmin();
        abort_unless($ok, 403, 'Non autorisé.');
    }

    private function verifierMedecin(Request $request, RendezVous $rdv): void
    {
        abort_unless(
            $request->user()->estMedecin() && $request->user()->medecin->id === $rdv->medecin_id,
            403,
            'Réservé au médecin concerné.'
        );
    }
}
