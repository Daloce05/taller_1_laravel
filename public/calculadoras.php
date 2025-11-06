<?php
/**
 * 🧮 EJERCICIO 6: FORMULARIOS WEB PARA CALCULADORAS MATEMÁTICAS
 * 
 * Demuestra las operaciones matemáticas avanzadas implementadas en el Ejercicio 5:
 * - Cálculos de interés compuesto
 * - Conversión de unidades (velocidad, temperatura, tiempo)
 * - Cálculos de salario colombiano con deducciones de ley
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use TallerPHP\Matematicas\CalculadoraFinanciera;
use TallerPHP\Matematicas\ConvertidorUnidades;
use TallerPHP\Matematicas\CalculadoraSalarioColombia;

// Variables para manejo de estado
$mensaje = '';
$tipo_mensaje = '';
$resultado_interes = null;
$resultado_conversion = null;
$resultado_salario = null;

// Procesar formularios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['accion'])) {
            switch ($_POST['accion']) {
                case 'calcular_interes':
                    $resultado = procesarCalculoInteres($_POST);
                    $mensaje = $resultado['mensaje'];
                    $tipo_mensaje = $resultado['tipo'];
                    $resultado_interes = $resultado['calculo'];
                    break;
                    
                case 'convertir_unidades':
                    $resultado = procesarConversionUnidades($_POST);
                    $mensaje = $resultado['mensaje'];
                    $tipo_mensaje = $resultado['tipo'];
                    $resultado_conversion = $resultado['conversion'];
                    break;
                    
                case 'calcular_salario':
                    $resultado = procesarCalculoSalario($_POST);
                    $mensaje = $resultado['mensaje'];
                    $tipo_mensaje = $resultado['tipo'];
                    $resultado_salario = $resultado['salario'];
                    break;
            }
        }
    } catch (Exception $e) {
        $mensaje = "Error: " . $e->getMessage();
        $tipo_mensaje = 'error';
    }
}

/**
 * Procesa el cálculo de interés compuesto
 */
function procesarCalculoInteres(array $datos): array
{
    $capital_inicial = floatval($datos['capital_inicial'] ?? 0);
    $tasa_interes = floatval($datos['tasa_interes'] ?? 0);
    $tiempo = intval($datos['tiempo'] ?? 0);
    $frecuencia = intval($datos['frecuencia'] ?? 12);
    $aporte_mensual = floatval($datos['aporte_mensual'] ?? 0);
    
    if ($capital_inicial <= 0) {
        throw new InvalidArgumentException('El capital inicial debe ser mayor a cero');
    }
    if ($tasa_interes <= 0 || $tasa_interes > 100) {
        throw new InvalidArgumentException('La tasa de interés debe estar entre 0.1% y 100%');
    }
    if ($tiempo <= 0) {
        throw new InvalidArgumentException('El tiempo debe ser mayor a cero');
    }
    
    $calculadora = new CalculadoraFinanciera();
    
    // Convertir tasa a decimal
    $tasa_decimal = $tasa_interes / 100;
    
    // Calcular interés compuesto básico
    $monto_final = $calculadora->calcularInteresCompuesto($capital_inicial, $tasa_decimal, $tiempo, $frecuencia);
    
    // Calcular con aportes adicionales si se especificaron
    $calculo = [
        'capital_inicial' => $capital_inicial,
        'tasa_interes_anual' => $tasa_interes,
        'tiempo_anos' => $tiempo,
        'frecuencia_capitalizacion' => $frecuencia,
        'monto_final_basico' => $monto_final,
        'intereses_ganados_basico' => $monto_final - $capital_inicial,
    ];
    
    if ($aporte_mensual > 0) {
        $monto_con_aportes = $calculadora->calcularInversionConAportes($capital_inicial, $aporte_mensual, $tasa_decimal, $tiempo);
        $calculo['aporte_mensual'] = $aporte_mensual;
        $calculo['aportes_totales'] = $aporte_mensual * 12 * $tiempo;
        $calculo['monto_final_con_aportes'] = $monto_con_aportes;
        $calculo['intereses_ganados_con_aportes'] = $monto_con_aportes - $capital_inicial - $calculo['aportes_totales'];
        $calculo['diferencia_estrategias'] = $monto_con_aportes - $monto_final;
    }
    
    // Análisis de rentabilidad
    $tasa_efectiva = $calculadora->calcularTasaEfectiva($tasa_decimal, $frecuencia);
    $calculo['tasa_efectiva_anual'] = $tasa_efectiva * 100;
    
    return [
        'mensaje' => "💰 Cálculo de interés compuesto completado",
        'tipo' => 'success',
        'calculo' => $calculo
    ];
}

