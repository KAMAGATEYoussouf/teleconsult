<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Facture;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;


class FactureController extends Controller
{
    // GET /api/factures — liste des factures du patient connecté
    public function index(Request $request): JsonResponse
    {
        $factures = Facture::where('patient_id', $request->user()->patient->id)
            ->with('teleconsultation.medecin.utilisateur:id,nom,prenom')
            ->orderByDesc('date_facture')
            ->get();

        return response()->json($factures);
    }

    // GET /api/factures/{facture}
    public function show(Request $request, Facture $facture): JsonResponse
    {
        abort_unless($facture->patient_id === $request->user()->patient->id, 403, 'Non autorisé.');
        return response()->json($facture->load('teleconsultation.medecin.utilisateur'));
    }

    // POST /api/factures/{facture}/payer — paiement mobile money
    public function payer(Request $request, Facture $facture): JsonResponse
    {
        abort_unless($facture->patient_id === $request->user()->patient->id, 403, 'Non autorisé.');

        if ($facture->statut_paiement === 'paye') {
            return response()->json(['message' => 'Cette facture est déjà payée.'], 422);
        }

        $request->validate([
            'telephone'    => 'required|string|max:20',
            'mode_paiement'=> 'required|in:orange,moov,coris,sank',
        ]);

        // TODO : intégrer l'API mobile money réelle ici
        // $result = MobileMoneyService::initierPaiement(...)

        $reference = strtoupper($request->mode_paiement)
            . '-' . Carbon::now()->format('YmdHis')
            . '-' . $facture->id;

        $facture->update([
            'statut_paiement'          => 'paye',
            'mode_paiement'            => $request->mode_paiement,
            'reference_paiement'       => $reference,
            'numero_telephone_paiement'=> $request->telephone,
        ]);

        return response()->json([
            'message'   => 'Paiement effectué avec succès.',
            'reference' => $reference,
            'facture'   => $facture->fresh(),
        ]);
    }
}
