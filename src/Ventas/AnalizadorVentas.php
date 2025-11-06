<?php

declare(strict_types=1);

namespace TallerPHP\Ventas;

use TallerPHP\Common\OutputFormatter;

/**
 * Clase AnalizadorVentas - Maneja el análisis completo de ventas
 */
class AnalizadorVentas
{
    private array $ventas = [];
    private array $clientes = [];
    private array $productos = [];
    
    public function agregarVenta(
        int $id, 
        string $cliente, 
        string $producto, 
        int $cantidad, 
        float $precio, 
        string $fecha
    ): void {
        $venta = new Venta($id, $cliente, $producto, $cantidad, $precio, $fecha);
        $this->ventas[] = $venta;
        
        // Agregar a cliente
        if (!isset($this->clientes[$cliente])) {
            $this->clientes[$cliente] = new Cliente($cliente);
        }
        $this->clientes[$cliente]->agregarCompra($venta);
        
        // Agregar a producto
        if (!isset($this->productos[$producto])) {
            $this->productos[$producto] = new Producto($producto);
        }
        $this->productos[$producto]->agregarVenta($venta);
    }
    
    public function getVentas(): array
    {
        return $this->ventas;
    }
    
    public function getClientes(): array
    {
        return $this->clientes;
    }
    
    public function getProductos(): array
    {
        return $this->productos;
    }
    
    /**
     * a) Calcular total de ventas realizadas
     */
    public function getEstadisticasVentas(): array
    {
        $totalVentas = count($this->ventas);
        $totalProductos = array_sum(array_map(fn($venta) => $venta->getCantidad(), $this->ventas));
        $montoTotal = array_sum(array_map(fn($venta) => $venta->getMontoTotal(), $this->ventas));
        
        $fechas = array_map(fn($venta) => $venta->getFecha(), $this->ventas);
        $fechaInicio = !empty($fechas) ? min($fechas) : '';
        $fechaFin = !empty($fechas) ? max($fechas) : '';
        
        return [
            'total_ventas' => $totalVentas,
            'total_productos' => $totalProductos,
            'monto_total' => $montoTotal,
            'promedio_venta' => $totalVentas > 0 ? $montoTotal / $totalVentas : 0,
            'productos_por_venta' => $totalVentas > 0 ? $totalProductos / $totalVentas : 0,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'clientes_unicos' => count($this->clientes),
            'productos_unicos' => count($this->productos)
        ];
    }
    
    /**
     * b) Cliente que más ha gastado
     */
    public function getClienteMayorGasto(): ?Cliente
    {
        if (empty($this->clientes)) {
            return null;
        }
        
        $clienteTop = null;
        $gastoMax = 0;
        
        foreach ($this->clientes as $cliente) {
            $gasto = $cliente->getTotalGastado();
            if ($gasto > $gastoMax) {
                $gastoMax = $gasto;
                $clienteTop = $cliente;
            }
        }
        
        return $clienteTop;
    }
    
    /**
     * c) Producto más vendido
     */
    public function getProductoMasVendido(): ?Producto
    {
        if (empty($this->productos)) {
            return null;
        }
        
        $productoTop = null;
        $cantidadMax = 0;
        
        foreach ($this->productos as $producto) {
            $cantidad = $producto->getCantidadVendida();
            if ($cantidad > $cantidadMax) {
                $cantidadMax = $cantidad;
                $productoTop = $producto;
            }
        }
        
        return $productoTop;
    }
    
    /**
     * Obtener ranking de clientes por gasto
     */
    public function getRankingClientes(): array
    {
        $clientes = array_values($this->clientes);
        usort($clientes, fn($a, $b) => $b->getTotalGastado() <=> $a->getTotalGastado());
        return $clientes;
    }
    
    /**
     * Obtener ranking de productos por cantidad vendida
     */
    public function getRankingProductos(): array
    {
        $productos = array_values($this->productos);
        usort($productos, fn($a, $b) => $b->getCantidadVendida() <=> $a->getCantidadVendida());
        return $productos;
    }
    
