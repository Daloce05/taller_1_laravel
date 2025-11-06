<?php

declare(strict_types=1);

namespace TallerPHP\Empleados;

use TallerPHP\Common\OutputFormatter;

/**
 * Clase EmpresaAnalyzer - Maneja el análisis completo de la empresa
 */
class EmpresaAnalyzer
{
    private array $empleados = [];
    private array $departamentos = [];
    
    public function agregarEmpleado(string $nombre, float $salario, string $nombreDepto): void
    {
        $empleado = new Empleado($nombre, $salario, $nombreDepto);
        $this->empleados[] = $empleado;
        
        // Crear departamento si no existe
        if (!isset($this->departamentos[$nombreDepto])) {
            $this->departamentos[$nombreDepto] = new Departamento($nombreDepto);
        }
        
        $this->departamentos[$nombreDepto]->agregarEmpleado($empleado);
    }
    
    public function getEmpleados(): array
    {
        return $this->empleados;
    }
    
    public function getDepartamentos(): array
    {
        return $this->departamentos;
    }
    
    /**
     * a) Calcular promedio de salarios por departamento
     */
    public function getPromediosPorDepartamento(): array
    {
        $promedios = [];
        foreach ($this->departamentos as $nombre => $departamento) {
            $promedios[$nombre] = $departamento->getPromedioSalarios();
        }
        return $promedios;
    }
    
    /**
     * b) Departamento con mayor salario promedio
     */
    public function getDepartamentoConMayorPromedio(): array
    {
        $promedios = $this->getPromediosPorDepartamento();
        $deptMayor = '';
        $promedioMayor = 0;
        
        foreach ($promedios as $dept => $promedio) {
            if ($promedio > $promedioMayor) {
                $promedioMayor = $promedio;
                $deptMayor = $dept;
            }
        }
        
        return [
            'departamento' => $deptMayor,
            'promedio' => $promedioMayor
        ];
    }
    
    /**
     * c) Empleados por encima del promedio de su departamento
     */
    public function getEmpleadosDestacados(): array
    {
        $destacados = [];
        
        foreach ($this->departamentos as $departamento) {
            $empleadosDepto = $departamento->getEmpleadosDestacados();
            $destacados = array_merge($destacados, $empleadosDepto);
        }
        
        return $destacados;
    }
    
    /**
     * Obtener estadísticas generales
     */
    public function getEstadisticasGenerales(): array
    {
        $totalEmpleados = count($this->empleados);
        $destacados = $this->getEmpleadosDestacados();
        $totalDestacados = count($destacados);
        
        $salarios = array_map(fn($emp) => $emp->getSalario(), $this->empleados);
        $salarioPromedio = $totalEmpleados > 0 ? array_sum($salarios) / $totalEmpleados : 0;
        
        return [
            'total_empleados' => $totalEmpleados,
            'total_departamentos' => count($this->departamentos),
            'empleados_destacados' => $totalDestacados,
            'porcentaje_destacados' => $totalEmpleados > 0 ? ($totalDestacados / $totalEmpleados) * 100 : 0,
            'salario_promedio_empresa' => $salarioPromedio,
            'salario_minimo' => $totalEmpleados > 0 ? min($salarios) : 0,
            'salario_maximo' => $totalEmpleados > 0 ? max($salarios) : 0
        ];
    }
    
    /**
     * Generar reporte completo
     */
    public function generarReporte(): void
    {
        echo "🏢 ANÁLISIS EMPRESARIAL - VERSIÓN PSR-4\n";
        echo OutputFormatter::createSeparator(60) . "\n\n";
        
        // a) Promedios por departamento
        echo "📊 a) PROMEDIO DE SALARIOS POR DEPARTAMENTO:\n";
        echo OutputFormatter::createSeparator(50, '-') . "\n";
        
        $headers = ['Departamento', 'Empleados', 'Promedio', 'Mínimo', 'Máximo'];
        $rows = [];
        
        foreach ($this->departamentos as $dept) {
            $rows[] = [
                $dept->getNombre(),
                $dept->getCantidadEmpleados(),
                OutputFormatter::formatCurrency($dept->getPromedioSalarios()),
                OutputFormatter::formatCurrency($dept->getSalarioMinimo()),
                OutputFormatter::formatCurrency($dept->getSalarioMaximo())
            ];
        }
        
        echo OutputFormatter::formatTable($headers, $rows);
        
        // b) Departamento con mayor promedio
        echo "\n🏆 b) DEPARTAMENTO CON MAYOR SALARIO PROMEDIO:\n";
        echo OutputFormatter::createSeparator(50, '-') . "\n";
        $mayor = $this->getDepartamentoConMayorPromedio();
        echo "Ganador: {$mayor['departamento']} con " . 
             OutputFormatter::formatCurrency($mayor['promedio']) . "\n\n";
        
        // c) Empleados destacados
        echo "⭐ c) EMPLEADOS DESTACADOS (Por encima del promedio):\n";
        echo OutputFormatter::createSeparator(70, '-') . "\n";
        $destacados = $this->getEmpleadosDestacados();
        
        $headers = ['Nombre', 'Departamento', 'Salario', 'Prom. Depto', 'Diferencia'];
        $rows = [];
        
        foreach ($destacados as $empleado) {
            $dept = $empleado->getDepartamento();
            $promedio = $this->departamentos[$dept]->getPromedioSalarios();
            $diferencia = $empleado->getDiferenciaConPromedio($promedio);
            
            $rows[] = [
                $empleado->getNombre(),
                $dept,
                OutputFormatter::formatCurrency($empleado->getSalario()),
                OutputFormatter::formatCurrency($promedio),
                '+' . OutputFormatter::formatCurrency($diferencia)
            ];
        }
        
        echo OutputFormatter::formatTable($headers, $rows);
        
        // Estadísticas generales
        echo "\n📈 ESTADÍSTICAS GENERALES:\n";
        echo OutputFormatter::createSeparator(40, '-') . "\n";
        $stats = $this->getEstadisticasGenerales();
        
        echo "• Total empleados: {$stats['total_empleados']}\n";
        echo "• Total departamentos: {$stats['total_departamentos']}\n";
        echo "• Empleados destacados: {$stats['empleados_destacados']}\n";
        echo "• % Destacados: " . OutputFormatter::formatPercentage($stats['porcentaje_destacados']) . "\n";
        echo "• Salario promedio empresa: " . OutputFormatter::formatCurrency($stats['salario_promedio_empresa']) . "\n";
        echo "• Rango salarial: " . OutputFormatter::formatCurrency($stats['salario_minimo']) . 
             " - " . OutputFormatter::formatCurrency($stats['salario_maximo']) . "\n";
    }
}
