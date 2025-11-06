<?php

declare(strict_types=1);

namespace TallerPHP\Matematicas;

/**
 * Calculadora de Salario Neto Colombia
 * Aplica las deducciones de ley colombianas para calcular el salario neto
 */
class CalculadoraSalarioColombia
{
    // Constantes para 2024 según normativa colombiana
    private const SALARIO_MINIMO_2024 = 1300000;
    private const AUXILIO_TRANSPORTE_2024 = 162000;
    private const UVT_2024 = 47065; // Unidad de Valor Tributario
    private const TOPE_COTIZACION_SALUD = 25; // 25 SMMLV
    private const TOPE_COTIZACION_PENSION = 25; // 25 SMMLV

    /**
     * Calcula el salario neto aplicando todas las deducciones de ley colombianas
     */
    public function calcularSalarioNeto(
        float $salarioBasico,
        bool $tieneAuxilioTransporte = true,
        float $horasExtras = 0.0,
        float $comisiones = 0.0,
        float $bonificaciones = 0.0,
        bool $aplicarRetencionFuente = true
    ): array {
        if ($salarioBasico <= 0) {
            throw new \InvalidArgumentException('El salario básico debe ser mayor a cero');
        }

        // 1. Calcular devengado total
        $devengado = $this->calcularDevengado($salarioBasico, $tieneAuxilioTransporte, $horasExtras, $comisiones, $bonificaciones);
        
        // 2. Calcular deducciones de seguridad social
        $seguridadSocial = $this->calcularSeguridadSocial($salarioBasico);
        
        // 3. Calcular retención en la fuente si aplica
        $retencionFuente = $aplicarRetencionFuente ? $this->calcularRetencionFuente($salarioBasico) : 0.0;
        
        // 4. Calcular otras deducciones
        $otrasDeduciones = $this->calcularOtrasDeduciones($salarioBasico);
        
        // 5. Calcular totales
        $totalDevengado = array_sum($devengado);
        $totalDeducido = array_sum($seguridadSocial) + $retencionFuente + array_sum($otrasDeduciones);
        $salarioNeto = $totalDevengado - $totalDeducido;

        // 6. Calcular aportes del empleador
        $aportesEmpleador = $this->calcularAportesEmpleador($salarioBasico);

        return [
            'salario_basico' => $salarioBasico,
            'devengado' => $devengado,
            'total_devengado' => $totalDevengado,
            'deducciones' => [
                'seguridad_social' => $seguridadSocial,
                'retencion_fuente' => $retencionFuente,
                'otras_deducciones' => $otrasDeduciones
            ],
            'total_deducido' => $totalDeducido,
            'salario_neto' => $salarioNeto,
            'aportes_empleador' => $aportesEmpleador,
            'costo_total_empleador' => $totalDevengado + array_sum($aportesEmpleador),
            'porcentaje_deduccion' => ($totalDeducido / $totalDevengado) * 100,
            'comparacion_salario_minimo' => $this->compararConSalarioMinimo($salarioBasico),
            'proyeccion_anual' => $this->calcularProyeccionAnual($salarioNeto, $totalDevengado),
            'resumen_tributario' => $this->obtenerResumenTributario($salarioBasico, $retencionFuente)
        ];
    }

    /**
     * Calcula el total devengado (ingresos)
     */
    private function calcularDevengado(
        float $salarioBasico,
        bool $tieneAuxilioTransporte,
        float $horasExtras,
        float $comisiones,
        float $bonificaciones
    ): array {
        $auxTransporte = 0.0;
        
        // Auxilio de transporte solo si gana hasta 2 SMMLV
        if ($tieneAuxilioTransporte && $salarioBasico <= (self::SALARIO_MINIMO_2024 * 2)) {
            $auxTransporte = self::AUXILIO_TRANSPORTE_2024;
        }

        return [
            'salario_basico' => $salarioBasico,
            'auxilio_transporte' => $auxTransporte,
            'horas_extras' => $horasExtras,
            'comisiones' => $comisiones,
            'bonificaciones' => $bonificaciones
        ];
    }

