<?php
declare(strict_types=1);

require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/Product.php';
require __DIR__ . '/../src/ProductRepository.php';

use Hind\Inventory\Database;
use Hind\Inventory\Product;
use Hind\Inventory\ProductRepository;

session_start();
$repository = new ProductRepository(Database::connect());
$error = null;
$selected = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'] ?? '', (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(419);
        exit('Invalid form token.');
    }

    try {
        $action = $_POST['action'] ?? '';
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;

        if ($action === 'delete') {
            if ($id === null || !$repository->find($id)) {
                throw new InvalidArgumentException('Product not found.');
            }
            $repository->delete($id);
        } elseif (in_array($action, ['create', 'update'], true)) {
            $name = trim((string) ($_POST['name'] ?? ''));
            $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
            $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
            if ($price === false || $quantity === false) {
                throw new InvalidArgumentException('Enter a valid price and quantity.');
            }

            $product = new Product(null, $name, (float) $price, (int) $quantity);
            if ($action === 'create') {
                $repository->create($product);
            } else {
                if ($id === null || !$repository->find($id)) {
                    throw new InvalidArgumentException('Product not found.');
                }
                $repository->update($id, $product);
            }
        } else {
            throw new InvalidArgumentException('Unknown action.');
        }

        header('Location: /?saved=1', true, 303);
        exit;
    } catch (InvalidArgumentException $exception) {
        $error = $exception->getMessage();
    }
}

if (isset($_GET['edit'])) {
    $id = filter_var($_GET['edit'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id !== false) {
        $selected = $repository->find($id);
    }
}
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$products = $repository->all();

function e(string|int|float $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Product Manager | Hind Bundoq</title>
<style>
body{font:16px system-ui,Arial,sans-serif;background:#f6f8fc;color:#232a36;max-width:950px;padding:24px;margin:auto}
section{background:#fff;border:1px solid #dde3ec;border-radius:12px;padding:20px;margin:18px 0}
label{display:block;font-weight:600;margin:10px 0 5px}input{box-sizing:border-box;padding:10px;width:100%;border:1px solid #bbb;border-radius:6px}
button,.button{display:inline-block;background:#2858ae;color:white;border:0;border-radius:6px;padding:9px 15px;text-decoration:none;cursor:pointer}
table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:12px;border-bottom:1px solid #ddd}
.actions{display:flex;gap:10px;align-items:center}.actions form{display:inline}.danger{background:#b23e44}
</style>
</head>
<body>
<h1>Product Manager</h1><p>Hind Bundoq · PHP OOP · 2026-10-19</p>
<?php if ($error): ?><p role="alert"><?= e($error) ?></p><?php endif; ?>
<?php if (isset($_GET['saved'])): ?><p role="status">Changes saved.</p><?php endif; ?>
<section>
<h2><?= $selected ? 'Edit product' : 'Add a product' ?></h2>
<form method="post">
<input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
<input type="hidden" name="action" value="<?= $selected ? 'update' : 'create' ?>">
<?php if ($selected): ?><input type="hidden" name="id" value="<?= $selected->id ?>"><?php endif; ?>
<label for="name">Product name</label><input id="name" name="name" required maxlength="150" value="<?= e($selected?->name ?? '') ?>">
<label for="price">Price</label><input id="price" type="number" name="price" step="0.01" min="0" required value="<?= e($selected?->price ?? '') ?>">
<label for="quantity">Quantity</label><input id="quantity" type="number" name="quantity" min="0" required value="<?= e($selected?->quantity ?? 0) ?>">
<p><button type="submit"><?= $selected ? 'Update' : 'Create' ?></button> <?php if ($selected): ?><a href="/">Cancel</a><?php endif; ?></p>
</form>
</section>
<section><h2>All products</h2><table>
<thead><tr><th>ID</th><th>Name</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach ($products as $product): ?>
<tr><td><?= e($product->id) ?></td><td><?= e($product->name) ?></td><td><?= e(number_format($product->price, 2)) ?></td><td><?= e($product->quantity) ?></td>
<td><div class="actions"><a href="/?edit=<?= $product->id ?>">Edit</a>
<form method="post" onsubmit="return confirm('Delete this product?')">
<input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $product->id ?>">
<button class="danger" type="submit">Delete</button></form></div></td></tr>
<?php endforeach; ?>
<?php if (!$products): ?><tr><td colspan="5">No products yet.</td></tr><?php endif; ?>
</tbody></table></section>
</body></html>
