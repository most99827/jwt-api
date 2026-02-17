<?php

namespace App\Models\SalesPerson;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerSiteLookup extends Model
{
    use HasFactory;

    protected $table = 'FS_I_LKP_CUSTOMER_SITES';
    protected $primaryKey = 'site_id';
    public $timestamps = false;


    public static function getCities()
    {
        return self::distinct()->pluck('city', 'city');
    }

}
