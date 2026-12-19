@extends('layouts.admin')
@section('title','Products')
@section('content')
<p><a class="btn" href="{{ route('products.create') }}">Add product</a></p>
<table><thead><tr><th>Photo</th><th>Product</th><th>Category</th><th>Seller</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead><tbody>
@forelse($items as $item)
<tr><td>@if($item->image)<img class="thumb" src="{{ asset('storage/'.$item->image) }}" alt="{{ $item->name }}">@endif</td><td>{{ $item->name }}</td><td>{{ $item->category->name }}</td><td>{{ $item->seller->shop_name }}</td><td>{{ number_format($item->price,2) }}</td><td>{{ $item->stock }}</td>
<td><div class="actions"><a class="btn ghost" href="{{ route('products.edit',$item) }}">Edit</a>
<form method="POST" action="{{ route('products.destroy',$item) }}" onsubmit="return confirm('Delete this record?')">
@csrf @method('DELETE') <button class="btn danger">Delete</button></form></div></td></tr>
@empty<tr><td colspan="7">No records found.</td></tr>
@endforelse
</tbody></table><p>{{ $items->links() }}</p>
@endsection
