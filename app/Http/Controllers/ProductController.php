<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProductService;
use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use Illuminate\Http\JsonResponse;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * @OA\Tag(
 *     name="Products",
 *     description="API Endpoints for Products CRUD"
 * )
 */
class ProductController extends Controller
{
    use AuthorizesRequests;
    protected $service;

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }
    /**
     * @OA\Get(
     *     path="/api/products",
     *     summary="Get list of products",
     *     tags={"Products"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="Successful operation")
     * )
     */
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Product::class);
        $filters = [
            'price_min' => request('price_min'),
            'price_max' => request('price_max'),
            'stock_min' => request('stock_min'),
            'stock_max' => request('stock_max'),
        ];
        $filters = array_filter($filters, fn($v) => $v !== null && $v !== '');
        $perPage = request('per_page', 10);
        $products = $this->service->list($perPage, $filters);
        // dd($products->toArray());
        $pagination = $products->toArray();
        $pagination['data'] = ProductResource::collection($products->items());
        return response()->json([
            'message' => 'Lista de produtos obtida com sucesso',
            'data' => $pagination,
            'errors' => null,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/products",
     *     summary="Create a new product",
     *     tags={"Products"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","price","stock_quantity"},
     *             @OA\Property(property="name", type="string", example="Tênis Fila"),
     *             @OA\Property(property="description", type="string", example="Cor branca e número 44"),
     *             @OA\Property(property="price", type="number", example=500.00),
     *             @OA\Property(property="stock_quantity", type="integer", example=10)
     *         )
     *     ),
     *     @OA\Response(response=201, description="Product created successfully")
     * )
     */
    public function store(StoreProductRequest $request): JsonResponse
    {

        $this->authorize('create', Product::class);
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $path = $image->store('products', 'public');
            $validated['image_path'] = $path;
        }

        $product = $this->service->create($validated);
        return response()->json([
            'message' => 'Produto criado com sucesso',
            'data' => new ProductResource($product),
            'errors' => null,
        ], 201);
    }

    /**
     * @OA\Get(
     *     path="/api/products/{id}",
     *     summary="Get product details",
     *     tags={"Products"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=404, description="Product not found")
     * )
     */
    public function show(string $id) : JsonResponse
    {
        $product = $this->service->get($id);
        if (!$product) {
            return response()->json([
                'message' => 'Produto não encontrado',
                'errors' => ['Produto não encontrado'],
            ], 404);
        }
        $this->authorize('view', $product);
        return response()->json([
            'message' => 'Detalhes do produto obtidos com sucesso',
            'data' => new ProductResource($product),
            'errors' => null,
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/products/{id}",
     *     summary="Update a product",
     *     tags={"Products"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","price","stock_quantity"},
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="description", type="string"),
     *             @OA\Property(property="price", type="number", format="float"),
     *             @OA\Property(property="stock_quantity", type="integer")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Product updated successfully"),
     *     @OA\Response(response=404, description="Product not found")
     * )
     */
    public function update(UpdateProductRequest $request, string $id): JsonResponse
    {
        $product = $this->service->get($id);
        if (!$product) {
            return response()->json([
                'message' => 'Produto não encontrado',
                'errors' => ['Produto não encontrado'],
            ], 404);
        }
        $this->authorize('update', $product);
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $path = $image->store('products', 'public');
            $validated['image_path'] = $path;
        }

        $product = $this->service->update($product, $validated);
        return response()->json([
            'message' => 'Produto atualizado com sucesso',
            'data' => new ProductResource($product),
            'errors' => null,
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/api/products/{id}",
     *     summary="Delete a product",
     *     tags={"Products"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Product deleted successfully"),
     *     @OA\Response(response=404, description="Product not found")
     * )
     */
    public function destroy(string $id): JsonResponse
    {
        $product = $this->service->get($id);
        if (!$product) {
            return response()->json([
                'message' => 'Produto não encontrado',
                'errors' => ['Produto não encontrado'],
            ], 404);
        }
        $this->authorize('delete', $product);
        $this->service->delete($product);
        return response()->json([
            'message' => 'Produto excluído com sucesso',
            'data' => null,
            'errors' => null,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/products/{id}/image",
     *     summary="Upload product image",
     *     tags={"Products"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
    *         required=true,
    *         @OA\MediaType(
    *             mediaType="multipart/form-data",
    *             @OA\Schema(
    *                 type="object",
    *                 @OA\Property(
    *                     property="image",
    *                     type="string",
    *                     format="binary"
    *                 )
    *             )
    *         )
    *     ),
     *     @OA\Response(response=200, description="Image uploaded successfully"),
     *     @OA\Response(response=404, description="Product not found")
     * )
     */
    public function uploadImage(Request $request, $id): JsonResponse
    {
        $product = $this->service->get($id);
        if (!$product) {
            return response()->json([
                'message' => 'Produto não encontrado',
                'errors' => ['Produto não encontrado'],
            ], 404);
        }
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $path = $image->store('products', 'public');
            $product->image_path = $path;
            $product->save();
            return response()->json([
                'message' => 'Imagem enviada com sucesso',
                'data' => new ProductResource($product),
                'errors' => null,
            ]);
        }
        return response()->json([
            'message' => 'Nenhuma imagem enviada',
            'errors' => ['Nenhuma imagem enviada'],
        ], 422);
    }
}
