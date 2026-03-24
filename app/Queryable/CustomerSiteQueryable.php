<?php

declare(strict_types=1);

namespace App\Queryable;

use App\Enums\OrderCategory;
use App\Enums\VisitStatus;
use App\Models\Collection\Collection;
use App\Models\LkpCustomerSite;
use App\Models\LkpCustomer;
use App\Models\Order\Order;
use App\Models\SalesRoute;
use App\Models\Transaction\Transaction;
use App\Models\Views\VantSockView;
use App\Models\Visit\Visit;
use Carbon\Carbon;
use App\Enums\TDXClass;

class CustomerSiteQueryable
{
    public function getCustomerInfo(int $siteId): LkpCustomerSite
    {
        return LkpCustomerSite::query()
            ->where('site_id', $siteId)
            ->whereHas('customer')
            ->with([
                'customer' => function ($query) {
                    $query->select('customer_id', 'customer_code', 'customer_name', 'class_code', 'credit_limit');
                },
                'lastVisit' => function ($q) {
                    $q->select('fs_sales_visits.created_at', 'fs_sales_visits.site_id');
                },
                'lastOrder' => function ($q) {
                    $q->select('fs_sales_orders.created_at', 'fs_sales_orders.total_amount as order_value', 'fs_sales_orders.site_id');
                }
            ])
            ->select('site_id', 'site_code', 'address', 'city', 'customer_id', 'latitude', 'longitude')
            ->withSum('outstanding as outstanding_amount', 'remain_amount')
            ->first();
    }

    public function getActiveVisit()
    {
        $activeVisit = Visit::query()
            ->select([
                'fs_sales_visits.*',
                'site.address',
                'customer.customer_name',
                'site.city',
            ])
            ->join('fs_i_lkp_customer_sites as site', 'site.site_id', '=', 'fs_sales_visits.site_id')
            ->join('fs_i_lkp_customers as customer', 'customer.customer_id', '=', 'site.customer_id')
            ->where('fs_sales_visits.salesrep_id', auth('api')->user()->salesrep_id)
            ->where('fs_sales_visits.status', VisitStatus::IN_PROGRESS->value)
            ->whereNull('fs_sales_visits.end_date')
            ->first();

        if ($activeVisit) {
            $activeVisit->duration = Carbon::parse($activeVisit->begin_date)
                ->diff(Carbon::now())
                ->format('%H:%I');
        }

        return $activeVisit;
    }

    public function getVisitSummary(int $siteId): array
    {
        $orders = Order::query()
            ->where('site_id', $siteId)
            ->where('salesrep_id', auth('api')->user()->salesrep_id)
            ->whereDate('order_date', now()->toDateString())
            ->selectRaw("
                        SUM(CASE WHEN category = ? THEN 1 ELSE 0 END) as orders_count,
                        SUM(CASE WHEN category = ? THEN 1 ELSE 0 END) as returns_count
                    ", [
                OrderCategory::ORDER->value,
                OrderCategory::RETURN->value
            ])
            ->first();

        $collectionsAmount = Collection::query()
            ->where('site_id', $siteId)
            ->where('salesrep_id', auth('api')->user()->salesrep_id)
            ->whereDate('created_at', now())
            ->sum('amount');


