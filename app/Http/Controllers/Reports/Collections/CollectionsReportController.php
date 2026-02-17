<?php

namespace App\Http\Controllers\Reports\Collections;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CollectionsReportController extends Controller
{
    public function __invoke(Request $request, string $type = 'visits-collection')
    {
        $prefix = $type;
        $title = $type === 'visits-collection-invoices'
            ? 'Collections Invoices Report'
            : 'Collection Report';

        return view('reports.visit-collections.index', compact('title', 'prefix'));
    }
}
