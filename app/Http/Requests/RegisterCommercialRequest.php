<?php

namespace App\Http\Requests;

use App\Http\Requests\Traits\FailedValidationTrait;
use Illuminate\Foundation\Http\FormRequest;

class RegisterCommercialRequest extends FormRequest
{
    use FailedValidationTrait;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->address_country == 'D4757F05-58D4-451E-A65F-1B5014F796BE') {
            $mobileRule = ['required_if:address_country,D4757F05-58D4-451E-A65F-1B5014F796BE','digits:12', 'regex:/^9665\d{8}$/'];
            $registrationCertificateRule =  ['required_if:address_country,D4757F05-58D4-451E-A65F-1B5014F796BE','numeric' ,'digits:10','unique:t_accounts,organization_number' ];
            $vatNumberRule =  ['required_if:address_country,D4757F05-58D4-451E-A65F-1B5014F796BE','digits:15' , 'unique:t_accounts,vat_number'];
        } else {
            $mobileRule = ['nullable'];
            $registrationCertificateRule = ['nullable'];
            $vatNumberRule = ['nullable'];
        }
        // dd($this->organization_number);
        return [
            'account_type' => ['required', ],
            'addresses_combination' => ['required', ],
            'name_eng' => ['required' , 'unique:t_accounts,account_name' ],
            'customer_name_ar' => ['required' ],
            "preferred_contact" => ['required'],
            'organization_number' => $registrationCertificateRule,
            'vat_number' => $vatNumberRule,
            // 'commercial_payment_terms' => ['required', ],
            'industry_code' => ['nullable'],
            'segmentation' => ['required', ],
            'b2b_b2c_customer' => ['nullable', ],
            'customer_phone' => ['required', 'digits:12' , 'unique:t_accounts,phone','regex:/^9665\d{8}$/'],
            'customer_mobile' => ['required', 'digits:12', 'regex:/^9665\d{8}$/'],
            'customer_fax' => ['nullable', 'digits:12'],
            'customer_email' => ['required', 'email' , 'unique:t_accounts,email' ],
            'password' => ['required', 'min:8', 'confirmed'],
            'password_confirmation' => ['required','min:8'],
            'address_country' => ['required', ],
            'address_region' => ['required', ],
            'address_city' => ['required', ],
            'address_district' => ['required', ],
            'address_street_name_en' => ['required', ],
            'address_street_name_ar' => ['required', ],
            'address_building_no' => ['required', 'digits:4' ],
            'address_postal_code' => ['required', 'digits:5'],
            'additional_no' => ['required', 'digits:4'],
            'address_po_box' => ['nullable', 'digits:5'],
            "address_same_delivery" => ['nullable','in:1,0'],
            'contact_name' => ['required', ],
            'contact_name_ar' => ['required', ],
            'contact_surname' => ['required', ],
            'contact_mobile' => ['required','digits:12', 'regex:/^9665\d{8}$/' ],
            'contact_phone' => ['required','digits:12', 'unique:t_users,phone', 'regex:/^9665\d{8}$/'],
            'contact_mobile2' => $mobileRule,
            'contact_fax' => ['nullable', $this->contact_fax ?'digits:12': '' ],
            'contact_email' => ['required', 'email', 'unique:t_users,email'  ],

            'national_id_file' => ['required', 'max:2000', 'mimes:pdf,jpg,jpeg,png,svg,webp'],
            'vat_certificate_file' => ['required', 'max:2000', 'mimes:pdf,jpg,jpeg,png,svg,webp'],
            'national_address_file' => ['required', 'max:2000', 'mimes:pdf,jpg,jpeg,png,svg,webp'],
        ];
    }
    public function messages()
    {
        return [
            'customer_phone.regex' => 'The customer phone number must start with 9665 and be followed by 8 digits.',
            'contact_phone.regex' => 'The contact phone number must start with 9665 and be followed by 8 digits.',
            'customer_mobile.regex' => 'The customer mobile number must start with 9665 and be followed by 8 digits.',
            'contact_mobile.regex' => 'The contact mobile number must start with 9665 and be followed by 8 digits.',
            'contact_mobile2.regex' => 'The mobile must start with 9665 and be followed by 8 digits.',
        ];
    }
}
