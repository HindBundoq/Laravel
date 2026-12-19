@extends('layouts.admin')
@section('title','Users')
@section('content')
<p><a class="btn" href="{{ route('users.create') }}">Add user</a></p>
<table><thead><tr><th>Name</th><th>Email</th><th>Actions</th></tr></thead><tbody>
@forelse($items as $item)
<tr><td>{{ $item->name }}</td><td>{{ $item->email }}</td>
<td><div class="actions"><a class="btn ghost" href="{{ route('users.edit',$item) }}">Edit</a>
<form method="POST" action="{{ route('users.destroy',$item) }}" onsubmit="return confirm('Delete this record?')">
@csrf @method('DELETE') <button class="btn danger">Delete</button></form></div></td></tr>
@empty<tr><td colspan="3">No records found.</td></tr>
@endforelse
</tbody></table><p>{{ $items->links() }}</p>
@endsection
