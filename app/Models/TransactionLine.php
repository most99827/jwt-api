<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionLine extends Model
{
    protected $table = 'fs_transaction_lines';

    protected $primaryKey = 'trx_line_id';

    protected $guarded = ['trx_line_id'];
}
