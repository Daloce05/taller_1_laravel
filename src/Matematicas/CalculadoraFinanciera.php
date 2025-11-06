<?php

declare(strict_types=1);

namespace TallerPHP\Matematicas;

/**
 * Calculadora Financiera
 * Realiza cálculos financieros complejos incluyendo interés compuesto
 */
class CalculadoraFinanciera
{
    private float $capital;
    private float $tasaAnual;
    private int $periodoAnios;
    private int $capitalizacionesAnuales;

    /**
     * Constructor para inicializar los parámetros financieros
     */
    public function __construct(
        float $capital = 0.0,
        float $tasaAnual = 0.0,
        int $periodoAnios = 1,
        int $capitalizacionesAnuales = 12
    ) {
        $this->capital = $capital;
        $this->tasaAnual = $tasaAnual;
        $this->periodoAnios = $periodoAnios;
        $this->capitalizacionesAnuales = $capitalizacionesAnuales;
    }

    /**
     * Calcula el interés compuesto
     * Fórmula: A = P(1 + r/n)^(nt)
     * 
     * @param float $capital Capital inicial
     * @param float $tasaAnual Tasa de interés anual (en decimal: 0.05 = 5%)
     * @param int $periodoAnios Período en años
     * @param int $capitalizacionesAnuales Número de veces que se capitaliza por año
     * @return array Resultado detallado del cálculo
     */
    public function calcularInteresCompuesto(
        float $capital,
        float $tasaAnual,
        int $periodoAnios,
        int $capitalizacionesAnuales = 12
    ): array {
        // Validaciones
        if ($capital <= 0) {
            throw new \InvalidArgumentException('El capital debe ser mayor a cero');
        }
        if ($tasaAnual < 0) {
            throw new \InvalidArgumentException('La tasa de interés no puede ser negativa');
        }
        if ($periodoAnios <= 0) {
            throw new \InvalidArgumentException('El período debe ser mayor a cero');
        }
        if ($capitalizacionesAnuales <= 0) {
            throw new \InvalidArgumentException('Las capitalizaciones anuales deben ser mayor a cero');
        }

        // Cálculo del interés compuesto
        $tasaPeriodo = $tasaAnual / $capitalizacionesAnuales;
        $numeroPeriodos = $capitalizacionesAnuales * $periodoAnios;
        
        $montoFinal = $capital * pow(1 + $tasaPeriodo, $numeroPeriodos);
        $interesGanado = $montoFinal - $capital;
        $rendimientoTotal = ($montoFinal / $capital - 1) * 100;

        // Cálculo del interés simple para comparación
        $interesSimple = $capital * $tasaAnual * $periodoAnios;
        $montoSimple = $capital + $interesSimple;
        $diferenciaCompuestoVsSimple = $montoFinal - $montoSimple;

        // Cálculo de la tasa efectiva anual
        $tasaEfectivaAnual = pow(1 + $tasaPeriodo, $capitalizacionesAnuales) - 1;

        return [
            'capital_inicial' => $capital,
            'tasa_anual_nominal' => $tasaAnual * 100,
            'tasa_efectiva_anual' => $tasaEfectivaAnual * 100,
            'periodo_anios' => $periodoAnios,
            'capitalizaciones_anuales' => $capitalizacionesAnuales,
            'monto_final' => $montoFinal,
            'interes_ganado' => $interesGanado,
            'rendimiento_total_porcentaje' => $rendimientoTotal,
            'comparacion' => [
                'interes_simple' => $interesSimple,
                'monto_simple' => $montoSimple,
                'ventaja_compuesto' => $diferenciaCompuestoVsSimple,
                'ventaja_porcentaje' => ($diferenciaCompuestoVsSimple / $montoSimple) * 100
            ],
            'desglose_por_año' => $this->calcularDesglosePorAño($capital, $tasaAnual, $periodoAnios, $capitalizacionesAnuales)
        ];
    }

    /**
     * Calcula el valor presente de una inversión futura
     * Fórmula: VP = VF / (1 + r)^n
     */
    public function calcularValorPresente(float $valorFuturo, float $tasaAnual, int $periodoAnios): array
    {
        if ($valorFuturo <= 0) {
            throw new \InvalidArgumentException('El valor futuro debe ser mayor a cero');
        }

        $valorPresente = $valorFuturo / pow(1 + $tasaAnual, $periodoAnios);
        $descuento = $valorFuturo - $valorPresente;

        return [
            'valor_futuro' => $valorFuturo,
            'valor_presente' => $valorPresente,
            'descuento_aplicado' => $descuento,
            'tasa_descuento' => $tasaAnual * 100,
            'periodo_anios' => $periodoAnios
        ];
    }

