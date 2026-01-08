<?php

namespace App\Http\Controllers\API\DataTable;

use App\DataTables\SelectDataTableService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class DataTableController extends Controller
{
    public function getData(string $prefix): JsonResponse
    {
        $dataTables = SelectDataTableService::setServiceDataTable($prefix);
        return $dataTables->getAllData();
    }
}
