<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function index()
    {
        $products = Product::where('stock', '>', 0)->get();
        return view('transactions.index', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'products' => 'required|array'
        ]);

        $total = 0;

        $transaction = Transaction::create([
            'invoice_number' => 'INV-' . strtoupper(Str::random(8)),
            'total_amount' => 0
        ]);

        foreach ($request->products as $productId => $qty) {

            if ($qty > 0) {

                $product = Product::findOrFail($productId);

                $subtotal = $product->price * $qty;
                $total += $subtotal;

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'price' => $product->price
                ]);

                $product->decrement('stock', $qty);
            }
        }

        $transaction->update([
            'total_amount' => $total
        ]);


        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil!');
    }
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('landing.products')
                ->with('error', 'Keranjang kosong bro 😅');
        }

        return view('checkout', compact('cart'));
    }
    public function process()
{
    $cart = session()->get('cart', []);

    $total = 0;

    foreach ($cart as $item) {
        $total += $item['price'] * $item['qty'];
    }

    $transaction = Transaction::create([
        'invoice_number' => 'INV-' . strtoupper(Str::random(8)),
        'total_amount' => $total
    ]);

    foreach ($cart as $item) {

        TransactionItem::create([
            'transaction_id' => $transaction->id,
            'product_id' => $item['id'],
            'quantity' => $item['qty'],
            'price' => $item['price']
        ]);

        Product::where('id', $item['id'])
            ->decrement('stock', $item['qty']);
    }

    session()->forget('cart');

    return redirect()->route('dashboard')
        ->with('success', 'Checkout berhasil!');
}
}