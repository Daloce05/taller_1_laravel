<?php

declare(strict_types=1);

namespace TallerPHP\Ventas;

use TallerPHP\Common\TableFormattable;
use TallerPHP\Matematicas\CalculadoraFinanciera;
use TallerPHP\Matematicas\ConvertidorUnidades;

/**
 * Clase Venta - Representa una venta individual con operaciones matemáticas avanzadas
 */
class Venta implements TableFormattable
{
    private int $id;
    private string $cliente;
    private string $producto;
    private int $cantidad;
    private float $precioUnitario;
    private string $fecha;
    private CalculadoraFinanciera $calculadoraFinanciera;
    private ConvertidorUnidades $convertidorUnidades;
    
    public function __construct(
        int $id, 
        string $cliente, 
        string $producto, 
        int $cantidad, 
        float $precioUnitario, 
        string $fecha,
        ?CalculadoraFinanciera $calculadoraFinanciera = null,
        ?ConvertidorUnidades $convertidorUnidades = null
    ) {
        $this->id = $id;
        $this->cliente = $cliente;
        $this->producto = $producto;
        $this->cantidad = $cantidad;
        $this->precioUnitario = $precioUnitario;
        $this->fecha = $fecha;
        $this->calculadoraFinanciera = $calculadoraFinanciera ?? new CalculadoraFinanciera();
        $this->convertidorUnidades = $convertidorUnidades ?? new ConvertidorUnidades();
    }
    
    public function getId(): int
    {
        return $this->id;
    }
    
    public function getCliente(): string
    {
        return $this->cliente;
    }
    
    public function getProducto(): string
    {
        return $this->producto;
    }
    
    public function getCantidad(): int
    {
        return $this->cantidad;
    }
    
    public function getPrecioUnitario(): float
    {
        return $this->precioUnitario;
    }
    
    public function getFecha(): string
    {
        return $this->fecha;
    }
    
    public function getMontoTotal(): float
    {
        return $this->cantidad * $this->precioUnitario;
    }
    
    /**
     * 🧮 OPERACIÓN MATEMÁTICA 1: Cálculo de financiación con interés compuesto
     * Permite al cliente pagar a cuotas con interés
     */
    public function calcularFinanciacion(
        float $tasaInteresAnual = 0.18,
        int $numeroCuotas = 12,
        float $cuotaInicial = 0.0
    ): array {
        $montoFinanciar = $this->getMontoTotal() - $cuotaInicial;
        
        if ($montoFinanciar <= 0) {
            return [
                'mensaje' => 'La cuota inicial cubre el total de la venta',
                'cuota_inicial' => $cuotaInicial,
                'monto_total' => $this->getMontoTotal()
            ];
        }

        $cuotaMensual = $this->calculadoraFinanciera->calcularCuotaPrestamo(
            $montoFinanciar, 
            $tasaInteresAnual, 
            $numeroCuotas
        );

        $totalAPagar = ($cuotaMensual * $numeroCuotas) + $cuotaInicial;
        $interesesTotales = $totalAPagar - $this->getMontoTotal();

        return [
            'venta_id' => $this->id,
            'cliente' => $this->cliente,
            'producto' => $this->producto,
            'monto_original' => $this->getMontoTotal(),
            'cuota_inicial' => $cuotaInicial,
            'monto_a_financiar' => $montoFinanciar,
            'tasa_interes_anual' => $tasaInteresAnual * 100,
            'numero_cuotas' => $numeroCuotas,
            'cuota_mensual' => $cuotaMensual,
            'total_cuotas' => $cuotaMensual * $numeroCuotas,
            'total_a_pagar' => $totalAPagar,
            'intereses_totales' => $interesesTotales,
            'ahorro_vs_contado' => $this->getMontoTotal(),
            'recargo_financiacion' => $interesesTotales,
            'porcentaje_recargo' => ($interesesTotales / $this->getMontoTotal()) * 100
        ];
    }

    /**
     * 🧮 OPERACIÓN MATEMÁTICA 2: Análisis de rentabilidad con ROI
     * Calcula la rentabilidad de la venta para diferentes escenarios
     */
    public function calcularAnalisisRentabilidad(
        float $costoProducto,
        float $gastosVenta = 0.0,
        float $impuestos = 0.19
    ): array {
        $utilidadBruta = $this->getMontoTotal() - $costoProducto;
        $utilidadAntesImpuestos = $utilidadBruta - $gastosVenta;
        $valorImpuestos = $utilidadAntesImpuestos * $impuestos;
        $utilidadNeta = $utilidadAntesImpuestos - $valorImpuestos;
        
        $roi = $this->calculadoraFinanciera->calcularROI($costoProducto + $gastosVenta, $utilidadNeta);
        $margenBruto = ($utilidadBruta / $this->getMontoTotal()) * 100;
        $margenNeto = ($utilidadNeta / $this->getMontoTotal()) * 100;

        return [
            'venta_id' => $this->id,
            'producto' => $this->producto,
            'cantidad' => $this->cantidad,
            'precio_venta_unitario' => $this->precioUnitario,
            'precio_venta_total' => $this->getMontoTotal(),
            'costo_producto' => $costoProducto,
            'gastos_venta' => $gastosVenta,
            'costo_total' => $costoProducto + $gastosVenta,
            'utilidad_bruta' => $utilidadBruta,
            'impuestos_porcentaje' => $impuestos * 100,
            'valor_impuestos' => $valorImpuestos,
            'utilidad_neta' => $utilidadNeta,
            'margen_bruto_porcentaje' => $margenBruto,
            'margen_neto_porcentaje' => $margenNeto,
            'roi_porcentaje' => $roi,
            'punto_equilibrio_unidades' => $this->calcularPuntoEquilibrio($costoProducto, $gastosVenta),
            'clasificacion_rentabilidad' => $this->clasificarRentabilidad($margenNeto)
        ];
    }

