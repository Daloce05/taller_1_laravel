<?php

declare(strict_types=1);

namespace TallerPHP\Matematicas;

/**
 * Convertidor de Unidades
 * Realiza conversiones entre diferentes unidades de medida
 */
class ConvertidorUnidades
{
    /**
     * Convierte velocidades entre diferentes unidades
     */
    public function convertirVelocidad(float $valor, string $unidadOrigen, string $unidadDestino): array
    {
        // Factores de conversión a metros por segundo (m/s)
        $factoresVelocidad = [
            'mps' => 1.0,           // metros por segundo
            'kmh' => 0.277778,      // kilómetros por hora
            'mph' => 0.44704,       // millas por hora
            'fps' => 0.3048,        // pies por segundo
            'knots' => 0.514444,    // nudos
            'mach' => 343.0         // número Mach (a nivel del mar)
        ];

        if (!isset($factoresVelocidad[$unidadOrigen]) || !isset($factoresVelocidad[$unidadDestino])) {
            throw new \InvalidArgumentException('Unidad de velocidad no soportada');
        }

        // Convertir a m/s primero, luego a la unidad destino
        $valorEnMPS = $valor * $factoresVelocidad[$unidadOrigen];
        $valorConvertido = $valorEnMPS / $factoresVelocidad[$unidadDestino];

        return [
            'valor_original' => $valor,
            'unidad_origen' => $this->obtenerNombreUnidadVelocidad($unidadOrigen),
            'valor_convertido' => $valorConvertido,
            'unidad_destino' => $this->obtenerNombreUnidadVelocidad($unidadDestino),
            'valor_en_mps' => $valorEnMPS,
            'formula_conversion' => $this->obtenerFormulaVelocidad($unidadOrigen, $unidadDestino),
            'conversiones_adicionales' => $this->obtenerConversionesVelocidad($valorEnMPS)
        ];
    }

    /**
     * Convierte temperaturas entre Celsius, Fahrenheit y Kelvin
     */
    public function convertirTemperatura(float $valor, string $unidadOrigen, string $unidadDestino): array
    {
        $unidadesPermitidas = ['celsius', 'fahrenheit', 'kelvin', 'rankine'];
        
        if (!in_array($unidadOrigen, $unidadesPermitidas) || !in_array($unidadDestino, $unidadesPermitidas)) {
            throw new \InvalidArgumentException('Unidad de temperatura no soportada');
        }

        // Convertir a Celsius como base
        $celsius = $this->aCelsius($valor, $unidadOrigen);
        
        // Convertir de Celsius a la unidad destino
        $valorConvertido = $this->desdeCelsius($celsius, $unidadDestino);

        return [
            'valor_original' => $valor,
            'unidad_origen' => ucfirst($unidadOrigen),
            'valor_convertido' => $valorConvertido,
            'unidad_destino' => ucfirst($unidadDestino),
            'en_celsius' => $celsius,
            'en_fahrenheit' => $this->desdeCelsius($celsius, 'fahrenheit'),
            'en_kelvin' => $this->desdeCelsius($celsius, 'kelvin'),
            'en_rankine' => $this->desdeCelsius($celsius, 'rankine'),
            'formula_conversion' => $this->obtenerFormulaTemperatura($unidadOrigen, $unidadDestino),
            'punto_ebullicion_agua' => $this->puntoEbullicionAgua($unidadDestino),
            'punto_congelacion_agua' => $this->puntoCongelacionAgua($unidadDestino),
            'clasificacion_temperatura' => $this->clasificarTemperatura($celsius)
        ];
    }

    /**
     * Convierte unidades de tiempo
     */
    public function convertirTiempo(float $valor, string $unidadOrigen, string $unidadDestino): array
    {
        // Factores de conversión a segundos
        $factoresTiempo = [
            'ms' => 0.001,          // milisegundos
            's' => 1.0,             // segundos
            'min' => 60.0,          // minutos
            'h' => 3600.0,          // horas
            'd' => 86400.0,         // días
            'sem' => 604800.0,      // semanas
            'mes' => 2592000.0,     // meses (30 días)
            'año' => 31536000.0     // años (365 días)
        ];

        if (!isset($factoresTiempo[$unidadOrigen]) || !isset($factoresTiempo[$unidadDestino])) {
            throw new \InvalidArgumentException('Unidad de tiempo no soportada');
        }

        // Convertir a segundos primero, luego a la unidad destino
        $valorEnSegundos = $valor * $factoresTiempo[$unidadOrigen];
        $valorConvertido = $valorEnSegundos / $factoresTiempo[$unidadDestino];

        return [
            'valor_original' => $valor,
            'unidad_origen' => $this->obtenerNombreUnidadTiempo($unidadOrigen),
            'valor_convertido' => $valorConvertido,
            'unidad_destino' => $this->obtenerNombreUnidadTiempo($unidadDestino),
            'en_segundos' => $valorEnSegundos,
            'conversiones_comunes' => $this->obtenerConversionesTiempo($valorEnSegundos),
            'representacion_humana' => $this->tiempoHumano($valorEnSegundos)
        ];
    }

