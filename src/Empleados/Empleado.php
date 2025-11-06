<?php

declare(strict_types=1);

namespace TallerPHP\Empleados;

use TallerPHP\Common\TableFormattable;
use TallerPHP\Matematicas\CalculadoraSalarioColombia;
use TallerPHP\Matematicas\CalculadoraFinanciera;
use TallerPHP\Matematicas\ConvertidorUnidades;

/**
 * Clase Empleado - Representa a un empleado de la empresa
 * Incluye cálculos matemáticos avanzados para salario neto y proyecciones financieras
 */
class Empleado implements TableFormattable
{
    private string $nombre;
    private float $salario;
    private string $departamento;
    private CalculadoraSalarioColombia $calculadoraSalario;
    private CalculadoraFinanciera $calculadoraFinanciera;
    private ConvertidorUnidades $convertidorUnidades;
    
    public function __construct(string $nombre, float $salario, string $departamento)
    {
        $this->nombre = $nombre;
        $this->salario = $salario;
        $this->departamento = $departamento;
        $this->calculadoraSalario = new CalculadoraSalarioColombia();
        $this->calculadoraFinanciera = new CalculadoraFinanciera();
        $this->convertidorUnidades = new ConvertidorUnidades();
    }
    
    public function getNombre(): string
    {
        return $this->nombre;
    }
    
    public function getSalario(): float
    {
        return $this->salario;
    }
    
    public function getDepartamento(): string
    {
        return $this->departamento;
    }
    
    public function estaPorEncimaDelPromedio(float $promedioDepto): bool
    {
        return $this->salario > $promedioDepto;
    }
    
    public function getDiferenciaConPromedio(float $promedioDepto): float
    {
        return $this->salario - $promedioDepto;
    }
    
    /**
     * 🧮 OPERACIÓN MATEMÁTICA 1: Cálculo de salario neto con deducciones colombianas
     * Aplica todas las deducciones de ley según normativa colombiana 2024
     */
    public function calcularSalarioNetoColombia(
        bool $tieneAuxilioTransporte = true,
        float $horasExtras = 0.0,
        float $comisiones = 0.0,
        float $bonificaciones = 0.0
    ): array {
        return $this->calculadoraSalario->calcularSalarioNeto(
            $this->salario,
            $tieneAuxilioTransporte,
            $horasExtras,
            $comisiones,
            $bonificaciones
        );
    }

    /**
     * 🧮 OPERACIÓN MATEMÁTICA 2: Proyección de ahorros con interés compuesto
     * Calcula cuánto puede ahorrar el empleado en un plazo determinado
     */
    public function calcularProyeccionAhorros(
        float $porcentajeAhorro,
        float $tasaAnualInversion,
        int $periodoAnios,
        int $capitalizacionesAnuales = 12
    ): array {
        $salarioNeto = $this->calcularSalarioNetoColombia()['salario_neto'];
        $ahorroMensual = $salarioNeto * ($porcentajeAhorro / 100);
        $ahorroAnual = $ahorroMensual * 12;

        // Calcular el futuro valor de una anualidad con interés compuesto
        $tasaMensual = $tasaAnualInversion / 12;
        $numeroMeses = $periodoAnios * 12;
        
        if ($tasaMensual == 0) {
            $valorFuturo = $ahorroMensual * $numeroMeses;
        } else {
            $valorFuturo = $ahorroMensual * ((pow(1 + $tasaMensual, $numeroMeses) - 1) / $tasaMensual);
        }

        $totalAportado = $ahorroMensual * $numeroMeses;
        $interesesGanados = $valorFuturo - $totalAportado;

        return [
            'empleado' => $this->nombre,
            'salario_bruto' => $this->salario,
            'salario_neto' => $salarioNeto,
            'porcentaje_ahorro' => $porcentajeAhorro,
            'ahorro_mensual' => $ahorroMensual,
            'ahorro_anual' => $ahorroAnual,
            'tasa_inversion_anual' => $tasaAnualInversion * 100,
            'periodo_años' => $periodoAnios,
            'total_aportado' => $totalAportado,
            'intereses_ganados' => $interesesGanados,
            'valor_futuro_total' => $valorFuturo,
            'multiplicador_dinero' => $valorFuturo / $totalAportado,
            'rendimiento_total_porcentaje' => (($valorFuturo / $totalAportado) - 1) * 100,
            'equivalencia_salarios' => $valorFuturo / $this->salario,
            'resumen' => [
                'inversion_mensual' => $ahorroMensual,
                'resultado_final' => $valorFuturo,
                'ganancia_neta' => $interesesGanados,
                'años_de_salario_equivalente' => $valorFuturo / ($this->salario * 12)
            ]
        ];
    }

