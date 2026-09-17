<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\ActivityLog;
use App\Services\ProductService;
use App\Services\CategoryService;
use App\Services\SupplierService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    protected $productService;
    protected $categoryService;
    protected $supplierService;

    public function __construct(
        ProductService $productService,
        CategoryService $categoryService,
        SupplierService $supplierService
    ) {
        $this->productService = $productService;
        $this->categoryService = $categoryService;
        $this->supplierService = $supplierService;
    }

    public function index()
    {
        $products = $this->productService->getAllProducts();
        $categories = method_exists($this->categoryService, 'getAllCategories') 
            ? $this->categoryService->getAllCategories() 
            : $this->categoryService->getAll();
        $suppliers = $this->supplierService->getAllSuppliers();

        return view('products.index', compact('products', 'categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku'            => 'required|string|max:100|unique:products,sku',
            'name'           => 'required|string|max:255',
            'category_id'    => 'required|exists:categories,id',
            'supplier_id'    => 'required|exists:suppliers,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price'  => 'required|numeric|min:0',
            'minimum_stock'  => 'required|integer|min:0',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description'    => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $this->productService->createProduct($validated);

        ActivityLog::record(
            'CREATE',
            'Produk',
            "Menambahkan produk baru: {$validated['name']} (SKU: {$validated['sku']})"
        );

        return redirect()->route('products.index')->with('success', 'Produk baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'sku'            => 'required|string|max:100|unique:products,sku,' . $id,
            'name'           => 'required|string|max:255',
            'category_id'    => 'required|exists:categories,id',
            'supplier_id'    => 'required|exists:suppliers,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price'  => 'required|numeric|min:0',
            'minimum_stock'  => 'required|integer|min:0',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description'    => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $product = Product::find($id);
            if ($product && $product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $this->productService->updateProduct($id, $validated);

        return redirect()->route('products.index')->with('success', 'Data produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return redirect()->route('products.index')->with('error', 'Produk tidak ditemukan atau sudah dihapus.');
        }

        // Hapus file gambar jika ada
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $productName = $product->name;
        $productSku  = $product->sku;

        // Eksekusi hapus
        $product->delete();

        // Catat ke Log Aktivitas
        if (class_exists(\App\Models\ActivityLog::class)) {
            \App\Models\ActivityLog::record(
                'DELETE',
                'Produk',
                "Menghapus produk: {$productName} (SKU: {$productSku})"
            );
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }

        // 1. EXPORT DATA PRODUK KE FILE CSV / EXCEL
        public function export()
    {
        $products = Product::with(['category', 'supplier'])->get();
    $filename = "Stockify_Katalog_Produk_" . date('Y-m-d_H-i') . ".csv";

        $headers = [
            "Content-Type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=\"$filename\"",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['SKU', 'Nama Produk', 'Kategori', 'Supplier', 'Harga Beli', 'Harga Jual', 'Min Stok', 'Sisa Stok', 'Deskripsi'];

        $callback = function () use ($products, $columns) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF"); // BOM UTF-8

            // Tambahkan ';' sebagai pemisah kolom header
            fputcsv($file, $columns, ';');

            foreach ($products as $item) {
                // Tambahkan ';' sebagai pemisah kolom baris data
                fputcsv($file, [
                    $item->sku,
                    $item->name,
                    $item->category->name ?? '-',
                    $item->supplier->name ?? '-',
                    $item->purchase_price,
                    $item->selling_price,
                    $item->minimum_stock,
                    $item->current_stock ?? $item->stock ?? 0,
                    $item->description ?? '-'
                ], ';');
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    // 2. UNDUH TEMPLATE UNTUK CONTOH IMPORT
    public function templateImport()
    {
        $filename = "template-import-produk.csv";
        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=\"$filename\"",
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, ['SKU', 'Nama Produk', 'Kategori', 'Supplier', 'Harga Beli', 'Harga Jual', 'Min Stok', 'Deskripsi']);
            fputcsv($file, ['BRG-101', 'Contoh Mouse Wireless', 'Elektronik', 'PT Sumber Makmur', '50000', '75000', '5', 'Spesifikasi contoh...']);
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    // 3. IMPORT DATA DARI FILE CSV (KEBAL FORMAT EXCEL)
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), 'r');

        // Lewati baris header pertama
        fgetcsv($handle);

        $importedCount = 0;

        DB::beginTransaction();
        try {
            while (($row = fgetcsv($handle, 1000, ",")) !== false) {
                // Lewati baris kosong
                if (!isset($row[0]) || empty(trim($row[0]))) continue;

                // FITUR PINTAR: Jika Excel membungkus seluruh baris menjadi 1 kolom saja
                if (count($row) === 1 && (str_contains($row[0], ',') || str_contains($row[0], ';'))) {
                    $delimiter = str_contains($row[0], ';') ? ';' : ',';
                    $row = str_getcsv($row[0], $delimiter);
                }

                $sku         = trim(str_replace(['"', "'"], '', $row[0] ?? ''));
                $name        = trim(str_replace(['"', "'"], '', $row[1] ?? 'Produk Tanpa Nama'));
                $catName     = trim(str_replace(['"', "'"], '', $row[2] ?? 'Umum'));
                $supName     = trim(str_replace(['"', "'"], '', $row[3] ?? 'Umum'));
                $buyPrice    = (float) preg_replace('/[^0-9.]/', '', $row[4] ?? 0);
                $sellPrice   = (float) preg_replace('/[^0-9.]/', '', $row[5] ?? 0);
                $minStock    = (int) preg_replace('/[^0-9]/', '', $row[6] ?? 5);
                $description = isset($row[7]) ? trim(str_replace(['"', "'"], '', $row[7])) : null;

                if (empty($sku)) continue;

                $category = Category::firstOrCreate(['name' => $catName]);
                $supplier = Supplier::firstOrCreate(['name' => $supName]);

                Product::updateOrCreate(
                    ['sku' => $sku],
                    [
                        'name'           => $name,
                        'category_id'    => $category->id,
                        'supplier_id'    => $supplier->id,
                        'purchase_price' => $buyPrice,
                        'selling_price'  => $sellPrice,
                        'minimum_stock'  => $minStock,
                        'description'    => $description,
                    ]
                );

                $importedCount++;
            }

            DB::commit();
            fclose($handle);

            ActivityLog::record(
                'IMPORT',
                'Produk',
                "Mengimpor {$importedCount} data produk melalui berkas CSV"
            );

            return redirect()->route('products.index')->with('success', "Berhasil mengimpor {$importedCount} data produk.");
        } catch (\Exception $e) {
            DB::rollBack();
            fclose($handle);
            return redirect()->route('products.index')->with('error', "Gagal mengimpor produk: " . $e->getMessage());
        }
    }
}