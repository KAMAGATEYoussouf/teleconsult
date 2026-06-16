<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterPatientRequest extends FormRequest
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
            'genre'          => 'nullable|in:homme,femme',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique'             => 'Cet email est déjà utilisé.',
            'mot_de_passe.min'         => 'Le mot de passe doit contenir au moins 8 caractères.',
            'mot_de_passe.confirmed'   => 'Les mots de passe ne correspondent pas.',
        ];
    }
}
