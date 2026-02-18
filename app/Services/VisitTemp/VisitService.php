<?php

namespace App\Services\VisitTemp;

use Illuminate\Support\Facades\DB;

class VisitService
{
    public function find($visitId)
    {
        return DB::table('fs_sales_visits')
            ->select(
                'fs_sales_visits.visit_id',
                'fs_sales_routes.route_name',
                'fs_i_lkp_salesreps.salesrep_name',
                'fs_i_lkp_customers.customer_name',
                'fs_i_lkp_customer_sites.site_name',
                'fs_i_lkp_customer_sites.address as site_address',
                'fs_i_lkp_customer_sites.city as site_city',
                'fs_sales_visits.begin_date',
                'fs_sales_visits.end_date',
                'fs_sales_visits.status as visit_status',
                'fs_sales_visits.notes as visit_notes',
                'fs_sales_visits.created_at as visit_created_at',
                'fs_sales_visits.updated_at as visit_updated_at',
                'creator_salesrep.salesrep_name as visit_created_by',
                'updater_salesrep.salesrep_name as visit_updated_by'
            )
            ->join('fs_i_lkp_salesreps', 'fs_sales_visits.salesrep_id', '=', 'fs_i_lkp_salesreps.salesrep_id')

            ->leftJoin('fs_van_salesreps', function ($join) {
                $join->on('fs_van_salesreps.salesrep_id', '=', 'fs_sales_visits.salesrep_id')
                    ->where('fs_van_salesreps.is_active', 'Y');
            })

            ->leftJoin('fs_sales_routes', function ($join) {
                $join->on('fs_sales_visits.route_id', '=', 'fs_sales_routes.route_id')
                    ->on('fs_sales_routes.salesrep_id', '=', 'fs_i_lkp_salesreps.salesrep_id');
            })

            ->join('fs_i_lkp_customers', 'fs_sales_visits.customer_id', '=', 'fs_i_lkp_customers.customer_id')
            ->leftJoin('fs_i_lkp_customer_sites', 'fs_sales_visits.site_id', '=', 'fs_i_lkp_customer_sites.site_id')

            ->leftJoin('t_users as creator', 'fs_sales_visits.created_by', '=', 'creator.user_id')
            ->leftJoin('t_users as updater', 'fs_sales_visits.updated_by', '=', 'updater.user_id')

            ->leftJoin('fs_i_lkp_salesreps as creator_salesrep', 'creator.salesrep_id', '=', 'creator_salesrep.salesrep_id')
            ->leftJoin('fs_i_lkp_salesreps as updater_salesrep', 'updater.salesrep_id', '=', 'updater_salesrep.salesrep_id')

            ->where('fs_sales_visits.visit_id', $visitId)
            ->first();
    }

    public function findOrderVisit($orderId)
    {
        return DB::table('fs_sales_visits')
            ->select(
                    'fs_sales_visits.visit_id',
                    'fs_sales_orders.order_id',
                    'fs_i_lkp_price_lists.list_name',
                    'fs_i_lkp_salesreps.salesrep_name',
                    'fs_i_lkp_customers.customer_name',
                    'fs_i_lkp_customer_sites.site_name',
                    'fs_i_lkp_customer_sites.address as site_address',
                    'fs_i_lkp_customer_sites.city as site_city',
                    'fs_sales_orders.order_date',
                    'fs_sales_orders.category',
                    'fs_sales_orders.status as order_status',
                    'fs_sales_orders.total_amount',
                    'fs_sales_orders.order_number',
                    'fs_sales_orders.created_at as visit_created_at',
                    'fs_sales_orders.updated_at as visit_updated_at',
                    'creator_salesrep.salesrep_name as visit_created_by',
                    'updater_salesrep.salesrep_name as visit_updated_by'
            )
            ->join('fs_visit_activities', 'fs_sales_visits.visit_id', '=', 'fs_visit_activities.visit_id')
            ->join('fs_sales_orders', function ($join) {
                $join->on('fs_visit_activities.module_id', '=', 'fs_sales_orders.order_id')
                    ->where('fs_visit_activities.module_code', '=', 'ORDER');
            })
            ->join('fs_i_lkp_price_lists', 'fs_sales_orders.price_list_id', '=', 'fs_i_lkp_price_lists.price_list_id')
            ->join('fs_i_lkp_salesreps', 'fs_sales_orders.salesrep_id', '=', 'fs_i_lkp_salesreps.salesrep_id')
            ->join('fs_i_lkp_customers', 'fs_sales_orders.customer_id', '=', 'fs_i_lkp_customers.customer_id')
            ->leftJoin('fs_i_lkp_customer_sites', 'fs_sales_orders.site_id', '=', 'fs_i_lkp_customer_sites.site_id')

            ->leftJoin('t_users as creator', 'fs_sales_visits.created_by', '=', 'creator.user_id')
            ->leftJoin('t_users as updater', 'fs_sales_visits.updated_by', '=', 'updater.user_id')

            ->leftJoin('fs_i_lkp_salesreps as creator_salesrep', 'creator.salesrep_id', '=', 'creator_salesrep.salesrep_id')
            ->leftJoin('fs_i_lkp_salesreps as updater_salesrep', 'updater.salesrep_id', '=', 'updater_salesrep.salesrep_id')
            ->where('fs_sales_orders.order_id', $orderId)
            ->first();
    }

