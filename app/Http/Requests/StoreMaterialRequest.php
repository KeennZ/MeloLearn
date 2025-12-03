<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Hanya guru yang boleh, dan harus upload di kategori keahliannya
        $user = $this->user();
        if (!$user || $user->role !== 'guru') return false;

        $categoryId = $this->input('category_id');
        // tabel kategori kamu: 'category' (tunggal), pivot: 'category_user'
        return $categoryId && $user->categories()->whereKey($categoryId)->exists();
    }

    public function rules(): array
    {
        return [
            'title'       => 'required|string|max:200',
            'content'     => 'nullable|string',
            'category_id' => 'required|exists:category,id', // perhatikan: 'category' (tabel tunggal)
            'visibility'  => 'nullable|in:draft,published',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'Judul wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists'   => 'Kategori tidak valid.',
            'visibility.in'        => 'Status tidak valid.',
        ];
    }
}
