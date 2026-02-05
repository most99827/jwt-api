<?php

namespace App\Models\Transaction;

use Illuminate\Database\Eloquent\Model;

class TransactionLine extends Model
{
    protected $table = 'fs_transaction_lines';

    protected $primaryKey = 'trx_line_id';

    protected $guarded = [];
}