    /**
     * 🧮 OPERACIÓN MATEMÁTICA 3: Análisis de capacidad de endeudamiento
     * Calcula la capacidad máxima de crédito basada en el salario
     */
    public function calcularCapacidadCredito(
        float $tasaInteresAnual = 0.12,
        int $plazoMaximoAnios = 10,
        float $porcentajeMaximoIngreso = 30.0
    ): array {
        $salarioNeto = $this->calcularSalarioNetoColombia()['salario_neto'];
        $ingresoMaximoCredito = $salarioNeto * ($porcentajeMaximoIngreso / 100);

        // Calcular el monto máximo del préstamo basado en la cuota máxima
        $tasaMensual = $tasaInteresAnual / 12;
        $numeroMeses = $plazoMaximoAnios * 12;
        
        if ($tasaMensual == 0) {
            $montoMaximo = $ingresoMaximoCredito * $numeroMeses;
        } else {
            $montoMaximo = $ingresoMaximoCredito * (pow(1 + $tasaMensual, $numeroMeses) - 1) / 
                          ($tasaMensual * pow(1 + $tasaMensual, $numeroMeses));
        }

        $totalAPagar = $ingresoMaximoCredito * $numeroMeses;
        $interesesTotales = $totalAPagar - $montoMaximo;

        return [
            'empleado' => $this->nombre,
            'salario_neto' => $salarioNeto,
            'porcentaje_maximo_credito' => $porcentajeMaximoIngreso,
            'ingreso_disponible_credito' => $ingresoMaximoCredito,
            'tasa_interes_anual' => $tasaInteresAnual * 100,
            'plazo_maximo_años' => $plazoMaximoAnios,
            'monto_maximo_credito' => $montoMaximo,
            'cuota_mensual' => $ingresoMaximoCredito,
            'total_a_pagar' => $totalAPagar,
            'intereses_totales' => $interesesTotales,
            'costo_credito_porcentaje' => ($interesesTotales / $montoMaximo) * 100,
            'capacidad_endeudamiento' => $this->clasificarCapacidadCredito($montoMaximo, $this->salario),
            'recomendaciones' => $this->obtenerRecomendacionesCredito($montoMaximo, $salarioNeto)
        ];
    }

    /**
     * Calcula el costo total para el empleador
     */
    public function calcularCostoEmpleador(): array
    {
        return $this->calculadoraSalario->calcularCostoEmpleador($this->salario);
    }

    /**
     * Clasifica la capacidad de crédito
     */
    private function clasificarCapacidadCredito(float $montoMaximo, float $salarioMensual): string
    {
        $ratio = $montoMaximo / $salarioMensual;
        
        if ($ratio < 5) return 'Capacidad limitada';
        if ($ratio < 10) return 'Capacidad moderada';
        if ($ratio < 20) return 'Buena capacidad';
        if ($ratio < 50) return 'Excelente capacidad';
        return 'Capacidad superior';
    }

