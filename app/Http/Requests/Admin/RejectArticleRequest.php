<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class RejectArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'rejection_note' => ['required', 'string', 'min:5', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'rejection_note.required' => 'Catatan revisi wajib diisi saat mengembalikan artikel.',
            'rejection_note.min' => 'Catatan revisi minimal 5 karakter.',
        ];
    }
}
