<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LogoutRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'refresh_token' => ['nullable', 'string', 'min:20'],
        ];
    }

    public function messages()
    {
        return [
            'refresh_token.string' => 'o refresh token deve ser uma string.',
            'refresh_token.min' => 'o refresh token deve ter pelo menos 20 caracteres.',
        ];
    }
}
