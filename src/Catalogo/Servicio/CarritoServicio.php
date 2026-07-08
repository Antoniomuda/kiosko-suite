<?php
namespace App\Catalogo\Servicio;
/**
 * Description of CarritoServicio
 *
 * @author murillodavilaantonio
 */

/**
 * Carrito de la compra, guardado en sesión.
 *
 * IMPORTANTE: solo guardamos producto_id => cantidad, NUNCA el precio.
 * El precio se recalcula siempre desde la base de datos al mostrar el
 * carrito y al confirmar el pedido — así, si alguien manipulase el
 * formulario del navegador, no podría "regalarse" un precio distinto.
 */
class CarritoServicio
{
    public function __construct(private readonly string $clave)
    {
        if (!isset($_SESSION['carritos'][$this->clave])) {
            $_SESSION['carritos'][$this->clave] = [];
        }
    }

    public function agregar(int $productoId, int $cantidad = 1): void
    {
        $actual = $_SESSION['carritos'][$this->clave][$productoId] ?? 0;
        $_SESSION['carritos'][$this->clave][$productoId] = $actual + $cantidad;
    }
     public function decrementar(int $productoId, int $cantidad = 1): void
    {
        if (!isset($_SESSION['carritos'][$this->clave][$productoId])) {
            return;
        }

        $_SESSION['carritos'][$this->clave][$productoId] -= $cantidad;

        if ($_SESSION['carritos'][$this->clave][$productoId] <= 0) {
            unset($_SESSION['carritos'][$this->clave][$productoId]);
        }
    }

    public function quitar(int $productoId): void
    {
        unset($_SESSION['carritos'][$this->clave][$productoId]);
    }

    public function vaciar(): void
    {
        $_SESSION['carritos'][$this->clave] = [];
    }

    /** @return array<int, int> producto_id => cantidad */
    public function cantidades(): array
    {
        return $_SESSION['carritos'][$this->clave];
    }

    public function estaVacio(): bool
    {
        return count($this->cantidades()) === 0;
    }
}
