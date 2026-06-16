<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medecin;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MedecinController extends Controller
{
    /**
     * GET /api/medecins — Recherche publique de médecins
     */
    public function index(Request $request): JsonResponse
    {
        $query = Medecin::with([
            'utilisateur:id,nom,prenom,photo_profil,telephone',
            'specialite:id,nom',
            'region:id,nom',
        ])
        ->where('statut_validation', true)
        ->whereHas('utilisateur', fn($q) => $q->where('statut', 'actif'));

        // Filtres
        if ($request->filled('specialite_id')) {
            $query->where('specialite_id', $request->specialite_id);
        }

        if ($request->filled('region_id')) {
            $query->where('region_id', $request->region_id);
        }

        if ($request->filled('nom') || $request->filled('search')) {
            $search = $request->get('nom') ?? $request->get('search');
            $query->whereHas('utilisateur', function ($q) use ($search) {
                $q->whereRaw("CONCAT(prenom, ' ', nom) LIKE ?", ["%{$search}%"]);
            });
        }

        $medecins = $query->paginate(12);

        return response()->json($medecins);
    }

    /**
     * GET /api/medecins/{medecin}
     */
    public function show(Medecin $medecin): JsonResponse
    {
        // Vérifier que le médecin est validé et actif
        if (!$medecin->statut_validation || $medecin->utilisateur?->statut !== 'actif') {
            return response()->json(['message' => 'Médecin non disponible'], 404);
        }

        return response()->json(
            $medecin->load('utilisateur', 'specialite', 'region')
        );
    }

    /**
     * GET /api/medecin/dashboard — Tableau de bord du médecin connecté
     */
    public function dashboard(Request $request): JsonResponse
    {
        $medecin = $request->user()->medecin;

        if (!$medecin) {
            return response()->json(['message' => 'Profil médecin non trouvé'], 404);
        }

        return response()->json([
            'total_rendez_vous'  => $medecin->rendezVous()->count(),
            'patients_suivis'    => $medecin->rendezVous()->distinct('patient_id')->count('patient_id'),
            'a_venir'            => $medecin->rendezVous()
                                        ->aVenir()
                                        ->with('patient.utilisateur:id,nom,prenom,photo_profil')
                                        ->orderBy('date_heure')
                                        ->take(10)
                                        ->get(),
            'en_attente'         => $medecin->rendezVous()
                                        ->where('statut', 'en_attente')
                                        ->with('patient.utilisateur:id,nom,prenom,photo_profil')
                                        ->orderBy('date_heure')
                                        ->get(),
        ]);
    }

    /**
     * GET /api/medecin/disponibilites
     */
    public function disponibilites(Request $request): JsonResponse
    {
        $medecin = $request->user()->medecin;

        return response()->json([
            'disponibilites' => $medecin?->disponibilites ?? []
        ]);
    }

    /**
     * PUT /api/medecin/disponibilites
     */
    public function updateDisponibilites(Request $request): JsonResponse
    {
        $request->validate([
            'disponibilites' => 'required|json',   // ou 'string' selon ton format
        ]);

        $medecin = $request->user()->medecin;

        if (!$medecin) {
            return response()->json(['message' => 'Profil médecin non trouvé'], 404);
        }

        $medecin->update([
            'disponibilites' => $request->disponibilites
        ]);

        return response()->json([
            'message' => 'Disponibilités mises à jour avec succès',
            'disponibilites' => $medecin->disponibilites
        ]);
    }
}
