<?php

namespace App\Models\Transaction;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'fs_transactions';

    protected $primaryKey = 'transaction_id';

    protected $guarded = [];
}
