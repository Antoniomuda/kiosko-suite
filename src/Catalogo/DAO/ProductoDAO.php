<?php

namespace App\Catalogo\DAO;

use App\Catalogo\Modelo\Producto;
use PDO;

class ProductoDAO
{
    public function __construct(private readonly PDO $conexion)
    {
    }

    /** @return Producto[] */
    public function listarDisponibles(): array
    {
        $stmt = $this->conexion->query(
            'SELECT * FROM productos WHERE disponible = 1 ORDER BY nombre ASC'
        );

        return array_map(
            fn (array $fila) => Producto::desdeFila($fila),
            $stmt->fetchAll()
        );
    }

    public function buscarPorId(int $id): ?Producto
    {
        $stmt = $this->conexion->prepare('SELECT * FROM productos WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $fila = $stmt->fetch();

        return $fila ? Producto::desdeFila($fila) : null;
    }
}
