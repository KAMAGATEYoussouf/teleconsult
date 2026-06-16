<?php

namespace App\Http\Requests\Appointment;

use Illuminate\Foundation\Http\FormRequest;

class StoreRendezVousRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'medecin_id' => 'required|exists:medecins,id',
            'date_heure' => 'required|date|after:now',
            'motif'      => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'medecin_id.exists' => 'Médecin introuvable.',
            'date_heure.after'  => 'La date doit être dans le futur.',
        ];
    }
}
