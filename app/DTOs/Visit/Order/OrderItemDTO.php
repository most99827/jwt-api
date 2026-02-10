<?php

declare(strict_types=1);

namespace App\DTOs\Visit\Order;

readonly class OrderItemDTO
{
    public function __construct(
        public int $productId,
        public float $orderedQuantity,
        public float $orderedQuantityBySecondary,
        public float $unitPrice,
        public float $salesPrice,
        public int $uomId,
        public ?string $productName = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            productId: (int) $data['product_id'],
            orderedQuantity: (float) $data['ordered_quantity'],
            orderedQuantityBySecondary: (float) $data['ordered_quantity_by_secondary'],
            unitPrice: (float) $data['unit_price'],
            salesPrice: (float) $data['sales_price'],
            uomId: (int) $data['uom_id'],
            productName: $data['product_name'] ?? null,
        );
    }
}
