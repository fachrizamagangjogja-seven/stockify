<?php

namespace App\Http\Controllers;

use App\Models\StockTransaction;
use App\Services\StockTransactionService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\ActivityLog;
use App\Models\User;

class ReportController extends Controller
{
    protected $stockTransactionService;

    public function __construct(StockTransactionService $stockTransactionService)
    {
        $this->stockTransactionService = $stockTransactionService;
    }

    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');
        $type      = $request->input('type');

        $reportData = $this->stockTransactionService->getReportData($startDate, $endDate, $type);

        return view('reports.index', array_merge($reportData, [
            'startDate'    => $startDate,
            'endDate'      => $endDate,
            'selectedType' => $type,
        ]));
    }

    public function exportCsv(Request $request)
{
    $startDate = $request->input('start_date');
    $endDate   = $request->input('end_date');
    $type      = $request->input('type');

    $query = StockTransaction::with(['product', 'user'])->latest('date');

    if ($startDate) {
        $query->where('date', '>=', $startDate);
    }

    if ($endDate) {
        $query->where('date', '<=', $endDate);
    }

    if ($type) {
        $query->where('type', $type);
    }

    $transactions = $query->get();

    // Penamaan berkas baru
    $fileName = 'laporan-riwayat-transaksi-' . date('Y-m-d_H-i') . '.csv';

    $headers = [
        "Content-Type"        => "text/csv; charset=UTF-8",
        "Content-Disposition" => "attachment; filename=\"$fileName\"",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    $callback = function () use ($transactions) {
        $file = fopen('php://output', 'w');

        // BOM UTF-8 agar karakter simbol dan teks terbaca rapi di Microsoft Excel
        fputs($file, "\xEF\xBB\xBF");

        // Header kolom CSV menggunakan delimiter titik koma (;)
        fputcsv($file, [
            'No',
            'Tanggal Transaksi',
            'SKU',
            'Nama Produk',
            'Jenis Transaksi',
            'Jumlah (Qty)',
            'Petugas',
            'Keterangan'
        ], ';');

        // Isi baris data dengan delimiter titik koma (;)
        foreach ($transactions as $index => $item) {
            $tanggal = !empty($item->date) 
                ? date('d/m/Y', strtotime($item->date)) 
                : $item->created_at->format('d/m/Y');

            fputcsv($file, [
                $index + 1,
                $tanggal,
                $item->product->sku ?? '-',
                $item->product->name ?? 'Produk Dihapus',
                $item->type === 'in' ? 'Barang Masuk' : 'Barang Keluar',
                ($item->type === 'in' ? '+' : '-') . $item->quantity,
                $item->user->name ?? 'Admin',
                $item->notes ?? '-'
            ], ';');
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}

public function stockReport(Request $request)
{
    $categoryId  = $request->input('category_id');
    $stockStatus = $request->input('status');

    $query = Product::with(['category', 'stockTransactions'])->latest();

    // Filter Kategori
    if ($categoryId) {
        $query->where('category_id', $categoryId);
    }

    $allProducts = $query->get();

    // Filter Status Stok Berdasarkan Perhitungan Mutasi
    if ($stockStatus === 'safe') {
        $products = $allProducts->filter(fn($p) => $p->stock > $p->minimum_stock);
    } elseif ($stockStatus === 'low') {
        $products = $allProducts->filter(fn($p) => $p->stock <= $p->minimum_stock && $p->stock > 0);
    } elseif ($stockStatus === 'empty') {
        $products = $allProducts->filter(fn($p) => $p->stock <= 0);
    } else {
        $products = $allProducts;
    }

    $categories = Category::orderBy('name')->get();

    // Perhitungan Ringkasan & Valuasi Nilai Aset
    $totalProducts  = $products->count();
    $totalStockUnit = $products->sum('stock');
    $totalValuation = $products->sum(function ($item) {
        return $item->stock * ($item->purchase_price ?? 0);
    });

    return view('reports.stock', compact(
        'products',
        'categories',
        'totalProducts',
        'totalStockUnit',
        'totalValuation',
        'categoryId',
        'stockStatus'
    ));
}

public function activityLog(Request $request)
{
    $startDate = $request->input('start_date');
    $endDate   = $request->input('end_date');
    $userId    = $request->input('user_id');
    $module    = $request->input('module');

    $query = ActivityLog::with('user')->latest();

    if ($startDate) {
        $query->whereDate('created_at', '>=', $startDate);
    }

    if ($endDate) {
        $query->whereDate('created_at', '<=', $endDate);
    }

    if ($userId) {
        $query->where('user_id', $userId);
    }

    if ($module) {
        $query->where('module', $module);
    }

    $activities = $query->paginate(20)->withQueryString();
    $users = User::orderBy('name')->get();

    return view('reports.activities', compact('activities', 'users', 'startDate', 'endDate', 'userId', 'module'));
}

}