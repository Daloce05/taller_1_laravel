<?php
require_once '../vendor/autoload.php';

use TallerPHP\Servicios\ServicioCorreo;
use TallerPHP\Servicios\ServicioPDF;
use TallerPHP\Servicios\ServicioImagen;

$mensaje = '';
$tipoMensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $servicio = $_POST['servicio'] ?? '';
        
        switch ($servicio) {
            case 'correo':
                $servicioCorreo = new ServicioCorreo();
                $para = $_POST['email'] ?? '';
                $asunto = $_POST['asunto'] ?? '';
                $mensaje_correo = $_POST['mensaje'] ?? '';
                
                if ($para && $asunto && $mensaje_correo) {
                    $resultado = $servicioCorreo->enviarCorreoSimple($para, $asunto, $mensaje_correo);
                    $mensaje = "Correo enviado exitosamente a $para";
                    $tipoMensaje = 'success';
                } else {
                    throw new Exception('Todos los campos son obligatorios');
                }
                break;
                
            case 'pdf':
                $servicioPDF = new ServicioPDF();
                $tipo = $_POST['tipo_pdf'] ?? '';
                $nombre = $_POST['nombre'] ?? '';
                
                if ($tipo && $nombre) {
                    switch ($tipo) {
                        case 'reporte':
                            $datos = [
                                'titulo' => 'Reporte Empresarial',
                                'cliente' => $nombre,
                                'fecha' => date('Y-m-d'),
                                'items' => [
                                    ['concepto' => 'Servicio 1', 'cantidad' => 10, 'precio' => 50000],
                                    ['concepto' => 'Servicio 2', 'cantidad' => 5, 'precio' => 75000]
                                ]
                            ];
                            $servicioPDF->generarReporte($datos);
                            exit;
                            
                        case 'certificado':
                            $servicioPDF->generarCertificado($nombre, 'PHP Avanzado');
                            exit;
                    }
                } else {
                    throw new Exception('Todos los campos son obligatorios');
                }
                break;
                
            case 'imagen':
                $servicioImagen = new ServicioImagen();
                $tipo_imagen = $_POST['tipo_imagen'] ?? '';
                $texto = $_POST['texto'] ?? '';
                
                if ($tipo_imagen && $texto) {
                    switch ($tipo_imagen) {
                        case 'avatar':
                            $rutaImagen = $servicioImagen->generarAvatar($texto);
                            $mensaje = "Avatar generado: <img src='$rutaImagen' alt='Avatar' class='img-thumbnail mt-2' style='max-width: 100px;'>";
                            $tipoMensaje = 'success';
                            break;
                            
                        case 'grafico':
                            $rutaImagen = $servicioImagen->crearGraficoSimple([10, 20, 30, 25, 15], $texto);
                            $mensaje = "Gráfico generado: <img src='$rutaImagen' alt='Gráfico' class='img-thumbnail mt-2' style='max-width: 200px;'>";
                            $tipoMensaje = 'success';
                            break;
                    }
                } else {
                    throw new Exception('Todos los campos son obligatorios');
                }
                break;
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
    <title>🔧 Servicios Externos - Taller PHP Avanzado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .service-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .service-icon {
            font-size: 3rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="service-card p-4 text-center">
                    <h1 class="display-5 fw-bold text-primary mb-3">
                        <i class="fas fa-cogs"></i> Servicios Externos
                    </h1>
                    <p class="lead text-muted">
                        Demostración de librerías externas: Symfony Mailer, DomPDF e Intervention Image
                    </p>
                    <a href="index_bootstrap.html" class="btn btn-outline-primary">
                        <i class="fas fa-home"></i> Volver al Inicio
                    </a>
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
            <!-- Symfony Mailer Service -->
            <div class="col-lg-4">
                <div class="service-card h-100 p-4">
                    <div class="text-center mb-4">
                        <div class="service-icon mb-3">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h3 class="h4">Symfony Mailer</h3>
                        <p class="text-muted">Envío de correos electrónicos profesionales</p>
                    </div>
                    
                    <form method="POST">
                        <input type="hidden" name="servicio" value="correo">
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                <i class="fas fa-at"></i> Correo Destino
                            </label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   placeholder="usuario@ejemplo.com" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="asunto" class="form-label">
                                <i class="fas fa-tag"></i> Asunto
                            </label>
                            <input type="text" class="form-control" id="asunto" name="asunto" 
                                   placeholder="Mensaje desde Taller PHP" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="mensaje" class="form-label">
                                <i class="fas fa-comment"></i> Mensaje
                            </label>
                            <textarea class="form-control" id="mensaje" name="mensaje" rows="4" 
                                      placeholder="Escribe tu mensaje aquí..." required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-paper-plane"></i> Enviar Correo
                        </button>
                    </form>
                </div>
            </div>

            <!-- DomPDF Service -->
            <div class="col-lg-4">
                <div class="service-card h-100 p-4">
                    <div class="text-center mb-4">
                        <div class="service-icon mb-3">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                        <h3 class="h4">DomPDF</h3>
                        <p class="text-muted">Generación de documentos PDF</p>
                    </div>
                    
                    <form method="POST">
                        <input type="hidden" name="servicio" value="pdf">
                        
                        <div class="mb-3">
                            <label for="tipo_pdf" class="form-label">
                                <i class="fas fa-list"></i> Tipo de Documento
                            </label>
                            <select class="form-select" id="tipo_pdf" name="tipo_pdf" required>
                                <option value="">Selecciona un tipo</option>
                                <option value="reporte">📊 Reporte Empresarial</option>
                                <option value="certificado">🏆 Certificado</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="nombre" class="form-label">
                                <i class="fas fa-user"></i> Nombre/Cliente
                            </label>
                            <input type="text" class="form-control" id="nombre" name="nombre" 
                                   placeholder="Juan Pérez" required>
                        </div>
                        
                        <div class="alert alert-info">
                            <small>
                                <i class="fas fa-info-circle"></i>
                                El PDF se descargará automáticamente
                            </small>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-download"></i> Generar PDF
                        </button>
                    </form>
                </div>
            </div>

            <!-- Intervention Image Service -->
            <div class="col-lg-4">
                <div class="service-card h-100 p-4">
                    <div class="text-center mb-4">
                        <div class="service-icon mb-3">
                            <i class="fas fa-image"></i>
                        </div>
                        <h3 class="h4">Intervention Image</h3>
                        <p class="text-muted">Manipulación y generación de imágenes</p>
                    </div>
                    
                    <form method="POST">
                        <input type="hidden" name="servicio" value="imagen">
                        
                        <div class="mb-3">
                            <label for="tipo_imagen" class="form-label">
                                <i class="fas fa-palette"></i> Tipo de Imagen
                            </label>
                            <select class="form-select" id="tipo_imagen" name="tipo_imagen" required>
                                <option value="">Selecciona un tipo</option>
                                <option value="avatar">👤 Avatar con Iniciales</option>
                                <option value="grafico">📈 Gráfico Simple</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="texto" class="form-label">
                                <i class="fas fa-font"></i> Texto/Nombre
                            </label>
                            <input type="text" class="form-control" id="texto" name="texto" 
                                   placeholder="Juan Pérez o Título del Gráfico" required>
                        </div>
                        
                        <div class="alert alert-warning">
                            <small>
                                <i class="fas fa-exclamation-triangle"></i>
                                La imagen se mostrará en esta página
                            </small>
                        </div>
                        
                        <button type="submit" class="btn btn-info w-100">
                            <i class="fas fa-magic"></i> Generar Imagen
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Technical Info -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="service-card p-4">
                    <h3 class="text-center mb-4">
                        <i class="fas fa-code"></i> Información Técnica
                    </h3>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center">
                                <i class="fas fa-envelope fa-2x text-primary mb-3"></i>
                                <h5>Symfony Mailer</h5>
                                <p class="text-muted">
                                    Sistema completo de emails con soporte para HTML, 
                                    plantillas y configuración SMTP avanzada.
                                </p>
                                <span class="badge bg-primary">v7.3.3</span>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="text-center">
                                <i class="fas fa-file-pdf fa-2x text-success mb-3"></i>
                                <h5>DomPDF</h5>
                                <p class="text-muted">
                                    Generador de PDFs con soporte para CSS, 
                                    imágenes y diseños complejos.
                                </p>
                                <span class="badge bg-success">v3.1.0</span>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="text-center">
                                <i class="fas fa-image fa-2x text-info mb-3"></i>
                                <h5>Intervention Image</h5>
                                <p class="text-muted">
                                    Potente librería para manipulación de imágenes 
                                    con soporte para múltiples formatos.
                                </p>
                                <span class="badge bg-info">v3.11.4</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
