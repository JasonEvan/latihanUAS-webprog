@extends('layouts.app')

@section('body')
@if (session()->has('success'))
    <p>{{ session()->get('success') }}</p>
@endif

{{ collect(session('cart')) }}
<br />

Grand Total: {{ collect(session('cart'))->sum('price') }}

<form action="{{ route('cart.submit') }}" method="POST">
    @csrf
    <button type="submit">Submit</button>
</form>
@endsection