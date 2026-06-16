<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterMedecinRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'nom'            => 'required|string|max:100',
            'prenom'         => 'required|string|max:100',
            'email'          => 'required|email|unique:utilisateurs,email',
            'mot_de_passe'   => 'required|string|min:8|confirmed',
            'telephone'      => 'nullable|string|max:20',
            'date_naissance' => 'nullable|date|before:today',
            'civilite'       => 'nullable|in:M.,Mme',
            'adresse'        => 'nullable|string|max:255',
            'numero_ordre'   => 'required|string|unique:medecins,numero_ordre',
            'specialite_id'  => 'required|exists:specialites,id',
            'region_id'      => 'required|exists:regions,id',
            'photo_profil'   => 'nullable|image|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique'          => 'Cet email est déjà utilisé.',
            'numero_ordre.unique'   => 'Ce numéro d\'ordre est déjà enregistré.',
            'specialite_id.exists'  => 'Spécialité invalide.',
            'region_id.exists'      => 'Région invalide.',
        ];
    }
}
