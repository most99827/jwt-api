<?php

namespace App\Services\Payment;

use App\Interfaces\Payment\PaymentRepositoryInterface;

class PaymentService
{
    private PaymentRepositoryInterface $paymentRepository;

    public function __construct(PaymentRepositoryInterface $paymentRepository)
    {
        $this->paymentRepository = $paymentRepository;
    }

    public function loadPaymentMethods(): array
    {
        $methods = $this->paymentRepository->loadPaymentMethods();
        $data = [];
        foreach ($methods as $method) {
            $data[] = [
                'parent_method_id' => $method->payment_method_id,
                'parent_method_name' => $method->payment_method_name,
                'visa_pos_machine_active' => $method->visa_pos_machine_active,
                'reference_number_enabled' => $method->reference_number_enabled,
                'is_visa' => $method->is_visa,
                'child' => $method->details->map(function ($item) {
                    return [
                        'is_visa' => $item->childMethod->is_visa,
                        'payment_method_id' => $item->childMethod->payment_method_id,
                        'payment_method_name' => $item->childMethod->payment_method_name,
                        'reference_number_enabled' => $item->childMethod->reference_number_enabled,
                        'change_enabled_flag' => $item->childMethod->change_enabled_flag,
                        'bank_transfer_enabled' => $item->childMethod->bank_transfer_enabled,
                    ];
                })
            ];
        }
        return $data;
    }
}
