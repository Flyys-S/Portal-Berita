<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        $article = $this->route('article');

        return $article && ($this->user()?->can('update', $article) ?? false);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'excerpt' => ['required', 'string', 'max:600'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'thumbnail_caption' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:20'],
            'tags' => ['nullable', 'string', 'max:255'],
            'action' => ['required', 'in:draft,pending'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul artikel wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'excerpt.required' => 'Ringkasan artikel wajib diisi.',
            'thumbnail.image' => 'Gambar sampul harus berupa file gambar.',
            'thumbnail.mimes' => 'Format gambar sampul harus JPG atau PNG.',
            'thumbnail.max' => 'Ukuran gambar sampul maksimal 5 MB.',
            'content.required' => 'Isi artikel tidak boleh kosong.',
            'content.min' => 'Isi artikel minimal 20 karakter.',
        ];
    }
}
