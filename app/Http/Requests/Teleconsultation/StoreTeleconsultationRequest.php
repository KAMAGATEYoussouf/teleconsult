<?php

namespace App\Http\Requests\Teleconsultation;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeleconsultationRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'diagnostic'  => 'nullable|string',
            'notes'       => 'nullable|string',
            'conseils'    => 'nullable|string',
            'montant'     => 'nullable|numeric|min:0',
            'ordonnances' => 'nullable|array',
            'ordonnances.*.liste_medicaments'   => 'required_with:ordonnances|array',
            'ordonnances.*.liste_medicaments.*.nom'          => 'required|string|max:255',
            'ordonnances.*.liste_medicaments.*.dosage'       => 'nullable|string|max:255',
            'ordonnances.*.liste_medicaments.*.duree'        => 'nullable|string|max:100',
            'ordonnances.*.liste_medicaments.*.instructions' => 'nullable|string',
        ];
    }
}
