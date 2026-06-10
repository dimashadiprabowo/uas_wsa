<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Resources\TransactionResource;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * @authenticated
 */
class TransactionController extends Controller
{
    /**
     * @group Transactions
     *
     * Menampilkan riwayat transaksi milik user login.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $transactions = Transaction::query()
            ->with(['product.category', 'user'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return TransactionResource::collection($transactions);
    }

    /**
     * @group Transactions
     *
     * Membuat transaksi pembelian produk.
     *
     * @bodyParam product_id integer required ID produk. Example: 1
     * @bodyParam quantity integer required Jumlah pembelian. Example: 1
     * @bodyParam customer_name string required Nama pelanggan. Example: Dimas Saputra
     * @bodyParam customer_phone string required Nomor telepon pelanggan. Example: 08123456789
     * @bodyParam shipping_address string required Alamat pengiriman. Example: Jl. Merdeka No. 1, Bandung
     */
    public function store(StoreTransactionRequest $request): JsonResponse
    {
        $transaction = DB::transaction(function () use ($request) {
            $validated = $request->validated();
            $product = Product::query()->findOrFail($validated['product_id']);

            if ($product->stock < $validated['quantity']) {
                abort(response()->json(['message' => 'Stok produk tidak mencukupi.'], 422));
            }

            $product->decrement('stock', $validated['quantity']);

            return Transaction::query()->create([
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
                'invoice_number' => 'INV-'.now()->format('YmdHis').'-'.Str::upper(Str::random(5)),
                'quantity' => $validated['quantity'],
                'unit_price' => $product->price,
                'total_price' => $product->price * $validated['quantity'],
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'shipping_address' => $validated['shipping_address'],
                'status' => 'paid',
            ]);
        });

        return response()->json([
            'message' => 'Transaksi berhasil dibuat.',
            'data' => new TransactionResource($transaction->load(['product.category', 'user'])),
        ], 201);
    }
}
