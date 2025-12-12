<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Imports\ProductsImport;
use App\Exports\ProductsExport;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $query = Product::query();
        
        if ($search) {
            $query->where('nama_barang', 'like', '%' . $search . '%')
                  ->orWhere('kode_barang', 'like', '%' . $search . '%')
                  ->orWhere('kategori_barang', 'like', '%' . $search . '%');
        }
        
        $products = $query->orderBy('nama_barang')->paginate(15);
        return view('products.index', compact('products', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::orderBy('nama_kategori')->get();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->hasFile('excel_file')) {
            // Handle Excel import
            $request->validate([
                'excel_file' => 'required|mimes:xlsx,xls,csv|max:2048',
            ]);

            try {
                Excel::import(new ProductsImport(), $request->file('excel_file'));
                return redirect()->route('products.index')->with('success', 'Barang berhasil diimpor dari Excel.');
            } catch (\Exception $e) {
                return redirect()->route('products.index')->withErrors(['Import gagal: ' . $e->getMessage()]);
            }
        } else {
            // Handle single product creation
            $validated = $request->validate([
                'nama_barang' => 'required|string|max:255',
                'kategori_barang' => 'required|string|max:255',
                'kode_barang' => 'required|string|max:255',
                'warna' => 'required|string|max:255',
                'barcode' => 'required|string|max:255',
                'rincian_yard' => 'required|string',
            ]);

            Product::create($validated);
            return redirect()->route('products.index')->with('success', 'Barang berhasil ditambahkan.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): View
    {
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): View
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());
        return redirect()->route('products.index')->with('success', 'Barang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Barang berhasil dihapus.');
    }

    /**
     * Export products to Excel.
     */
    public function export(): BinaryFileResponse
    {
        return Excel::download(new ProductsExport, 'products.xlsx');
    }

    /**
     * Handle uploaded Excel file and show a preview before importing.
     */
    public function import(Request $request): View
    {
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);
        $file = $request->file('excel_file');

        // Store uploaded file temporarily so we can import on confirmation
        $storedPath = $file->store('imports');

        // Resolve absolute path for reading
        $fullPath = Storage::path($storedPath);

        // Read the file into arrays (first sheet) from the stored file
        $sheets = Excel::toArray([], $fullPath);
        $rows = $sheets[0] ?? [];

        return view('products.import_preview', [
            'rows' => $rows,
            'storedPath' => $storedPath,
        ]);
    }

    /**
     * Confirm import: run the real import and persist records.
     */
    public function importConfirm(Request $request): RedirectResponse
    {
        $request->validate([
            'storedPath' => 'required|string',
        ]);

        $path = $request->input('storedPath');

        if (! Storage::exists($path)) {
            return redirect()->route('products.index')->withErrors(['File import tidak ditemukan.']);
        }

        try {
            $fullPath = Storage::path($path);
            Excel::import(new ProductsImport(), $fullPath);
            // remove temporary file after import
            Storage::delete($path);
            return redirect()->route('products.index')->with('success', 'Barang berhasil diimpor dari Excel.');
        } catch (\Exception $e) {
            return redirect()->route('products.index')->withErrors(['Import gagal: ' . $e->getMessage()]);
        }
    }

    /**
     * Print selected products.
     */
    public function print(Request $request): View
    {
        $request->validate([
            'selected_products' => 'required|array',
            'selected_products.*' => 'integer|exists:products,id',
        ]);

        $products = Product::whereIn('id', $request->selected_products)->get();

        return view('products.print', compact('products'));
    }
}
