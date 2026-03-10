<?php

namespace App\Http\Requests\Visit\Order;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;
use App\DTOs\Visit\Order\CreateOrderDTO;
use App\Enums\StockSource;
use App\Queryable\CustomerLocationBySiteQueryable;
use App\Services\Location\LocationValidation;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Enums\VanStatus;

class CreateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id'     => ['required', 'numeric'],
            'customer_id' => ['required', 'numeric'],
            'invoice_type' => ['required', 'in:CREDIT,CASH'],
            'currency_code' => ['required', 'string', 'exists:fs_lookups,lookup_code,lookup_type,CURRENCY_CODE'],
            'order_value' => ['required', 'numeric', 'gt:0'],
            'price_list_id' => ['required', 'numeric', 'exists:fs_i_lkp_price_lists,price_list_id'],
            'order_items' => ['required', 'array', 'min:1'],
            'order_items.*.product_id'       => ['required', 'numeric'],
            'order_items.*.ordered_quantity' => ['required', 'numeric', 'gt:0'],
            'order_items.*.ordered_quantity_by_secondary' => ['required', 'numeric', 'gt:0'],
            'order_items.*.unit_price'      => ['required', 'numeric', 'gt:0'],
            'order_items.*.sales_price'      => ['required', 'numeric', 'gt:0'],
            'order_items.*.uom_id'            => ['required', 'numeric'],
            'order_items.*.product_name'      => ['nullable', 'string'],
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

    public function toDTO(): CreateOrderDTO
    {
        return CreateOrderDTO::fromArray($this->validated());
    }

    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            if ($this->validateCustomerRoute($validator) && $this->validateVisitExists($validator)) {
                $this->validateVanStatus($validator);
                $this->validateGeofence($validator);
                $this->validateCreditLimit($validator);
                $this->validateStockAvailability($validator);
                $this->validateCustomerSiteExist($validator);
            }
        });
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

    private function validateCustomerRoute(Validator $validator): bool
    {
        $validCustomer = DB::table('fs_route_customers')
            ->join('fs_sales_routes', 'fs_route_customers.route_id', '=', 'fs_sales_routes.route_id')
            ->where('fs_sales_routes.status', 'Y')
            ->where('fs_route_customers.site_id', $this->site_id)
            ->where('fs_route_customers.customer_id', $this->customer_id)
            ->exists();

        if (! $validCustomer) {
            $validator->errors()->add('site_id', ___('This customer is not assigned to an active route.'));
            return false;
        }

        return true;
    }

    private function validateVisitExists(Validator $validator): bool
    {
        $visit = DB::table('fs_sales_visits')
            ->where([
                'site_id' => $this->site_id,
                'customer_id' => $this->customer_id,
                'salesrep_id' => auth('api')->user()->salesrep_id
            ])
            ->whereNull('end_date')
            ->exists();

        if (! $visit) {
            $validator->errors()->add('site_id', ___('Visit not found.'));
            return false;
        }

        return true;
    }
    private function validateCustomerSiteExist(Validator $validator): bool
    {
        $customerSiteExists = DB::table('fs_rep_customers')->where([
            'site_id'     => $this->site_id,
            'salesrep_id' => auth('api')->user()->salesrep_id,
            'is_active'   => 'Y',
        ])->whereNull('end_date')->exists();

        if (!$customerSiteExists) {
            $validator->errors()->add(
                'site_id',
                ___('This site is either inactive or not assigned to your route.')
            );
            return false;
        }
        return true;
    }

    private function validateCreditLimit(Validator $validator): void
    {
        if ($this->invoice_type !== 'CREDIT') {
            return;
        }

        $creditLimit = DB::table('fs_i_lkp_customers')
            ->where('customer_id', $this->customer_id)
            ->value('credit_limit');

        if ($this->order_value >= $creditLimit) {
            $validator->errors()->add(
                'order_value',
                ___("The order value (:val) must be less than the customer's credit limit (:limit).", [
                    'val' => $this->order_value,
                    'limit' => $creditLimit
                ])
            );
        }
    }

    private function validateStockAvailability(Validator $validator): void
    {
        $orderItems = collect($this->order_items);
        $productIds = $orderItems->pluck('product_id')->unique();
        $uomIds     = $orderItems->pluck('uom_id')->unique();

        $vanStock = DB::table('v_van_stock')
            ->whereIn('product_id', $productIds)
            ->whereIn('prim_uom_id', $uomIds)
            ->where('salesrep_id', auth('api')->user()->salesrep_id)
            ->where('source_code', StockSource::WAREHOUSE->value)
            ->select('product_id', 'prim_uom_id', 'prim_quantity')
            ->get();

        foreach ($orderItems as $index => $item) {
            $productName = isset($item['product_name']) ? '"' . $item['product_name'] . '"' : 'This product';

            $stockRow = $vanStock->first(fn($row) => $row->product_id == $item['product_id'] && $row->prim_uom_id == $item['uom_id']);

            if (! $stockRow) {
                $validator->errors()->add("order_items.$index.product_id", ___(":product is not available in van stock.", ['product' => $productName]));
                continue;
            }

            if ($item['ordered_quantity'] > $stockRow->prim_quantity) {
                $validator->errors()->add(
                    "order_items.$index.ordered_quantity",
                    ___("Requested quantity for :product (:req) exceeds available stock (:avail).", [
                        'product' => $productName,
                        'req' => $item['ordered_quantity'],
                        'avail' => $stockRow->prim_quantity
                    ])
                );
            }
        }
    }
}
