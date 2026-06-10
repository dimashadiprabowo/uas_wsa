<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

/**
 * @authenticated
 */
class ProductController extends Controller
{
    /**
     * @group Products
     *
     * Menampilkan daftar produk dengan pagination, search, dan relasi kategori.
     *
     * @queryParam search string Kata kunci pencarian nama, brand, atau deskripsi. Example: laptop
     * @queryParam per_page integer Jumlah data per halaman. Example: 10
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $products = Product::query()
            ->with('category')
            ->search($request->string('search')->toString())
            ->latest()
            ->paginate($request->integer('per_page', 10))
            ->withQueryString();

        return ProductResource::collection($products);
    }

    /**
     * @group Products
     *
     * Menyimpan produk baru dengan upload gambar.
     *
     * @bodyParam category_id integer required ID kategori. Example: 1
     * @bodyParam name string required Nama produk. Example: Laptop ASUS TUF A15
     * @bodyParam description string Deskripsi produk. Example: Laptop gaming dengan RTX series.
     * @bodyParam price number required Harga produk. Example: 15999000
     * @bodyParam stock integer required Stok produk. Example: 15
     * @bodyParam brand string required Brand produk. Example: ASUS
     * @bodyParam is_active boolean Status aktif produk. Example: true
     * @bodyParam image file Gambar produk format jpg/png.
     */
    public function store(StoreProductRequest $request): ProductResource
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::query()->create($validated);

        return new ProductResource($product->load('category'));
    }

    /**
     * @group Products
     *
     * Menampilkan detail produk beserta kategori.
     */
    public function show(Product $product): ProductResource
    {
        return new ProductResource($product->load('category'));
    }

    /**
     * @group Products
     *
     * Mengubah produk dan mengganti gambar bila diperlukan.
     *
     * @bodyParam category_id integer ID kategori. Example: 2
     * @bodyParam name string Nama produk. Example: Monitor MSI 27 Inch
     * @bodyParam description string Deskripsi produk.
     * @bodyParam price number Harga produk. Example: 2999000
     * @bodyParam stock integer Stok produk. Example: 12
     * @bodyParam brand string Brand produk. Example: MSI
     * @bodyParam is_active boolean Status aktif produk. Example: true
     * @bodyParam image file Gambar produk format jpg/png.
     */
    public function update(UpdateProductRequest $request, Product $product): ProductResource
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return new ProductResource($product->fresh()->load('category'));
    }

    /**
     * @group Products
     *
     * Menghapus produk dan file gambarnya.
     */
    public function destroy(Product $product): JsonResponse
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return response()->json(['message' => 'Produk berhasil dihapus.']);
    }
}
