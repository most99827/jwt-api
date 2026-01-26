<?php declare(strict_types=1);

namespace App\DataTables;

use App\DataTables\LoadRequests\ViewRequestsDataTable;
use App\DataTables\Inventory\VanStockDataTable;
use Illuminate\Http\Request;
use Exception;

class SelectDataTableService
{
    /**
     * Use this method to set a service report
     * @param string $prefix
     * @return DataTables
     * @throws Exception
     */
    public static function setServiceDataTable(string $prefix): DataTables
    {
        $prefixLower = strtolower($prefix);

        $services = [
            'van-stock' => VanStockDataTable::class,
            'get-load-requests' => ViewRequestsDataTable::class,
            'products' => ProductDataTable::class,
        ];

        if (array_key_exists($prefixLower, $services)) {
            return new $services[$prefixLower](app(Request::class));
        }

        throw new Exception("Unknown service for prefix: $prefixLower");
    }
}
