<?php
declare(strict_types=1);
namespace Hind\Inventory;
use PDO;
final class ProductRepository
{
    public function __construct(private readonly PDO $pdo) {}
    public function all(): array
    {
        $rows = $this->pdo->query('SELECT id, name, price, quantity FROM products ORDER BY id DESC')->fetchAll();
        return array_map(fn (array $row) => Product::fromRow($row), $rows);
    }
    public function find(int $id): ?Product
    {
        $query = $this->pdo->prepare('SELECT id, name, price, quantity FROM products WHERE id = ?');
        $query->execute([$id]);
        $row = $query->fetch();
        return $row ? Product::fromRow($row) : null;
    }
    public function create(Product $product): int
    {
        $query = $this->pdo->prepare('INSERT INTO products(name,price,quantity) VALUES(?,?,?)');
        $query->execute([$product->name, $product->price, $product->quantity]);
        return (int) $this->pdo->lastInsertId();
    }
    public function update(int $id, Product $product): void
    {
        $query = $this->pdo->prepare('UPDATE products SET name=?,price=?,quantity=? WHERE id=?');
        $query->execute([$product->name, $product->price, $product->quantity, $id]);
    }
    public function delete(int $id): void
    {
        $query = $this->pdo->prepare('DELETE FROM products WHERE id=?');
        $query->execute([$id]);
    }
}
