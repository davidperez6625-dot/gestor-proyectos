<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'status' => ['required', 'in:pendiente,en_progreso,completado'],
            'due_date' => ['required', 'date', 'after_or_equal:today'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
            'assigned_note' => ['nullable', 'string', 'max:255'],
            'files' => ['nullable', 'array'],
            'files.*' => ['file', 'max:5120'], // Máx 5MB por archivo
        ];
    }
}
