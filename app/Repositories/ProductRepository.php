<?php

namespace App\Repositories;

use App\Models\Product;

class ProductRepository
{
    public function paginate($perPage = 10, $filters = [])
    {
    $query = Product::query()->orderByDesc('created_at');

        if (isset($filters['price_min'])) {
            $query->where('price', '>=', $filters['price_min']);
        }
        if (isset($filters['price_max'])) {
            $query->where('price', '<=', $filters['price_max']);
        }
        if (isset($filters['stock_min'])) {
            $query->where('stock_quantity', '>=', $filters['stock_min']);
        }
        if (isset($filters['stock_max'])) {
            $query->where('stock_quantity', '<=', $filters['stock_max']);
        }

        return $query->paginate($perPage);
    }

    public function find($id)
    {
        return Product::find($id);
    }

    public function create(array $data)
    {
        return Product::create($data);
    }

    public function update(Product $product, array $data)
    {
        $product->update($data);
        return $product;
    }

    public function delete(Product $product)
    {
        return $product->delete();
    }
}
