<?php
require_once '../vendor/autoload.php';

use TallerPHP\Servicios\ServicioPDF;

$mensaje = '';
$tipoMensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $servicioPDF = new ServicioPDF();
        $tipoReporte = $_POST['tipo_reporte'] ?? '';
        
        switch ($tipoReporte) {
            case 'empleados':
                $empleados = [
                    [
                        'nombre' => 'Juan Carlos Pérez',
                        'cargo' => 'Desarrollador Senior',
                        'salario' => 5000000,
                        'fecha_ingreso' => '2023-01-15'
                    ],
                    [
                        'nombre' => 'María Elena González',
                        'cargo' => 'Analista de Sistemas',
                        'salario' => 4200000,
                        'fecha_ingreso' => '2023-03-20'
                    ],
                    [
                        'nombre' => 'Carlos Alberto Ramírez',
                        'cargo' => 'Líder Técnico',
                        'salario' => 6500000,
                        'fecha_ingreso' => '2022-11-10'
                    ],
                    [
                        'nombre' => 'Ana Sofía Martínez',
                        'cargo' => 'UX/UI Designer',
                        'salario' => 3800000,
                        'fecha_ingreso' => '2023-05-05'
                    ]
                ];
                
                $datos = [
                    'titulo' => 'Reporte de Empleados',
                    'fecha' => date('Y-m-d'),
                    'empleados' => $empleados,
                    'total_empleados' => count($empleados),
                    'promedio_salario' => array_sum(array_column($empleados, 'salario')) / count($empleados)
                ];
                
                $servicioPDF->generarReporteEmpleados($datos);
                exit;
                
            case 'ventas':
                $ventas = [
                    [
                        'fecha' => '2024-01-15',
                        'cliente' => 'Empresa ABC S.A.S',
                        'producto' => 'Desarrollo Web',
                        'cantidad' => 1,
                        'precio_unitario' => 2500000,
                        'total' => 2500000
                    ],
                    [
                        'fecha' => '2024-01-20',
                        'cliente' => 'Corporación XYZ Ltda',
                        'producto' => 'Aplicación Móvil',
                        'cantidad' => 1,
                        'precio_unitario' => 5000000,
                        'total' => 5000000
                    ],
                    [
                        'fecha' => '2024-01-25',
                        'cliente' => 'StartUp Innovation',
                        'producto' => 'Consultoría IT',
                        'cantidad' => 20,
                        'precio_unitario' => 150000,
                        'total' => 3000000
                    ],
                    [
                        'fecha' => '2024-01-30',
                        'cliente' => 'TechSolutions Pro',
                        'producto' => 'Sistema ERP',
                        'cantidad' => 1,
                        'precio_unitario' => 8500000,
                        'total' => 8500000
                    ]
                ];
                
                $datos = [
                    'titulo' => 'Reporte de Ventas',
                    'periodo' => 'Enero 2024',
                    'fecha' => date('Y-m-d'),
                    'ventas' => $ventas,
                    'total_ventas' => count($ventas),
                    'ingresos_totales' => array_sum(array_column($ventas, 'total'))
                ];
                
                $servicioPDF->generarReporteVentas($datos);
                exit;
                
            case 'financiero':
                $datos = [
                    'titulo' => 'Reporte Financiero',
                    'periodo' => 'Q1 2024',
                    'fecha' => date('Y-m-d'),
                    'ingresos' => [
                        'enero' => 19000000,
                        'febrero' => 22500000,
                        'marzo' => 25800000
                    ],
                    'gastos' => [
                        'enero' => 12000000,
                        'febrero' => 14200000,
                        'marzo' => 16500000
                    ],
                    'utilidad_bruta' => 24600000,
                    'margen_utilidad' => 36.6
                ];
                
                $servicioPDF->generarReporteFinanciero($datos);
                exit;
                
            case 'certificado':
                $nombre = $_POST['nombre_certificado'] ?? '';
                $curso = $_POST['curso'] ?? '';
                
                if (!$nombre || !$curso) {
                    throw new Exception('Nombre y curso son obligatorios para el certificado');
                }
                
                $servicioPDF->generarCertificado($nombre, $curso);
                exit;
                
            default:
                throw new Exception('Tipo de reporte no válido');
        }
    } catch (Exception $e) {
        $mensaje = 'Error: ' . $e->getMessage();
        $tipoMensaje = 'danger';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📄 Reportes PDF - Taller PHP Avanzado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .report-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .report-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .report-icon {
            font-size: 4rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .btn-download {
            background: linear-gradient(135deg, #48bb78, #38a169);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(72, 187, 120, 0.3);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="report-card p-4 text-center">
                    <h1 class="display-5 fw-bold text-primary mb-3">
                        <i class="fas fa-file-download"></i> Generador de Reportes PDF
                    </h1>
                    <p class="lead text-muted">
                        Sistema profesional de reportes utilizando DomPDF
                    </p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="index_bootstrap.html" class="btn btn-outline-primary">
                            <i class="fas fa-home"></i> Inicio
                        </a>
                        <a href="servicios.php" class="btn btn-outline-secondary">
                            <i class="fas fa-cogs"></i> Servicios
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if ($mensaje): ?>
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert alert-<?= $tipoMensaje ?> alert-dismissible fade show" role="alert">
                        <?= $mensaje ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Reporte de Empleados -->
            <div class="col-lg-6 col-xl-3">
                <div class="report-card h-100 p-4 text-center">
                    <div class="report-icon mb-3">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4 class="mb-3">Reporte de Empleados</h4>
                    <p class="text-muted mb-4">
                        Listado completo de empleados con salarios y datos de contratación
                    </p>
                    
                    <div class="mb-3">
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> 
                            Incluye: nombres, cargos, salarios y fechas de ingreso
                        </small>
                    </div>
                    
                    <form method="POST" class="d-inline">
                        <input type="hidden" name="tipo_reporte" value="empleados">
                        <button type="submit" class="btn btn-download w-100">
                            <i class="fas fa-download"></i> Generar PDF
                        </button>
                    </form>
                </div>
            </div>

            <!-- Reporte de Ventas -->
            <div class="col-lg-6 col-xl-3">
                <div class="report-card h-100 p-4 text-center">
                    <div class="report-icon mb-3">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4 class="mb-3">Reporte de Ventas</h4>
                    <p class="text-muted mb-4">
                        Análisis detallado de ventas del periodo con métricas clave
                    </p>
                    
                    <div class="mb-3">
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> 
                            Incluye: clientes, productos, fechas y totales
                        </small>
                    </div>
                    
                    <form method="POST" class="d-inline">
                        <input type="hidden" name="tipo_reporte" value="ventas">
                        <button type="submit" class="btn btn-download w-100">
                            <i class="fas fa-download"></i> Generar PDF
                        </button>
                    </form>
                </div>
            </div>

            <!-- Reporte Financiero -->
            <div class="col-lg-6 col-xl-3">
                <div class="report-card h-100 p-4 text-center">
                    <div class="report-icon mb-3">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h4 class="mb-3">Reporte Financiero</h4>
                    <p class="text-muted mb-4">
                        Estado financiero con ingresos, gastos y márgenes de utilidad
                    </p>
                    
                    <div class="mb-3">
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> 
                            Incluye: P&L, márgenes y análisis trimestral
                        </small>
                    </div>
                    
                    <form method="POST" class="d-inline">
                        <input type="hidden" name="tipo_reporte" value="financiero">
                        <button type="submit" class="btn btn-download w-100">
                            <i class="fas fa-download"></i> Generar PDF
                        </button>
                    </form>
                </div>
            </div>

            <!-- Certificado Personalizado -->
            <div class="col-lg-6 col-xl-3">
                <div class="report-card h-100 p-4 text-center">
                    <div class="report-icon mb-3">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h4 class="mb-3">Certificado</h4>
                    <p class="text-muted mb-4">
                        Certificado personalizado de participación o finalización
                    </p>
                    
                    <form method="POST">
                        <input type="hidden" name="tipo_reporte" value="certificado">
                        
                        <div class="mb-3">
                            <input type="text" class="form-control" name="nombre_certificado" 
                                   placeholder="Nombre completo" required>
                        </div>
                        
                        <div class="mb-3">
                            <select class="form-select" name="curso" required>
                                <option value="">Selecciona el curso</option>
                                <option value="PHP Avanzado">PHP Avanzado</option>
                                <option value="Desarrollo Web Full Stack">Desarrollo Web Full Stack</option>
                                <option value="Programación Orientada a Objetos">POO</option>
                                <option value="Bases de Datos">Bases de Datos</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-download w-100">
                            <i class="fas fa-download"></i> Generar PDF
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="report-card p-4">
                    <h3 class="text-center mb-4">
                        <i class="fas fa-chart-bar"></i> Estadísticas de Reportes
                    </h3>
                    
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="p-3">
                                <i class="fas fa-file-pdf fa-3x text-danger mb-3"></i>
                                <h4 class="text-primary">4</h4>
                                <p class="text-muted">Tipos de Reportes</p>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="p-3">
                                <i class="fas fa-download fa-3x text-success mb-3"></i>
                                <h4 class="text-primary">∞</h4>
                                <p class="text-muted">Descargas Ilimitadas</p>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="p-3">
                                <i class="fas fa-magic fa-3x text-warning mb-3"></i>
                                <h4 class="text-primary">100%</h4>
                                <p class="text-muted">Personalizable</p>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="p-3">
                                <i class="fas fa-clock fa-3x text-info mb-3"></i>
                                <h4 class="text-primary">< 3s</h4>
                                <p class="text-muted">Tiempo Generación</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Características Técnicas -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="report-card p-4">
                    <h3 class="text-center mb-4">
                        <i class="fas fa-code"></i> Características Técnicas
                    </h3>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h5><i class="fas fa-check-circle text-success"></i> Características</h5>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-chevron-right text-primary"></i> Generación instantánea de PDFs</li>
                                <li><i class="fas fa-chevron-right text-primary"></i> Soporte para CSS avanzado</li>
                                <li><i class="fas fa-chevron-right text-primary"></i> Imágenes y gráficos integrados</li>
                                <li><i class="fas fa-chevron-right text-primary"></i> Diseño responsivo en PDF</li>
                                <li><i class="fas fa-chevron-right text-primary"></i> Datos dinámicos en tiempo real</li>
                            </ul>
                        </div>
                        
                        <div class="col-md-6">
                            <h5><i class="fas fa-cog text-primary"></i> Tecnología</h5>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-chevron-right text-success"></i> DomPDF v3.1.0</li>
                                <li><i class="fas fa-chevron-right text-success"></i> PHP 8.2 con tipado estricto</li>
                                <li><i class="fas fa-chevron-right text-success"></i> Bootstrap 5 para estilos</li>
                                <li><i class="fas fa-chevron-right text-success"></i> Arquitectura de servicios</li>
                                <li><i class="fas fa-chevron-right text-success"></i> Autoload PSR-4</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Animación para las estadísticas
        document.addEventListener('DOMContentLoaded', function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animationDelay = '0.5s';
                        entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                    }
                });
            });
            
            document.querySelectorAll('.report-card').forEach(card => {
                observer.observe(card);
            });
        });
    </script>
</body>
</html>