    /**
     * Calcula las deducciones de seguridad social
     */
    private function calcularSeguridadSocial(float $salarioBasico): array
    {
        // Base de cotización para salud y pensión (máximo 25 SMMLV)
        $baseCotizacionSalud = min($salarioBasico, self::SALARIO_MINIMO_2024 * self::TOPE_COTIZACION_SALUD);
        $baseCotizacionPension = min($salarioBasico, self::SALARIO_MINIMO_2024 * self::TOPE_COTIZACION_PENSION);

        return [
            'salud' => $baseCotizacionSalud * 0.04, // 4% empleado
            'pension' => $baseCotizacionPension * 0.04, // 4% empleado
            'solidaridad_pensional' => $this->calcularSolidaridadPensional($salarioBasico)
        ];
    }

    /**
     * Calcula la solidaridad pensional
     */
    private function calcularSolidaridadPensional(float $salarioBasico): float
    {
        // Fondo de Solidaridad Pensional
        if ($salarioBasico >= 4 * self::SALARIO_MINIMO_2024) {
            if ($salarioBasico < 16 * self::SALARIO_MINIMO_2024) {
                return $salarioBasico * 0.01; // 1%
            } elseif ($salarioBasico < 17 * self::SALARIO_MINIMO_2024) {
                return $salarioBasico * 0.012; // 1.2%
            } elseif ($salarioBasico < 18 * self::SALARIO_MINIMO_2024) {
                return $salarioBasico * 0.014; // 1.4%
            } elseif ($salarioBasico < 19 * self::SALARIO_MINIMO_2024) {
                return $salarioBasico * 0.016; // 1.6%
            } elseif ($salarioBasico < 20 * self::SALARIO_MINIMO_2024) {
                return $salarioBasico * 0.018; // 1.8%
            } else {
                return $salarioBasico * 0.02; // 2%
            }
        }
        return 0.0;
    }

    /**
     * Calcula la retención en la fuente
     */
    private function calcularRetencionFuente(float $salarioBasico): float
    {
        $salarioMensual = $salarioBasico;
        $salarioAnual = $salarioMensual * 12;
        
        // Tabla de retención en la fuente 2024 (simplificada)
        // Rangos en UVT anuales
        $uvtAnual = $salarioAnual / self::UVT_2024;
        
        if ($uvtAnual <= 95) {
            return 0.0; // Exento
        } elseif ($uvtAnual <= 150) {
            $exceso = ($uvtAnual - 95) * self::UVT_2024;
            return ($exceso * 0.19) / 12; // 19%
        } elseif ($uvtAnual <= 360) {
            $base = (150 - 95) * self::UVT_2024 * 0.19;
            $exceso = ($uvtAnual - 150) * self::UVT_2024;
            return ($base + ($exceso * 0.28)) / 12; // 28%
        } else {
            $base1 = (150 - 95) * self::UVT_2024 * 0.19;
            $base2 = (360 - 150) * self::UVT_2024 * 0.28;
            $exceso = ($uvtAnual - 360) * self::UVT_2024;
            return ($base1 + $base2 + ($exceso * 0.33)) / 12; // 33%
        }
    }

    /**
     * Calcula otras deducciones posibles
     */
    private function calcularOtrasDeduciones(float $salarioBasico): array
    {
        return [
            'fondo_empleados' => 0.0, // Opcional, depende del empleado
            'libranzas' => 0.0, // Opcional
            'prestamos' => 0.0, // Opcional
            'embargos' => 0.0 // Solo si aplica
        ];
    }

    /**
     * Calcula los aportes que debe hacer el empleador
     */
    private function calcularAportesEmpleador(float $salarioBasico): array
    {
        $baseCotizacion = min($salarioBasico, self::SALARIO_MINIMO_2024 * 25);
        
        return [
            'salud' => $baseCotizacion * 0.085, // 8.5% empleador
            'pension' => $baseCotizacion * 0.12, // 12% empleador
            'arl' => $this->calcularARL($salarioBasico), // Varía según riesgo
            'caja_compensacion' => $salarioBasico * 0.04, // 4%
            'icbf' => $salarioBasico * 0.03, // 3%
            'sena' => $salarioBasico * 0.02 // 2%
        ];
    }

    /**
     * Calcula ARL según nivel de riesgo
     */
    private function calcularARL(float $salarioBasico, int $nivelRiesgo = 1): float
    {
        $porcentajes = [
            1 => 0.00522, // Riesgo I (0.522%)
            2 => 0.01044, // Riesgo II (1.044%)
            3 => 0.02436, // Riesgo III (2.436%)
            4 => 0.04350, // Riesgo IV (4.35%)
            5 => 0.06960  // Riesgo V (6.96%)
        ];

        return $salarioBasico * ($porcentajes[$nivelRiesgo] ?? $porcentajes[1]);
    }

