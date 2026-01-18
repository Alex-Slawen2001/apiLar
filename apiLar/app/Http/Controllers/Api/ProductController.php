<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->with('category');

        /**
         * Фильтры
         */

        if ($search = $request->query('q')) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        }

        // price_from
        if ($priceFrom = $request->query('price_from')) {
            if (is_numeric($priceFrom)) {
                $query->where('price', '>=', $priceFrom);
            }
        }

        // price_to
        if ($priceTo = $request->query('price_to')) {
            if (is_numeric($priceTo)) {
                $query->where('price', '<=', $priceTo);
            }
        }

        // category_id
        if ($categoryId = $request->query('category_id')) {
            $query->where('category_id', $categoryId);
        }

        // in_stock (true/false)
        if (!is_null($request->query('in_stock'))) {
            $inStockParam = $request->query('in_stock');

            // Корректно приводим строку к bool: "true", "false", "1", "0"
            $inStock = filter_var($inStockParam, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

            if (!is_null($inStock)) {
                $query->where('in_stock', $inStock);
            }
        }

        // rating_from
        if ($ratingFrom = $request->query('rating_from')) {
            if (is_numeric($ratingFrom)) {
                $query->where('rating', '>=', $ratingFrom);
            }
        }

        /**
         * Сортировка
         *
         * Допустимые значения:
         * - price_asc
         * - price_desc
         * - rating_desc
         * - newest
         */
        $sort = $request->query('sort');

        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;

            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;

            case 'rating_desc':
                $query->orderBy('rating', 'desc');
                break;

            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;

            default:
                $query->orderBy('id', 'asc');
                break;
        }

        /**
         * Пагинация
         */

        $perPage = (int) $request->query('per_page', 15);
        $perPage = $perPage > 0 ? min($perPage, 100) : 15;

        $products = $query->paginate($perPage);

        return response()->json($products);
    }
}
