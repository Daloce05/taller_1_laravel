<?php

declare(strict_types=1);

namespace TallerPHP\Empleados;

use TallerPHP\Common\TableFormattable;

/**
 * Clase Departamento - Agrupa empleados y calcula estadísticas
 */
class Departamento implements TableFormattable
{
    private string $nombre;
    private array $empleados = [];
    
    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }
    
    public function agregarEmpleado(Empleado $empleado): void
    {
        $this->empleados[] = $empleado;
    }
    
    public function getNombre(): string
    {
        return $this->nombre;
    }
    
    public function getEmpleados(): array
    {
        return $this->empleados;
    }
    
    public function getCantidadEmpleados(): int
    {
        return count($this->empleados);
    }
    
    public function getPromedioSalarios(): float
    {
        if (empty($this->empleados)) {
            return 0;
        }
        
        $totalSalarios = array_sum(
            array_map(fn($emp) => $emp->getSalario(), $this->empleados)
        );
        
        return $totalSalarios / count($this->empleados);
    }
    
    public function getEmpleadosDestacados(): array
    {
        $promedio = $this->getPromedioSalarios();
        return array_filter(
            $this->empleados,
            fn($emp) => $emp->estaPorEncimaDelPromedio($promedio)
        );
    }
    
    public function getSalarioMinimo(): float
    {
        if (empty($this->empleados)) {
            return 0;
        }
        
        return min(array_map(fn($emp) => $emp->getSalario(), $this->empleados));
    }
    
    public function getSalarioMaximo(): float
    {
        if (empty($this->empleados)) {
            return 0;
        }
        
        return max(array_map(fn($emp) => $emp->getSalario(), $this->empleados));
    }
    
    public function getTableHeaders(): array
    {
        return ['Departamento', 'Empleados', 'Promedio', 'Mínimo', 'Máximo'];
    }
    
    public function getTableRow(): array
    {
        return [
            $this->nombre,
            (string)$this->getCantidadEmpleados(),
            '$' . number_format($this->getPromedioSalarios(), 2),
            '$' . number_format($this->getSalarioMinimo(), 2),
            '$' . number_format($this->getSalarioMaximo(), 2)
        ];
    }
}
