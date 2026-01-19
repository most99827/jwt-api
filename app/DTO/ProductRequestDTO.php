<?php

namespace App\DTO;

readonly class ProductRequestDTO
{
    public function __construct(
        public int $product_id,
        public float $primary_qty,
        public int $primary_uom_id,
        public float $secondary_qty,
        public int $secondary_uom_id,
        public ?int $van_id = null,
        public ?bool $piece_is_primary = null,
        public ?string $reason = null,
    ) {

    }
    public static function fromArray(array $data): self
    {
        return new self(
            product_id: (int) $data['product_id'],
            primary_qty: (float) $data['primary_qty'],
            primary_uom_id: (int) $data['primary_uom_id'],
            secondary_qty: (float) $data['secondary_qty'],
            secondary_uom_id: (int) $data['secondary_uom_id'],
            van_id: isset($data['van_id']) ? (int) $data['van_id'] : null,
            piece_is_primary: $data['piece_is_primary'] ?? null,
            reason: $data['reason'] ?? null,
        );
    }
    public static function collection(array $products): array
    {
        return array_map(fn($item) => self::fromArray($item), $products);
    }
}