    /**
     * Generar reporte completo
     */
    public function generarReporte(): void
    {
        echo "🛒 ANÁLISIS DE VENTAS - VERSIÓN PSR-4\n";
        echo OutputFormatter::createSeparator(60) . "\n\n";
        
        // a) Total de ventas
        echo "📊 a) ESTADÍSTICAS GENERALES DE VENTAS:\n";
        echo OutputFormatter::createSeparator(50, '-') . "\n";
        $stats = $this->getEstadisticasVentas();
        
        echo "• Total de ventas registradas: {$stats['total_ventas']}\n";
        echo "• Total de productos vendidos: {$stats['total_productos']} unidades\n";
        echo "• Monto total de ventas: " . OutputFormatter::formatCurrency($stats['monto_total']) . "\n";
        echo "• Promedio por venta: " . OutputFormatter::formatCurrency($stats['promedio_venta']) . "\n";
        echo "• Productos por venta: " . round($stats['productos_por_venta'], 1) . " unidades\n";
        echo "• Período: {$stats['fecha_inicio']} al {$stats['fecha_fin']}\n";
        echo "• Clientes únicos: {$stats['clientes_unicos']}\n";
        echo "• Productos únicos: {$stats['productos_unicos']}\n\n";
        
        // b) Cliente que más ha gastado
        echo "👑 b) CLIENTE QUE MÁS HA GASTADO:\n";
        echo OutputFormatter::createSeparator(50, '-') . "\n";
        $clienteTop = $this->getClienteMayorGasto();
        
        if ($clienteTop) {
            echo "🏆 Cliente: {$clienteTop->getNombre()}\n";
            echo "💰 Total gastado: " . OutputFormatter::formatCurrency($clienteTop->getTotalGastado()) . "\n";
            echo "🛒 Número de compras: {$clienteTop->getCantidadCompras()}\n";
            echo "📦 Productos comprados: {$clienteTop->getTotalProductosComprados()} unidades\n";
            echo "📈 Promedio por compra: " . OutputFormatter::formatCurrency($clienteTop->getPromedioCompra()) . "\n";
            echo "📅 Última compra: {$clienteTop->getFechaUltimaCompra()}\n\n";
        }
        
        // Ranking de clientes
        echo "📋 RANKING DE CLIENTES:\n";
        echo OutputFormatter::createSeparator(80, '-') . "\n";
        
        $ranking = $this->getRankingClientes();
        $headers = ['Pos.', 'Cliente', 'Total Gastado', 'Compras', 'Productos', 'Promedio'];
        $rows = [];
        
        for ($i = 0; $i < min(10, count($ranking)); $i++) {
            $cliente = $ranking[$i];
            $rows[] = [
                OutputFormatter::getMedal($i + 1),
                $cliente->getNombre(),
                OutputFormatter::formatCurrency($cliente->getTotalGastado()),
                (string)$cliente->getCantidadCompras(),
                (string)$cliente->getTotalProductosComprados(),
                OutputFormatter::formatCurrency($cliente->getPromedioCompra())
            ];
        }
        
        echo OutputFormatter::formatTable($headers, $rows);
        
        // c) Producto más vendido
        echo "\n🎯 c) PRODUCTO MÁS VENDIDO:\n";
        echo OutputFormatter::createSeparator(50, '-') . "\n";
        $productoTop = $this->getProductoMasVendido();
        
        if ($productoTop) {
            echo "🥇 Producto: {$productoTop->getNombre()}\n";
            echo "📦 Cantidad vendida: {$productoTop->getCantidadVendida()} unidades\n";
            echo "💼 Número de ventas: {$productoTop->getNumeroVentas()}\n";
            echo "💰 Ingresos generados: " . OutputFormatter::formatCurrency($productoTop->getIngresoTotal()) . "\n";
            echo "💵 Precio promedio: " . OutputFormatter::formatCurrency($productoTop->getPrecioPromedio()) . "\n";
            echo "👤 Cliente principal: {$productoTop->getClientePrincipal()}\n\n";
        }
        
        // Ranking de productos
        echo "📊 ANÁLISIS COMPLETO DE PRODUCTOS:\n";
        echo OutputFormatter::createSeparator(80, '-') . "\n";
        
        $rankingProductos = $this->getRankingProductos();
        $headers = ['Pos.', 'Producto', 'Cantidad', 'Ventas', 'Ingresos', 'Precio Prom.'];
        $rows = [];
        
        for ($i = 0; $i < count($rankingProductos); $i++) {
            $producto = $rankingProductos[$i];
            $rows[] = [
                OutputFormatter::getMedal($i + 1),
                $producto->getNombre(),
                (string)$producto->getCantidadVendida(),
                (string)$producto->getNumeroVentas(),
                OutputFormatter::formatCurrency($producto->getIngresoTotal()),
                OutputFormatter::formatCurrency($producto->getPrecioPromedio())
            ];
        }
        
        echo OutputFormatter::formatTable($headers, $rows);
    }
}
