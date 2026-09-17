<?php

namespace App\Http\Controllers;

use App\Services\StockTransactionService;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class StockOutController extends Controller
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
        $transactions = $this->stockTransactionService->getStockOutTransactions();
        $products = $this->productService->getAllProducts();

        return view('stock_out.index', compact('transactions', 'products'));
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

        // 1. Ambil data produk & cegah stok minus
        $product = \App\Models\Product::findOrFail($validated['product_id']);

        if ($product->stock < $validated['quantity']) {
            return back()
                ->withInput()
                ->withErrors(['quantity' => "Stok {$product->name} tidak mencukupi! Sisa stok saat ini hanya {$product->stock} unit."]);
        }

        try {
            $this->stockTransactionService->createStockOut($validated);

            // 2. Catat ke log aktivitas
            \App\Models\ActivityLog::record(
                'TRANSACTION',
                'Transaksi Stok',
                "Mencatat barang keluar untuk {$product->name} sebanyak {$validated['quantity']} unit"
            );

            return redirect()->route('stock-out.index')->with('success', 'Transaksi barang keluar berhasil dicatat!');
        } catch (Exception $e) {
            return back()->withInput()->withErrors(['quantity' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $this->stockTransactionService->deleteTransaction($id);

        return redirect()->route('stock-out.index')->with('success', 'Riwayat transaksi barang keluar berhasil dihapus!');
    }
}