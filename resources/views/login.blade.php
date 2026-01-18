@extends('layouts.master')

@section('body')
<form action="{{ route('login.store') }}" method="POST">
    @csrf
    <input type="email" name="email" required>
    <input type="password" name="password" required>
    <button type="submit">Submit</button>
</form>
@endsection