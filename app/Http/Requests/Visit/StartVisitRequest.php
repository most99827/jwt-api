<?php

namespace App\Http\Requests\Visit;

use App\Enums\VanStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Validation\Validator;
use App\Queryable\CustomerLocationBySiteQueryable;
use App\Services\Location\LocationValidation;

class StartVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id' => ['required', 'numeric', 'exists:fs_i_lkp_customer_sites,site_id'],
            'customer_id' => ['required', 'numeric', 'exists:fs_i_lkp_customer_sites,customer_id'],
            'is_planned' => ['required', 'in:Y,N'],
            'route_id' => ['nullable', 'numeric', Rule::exists('fs_sales_routes', 'route_id')->where('status', 'Y')->where('salesrep_id', auth('api')->user()->salesrep_id)],
            'salesperson_lat' => [
                Rule::requiredIf(fn() => config('location.service_active')),
                'nullable',
                'numeric',
                'between:-90,90'
            ],

            'salesperson_lon' => [
                Rule::requiredIf(fn() => config('location.service_active')),
                'nullable',
                'numeric',
                'between:-180,180'
            ],
        ];
    }

    public function withValidator(Validator $validator)
    {
        $validator->after(
            function ($validator) {
                $this->validateGeofence($validator);
                $this->validateVanStatus($validator);

                $hasOpenVisit = DB::table('fs_sales_visits')
                    ->whereNull('end_date')
                    ->where('salesrep_id', auth('api')->user()->salesrep_id)
                    ->where(function ($q) {
                        $q->where('site_id', '!=', $this->site_id)
                            ->orWhere('customer_id', '!=', $this->customer_id);
                    })
                    ->exists();

                if ($hasOpenVisit) {
                    $validator->errors()->add('route_id', ___('You have an active visit, please end it before starting a new one.'));
                }

                $is_planned = $this->input('is_planned');
                if ($is_planned == 'N') {
                    $count = DB::table('fs_sales_visits')
                        ->where('is_planned', $is_planned)
                        ->whereNotNull('end_date')
                        ->whereDate('created_at', Carbon::now()->toDateString())
                        ->where('salesrep_id', auth('api')->user()->salesrep_id)
                        ->count();

                    if ($count >= config('app.max_unplanned_visits')) {
                        $validator->errors()->add('is_planned', ___('You have already reached the maximum number of unplanned visits for today'));
                    }
                }
            }
        );
    }

    private function validateGeofence(Validator $validator): void
    {
        if (!config('location.service_active')) {
            return;
        }

        $customerLocationQueryable = app(CustomerLocationBySiteQueryable::class);
        $locationValidation = app(LocationValidation::class);

        $customerSite = $customerLocationQueryable->firstOrFail(siteId: $this->integer('site_id'));

        $isWithin = $locationValidation->isWithinGeofence(
            salespersonLat: (float) $this->salesperson_lat,
            salespersonLon: (float) $this->salesperson_lon,
            customerLat: $customerSite->getAttribute('latitude'),
            customerLon: $customerSite->getAttribute('longitude'),
        );

        if (!$isWithin) {
            $validator->errors()->add('salesperson_lat', ___('Your Location is not within geofence of customer!'));
        }
    }

    private function validateVanStatus(Validator $validator): void
    {
        $van = Auth::user()->van;

        if (!$van) {
            $validator->errors()->add('van', ___('You do not have a van.'));
            return;
        }

        if (Auth::user()?->van?->lookupVan?->van_status !== VanStatus::ASSIGNED->value) {
            $validator->errors()->add('van', ___('Van status must be assigned.'));
            return;
        }
    }
}
