<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLiburuaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'izenburua' => 'required|string|max:255',
            'isbn' => ['required', 'string', 'max:13', Rule::unique('liburuak')->ignore($this->route('liburua'))],
            'orrialdeak' => 'required|integer|min:1',
            'prezioa' => 'required|numeric|min:0',
            'eskuragarri' => 'required|boolean',
            'generoa_id' => 'required|exists:generoak,id',
            'egilea_id' => 'required|exists:egileak,id',
            'azala' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }
}
