<?php

declare(strict_types=1);

namespace App\DataTables;

use App\DataTables\Requests\ViewRequestsDataTable;
use App\DataTables\Inventory\VanStockDataTable;
use App\DataTables\Visits\CollectionVisitDataTable;
use App\DataTables\Visits\CollectionVisitLinesDataTable;
use App\DataTables\Visits\OrderReturnVisitDataDataTable;
use App\DataTables\Visits\VisitMainDataTable;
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
            'view-requests' => ViewRequestsDataTable::class,
            'products' => ProductDataTable::class,
            'visit' => VisitMainDataTable::class,
            'order-return-visit-data' => OrderReturnVisitDataDataTable::class,
            'collection-visit' => CollectionVisitDataTable::class,
            'collection-visit-lines' => CollectionVisitLinesDataTable::class,
        ];

        if (array_key_exists($prefixLower, $services)) {
            return app($services[$prefixLower]);
        }

        throw new Exception("Unknown service for prefix: $prefixLower");
    }
}
