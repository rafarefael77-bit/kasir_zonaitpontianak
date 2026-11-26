<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if ($cart[$id]['quantity'] >= $product->stock) {
                return redirect()->back()->with('error', 'Stok produk tidak mencukupi.');
            }

            $cart[$id]['quantity']++;
        } else {
            if ($product->stock < 1) {
                return redirect()->back()->with('error', 'Produk sedang habis.');
            }

            $cart[$id] = [
                "name" => $product->name,
                "price" => $product->price,
                "quantity" => 1,
                "stock" => $product->stock
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart');
        if(!$cart) {
            return redirect()->back()->with('error', 'Keranjang kosong!');
        }

        try {
            DB::beginTransaction();

            $totalPrice = 0;
            foreach($cart as $id => $details) {
                $totalPrice += $details['price'] * $details['quantity'];
            }

            $transaction = Transaction::create([
                'total_price' => $totalPrice
            ]);

            foreach($cart as $id => $details) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $id,
                    'quantity' => $details['quantity'],
                    'subtotal' => $details['price'] * $details['quantity']
                ]);

                $product = Product::lockForUpdate()->findOrFail($id);
                if ($product->stock < $details['quantity']) {
                    throw new \RuntimeException('Stok produk tidak mencukupi.');
                }

                $product->stock -= $details['quantity'];
                $product->save();
            }

            DB::commit();
            session()->forget('cart');
            return redirect()->back()->with('success', 'Transaksi berhasil diproses!');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat checkout.');
        }
    }

    public function history()
    {
        $transactions = Transaction::with('details.product')->latest()->get();

        return view('history', compact('transactions'));  }
}