<?php

declare(strict_types=1);

namespace App\DTOs\Visit\Order;

readonly class CreateOrderDTO
{
    /**
     * @param OrderItemDTO[] $items
     */
    public function __construct(
        public int $siteId,
        public int $customerId,
        public int $priceListId,
        public string $invoiceType,
        public string $currencyCode,
        public float $orderValue,
        public array $items,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            siteId: (int) $data['site_id'],
            customerId: (int) $data['customer_id'],
            priceListId: (int) $data['price_list_id'],
            invoiceType: (string) $data['invoice_type'],
            currencyCode: (string) $data['currency_code'],
            orderValue: (float) $data['order_value'],
            items: array_map(fn(array $item) => OrderItemDTO::fromArray($item), $data['order_items']),
        );
    }
}
