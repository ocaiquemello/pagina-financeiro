<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class TransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'receiver_email' => 'required|email|exists:users,email',
            'amount' => 'required|numeric|min:0.01',
        ];
    }

    public function messages(): array
    {
        return [
            'receiver_email.exists' => 'O destinatário não foi encontrado.',
            'amount.min' => 'O valor da transferência deve ser pelo menos R$ 0,01.',
        ];
    }
}
