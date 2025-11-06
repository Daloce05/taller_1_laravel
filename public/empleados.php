<?php
/**
 * 📋 EJERCICIO 6: FORMULARIOS WEB PARA GESTIÓN DE EMPLEADOS
 * 
 * Este archivo demuestra cómo capturar datos del usuario mediante formularios HTML
 * y procesarlos con PHP para crear objetos basados en las clases implementadas.
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use TallerPHP\Empleados\Empleado;
use TallerPHP\Empleados\Departamento;
use TallerPHP\Empleados\EmpresaAnalyzer;

// Variables para manejo de estado
$mensaje = '';
$tipo_mensaje = '';
$empleados = [];
$mostrar_resultados = false;
$resultado_calculo = null;

// Procesar formularios cuando se envían
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['accion'])) {
            switch ($_POST['accion']) {
                case 'crear_empleado':
                    $resultado = procesarCreacionEmpleado($_POST);
                    $mensaje = $resultado['mensaje'];
                    $tipo_mensaje = $resultado['tipo'];
                    break;
                    
                case 'calcular_salario':
                    $resultado = procesarCalculoSalario($_POST);
                    $resultado_calculo = $resultado['datos'];
                    $mensaje = $resultado['mensaje'];
                    $tipo_mensaje = $resultado['tipo'];
                    break;
                    
                case 'analizar_empresa':
                    $resultado = procesarAnalisisEmpresa($_POST);
                    $empleados = $resultado['empleados'];
                    $mostrar_resultados = true;
                    $mensaje = $resultado['mensaje'];
                    $tipo_mensaje = $resultado['tipo'];
                    break;
            }
        }
    } catch (Exception $e) {
        $mensaje = "Error: " . $e->getMessage();
        $tipo_mensaje = 'error';
    }
}

/**
 * Procesa la creación de un nuevo empleado
 */
function procesarCreacionEmpleado(array $datos): array
{
    $nombre = trim($datos['nombre'] ?? '');
    $salario = floatval($datos['salario'] ?? 0);
    $departamento = trim($datos['departamento'] ?? '');
    
    // Validaciones
    if (empty($nombre)) {
        throw new InvalidArgumentException('El nombre es obligatorio');
    }
    if ($salario <= 0) {
        throw new InvalidArgumentException('El salario debe ser mayor a cero');
    }
    if (empty($departamento)) {
        throw new InvalidArgumentException('El departamento es obligatorio');
    }
    
    // Crear empleado
    $empleado = new Empleado($nombre, $salario, $departamento);
    
    // Guardar en sesión para futuras operaciones
    if (!isset($_SESSION['empleados'])) {
        session_start();
        $_SESSION['empleados'] = [];
    }
    $_SESSION['empleados'][] = [
        'nombre' => $nombre,
        'salario' => $salario,
        'departamento' => $departamento,
        'fecha_creacion' => date('Y-m-d H:i:s')
    ];
    
    return [
        'mensaje' => "✅ Empleado '{$nombre}' creado exitosamente con salario $" . number_format($salario, 2),
        'tipo' => 'success'
    ];
}

/**
 * Procesa el cálculo de salario neto colombiano
 */
function procesarCalculoSalario(array $datos): array
{
    $nombre = trim($datos['nombre_calculo'] ?? '');
    $salario = floatval($datos['salario_calculo'] ?? 0);
    $departamento = trim($datos['departamento_calculo'] ?? '');
    $auxilio_transporte = isset($datos['auxilio_transporte']);
    $horas_extras = floatval($datos['horas_extras'] ?? 0);
    $comisiones = floatval($datos['comisiones'] ?? 0);
    $bonificaciones = floatval($datos['bonificaciones'] ?? 0);
    
    if (empty($nombre) || $salario <= 0) {
        throw new InvalidArgumentException('Nombre y salario son obligatorios');
    }
    
    $empleado = new Empleado($nombre, $salario, $departamento);
    
    // Realizar cálculos matemáticos avanzados
    $salario_neto = $empleado->calcularSalarioNetoColombia($auxilio_transporte, $horas_extras, $comisiones, $bonificaciones);
    $proyeccion_ahorros = $empleado->calcularProyeccionAhorros(15, 0.08, 5); // 15% ahorro, 8% anual, 5 años
    $capacidad_credito = $empleado->calcularCapacidadCredito(0.15, 10, 30); // 15% anual, 10 años, 30% ingreso
    
    return [
        'mensaje' => "💰 Cálculos completados para {$nombre}",
        'tipo' => 'success',
        'datos' => [
            'empleado' => $empleado,
            'salario_neto' => $salario_neto,
            'proyeccion_ahorros' => $proyeccion_ahorros,
            'capacidad_credito' => $capacidad_credito
        ]
    ];
}

/**
 * Procesa el análisis de empresa con múltiples empleados
 */