    /**
     * Obtiene recomendaciones de crédito personalizadas
     */
    private function obtenerRecomendacionesCredito(float $montoMaximo, float $salarioNeto): array
    {
        $recomendaciones = [];

        if ($montoMaximo > $salarioNeto * 10) {
            $recomendaciones[] = 'Excelente capacidad crediticia - Puede acceder a créditos preferenciales';
        }

        if ($salarioNeto > 3000000) {
            $recomendaciones[] = 'Considera inversiones en lugar de créditos para consumo';
        }

        $recomendaciones[] = 'Mantén un fondo de emergencia equivalente a 6 meses de gastos';
        $recomendaciones[] = 'No comprometas más del 30% de tus ingresos en deudas';

        return $recomendaciones;
    }
    
    public function getTableHeaders(): array
    {
        return ['Nombre', 'Departamento', 'Salario'];
    }
    
    public function getTableRow(): array
    {
        return [
            $this->nombre,
            $this->departamento,
            '$' . number_format($this->salario, 2)
        ];
    }
    
    /**
     * 🧮 OPERACIÓN MATEMÁTICA 4: Análisis de tiempos de transporte
     * Convierte y analiza tiempos de desplazamiento al trabajo
     */
    public function analizarTiempoTransporte(
        float $distanciaKilometros,
        float $velocidadPromedio = 25.0, // km/h en ciudad
        string $medioTransporte = 'automóvil'
    ): array {
        // Calcular tiempo en horas y convertir a diferentes unidades
        $tiempoHoras = $distanciaKilometros / $velocidadPromedio;
        
        // Usar el convertidor de unidades para análisis detallado
        $conversionesTiempo = $this->convertidorUnidades->convertirTiempoMultiple($tiempoHoras, 'h');
        $conversionesVelocidad = $this->convertidorUnidades->convertirVelocidadMultiple($velocidadPromedio, 'kmh');
        $conversionesDistancia = $this->convertidorUnidades->convertirDistancia($distanciaKilometros, 'kilometros', 'metros');

        // Cálculos de costo mensual
        $diasTrabajo = 22; // días laborales promedio por mes
        $viajesIda = $diasTrabajo * 2; // ida y vuelta
        $tiempoMensualHoras = $tiempoHoras * $viajesIda;
        $tiempoMensualMinutos = $tiempoMensualHoras * 60;

        // Costo de oportunidad (usando salario por hora)
        $salarioHora = $this->salario / (8 * $diasTrabajo); // 8 horas diarias
        $costoOportunidadMensual = $tiempoMensualHoras * $salarioHora;

        return [
            'empleado' => $this->nombre,
            'distancia_trabajo_km' => $distanciaKilometros,
            'medio_transporte' => $medioTransporte,
            'velocidad_promedio' => $velocidadPromedio,
            'tiempo_viaje_simple' => [
                'horas' => $tiempoHoras,
                'minutos' => $tiempoHoras * 60,
                'conversiones' => $conversionesTiempo
            ],
            'analisis_velocidad' => $conversionesVelocidad,
            'analisis_distancia' => $conversionesDistancia,
            'analisis_mensual' => [
                'dias_trabajo' => $diasTrabajo,
                'viajes_totales' => $viajesIda,
                'tiempo_total_horas' => $tiempoMensualHoras,
                'tiempo_total_minutos' => $tiempoMensualMinutos,
                'tiempo_porcentaje_mes' => ($tiempoMensualHoras / (24 * 30)) * 100
            ],
            'impacto_economico' => [
                'salario_por_hora' => $salarioHora,
                'costo_oportunidad_mensual' => $costoOportunidadMensual,
                'porcentaje_salario_en_transporte' => ($costoOportunidadMensual / $this->salario) * 100
            ],
            'recomendaciones' => $this->obtenerRecomendacionesTransporte($tiempoMensualHoras, $costoOportunidadMensual)
        ];
    }

