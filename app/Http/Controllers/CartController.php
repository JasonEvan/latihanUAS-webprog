<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('cart');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $carts = $request->session()->get('cart', []);
        $id = $request->input('id');
        $price = $request->input('price');

        if (isset($carts[$id])) {
            $carts[$id]['qty'] += 1;
            $carts[$id]['price'] += $price;
        } else {
            $carts[$id] = [
                'qty' => 1,
                'price' => $price
            ];
        }

        $request->session()->put('cart', $carts);

        return back();
    }

    public function submit(Request $request)
    {
        $carts = $request->session()->get('cart', []);
        $transaction = Transaction::create([
            'user_id' => $request->user()->id
        ]);

        $newCarts = collect($carts)->map(function ($product) {
            return [
                'quantity' => $product['qty'],
                'subtotal' => $product['price']
            ];
        });

        $transaction->products()->attach($newCarts);

        $request->session()->put('cart', []);
        return back()->with('success', 'Success');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
