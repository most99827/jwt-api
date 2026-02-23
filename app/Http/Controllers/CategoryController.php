<?php declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;


class CategoryController extends Controller
{
    public function __invoke()
    {
       return $this->sendResponse(data: DB::table('FS_I_LKP_PRODUCTS')
           ->distinct()
           ->select('inv_category')
           ->groupBy('inv_category')
           ->get());
    }
}