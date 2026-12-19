@extends('layouts.app')
@section('title', 'Users')
@section('content')
<p><a class="btn" href="{{ route('users.create') }}">Add user</a></p>
<table>
    <thead><tr><th>Name</th><th>Email</th><th>Actions</th></tr></thead>
    <tbody>
    @forelse ($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td><div class="actions">
                <a href="{{ route('users.show', $user) }}">View</a>
                <a href="{{ route('users.edit', $user) }}">Edit</a>
                <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user?')">
                    @csrf @method('DELETE')
                    <button class="btn danger" type="submit">Delete</button>
                </form>
            </div></td>
        </tr>
    @empty
        <tr><td colspan="3" class="muted">No users found.</td></tr>
    @endforelse
    </tbody>
</table>
<div>{{ $users->links() }}</div>
@endsection
