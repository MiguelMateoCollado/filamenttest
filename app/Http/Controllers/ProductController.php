<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    private function most_expensive_product($request, $categories)
    {
        $maxPriceProduct = Product::all();
        $this->filter_by_search($request, $maxPriceProduct);
        $this->filter_by_category($request, $maxPriceProduct, $categories);
        $maxPriceProduct = $maxPriceProduct->sortByDesc("price")->select("price")->first();
        return  $maxPriceProduct;
    }
    private function filter_by_price($request, $query)
    {
        if ($request->has('minPrice') && is_numeric($request->minPrice)) {
            // Log::info('Filtrando por precio mínimo: ' . $request->minPrice);
            $query->where('price', '>=', $request->minPrice);    
        }
    
        if ($request->has('maxPrice') && is_numeric($request->maxPrice)) {
            // Log::info('Filtrando por precio máximo: ' . $request->maxPrice);
            $query->where('price', '<=', $request->maxPrice);
        }
    }
    private function filter_by_category($request, $query, $categories)
    {
        if ($request->has('categories') && !empty($categories)) {
            $query->whereIn('category_id', $categories);
        }
    }
    private function filter_by_search($request, $query)
    {
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where('name', 'LIKE', '%' . $searchTerm . '%');
        }
    }
    private function order_by_price($request,$query){
        error_log($request->orderByPrice);
        if ($request->has('orderByPrice') && $request->orderByPrice == 'asc') {
            $query->orderBy('price', 'asc');
        }else{
            $query->orderBy('price', 'desc');
        }
    }

    public function get(Request $request)
    {
        // dd($request->all());
        error_log($request->orderByPrice);
        $query = Product::with('category');
        $categories = collect($request->categories)->flatten()->toArray();
        $this->filter_by_price($request, $query);
        $this->filter_by_search($request, $query);
        $this->filter_by_category($request, $query, $categories);
        $maxPrice = $this->most_expensive_product($request, $categories);
        $this->order_by_price($request,$query);
        $total_items = $query->count();
        $products = $query->paginate(12);
        return response()->json([
            "products" => $products,
            "max_price" => $maxPrice,
            "total_items" => $total_items
        ]);
    }
    public function get_by_slug(Request $request)
    {
        $product = Product::with('category')->where('slug', $request->slug)->first();
        return response()->json($product);
    }
}