/**
 * Procesa la conversión de unidades
 */
function procesarConversionUnidades(array $datos): array
{
    $tipo_conversion = $datos['tipo_conversion'] ?? '';
    $valor = floatval($datos['valor'] ?? 0);
    $unidad_origen = $datos['unidad_origen'] ?? '';
    $unidad_destino = $datos['unidad_destino'] ?? '';
    
    if ($valor <= 0) {
        throw new InvalidArgumentException('El valor debe ser mayor a cero');
    }
    if (empty($tipo_conversion) || empty($unidad_origen) || empty($unidad_destino)) {
        throw new InvalidArgumentException('Debe especificar tipo de conversión y unidades');
    }
    
    $conversor = new ConvertidorUnidades();
    
    $conversion = [
        'tipo' => $tipo_conversion,
        'valor_original' => $valor,
        'unidad_origen' => $unidad_origen,
        'unidad_destino' => $unidad_destino,
    ];
    
    switch ($tipo_conversion) {
        case 'velocidad':
            $resultado = $conversor->convertirVelocidad($valor, $unidad_origen, $unidad_destino);
            break;
        case 'temperatura':
            $resultado = $conversor->convertirTemperatura($valor, $unidad_origen, $unidad_destino);
            break;
        case 'tiempo':
            $resultado = $conversor->convertirTiempo($valor, $unidad_origen, $unidad_destino);
            break;
        default:
            throw new InvalidArgumentException('Tipo de conversión no válido');
    }
    
    $conversion['valor_convertido'] = $resultado;
    $conversion['formula_explicacion'] = obtenerExplicacionConversion($tipo_conversion, $unidad_origen, $unidad_destino);
    
    return [
        'mensaje' => "🔄 Conversión de {$tipo_conversion} completada",
        'tipo' => 'success',
        'conversion' => $conversion
    ];
}

/**
 * Procesa el cálculo de salario colombiano
 */
function procesarCalculoSalario(array $datos): array
{
    $salario_basico = floatval($datos['salario_basico'] ?? 0);
    $horas_extra = intval($datos['horas_extra'] ?? 0);
    $auxilio_transporte = isset($_POST['auxilio_transporte']) ? true : false;
    $tiene_hijos = intval($datos['tiene_hijos'] ?? 0);
    $nivel_riesgo = intval($datos['nivel_riesgo'] ?? 1);
    
    if ($salario_basico <= 0) {
        throw new InvalidArgumentException('El salario básico debe ser mayor a cero');
    }
    
    $calculadora = new CalculadoraSalarioColombia();
    
    // Calcular salario neto
    $salario_neto = $calculadora->calcularSalarioNeto($salario_basico, $horas_extra, $auxilio_transporte, $tiene_hijos, $nivel_riesgo);
    
    return [
        'mensaje' => "💼 Cálculo de salario completado",
        'tipo' => 'success',
        'salario' => $salario_neto
    ];
}

/**
 * Obtiene explicación de la conversión realizada
 */
