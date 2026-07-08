<?php

namespace App\Catalogo\Modelo;

class Categoria
{
    public function __construct(
        public readonly int $id,
        public readonly string $nombre,
        public readonly ?string $emoji,
        public readonly int $orden,
    ) {
    }

    public static function desdeFila(array $fila): self
    {
        return new self(
            id: (int) $fila['id'],
            nombre: $fila['nombre'],
            emoji: $fila['emoji'],
            orden: (int) $fila['orden'],
        );
    }
}
