<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EditeurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $editeur = $this->route('editeur');

        return [
            'nom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('editeurs', 'nom')->ignore($editeur),
            ],
            'ville' => ['nullable', 'string', 'max:255'],
            'site_web' => ['nullable', 'url', 'max:255'],
        ];
    }
}
