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
            'collections'                   => new CollectionsReportService(),
            'invoice'                       => new InvoiceReportService(),
            'van-stock'                     => new VanStockReportService(),
            'sales-order'                   => new SalesOrderReportService($type),
            default                         => throw new Exception('Service not found'),
        };
    }
}
