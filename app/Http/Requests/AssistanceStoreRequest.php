<?php

namespace App\Http\Requests;

use App\Http\Requests\Traits\FailedValidationTrait;
use Illuminate\Foundation\Http\FormRequest;

class AssistanceStoreRequest extends FormRequest
{
    use FailedValidationTrait;
    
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
            'name'   => ['required', 'string', 'max:255'],
            'email'  => ['required', 'string', 'email', 'max:255'],
            'phone'  => ['required', 'string', 'max:20'],
            'description'=> ['required', 'string', 'max:1000'],
            'vin'=> ['nullable', 'string', 'max:255'],
        ];
    }
}
