<?php

namespace App\Services\Reports;

use App\Services\Reports\Invoice\InvoiceReportService;
use App\Services\Reports\SalesOrder\SalesOrderReportService;
use App\Services\Reports\SalesRequest\SalesRequestLinesReportService;
use App\Services\Reports\VanStock\VanStockReportService;
use App\Services\Reports\VanStock\VanStockTransactionReportService;
use App\Services\Reports\SalesRequest\SalesRequestReportService;
use App\Services\Reports\VanStock\VanStockOnHandReportService;
use App\Services\Reports\Visits\VisitsReportService;
use App\Services\Reports\Vans\VansReportService;
use App\Services\Reports\Collection\CollectionsReportService;
use Exception;

class ReportDataTableService
{
    /**
     * Use this method to set service report
     * @param string $prefix
     * @return ReportDataTableSharedLogic
     * @throws Exception
     */
    public static function setServiceReport(string $prefix, ?string $type = null): ReportDataTableSharedLogic
    {
        return match (strtolower($prefix)) {
            'van-stock-on-hand'             => new VanStockOnHandReportService(),
            'load-request'                  => new SalesRequestReportService('load-request'),
            'unload-request'                => new SalesRequestReportService('unload-request'),
            'direct-load-request'           => new SalesRequestReportService('direct-load-request'),
            'full-direct-unload-request'    => new SalesRequestReportService('full-direct-unload-request'),
            'load-request-lines'            => new SalesRequestLinesReportService('load-request-lines'),
            'unload-request-lines'          => new SalesRequestLinesReportService('unload-request-lines'),
            'direct-load-request-lines'     => new SalesRequestLinesReportService('direct-load-request-lines'),
            'full-direct-unload-request-lines' => new SalesRequestLinesReportService('full-direct-unload-request-lines'),
            'van-stock-transaction'         => new VanStockTransactionReportService(),
            'visits-report'                 => new VisitsReportService('visits-report'),
            'visits-order'                  => new VisitsReportService('visits-order'),
            'visits-return'                 => new VisitsReportService('visits-return'),
            'visits-order-products'         => new VisitsReportService('visits-order-products'),
            'visits-return-products'        => new VisitsReportService('visits-return-products'),
            'visits-collection'             => new CollectionsReportService('visits-collection'),
            'visits-collection-invoices'    => new CollectionsReportService('visits-collection-invoices'),
            'vans-report'                   => new VansReportService('vans-report'),
            'van-assignment-history'        => new VansReportService('van-assignment-history'),
            'van-status-history'            => new VansReportService('van-status-history'),
            'collections'                   => new CollectionsReportService(),
            'invoice'                       => new InvoiceReportService(),
            'van-stock'                     => new VanStockReportService(),
            'sales-order'                   => new SalesOrderReportService($type),
            default                         => throw new Exception('Service not found'),
        };
    }
}
