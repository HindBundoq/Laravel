<?php
declare(strict_types=1);
namespace Hind\Inventory;
final class Product
{
    public function __construct(public readonly ?int $id, public readonly string $name, public readonly float $price, public readonly int $quantity)
    {
        if (trim($name) === '' || mb_strlen($name) > 150 || !is_finite($price) || $price < 0 || $quantity < 0) {
            throw new \InvalidArgumentException('Invalid product details.');
        }
    }

    public function toArray(): array
    {
        return ['id' => $this->id, 'name' => $this->name, 'price' => $this->price, 'quantity' => $this->quantity];
    }

    public static function fromRow(array $row): self
    {
        return new self((int) $row['id'], $row['name'], (float) $row['price'], (int) $row['quantity']);
    }
}
