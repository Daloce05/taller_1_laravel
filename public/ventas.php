<?php
/**
 * 🛒 EJERCICIO 6: FORMULARIOS WEB PARA GESTIÓN DE VENTAS
 * 
 * Demuestra la captura y procesamiento de datos de ventas con formularios HTML
 * y operaciones matemáticas avanzadas de financiación y análisis de rentabilidad.
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use TallerPHP\Ventas\Venta;
use TallerPHP\Ventas\AnalizadorVentas;

// Variables para manejo de estado
$mensaje = '';
$tipo_mensaje = '';
$resultado_venta = null;
$resultado_financiacion = null;
$resultado_rentabilidad = null;
$resultado_internacional = null;

// Procesar formularios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['accion'])) {
            switch ($_POST['accion']) {
                case 'crear_venta':
                    $resultado = procesarCreacionVenta($_POST);
                    $mensaje = $resultado['mensaje'];
                    $tipo_mensaje = $resultado['tipo'];
                    $resultado_venta = $resultado['venta'];
                    break;
                    
                case 'calcular_financiacion':
                    $resultado = procesarCalculoFinanciacion($_POST);
                    $mensaje = $resultado['mensaje'];
                    $tipo_mensaje = $resultado['tipo'];
                    $resultado_financiacion = $resultado['financiacion'];
                    break;
                    
                case 'analizar_rentabilidad':
                    $resultado = procesarAnalisisRentabilidad($_POST);
                    $mensaje = $resultado['mensaje'];
                    $tipo_mensaje = $resultado['tipo'];
                    $resultado_rentabilidad = $resultado['rentabilidad'];
                    break;
                    
                case 'conversion_internacional':
                    $resultado = procesarConversionInternacional($_POST);
                    $mensaje = $resultado['mensaje'];
                    $tipo_mensaje = $resultado['tipo'];
                    $resultado_internacional = $resultado['internacional'];
                    break;
            }
        }
    } catch (Exception $e) {
        $mensaje = "Error: " . $e->getMessage();
        $tipo_mensaje = 'error';
    }
}

/**
 * Procesa la creación de una nueva venta
 */
function procesarCreacionVenta(array $datos): array
{
    $cliente = trim($datos['cliente'] ?? '');
    $producto = trim($datos['producto'] ?? '');
    $cantidad = intval($datos['cantidad'] ?? 0);
    $precio_unitario = floatval($datos['precio_unitario'] ?? 0);
    $fecha = $datos['fecha'] ?? date('Y-m-d');
    
    // Validaciones
    if (empty($cliente)) {
        throw new InvalidArgumentException('El cliente es obligatorio');
    }
    if (empty($producto)) {
        throw new InvalidArgumentException('El producto es obligatorio');
    }
    if ($cantidad <= 0) {
        throw new InvalidArgumentException('La cantidad debe ser mayor a cero');
    }
    if ($precio_unitario <= 0) {
        throw new InvalidArgumentException('El precio unitario debe ser mayor a cero');
    }
    
    // Crear venta
    $venta = new Venta(
        rand(1000, 9999), // ID temporal
        $cliente,
        $producto,
        $cantidad,
        $precio_unitario,
        $fecha
    );
    
    return [
        'mensaje' => "✅ Venta creada: {$cantidad} x {$producto} para {$cliente} - Total: $" . number_format($venta->getMontoTotal(), 2),
        'tipo' => 'success',
        'venta' => $venta
    ];
}

/**
 * Procesa el cálculo de financiación
 */
function procesarCalculoFinanciacion(array $datos): array
{
    $cliente = trim($datos['cliente_fin'] ?? '');
    $producto = trim($datos['producto_fin'] ?? '');
    $cantidad = intval($datos['cantidad_fin'] ?? 0);
    $precio_unitario = floatval($datos['precio_unitario_fin'] ?? 0);
    $tasa_interes = floatval($datos['tasa_interes'] ?? 18) / 100;
    $numero_cuotas = intval($datos['numero_cuotas'] ?? 12);
    $cuota_inicial = floatval($datos['cuota_inicial'] ?? 0);
    
    if (empty($cliente) || empty($producto) || $cantidad <= 0 || $precio_unitario <= 0) {
        throw new InvalidArgumentException('Todos los campos de la venta son obligatorios');
    }
    
    $venta = new Venta(
        rand(1000, 9999),
        $cliente,
        $producto,
        $cantidad,
        $precio_unitario,
        date('Y-m-d')
    );
    
    $financiacion = $venta->calcularFinanciacion($tasa_interes, $numero_cuotas, $cuota_inicial);
    
    return [
        'mensaje' => "💳 Financiación calculada para {$cliente}",
        'tipo' => 'success',
        'financiacion' => $financiacion
    ];
}

