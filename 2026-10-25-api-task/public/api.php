<?php
declare(strict_types=1);
require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/Product.php';
require __DIR__ . '/../src/ProductRepository.php';
use Hind\Inventory\Database;
use Hind\Inventory\Product;
use Hind\Inventory\ProductRepository;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond(int $code, mixed $data = null): never
{
    http_response_code($code);
    if ($code !== 204) {
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }
    exit;
}

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '';
if (!preg_match('~^/api/products(?:/([1-9][0-9]*))?/?$~', $path, $matches)) {
    respond(404, ['error' => 'Endpoint not found']);
}
$method = $_SERVER['REQUEST_METHOD'];
$id = isset($matches[1]) ? (int) $matches[1] : null;

try {
    $repo = new ProductRepository(Database::connect());
    if ($method === 'GET') {
        if ($id !== null) {
            $product = $repo->find($id);
            $product ? respond(200, $product->toArray()) : respond(404, ['error' => 'Product not found']);
        }
        respond(200, array_map(fn (Product $p) => $p->toArray(), $repo->all()));
    }

    if ($method === 'DELETE' && $id !== null) {
        if (!$repo->find($id)) respond(404, ['error' => 'Product not found']);
        $repo->delete($id);
        respond(204);
    }

    if (($method === 'POST' && $id === null) || ($method === 'PUT' && $id !== null)) {
        $body = json_decode(file_get_contents('php://input'), true);
        if (!is_array($body)) respond(400, ['error' => 'A JSON object is required']);

        $name = isset($body['name']) && is_string($body['name']) ? trim($body['name']) : '';
        $price = filter_var($body['price'] ?? null, FILTER_VALIDATE_FLOAT);
        $quantity = filter_var($body['quantity'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        if ($price === false || $quantity === false) {
            respond(422, ['error' => 'Enter a valid price and quantity']);
        }
        try {
            $product = new Product(null, $name, (float) $price, (int) $quantity);
        } catch (InvalidArgumentException $error) {
            respond(422, ['error' => $error->getMessage()]);
        }
        if ($method === 'POST') {
            $newId = $repo->create($product);
            header('Location: /api/products/' . $newId);
            respond(201, $repo->find($newId)->toArray());
        }
        if (!$repo->find($id)) respond(404, ['error' => 'Product not found']);
        $repo->update($id, $product);
        respond(200, $repo->find($id)->toArray());
    }

    header('Allow: GET, POST, PUT, DELETE');
    respond(405, ['error' => 'Method not allowed']);
} catch (PDOException $error) {
    respond(500, ['error' => 'Database unavailable']);
}
