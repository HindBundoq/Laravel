@extends('layouts.app')
@section('title', 'Create User')
@section('content')
<form method="POST" action="{{ route('users.store') }}">
    @include('users._form')
</form>
@endsection
