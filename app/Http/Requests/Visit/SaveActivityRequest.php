<?php

namespace App\Http\Requests\Visit;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use App\DTOs\Visit\VisitActivityData;

class SaveActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id' => 'required|integer|exists:fs_i_lkp_customer_sites,site_id',
            'activity_code' => 'required|string|exists:fs_lkp_sales_activities,activity_code',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $visit = DB::table('fs_sales_visits')
                ->where([
                    'site_id' => $this->site_id,
                    'salesrep_id' => auth('api')->user()->salesrep_id
                ])
                ->whereNull('end_date')
                ->exists();

            if (! $visit) {
                $validator->errors()->add('site_id', ___('Visit not found.'));
                return;
            }
        });
    }

    public function toDto(): VisitActivityData
    {
        return new VisitActivityData(
            siteId: (int) $this->site_id,
            activityCode: $this->activity_code,
            note: $this->note ?? null
        );
    }

//    public function messages(): array
//    {
//        return [
//            'site_id.exists' => ___('Invalid site ID'),
//            'activity_code.exists' => ___('Invalid activity code'),
//        ];
//    }
//    public function attributes(): array
//    {
//        return [
//            'site_id' => ___('Site'),
//            'activity_code' => ___('Activity code'),
//        ];
//    }
}