        return [
            'orders_count' => $orders->orders_count ?? 0,
            'collections_count' => $collectionsAmount,
            'returns_count' => $orders->returns_count ?? 0,
        ];
    }

    public function getVisitHistory(int $siteId): array
    {
        $histories = Visit::query()
            ->where('site_id', $siteId)
            ->where('salesrep_id', auth('api')->user()->salesrep_id)
            ->whereNotNull('end_date')
            ->orderByDesc('created_at')
            ->select([
                'is_planned',
                'created_at',
                'begin_date',
                'end_date',
            ])
            ->latest('created_at')
            ->limit(5)
            ->get()
            ->map(function ($history) {
                $history->duration =  Carbon::parse($history->begin_date)
                    ->diff(Carbon::parse($history->end_date))
                    ->format('%H:%I');
                return $history;
            });

        $invoices = Transaction::query()
            ->where('site_id', $siteId)
            ->where('trx_class', TDXClass::INV->value)
            ->where('salesrep_id', auth('api')->user()->salesrep_id)
            ->select('trx_number', 'trx_date', 'currency_code', 'total_amount', 'remain_amount')
            ->latest('created_at')
            ->limit(5)
            ->get();

        $payments = Collection::query()
            ->where('site_id', $siteId)
            ->where('salesrep_id', auth('api')->user()->salesrep_id)
            ->select('receipt_num', 'receipt_date', 'currency_code', 'amount')
            ->latest('created_at')
            ->limit(5)
            ->get();

        return [
            'histories' => $histories,
            'invoices' => $invoices,
            'payments' => $payments
        ];
    }

    public function getOrderCustomerInfo(int $siteId): LkpCustomerSite
    {
        return LkpCustomerSite::query()
            ->where('site_id', $siteId)
            ->whereHas('customer')
            ->with([
                'customer' => function ($query) {
                    $query->select('customer_id', 'price_list_id', 'customer_code', 'customer_name', 'class_code', 'cash_credit', 'credit_limit')
                        ->with([
                            'segment' => function ($q) {
                                $q->select('segment_code', 'price_list_id');
                            }
                        ]);
                }
            ])
            ->select('site_id', 'site_name', 'site_code', 'address', 'city', 'customer_id', 'latitude', 'longitude')
            ->first();
    }

    public function getVanItemsByCustomer(LkpCustomer $customer): \Illuminate\Support\Collection
    {
        $vanStock = VantSockView::query()
            ->forSalesRep()
            ->fromWarehouse()
            ->available();

        if ($customer->price_list_id) {
            return $vanStock->join('fs_customer_prices_v', function ($join) use ($customer) {
                $join->on('v_van_stock.product_id', '=', 'fs_customer_prices_v.product_id')
                    ->on('v_van_stock.warehouse_id', '=', 'fs_customer_prices_v.warehouse_id')
                    ->where('fs_customer_prices_v.customer_id', '=', $customer->customer_id);
            })
                ->select('v_van_stock.*', 'fs_customer_prices_v.unit_price', 'fs_customer_prices_v.currency_code', 'fs_customer_prices_v.price_uom_code', 'fs_customer_prices_v.price_uom_id')
                ->distinct()
                ->get();
        }

        return $vanStock->join('fs_segment_prices_v', function ($join) use ($customer) {
            $join->on('v_van_stock.product_id', '=', 'fs_segment_prices_v.product_id')
                ->on('v_van_stock.warehouse_id', '=', 'fs_segment_prices_v.warehouse_id')
                ->where('fs_segment_prices_v.segment_code', '=', $customer->class_code);
        })
            ->select('v_van_stock.*', 'fs_segment_prices_v.unit_price', 'fs_segment_prices_v.currency_code', 'fs_segment_prices_v.price_uom_code', 'fs_segment_prices_v.price_uom_id')
            ->distinct()
            ->get();
    }

    public function counter(): array
    {
        $progress_visits = Visit::query()
            ->where('salesrep_id', auth('api')->user()->salesrep_id)
            ->where('status', VisitStatus::IN_PROGRESS->value)
            ->whereNull('end_date')
            ->count();

        $completed_visits = Visit::query()
            ->where('fs_sales_visits.salesrep_id', auth('api')->user()->salesrep_id)
            ->where('fs_sales_visits.status', VisitStatus::COMPLETED->value)
            ->join('fs_sales_routes as sales_route', function ($join) {
                $join->on('sales_route.route_id', '=', 'fs_sales_visits.route_id')
                    ->where('sales_route.salesrep_id', '=', auth('api')->user()->salesrep_id)
                    ->where('sales_route.route_name', now()->format('l'))
                    ->where('sales_route.status', 'Y');
            })
            ->whereNotNull('fs_sales_visits.end_date')
            ->whereDate('fs_sales_visits.created_at', Carbon::now()->toDateString())
            ->where('fs_sales_visits.is_planned', 'Y')
            ->distinct('fs_sales_visits.site_id')
            ->count('fs_sales_visits.site_id');

        $scheduled_visits = SalesRoute::query()
            ->where('fs_sales_routes.salesrep_id', auth('api')->user()->salesrep_id)
            ->where('fs_sales_routes.route_name', now()->format('l'))
            ->where('fs_sales_routes.status', 'Y')
            ->join('fs_route_customers as route', function ($join) {
                $join->on('route.route_id', '=', 'fs_sales_routes.route_id')
                    ->where('route.status', 'Y');
            })
            ->select('route.site_id')
            ->count();

        return [
            'progress_visits' => $progress_visits,
            'completed_visits' => $completed_visits,
            'scheduled_visits' => $scheduled_visits,
        ];
    }
}
