<?php

declare(strict_types=1);

namespace TallerPHP\MVC\Controllers;

use TallerPHP\MVC\Models\EmpleadoModel;
use TallerPHP\MVC\Models\VentaModel;
use TallerPHP\MVC\Views\DashboardView;

/**
 * Controlador para el dashboard principal
 * Maneja la lógica de negocio del panel principal con KPIs y resúmenes
 */
class DashboardController extends BaseController
{
    /**
     * Acción principal del dashboard
     */
    public function indexAction(): string
    {
        // Cargar datos de muestra si no existen
        if (empty(EmpleadoModel::findAll())) {
            EmpleadoModel::cargarDatosMuestra();
        }
        
        if (empty(VentaModel::findAll())) {
            VentaModel::cargarDatosMuestra();
        }

        // Obtener resumen de empleados
        $resumenEmpleados = $this->obtenerResumenEmpleados();
        
        // Obtener resumen de ventas
        $resumenVentas = $this->obtenerResumenVentas();
        
        // Calcular KPIs
        $kpis = $this->calcularKPIs($resumenEmpleados, $resumenVentas);

        $this->data = [
            'resumen_empleados' => $resumenEmpleados,
            'resumen_ventas' => $resumenVentas,
            'kpis' => $kpis
        ];

        $view = new DashboardView($this->data, 'Dashboard Empresarial');
        return $this->render($view);
    }

    /**
     * Obtiene un resumen ejecutivo de empleados
     */
    private function obtenerResumenEmpleados(): array
    {
        $empleados = EmpleadoModel::findAll();
        $estadisticas = EmpleadoModel::getEstadisticasPorDepartamento();
        
        if (empty($empleados)) {
            return [
                'total_empleados' => 0,
                'total_departamentos' => 0,
                'salario_promedio_general' => 0,
                'masa_salarial_total' => 0
            ];
        }

        $totalSalarios = 0;
        $departamentos = [];
        $mejorEmpleado = null;
        $mejorSalario = 0;

        foreach ($empleados as $empleado) {
            $salario = $empleado->get('salario');
            $totalSalarios += $salario;
            $departamentos[$empleado->get('departamento')] = true;
            
            if ($salario > $mejorSalario) {
                $mejorSalario = $salario;
                $mejorEmpleado = $empleado;
            }
        }

        // Encontrar departamento con más empleados
        $departamentoLider = null;
        $maxEmpleados = 0;
        foreach ($estadisticas as $dept => $stats) {
            if ($stats['total_empleados'] > $maxEmpleados) {
                $maxEmpleados = $stats['total_empleados'];
                $departamentoLider = [
                    'nombre' => $dept,
                    'cantidad' => $stats['total_empleados']
                ];
            }
        }

        return [
            'total_empleados' => count($empleados),
            'total_departamentos' => count($departamentos),
            'salario_promedio_general' => $totalSalarios / count($empleados),
            'masa_salarial_total' => $totalSalarios,
            'departamento_mas_empleados' => $departamentoLider,
            'top_empleado' => $mejorEmpleado ? [
                'nombre' => $mejorEmpleado->get('nombre'),
                'departamento' => $mejorEmpleado->get('departamento'),
                'salario' => $mejorEmpleado->get('salario')
            ] : null
        ];
    }

    /**
     * Obtiene un resumen ejecutivo de ventas
     */
    private function obtenerResumenVentas(): array
    {
        $ventas = VentaModel::findAll();
        $estadisticas = VentaModel::getEstadisticasGenerales();
        $ventasPorProducto = VentaModel::getTotalVentasPorProducto();
        $ventasPorCliente = VentaModel::getTotalVentasPorCliente();
        
        if (empty($ventas)) {
            return [
                'total_ventas' => 0,
                'ingresos_totales' => 0,
                'venta_promedio' => 0,
                'productos_unicos' => 0
            ];
        }

        // Encontrar producto estrella
        $productoEstrella = null;
        $maxIngresos = 0;
        foreach ($ventasPorProducto as $producto => $datos) {
            if ($datos['total_ingresos'] > $maxIngresos) {
                $maxIngresos = $datos['total_ingresos'];
                $productoEstrella = [
                    'nombre' => $producto,
                    'cantidad' => $datos['cantidad_vendida'],
                    'ingresos' => $datos['total_ingresos']
                ];
            }
        }

        // Encontrar cliente VIP
        $clienteVIP = null;
        $maxCompras = 0;
        foreach ($ventasPorCliente as $cliente => $datos) {
            if ($datos['total_compras'] > $maxCompras) {
                $maxCompras = $datos['total_compras'];
                $clienteVIP = [
                    'nombre' => $cliente,
                    'total_compras' => $datos['total_compras']
                ];
            }
        }

        return [
            'total_ventas' => $estadisticas['total_ventas'],
            'ingresos_totales' => $estadisticas['total_ingresos'],
            'venta_promedio' => $estadisticas['venta_promedio'],
            'productos_unicos' => count($ventasPorProducto),
            'producto_estrella' => $productoEstrella,
            'cliente_vip' => $clienteVIP
        ];
    }

