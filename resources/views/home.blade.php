@extends('layouts.app')

@section('body')
<div>
    @forelse ($products as $product)
        <ol>
            <li>
                {{ $product->name }}
            </li>
            <li>
                {{ $product->price }}
            </li>
            <li>
                @if (auth()->user()->role === 'user')
                <form action="{{ route('cart.store') }}" method="POST">
                    @csrf
                    <input type="hidden" value="{{ $product->id }}" name="id">
                    <input type="hidden" value="{{ $product->price }}" name="price">
                    <button type="submit">Buy</button>
                </form>
                @elseif (auth()->user()->role === 'admin')
                <a href="{{ route('product.edit', $product->id) }}">Edit</a>
                <form action="{{ route('product.destroy', $product->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Apakah anda yakin?')">Delete</button>
                </form>
                @endif
            </li>
        </ol>
    @empty
        Empty
    @endforelse
</div>
@endsection