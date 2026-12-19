@extends('layouts.admin')
@section('title', $item->exists ? 'Edit seller' : 'Add seller')
@section('content')
<form method="POST" action="{{ $item->exists ? route('sellers.update',$item) : route('sellers.store') }}">
@csrf
@if($item->exists) @method('PUT') @endif

<label for="user_id">Seller account</label><select id="user_id" name="user_id" required>
<option value="">Select a user</option>
@foreach($users as $user)
<option value="{{ $user->id }}" @selected(old('user_id',$item->user_id)==$user->id)>{{ $user->name }} — {{ $user->email }}</option>
@endforeach</select>
@error('user_id')<p class="error">{{ $message }}</p>@enderror
<label for="shop_name">Shop name</label><input id="shop_name" name="shop_name" required value="{{ old('shop_name',$item->shop_name) }}">
@error('shop_name')<p class="error">{{ $message }}</p>@enderror

<p><button class="btn">Save</button> <a class="btn ghost" href="{{ route('sellers.index') }}">Cancel</a></p>
</form>
@endsection
