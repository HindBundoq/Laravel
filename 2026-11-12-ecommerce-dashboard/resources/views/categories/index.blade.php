@extends('layouts.admin')
@section('title','Categories')
@section('content')
<p><a class="btn" href="{{ route('categories.create') }}">Add categorie</a></p>
<table><thead><tr><th>Image</th><th>Category</th><th>Products</th><th>Actions</th></tr></thead><tbody>
@forelse($items as $item)
<tr><td>@if($item->image)<img class="thumb" src="{{ asset('storage/'.$item->image) }}" alt="{{ $item->name }}">@endif</td><td>{{ $item->name }}</td><td>{{ $item->products_count }}</td>
<td><div class="actions"><a class="btn ghost" href="{{ route('categories.edit',$item) }}">Edit</a>
<form method="POST" action="{{ route('categories.destroy',$item) }}" onsubmit="return confirm('Delete this record?')">
@csrf @method('DELETE') <button class="btn danger">Delete</button></form></div></td></tr>
@empty<tr><td colspan="4">No records found.</td></tr>
@endforelse
</tbody></table><p>{{ $items->links() }}</p>
@endsection