    /**
     * Compara el salario con el salario mínimo
     */
    private function compararConSalarioMinimo(float $salarioBasico): array
    {
        $multiplo = $salarioBasico / self::SALARIO_MINIMO_2024;
        
        return [
            'salario_minimo_vigente' => self::SALARIO_MINIMO_2024,
            'multiplo_salario_minimo' => $multiplo,
            'diferencia_absoluta' => $salarioBasico - self::SALARIO_MINIMO_2024,
            'porcentaje_sobre_minimo' => (($salarioBasico / self::SALARIO_MINIMO_2024) - 1) * 100,
            'clasificacion' => $this->clasificarSalario($multiplo)
        ];
    }

    /**
     * Calcula proyección anual
     */
    private function calcularProyeccionAnual(float $salarioNeto, float $devengadoMensual): array
    {
        return [
            'salario_neto_anual' => $salarioNeto * 12,
            'devengado_anual' => $devengadoMensual * 12,
            'prima_navidad' => $devengadoMensual, // Equivale a un mes
            'prima_vacaciones' => $devengadoMensual, // Equivale a un mes
            'cesantias' => $devengadoMensual, // Equivale a un mes
            'intereses_cesantias' => $devengadoMensual * 0.12, // 12% anual sobre cesantías
            'total_anual_estimado' => ($salarioNeto * 12) + ($devengadoMensual * 3.12) // Incluye prestaciones
        ];
    }

    /**
     * Obtiene resumen tributario
     */
    private function obtenerResumenTributario(float $salarioBasico, float $retencionFuente): array
    {
        $salarioAnual = $salarioBasico * 12;
        $uvtAnual = $salarioAnual / self::UVT_2024;
        
        return [
            'salario_anual' => $salarioAnual,
            'uvt_anuales' => $uvtAnual,
            'retencion_anual' => $retencionFuente * 12,
            'porcentaje_retencion' => $salarioAnual > 0 ? (($retencionFuente * 12) / $salarioAnual) * 100 : 0,
            'exento_renta' => $uvtAnual <= 95,
            'tope_exencion_uvt' => 95,
            'categoria_tributaria' => $this->obtenerCategoriaTributaria($uvtAnual)
        ];
    }

    /**
     * Clasifica el salario según múltiplos del salario mínimo
     */
    private function clasificarSalario(float $multiplo): string
    {
        if ($multiplo < 1) return 'Inferior al salario mínimo';
        if ($multiplo <= 2) return 'Salario básico (1-2 SMMLV)';
        if ($multiplo <= 4) return 'Salario medio (2-4 SMMLV)';
        if ($multiplo <= 8) return 'Salario medio-alto (4-8 SMMLV)';
        if ($multiplo <= 15) return 'Salario alto (8-15 SMMLV)';
        return 'Salario muy alto (>15 SMMLV)';
    }

    /**
     * Obtiene la categoría tributaria
     */
    private function obtenerCategoriaTributaria(float $uvtAnual): string
    {
        if ($uvtAnual <= 95) return 'Exento de retención';
        if ($uvtAnual <= 150) return 'Tarifa 19%';
        if ($uvtAnual <= 360) return 'Tarifa 28%';
        return 'Tarifa 33%';
    }

    /**
     * Calcula el costo total para el empleador
     */
    public function calcularCostoEmpleador(float $salarioBasico): array
    {
        $calculo = $this->calcularSalarioNeto($salarioBasico);
        $costoTotal = $calculo['costo_total_empleador'];
        $sobreCosto = $costoTotal - $calculo['total_devengado'];
        
        return [
            'salario_basico' => $salarioBasico,
            'total_devengado_empleado' => $calculo['total_devengado'],
            'aportes_empleador' => array_sum($calculo['aportes_empleador']),
            'costo_total' => $costoTotal,
            'sobre_costo' => $sobreCosto,
            'porcentaje_sobre_costo' => ($sobreCosto / $calculo['total_devengado']) * 100,
            'desglose_aportes' => $calculo['aportes_empleador']
        ];
    }
}
