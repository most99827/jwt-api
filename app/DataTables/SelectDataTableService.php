<?php

declare(strict_types=1);

namespace App\DataTables;

use App\DataTables\Requests\ViewRequestsDataTable;
use App\DataTables\Inventory\VanStockDataTable;
use App\DataTables\VisitTemp\CollectionVisitDataTable;
use App\DataTables\VisitTemp\CollectionVisitLinesDataTable;
use App\DataTables\VisitTemp\OrderVisitDataTable;
use App\DataTables\VisitTemp\OrderVisitLinesDataTable;
use App\DataTables\VisitTemp\ReturnVisitDataTable;
use App\DataTables\VisitTemp\ReturnVisitLinesDataTable;
use App\DataTables\VisitTemp\VisitMainDataTable;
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
            'collection-visit' => CollectionVisitDataTable::class,
            'collection-visit-lines' => CollectionVisitLinesDataTable::class,
            'order-visit' => OrderVisitDataTable::class,
            'order-visit-lines' => OrderVisitLinesDataTable::class,
            'return-visit' => ReturnVisitDataTable::class,
            'return-visit-lines' => ReturnVisitLinesDataTable::class,
        ];

        if (array_key_exists($prefixLower, $services)) {
            return app($services[$prefixLower]);
        }

        throw new Exception("Unknown service for prefix: $prefixLower");
    }
}
