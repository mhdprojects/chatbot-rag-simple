<?php

namespace App\Http\Requests;

use App\Traits\ApiResponseValidationTrait;
use Illuminate\Foundation\Http\FormRequest;

class ChatTestingRequest extends FormRequest{
    use ApiResponseValidationTrait;


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'conversation_id' => 'required|string|exists:conversations,id',
            'sender' => 'required|string',
            'text' => 'required|string',
        ];
    }
}
