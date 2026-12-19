@extends('layouts.app')
@section('title', 'Edit User')
@section('content')
<form method="POST" action="{{ route('users.update', $user) }}">
    @method('PUT')
    @include('users._form')
</form>
@endsection
