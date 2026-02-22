<?php

namespace App\Repositories\Payment;

use App\Models\Payment\PaymentMethod;
use App\Interfaces\Payment\PaymentRepositoryInterface;

class PaymentRepository implements PaymentRepositoryInterface
{
    public function loadPaymentMethods()
    {
        return PaymentMethod::query()->with('details.childMethod')->where('active_flag',1)->get();
    }
}
