<?php

namespace App\Http\Requests\Traits;

use App\Services\HelperClasses\ApiResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

trait FailedValidationTrait
{
    public function failedValidation(Validator $validator)
    {
        if ($this->is('api/*')) {
            $r = ApiResponse::sendResponse($validator->errors(), ___('Validation Errors'), 422);
            throw new ValidationException($validator, $r);
        } else {
            throw (new ValidationException($validator))
                ->errorBag($this->errorBag)
                ->redirectTo($this->getRedirectUrl());
        }
    }
}