    /**
     * Convierte unidades de distancia/longitud
     */
    public function convertirDistancia(float $valor, string $unidadOrigen, string $unidadDestino): array
    {
        // Factores de conversión a metros
        $factoresDistancia = [
            'mm' => 0.001,          // milímetros
            'cm' => 0.01,           // centímetros
            'm' => 1.0,             // metros
            'km' => 1000.0,         // kilómetros
            'in' => 0.0254,         // pulgadas
            'ft' => 0.3048,         // pies
            'yd' => 0.9144,         // yardas
            'mi' => 1609.344,       // millas
            'nmi' => 1852.0         // millas náuticas
        ];

        if (!isset($factoresDistancia[$unidadOrigen]) || !isset($factoresDistancia[$unidadDestino])) {
            throw new \InvalidArgumentException('Unidad de distancia no soportada');
        }

        $valorEnMetros = $valor * $factoresDistancia[$unidadOrigen];
        $valorConvertido = $valorEnMetros / $factoresDistancia[$unidadDestino];

        return [
            'valor_original' => $valor,
            'unidad_origen' => $this->obtenerNombreUnidadDistancia($unidadOrigen),
            'valor_convertido' => $valorConvertido,
            'unidad_destino' => $this->obtenerNombreUnidadDistancia($unidadDestino),
            'en_metros' => $valorEnMetros,
            'conversiones_adicionales' => $this->obtenerConversionesDistancia($valorEnMetros)
        ];
    }

    // Métodos auxiliares para conversiones de temperatura
    private function aCelsius(float $valor, string $unidad): float
    {
        return match ($unidad) {
            'celsius' => $valor,
            'fahrenheit' => ($valor - 32) * 5/9,
            'kelvin' => $valor - 273.15,
            'rankine' => ($valor - 491.67) * 5/9,
            default => throw new \InvalidArgumentException("Unidad no soportada: $unidad")
        };
    }

    private function desdeCelsius(float $celsius, string $unidad): float
    {
        return match ($unidad) {
            'celsius' => $celsius,
            'fahrenheit' => ($celsius * 9/5) + 32,
            'kelvin' => $celsius + 273.15,
            'rankine' => ($celsius * 9/5) + 491.67,
            default => throw new \InvalidArgumentException("Unidad no soportada: $unidad")
        };
    }

    private function puntoEbullicionAgua(string $unidad): float
    {
        return $this->desdeCelsius(100, $unidad);
    }

    private function puntoCongelacionAgua(string $unidad): float
    {
        return $this->desdeCelsius(0, $unidad);
    }

    private function clasificarTemperatura(float $celsius): string
    {
        if ($celsius < -40) return 'Extremadamente frío';
        if ($celsius < 0) return 'Muy frío (bajo cero)';
        if ($celsius < 10) return 'Frío';
        if ($celsius < 20) return 'Fresco';
        if ($celsius < 25) return 'Agradable';
        if ($celsius < 30) return 'Cálido';
        if ($celsius < 35) return 'Caluroso';
        if ($celsius < 40) return 'Muy caluroso';
        return 'Extremadamente caluroso';
    }

    // Métodos para obtener nombres legibles de unidades
    private function obtenerNombreUnidadVelocidad(string $unidad): string
    {
        return match ($unidad) {
            'mps' => 'metros por segundo',
            'kmh' => 'kilómetros por hora',
            'mph' => 'millas por hora',
            'fps' => 'pies por segundo',
            'knots' => 'nudos',
            'mach' => 'Mach',
            default => $unidad
        };
    }

    private function obtenerNombreUnidadTiempo(string $unidad): string
    {
        return match ($unidad) {
            'ms' => 'milisegundos',
            's' => 'segundos',
            'min' => 'minutos',
            'h' => 'horas',
            'd' => 'días',
            'sem' => 'semanas',
            'mes' => 'meses',
            'año' => 'años',
            default => $unidad
        };
    }

    private function obtenerNombreUnidadDistancia(string $unidad): string
    {
        return match ($unidad) {
            'mm' => 'milímetros',
            'cm' => 'centímetros',
            'm' => 'metros',
            'km' => 'kilómetros',
            'in' => 'pulgadas',
            'ft' => 'pies',
            'yd' => 'yardas',
            'mi' => 'millas',
            'nmi' => 'millas náuticas',
            default => $unidad
        };
    }

    // Métodos para obtener conversiones adicionales
    private function obtenerConversionesVelocidad(float $valorEnMPS): array
    {
        return [
            'kmh' => $valorEnMPS / 0.277778,
            'mph' => $valorEnMPS / 0.44704,
            'knots' => $valorEnMPS / 0.514444
        ];
    }

    private function obtenerConversionesTiempo(float $valorEnSegundos): array
    {
        return [
            'minutos' => $valorEnSegundos / 60,
            'horas' => $valorEnSegundos / 3600,
            'días' => $valorEnSegundos / 86400
        ];
    }

    private function obtenerConversionesDistancia(float $valorEnMetros): array
    {
        return [
            'kilómetros' => $valorEnMetros / 1000,
            'millas' => $valorEnMetros / 1609.344,
            'pies' => $valorEnMetros / 0.3048
        ];
    }

