<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @authenticated
 */
class CategoryController extends Controller
{
    /**
     * @group Categories
     *
     * Menampilkan seluruh kategori produk.
     */
    public function index(): AnonymousResourceCollection
    {
        return CategoryResource::collection(Category::query()->latest()->get());
    }

    /**
     * @group Categories
     *
     * Menyimpan kategori baru.
     *
     * @bodyParam name string required Nama kategori. Example: Laptop
     * @bodyParam description string Deskripsi kategori. Example: Produk laptop untuk kerja dan gaming.
     */
    public function store(StoreCategoryRequest $request): CategoryResource
    {
        return new CategoryResource(Category::query()->create($request->validated()));
    }

    /**
     * @group Categories
     *
     * Menampilkan detail kategori.
     */
    public function show(Category $category): CategoryResource
    {
        return new CategoryResource($category);
    }

    /**
     * @group Categories
     *
     * Mengubah data kategori.
     *
     * @bodyParam name string required Nama kategori. Example: Aksesoris Gaming
     * @bodyParam description string Deskripsi kategori. Example: Aksesoris komputer premium.
     */
    public function update(UpdateCategoryRequest $request, Category $category): CategoryResource
    {
        $category->update($request->validated());

        return new CategoryResource($category->fresh());
    }

    /**
     * @group Categories
     *
     * Menghapus kategori.
     */
    public function destroy(Category $category): JsonResponse
    {
        $category->delete();

        return response()->json(['message' => 'Kategori berhasil dihapus.']);
    }
}
