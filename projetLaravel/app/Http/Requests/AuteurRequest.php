<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuteurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['nullable', 'string', 'max:255'],
            'nationalite' => ['nullable', 'string', 'max:100'],
            'date_naissance' => ['nullable', 'date', 'before_or_equal:today'],
            'biographie' => ['nullable', 'string'],
        ];
    }
}