    /**
     * 🧮 OPERACIÓN MATEMÁTICA 5: Conversión de temperatura ambiente laboral
     * Analiza condiciones de temperatura en el lugar de trabajo
     */
    public function analizarTemperaturaLaboral(float $temperaturaCelsius): array
    {
        $conversionesTemperatura = $this->convertidorUnidades->convertirTemperaturaMultiple($temperaturaCelsius, 'celsius');
        
        // Análisis de productividad basado en temperatura
        $factorProductividad = $this->calcularFactorProductividadTemperatura($temperaturaCelsius);
        $impactoSalario = $this->salario * $factorProductividad;
        $diferenciaRendimiento = $impactoSalario - $this->salario;

        return [
            'empleado' => $this->nombre,
            'temperatura_actual_celsius' => $temperaturaCelsius,
            'conversiones_temperatura' => $conversionesTemperatura,
            'evaluacion_confort' => $this->evaluarConfortTermico($temperaturaCelsius),
            'factor_productividad' => $factorProductividad,
            'impacto_economico' => [
                'salario_base' => $this->salario,
                'salario_ajustado_productividad' => $impactoSalario,
                'diferencia_rendimiento' => $diferenciaRendimiento,
                'porcentaje_impacto' => (($factorProductividad - 1) * 100)
            ],
            'recomendaciones_ambientales' => $this->obtenerRecomendacionesTemperatura($temperaturaCelsius)
        ];
    }

    /**
     * Obtiene recomendaciones de transporte personalizadas
     */
    private function obtenerRecomendacionesTransporte(float $horasMensuales, float $costoOportunidad): array
    {
        $recomendaciones = [];

        if ($horasMensuales > 40) {
            $recomendaciones[] = 'Considera mudarte más cerca del trabajo o buscar trabajo remoto';
        }

        if ($costoOportunidad > $this->salario * 0.15) {
            $recomendaciones[] = 'El tiempo de transporte representa más del 15% de tu salario';
        }

        if ($horasMensuales > 20) {
            $recomendaciones[] = 'Evalúa opciones de transporte más rápidas';
        }

        $recomendaciones[] = 'Considera usar el tiempo de transporte para actividades productivas';

        return $recomendaciones;
    }

    /**
     * Calcula factor de productividad basado en temperatura
     */
    private function calcularFactorProductividadTemperatura(float $celsius): float
    {
        // Temperatura óptima para productividad: 20-24°C
        if ($celsius >= 20 && $celsius <= 24) {
            return 1.0; // 100% productividad
        }
        
        if ($celsius >= 18 && $celsius <= 26) {
            return 0.95; // 95% productividad
        }
        
        if ($celsius >= 15 && $celsius <= 30) {
            return 0.85; // 85% productividad
        }
        
        return 0.70; // 70% productividad en condiciones extremas
    }

    /**
     * Evalúa el confort térmico
     */
    private function evaluarConfortTermico(float $celsius): string
    {
        if ($celsius < 15) return 'Muy frío - Requiere calefacción';
        if ($celsius < 18) return 'Frío - Poco confortable';
        if ($celsius <= 24) return 'Óptimo - Máximo confort';
        if ($celsius <= 27) return 'Cálido - Aceptable';
        if ($celsius <= 30) return 'Caliente - Requiere ventilación';
        return 'Muy caliente - Requiere aire acondicionado';
    }

    /**
     * Obtiene recomendaciones de temperatura
     */
    private function obtenerRecomendacionesTemperatura(float $celsius): array
    {
        $recomendaciones = [];

        if ($celsius < 20) {
            $recomendaciones[] = 'Implementar sistema de calefacción eficiente';
        }

        if ($celsius > 24) {
            $recomendaciones[] = 'Mejorar ventilación o instalar aire acondicionado';
        }

        if ($celsius < 15 || $celsius > 30) {
            $recomendaciones[] = 'Condiciones extremas afectan significativamente la productividad';
        }

        $recomendaciones[] = 'Mantener temperatura entre 20-24°C para óptimo rendimiento';

        return $recomendaciones;
    }
    
    public function __toString(): string
    {
        return sprintf(
            "%s - %s - $%.2f", 
            $this->nombre, 
            $this->departamento, 
            $this->salario
        );
    }
}