/**
 * Procesa el análisis de rentabilidad
 */
function procesarAnalisisRentabilidad(array $datos): array
{
    $cliente = trim($datos['cliente_rent'] ?? '');
    $producto = trim($datos['producto_rent'] ?? '');
    $cantidad = intval($datos['cantidad_rent'] ?? 0);
    $precio_unitario = floatval($datos['precio_unitario_rent'] ?? 0);
    $costo_producto = floatval($datos['costo_producto'] ?? 0);
    $gastos_venta = floatval($datos['gastos_venta'] ?? 0);
    $impuestos = floatval($datos['impuestos'] ?? 19) / 100;
    
    if (empty($cliente) || empty($producto) || $cantidad <= 0 || $precio_unitario <= 0) {
        throw new InvalidArgumentException('Todos los campos de la venta son obligatorios');
    }
    if ($costo_producto < 0) {
        throw new InvalidArgumentException('El costo del producto no puede ser negativo');
    }
    
    $venta = new Venta(
        rand(1000, 9999),
        $cliente,
        $producto,
        $cantidad,
        $precio_unitario,
        date('Y-m-d')
    );
    
    $rentabilidad = $venta->calcularAnalisisRentabilidad($costo_producto, $gastos_venta, $impuestos);
    
    return [
        'mensaje' => "📈 Análisis de rentabilidad completado",
        'tipo' => 'success',
        'rentabilidad' => $rentabilidad
    ];
}

/**
 * Procesa la conversión internacional
 */
