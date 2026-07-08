<?php

namespace App\Catalogo\Modelo;

class Producto
{
    public function __construct(
        public readonly int $id,
        public readonly int $categoriaId,
        public readonly string $nombre,
        public readonly float $precio,
        public readonly ?string $imagen,
        public readonly bool $disponible,
    ) {
    }

    public static function desdeFila(array $fila): self
    {
        return new self(
            id: (int) $fila['id'],
            categoriaId: (int) $fila['categoria_id'],
            nombre: $fila['nombre'],
            precio: (float) $fila['precio'],
            imagen: $fila['imagen'],
            disponible: (bool) $fila['disponible'],
        );
    }
}