    /**
     * 🧮 OPERACIÓN MATEMÁTICA 3: Conversión de unidades para productos internacionales
     * Convierte precios y medidas para ventas internacionales
     */
    public function convertirVentaInternacional(
        string $unidadPeso = 'kilogramos',
        float $pesoProducto = 1.0,
        float $tipoCambio = 4000.0, // COP a USD
        string $monedaDestino = 'USD'
    ): array {
        // Conversiones de peso
        $conversionesPeso = $this->convertidorUnidades->convertirDistancia($pesoProducto, $unidadPeso);
        
        // Conversiones monetarias
        $precioUSD = $this->precioUnitario / $tipoCambio;
        $totalUSD = $this->getMontoTotal() / $tipoCambio;
        
        // Costo de envío basado en peso (simulado)
        $costoEnvioKg = $this->calcularCostoEnvio($pesoProducto * $this->cantidad);
        
        return [
            'venta_original' => [
                'id' => $this->id,
                'cliente' => $this->cliente,
                'producto' => $this->producto,
                'cantidad' => $this->cantidad,
                'precio_cop' => $this->precioUnitario,
                'total_cop' => $this->getMontoTotal()
            ],
            'conversion_internacional' => [
                'moneda_destino' => $monedaDestino,
                'tipo_cambio' => $tipoCambio,
                'precio_unitario_usd' => $precioUSD,
                'total_usd' => $totalUSD
            ],
            'analisis_peso' => [
                'peso_unitario' => $pesoProducto,
                'unidad_original' => $unidadPeso,
                'peso_total' => $pesoProducto * $this->cantidad,
                'conversiones' => $conversionesPeso
            ],
            'costos_logisticos' => [
                'costo_envio_kg' => $costoEnvioKg,
                'costo_envio_total_cop' => $costoEnvioKg * ($pesoProducto * $this->cantidad),
                'costo_envio_total_usd' => ($costoEnvioKg * ($pesoProducto * $this->cantidad)) / $tipoCambio
            ],
            'total_con_envio' => [
                'cop' => $this->getMontoTotal() + ($costoEnvioKg * ($pesoProducto * $this->cantidad)),
                'usd' => ($this->getMontoTotal() + ($costoEnvioKg * ($pesoProducto * $this->cantidad))) / $tipoCambio
            ]
        ];
    }

    /**
     * Calcula el punto de equilibrio en unidades
     */
    private function calcularPuntoEquilibrio(float $costoUnitario, float $gastosVenta): float
    {
        $margenContribucion = $this->precioUnitario - $costoUnitario;
        if ($margenContribucion <= 0) return 0;
        
        return $gastosVenta / $margenContribucion;
    }

    /**
     * Clasifica la rentabilidad de la venta
     */
    private function clasificarRentabilidad(float $margenNeto): string
    {
        if ($margenNeto < 0) return 'Pérdida';
        if ($margenNeto < 5) return 'Baja rentabilidad';
        if ($margenNeto < 15) return 'Rentabilidad moderada';
        if ($margenNeto < 25) return 'Buena rentabilidad';
        return 'Excelente rentabilidad';
    }

    /**
     * Calcula el costo de envío por kilogramo (simulado)
     */
    private function calcularCostoEnvio(float $pesoTotal): float
    {
        // Costo base por kg para envío internacional
        $costoPorKg = 15000; // COP por kg
        
        // Descuentos por volumen
        if ($pesoTotal > 10) {
            $costoPorKg *= 0.9; // 10% descuento
        }
        if ($pesoTotal > 50) {
            $costoPorKg *= 0.85; // 15% descuento adicional
        }
        
        return $costoPorKg;
    }
    
    public function getTableHeaders(): array
    {
        return ['ID', 'Cliente', 'Producto', 'Cantidad', 'Precio Unit.', 'Total', 'Fecha'];
    }
    
    public function getTableRow(): array
    {
        return [
            (string)$this->id,
            $this->cliente,
            $this->producto,
            (string)$this->cantidad,
            '$' . number_format($this->precioUnitario, 2),
            '$' . number_format($this->getMontoTotal(), 2),
            $this->fecha
        ];
    }
    
    public function __toString(): string
    {
        return sprintf(
            "Venta #%d: %s compró %d %s por $%.2f (Total: $%.2f)",
            $this->id,
            $this->cliente,
            $this->cantidad,
            $this->producto,
            $this->precioUnitario,
            $this->getMontoTotal()
        );
    }
}
