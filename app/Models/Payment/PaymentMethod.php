<?php

namespace App\Models\Payment;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PaymentMethod extends Model
{
    use HasFactory;

    const CASH_PAYMENT_METHOD = 1;

    protected $table = "t_lkp_payment_methods";
    protected $primaryKey = "payment_method_id";


    public function details(): HasMany
    {
        return $this->hasMany(PaymentMethodDetail::class, 'payment_method_id', 'payment_method_id')
            ->select('payment_method_id', 'child_pay_method_id');
    }
}
