<?php
declare(strict_types=1);

namespace App\Repositories\Inventory;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class InventoryRepository
{
    public static function getRequestLines(int $requestId): Collection
    {
        return DB::table('FS_REQUEST_LINES')
            ->distinct()
            ->join('v_products', 'FS_REQUEST_LINES.PRODUCT_ID', '=', 'v_products.PRODUCT_ID')
            ->join('FS_I_LKP_UOMS as pu', 'FS_REQUEST_LINES.PRIMARY_UOM_ID', '=', 'pu.UOM_ID')
            ->join('FS_I_LKP_UOMS as su', 'FS_REQUEST_LINES.SECONDARY_UOM_ID', '=', 'su.UOM_ID')
            ->select(
                'FS_REQUEST_LINES.SECONDARY_QTY',
                'FS_REQUEST_LINES.PRIMARY_QTY',
                'FS_REQUEST_LINES.STATUS',
                'v_products.PRODUCT_NAME',
                'v_products.PRODUCT_CODE',
                'v_products.INV_CATEGORY',
                'v_products.CONVERSION_RATE',
                'v_products.FROM_UOM_CODE',
                'v_products.TO_UOM_CODE',
                'pu.UOM_CODE as PRIMARY_UOM_CODE',
                'su.UOM_CODE as SECONDARY_UOM_CODE'
            )
            ->where('FS_REQUEST_LINES.REQUEST_ID', $requestId)
            ->get();
    }
}