function procesarAnalisisEmpresa(array $datos): array
{
    $empleados_data = [];
    $departamentos = [];
    
    // Crear empleados de ejemplo para demostración
    $empleados_ejemplo = [
        ['Juan Pérez', 4500000, 'IT'],
        ['María García', 3800000, 'Ventas'],
        ['Carlos López', 5200000, 'Gerencia'],
        ['Ana Rodríguez', 3200000, 'Contabilidad'],
        ['Luis Martín', 4100000, 'IT'],
        ['Sofia Chen', 4800000, 'Marketing']
    ];
    
    foreach ($empleados_ejemplo as $emp_data) {
        $empleado = new Empleado($emp_data[0], $emp_data[1], $emp_data[2]);
        $empleados_data[] = $empleado;
        
        // Agrupar por departamentos
        if (!isset($departamentos[$emp_data[2]])) {
            $departamentos[$emp_data[2]] = new Departamento($emp_data[2]);
        }
        $departamentos[$emp_data[2]]->agregarEmpleado($empleado);
    }
    
    return [
        'mensaje' => "📊 Análisis completado para " . count($empleados_data) . " empleados en " . count($departamentos) . " departamentos",
        'tipo' => 'success',
        'empleados' => $empleados_data,
        'departamentos' => $departamentos
    ];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>👥 Gestión de Empleados - Taller PHP</title>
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
            max-width: 1200px;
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
        }

        .checkbox-group input[type="checkbox"] {
            width: auto;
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
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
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

        @media (max-width: 768px) {
            .form-grid {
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
            <h1>👥 Gestión de Empleados</h1>
            <p>Formularios web para capturar y procesar datos de empleados con operaciones matemáticas avanzadas</p>
            <a href="index.html" class="nav-link">← Volver al Inicio</a>
        </div>

        <?php if ($mensaje): ?>
            <div class="mensaje <?= $tipo_mensaje ?>">
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>

        <div class="form-grid">
            <!-- Formulario 1: Crear Empleado -->
            <div class="form-card">
                <h2>🆕 Crear Nuevo Empleado</h2>
                <form method="POST">
                    <input type="hidden" name="accion" value="crear_empleado">
                    
                    <div class="form-group">
                        <label for="nombre">Nombre Completo *</label>
                        <input type="text" id="nombre" name="nombre" required 
                               placeholder="Ej: Juan Pérez García"
                               value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="salario">Salario Mensual (COP) *</label>
                        <input type="number" id="salario" name="salario" required 
                               min="1300000" step="10000"
                               placeholder="Ej: 4500000"
                               value="<?= htmlspecialchars($_POST['salario'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="departamento">Departamento *</label>
                        <select id="departamento" name="departamento" required>
                            <option value="">Seleccionar departamento</option>
                            <option value="IT" <?= ($_POST['departamento'] ?? '') === 'IT' ? 'selected' : '' ?>>IT / Sistemas</option>
                            <option value="Ventas" <?= ($_POST['departamento'] ?? '') === 'Ventas' ? 'selected' : '' ?>>Ventas</option>
                            <option value="Marketing" <?= ($_POST['departamento'] ?? '') === 'Marketing' ? 'selected' : '' ?>>Marketing</option>
                            <option value="Contabilidad" <?= ($_POST['departamento'] ?? '') === 'Contabilidad' ? 'selected' : '' ?>>Contabilidad</option>
                            <option value="Recursos Humanos" <?= ($_POST['departamento'] ?? '') === 'Recursos Humanos' ? 'selected' : '' ?>>Recursos Humanos</option>
                            <option value="Gerencia" <?= ($_POST['departamento'] ?? '') === 'Gerencia' ? 'selected' : '' ?>>Gerencia</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn">💾 Crear Empleado</button>
                </form>
            </div>

            <!-- Formulario 2: Cálculo de Salario Neto -->
            <div class="form-card">
                <h2>💰 Calcular Salario Neto Colombiano</h2>
                <form method="POST">
                    <input type="hidden" name="accion" value="calcular_salario">
                    
                    <div class="form-group">
                        <label for="nombre_calculo">Nombre del Empleado *</label>
                        <input type="text" id="nombre_calculo" name="nombre_calculo" required 
                               placeholder="Nombre para el cálculo"
                               value="<?= htmlspecialchars($_POST['nombre_calculo'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="salario_calculo">Salario Básico (COP) *</label>
                        <input type="number" id="salario_calculo" name="salario_calculo" required 
                               min="1300000" step="10000"
                               placeholder="Ej: 3500000"
                               value="<?= htmlspecialchars($_POST['salario_calculo'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="departamento_calculo">Departamento</label>
                        <input type="text" id="departamento_calculo" name="departamento_calculo" 
                               placeholder="Ej: Finanzas"
                               value="<?= htmlspecialchars($_POST['departamento_calculo'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <div class="checkbox-group">
                            <input type="checkbox" id="auxilio_transporte" name="auxilio_transporte" 
                                   <?= isset($_POST['auxilio_transporte']) ? 'checked' : '' ?>>
                            <label for="auxilio_transporte">Recibe Auxilio de Transporte</label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="horas_extras">Horas Extras (mes)</label>
                        <input type="number" id="horas_extras" name="horas_extras" 
                               min="0" max="120" step="0.5"
                               placeholder="Ej: 10"
                               value="<?= htmlspecialchars($_POST['horas_extras'] ?? '0') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="comisiones">Comisiones (COP)</label>
                        <input type="number" id="comisiones" name="comisiones" 
                               min="0" step="1000"
                               placeholder="Ej: 200000"
                               value="<?= htmlspecialchars($_POST['comisiones'] ?? '0') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="bonificaciones">Bonificaciones (COP)</label>
                        <input type="number" id="bonificaciones" name="bonificaciones" 
                               min="0" step="1000"
                               placeholder="Ej: 150000"
                               value="<?= htmlspecialchars($_POST['bonificaciones'] ?? '0') ?>">
                    </div>
                    
                    <button type="submit" class="btn">🧮 Calcular Salario Neto</button>
                </form>
            </div>

            <!-- Formulario 3: Análisis de Empresa -->
            <div class="form-card">
                <h2>📊 Análisis de Empresa</h2>
                <p style="color: #4a5568; margin-bottom: 20px;">
                    Genera un análisis completo con empleados de ejemplo para demostrar 
                    las capacidades del sistema.
                </p>
                <form method="POST">
                    <input type="hidden" name="accion" value="analizar_empresa">
                    <button type="submit" class="btn">📈 Generar Análisis</button>
                </form>
            </div>
        </div>

        <!-- Mostrar resultados de cálculos -->
        <?php if ($resultado_calculo): ?>
            <div class="resultado-card">
                <h2>💰 Resultados del Cálculo de Salario</h2>
                <div class="resultado-grid">
                    <div class="resultado-item">
                        <h4>💵 Salario Neto</h4>
                        <div class="resultado-valor">
                            $<?= number_format($resultado_calculo['salario_neto']['salario_neto'], 2) ?>
                        </div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>📈 Total Devengado</h4>
                        <div class="resultado-valor">
                            $<?= number_format($resultado_calculo['salario_neto']['total_devengado'], 2) ?>
                        </div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>📉 Total Deducciones</h4>
                        <div class="resultado-valor">
                            $<?= number_format($resultado_calculo['salario_neto']['total_deducido'], 2) ?>
                        </div>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>💎 Proyección Ahorro (5 años)</h4>
                        <div class="resultado-valor">
                            $<?= number_format($resultado_calculo['proyeccion_ahorros']['valor_futuro_total'], 2) ?>
                        </div>
                        <small>Con 15% de ahorro mensual al 8% anual</small>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>🏦 Capacidad de Crédito</h4>
                        <div class="resultado-valor">
                            $<?= number_format($resultado_calculo['capacidad_credito']['monto_maximo_credito'], 2) ?>
                        </div>
                        <small><?= $resultado_calculo['capacidad_credito']['capacidad_endeudamiento'] ?></small>
                    </div>
                    
                    <div class="resultado-item">
                        <h4>🎯 Rendimiento Ahorros</h4>
                        <div class="resultado-valor">
                            <?= number_format($resultado_calculo['proyeccion_ahorros']['rendimiento_total_porcentaje'], 1) ?>%
                        </div>
                        <small>Ganancia total en 5 años</small>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Mostrar resultados de análisis -->
        <?php if ($mostrar_resultados && !empty($empleados)): ?>
            <div class="resultado-card">
                <h2>📊 Análisis de Empresa</h2>
                <div class="resultado-grid">
                    <?php foreach ($empleados as $empleado): ?>
                        <div class="resultado-item">
                            <h4>👤 <?= htmlspecialchars($empleado->getNombre()) ?></h4>
                            <div class="resultado-valor">$<?= number_format($empleado->getSalario(), 2) ?></div>
                            <small><?= htmlspecialchars($empleado->getDepartamento()) ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Validación en tiempo real
        document.addEventListener('DOMContentLoaded', function() {
            const salarioInputs = document.querySelectorAll('input[type="number"][name*="salario"]');
            
            salarioInputs.forEach(input => {
                input.addEventListener('input', function() {
                    const valor = parseFloat(this.value);
                    const minimo = 1300000; // SMMLV 2024
                    
                    if (valor < minimo && valor > 0) {
                        this.style.borderColor = '#f56565';
                        this.style.backgroundColor = 'rgba(245, 101, 101, 0.1)';
                    } else {
                        this.style.borderColor = '#e2e8f0';
                        this.style.backgroundColor = 'white';
                    }
                });
            });
            
            // Formateo automático de números
            const numberInputs = document.querySelectorAll('input[type="number"]');
            numberInputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.value) {
                        const valor = parseFloat(this.value);
                        if (!isNaN(valor)) {
                            this.value = Math.round(valor);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>