function obtenerExplicacionConversion(string $tipo, string $origen, string $destino): string
{
    $explicaciones = [
        'velocidad' => [
            'kmh_ms' => '1 km/h = 1/3.6 m/s',
            'ms_kmh' => '1 m/s = 3.6 km/h',
            'kmh_mph' => '1 km/h = 0.621371 mph',
            'mph_kmh' => '1 mph = 1.60934 km/h'
        ],
        'temperatura' => [
            'celsius_fahrenheit' => '°F = (°C × 9/5) + 32',
            'fahrenheit_celsius' => '°C = (°F - 32) × 5/9',
            'celsius_kelvin' => 'K = °C + 273.15',
            'kelvin_celsius' => '°C = K - 273.15'
        ],
        'tiempo' => [
            'segundos_minutos' => '1 minuto = 60 segundos',
            'minutos_horas' => '1 hora = 60 minutos',
            'horas_dias' => '1 día = 24 horas',
            'dias_semanas' => '1 semana = 7 días'
        ]
    ];
    
    $clave = $origen . '_' . $destino;
    return $explicaciones[$tipo][$clave] ?? 'Conversión personalizada';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🧮 Calculadoras Matemáticas - Taller PHP</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            color: #2d3748;
            font-size: 2.2em;
            margin-bottom: 10px;
        }

        .nav-link {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 20px;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 15px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .calculadora-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 25px;
            margin-bottom: 25px;
        }

        .calculadora-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .calculadora-card h2 {
            color: #2d3748;
            margin-bottom: 20px;
            font-size: 1.4em;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #4a5568;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 8px;
        }

        .checkbox-group input[type="checkbox"] {
            width: auto;
            transform: scale(1.2);
        }

        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .mensaje {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .mensaje.success {
            background: rgba(72, 187, 120, 0.1);
            color: #2f855a;
            border: 2px solid rgba(72, 187, 120, 0.3);
        }

        .mensaje.error {
            background: rgba(245, 101, 101, 0.1);
            color: #c53030;
            border: 2px solid rgba(245, 101, 101, 0.3);
        }

        .resultado-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .resultado-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .resultado-item {
            padding: 15px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }

        .resultado-item h4 {
            color: #2d3748;
            margin-bottom: 10px;
        }

        .resultado-valor {
            font-size: 1.2em;
            font-weight: bold;
            color: #667eea;
        }

        .small-text {
            font-size: 0.9em;
            color: #666;
            margin-top: 5px;
        }

        .conversion-formula {
            background: rgba(102, 126, 234, 0.05);
            padding: 10px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
            margin-top: 10px;
            border-left: 3px solid #667eea;
        }

        @media (max-width: 768px) {
            .calculadora-grid {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .header h1 {
                font-size: 1.8em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🧮 Calculadoras Matemáticas</h1>
            <p>Herramientas avanzadas para cálculos financieros, conversiones y salarios colombianos</p>
            <a href="index.html" class="nav-link">← Volver al Inicio</a>
        </div>

        <?php if ($mensaje): ?>
            <div class="mensaje <?= $tipo_mensaje ?>">
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>

        <div class="calculadora-grid">
            <!-- Calculadora 1: Interés Compuesto -->
            <div class="calculadora-card">
                <h2>💰 Calculadora de Interés Compuesto</h2>
                <form method="POST">
                    <input type="hidden" name="accion" value="calcular_interes">
                    
                    <div class="form-group">
                        <label for="capital_inicial">Capital Inicial (COP) *</label>
                        <input type="number" id="capital_inicial" name="capital_inicial" required 
                               min="100000" step="10000"
                               placeholder="1000000"
                               value="<?= htmlspecialchars($_POST['capital_inicial'] ?? '') ?>">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="tasa_interes">Tasa Anual (%) *</label>
                            <input type="number" id="tasa_interes" name="tasa_interes" required 
                                   min="0.1" max="50" step="0.1"
                                   placeholder="12.5"
                                   value="<?= htmlspecialchars($_POST['tasa_interes'] ?? '') ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="tiempo">Tiempo (años) *</label>
                            <input type="number" id="tiempo" name="tiempo" required 
                                   min="1" max="50" step="1"
                                   placeholder="5"
                                   value="<?= htmlspecialchars($_POST['tiempo'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="frecuencia">Capitalización</label>
                            <select id="frecuencia" name="frecuencia">
                                <option value="1">Anual</option>
                                <option value="2">Semestral</option>
                                <option value="4">Trimestral</option>
                                <option value="12" selected>Mensual</option>
                                <option value="365">Diaria</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="aporte_mensual">Aporte Mensual (COP)</label>
                            <input type="number" id="aporte_mensual" name="aporte_mensual" 
                                   min="0" step="10000"
                                   placeholder="100000"
                                   value="<?= htmlspecialchars($_POST['aporte_mensual'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn">📊 Calcular Interés</button>
                </form>
            </div>

            <!-- Calculadora 2: Conversión de Unidades -->
            <div class="calculadora-card">
                <h2>🔄 Conversor de Unidades</h2>
                <form method="POST">
                    <input type="hidden" name="accion" value="convertir_unidades">
                    
                    <div class="form-group">
                        <label for="tipo_conversion">Tipo de Conversión *</label>
                        <select id="tipo_conversion" name="tipo_conversion" required onchange="actualizarUnidades()">
                            <option value="">Seleccionar tipo</option>
                            <option value="velocidad" <?= ($_POST['tipo_conversion'] ?? '') === 'velocidad' ? 'selected' : '' ?>>Velocidad</option>
                            <option value="temperatura" <?= ($_POST['tipo_conversion'] ?? '') === 'temperatura' ? 'selected' : '' ?>>Temperatura</option>
                            <option value="tiempo" <?= ($_POST['tipo_conversion'] ?? '') === 'tiempo' ? 'selected' : '' ?>>Tiempo</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="valor">Valor a Convertir *</label>
                        <input type="number" id="valor" name="valor" required 
                               step="0.01"
                               placeholder="100"
                               value="<?= htmlspecialchars($_POST['valor'] ?? '') ?>">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="unidad_origen">Unidad Origen *</label>
                            <select id="unidad_origen" name="unidad_origen" required>
                                <option value="">Seleccionar</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="unidad_destino">Unidad Destino *</label>
                            <select id="unidad_destino" name="unidad_destino" required>
                                <option value="">Seleccionar</option>
                            </select>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn">🔄 Convertir</button>
                </form>
            </div>

            <!-- Calculadora 3: Salario Colombiano -->
            <div class="calculadora-card">
                <h2>💼 Calculadora de Salario Colombiano</h2>
                <form method="POST">
                    <input type="hidden" name="accion" value="calcular_salario">
                    
                    <div class="form-group">
                        <label for="salario_basico">Salario Básico (COP) *</label>
                        <input type="number" id="salario_basico" name="salario_basico" required 
                               min="1300000" step="10000"
                               placeholder="2500000"
                               value="<?= htmlspecialchars($_POST['salario_basico'] ?? '') ?>">
                        <div class="small-text">Mínimo legal vigente 2024: $1,300,000</div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="horas_extra">Horas Extra Mensuales</label>
                            <input type="number" id="horas_extra" name="horas_extra" 
                                   min="0" max="80" step="1"
                                   placeholder="10"
                                   value="<?= htmlspecialchars($_POST['horas_extra'] ?? '') ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="tiene_hijos">Número de Hijos</label>
                            <input type="number" id="tiene_hijos" name="tiene_hijos" 
                                   min="0" max="10" step="1"
                                   placeholder="2"
                                   value="<?= htmlspecialchars($_POST['tiene_hijos'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" id="auxilio_transporte" name="auxilio_transporte" 
                                       <?= isset($_POST['auxilio_transporte']) ? 'checked' : '' ?>>
                                <label for="auxilio_transporte">Recibe Auxilio de Transporte</label>
                            </div>
                            <div class="small-text">Aplica para salarios hasta 2 SMMLV</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="nivel_riesgo">Nivel de Riesgo ARL</label>
                            <select id="nivel_riesgo" name="nivel_riesgo">
                                <option value="1" <?= ($_POST['nivel_riesgo'] ?? '1') === '1' ? 'selected' : '' ?>>Clase I - 0.522%</option>
                                <option value="2" <?= ($_POST['nivel_riesgo'] ?? '') === '2' ? 'selected' : '' ?>>Clase II - 1.044%</option>
                                <option value="3" <?= ($_POST['nivel_riesgo'] ?? '') === '3' ? 'selected' : '' ?>>Clase III - 2.436%</option>
                                <option value="4" <?= ($_POST['nivel_riesgo'] ?? '') === '4' ? 'selected' : '' ?>>Clase IV - 4.350%</option>
                                <option value="5" <?= ($_POST['nivel_riesgo'] ?? '') === '5' ? 'selected' : '' ?>>Clase V - 6.960%</option>
                            </select>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn">💰 Calcular Salario Neto</button>
                </form>
            </div>
        </div>

        <!-- Resultados de Interés Compuesto -->
        <?php if ($resultado_interes): ?>
            <div class="resultado-card">
                <h2>💰 Resultados de Interés Compuesto</h2>
                <div class="resultado-grid">
                    <div class="resultado-item">
                        <h4>💵 Capital Inicial</h4>
                        <div class="resultado-valor">$<?= number_format($resultado_interes['capital_inicial'], 2) ?></div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>📈 Monto Final (Sin aportes)</h4>
                        <div class="resultado-valor">$<?= number_format($resultado_interes['monto_final_basico'], 2) ?></div>
                        <div class="small-text"><?= $resultado_interes['tiempo_anos'] ?> años al <?= $resultado_interes['tasa_interes_anual'] ?>%</div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>💸 Intereses Ganados</h4>
                        <div class="resultado-valor">$<?= number_format($resultado_interes['intereses_ganados_basico'], 2) ?></div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>⚡ Tasa Efectiva Anual</h4>
                        <div class="resultado-valor"><?= number_format($resultado_interes['tasa_efectiva_anual'], 2) ?>%</div>
                        <div class="small-text">Capitalización: <?= $resultado_interes['frecuencia_capitalizacion'] ?> veces/año</div>
                    </div>
                    
                    <?php if (isset($resultado_interes['monto_final_con_aportes'])): ?>
                        <div class="resultado-item">
                            <h4>🔄 Con Aportes Mensuales</h4>
                            <div class="resultado-valor">$<?= number_format($resultado_interes['monto_final_con_aportes'], 2) ?></div>
                            <div class="small-text">Aportes: $<?= number_format($resultado_interes['aportes_totales'], 2) ?></div>
                        </div>
                        
                        <div class="resultado-item">
                            <h4>🚀 Ventaja de Aportes</h4>
                            <div class="resultado-valor">$<?= number_format($resultado_interes['diferencia_estrategias'], 2) ?></div>
                            <div class="small-text">Diferencia vs inversión única</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Resultados de Conversión -->
        <?php if ($resultado_conversion): ?>
            <div class="resultado-card">
                <h2>🔄 Resultado de Conversión</h2>
                <div class="resultado-grid">
                    <div class="resultado-item">
                        <h4>📊 Valor Original</h4>
                        <div class="resultado-valor"><?= number_format($resultado_conversion['valor_original'], 2) ?></div>
                        <div class="small-text"><?= ucfirst($resultado_conversion['unidad_origen']) ?></div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>✅ Valor Convertido</h4>
                        <div class="resultado-valor"><?= number_format($resultado_conversion['valor_convertido'], 6) ?></div>
                        <div class="small-text"><?= ucfirst($resultado_conversion['unidad_destino']) ?></div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>📐 Fórmula Utilizada</h4>
                        <div class="conversion-formula"><?= htmlspecialchars($resultado_conversion['formula_explicacion']) ?></div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>🔍 Tipo de Conversión</h4>
                        <div class="resultado-valor"><?= ucfirst($resultado_conversion['tipo']) ?></div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Resultados de Salario -->
        <?php if ($resultado_salario): ?>
            <div class="resultado-card">
                <h2>💼 Desglose de Salario Colombiano</h2>
                <div class="resultado-grid">
                    <div class="resultado-item">
                        <h4>💰 Salario Básico</h4>
                        <div class="resultado-valor">$<?= number_format($resultado_salario['salario_basico'], 2) ?></div>
                    </div>
                    
                    <?php if ($resultado_salario['valor_horas_extra'] > 0): ?>
                        <div class="resultado-item">
                            <h4>⏰ Horas Extra</h4>
                            <div class="resultado-valor">$<?= number_format($resultado_salario['valor_horas_extra'], 2) ?></div>
                            <div class="small-text"><?= $resultado_salario['horas_extra'] ?> horas</div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($resultado_salario['auxilio_transporte'] > 0): ?>
                        <div class="resultado-item">
                            <h4>🚌 Auxilio Transporte</h4>
                            <div class="resultado-valor">$<?= number_format($resultado_salario['auxilio_transporte'], 2) ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="resultado-item">
                        <h4>💚 Total Devengado</h4>
                        <div class="resultado-valor">$<?= number_format($resultado_salario['total_devengado'], 2) ?></div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>🏥 Salud (4%)</h4>
                        <div class="resultado-valor">-$<?= number_format($resultado_salario['descuentos']['salud'], 2) ?></div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>👴 Pensión (4%)</h4>
                        <div class="resultado-valor">-$<?= number_format($resultado_salario['descuentos']['pension'], 2) ?></div>
                    </div>
                    
                    <?php if ($resultado_salario['descuentos']['retencion_fuente'] > 0): ?>
                        <div class="resultado-item">
                            <h4>📊 Retención Fuente</h4>
                            <div class="resultado-valor">-$<?= number_format($resultado_salario['descuentos']['retencion_fuente'], 2) ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="resultado-item">
                        <h4>💸 Total Descuentos</h4>
                        <div class="resultado-valor">-$<?= number_format($resultado_salario['total_descuentos'], 2) ?></div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>✅ Salario Neto</h4>
                        <div class="resultado-valor">$<?= number_format($resultado_salario['salario_neto'], 2) ?></div>
                        <div class="small-text"><?= number_format(($resultado_salario['salario_neto'] / $resultado_salario['total_devengado']) * 100, 1) ?>% del devengado</div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>🎯 Poder Adquisitivo</h4>
                        <div class="resultado-valor"><?= number_format($resultado_salario['salario_neto'] / 1300000, 1) ?> SMMLV</div>
                        <div class="small-text">Equivalencia en salarios mínimos</div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Configuración de unidades por tipo
        const unidades = {
            velocidad: {
                'kmh': 'Kilómetros por hora (km/h)',
                'ms': 'Metros por segundo (m/s)',
                'mph': 'Millas por hora (mph)'
            },
            temperatura: {
                'celsius': 'Celsius (°C)',
                'fahrenheit': 'Fahrenheit (°F)',
                'kelvin': 'Kelvin (K)'
            },
            tiempo: {
                'segundos': 'Segundos',
                'minutos': 'Minutos',
                'horas': 'Horas',
                'dias': 'Días',
                'semanas': 'Semanas'
            }
        };

        function actualizarUnidades() {
            const tipo = document.getElementById('tipo_conversion').value;
            const origenSelect = document.getElementById('unidad_origen');
            const destinoSelect = document.getElementById('unidad_destino');
            
            // Limpiar opciones
            origenSelect.innerHTML = '<option value="">Seleccionar</option>';
            destinoSelect.innerHTML = '<option value="">Seleccionar</option>';
            
            if (tipo && unidades[tipo]) {
                Object.entries(unidades[tipo]).forEach(([clave, valor]) => {
                    origenSelect.innerHTML += `<option value="${clave}">${valor}</option>`;
                    destinoSelect.innerHTML += `<option value="${clave}">${valor}</option>`;
                });
            }
        }

        // Inicializar al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            // Restaurar estado del formulario si hay datos POST
            const tipoSeleccionado = '<?= $_POST['tipo_conversion'] ?? '' ?>';
            if (tipoSeleccionado) {
                document.getElementById('tipo_conversion').value = tipoSeleccionado;
                actualizarUnidades();
                
                // Restaurar selecciones de unidades
                const origenSeleccionado = '<?= $_POST['unidad_origen'] ?? '' ?>';
                const destinoSeleccionado = '<?= $_POST['unidad_destino'] ?? '' ?>';
                
                setTimeout(() => {
                    if (origenSeleccionado) document.getElementById('unidad_origen').value = origenSeleccionado;
                    if (destinoSeleccionado) document.getElementById('unidad_destino').value = destinoSeleccionado;
                }, 100);
            }

            // Validaciones en tiempo real
            document.getElementById('salario_basico')?.addEventListener('input', function() {
                const valor = parseFloat(this.value);
                const minimo = 1300000;
                
                if (valor > 0 && valor < minimo) {
                    this.style.borderColor = '#f56565';
                    this.title = `El salario mínimo legal vigente es $${minimo.toLocaleString()}`;
                } else {
                    this.style.borderColor = '#e2e8f0';
                    this.title = '';
                }
            });
        });
    </script>
</body>
</html>
