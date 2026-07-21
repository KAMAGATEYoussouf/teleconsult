<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medecin;
use App\Models\Patient;
use App\Models\Region;
use App\Models\Specialite;
use App\Models\Teleconsultation;
use App\Models\Utilisateur;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // GET /api/admin/stats
    public function stats(): JsonResponse
    {
        return response()->json([
            'total_medecins'          => Medecin::count(),
            'medecins_valides'        => Medecin::where('statut_validation', true)->count(),
            'medecins_en_attente'     => Medecin::where('statut_validation', false)->count(),
            'total_patients'          => Patient::count(),
            'total_teleconsultations' => Teleconsultation::count(),
            'total_specialites'       => Specialite::count(),
            'total_regions'           => Region::count(),
        ]);
    }

    // ── Médecins ───────────────────────────────────────────────────────────────

    // GET /api/admin/medecins
    public function medecins(Request $request): JsonResponse
    {
        $medecins = Medecin::with('utilisateur', 'specialite:id,nom', 'region:id,nom')
            ->when($request->statut_validation, fn($q) => $q->where('statut_validation', $request->statut_validation))
            ->paginate(20);

        // ✅ URL complète de la photo pour chaque médecin
        $medecins->getCollection()->transform(function ($medecin) {
            if ($medecin->utilisateur?->photo_profil) {
                $medecin->utilisateur->photo_profil = asset('storage/' . $medecin->utilisateur->photo_profil);
            }
            return $medecin;
        });

        return response()->json($medecins);
    }

    // PATCH /api/admin/medecins/{medecin}/valider
    public function validerMedecin(Medecin $medecin): JsonResponse
    {
        $medecin->update(['statut_validation' => true]);
        return response()->json(['message' => 'Médecin validé.', 'medecin' => $medecin]);
    }

    // PATCH /api/admin/medecins/{medecin}/suspendre
    public function suspendreMedecin(Medecin $medecin): JsonResponse
    {
        $medecin->utilisateur->update(['statut' => 'suspendu']);
        return response()->json(['message' => 'Médecin suspendu.']);
    }

    // DELETE /api/admin/medecins/{medecin}
    public function supprimerMedecin(Medecin $medecin): JsonResponse
    {
        $medecin->utilisateur->delete();
        return response()->json(null, 204);
    }

    // ── Patients ───────────────────────────────────────────────────────────────

    // GET /api/admin/patients
    public function patients(Request $request): JsonResponse
    {
        $patients = Patient::with('utilisateur')
            ->paginate(20);

        // ✅ URL complète de la photo pour chaque patient
        $patients->getCollection()->transform(function ($patient) {
            if ($patient->utilisateur?->photo_profil) {
                $patient->utilisateur->photo_profil = asset('storage/' . $patient->utilisateur->photo_profil);
            }
            return $patient;
        });

        return response()->json($patients);
    }

    // PATCH /api/admin/patients/{patient}/suspendre
    public function suspendrePatient(Patient $patient): JsonResponse
    {
        $patient->utilisateur->update(['statut' => 'suspendu']);
        return response()->json(['message' => 'Patient suspendu.']);
    }

    // DELETE /api/admin/patients/{patient}
    public function supprimerPatient(Patient $patient): JsonResponse
    {
        $patient->utilisateur->delete();
        return response()->json(null, 204);
    }

    // ── Spécialités ────────────────────────────────────────────────────────────

    public function specialites(): JsonResponse
    {
        return response()->json(Specialite::withCount('medecins')->get());
    }

    public function storeSpecialite(Request $request): JsonResponse
    {
        $request->validate(['nom' => 'required|string|unique:specialites,nom']);
        $s = Specialite::create($request->only('nom'));
        return response()->json($s, 201);
    }

    public function updateSpecialite(Request $request, Specialite $specialite): JsonResponse
    {
        $request->validate(['nom' => 'required|string|unique:specialites,nom,' . $specialite->id]);
        $specialite->update($request->only('nom'));
        return response()->json($specialite);
    }

    public function deleteSpecialite(Specialite $specialite): JsonResponse
    {
        $specialite->delete();
        return response()->json(null, 204);
    }

    // ── Régions ────────────────────────────────────────────────────────────────

    public function regions(): JsonResponse
    {
        return response()->json(Region::withCount('medecins')->get());
    }

    public function storeRegion(Request $request): JsonResponse
    {
        $request->validate(['nom' => 'required|string|unique:regions,nom']);
        $r = Region::create($request->only('nom'));
        return response()->json($r, 201);
    }

    public function updateRegion(Request $request, Region $region): JsonResponse
    {
        $request->validate(['nom' => 'required|string|unique:regions,nom,' . $region->id]);
        $region->update($request->only('nom'));
        return response()->json($region);
    }

    public function deleteRegion(Region $region): JsonResponse
    {
        $region->delete();
        return response()->json(null, 204);
    }
}
