<?php

namespace App\Interfaces\Payment;

interface PaymentRepositoryInterface
{
    public function loadPaymentMethods();
}
