<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;

use Illuminate\Http\Request; // <-- Esto es clave

use App\Traits\HttpRequest;
use App\Models\Product;
use Illuminate\Support\Facades\Http;
use App\Services\ProductoService;

class ProductController extends Controller
{
    use HttpRequest;
    private ProductoService $productoService;
      // Laravel inyecta automáticamente el service en el constructor
    public function __construct(ProductoService $productoService) {
            $this->productoService = $productoService;
    }
    public function get_products_api_coop(Request $request)
    {

        $page = max(intval($request->query('page', 1)), 1);       // Página actual
        $perPage = min(intval($request->query('limit', 13)), 100); // Productos por página
        $offset = max(intval($request->query('offset', 0)), 0);
        $order = $request->query('orderBy', "asc"); // solo acepta 'asc' o 'desc'
        $search = $request->query('search');
        $categories = $request->query('categories', []);
        $allProducts = $this->HttpExternalApiGet('https://192.168.200.188:8443/producto/')->json();

        $productos = $allProducts['productos'] ?? [];

        $productos = $this->productoService->filterBySearch($productos, $search);

        $productos = $this->productoService->filterByCategories($productos, $categories); // 👈 nuevo

        $max_price = $this->productoService->getMaxPrice($productos);

        $productos = $this->productoService->FilterByRangePrice($productos, $request->query('minPrice'), $request->query('maxPrice'));
        $productos = $this->productoService->sortByPrecio($productos, $order);


        $productos = array_values($productos); // Reindexar

        $total = count($productos);
        $offset = ($page - 1) * $perPage;
        $productosPaginados = array_slice($productos, $offset, $perPage);

        return response()->json([
            'productos' => $productosPaginados,
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            "max_price" => $max_price,
            'has_more' => $offset + $perPage < $total, // Para useInfiniteQuery
        ]);
    }


}
