<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockTransaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts   = Product::count();
        $totalCategories = Category::count();

        // Hitung total transaksi hari ini
        $todayTransactionsCount = StockTransaction::whereDate('date', Carbon::today())->count();

        // Ambil semua produk beserta transaksi mutasinya
        $allProducts = Product::with(['category', 'stockTransactions'])->get();

        // Perhitungan total unit stok fisik & total nilai aset gudang
        $totalStockUnits = $allProducts->sum('stock');
        $totalValuation  = $allProducts->sum(function ($product) {
            return $product->stock * ($product->purchase_price ?? 0);
        });

        // Filter produk yang berada di batas kritis (stok <= minimum stock)
        $criticalStockProducts = $allProducts->filter(function ($product) {
            return $product->stock <= $product->minimum_stock;
        })->values();

        // 5 riwayat transaksi mutasi terbaru
        $recentTransactions = StockTransaction::with(['product', 'user'])
            ->latest('date')
            ->latest('id')
            ->take(5)
            ->get();

        // Siapkan data agregasi grafik mutasi stok 7 hari terakhir
        $chartDates    = [];
        $chartStockIn  = [];
        $chartStockOut = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dateString = $date->format('Y-m-d');

            // Label tanggal (misal: "06 Sep")
            $chartDates[] = $date->format('d M');

            // Total barang masuk pada tanggal tersebut
            $chartStockIn[] = (int) StockTransaction::where('type', 'in')
                ->whereDate('date', $dateString)
                ->sum('quantity');

            // Total barang keluar pada tanggal tersebut
            $chartStockOut[] = (int) StockTransaction::where('type', 'out')
                ->whereDate('date', $dateString)
                ->sum('quantity');
        }

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'todayTransactionsCount',
            'totalStockUnits',
            'totalValuation',
            'criticalStockProducts',
            'recentTransactions',
            'chartDates',
            'chartStockIn',
            'chartStockOut'
        ));
    }
}