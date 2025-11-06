<?php

declare(strict_types=1);

namespace TallerPHP\Ventas;

use TallerPHP\Common\TableFormattable;

/**
 * Clase Producto - Agrupa las ventas de un producto
 */
class Producto implements TableFormattable
{
    private string $nombre;
    private array $ventas = [];
    
    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }
    
    public function agregarVenta(Venta $venta): void
    {
        $this->ventas[] = $venta;
    }
    
    public function getNombre(): string
    {
        return $this->nombre;
    }
    
    public function getVentas(): array
    {
        return $this->ventas;
    }
    
    public function getCantidadVendida(): int
    {
        return array_sum(array_map(fn($venta) => $venta->getCantidad(), $this->ventas));
    }
    
    public function getNumeroVentas(): int
    {
        return count($this->ventas);
    }
    
    public function getIngresoTotal(): float
    {
        return array_sum(array_map(fn($venta) => $venta->getMontoTotal(), $this->ventas));
    }
    
    public function getPrecioPromedio(): float
    {
        return $this->getCantidadVendida() > 0 ? $this->getIngresoTotal() / $this->getCantidadVendida() : 0;
    }
    
    public function getClientePrincipal(): string
    {
        if (empty($this->ventas)) {
            return '';
        }
        
        $clientes = [];
        foreach ($this->ventas as $venta) {
            $cliente = $venta->getCliente();
            $clientes[$cliente] = ($clientes[$cliente] ?? 0) + $venta->getCantidad();
        }
        
        arsort($clientes);
        return array_key_first($clientes) ?? '';
    }
    
    public function getFechaUltimaVenta(): string
    {
        if (empty($this->ventas)) {
            return '';
        }
        
        $fechas = array_map(fn($venta) => $venta->getFecha(), $this->ventas);
        return max($fechas);
    }
    
    public function getTableHeaders(): array
    {
        return ['Producto', 'Cantidad', 'Ventas', 'Ingresos', 'Precio Prom.', 'Cliente Princ.'];
    }
    
    public function getTableRow(): array
    {
        return [
            $this->nombre,
            (string)$this->getCantidadVendida(),
            (string)$this->getNumeroVentas(),
            '$' . number_format($this->getIngresoTotal(), 2),
            '$' . number_format($this->getPrecioPromedio(), 2),
            $this->getClientePrincipal()
        ];
    }
}