function procesarConversionInternacional(array $datos): array
{
    $cliente = trim($datos['cliente_int'] ?? '');
    $producto = trim($datos['producto_int'] ?? '');
    $cantidad = intval($datos['cantidad_int'] ?? 0);
    $precio_unitario = floatval($datos['precio_unitario_int'] ?? 0);
    $peso_unitario = floatval($datos['peso_unitario'] ?? 1);
    $tipo_cambio = floatval($datos['tipo_cambio'] ?? 4000);
    $moneda_destino = trim($datos['moneda_destino'] ?? 'USD');
    
    if (empty($cliente) || empty($producto) || $cantidad <= 0 || $precio_unitario <= 0) {
        throw new InvalidArgumentException('Todos los campos de la venta son obligatorios');
    }
    if ($peso_unitario <= 0) {
        throw new InvalidArgumentException('El peso unitario debe ser mayor a cero');
    }
    if ($tipo_cambio <= 0) {
        throw new InvalidArgumentException('El tipo de cambio debe ser mayor a cero');
    }
    
    $venta = new Venta(
        rand(1000, 9999),
        $cliente,
        $producto,
        $cantidad,
        $precio_unitario,
        date('Y-m-d')
    );
    
    $internacional = $venta->convertirVentaInternacional('kilogramos', $peso_unitario, $tipo_cambio, $moneda_destino);
    
    return [
        'mensaje' => "🌍 Conversión internacional calculada",
        'tipo' => 'success',
        'internacional' => $internacional
    ];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🛒 Gestión de Ventas - Taller PHP</title>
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

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 25px;
            margin-bottom: 25px;
        }

        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .form-card h2 {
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

        @media (max-width: 768px) {
            .form-grid {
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
            <h1>🛒 Gestión de Ventas</h1>
            <p>Formularios para procesar ventas con cálculos financieros y análisis de rentabilidad</p>
            <a href="index.html" class="nav-link">← Volver al Inicio</a>
        </div>

        <?php if ($mensaje): ?>
            <div class="mensaje <?= $tipo_mensaje ?>">
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>

        <div class="form-grid">
            <!-- Formulario 1: Crear Venta -->
            <div class="form-card">
                <h2>🆕 Registrar Nueva Venta</h2>
                <form method="POST">
                    <input type="hidden" name="accion" value="crear_venta">
                    
                    <div class="form-group">
                        <label for="cliente">Cliente *</label>
                        <input type="text" id="cliente" name="cliente" required 
                               placeholder="Nombre del cliente"
                               value="<?= htmlspecialchars($_POST['cliente'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="producto">Producto *</label>
                        <input type="text" id="producto" name="producto" required 
                               placeholder="Nombre del producto"
                               value="<?= htmlspecialchars($_POST['producto'] ?? '') ?>">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="cantidad">Cantidad *</label>
                            <input type="number" id="cantidad" name="cantidad" required 
                                   min="1" step="1"
                                   placeholder="1"
                                   value="<?= htmlspecialchars($_POST['cantidad'] ?? '') ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="precio_unitario">Precio Unitario (COP) *</label>
                            <input type="number" id="precio_unitario" name="precio_unitario" required 
                                   min="100" step="100"
                                   placeholder="50000"
                                   value="<?= htmlspecialchars($_POST['precio_unitario'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="fecha">Fecha</label>
                        <input type="date" id="fecha" name="fecha" 
                               value="<?= $_POST['fecha'] ?? date('Y-m-d') ?>">
                    </div>
                    
                    <button type="submit" class="btn">💾 Registrar Venta</button>
                </form>
            </div>

            <!-- Formulario 2: Cálculo de Financiación -->
            <div class="form-card">
                <h2>💳 Calcular Financiación</h2>
                <form method="POST">
                    <input type="hidden" name="accion" value="calcular_financiacion">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="cliente_fin">Cliente *</label>
                            <input type="text" id="cliente_fin" name="cliente_fin" required 
                                   placeholder="Nombre del cliente">
                        </div>
                        
                        <div class="form-group">
                            <label for="producto_fin">Producto *</label>
                            <input type="text" id="producto_fin" name="producto_fin" required 
                                   placeholder="Nombre del producto">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="cantidad_fin">Cantidad *</label>
                            <input type="number" id="cantidad_fin" name="cantidad_fin" required 
                                   min="1" step="1" placeholder="1">
                        </div>
                        
                        <div class="form-group">
                            <label for="precio_unitario_fin">Precio Unitario *</label>
                            <input type="number" id="precio_unitario_fin" name="precio_unitario_fin" required 
                                   min="100" step="100" placeholder="100000">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="tasa_interes">Tasa Interés Anual (%)</label>
                            <input type="number" id="tasa_interes" name="tasa_interes" 
                                   min="5" max="50" step="0.5" value="18" placeholder="18">
                        </div>
                        
                        <div class="form-group">
                            <label for="numero_cuotas">Número de Cuotas</label>
                            <select id="numero_cuotas" name="numero_cuotas">
                                <option value="6">6 meses</option>
                                <option value="12" selected>12 meses</option>
                                <option value="18">18 meses</option>
                                <option value="24">24 meses</option>
                                <option value="36">36 meses</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="cuota_inicial">Cuota Inicial (COP)</label>
                        <input type="number" id="cuota_inicial" name="cuota_inicial" 
                               min="0" step="1000" placeholder="0">
                    </div>
                    
                    <button type="submit" class="btn">🧮 Calcular Financiación</button>
                </form>
            </div>

            <!-- Formulario 3: Análisis de Rentabilidad -->
            <div class="form-card">
                <h2>📈 Análisis de Rentabilidad</h2>
                <form method="POST">
                    <input type="hidden" name="accion" value="analizar_rentabilidad">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="cliente_rent">Cliente *</label>
                            <input type="text" id="cliente_rent" name="cliente_rent" required 
                                   placeholder="Nombre del cliente">
                        </div>
                        
                        <div class="form-group">
                            <label for="producto_rent">Producto *</label>
                            <input type="text" id="producto_rent" name="producto_rent" required 
                                   placeholder="Nombre del producto">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="cantidad_rent">Cantidad *</label>
                            <input type="number" id="cantidad_rent" name="cantidad_rent" required 
                                   min="1" step="1" placeholder="1">
                        </div>
                        
                        <div class="form-group">
                            <label for="precio_unitario_rent">Precio Venta *</label>
                            <input type="number" id="precio_unitario_rent" name="precio_unitario_rent" required 
                                   min="100" step="100" placeholder="150000">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="costo_producto">Costo del Producto *</label>
                            <input type="number" id="costo_producto" name="costo_producto" required 
                                   min="0" step="100" placeholder="80000">
                        </div>
                        
                        <div class="form-group">
                            <label for="gastos_venta">Gastos de Venta</label>
                            <input type="number" id="gastos_venta" name="gastos_venta" 
                                   min="0" step="100" placeholder="5000">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="impuestos">Impuestos (%)</label>
                        <input type="number" id="impuestos" name="impuestos" 
                               min="0" max="50" step="1" value="19" placeholder="19">
                    </div>
                    
                    <button type="submit" class="btn">📊 Analizar Rentabilidad</button>
                </form>
            </div>

            <!-- Formulario 4: Conversión Internacional -->
            <div class="form-card">
                <h2>🌍 Conversión Internacional</h2>
                <form method="POST">
                    <input type="hidden" name="accion" value="conversion_internacional">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="cliente_int">Cliente *</label>
                            <input type="text" id="cliente_int" name="cliente_int" required 
                                   placeholder="Cliente internacional">
                        </div>
                        
                        <div class="form-group">
                            <label for="producto_int">Producto *</label>
                            <input type="text" id="producto_int" name="producto_int" required 
                                   placeholder="Producto para exportar">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="cantidad_int">Cantidad *</label>
                            <input type="number" id="cantidad_int" name="cantidad_int" required 
                                   min="1" step="1" placeholder="1">
                        </div>
                        
                        <div class="form-group">
                            <label for="precio_unitario_int">Precio COP *</label>
                            <input type="number" id="precio_unitario_int" name="precio_unitario_int" required 
                                   min="100" step="100" placeholder="200000">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="peso_unitario">Peso Unitario (kg) *</label>
                            <input type="number" id="peso_unitario" name="peso_unitario" required 
                                   min="0.1" step="0.1" value="1.0" placeholder="1.0">
                        </div>
                        
                        <div class="form-group">
                            <label for="tipo_cambio">Tipo de Cambio (COP/USD)</label>
                            <input type="number" id="tipo_cambio" name="tipo_cambio" 
                                   min="1000" step="10" value="4000" placeholder="4000">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="moneda_destino">Moneda Destino</label>
                        <select id="moneda_destino" name="moneda_destino">
                            <option value="USD" selected>Dólar Americano (USD)</option>
                            <option value="EUR">Euro (EUR)</option>
                            <option value="GBP">Libra Esterlina (GBP)</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn">🌐 Convertir a Internacional</button>
                </form>
            </div>
        </div>

        <!-- Resultados de Financiación -->
        <?php if ($resultado_financiacion): ?>
            <div class="resultado-card">
                <h2>💳 Resultados de Financiación</h2>
                <div class="resultado-grid">
                    <div class="resultado-item">
                        <h4>💰 Monto Total</h4>
                        <div class="resultado-valor">$<?= number_format($resultado_financiacion['monto_original'], 2) ?></div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>💵 Cuota Mensual</h4>
                        <div class="resultado-valor">$<?= number_format($resultado_financiacion['cuota_mensual'], 2) ?></div>
                        <div class="small-text"><?= $resultado_financiacion['numero_cuotas'] ?> cuotas</div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>📈 Total a Pagar</h4>
                        <div class="resultado-valor">$<?= number_format($resultado_financiacion['total_a_pagar'], 2) ?></div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>💸 Intereses Totales</h4>
                        <div class="resultado-valor">$<?= number_format($resultado_financiacion['intereses_totales'], 2) ?></div>
                        <div class="small-text"><?= number_format($resultado_financiacion['porcentaje_recargo'], 1) ?>% del monto original</div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Resultados de Rentabilidad -->
        <?php if ($resultado_rentabilidad): ?>
            <div class="resultado-card">
                <h2>📈 Análisis de Rentabilidad</h2>
                <div class="resultado-grid">
                    <div class="resultado-item">
                        <h4>💰 Precio de Venta</h4>
                        <div class="resultado-valor">$<?= number_format($resultado_rentabilidad['precio_venta_total'], 2) ?></div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>💸 Costo Total</h4>
                        <div class="resultado-valor">$<?= number_format($resultado_rentabilidad['costo_total'], 2) ?></div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>💚 Utilidad Neta</h4>
                        <div class="resultado-valor">$<?= number_format($resultado_rentabilidad['utilidad_neta'], 2) ?></div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>📊 Margen Neto</h4>
                        <div class="resultado-valor"><?= number_format($resultado_rentabilidad['margen_neto_porcentaje'], 1) ?>%</div>
                        <div class="small-text"><?= $resultado_rentabilidad['clasificacion_rentabilidad'] ?></div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>🎯 ROI</h4>
                        <div class="resultado-valor"><?= number_format($resultado_rentabilidad['roi_porcentaje'], 1) ?>%</div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>⚖️ Punto Equilibrio</h4>
                        <div class="resultado-valor"><?= number_format($resultado_rentabilidad['punto_equilibrio_unidades'], 1) ?> unidades</div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Resultados Internacionales -->
        <?php if ($resultado_internacional): ?>
            <div class="resultado-card">
                <h2>🌍 Conversión Internacional</h2>
                <div class="resultado-grid">
                    <div class="resultado-item">
                        <h4>💰 Precio Original (COP)</h4>
                        <div class="resultado-valor">$<?= number_format($resultado_internacional['venta_original']['total_cop'], 2) ?></div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>💵 Precio USD</h4>
                        <div class="resultado-valor">$<?= number_format($resultado_internacional['conversion_internacional']['total_usd'], 2) ?></div>
                        <div class="small-text">TC: <?= number_format($resultado_internacional['conversion_internacional']['tipo_cambio']) ?></div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>⚖️ Peso Total</h4>
                        <div class="resultado-valor"><?= number_format($resultado_internacional['analisis_peso']['peso_total'], 1) ?> kg</div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>🚚 Costo Envío</h4>
                        <div class="resultado-valor">$<?= number_format($resultado_internacional['costos_logisticos']['costo_envio_total_usd'], 2) ?></div>
                        <div class="small-text">USD</div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>💼 Total con Envío (USD)</h4>
                        <div class="resultado-valor">$<?= number_format($resultado_internacional['total_con_envio']['usd'], 2) ?></div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>💼 Total con Envío (COP)</h4>
                        <div class="resultado-valor">$<?= number_format($resultado_internacional['total_con_envio']['cop'], 2) ?></div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Validación y cálculos en tiempo real
        document.addEventListener('DOMContentLoaded', function() {
            // Calcular total automáticamente
            function calcularTotal(cantidadId, precioId, containerId) {
                const cantidad = document.getElementById(cantidadId);
                const precio = document.getElementById(precioId);
                
                if (cantidad && precio) {
                    [cantidad, precio].forEach(input => {
                        input.addEventListener('input', function() {
                            const cant = parseFloat(cantidad.value) || 0;
                            const prec = parseFloat(precio.value) || 0;
                            const total = cant * prec;
                            
                            // Mostrar total si hay un contenedor
                            let totalDisplay = document.querySelector(`#${containerId} .total-display`);
                            if (!totalDisplay && total > 0) {
                                totalDisplay = document.createElement('div');
                                totalDisplay.className = 'total-display';
                                totalDisplay.style.cssText = 'margin-top: 10px; padding: 10px; background: rgba(102, 126, 234, 0.1); border-radius: 5px; font-weight: bold; color: #667eea;';
                                document.getElementById(containerId).appendChild(totalDisplay);
                            }
                            
                            if (totalDisplay) {
                                if (total > 0) {
                                    totalDisplay.textContent = `Total: $${total.toLocaleString('es-CO', {minimumFractionDigits: 2})}`;
                                    totalDisplay.style.display = 'block';
                                } else {
                                    totalDisplay.style.display = 'none';
                                }
                            }
                        });
                    });
                }
            }

            // Aplicar cálculo automático a todos los formularios
            const formularios = [
                {cantidad: 'cantidad', precio: 'precio_unitario', container: 'crear_venta'},
                {cantidad: 'cantidad_fin', precio: 'precio_unitario_fin', container: 'calcular_financiacion'},
                {cantidad: 'cantidad_rent', precio: 'precio_unitario_rent', container: 'analizar_rentabilidad'},
                {cantidad: 'cantidad_int', precio: 'precio_unitario_int', container: 'conversion_internacional'}
            ];

            formularios.forEach(form => {
                calcularTotal(form.cantidad, form.precio, form.container);
            });
        });
    </script>
</body>
</html>
