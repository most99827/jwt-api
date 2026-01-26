<?php

namespace App\Http\Controllers\DataTable;

use App\DataTables\SelectDataTableService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DataTableController extends Controller
{
    public function getData(string $prefix): JsonResponse
    {
        $dataTables = SelectDataTableService::setServiceDataTable($prefix);
        return $dataTables->getAllData();
    }
}
