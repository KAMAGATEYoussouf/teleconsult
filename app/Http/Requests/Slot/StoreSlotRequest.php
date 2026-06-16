<?php

namespace App\Http\Requests\Slot;

use Illuminate\Foundation\Http\FormRequest;

class StoreSlotRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'date_heure' => 'required|date|after:now',
            'duree'      => 'nullable|integer|min:15|max:120',
        ];
    }

    public function messages(): array
    {
        return [
            'date_heure.after' => 'Le créneau doit être dans le futur.',
        ];
    }
}
