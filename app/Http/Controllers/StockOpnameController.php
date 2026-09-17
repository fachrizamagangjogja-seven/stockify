<?php

namespace App\Http\Controllers;

use App\Models\StockOpname;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockOpnameController extends Controller
{
    public function index()
    {
        $opnames = StockOpname::with(['product', 'user'])
            ->latest('date')
            ->latest('id')
            ->paginate(10);

        // Ambil semua produk untuk pilihan di formulir/modal
        $products = Product::orderBy('name')->get();

        return view('pages.stock-opname.index', compact('opnames', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id'     => ['required', 'exists:products,id'],
            'physical_stock' => ['required', 'integer', 'min:0'],
            'date'           => ['required', 'date'],
            'notes'          => ['nullable', 'string', 'max:255'],
        ]);

        $product = Product::findOrFail($request->product_id);
        $systemStock = $product->stock;
        $physicalStock = (int) $request->physical_stock;
        $difference = $physicalStock - $systemStock;

        DB::transaction(function () use ($request, $product, $systemStock, $physicalStock, $difference) {
            $userId = Auth::id() ?? 1;

            // 1. Simpan riwayat stock opname
            StockOpname::create([
                'product_id'     => $product->id,
                'user_id'        => $userId,
                'system_stock'   => $systemStock,
                'physical_stock' => $physicalStock,
                'difference'     => $difference,
                'notes'          => $request->notes,
                'date'           => $request->date,
            ]);

            // 2. Buat transaksi mutasi penyeimbang agar sisa stok produk otomatis terupdate
            if ($difference < 0) {
                // Stok fisik berkurang -> catat mutasi keluar (out)
                StockTransaction::create([
                    'product_id' => $product->id,
                    'user_id'    => $userId,
                    'type'       => 'out',
                    'quantity'   => abs($difference),
                    'date'       => $request->date,
                    'notes'      => 'Penyesuaian Opname: ' . ($request->notes ?? 'Selisih fisik kurang/rusak'),
                    'status'     => 'completed',
                ]);
            } elseif ($difference > 0) {
                // Stok fisik bertambah -> catat mutasi masuk (in)
                StockTransaction::create([
                    'product_id' => $product->id,
                    'user_id'    => $userId,
                    'type'       => 'in',
                    'quantity'   => abs($difference),
                    'date'       => $request->date,
                    'notes'      => 'Penyesuaian Opname: ' . ($request->notes ?? 'Surplus stok fisik'),
                    'status'     => 'completed',
                ]);
            }

            // 3. Format teks selisih untuk log aktivitas
            $tanda = $difference > 0 ? "+{$difference}" : "{$difference}";

            // 4. Catat aktivitas audit
            ActivityLog::record(
                'STOCK_OPNAME',
                'Stock Opname',
                "Penyesuaian stok {$product->name}: sistem ({$systemStock}) -> fisik ({$physicalStock}), selisih ({$tanda})"
            );
        });

        return redirect()->route('stock-opname.index')
            ->with('success', "Stock opname untuk {$product->name} berhasil disimpan dan stok produk telah disinkronkan.");
    }
}