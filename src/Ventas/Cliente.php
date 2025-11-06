<?php

declare(strict_types=1);

namespace TallerPHP\Ventas;

use TallerPHP\Common\TableFormattable;

/**
 * Clase Cliente - Agrupa las compras de un cliente
 */
class Cliente implements TableFormattable
{
    private string $nombre;
    private array $compras = [];
    
    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }
    
    public function agregarCompra(Venta $venta): void
    {
        $this->compras[] = $venta;
    }
    
    public function getNombre(): string
    {
        return $this->nombre;
    }
    
    public function getCompras(): array
    {
        return $this->compras;
    }
    
    public function getTotalGastado(): float
    {
        return array_sum(array_map(fn($venta) => $venta->getMontoTotal(), $this->compras));
    }
    
    public function getCantidadCompras(): int
    {
        return count($this->compras);
    }
    
    public function getPromedioCompra(): float
    {
        return $this->getCantidadCompras() > 0 ? $this->getTotalGastado() / $this->getCantidadCompras() : 0;
    }
    
    public function getTotalProductosComprados(): int
    {
        return array_sum(array_map(fn($venta) => $venta->getCantidad(), $this->compras));
    }
    
    public function getFechaUltimaCompra(): string
    {
        if (empty($this->compras)) {
            return '';
        }
        
        $fechas = array_map(fn($venta) => $venta->getFecha(), $this->compras);
        return max($fechas);
    }
    
    public function getProductoMasComprado(): string
    {
        if (empty($this->compras)) {
            return '';
        }
        
        $productos = [];
        foreach ($this->compras as $venta) {
            $producto = $venta->getProducto();
            $productos[$producto] = ($productos[$producto] ?? 0) + $venta->getCantidad();
        }
        
        return array_key_first(array_slice(arsort($productos) ? $productos : [], 0, 1, true)) ?? '';
    }
    
    public function getTableHeaders(): array
    {
        return ['Cliente', 'Total Gastado', 'Compras', 'Productos', 'Promedio', 'Última Compra'];
    }
    
    public function getTableRow(): array
    {
        return [
            $this->nombre,
            '$' . number_format($this->getTotalGastado(), 2),
            (string)$this->getCantidadCompras(),
            (string)$this->getTotalProductosComprados(),
            '$' . number_format($this->getPromedioCompra(), 2),
            $this->getFechaUltimaCompra()
        ];
    }
}