    private function tiempoHumano(float $segundos): string
    {
        if ($segundos < 60) {
            return number_format($segundos, 2) . ' segundos';
        } elseif ($segundos < 3600) {
            $minutos = floor($segundos / 60);
            $segRestantes = $segundos % 60;
            return "{$minutos} minutos y " . number_format($segRestantes, 0) . ' segundos';
        } elseif ($segundos < 86400) {
            $horas = floor($segundos / 3600);
            $minRestantes = floor(($segundos % 3600) / 60);
            return "{$horas} horas y {$minRestantes} minutos";
        } else {
            $dias = floor($segundos / 86400);
            $horasRestantes = floor(($segundos % 86400) / 3600);
            return "{$dias} días y {$horasRestantes} horas";
        }
    }

    private function obtenerFormulaVelocidad(string $origen, string $destino): string
    {
        return "Para convertir de {$this->obtenerNombreUnidadVelocidad($origen)} a {$this->obtenerNombreUnidadVelocidad($destino)}";
    }

    private function obtenerFormulaTemperatura(string $origen, string $destino): string
    {
        $formulas = [
            'celsius_fahrenheit' => 'F = (C × 9/5) + 32',
            'fahrenheit_celsius' => 'C = (F - 32) × 5/9',
            'celsius_kelvin' => 'K = C + 273.15',
            'kelvin_celsius' => 'C = K - 273.15',
            'fahrenheit_kelvin' => 'K = (F - 32) × 5/9 + 273.15',
            'kelvin_fahrenheit' => 'F = (K - 273.15) × 9/5 + 32'
        ];

        $clave = $origen . '_' . $destino;
        return $formulas[$clave] ?? 'Conversión directa';
    }

    /**
     * Métodos de conveniencia para conversiones múltiples
     */

    /**
     * Convierte velocidad a múltiples unidades automáticamente
     */
    public function convertirVelocidadMultiple(float $valor, string $unidadOrigen): array
    {
        $conversiones = [];
        $unidades = ['mps', 'kmh', 'mph', 'knots'];
        
        foreach ($unidades as $unidad) {
            if ($unidad !== $unidadOrigen) {
                $resultado = $this->convertirVelocidad($valor, $unidadOrigen, $unidad);
                $conversiones[$unidad] = $resultado['valor_convertido'];
            }
        }

        return [
            'valor_original' => $valor,
            'unidad_original' => $unidadOrigen,
            'conversiones' => $conversiones,
            'metros_por_segundo' => $conversiones['mps'] ?? $this->convertirVelocidad($valor, $unidadOrigen, 'mps')['valor_convertido'],
            'millas_por_hora' => $conversiones['mph'] ?? $this->convertirVelocidad($valor, $unidadOrigen, 'mph')['valor_convertido'],
            'nudos' => $conversiones['knots'] ?? $this->convertirVelocidad($valor, $unidadOrigen, 'knots')['valor_convertido']
        ];
    }

    /**
     * Convierte temperatura a múltiples unidades automáticamente
     */
    public function convertirTemperaturaMultiple(float $valor, string $unidadOrigen): array
    {
        $unidades = ['celsius', 'fahrenheit', 'kelvin'];
        $conversiones = [];
        
        foreach ($unidades as $unidad) {
            if ($unidad !== $unidadOrigen) {
                $resultado = $this->convertirTemperatura($valor, $unidadOrigen, $unidad);
                $conversiones[$unidad] = $resultado['valor_convertido'];
            }
        }

        // Obtener clasificación usando celsius como base
        $celsius = $unidadOrigen === 'celsius' ? $valor : $conversiones['celsius'];
        $clasificacion = $this->clasificarTemperatura($celsius);

        return [
            'valor_original' => $valor,
            'unidad_original' => $unidadOrigen,
            'conversiones' => $conversiones,
            'fahrenheit' => $conversiones['fahrenheit'] ?? $this->convertirTemperatura($valor, $unidadOrigen, 'fahrenheit')['valor_convertido'],
            'kelvin' => $conversiones['kelvin'] ?? $this->convertirTemperatura($valor, $unidadOrigen, 'kelvin')['valor_convertido'],
            'clasificacion' => $clasificacion
        ];
    }

    /**
     * Convierte tiempo a múltiples unidades automáticamente
     */
    public function convertirTiempoMultiple(float $valor, string $unidadOrigen): array
    {
        $unidades = ['s', 'min', 'h', 'd'];
        $conversiones = [];
        
        foreach ($unidades as $unidad) {
            if ($unidad !== $unidadOrigen) {
                $resultado = $this->convertirTiempo($valor, $unidadOrigen, $unidad);
                $conversiones[$unidad] = $resultado['valor_convertido'];
            }
        }

        return [
            'valor_original' => $valor,
            'unidad_original' => $unidadOrigen,
            'conversiones' => $conversiones,
            'minutos' => $conversiones['min'] ?? $this->convertirTiempo($valor, $unidadOrigen, 'min')['valor_convertido'],
            'segundos' => $conversiones['s'] ?? $this->convertirTiempo($valor, $unidadOrigen, 's')['valor_convertido']
        ];
    }
}