    public function findReturnOrderVisit($orderId)
    {
        return DB::table('fs_sales_visits')
            ->select(
                'fs_sales_visits.visit_id',
                'fs_sales_orders.order_id',
                'fs_i_lkp_price_lists.list_name',
                'fs_i_lkp_salesreps.salesrep_name',
                'fs_i_lkp_customers.customer_name',
                'fs_i_lkp_customer_sites.site_name',
                'fs_i_lkp_customer_sites.address as site_address',
                'fs_i_lkp_customer_sites.city as site_city',
                'fs_sales_orders.order_date',
                'fs_sales_orders.category',
                'fs_sales_orders.status as order_status',
                'fs_sales_orders.total_amount',
                'fs_sales_orders.order_number',
                'fs_sales_orders.created_at as visit_created_at',
                'fs_sales_orders.updated_at as visit_updated_at',
                'creator_salesrep.salesrep_name as visit_created_by',
                'updater_salesrep.salesrep_name as visit_updated_by'
            )
            ->join('fs_visit_activities', 'fs_sales_visits.visit_id', '=', 'fs_visit_activities.visit_id')
            ->join('fs_sales_orders', function ($join) {
                $join->on('fs_visit_activities.module_id', '=', 'fs_sales_orders.order_id')
                    ->where('fs_visit_activities.module_code', '=', 'RETURN');
            })
            ->join('fs_i_lkp_price_lists', 'fs_sales_orders.price_list_id', '=', 'fs_i_lkp_price_lists.price_list_id')
            ->join('fs_i_lkp_salesreps', 'fs_sales_orders.salesrep_id', '=', 'fs_i_lkp_salesreps.salesrep_id')
            ->join('fs_i_lkp_customers', 'fs_sales_orders.customer_id', '=', 'fs_i_lkp_customers.customer_id')
            ->leftJoin('fs_i_lkp_customer_sites', 'fs_sales_orders.site_id', '=', 'fs_i_lkp_customer_sites.site_id')

            ->leftJoin('t_users as creator', 'fs_sales_visits.created_by', '=', 'creator.user_id')
            ->leftJoin('t_users as updater', 'fs_sales_visits.updated_by', '=', 'updater.user_id')

            ->leftJoin('fs_i_lkp_salesreps as creator_salesrep', 'creator.salesrep_id', '=', 'creator_salesrep.salesrep_id')
            ->leftJoin('fs_i_lkp_salesreps as updater_salesrep', 'updater.salesrep_id', '=', 'updater_salesrep.salesrep_id')
            ->where('fs_sales_orders.order_id', $orderId)
            ->first();
    }

    public function findCollectionVisit($collectionId)
    {
        return DB::table('fs_sales_visits')
            ->select(
                'fs_sales_visits.visit_id',
                'fs_collections.receipt_id',
                'fs_collections.receipt_num',
                'fs_i_lkp_salesreps.salesrep_name',
                'fs_i_lkp_customers.customer_name',
                'fs_i_lkp_customer_sites.site_name',
                'fs_i_lkp_customer_sites.address as site_address',
                'fs_i_lkp_customer_sites.city as site_city',
                'fs_collections.receipt_date',
                'fs_collections.currency_code',
                'fs_collections.amount',
                'fs_collections.created_at as collection_created_at',
                'fs_collections.updated_at as collection_updated_at',
                'creator_salesrep.salesrep_name as collection_created_by',
                'updater_salesrep.salesrep_name as collection_updated_by',
            )

            ->join('fs_visit_activities', 'fs_sales_visits.visit_id', '=', 'fs_visit_activities.visit_id')
            ->join('fs_collections', function ($join) {
                $join->on('fs_visit_activities.module_id', '=', 'fs_collections.receipt_id')
                    ->where('fs_visit_activities.module_code', '=', 'COLLECTION');
            })
            ->join('fs_i_lkp_salesreps', 'fs_collections.salesrep_id', '=', 'fs_i_lkp_salesreps.salesrep_id')
            ->join('fs_i_lkp_customers', 'fs_collections.customer_id', '=', 'fs_i_lkp_customers.customer_id')
            ->leftJoin('fs_i_lkp_customer_sites', 'fs_collections.site_id', '=', 'fs_i_lkp_customer_sites.site_id')

            ->leftJoin('t_users as creator', 'fs_sales_visits.created_by', '=', 'creator.user_id')
            ->leftJoin('t_users as updater', 'fs_sales_visits.updated_by', '=', 'updater.user_id')

            ->leftJoin('fs_i_lkp_salesreps as creator_salesrep', 'creator.salesrep_id', '=', 'creator_salesrep.salesrep_id')
            ->leftJoin('fs_i_lkp_salesreps as updater_salesrep', 'updater.salesrep_id', '=', 'updater_salesrep.salesrep_id')
            ->where('fs_collections.receipt_id', $collectionId)
            ->first();
    }
}
