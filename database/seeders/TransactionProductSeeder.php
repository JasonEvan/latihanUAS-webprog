<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Transaction::all()->each(function ($transaction) {
            $products = Product::inRandomOrder()->take(rand(1, 5))->get();
            $products->each(function ($product) use ($transaction) {
                $qty = rand(1, 5);
                $transaction->products()->attach($product->id, [
                    'quantity' => $qty,
                    'subtotal' => $product->price * $qty
                ]);
            });
        });
    }
}