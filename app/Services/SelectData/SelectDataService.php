<?php declare(strict_types=1);

namespace App\Services\SelectData;

use App\Services\SelectData\{Customer\AllCustomerSitesSelectData,
    Customer\CustomerSelectData,
    Product\ProductSelectData,
    Invoice\InvoiceSelectData,
    SalesPerson\SalesPersonRequestSelectData,
    Segment\SegmentSelectData};
use Exception;

class SelectDataService
{
    /**
     * Use this method to set a service report
     * @param  string  $prefix
     * @return SelectDataSharedLogic
     * @throws Exception
     */
    public static function setServiceTable(string $prefix): SelectDataSharedLogic
    {
        $prefixLower = strtolower($prefix);
        $services = [
            'products' => ProductSelectData::class,
            'customers' => CustomerSelectData::class,
            'segments' => SegmentSelectData::class,
            'invoices' => InvoiceSelectData::class,
            'salesperson_report' => SalesPersonRequestSelectData::class,
            'customer-sites' => AllCustomerSitesSelectData::class,

        ];

        if (array_key_exists($prefixLower, $services)) {
            return new $services[$prefixLower]();
        }
        throw new Exception("Unknown service for prefix: $prefixLower");
    }
}
