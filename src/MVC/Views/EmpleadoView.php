<?php

declare(strict_types=1);

namespace TallerPHP\MVC\Views;

/**
 * Vista para mostrar información de empleados
 */
class EmpleadoView extends BaseView
{
    /**
     * Renderiza el contenido de empleados
     */
    protected function renderContent(): string
    {
        $html = "<h1>🏢 {$this->title}</h1>";
        $html .= $this->renderNavigation();

        if (isset($this->data['error'])) {
            $html .= $this->renderError($this->data['error']);
            return $html;
        }

        // Mostrar estadísticas si están disponibles
        if (isset($this->data['estadisticas'])) {
            $html .= $this->renderEstadisticas($this->data['estadisticas']);
        }

        // Mostrar empleados si están disponibles
        if (isset($this->data['empleados'])) {
            $html .= $this->renderEmpleados($this->data['empleados']);
        }

        // Mostrar ranking si está disponible
        if (isset($this->data['ranking'])) {
            $html .= $this->renderRanking($this->data['ranking']);
        }

        return $html;
    }

    /**
     * Renderiza las estadísticas de empleados
     */
    private function renderEstadisticas(array $estadisticas): string
    {
        $html = "<h2>📊 Estadísticas por Departamento</h2>";
        
        foreach ($estadisticas as $departamento => $stats) {
            $html .= "<h3>🏆 Departamento: {$departamento}</h3>";
            
            $html .= "<div class='stats-grid'>";
            $html .= $this->renderStatCard((string)$stats['total_empleados'], 'Total Empleados');
            $html .= $this->renderStatCard($this->formatCurrency($stats['suma_salarios']), 'Suma Total Salarios');
            $html .= $this->renderStatCard($this->formatCurrency($stats['salario_promedio']), 'Salario Promedio');
            $html .= $this->renderStatCard($this->formatCurrency($stats['salario_maximo']), 'Salario Máximo');
            $html .= $this->renderStatCard($this->formatCurrency($stats['salario_minimo']), 'Salario Mínimo');
            $html .= "</div>";
            
            // Tabla de empleados del departamento
            $headers = ['Nombre', 'Salario', 'Posición'];
            $rows = [];
            
            foreach ($stats['empleados'] as $empleado) {
                $medalla = $this->getMedalla($empleado['salario'], $stats['salario_maximo'], $stats['salario_minimo']);
                $rows[] = [
                    $empleado['nombre'],
                    $this->formatCurrency($empleado['salario']),
                    $medalla
                ];
            }
            
            $html .= $this->renderTable($headers, $rows);
        }
        
        return $html;
    }

    /**
     * Renderiza la lista de empleados
     */
    private function renderEmpleados(array $empleados): string
    {
        if (empty($empleados)) {
            return "<h2>👥 Empleados</h2><p>No hay empleados registrados.</p>";
        }

        $html = "<h2>👥 Lista de Empleados</h2>";
        
        $headers = ['ID', 'Nombre', 'Departamento', 'Salario'];
        $rows = [];
        
        foreach ($empleados as $empleado) {
            $rows[] = [
                $empleado->get('id'),
                $empleado->get('nombre'),
                $empleado->get('departamento'),
                $this->formatCurrency($empleado->get('salario'))
            ];
        }
        
        $html .= $this->renderTable($headers, $rows);
        return $html;
    }

    /**
     * Renderiza el ranking de empleados
     */
    private function renderRanking(array $ranking): string
    {
        if (empty($ranking)) {
            return "<h2>🏆 Ranking Top Empleados</h2><p>No hay datos para el ranking.</p>";
        }

        $html = "<h2>🏆 Top 5 Empleados con Mejores Salarios</h2>";
        
        $headers = ['Posición', 'Nombre', 'Departamento', 'Salario', 'Premio'];
        $rows = [];
        
        foreach ($ranking as $index => $empleado) {
            $posicion = $index + 1;
            $premio = $this->getPremio($posicion);
            
            $rows[] = [
                "#{$posicion}",
                $empleado->get('nombre'),
                $empleado->get('departamento'),
                $this->formatCurrency($empleado->get('salario')),
                $premio
            ];
        }
        
        $html .= $this->renderTable($headers, $rows);
        return $html;
    }

    /**
     * Obtiene una medalla según el salario
     */
    private function getMedalla(float $salario, float $maximo, float $minimo): string
    {
        if ($salario == $maximo) {
            return '<span class="medal gold">🥇</span> Mejor Salario';
        } elseif ($salario == $minimo) {
            return '<span class="medal bronze">🥉</span> Salario Base';
        } else {
            return '<span class="medal silver">🥈</span> Salario Intermedio';
        }
    }

    /**
     * Obtiene un premio según la posición en el ranking
     */
    private function getPremio(int $posicion): string
    {
        switch ($posicion) {
            case 1:
                return '<span class="medal gold">🥇</span> Oro';
            case 2:
                return '<span class="medal silver">🥈</span> Plata';
            case 3:
                return '<span class="medal bronze">🥉</span> Bronce';
            default:
                return '<span class="medal">🏅</span> Top 5';
        }
    }
}
