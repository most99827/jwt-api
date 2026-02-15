<?php

namespace App\Models\Payment;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PaymentMethodDetail extends Model
{
    use HasFactory;

    protected $table = "t_lkp_payment_method_det";
    protected $primaryKey = "payment_method_id";

    public function childMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class, 'child_pay_method_id', 'payment_method_id')
            ->select(
                'payment_method_id',
                'payment_method_name',
                'reference_number_enabled',
                'change_enabled_flag',
                'is_visa',
                'bank_transfer_enabled'
            );
    }
}
