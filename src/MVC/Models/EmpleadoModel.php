<?php

declare(strict_types=1);

namespace TallerPHP\MVC\Models;

/**
 * Modelo para manejar empleados
 * Extiende BaseModel para heredar funcionalidad básica
 */
class EmpleadoModel extends BaseModel
{
    private static array $empleados = [];
    private static int $nextId = 1;

    protected array $validationRules = [
        'nombre' => ['required', 'string'],
        'salario' => ['required', 'numeric', 'positive'],
        'departamento' => ['required', 'string']
    ];

    /**
     * Constructor para crear un nuevo empleado
     */
    public function __construct(array $data = [])
    {
        // Si no tiene ID, asignar uno nuevo
        if (!isset($data['id'])) {
            $data['id'] = self::$nextId++;
        }
        
        parent::__construct($data);
    }

    /**
     * Guarda el empleado en la "base de datos" (array estático)
     */
    public function save(): bool
    {
        if (!$this->validate()) {
            return false;
        }

        $id = $this->get('id');
        self::$empleados[$id] = $this->data;
        
        return true;
    }

    /**
     * Busca un empleado por ID
     */
    public static function find(int $id): ?self
    {
        if (!isset(self::$empleados[$id])) {
            return null;
        }

        return new self(self::$empleados[$id]);
    }

    /**
     * Obtiene todos los empleados
     */
    public static function findAll(): array
    {
        $empleados = [];
        foreach (self::$empleados as $data) {
            $empleados[] = new self($data);
        }
        return $empleados;
    }

    /**
     * Elimina un empleado
     */
    public function delete(): bool
    {
        $id = $this->get('id');
        if (isset(self::$empleados[$id])) {
            unset(self::$empleados[$id]);
            return true;
        }
        return false;
    }

    /**
     * Busca empleados por departamento
     */
    public static function findByDepartamento(string $departamento): array
    {
        $empleados = [];
        foreach (self::$empleados as $data) {
            if ($data['departamento'] === $departamento) {
                $empleados[] = new self($data);
            }
        }
        return $empleados;
    }

    /**
     * Calcula estadísticas de empleados por departamento
     */
    public static function getEstadisticasPorDepartamento(): array
    {
        $estadisticas = [];
        
        foreach (self::$empleados as $empleado) {
            $depto = $empleado['departamento'];
            
            if (!isset($estadisticas[$depto])) {
                $estadisticas[$depto] = [
                    'empleados' => [],
                    'total_empleados' => 0,
                    'suma_salarios' => 0,
                    'salario_promedio' => 0,
                    'salario_maximo' => 0,
                    'salario_minimo' => PHP_FLOAT_MAX
                ];
            }
            
            $estadisticas[$depto]['empleados'][] = $empleado;
            $estadisticas[$depto]['total_empleados']++;
            $estadisticas[$depto]['suma_salarios'] += $empleado['salario'];
            $estadisticas[$depto]['salario_maximo'] = max($estadisticas[$depto]['salario_maximo'], $empleado['salario']);
            $estadisticas[$depto]['salario_minimo'] = min($estadisticas[$depto]['salario_minimo'], $empleado['salario']);
        }
        
        // Calcular promedios
        foreach ($estadisticas as $depto => &$stats) {
            if ($stats['total_empleados'] > 0) {
                $stats['salario_promedio'] = $stats['suma_salarios'] / $stats['total_empleados'];
            }
        }
        
        return $estadisticas;
    }

    /**
     * Carga datos de muestra
     */
    public static function cargarDatosMuestra(): void
    {
        $empleados = [
            ['nombre' => 'Ana García', 'salario' => 3500, 'departamento' => 'Ventas'],
            ['nombre' => 'Carlos López', 'salario' => 4200, 'departamento' => 'Desarrollo'],
            ['nombre' => 'María Rodríguez', 'salario' => 3800, 'departamento' => 'Ventas'],
            ['nombre' => 'Pedro Martínez', 'salario' => 4500, 'departamento' => 'Desarrollo'],
            ['nombre' => 'Laura Sánchez', 'salario' => 3200, 'departamento' => 'Recursos Humanos'],
            ['nombre' => 'Diego Fernández', 'salario' => 3900, 'departamento' => 'Marketing'],
            ['nombre' => 'Carmen Torres', 'salario' => 4100, 'departamento' => 'Desarrollo'],
            ['nombre' => 'Roberto Díaz', 'salario' => 3600, 'departamento' => 'Ventas'],
        ];

        foreach ($empleados as $empleadoData) {
            $empleado = new self($empleadoData);
            $empleado->save();
        }
    }

    /**
     * Obtiene el ranking de empleados con mejores salarios
     */
    public static function getRankingMejoresSalarios(int $limite = 5): array
    {
        $empleados = self::findAll();
        
        // Ordenar por salario descendente
        usort($empleados, function($a, $b) {
            return $b->get('salario') <=> $a->get('salario');
        });
        
        return array_slice($empleados, 0, $limite);
    }

    /**
     * Limpia todos los empleados (útil para testing)
     */
    public static function clear(): void
    {
        self::$empleados = [];
        self::$nextId = 1;
    }
}
