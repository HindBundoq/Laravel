@extends('layouts.admin')
@section('title','Orders')
@section('content')
<p><a class="btn" href="{{ route('orders.create') }}">Add order</a></p>
<table><thead><tr><th>ID</th><th>Customer</th><th>Products</th><th>Status</th><th>Total</th><th>Actions</th></tr></thead><tbody>
@forelse($items as $item)
<tr><td>#{{ $item->id }}</td><td>{{ $item->user->name }}</td><td>{{ $item->products->pluck('name')->join(', ') }}</td><td>{{ ucfirst($item->status) }}</td><td>{{ number_format($item->total,2) }}</td>
<td><div class="actions"><a class="btn ghost" href="{{ route('orders.edit',$item) }}">Edit</a>
<form method="POST" action="{{ route('orders.destroy',$item) }}" onsubmit="return confirm('Delete this record?')">
@csrf @method('DELETE') <button class="btn danger">Delete</button></form></div></td></tr>
@empty<tr><td colspan="6">No records found.</td></tr>
@endforelse
</tbody></table><p>{{ $items->links() }}</p>
@endsection
