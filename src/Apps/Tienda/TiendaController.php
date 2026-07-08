<?php

namespace App\Apps\Tienda;

use App\Catalogo\DAO\CategoriaDAO;
use App\Catalogo\DAO\ProductoDAO;
use App\Core\Database;
use App\Core\View;

class TiendaController
{
    // Todo lo que es específico de ESTA app (no del genérico Catálogo) vive aquí
    private const IVA = 0.21;

    public function catalogo(): string
    {
        $conexion = Database::get('tienda');

        $categorias = (new CategoriaDAO($conexion))->listarTodas();
        $productos  = (new ProductoDAO($conexion))->listarDisponibles();

        // Agrupamos productos por categoría para pintarlos en la vista
        $productosPorCategoria = [];
        foreach ($categorias as $categoria) {
            $productosPorCategoria[$categoria->id] = array_filter(
                $productos,
                fn ($producto) => $producto->categoriaId === $categoria->id
            );
        }

        return View::render('tienda.catalogo', [
            'categorias' => $categorias,
            'productosPorCategoria' => $productosPorCategoria,
            'iva' => self::IVA,
        ]);
    }
}
