<?php

declare(strict_types=1);

namespace TallerPHP\MVC\Views;

/**
 * Vista para el dashboard principal
 */
class DashboardView extends BaseView
{
    /**
     * Renderiza el contenido del dashboard
     */
    protected function renderContent(): string
    {
        $html = "<h1>🏠 {$this->title}</h1>";
        $html .= $this->renderNavigation();

        if (isset($this->data['error'])) {
            $html .= $this->renderError($this->data['error']);
            return $html;
        }

        // Resumen ejecutivo
        $html .= $this->renderResumenEjecutivo();

        // Estadísticas de empleados si están disponibles
        if (isset($this->data['resumen_empleados'])) {
            $html .= $this->renderResumenEmpleados($this->data['resumen_empleados']);
        }

        // Estadísticas de ventas si están disponibles
        if (isset($this->data['resumen_ventas'])) {
            $html .= $this->renderResumenVentas($this->data['resumen_ventas']);
        }

        // KPIs generales
        if (isset($this->data['kpis'])) {
            $html .= $this->renderKPIs($this->data['kpis']);
        }

        return $html;
    }

    /**
     * Renderiza el resumen ejecutivo
     */
    private function renderResumenEjecutivo(): string
    {
        $html = "<h2>📊 Resumen Ejecutivo</h2>";
        $html .= "<p>Bienvenido al dashboard de análisis empresarial. Aquí encontrarás un resumen de las métricas más importantes de empleados y ventas.</p>";
        return $html;
    }

    /**
     * Renderiza el resumen de empleados
     */
    private function renderResumenEmpleados(array $resumen): string
    {
        $html = "<h2>👥 Resumen de Empleados</h2>";
        
        $html .= "<div class='stats-grid'>";
        $html .= $this->renderStatCard((string)$resumen['total_empleados'], 'Total Empleados');
        $html .= $this->renderStatCard((string)$resumen['total_departamentos'], 'Departamentos');
        $html .= $this->renderStatCard($this->formatCurrency($resumen['salario_promedio_general']), 'Salario Promedio');
        $html .= $this->renderStatCard($this->formatCurrency($resumen['masa_salarial_total']), 'Masa Salarial Total');
        $html .= "</div>";

        // Departamento con más empleados
        if (isset($resumen['departamento_mas_empleados'])) {
            $html .= "<h3>🏆 Departamento Líder</h3>";
            $html .= "<p><strong>{$resumen['departamento_mas_empleados']['nombre']}</strong> es el departamento con más empleados ({$resumen['departamento_mas_empleados']['cantidad']} empleados).</p>";
        }

        // Top empleado
        if (isset($resumen['top_empleado'])) {
            $html .= "<h3>⭐ Empleado Destacado</h3>";
            $html .= "<p><strong>{$resumen['top_empleado']['nombre']}</strong> del departamento de <em>{$resumen['top_empleado']['departamento']}</em> tiene el salario más alto: " . $this->formatCurrency($resumen['top_empleado']['salario']) . "</p>";
        }

        return $html;
    }

    /**
     * Renderiza el resumen de ventas
     */
    private function renderResumenVentas(array $resumen): string
    {
        $html = "<h2>💰 Resumen de Ventas</h2>";
        
        $html .= "<div class='stats-grid'>";
        $html .= $this->renderStatCard((string)$resumen['total_ventas'], 'Total Ventas');
        $html .= $this->renderStatCard($this->formatCurrency($resumen['ingresos_totales']), 'Ingresos Totales');
        $html .= $this->renderStatCard($this->formatCurrency($resumen['venta_promedio']), 'Venta Promedio');
        $html .= $this->renderStatCard((string)$resumen['productos_unicos'], 'Productos Únicos');
        $html .= "</div>";

        // Producto estrella
        if (isset($resumen['producto_estrella'])) {
            $html .= "<h3>🌟 Producto Estrella</h3>";
            $html .= "<p><strong>{$resumen['producto_estrella']['nombre']}</strong> es nuestro producto más vendido con {$resumen['producto_estrella']['cantidad']} unidades y " . $this->formatCurrency($resumen['producto_estrella']['ingresos']) . " en ingresos.</p>";
        }

        // Cliente VIP
        if (isset($resumen['cliente_vip'])) {
            $html .= "<h3>👑 Cliente VIP</h3>";
            $html .= "<p><strong>{$resumen['cliente_vip']['nombre']}</strong> es nuestro cliente más valioso con " . $this->formatCurrency($resumen['cliente_vip']['total_compras']) . " en compras totales.</p>";
        }

        return $html;
    }

    /**
     * Renderiza los KPIs principales
     */
    private function renderKPIs(array $kpis): string
    {
        $html = "<h2>📈 Indicadores Clave de Rendimiento (KPIs)</h2>";
        
        $html .= "<div class='stats-grid'>";
        
        foreach ($kpis as $kpi) {
            $color = $this->getKPIColor($kpi['status']);
            $icon = $this->getKPIIcon($kpi['status']);
            
            $html .= "
                <div class='stat-card' style='background: {$color};'>
                    <div class='stat-value'>{$icon} {$kpi['value']}</div>
                    <div class='stat-label'>{$kpi['label']}</div>
                    <div style='font-size: 0.8em; margin-top: 10px; opacity: 0.9;'>{$kpi['description']}</div>
                </div>";
        }
        
        $html .= "</div>";
        
        return $html;
    }

    /**
     * Obtiene el color según el status del KPI
     */
    private function getKPIColor(string $status): string
    {
        switch ($status) {
            case 'excellent':
                return 'linear-gradient(135deg, #4CAF50 0%, #45a049 100%)';
            case 'good':
                return 'linear-gradient(135deg, #2196F3 0%, #1976D2 100%)';
            case 'warning':
                return 'linear-gradient(135deg, #FF9800 0%, #F57C00 100%)';
            case 'critical':
                return 'linear-gradient(135deg, #f44336 0%, #d32f2f 100%)';
            default:
                return 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
        }
    }

    /**
     * Obtiene el icono según el status del KPI
     */
    private function getKPIIcon(string $status): string
    {
        switch ($status) {
            case 'excellent':
                return '🎯';
            case 'good':
                return '✅';
            case 'warning':
                return '⚠️';
            case 'critical':
                return '🚨';
            default:
                return '📊';
        }
    }
}