    /**
     * Calcula la cuota de un préstamo con sistema francés (cuotas fijas)
     * Fórmula: C = P * [r(1+r)^n] / [(1+r)^n - 1]
     */
    public function calcularCuotaPrestamo(float $monto, float $tasaAnual, int $plazoMeses): array
    {
        if ($monto <= 0 || $tasaAnual < 0 || $plazoMeses <= 0) {
            throw new \InvalidArgumentException('Parámetros inválidos para el cálculo del préstamo');
        }

        $tasaMensual = $tasaAnual / 12;
        
        if ($tasaMensual == 0) {
            // Si no hay interés, la cuota es simplemente el monto dividido entre los meses
            $cuotaMensual = $monto / $plazoMeses;
            $totalPagado = $monto;
            $interesesTotales = 0;
        } else {
            $cuotaMensual = $monto * ($tasaMensual * pow(1 + $tasaMensual, $plazoMeses)) / 
                           (pow(1 + $tasaMensual, $plazoMeses) - 1);
            $totalPagado = $cuotaMensual * $plazoMeses;
            $interesesTotales = $totalPagado - $monto;
        }

        return [
            'monto_prestamo' => $monto,
            'tasa_anual' => $tasaAnual * 100,
            'tasa_mensual' => $tasaMensual * 100,
            'plazo_meses' => $plazoMeses,
            'cuota_mensual' => $cuotaMensual,
            'total_a_pagar' => $totalPagado,
            'intereses_totales' => $interesesTotales,
            'porcentaje_intereses' => ($interesesTotales / $monto) * 100,
            'tabla_amortizacion' => $this->generarTablaAmortizacion($monto, $tasaMensual, $plazoMeses, $cuotaMensual)
        ];
    }

    /**
     * Calcula el tiempo necesario para alcanzar un objetivo financiero
     */
    public function calcularTiempoObjetivo(float $capitalInicial, float $objetivoMonto, float $tasaAnual): array
    {
        if ($capitalInicial <= 0 || $objetivoMonto <= $capitalInicial || $tasaAnual <= 0) {
            throw new \InvalidArgumentException('Parámetros inválidos para el cálculo de tiempo');
        }

        // Fórmula: t = ln(VF/VP) / ln(1 + r)
        $tiempoAnios = log($objetivoMonto / $capitalInicial) / log(1 + $tasaAnual);
        $tiempoMeses = $tiempoAnios * 12;
        $tiempoDias = $tiempoAnios * 365;

        return [
            'capital_inicial' => $capitalInicial,
            'objetivo_monto' => $objetivoMonto,
            'tasa_anual' => $tasaAnual * 100,
            'tiempo_años' => $tiempoAnios,
            'tiempo_meses' => $tiempoMeses,
            'tiempo_días' => $tiempoDias,
            'crecimiento_requerido' => (($objetivoMonto / $capitalInicial) - 1) * 100
        ];
    }

    /**
     * Genera un desglose año por año del crecimiento de la inversión
     */
    private function calcularDesglosePorAño(float $capital, float $tasaAnual, int $periodoAnios, int $capitalizacionesAnuales): array
    {
        $desglose = [];
        $montoActual = $capital;
        $tasaPeriodo = $tasaAnual / $capitalizacionesAnuales;

        for ($año = 1; $año <= $periodoAnios; $año++) {
            $montoInicioAño = $montoActual;
            
            // Calcular el crecimiento durante el año
            for ($periodo = 1; $periodo <= $capitalizacionesAnuales; $periodo++) {
                $montoActual = $montoActual * (1 + $tasaPeriodo);
            }
            
            $interesAño = $montoActual - $montoInicioAño;
            
            $desglose[] = [
                'año' => $año,
                'monto_inicio' => $montoInicioAño,
                'monto_final' => $montoActual,
                'interes_ganado' => $interesAño,
                'crecimiento_porcentaje' => ($interesAño / $montoInicioAño) * 100
            ];
        }

        return $desglose;
    }

    /**
     * Genera una tabla de amortización para un préstamo
     */
    private function generarTablaAmortizacion(float $monto, float $tasaMensual, int $plazoMeses, float $cuotaMensual): array
    {
        $tabla = [];
        $saldoPendiente = $monto;

        for ($mes = 1; $mes <= min($plazoMeses, 12); $mes++) { // Limitamos a 12 meses para el ejemplo
            $interesesMes = $saldoPendiente * $tasaMensual;
            $capitalMes = $cuotaMensual - $interesesMes;
            $saldoPendiente -= $capitalMes;

            $tabla[] = [
                'mes' => $mes,
                'cuota' => $cuotaMensual,
                'intereses' => $interesesMes,
                'capital' => $capitalMes,
                'saldo_pendiente' => max(0, $saldoPendiente)
            ];
        }

        return $tabla;
    }

    /**
     * Calcula el retorno de inversión (ROI)
     */
    public function calcularROI(float $inversion, float $ganancia): array
    {
        if ($inversion <= 0) {
            throw new \InvalidArgumentException('La inversión debe ser mayor a cero');
        }

        $roi = (($ganancia - $inversion) / $inversion) * 100;
        $multiplicador = $ganancia / $inversion;

        return [
            'inversion_inicial' => $inversion,
            'ganancia_total' => $ganancia,
            'ganancia_neta' => $ganancia - $inversion,
            'roi_porcentaje' => $roi,
            'multiplicador' => $multiplicador,
            'clasificacion' => $this->clasificarROI($roi)
        ];
    }

    /**
     * Clasifica el ROI según rangos de rendimiento
     */
    private function clasificarROI(float $roi): string
    {
        if ($roi < 0) return 'Pérdida';
        if ($roi < 5) return 'Bajo rendimiento';
        if ($roi < 15) return 'Rendimiento moderado';
        if ($roi < 30) return 'Buen rendimiento';
        if ($roi < 50) return 'Excelente rendimiento';
        return 'Rendimiento excepcional';
    }
}
