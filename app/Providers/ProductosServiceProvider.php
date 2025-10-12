<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class ProductosServiceProvider extends ServiceProvider
{
    public function filterBySearch($productos, $search = null)
    {
        if (!empty($search)) {
            $productos = array_filter($productos, function ($producto) use ($search) {
                // Asegúrate de que exista la clave 'nombre' en el producto
                return isset($producto['nombre']) && stripos($producto['nombre'], $search) !== false;
            });
        }
        return $productos;
    }

    public function getMaxPrice($productos)
    {
        $precioMaximoGlobal = 0; // Inicializamos para evitar errores

        if (!empty($productos)) {
            $precios = array_column($productos, 'precio');
            $precios = array_map('floatval', $precios); // Asegura conversión numérica
            $precioMaximoGlobal = max($precios);
        }
        return $precioMaximoGlobal;
    }
    public function FilterByRangePrice($productos, $minPrice, $maxPrice)
    {

        if (intval($minPrice) === 0 && intval($maxPrice) === 0) {
            return $productos;
        }

        if ($minPrice !== null && $maxPrice !== null) {
            $productos = array_filter($productos, function ($producto) use ($minPrice, $maxPrice) {
                return intval($producto['precio']) >= $minPrice && intval($producto['precio']) <= $maxPrice;
            });
        }
        return $productos;
    }

    public function sortByPrecio(array $productos, $direction = 'asc')
    {
        $direction = strtolower($direction);
        if (!in_array($direction, ['asc', 'desc'])) {
            $direction = 'asc'; // Valor por defecto
        }

        usort($productos, function ($a, $b) use ($direction) {
            $precioA = isset($a['precio']) ? floatval($a['precio']) : 0;
            $precioB = isset($b['precio']) ? floatval($b['precio']) : 0;

            if ($precioA == $precioB) return 0;

            return $direction === 'desc'
                ? ($precioA < $precioB ? 1 : -1)
                : ($precioA > $precioB ? 1 : -1);
        });

        return $productos;
    }
    public function filterByCategories($productos, $categories)
    {
        if (empty($categories)) {
            return $productos;
        }
        if (!is_array($categories)) {
            $categories = [$categories]; // fuerza array
        }
        $categories = array_map('intval', $categories);
        // dd($categories);

        return array_filter($productos, function ($producto) use ($categories) {
            // Ajusta según el campo que tengas en tu objeto
            return in_array($producto['id_categoria'] ?? null, $categories);
        });
    }
}
