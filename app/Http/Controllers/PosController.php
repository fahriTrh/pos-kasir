<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        return view('pos.index');
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        $query = Product::query();
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_produk', 'like', "%{$q}%")
                    ->orWhere('kode_barcode', $q);
            });
        }

        $products = $query->orderBy('nama_produk')->limit(12)->get(['id', 'kode_barcode', 'nama_produk', 'harga_jual', 'stok']);

        return response()->json($products);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'bayar' => 'required|numeric|min:0',
        ]);

        try {
            $transaction = DB::transaction(function () use ($data) {
                $total = 0;
                $locked = [];

                foreach ($data['items'] as $item) {
                    $product = Product::where('id', $item['product_id'])->lockForUpdate()->first();
                    if (! $product) {
                        throw new \RuntimeException('Produk tidak ditemukan.');
                    }
                    if ($product->stok < $item['qty']) {
                        throw new \RuntimeException('Stok tidak cukup untuk ' . $product->nama_produk);
                    }
                    $locked[] = [$product, $item['qty']];
                    $total += (float) $product->harga_jual * $item['qty'];
                }

                if ((float) $data['bayar'] < $total) {
                    throw new \RuntimeException('Uang bayar kurang.');
                }

                $transaction = Transaction::create([
                    'user_id' => auth()->id(),
                    'total' => $total,
                    'bayar' => $data['bayar'],
                    'kembalian' => (float) $data['bayar'] - $total,
                ]);

                foreach ($locked as [$product, $qty]) {
                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $product->id,
                        'nama_produk' => $product->nama_produk,
                        'harga_jual' => $product->harga_jual,
                        'qty' => $qty,
                        'subtotal' => (float) $product->harga_jual * $qty,
                    ]);
                    $product->decrement('stok', $qty);
                }

                return $transaction;
            });
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['id' => $transaction->id, 'redirect' => route('transactions.receipt', $transaction)]);
    }
}
