<?php

namespace App\Http\Controllers;

use App\Services\StockTransactionService;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockInController extends Controller
{
    protected $stockTransactionService;
    protected $productService;

    public function __construct(
        StockTransactionService $stockTransactionService,
        ProductService $productService
    ) {
        $this->stockTransactionService = $stockTransactionService;
        $this->productService = $productService;
    }

    public function index()
    {
        $transactions = $this->stockTransactionService->getStockInTransactions();
        $products = $this->productService->getAllProducts();

        return view('stock_in.index', compact('transactions', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'date'       => 'required|date',
            'notes'      => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id() ?? 1;
        $validated['status']  = 'completed';

        $this->stockTransactionService->createStockIn($validated);

        // Ambil nama produk untuk detail catatan
        $product = \App\Models\Product::find($validated['product_id']);
        $productName = $product ? $product->name : "ID #{$validated['product_id']}";

        // Catat transaksi barang masuk ke log aktivitas
        \App\Models\ActivityLog::record(
            'TRANSACTION',
            'Transaksi Stok',
            "Mencatat barang masuk untuk {$productName} sebanyak {$validated['quantity']} unit"
        );

        return redirect()->route('stock-in.index')->with('success', 'Transaksi barang masuk berhasil dicatat!');
    }

    public function destroy($id)
    {
        $this->stockTransactionService->deleteTransaction($id);

        return redirect()->route('stock-in.index')->with('success', 'Riwayat transaksi berhasil dihapus!');
    }
}