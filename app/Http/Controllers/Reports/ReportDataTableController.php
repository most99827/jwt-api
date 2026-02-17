<?php declare(strict_types=1);

namespace App\Http\Controllers\Reports;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\Reports\ReportDataTableService;
use App\Services\Reports\ReportDataTableSharedLogic;

class ReportDataTableController extends Controller
{
    private ReportDataTableSharedLogic $serviceReport;
    
    public function __construct(Request $request)
    {
        $this->serviceReport = ReportDataTableService::setServiceReport($request->prefix);
    }

    public function getReportCount(): JsonResponse
    {
        return $this->serviceReport->getReportCount();
    }

    public function getReportData(string $prefix, int $limit = 100, int $offset = 0): JsonResponse
    {
        return $this->serviceReport->getReportData($limit, $offset);
    }
}
