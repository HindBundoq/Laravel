<?php
declare(strict_types=1);

namespace Hind\Inventory;

use PDO;

final class ProductRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /** @return Product[] */
    public function all(): array
    {
        $rows = $this->pdo->query('SELECT id, name, price, quantity FROM products ORDER BY id DESC')->fetchAll();
        return array_map(fn (array $row) => Product::fromRow($row), $rows);
    }

    public function find(int $id): ?Product
    {
        $query = $this->pdo->prepare('SELECT id, name, price, quantity FROM products WHERE id = :id');
        $query->execute(['id' => $id]);
        $row = $query->fetch();

        return $row ? Product::fromRow($row) : null;
    }

    public function create(Product $product): int
    {
        $query = $this->pdo->prepare('INSERT INTO products (name, price, quantity) VALUES (:name, :price, :quantity)');
        $query->execute(['name' => $product->name, 'price' => $product->price, 'quantity' => $product->quantity]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, Product $product): bool
    {
        $query = $this->pdo->prepare('UPDATE products SET name = :name, price = :price, quantity = :quantity WHERE id = :id');
        $query->execute(['id' => $id, 'name' => $product->name, 'price' => $product->price, 'quantity' => $product->quantity]);
        return $query->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $query = $this->pdo->prepare('DELETE FROM products WHERE id = :id');
        $query->execute(['id' => $id]);
        return $query->rowCount() > 0;
    }
}
