<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:100'],
            'fichier' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'client_id' => ['nullable', Rule::exists('utilisateurs', 'id')],
            'auditeur_id' => ['nullable', Rule::exists('utilisateurs', 'id')],
        ];
    }
}
