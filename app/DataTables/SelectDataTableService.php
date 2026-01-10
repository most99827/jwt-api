<?php

namespace App\DataTables;

use Exception;
use Illuminate\Http\Request;
use App\DataTables\Inventory\VanStockDataTable;
use App\DataTables\LoadRequests\ManageLoadRequestsDataTable;

class SelectDataTableService
{
    /**
     * Use this method to set service report
     * @param string $prefix
     * @return DataTables
     * @throws Exception
     */
    public static function setServiceDataTable(string $prefix): DataTables
    {
        $prefixLower = strtolower($prefix);

        $services = [
            'van-stock' => VanStockDataTable::class,
            'get-load-requests' => ManageLoadRequestsDataTable::class,
        ];

        if (array_key_exists($prefixLower, $services)) {
            return new $services[$prefixLower](app(Request::class));
        }

        throw new Exception("Unknown service for prefix: {$prefixLower}");
    }
}
