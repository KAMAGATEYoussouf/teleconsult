<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterMedecinRequest;
use App\Http\Requests\Auth\RegisterPatientRequest;
use App\Models\Medecin;
use App\Models\Patient;
use App\Models\Utilisateur;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // POST /api/auth/register/patient
    public function registerPatient(RegisterPatientRequest $request): JsonResponse
    {
        $utilisateur = Utilisateur::create([
            ...$request->only('nom', 'prenom', 'email', 'telephone', 'date_naissance', 'civilite', 'adresse'),
            'mot_de_passe' => Hash::make($request->mot_de_passe),
            'role'         => 'patient',
        ]);

        $patient = Patient::create([
            'utilisateur_id'         => $utilisateur->id,
            'numero_dossier_medical' => rand(100000, 999999),
        ]);

        $token = $utilisateur->createToken('medilink')->plainTextToken;

        // ✅ URL complète de la photo
        if ($utilisateur->photo_profil) {
            $utilisateur->photo_profil = asset('storage/' . $utilisateur->photo_profil);
        }

        return response()->json([
            'utilisateur' => $utilisateur->load('patient'),
            'token'       => $token,
        ], 201);
    }

    // POST /api/auth/register/medecin
    public function registerMedecin(RegisterMedecinRequest $request): JsonResponse
    {
        $utilisateur = Utilisateur::create([
            ...$request->only('nom', 'prenom', 'email', 'telephone', 'date_naissance', 'civilite', 'adresse'),
            'mot_de_passe' => Hash::make($request->mot_de_passe),
            'role'         => 'medecin',
        ]);

        if ($request->hasFile('photo_profil')) {
            $path = $request->file('photo_profil')->store('photos', 'public');
            $utilisateur->update(['photo_profil' => $path]);
        }

        Medecin::create([
            'utilisateur_id' => $utilisateur->id,
            'specialite_id'  => $request->specialite_id,
            'region_id'      => $request->region_id,
            'numero_ordre'   => $request->numero_ordre,
        ]);

        $token = $utilisateur->createToken('medilink')->plainTextToken;

        $utilisateur->load('medecin.specialite', 'medecin.region');

        // ✅ URL complète de la photo
        if ($utilisateur->photo_profil) {
            $utilisateur->photo_profil = asset('storage/' . $utilisateur->photo_profil);
        }

        return response()->json([
            'utilisateur' => $utilisateur,
            'token'       => $token,
        ], 201);
    }

    // POST /api/auth/login
    public function login(LoginRequest $request): JsonResponse
    {
        $utilisateur = Utilisateur::where('email', $request->email)->first();

        if (!$utilisateur || !Hash::check($request->mot_de_passe, $utilisateur->mot_de_passe)) {
            return response()->json(['message' => 'Email ou mot de passe incorrect.'], 401);
        }

        if ($utilisateur->statut !== 'actif') {
            return response()->json(['message' => 'Compte désactivé ou suspendu.'], 403);
        }

        $utilisateur->tokens()->delete();
        $token = $utilisateur->createToken('medilink')->plainTextToken;
        $utilisateur->update(['dernier_acces' => now()]);

        $relations = match ($utilisateur->role) {
            'medecin' => ['medecin.specialite', 'medecin.region'],
            'patient' => ['patient'],
            default   => [],
        };

        $utilisateur->load($relations);

        // ✅ URL complète de la photo
        if ($utilisateur->photo_profil) {
            $utilisateur->photo_profil = asset('storage/' . $utilisateur->photo_profil);
        }

        return response()->json([
            'utilisateur' => $utilisateur,
            'token'       => $token,
        ]);
    }

    // POST /api/auth/logout
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Déconnecté avec succès.']);
    }

    // GET /api/auth/me
    public function me(Request $request): JsonResponse
    {
        $u = $request->user();

        $relations = match ($u->role) {
            'medecin' => ['medecin.specialite', 'medecin.region'],
            'patient' => ['patient'],
            default   => [],
        };

        $u->load($relations);

        // ✅ URL complète de la photo
        if ($u->photo_profil) {
            $u->photo_profil = asset('storage/' . $u->photo_profil);
        }

        return response()->json($u);
    }

    // PUT /api/auth/profile
    public function updateProfile(Request $request): JsonResponse
    {
        $u = $request->user();

        $data = $request->validate([
            'nom'       => 'sometimes|string|max:100',
            'prenom'    => 'sometimes|string|max:100',
            'telephone' => 'sometimes|string|max:20',
            'adresse'   => 'sometimes|string|max:255',
            'civilite'  => 'sometimes|in:M.,Mme',
        ]);

        if ($request->hasFile('photo_profil')) {
            $path = $request->file('photo_profil')->store('photos', 'public');
            $data['photo_profil'] = $path;
        }

        $u->update($data);

        // ✅ URL complète de la photo
        $u = $u->fresh();
        if ($u->photo_profil) {
            $u->photo_profil = asset('storage/' . $u->photo_profil);
        }

        return response()->json($u);
    }
}