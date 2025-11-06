<?php
/**
 * 📊 EJERCICIO 6: DASHBOARD ANALÍTICO CON REPORTES
 * 
 * Panel de control que integra todas las funcionalidades implementadas
 * con análisis avanzados y visualización de datos empresariales.
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use TallerPHP\Empleados\Empleado;
use TallerPHP\Empleados\Departamento;
use TallerPHP\Ventas\Venta;
use TallerPHP\Ventas\AnalizadorVentas;
use TallerPHP\Matematicas\CalculadoraFinanciera;
use TallerPHP\Matematicas\ConvertidorUnidades;
use TallerPHP\Matematicas\CalculadoraSalarioColombia;

// Simular datos de ejemplo para el dashboard
$empleados_ejemplo = generarEmpleadosEjemplo();
$ventas_ejemplo = generarVentasEjemplo();
$analisis_empresa = generarAnalisisEmpresa($empleados_ejemplo, $ventas_ejemplo);

/**
 * Genera empleados de ejemplo para el dashboard
 */
function generarEmpleadosEjemplo(): array
{
    $departamentos = [
        new Departamento("Desarrollo", "Sede Principal"),
        new Departamento("Ventas", "Sede Principal"),
        new Departamento("Marketing", "Sede Norte"),
        new Departamento("Administración", "Sede Principal")
    ];
    
    $empleados = [
        new Empleado(1, "Ana García", "Desarrolladora Senior", 4500000, $departamentos[0]),
        new Empleado(2, "Carlos López", "Gerente Ventas", 5200000, $departamentos[1]),
        new Empleado(3, "María Rodríguez", "Especialista Marketing", 3800000, $departamentos[2]),
        new Empleado(4, "Juan Martínez", "Contador", 3500000, $departamentos[3]),
        new Empleado(5, "Laura Hernández", "Desarrolladora Junior", 2800000, $departamentos[0]),
        new Empleado(6, "Pedro Sánchez", "Ejecutivo Ventas", 2500000, $departamentos[1]),
        new Empleado(7, "Carmen Díaz", "Asistente Admin", 1800000, $departamentos[3]),
        new Empleado(8, "Roberto Silva", "Analista Marketing", 3200000, $departamentos[2])
    ];
    
    return $empleados;
}

/**
 * Genera ventas de ejemplo para el dashboard
 */
function generarVentasEjemplo(): array
{
    $productos = [
        ['Software ERP', 2500000],
        ['Licencia Anual', 1200000],
        ['Consultoría', 800000],
        ['Soporte Técnico', 500000],
        ['Capacitación', 300000]
    ];
    
    $clientes = [
        'Empresa A S.A.S', 'Corporación B', 'Industrias C Ltda', 
        'Servicios D', 'Tecnología E', 'Comercial F'
    ];
    
    $ventas = [];
    $fecha_base = strtotime('-6 months');
    
    for ($i = 0; $i < 25; $i++) {
        $producto = $productos[array_rand($productos)];
        $cliente = $clientes[array_rand($clientes)];
        $fecha = date('Y-m-d', $fecha_base + ($i * 7 * 24 * 3600)); // Una venta por semana
        $cantidad = rand(1, 3);
        
        $ventas[] = new Venta(
            $i + 1,
            $cliente,
            $producto[0],
            $cantidad,
            $producto[1],
            $fecha
        );
    }
    
    return $ventas;
}

/**
 * Genera análisis completo de la empresa
 */
