<?php

declare(strict_types=1);

namespace TallerPHP\MVC\Views;

/**
 * Vista para mostrar información de ventas
 */
class VentaView extends BaseView
{
    /**
     * Renderiza el contenido de ventas
     */
    protected function renderContent(): string
    {
        $html = "<h1>💰 {$this->title}</h1>";
        $html .= $this->renderNavigation();

        if (isset($this->data['error'])) {
            $html .= $this->renderError($this->data['error']);
            return $html;
        }

        // Mostrar estadísticas generales si están disponibles
        if (isset($this->data['estadisticas_generales'])) {
            $html .= $this->renderEstadisticasGenerales($this->data['estadisticas_generales']);
        }

        // Mostrar ventas por producto si están disponibles
        if (isset($this->data['ventas_por_producto'])) {
            $html .= $this->renderVentasPorProducto($this->data['ventas_por_producto']);
        }

        // Mostrar ventas por cliente si están disponibles
        if (isset($this->data['ventas_por_cliente'])) {
            $html .= $this->renderVentasPorCliente($this->data['ventas_por_cliente']);
        }

        // Mostrar lista de ventas si está disponible
        if (isset($this->data['ventas'])) {
            $html .= $this->renderVentas($this->data['ventas']);
        }

        return $html;
    }

    /**
     * Renderiza las estadísticas generales
     */
    private function renderEstadisticasGenerales(array $stats): string
    {
        $html = "<h2>📈 Estadísticas Generales de Ventas</h2>";
        
        $html .= "<div class='stats-grid'>";
        $html .= $this->renderStatCard((string)$stats['total_ventas'], 'Total de Ventas');
        $html .= $this->renderStatCard($this->formatCurrency($stats['total_ingresos']), 'Ingresos Totales');
        $html .= $this->renderStatCard($this->formatCurrency($stats['venta_promedio']), 'Venta Promedio');
        $html .= $this->renderStatCard($stats['producto_mas_vendido'] ?? 'N/A', 'Producto Más Vendido');
        $html .= $this->renderStatCard($stats['cliente_top'] ?? 'N/A', 'Cliente Top');
        $html .= "</div>";
        
        return $html;
    }

    /**
     * Renderiza las ventas por producto
     */
    private function renderVentasPorProducto(array $ventasPorProducto): string
    {
        if (empty($ventasPorProducto)) {
            return "<h2>📦 Ventas por Producto</h2><p>No hay datos de ventas por producto.</p>";
        }

        $html = "<h2>📦 Análisis de Ventas por Producto</h2>";
        
        $headers = ['Producto', 'Cantidad Vendida', 'Ingresos Totales', 'Número de Ventas', 'Promedio por Venta'];
        $rows = [];
        
        // Ordenar por ingresos totales descendente
        uasort($ventasPorProducto, function($a, $b) {
            return $b['total_ingresos'] <=> $a['total_ingresos'];
        });
        
        $posicion = 1;
        foreach ($ventasPorProducto as $producto => $datos) {
            $promedioPorVenta = $datos['numero_ventas'] > 0 ? $datos['total_ingresos'] / $datos['numero_ventas'] : 0;
            $medalla = $this->getMedallaProducto($posicion);
            
            $rows[] = [
                $medalla . ' ' . $producto,
                number_format($datos['cantidad_vendida']),
                $this->formatCurrency($datos['total_ingresos']),
                $datos['numero_ventas'],
                $this->formatCurrency($promedioPorVenta)
            ];
            $posicion++;
        }
        
        $html .= $this->renderTable($headers, $rows);
        return $html;
    }

    /**
     * Renderiza las ventas por cliente
     */
    private function renderVentasPorCliente(array $ventasPorCliente): string
    {
        if (empty($ventasPorCliente)) {
            return "<h2>👥 Ventas por Cliente</h2><p>No hay datos de ventas por cliente.</p>";
        }

        $html = "<h2>👥 Análisis de Ventas por Cliente</h2>";
        
        $headers = ['Cliente', 'Total Compras', 'Número de Compras', 'Promedio por Compra', 'Productos Únicos'];
        $rows = [];
        
        // Ordenar por total de compras descendente
        uasort($ventasPorCliente, function($a, $b) {
            return $b['total_compras'] <=> $a['total_compras'];
        });
        
        $posicion = 1;
        foreach ($ventasPorCliente as $cliente => $datos) {
            $promedioPorCompra = $datos['numero_compras'] > 0 ? $datos['total_compras'] / $datos['numero_compras'] : 0;
            $medalla = $this->getMedallaCliente($posicion);
            
            $rows[] = [
                $medalla . ' ' . $cliente,
                $this->formatCurrency($datos['total_compras']),
                $datos['numero_compras'],
                $this->formatCurrency($promedioPorCompra),
                count($datos['productos_comprados'])
            ];
            $posicion++;
        }
        
        $html .= $this->renderTable($headers, $rows);
        return $html;
    }

    /**
     * Renderiza la lista de ventas
     */
    private function renderVentas(array $ventas): string
    {
        if (empty($ventas)) {
            return "<h2>📋 Lista de Ventas</h2><p>No hay ventas registradas.</p>";
        }

        $html = "<h2>📋 Historial de Ventas</h2>";
        
        $headers = ['ID', 'Fecha', 'Producto', 'Cliente', 'Cantidad', 'Precio Unitario', 'Total'];
        $rows = [];
        
        foreach ($ventas as $venta) {
            $rows[] = [
                $venta->get('id'),
                $venta->get('fecha'),
                $venta->get('producto'),
                $venta->get('cliente'),
                number_format($venta->get('cantidad')),
                $this->formatCurrency($venta->get('precio_unitario')),
                $this->formatCurrency($venta->get('total'))
            ];
        }
        
        $html .= $this->renderTable($headers, $rows);
        return $html;
    }

    /**
     * Obtiene una medalla para el producto según su posición
     */
    private function getMedallaProducto(int $posicion): string
    {
        switch ($posicion) {
            case 1:
                return '<span class="medal gold">🥇</span>';
            case 2:
                return '<span class="medal silver">🥈</span>';
            case 3:
                return '<span class="medal bronze">🥉</span>';
            default:
                return '<span class="medal">📦</span>';
        }
    }

    /**
     * Obtiene una medalla para el cliente según su posición
     */
    private function getMedallaCliente(int $posicion): string
    {
        switch ($posicion) {
            case 1:
                return '<span class="medal gold">🥇</span>';
            case 2:
                return '<span class="medal silver">🥈</span>';
            case 3:
                return '<span class="medal bronze">🥉</span>';
            default:
                return '<span class="medal">👤</span>';
        }
    }
}
