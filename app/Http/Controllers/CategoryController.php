<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\CategoryService;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Requests\ImportExcelRequest;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index(Request $request)
    {
        if (!$request->ajax() && !$request->wantsJson()) {
            return view('categories.index');
        }

        $query = Category::query();

        if ($search = $request->get('search')) {
            $cleanSearch = preg_replace('/[+\-><()~@*]/', ' ', $search);
            $cleanSearch = trim($cleanSearch);

            if (!empty($cleanSearch)) {
                $query->whereRaw("MATCH(name) AGAINST(? IN BOOLEAN MODE)", ["$cleanSearch*"]);
            }

        }

        $sortField = $request->get('sort_field', 'created_at');
        $sortDirection = $request->get('sort_direction', 'desc');
        $allowedSorts = ['name', 'created_at']; 
        
        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortDirection);
        }

        $limit = $request->get('limit', 10);
        $data = $query->simplePaginate($limit);

        return response()->json($data);
    }

    public function store(StoreCategoryRequest $request)
    {
        try {
            $this->categoryService->create($request->validated());
            return response()->json(['status' => 'success', 'message' => 'Kategori berhasil dibuat!']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function show(Category $category)
    {
        return response()->json($category);
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        try {
            $this->categoryService->update($category, $request->validated());
            return response()->json(['status' => 'success', 'message' => 'Kategori berhasil diupdate!']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy(Category $category)
    {
        try {
            $this->categoryService->delete($category);
            return response()->json([
                'status' => 'success', 
                'message' => 'Kategori berhasil dihapus!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error', 
                'message' => $e->getMessage()
            ], 422);
        }
    }
    
    public function template()
    {
        return $this->categoryService->downloadTemplate();
    }

    public function import(ImportExcelRequest $request)
    {
        try {
            $this->categoryService->importData($request->file('file'));
            
            return response()->json([
                'status' => 'success', 
                'message' => 'Data berhasil diimport!'
            ]);
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorMessages = [];
            
            foreach ($failures as $failure) {
                $errorMessages[] = "Baris " . $failure->row() . ": " . implode(', ', $failure->errors());
            }

            return response()->json([
                'status' => 'error', 
                'message' => 'Gagal Import: ' . implode(' | ', $errorMessages)
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error', 
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
