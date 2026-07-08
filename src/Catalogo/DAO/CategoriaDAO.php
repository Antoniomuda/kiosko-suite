<?php

namespace App\Catalogo\DAO;

use App\Catalogo\Modelo\Categoria;
use PDO;

/**
 * DAO genérico de categorías. La conexión (PDO) se recibe por constructor
 * en vez de pedirla aquí dentro con Database::get('tienda'), que sería
 * fijar esta clase a una única app. Así, el mismo CategoriaDAO sirve
 * igual para Tienda, Restaurante o Discoteca: cada Controller le pasa
 * la conexión de SU base de datos.
 */
class CategoriaDAO
{
    public function __construct(private readonly PDO $conexion)
    {
    }

    /** @return Categoria[] */
    public function listarTodas(): array
    {
        $stmt = $this->conexion->query('SELECT * FROM categorias ORDER BY orden ASC');

        return array_map(
            fn (array $fila) => Categoria::desdeFila($fila),
            $stmt->fetchAll()
        );
    }
}
