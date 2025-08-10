<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $bookId = $this->route('book') ?? $this->input('id');

        return [
            'bookname' => 'required|string|max:255',
            'isbn' => 'required|string|max:13|unique:books,isbn,' . $bookId,
            'category_id' => 'required|exists:categories,id',
            'author_id' => 'required|exists:authors,id',
            'status' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'bookname.required' => 'Nama buku wajib diisi.',
            'bookname.max' => 'Nama buku maksimal 255 karakter.',
            'isbn.required' => 'ISBN wajib diisi.',
            'isbn.unique' => 'ISBN sudah digunakan.',
            'isbn.max' => 'ISBN maksimal 13 karakter.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
            'author_id.required' => 'Penulis wajib dipilih.',
            'author_id.exists' => 'Penulis tidak valid.',
        ];
    }
}
