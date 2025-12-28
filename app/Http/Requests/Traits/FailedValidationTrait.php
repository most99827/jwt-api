<?php

namespace App\Http\Requests\Traits;

use App\Services\HelperClasses\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

trait FailedValidationTrait
{
    public function failedValidation(Validator $validator)
    {
        if ($this->is('api/*')) {
            $r = ApiResponse::sendResponse($validator->errors(), 'Validation Errors', 422);
            Throw new ValidationException($validator, $r);
        } else {
            $exception = $validator->getException();

            throw (new $exception($validator))
                        ->errorBag($this->errorBag)
                        ->redirectTo($this->getRedirectUrl());
        }
    }

}
