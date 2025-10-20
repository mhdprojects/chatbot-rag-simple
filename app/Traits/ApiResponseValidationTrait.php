<?php

namespace App\Traits;

use Illuminate\Http\Exceptions\HttpResponseException;

trait ApiResponseValidationTrait{

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator){
        $errors = collect($validator->errors())->map(function ($error, $key) {
            return [
                'message' => $error[0]
            ];
        });

        throw new HttpResponseException(response()->json([
            'status'    => false,
            'message'   => $errors->first()['message'],
            'errors'    => $errors->values()
        ], 422));
    }
}
