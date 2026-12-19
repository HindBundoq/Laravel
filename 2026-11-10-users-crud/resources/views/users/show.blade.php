@extends('layouts.app')
@section('title', 'User Details')
@section('content')
<h2>{{ $user->name }}</h2>
<p><strong>Email:</strong> {{ $user->email }}</p>
<p><strong>Created:</strong> {{ $user->created_at->format('Y-m-d') }}</p>
<div class="actions">
    <a class="btn" href="{{ route('users.edit', $user) }}">Edit</a>
    <a href="{{ route('users.index') }}">Back to users</a>
</div>
@endsection
