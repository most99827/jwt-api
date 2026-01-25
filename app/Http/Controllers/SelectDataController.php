<?php declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\SelectData\SelectDataSharedLogic;
use App\Services\SelectData\SelectDataService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class SelectDataController extends Controller
{
    private SelectDataSharedLogic $serviceData;

    /**
     * @throws Exception
     */
    public function __construct(Request $request)
    {
        $this->serviceData = SelectDataService::setServiceTable($request->prefix);
    }

    public function getData(): JsonResponse
    {
        return $this->serviceData->getSelectData();
    }
}