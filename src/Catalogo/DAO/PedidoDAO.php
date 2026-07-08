<?php

namespace App\Catalogo\DAO;

use PDO;
/**
 * Description of PedidoDAO
 *
 * @author murillodavilaantonio
 */
class PedidoDAO
{
    public function __construct(private readonly PDO $conexion)
    {
    }

    /**
     * @param array<int, array{cantidad:int, precio_unitario:float}> $lineas producto_id => datos
     */
    public function crear(int $kioskoId, array $lineas): int
    {
        $total = 0.0;
        foreach ($lineas as $linea) {
            $total += $linea['cantidad'] * $linea['precio_unitario'];
        }

        $this->conexion->beginTransaction();

        try {
            $stmt = $this->conexion->prepare(
                'INSERT INTO pedidos (kiosko_id, estado, total) VALUES (:kiosko_id, :estado, :total)'
            );
            $stmt->execute([
                'kiosko_id' => $kioskoId,
                'estado'    => 'pagado',
                'total'     => $total,
            ]);

            $pedidoId = (int) $this->conexion->lastInsertId();

            $stmtLinea = $this->conexion->prepare(
                'INSERT INTO pedido_lineas (pedido_id, producto_id, cantidad, precio_unitario)
                 VALUES (:pedido_id, :producto_id, :cantidad, :precio_unitario)'
            );

            foreach ($lineas as $productoId => $linea) {
                $stmtLinea->execute([
                    'pedido_id'       => $pedidoId,
                    'producto_id'     => $productoId,
                    'cantidad'        => $linea['cantidad'],
                    'precio_unitario' => $linea['precio_unitario'],
                ]);
            }

            $this->conexion->commit();

            return $pedidoId;
        } catch (\Throwable $e) {
            $this->conexion->rollBack();
            throw $e;
        }
    }
}
