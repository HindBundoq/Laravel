<?php
declare(strict_types=1);

namespace Hind\Inventory;

final class Product
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $name,
        public readonly float $price,
        public readonly int $quantity
    ) {
        if (trim($name) === '' || mb_strlen($name) > 150) {
            throw new \InvalidArgumentException('Product name must be between 1 and 150 characters.');
        }
        if (!is_finite($price) || $price < 0 || $quantity < 0) {
            throw new \InvalidArgumentException('Price and quantity must be positive values.');
        }
    }

    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id'],
            $row['name'],
            (float) $row['price'],
            (int) $row['quantity']
        );
    }
}