    /**
     * Calcula los KPIs principales del negocio
     */
    private function calcularKPIs(array $resumenEmpleados, array $resumenVentas): array
    {
        $kpis = [];

        // KPI 1: Ratio Ingresos/Empleado
        if ($resumenEmpleados['total_empleados'] > 0) {
            $ingresosPorEmpleado = $resumenVentas['ingresos_totales'] / $resumenEmpleados['total_empleados'];
            $kpis[] = [
                'label' => 'Ingresos por Empleado',
                'value' => '$' . number_format($ingresosPorEmpleado, 0),
                'status' => $this->evaluarIngresosPorEmpleado($ingresosPorEmpleado),
                'description' => 'Productividad financiera por empleado'
            ];
        }

        // KPI 2: Eficiencia de Ventas
        if ($resumenVentas['total_ventas'] > 0) {
            $ventasPromedioPorDia = $resumenVentas['total_ventas'] / 30; // Asumiendo 30 días
            $kpis[] = [
                'label' => 'Ventas por Día',
                'value' => number_format($ventasPromedioPorDia, 1),
                'status' => $this->evaluarVentasPorDia($ventasPromedioPorDia),
                'description' => 'Volumen de ventas diarias promedio'
            ];
        }

        // KPI 3: Ticket Promedio
        $ticketPromedio = $resumenVentas['venta_promedio'];
        $kpis[] = [
            'label' => 'Ticket Promedio',
            'value' => '$' . number_format($ticketPromedio, 0),
            'status' => $this->evaluarTicketPromedio($ticketPromedio),
            'description' => 'Valor promedio por transacción'
        ];

        // KPI 4: Costo Laboral vs Ingresos
        if ($resumenVentas['ingresos_totales'] > 0) {
            $ratioLaboral = ($resumenEmpleados['masa_salarial_total'] / $resumenVentas['ingresos_totales']) * 100;
            $kpis[] = [
                'label' => 'Costo Laboral',
                'value' => number_format($ratioLaboral, 1) . '%',
                'status' => $this->evaluarCostoLaboral($ratioLaboral),
                'description' => 'Porcentaje de ingresos destinado a salarios'
            ];
        }

        // KPI 5: Diversificación de Productos
        $diversificacion = $resumenVentas['productos_unicos'];
        $kpis[] = [
            'label' => 'Productos Activos',
            'value' => (string)$diversificacion,
            'status' => $this->evaluarDiversificacion($diversificacion),
            'description' => 'Número de productos con ventas'
        ];

        return $kpis;
    }

    /**
     * Evalúa el KPI de ingresos por empleado
     */
    private function evaluarIngresosPorEmpleado(float $valor): string
    {
        if ($valor >= 50000) return 'excellent';
        if ($valor >= 30000) return 'good';
        if ($valor >= 15000) return 'warning';
        return 'critical';
    }

    /**
     * Evalúa el KPI de ventas por día
     */
    private function evaluarVentasPorDia(float $valor): string
    {
        if ($valor >= 5) return 'excellent';
        if ($valor >= 3) return 'good';
        if ($valor >= 1) return 'warning';
        return 'critical';
    }

    /**
     * Evalúa el KPI de ticket promedio
     */
    private function evaluarTicketPromedio(float $valor): string
    {
        if ($valor >= 10000) return 'excellent';
        if ($valor >= 5000) return 'good';
        if ($valor >= 2000) return 'warning';
        return 'critical';
    }

    /**
     * Evalúa el KPI de costo laboral
     */
    private function evaluarCostoLaboral(float $porcentaje): string
    {
        if ($porcentaje <= 30) return 'excellent';
        if ($porcentaje <= 50) return 'good';
        if ($porcentaje <= 70) return 'warning';
        return 'critical';
    }

    /**
     * Evalúa el KPI de diversificación
     */
    private function evaluarDiversificacion(int $productos): string
    {
        if ($productos >= 10) return 'excellent';
        if ($productos >= 5) return 'good';
        if ($productos >= 3) return 'warning';
        return 'critical';
    }
}
