<?php

namespace App\Apps\Tienda;

use App\Catalogo\DAO\CategoriaDAO;
use App\Catalogo\DAO\PedidoDAO;
use App\Catalogo\DAO\ProductoDAO;
use App\Catalogo\Servicio\CarritoServicio;
use App\Core\Database;
use App\Core\View;

class TiendaController
{
    private const IVA = 0.21;

    private function carrito(): CarritoServicio
    {
        return new CarritoServicio('tienda');
    }

    public function catalogo(): string
    {
        $conexion = Database::get('tienda');

        $categorias = (new CategoriaDAO($conexion))->listarTodas();
        $productos  = (new ProductoDAO($conexion))->listarDisponibles();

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
            'unidadesEnCarrito' => array_sum($this->carrito()->cantidades()),
        'cantidadesEnCarrito' => $this->carrito()->cantidades(),
            ]);
    }
    
    

    public function agregarAlCarrito(int $productoId, int $cantidad = 1): void
    {
        $this->carrito()->agregar($productoId, $cantidad);
    }
    
    public function decrementarEnCarrito(int $productoId): void
    {
        $this->carrito()->decrementar($productoId);
    }

    public function quitarDelCarrito(int $productoId): void
    {
        $this->carrito()->quitar($productoId);
    }

    public function verCarrito(): string
    {
        $conexion = Database::get('tienda');
        $productoDAO = new ProductoDAO($conexion);

        $lineas = [];
        $subtotal = 0.0;

        foreach ($this->carrito()->cantidades() as $productoId => $cantidad) {
            $producto = $productoDAO->buscarPorId($productoId);

            if ($producto === null) {
                continue;
            }

            $importe = $producto->precio * $cantidad;
            $subtotal += $importe;

            $lineas[] = [
                'producto' => $producto,
                'cantidad' => $cantidad,
                'importe'  => $importe,
            ];
        }

        $totalConIva = $subtotal * (1 + self::IVA);

        return View::render('tienda.carrito', [
            'lineas' => $lineas,
            'subtotal' => $subtotal,
            'iva' => self::IVA,
            'total' => $totalConIva,
        ]);
    }

    public function confirmarPedido(): string
    {
        $conexion = Database::get('tienda');
        $productoDAO = new ProductoDAO($conexion);

        $lineasParaGuardar = [];

        foreach ($this->carrito()->cantidades() as $productoId => $cantidad) {
            $producto = $productoDAO->buscarPorId($productoId);

            if ($producto === null) {
                continue;
            }

            $lineasParaGuardar[$productoId] = [
                'cantidad' => $cantidad,
                'precio_unitario' => $producto->precio,
            ];
        }

        if (empty($lineasParaGuardar)) {
            return View::render('tienda.carrito', [
                'lineas' => [],
                'subtotal' => 0,
                'iva' => self::IVA,
                'total' => 0,
            ]);
        }

        // kiosko_id fijo a 1 de momento (simplificación): cuando montemos el
        // panel de Superadmin con gestión real de kioskos, esto vendrá del
        // token de activación del dispositivo, como en ISIK.
        $pedidoDAO = new PedidoDAO($conexion);
        $pedidoId = $pedidoDAO->crear(kioskoId: 1, lineas: $lineasParaGuardar);

        $this->carrito()->vaciar();

        return View::render('tienda.confirmacion', ['pedidoId' => $pedidoId]);
    }
}