function generarAnalisisEmpresa(array $empleados, array $ventas): array
{
    $calculadora_salario = new CalculadoraSalarioColombia();
    $analizador_ventas = new AnalizadorVentas();
    $calculadora_financiera = new CalculadoraFinanciera();
    
    // Análisis de empleados
    $total_salarios = 0;
    $salarios_netos = [];
    $departamentos_stats = [];
    
    foreach ($empleados as $empleado) {
        $total_salarios += $empleado->getSalario();
        
        // Calcular salario neto
        $salario_neto = $calculadora_salario->calcularSalarioNeto(
            $empleado->getSalario(), 
            rand(0, 10), // Horas extra aleatorias
            $empleado->getSalario() <= 2600000, // Auxilio transporte
            rand(0, 3), // Hijos
            1 // Nivel riesgo
        );
        $salarios_netos[] = $salario_neto;
        
        // Estadísticas por departamento
        $dept_nombre = $empleado->getDepartamento()->getNombre();
        if (!isset($departamentos_stats[$dept_nombre])) {
            $departamentos_stats[$dept_nombre] = [
                'empleados' => 0,
                'salario_total' => 0,
                'salario_promedio' => 0
            ];
        }
        $departamentos_stats[$dept_nombre]['empleados']++;
        $departamentos_stats[$dept_nombre]['salario_total'] += $empleado->getSalario();
    }
    
    // Calcular promedios por departamento
    foreach ($departamentos_stats as $dept => &$stats) {
        $stats['salario_promedio'] = $stats['salario_total'] / $stats['empleados'];
    }
    
    // Análisis de ventas
    $analizador_ventas->agregarVentas($ventas);
    $resumen_ventas = $analizador_ventas->generarResumenVentas();
    
    // Proyecciones financieras
    $ingresos_anuales = $resumen_ventas['total_ventas'] * 2; // Proyección para el año
    $gastos_nomina_anual = $total_salarios * 12;
    $utilidad_proyectada = $ingresos_anuales - $gastos_nomina_anual;
    
    // Análisis de inversión
    $roi_empresa = ($utilidad_proyectada / $gastos_nomina_anual) * 100;
    
    return [
        'empleados' => [
            'total' => count($empleados),
            'salario_promedio' => $total_salarios / count($empleados),
            'nomina_mensual' => $total_salarios,
            'nomina_anual' => $total_salarios * 12,
            'departamentos' => $departamentos_stats,
            'salarios_netos' => $salarios_netos
        ],
        'ventas' => [
            'resumen' => $resumen_ventas,
            'proyeccion_anual' => $ingresos_anuales,
            'crecimiento_mensual' => 8.5 // Porcentaje estimado
        ],
        'financiero' => [
            'ingresos_proyectados' => $ingresos_anuales,
            'gastos_nomina' => $gastos_nomina_anual,
            'utilidad_proyectada' => $utilidad_proyectada,
            'roi_empresa' => $roi_empresa,
            'margen_utilidad' => ($utilidad_proyectada / $ingresos_anuales) * 100
        ],
        'indicadores' => [
            'ingresos_por_empleado' => $ingresos_anuales / count($empleados),
            'costo_nomina_vs_ingresos' => ($gastos_nomina_anual / $ingresos_anuales) * 100,
            'productividad_ventas' => $resumen_ventas['total_ventas'] / count($empleados),
            'ticket_promedio' => $resumen_ventas['venta_promedio']
        ]
    ];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📊 Dashboard Empresarial - Taller PHP</title>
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
            max-width: 1600px;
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

        .nav-links {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 15px;
        }

        .nav-link {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 20px;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 0.9em;
        }

        .nav-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 25px;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .card h2 {
            color: #2d3748;
            margin-bottom: 20px;
            font-size: 1.4em;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .metric-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }

        .metric {
            padding: 15px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 10px;
            text-align: center;
            border-left: 4px solid #667eea;
        }

        .metric-value {
            font-size: 1.5em;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }

        .metric-label {
            font-size: 0.9em;
            color: #666;
        }

        .department-list {
            list-style: none;
        }

        .department-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            margin-bottom: 10px;
            background: rgba(102, 126, 234, 0.05);
            border-radius: 8px;
            border-left: 3px solid #667eea;
        }

        .department-name {
            font-weight: 600;
            color: #2d3748;
        }

        .department-stats {
            text-align: right;
            font-size: 0.9em;
            color: #666;
        }

        .progress-bar {
            width: 100%;
            height: 20px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 10px;
            overflow: hidden;
            margin-top: 10px;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            transition: width 0.5s ease;
        }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .kpi-card {
            background: rgba(102, 126, 234, 0.1);
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            border: 2px solid rgba(102, 126, 234, 0.2);
        }

        .kpi-value {
            font-size: 2em;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }

        .kpi-title {
            font-size: 1em;
            color: #2d3748;
            font-weight: 600;
        }

        .kpi-subtitle {
            font-size: 0.8em;
            color: #666;
            margin-top: 5px;
        }

        .chart-placeholder {
            height: 200px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #667eea;
            font-weight: 600;
            border: 2px dashed rgba(102, 126, 234, 0.3);
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .alert.success {
            background: rgba(72, 187, 120, 0.1);
            color: #2f855a;
            border: 2px solid rgba(72, 187, 120, 0.3);
        }

        .alert.warning {
            background: rgba(237, 137, 54, 0.1);
            color: #dd6b20;
            border: 2px solid rgba(237, 137, 54, 0.3);
        }

        .alert.info {
            background: rgba(66, 153, 225, 0.1);
            color: #3182ce;
            border: 2px solid rgba(66, 153, 225, 0.3);
        }

        .recommendations {
            list-style: none;
        }

        .recommendation {
            padding: 12px;
            margin-bottom: 10px;
            background: rgba(72, 187, 120, 0.1);
            border-radius: 8px;
            border-left: 3px solid #48bb78;
        }

        .recommendation::before {
            content: "💡 ";
            margin-right: 8px;
        }

        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .nav-links {
                flex-direction: column;
                align-items: center;
            }
            
            .header h1 {
                font-size: 1.8em;
            }
            
            .metric-grid,
            .kpi-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 Dashboard Empresarial</h1>
            <p>Panel de control integral con análisis de empleados, ventas y proyecciones financieras</p>
            <div class="nav-links">
                <a href="index.html" class="nav-link">🏠 Inicio</a>
                <a href="empleados.php" class="nav-link">👥 Empleados</a>
                <a href="ventas.php" class="nav-link">🛒 Ventas</a>
                <a href="calculadoras.php" class="nav-link">🧮 Calculadoras</a>
            </div>
        </div>

        <!-- KPIs Principales -->
        <div class="card">
            <h2>🎯 Indicadores Clave de Rendimiento (KPIs)</h2>
            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-value">$<?= number_format($analisis_empresa['financiero']['utilidad_proyectada']) ?></div>
                    <div class="kpi-title">Utilidad Proyectada</div>
                    <div class="kpi-subtitle">Anual</div>
                </div>
                
                <div class="kpi-card">
                    <div class="kpi-value"><?= number_format($analisis_empresa['financiero']['roi_empresa'], 1) ?>%</div>
                    <div class="kpi-title">ROI Empresarial</div>
                    <div class="kpi-subtitle">Retorno de Inversión</div>
                </div>
                
                <div class="kpi-card">
                    <div class="kpi-value">$<?= number_format($analisis_empresa['indicadores']['ingresos_por_empleado']) ?></div>
                    <div class="kpi-title">Ingresos por Empleado</div>
                    <div class="kpi-subtitle">Productividad</div>
                </div>
                
                <div class="kpi-card">
                    <div class="kpi-value"><?= number_format($analisis_empresa['financiero']['margen_utilidad'], 1) ?>%</div>
                    <div class="kpi-title">Margen de Utilidad</div>
                    <div class="kpi-subtitle">Rentabilidad</div>
                </div>
            </div>
        </div>

        <div class="dashboard-grid">
            <!-- Análisis de Empleados -->
            <div class="card">
                <h2>👥 Análisis de Talento Humano</h2>
                <div class="metric-grid">
                    <div class="metric">
                        <div class="metric-value"><?= $analisis_empresa['empleados']['total'] ?></div>
                        <div class="metric-label">Total Empleados</div>
                    </div>
                    
                    <div class="metric">
                        <div class="metric-value">$<?= number_format($analisis_empresa['empleados']['salario_promedio']) ?></div>
                        <div class="metric-label">Salario Promedio</div>
                    </div>
                    
                    <div class="metric">
                        <div class="metric-value">$<?= number_format($analisis_empresa['empleados']['nomina_mensual']) ?></div>
                        <div class="metric-label">Nómina Mensual</div>
                    </div>
                </div>
                
                <h3 style="margin: 20px 0 15px 0; color: #2d3748;">📈 Por Departamentos</h3>
                <ul class="department-list">
                    <?php foreach ($analisis_empresa['empleados']['departamentos'] as $dept => $stats): ?>
                        <li class="department-item">
                            <div>
                                <div class="department-name"><?= $dept ?></div>
                                <div class="department-stats"><?= $stats['empleados'] ?> empleados</div>
                            </div>
                            <div>
                                <div style="font-weight: bold; color: #667eea;">$<?= number_format($stats['salario_promedio']) ?></div>
                                <div style="font-size: 0.8em; color: #666;">Promedio</div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Análisis de Ventas -->
            <div class="card">
                <h2>🛒 Análisis de Ventas</h2>
                <div class="metric-grid">
                    <div class="metric">
                        <div class="metric-value"><?= $analisis_empresa['ventas']['resumen']['total_transacciones'] ?></div>
                        <div class="metric-label">Total Ventas</div>
                    </div>
                    
                    <div class="metric">
                        <div class="metric-value">$<?= number_format($analisis_empresa['ventas']['resumen']['total_ventas']) ?></div>
                        <div class="metric-label">Ingresos (6 meses)</div>
                    </div>
                    
                    <div class="metric">
                        <div class="metric-value">$<?= number_format($analisis_empresa['ventas']['resumen']['venta_promedio']) ?></div>
                        <div class="metric-label">Ticket Promedio</div>
                    </div>
                </div>
                
                <div style="margin-top: 20px;">
                    <h3 style="margin-bottom: 15px; color: #2d3748;">📊 Proyección Anual</h3>
                    <div style="background: rgba(102, 126, 234, 0.1); padding: 15px; border-radius: 8px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                            <span>Ingresos Proyectados:</span>
                            <strong>$<?= number_format($analisis_empresa['ventas']['proyeccion_anual']) ?></strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span>Crecimiento Mensual:</span>
                            <strong style="color: #48bb78;"><?= $analisis_empresa['ventas']['crecimiento_mensual'] ?>%</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Análisis Financiero -->
            <div class="card">
                <h2>💰 Análisis Financiero</h2>
                <div class="metric-grid">
                    <div class="metric">
                        <div class="metric-value">$<?= number_format($analisis_empresa['financiero']['ingresos_proyectados']) ?></div>
                        <div class="metric-label">Ingresos Anuales</div>
                    </div>
                    
                    <div class="metric">
                        <div class="metric-value">$<?= number_format($analisis_empresa['financiero']['gastos_nomina']) ?></div>
                        <div class="metric-label">Gastos Nómina</div>
                    </div>
                    
                    <div class="metric">
                        <div class="metric-value">$<?= number_format($analisis_empresa['financiero']['utilidad_proyectada']) ?></div>
                        <div class="metric-label">Utilidad Neta</div>
                    </div>
                </div>
                
                <div style="margin-top: 20px;">
                    <div style="margin-bottom: 10px; color: #2d3748; font-weight: 600;">
                        Distribución de Gastos vs Ingresos
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?= $analisis_empresa['indicadores']['costo_nomina_vs_ingresos'] ?>%"></div>
                    </div>
                    <div style="margin-top: 5px; font-size: 0.9em; color: #666;">
                        Nómina representa el <?= number_format($analisis_empresa['indicadores']['costo_nomina_vs_ingresos'], 1) ?>% de los ingresos
                    </div>
                </div>
            </div>

            <!-- Alertas y Recomendaciones -->
            <div class="card">
                <h2>⚠️ Alertas y Recomendaciones</h2>
                
                <?php 
                $roi = $analisis_empresa['financiero']['roi_empresa'];
                $margen = $analisis_empresa['financiero']['margen_utilidad'];
                $costo_nomina_pct = $analisis_empresa['indicadores']['costo_nomina_vs_ingresos'];
                ?>
                
                <?php if ($roi > 50): ?>
                    <div class="alert success">
                        ✅ Excelente ROI empresarial (<?= number_format($roi, 1) ?>%). La empresa genera un retorno sólido.
                    </div>
                <?php elseif ($roi > 20): ?>
                    <div class="alert info">
                        ℹ️ ROI empresarial saludable (<?= number_format($roi, 1) ?>%). Margen para optimización.
                    </div>
                <?php else: ?>
                    <div class="alert warning">
                        ⚠️ ROI bajo (<?= number_format($roi, 1) ?>%). Revisar estrategia de costos e ingresos.
                    </div>
                <?php endif; ?>
                
                <h3 style="margin: 20px 0 15px 0; color: #2d3748;">💡 Recomendaciones Estratégicas</h3>
                <ul class="recommendations">
                    <?php if ($costo_nomina_pct > 60): ?>
                        <li class="recommendation">
                            Considerar optimización de costos de nómina o incremento en ventas.
                        </li>
                    <?php endif; ?>
                    
                    <?php if ($margen < 20): ?>
                        <li class="recommendation">
                            Revisar estructura de precios para mejorar margen de utilidad.
                        </li>
                    <?php endif; ?>
                    
                    <li class="recommendation">
                        Implementar programa de bonificaciones por productividad para incentivar ventas.
                    </li>
                    
                    <li class="recommendation">
                        Analizar oportunidades de expansión en departamentos más rentables.
                    </li>
                    
                    <?php if ($analisis_empresa['ventas']['crecimiento_mensual'] > 5): ?>
                        <li class="recommendation">
                            Aprovechar tendencia de crecimiento para escalar operaciones.
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Simulador de Inversiones -->
            <div class="card">
                <h2>📈 Simulador de Inversiones</h2>
                <?php 
                $calculadora = new CalculadoraFinanciera();
                $capital_disponible = $analisis_empresa['financiero']['utilidad_proyectada'] * 0.3; // 30% para inversión
                $tasa_conservadora = 0.08; // 8% anual
                $tasa_agresiva = 0.15; // 15% anual
                $periodo = 5; // 5 años
                
                $inversion_conservadora = $calculadora->calcularInteresCompuesto($capital_disponible, $tasa_conservadora, $periodo, 12);
                $inversion_agresiva = $calculadora->calcularInteresCompuesto($capital_disponible, $tasa_agresiva, $periodo, 12);
                ?>
                
                <div style="margin-bottom: 20px; padding: 15px; background: rgba(102, 126, 234, 0.1); border-radius: 8px;">
                    <div style="font-weight: 600; margin-bottom: 10px;">💼 Capital Disponible para Inversión</div>
                    <div style="font-size: 1.3em; font-weight: bold; color: #667eea;">
                        $<?= number_format($capital_disponible) ?>
                    </div>
                    <div style="font-size: 0.9em; color: #666; margin-top: 5px;">
                        30% de la utilidad proyectada
                    </div>
                </div>
                
                <div class="metric-grid">
                    <div class="metric">
                        <div class="metric-value">$<?= number_format($inversion_conservadora) ?></div>
                        <div class="metric-label">Escenario Conservador</div>
                        <div style="font-size: 0.8em; color: #666; margin-top: 5px;">8% anual - 5 años</div>
                    </div>
                    
                    <div class="metric">
                        <div class="metric-value">$<?= number_format($inversion_agresiva) ?></div>
                        <div class="metric-label">Escenario Agresivo</div>
                        <div style="font-size: 0.8em; color: #666; margin-top: 5px;">15% anual - 5 años</div>
                    </div>
                </div>
                
                <div style="margin-top: 15px; padding: 10px; background: rgba(72, 187, 120, 0.1); border-radius: 5px; font-size: 0.9em;">
                    💡 <strong>Ganancia potencial:</strong> Entre $<?= number_format($inversion_conservadora - $capital_disponible) ?> y $<?= number_format($inversion_agresiva - $capital_disponible) ?>
                </div>
            </div>

            <!-- Conversiones Internacionales -->
            <div class="card">
                <h2>🌍 Análisis Internacional</h2>
                <?php 
                $conversor = new ConvertidorUnidades();
                $ingresos_usd = $analisis_empresa['ventas']['resumen']['total_ventas'] / 4000; // Tipo de cambio aproximado
                $utilidad_usd = $analisis_empresa['financiero']['utilidad_proyectada'] / 4000;
                ?>
                
                <div class="metric-grid">
                    <div class="metric">
                        <div class="metric-value">$<?= number_format($ingresos_usd, 0) ?></div>
                        <div class="metric-label">Ingresos USD</div>
                        <div style="font-size: 0.8em; color: #666; margin-top: 5px;">6 meses</div>
                    </div>
                    
                    <div class="metric">
                        <div class="metric-value">$<?= number_format($utilidad_usd, 0) ?></div>
                        <div class="metric-label">Utilidad USD</div>
                        <div style="font-size: 0.8em; color: #666; margin-top: 5px;">Proyección anual</div>
                    </div>
                </div>
                
                <div style="margin-top: 20px;">
                    <h3 style="margin-bottom: 15px; color: #2d3748;">🎯 Potencial de Exportación</h3>
                    <div style="background: rgba(102, 126, 234, 0.1); padding: 15px; border-radius: 8px;">
                        <div style="margin-bottom: 10px;">
                            📊 <strong>Competitividad:</strong> Los márgenes actuales permiten competir en mercados internacionales
                        </div>
                        <div style="margin-bottom: 10px;">
                            🚀 <strong>Oportunidad:</strong> Diversificar ingresos con clientes internacionales
                        </div>
                        <div>
                            💰 <strong>Meta:</strong> 20% de ingresos en moneda extranjera para el próximo año
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resumen Ejecutivo -->
        <div class="card">
            <h2>📋 Resumen Ejecutivo</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                <div>
                    <h3 style="color: #2d3748; margin-bottom: 15px;">🎯 Fortalezas Identificadas</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="padding: 8px 0; border-bottom: 1px solid #eee;">✅ ROI empresarial sólido del <?= number_format($roi, 1) ?>%</li>
                        <li style="padding: 8px 0; border-bottom: 1px solid #eee;">✅ Crecimiento mensual sostenido del <?= $analisis_empresa['ventas']['crecimiento_mensual'] ?>%</li>
                        <li style="padding: 8px 0; border-bottom: 1px solid #eee;">✅ Productividad por empleado de $<?= number_format($analisis_empresa['indicadores']['ingresos_por_empleado']) ?></li>
                        <li style="padding: 8px 0;">✅ Estructura organizacional equilibrada por departamentos</li>
                    </ul>
                </div>
                
                <div>
                    <h3 style="color: #2d3748; margin-bottom: 15px;">🚀 Oportunidades de Mejora</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="padding: 8px 0; border-bottom: 1px solid #eee;">📈 Optimizar conversión de ventas para incrementar ticket promedio</li>
                        <li style="padding: 8px 0; border-bottom: 1px solid #eee;">💼 Implementar bonificaciones por productividad</li>
                        <li style="padding: 8px 0; border-bottom: 1px solid #eee;">🌍 Explorar mercados internacionales para diversificar ingresos</li>
                        <li style="padding: 8px 0;">💰 Establecer fondo de inversión con excedentes de utilidad</li>
                    </ul>
                </div>
            </div>
            
            <div style="margin-top: 30px; padding: 20px; background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%); border-radius: 10px; text-align: center;">
                <h3 style="color: #2d3748; margin-bottom: 15px;">🏆 Objetivo Estratégico 2024</h3>
                <p style="font-size: 1.1em; color: #4a5568; margin-bottom: 15px;">
                    Incrementar la utilidad neta en un 25% mediante optimización de procesos y expansión de mercado
                </p>
                <div style="font-size: 1.3em; font-weight: bold; color: #667eea;">
                    Meta: $<?= number_format($analisis_empresa['financiero']['utilidad_proyectada'] * 1.25) ?> en utilidad anual
                </div>
            </div>
        </div>
    </div>

    <script>
        // Animaciones para el dashboard
        document.addEventListener('DOMContentLoaded', function() {
            // Animar barras de progreso
            const progressBars = document.querySelectorAll('.progress-fill');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = width;
                }, 500);
            });

            // Animar contadores
            const counters = document.querySelectorAll('.kpi-value, .metric-value');
            counters.forEach(counter => {
                const text = counter.textContent;
                counter.textContent = '0';
                
                setTimeout(() => {
                    counter.textContent = text;
                }, Math.random() * 1000 + 500);
            });

            // Actualizar datos cada 30 segundos (simulación)
            setInterval(() => {
                // Simular actualización de datos en tiempo real
                console.log('Dashboard actualizado:', new Date().toLocaleTimeString());
            }, 30000);
        });

        // Función para exportar reportes
        function exportarReporte() {
            alert('Funcionalidad de exportación: En desarrollo\n\nPermitirá exportar:\n• Reporte PDF\n• Excel con datos\n• Gráficos PNG');
        }

        // Función para configurar alertas
        function configurarAlertas() {
            alert('Configuración de alertas: En desarrollo\n\nPermitirá:\n• Alertas por email\n• Umbrales personalizados\n• Notificaciones móviles');
        }
    </script>
</body>
</html>
