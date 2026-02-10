<?php

namespace App\Models\Collection;

use Illuminate\Database\Eloquent\Model;

class CollectInvoice extends Model
{
    protected $table = 'fs_collect_invoices';

    protected $primaryKey = 'id';

    protected $guarded = ['id'];
}
