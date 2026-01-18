@extends('layouts.app')

@section('body')
<form action="{{ route('product.store') }}" method="POST">
    @csrf
    <input type="text" name="name">
    <input type="number" name="price">
    <button type="submit">Submit</button>
</form>
@endsection