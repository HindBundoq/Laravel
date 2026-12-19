@extends('layouts.admin')
@section('title','Sellers')
@section('content')
<p><a class="btn" href="{{ route('sellers.create') }}">Add seller</a></p>
<table><thead><tr><th>Shop</th><th>User</th><th>Actions</th></tr></thead><tbody>
@forelse($items as $item)
<tr><td>{{ $item->shop_name }}</td><td>{{ $item->user->name }}</td>
<td><div class="actions"><a class="btn ghost" href="{{ route('sellers.edit',$item) }}">Edit</a>
<form method="POST" action="{{ route('sellers.destroy',$item) }}" onsubmit="return confirm('Delete this record?')">
@csrf @method('DELETE') <button class="btn danger">Delete</button></form></div></td></tr>
@empty<tr><td colspan="3">No records found.</td></tr>
@endforelse
</tbody></table><p>{{ $items->links() }}</p>
@endsection
