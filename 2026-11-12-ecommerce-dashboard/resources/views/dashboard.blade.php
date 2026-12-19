@extends('layouts.admin')
@section('title','E-Commerce Dashboard')
@section('content')
<p class="muted">Store overview and recent orders</p>
<div class="grid">
@foreach($stats as $label => $count)
<div class="stat"><div class="muted">{{ $label }}</div><strong>{{ $count }}</strong></div>
@endforeach
<div class="stat"><div class="muted">Completed revenue</div><strong>{{ number_format($revenue,2) }}</strong></div>
</div>
<h2>Recent orders</h2>
<table><thead><tr><th>Order</th><th>Customer</th><th>Status</th><th>Items</th><th>Total</th></tr></thead>
<tbody>
@forelse($recentOrders as $order)
<tr><td><a href="{{ route('orders.edit',$order) }}">#{{ $order->id }}</a></td>
<td>{{ $order->user->name }}</td><td>{{ ucfirst($order->status) }}</td>
<td>{{ $order->products->pluck('name')->join(', ') }}</td>
<td>{{ number_format($order->total,2) }}</td></tr>
@empty
<tr><td colspan="5">No orders yet.</td></tr>
@endforelse
</tbody></table>
@endsection
