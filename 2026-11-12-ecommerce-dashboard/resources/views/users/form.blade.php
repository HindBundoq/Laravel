@extends('layouts.admin')
@section('title', $item->exists ? 'Edit user' : 'Add user')
@section('content')
<form method="POST" action="{{ $item->exists ? route('users.update',$item) : route('users.store') }}">
@csrf
@if($item->exists) @method('PUT') @endif

<label for="name">Name</label><input id="name" name="name" required value="{{ old('name',$item->name) }}">
@error('name')<p class="error">{{ $message }}</p>@enderror
<label for="email">Email</label><input id="email" name="email" type="email" required value="{{ old('email',$item->email) }}">
@error('email')<p class="error">{{ $message }}</p>@enderror
<label for="password">Password (leave empty when editing to keep old password)</label>
<input id="password" name="password" type="password" minlength="8" {{ $item->exists ? '' : 'required' }}>
@error('password')<p class="error">{{ $message }}</p>@enderror
<label for="password_confirmation">Confirm password</label>
<input id="password_confirmation" name="password_confirmation" type="password" {{ $item->exists ? '' : 'required' }}>

<p><button class="btn">Save</button> <a class="btn ghost" href="{{ route('users.index') }}">Cancel</a></p>
</form>
@endsection
