<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UomConversion extends Model
{
    //
    protected $table = 'fs_i_lkp_uom_convers';
    protected $primaryKey = 'conversion_id';

    public static function getUniqueUomsForProduct($productId)
    {
        $toCodes = static::query()
            ->where('product_id', $productId)
            ->select('to_uom_code');

        $fromCodes = static::query()
            ->where('product_id', $productId)
            ->select('from_uom_code');

        $allCodes = $toCodes->union($fromCodes);

        return Uom::query()
            ->whereIn('uom_code', $allCodes)
            ->select('uom_code', 'uom_id as conversion_id')
            ->distinct()
            ->get();
    }
}
