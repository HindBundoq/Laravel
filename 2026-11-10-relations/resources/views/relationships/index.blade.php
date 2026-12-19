<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Laravel Relationships | Hind Bundoq</title>
    <style>
        body{font-family:system-ui,Arial,sans-serif;max-width:960px;margin:40px auto;padding:0 18px;background:#f7f8fb;color:#202a3a}
        section{background:white;padding:20px;margin:18px 0;border:1px solid #e0e4ec;border-radius:12px}
        h1{margin-bottom:4px}h2{color:#274778}li{margin:8px 0}.muted{color:#5b6474}
    </style>
</head>
<body>
<h1>Eloquent Relationships</h1>
<p class="muted">Hind Bundoq · 2026-11-10</p>
<section>
    <h2>One-to-One: Users ↔ Sellers</h2>
    @forelse ($users as $user)
        <p>{{ $user->name }} — {{ $user->seller?->shop_name ?? 'No seller profile' }}</p>
    @empty
        <p>No users yet.</p>
    @endforelse
</section>
<section>
    <h2>One-to-Many: Categories → Products</h2>
    @forelse ($categories as $category)
        <h3>{{ $category->name }}</h3>
        <ul>
            @forelse ($category->products as $product)
                <li>{{ $product->name }} — {{ number_format($product->price, 2) }}</li>
            @empty
                <li>No products in this category.</li>
            @endforelse
        </ul>
    @empty
        <p>No categories yet.</p>
    @endforelse
</section>
<section>
    <h2>Many-to-Many: Orders ↔ Products</h2>
    @forelse ($orders as $order)
        <h3>Order #{{ $order->id }} — {{ $order->status }}</h3>
        <ul>
            @foreach ($order->products as $product)
                <li>{{ $product->name }} × {{ $product->pivot->quantity }} — {{ number_format($product->pivot->unit_price, 2) }} each</li>
            @endforeach
        </ul>
        <strong>Total: {{ number_format($order->total, 2) }}</strong>
    @empty
        <p>No orders yet.</p>
    @endforelse
</section>
</body>
</html>
