<?php
// routes/api.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DossierMedicalController;
use App\Http\Controllers\Api\FactureController;
use App\Http\Controllers\Api\MedecinController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\RendezVousController;
use App\Http\Controllers\Api\TeleconsultationController;

// ── Auth (public) ─────────────────────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('register/patient', [AuthController::class, 'registerPatient']);
    Route::post('register/medecin', [AuthController::class, 'registerMedecin']);
    Route::post('login',            [AuthController::class, 'login']);
});

// ── Public ────────────────────────────────────────────────────────────────────
Route::get('medecins',           [MedecinController::class, 'index']);
Route::get('medecins/{medecin}', [MedecinController::class, 'show']);
Route::get('specialites',        [AdminController::class,   'specialites']);
Route::get('regions',            [AdminController::class,   'regions']);

// ── Authentifié ───────────────────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // ── Auth ──────────────────────────────────────────────────────────────────
    Route::post('auth/logout',  [AuthController::class, 'logout']);
    Route::get ('auth/me',      [AuthController::class, 'me']);
    Route::put ('auth/profile', [AuthController::class, 'updateProfile']);

    // ── Messages (patient + médecin) ──────────────────────────────────────────
    Route::get ('messages',                [MessageController::class, 'conversations']);
    Route::get ('messages/non-lus',        [MessageController::class, 'nonLus']);
    Route::get ('messages/{utilisateur}',  [MessageController::class, 'thread']);
    Route::post('messages',                [MessageController::class, 'store']);

    // ── Rendez-vous communs (patient + médecin) ───────────────────────────────
    Route::get('rendez-vous',              [RendezVousController::class, 'index']);
    Route::get('rendez-vous/{rendezVous}', [RendezVousController::class, 'show']);

    // ── Patient ───────────────────────────────────────────────────────────────
    Route::middleware('role:patient')->group(function () {

        // Rendez-vous
        Route::post ('rendez-vous',                       [RendezVousController::class, 'store']);
        Route::patch('rendez-vous/{rendezVous}/annuler',  [RendezVousController::class, 'annuler']);

        // Téléconsultation
        Route::get('teleconsultations/{teleconsultation}', [TeleconsultationController::class, 'show']);

        // Dossier médical
        Route::get('dossier-medical', [DossierMedicalController::class, 'show']);
        Route::put('dossier-medical', [DossierMedicalController::class, 'update']);

        // Factures
        Route::get ('factures',                  [FactureController::class, 'index']);
        Route::get ('factures/{facture}',        [FactureController::class, 'show']);
        Route::post('factures/{facture}/payer',  [FactureController::class, 'payer']);
    });

    // ── Médecin ───────────────────────────────────────────────────────────────
    Route::middleware('role:medecin')->group(function () {

        // Dashboard et disponibilités
        Route::get('medecin/dashboard',      [MedecinController::class, 'dashboard']);
        Route::get('medecin/disponibilites', [MedecinController::class, 'disponibilites']);
        Route::put('medecin/disponibilites', [MedecinController::class, 'updateDisponibilites']);

        // Rendez-vous
        Route::patch('rendez-vous/{rendezVous}/confirmer', [RendezVousController::class, 'confirmer']);
        Route::patch('rendez-vous/{rendezVous}/refuser',   [RendezVousController::class, 'refuser']);
        Route::patch('rendez-vous/{rendezVous}/annuler',   [RendezVousController::class, 'annuler']);

        // Téléconsultation
        Route::post('rendez-vous/{rendezVous}/teleconsultation',     [TeleconsultationController::class, 'demarrer']);
        Route::get ('teleconsultations/{teleconsultation}',          [TeleconsultationController::class, 'show']);
        Route::put ('teleconsultations/{teleconsultation}',          [TeleconsultationController::class, 'update']);
        Route::post('teleconsultations/{teleconsultation}/terminer', [TeleconsultationController::class, 'terminer']);

        // Dossier médical patient
        Route::get('medecin/patients/{patient}/dossier', [DossierMedicalController::class, 'showPourMedecin']);
        Route::put('medecin/patients/{patient}/dossier', [DossierMedicalController::class, 'updateParMedecin']);
    });

    // ── Admin ─────────────────────────────────────────────────────────────────
    Route::middleware('role:admin')->prefix('admin')->group(function () {

        // Stats
        Route::get('stats', [AdminController::class, 'stats']);

        // Médecins
        Route::get   ('medecins',                     [AdminController::class, 'medecins']);
        Route::patch ('medecins/{medecin}/valider',   [AdminController::class, 'validerMedecin']);
        Route::patch ('medecins/{medecin}/suspendre', [AdminController::class, 'suspendreMedecin']);
        Route::delete('medecins/{medecin}',           [AdminController::class, 'supprimerMedecin']);

        // Patients
        Route::get   ('patients',                     [AdminController::class, 'patients']);
        Route::patch ('patients/{patient}/suspendre', [AdminController::class, 'suspendrePatient']);
        Route::delete('patients/{patient}',           [AdminController::class, 'supprimerPatient']);

        // Spécialités
        Route::get   ('specialites',                  [AdminController::class, 'specialites']);
        Route::post  ('specialites',                  [AdminController::class, 'storeSpecialite']);
        Route::put   ('specialites/{specialite}',     [AdminController::class, 'updateSpecialite']);
        Route::delete('specialites/{specialite}',     [AdminController::class, 'deleteSpecialite']);

        // Régions
        Route::get   ('regions',                      [AdminController::class, 'regions']);
        Route::post  ('regions',                      [AdminController::class, 'storeRegion']);
        Route::put   ('regions/{region}',             [AdminController::class, 'updateRegion']);
        Route::delete('regions/{region}',             [AdminController::class, 'deleteRegion']);
    });
});
