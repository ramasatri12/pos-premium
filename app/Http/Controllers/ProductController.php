<?php

namespace App\Http\Controllers;


use App\Models\Category;
use App\Models\Product;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\CreateProductRequest;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }
    

    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            $query = Product::with(['category', 'variants'])
                ->withCount('variants');

            if ($search = $request->input('search')) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhereHas('variants', function($v) use ($search) {
                          $v->where('sku', 'like', "$search%")
                            ->orWhere('barcode', $search);
                      });
                });
            }

            $products = $query->latest()->simplePaginate(10);

            return ProductResource::collection($products);
        }

        $categories = Category::select('id', 'name')->orderBy('name')->get();
        return view('products.index', compact('categories'));
    }

    public function edit(Product $product)
    {
        return response()->json([
            'status' => 'success',
            'data' => new ProductResource($product->load(['category', 'variants']))
        ]);
    }

    public function update(Product $product, CreateProductRequest $request)
    {
        try {
            $this->productService->updateProduct($product, $request->validated());

            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Produk berhasil diperbarui!',
                    'redirect' => route('products.index')
                ]);
            }

            return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui!');

        } catch (\Exception $e) {
            // Error handling
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $e->getMessage()
                ], 500);
            }
            
            return back()->withErrors($e->getMessage())->withInput();
        }
    }

    public function store(CreateProductRequest $request)
    {
        try {
            $this->productService->createProduct($request->validated());

            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Produk berhasil disimpan!',
                    'redirect' => route('products.index')
                ]);
            }

            return redirect()->route('products.index')->with('success', 'Produk berhasil disimpan!');

        } catch (\Exception $e) {
            // Error handling
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $e->getMessage()
                ], 500);
            }
            
            return back()->withErrors($e->getMessage())->withInput();
        }
    }

    public function destroy(Product $product, Request $request)
    {
        try {
            $this->productService->deleteProduct($product);

            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Produk berhasil dihapus!'
                ]);
            }

            return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');

        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Gagal menghapus: ' . $e->getMessage()
                ], 500);
            }
            return back()->withErrors($e->getMessage());
        }
    }
}