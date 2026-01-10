<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RefreshRequest extends FormRequest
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
            'refresh_token' => ['required', 'string', 'min:20'],
            'device_name' => ['required', 'string', 'max:64'],
        ];
    }

    public function messages(): array
    {
        return [
            'refresh_token.required' => 'O refresh token é obrigatório.',
            'refresh_token.string' => 'O refresh token deve ser uma string.',
            'refresh_token.min' => 'O refresh token deve ter pelo menos :min caracteres.',

            'device_name.required' => 'O device name é obrigatório.',
            'device_name.string' => 'O device name deve ser uma string.',
            'device_name.max' => 'O device name não pode ter mais de 64 caracteres.',
        ];
    }
}
