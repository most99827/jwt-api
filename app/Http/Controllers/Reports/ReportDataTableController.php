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

    private function setService(string $prefix)
    {
        $type = request()->input('type');
        $this->serviceReport = ReportDataTableService::setServiceReport($prefix, $type);
    }

    public function getReportCount(string $prefix): JsonResponse
    {
        $this->setService($prefix);
        return $this->serviceReport->getReportCount();
    }

    public function getReportData(Request $request, string $prefix, int $limit = 10, int $offset = 0): JsonResponse
    {
        $this->setService($prefix);

        $limit  = (int) $request->input('limit', $limit);
        $offset = (int) $request->input('offset', $offset);

        return $this->serviceReport->getReportData($limit, $offset);
    }
}
