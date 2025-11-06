<?php
require_once '../vendor/autoload.php';

use TallerPHP\Servicios\ServicioImagen;

$mensaje = '';
$tipoMensaje = '';
$imagenGenerada = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $servicioImagen = new ServicioImagen();
        $accion = $_POST['accion'] ?? '';
        
        switch ($accion) {
            case 'avatar':
                $nombre = $_POST['nombre'] ?? '';
                if (!$nombre) {
                    throw new Exception('El nombre es obligatorio');
                }
                
                $rutaImagen = $servicioImagen->generarAvatar($nombre);
                $imagenGenerada = $rutaImagen;
                $mensaje = "Avatar generado exitosamente para: $nombre";
                $tipoMensaje = 'success';
                break;
                
            case 'grafico':
                $titulo = $_POST['titulo'] ?? '';
                $valores = $_POST['valores'] ?? '';
                
                if (!$titulo || !$valores) {
                    throw new Exception('Título y valores son obligatorios');
                }
                
                $arrayValores = array_map('intval', explode(',', $valores));
                if (count($arrayValores) < 3) {
                    throw new Exception('Debe proporcionar al menos 3 valores separados por comas');
                }
                
                $rutaImagen = $servicioImagen->crearGraficoSimple($arrayValores, $titulo);
                $imagenGenerada = $rutaImagen;
                $mensaje = "Gráfico generado exitosamente: $titulo";
                $tipoMensaje = 'success';
                break;
                
            case 'banner':
                $texto = $_POST['texto_banner'] ?? '';
                $color = $_POST['color'] ?? '#667eea';
                
                if (!$texto) {
                    throw new Exception('El texto del banner es obligatorio');
                }
                
                $rutaImagen = $servicioImagen->crearBanner($texto, $color);
                $imagenGenerada = $rutaImagen;
                $mensaje = "Banner creado exitosamente";
                $tipoMensaje = 'success';
                break;
                
            case 'logo':
                $iniciales = $_POST['iniciales'] ?? '';
                $nombre_empresa = $_POST['nombre_empresa'] ?? '';
                
                if (!$iniciales || !$nombre_empresa) {
                    throw new Exception('Iniciales y nombre de empresa son obligatorios');
                }
                
                $rutaImagen = $servicioImagen->crearLogoEmpresa($iniciales, $nombre_empresa);
                $imagenGenerada = $rutaImagen;
                $mensaje = "Logo empresarial creado exitosamente";
                $tipoMensaje = 'success';
                break;
                
            default:
                throw new Exception('Acción no válida');
        }
    } catch (Exception $e) {
        $mensaje = 'Error: ' . $e->getMessage();
        $tipoMensaje = 'danger';
    }
}

// Obtener galería de imágenes existentes
$directorioImagenes = '../public/imagenes/';
$imagenesExistentes = [];

if (is_dir($directorioImagenes)) {
    $archivos = scandir($directorioImagenes);
    foreach ($archivos as $archivo) {
        if (in_array(pathinfo($archivo, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif'])) {
            $imagenesExistentes[] = 'imagenes/' . $archivo;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🖼️ Galería de Imágenes - Taller PHP Avanzado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .gallery-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .gallery-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .tool-icon {
            font-size: 3rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .image-preview {
            max-width: 100%;
            max-height: 300px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }
        
        .gallery-item:hover {
            transform: scale(1.05);
        }
        
        .gallery-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
            color: white;
            padding: 1rem;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }
        
        .gallery-item:hover .gallery-overlay {
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="gallery-card p-4 text-center">
                    <h1 class="display-5 fw-bold text-primary mb-3">
                        <i class="fas fa-images"></i> Galería de Imágenes
                    </h1>
                    <p class="lead text-muted">
                        Generación y manipulación de imágenes con Intervention Image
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

        <!-- Imagen Generada -->
        <?php if ($imagenGenerada): ?>
            <div class="row mb-4">
                <div class="col-12">
                    <div class="gallery-card p-4 text-center">
                        <h3><i class="fas fa-star text-warning"></i> Imagen Recién Generada</h3>
                        <img src="<?= $imagenGenerada ?>" alt="Imagen generada" class="image-preview mt-3">
                        <p class="mt-3 text-muted">
                            <i class="fas fa-info-circle"></i> 
                            Imagen guardada en: <?= $imagenGenerada ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Herramientas de Generación -->
        <div class="row g-4 mb-5">
            <!-- Avatar Generator -->
            <div class="col-lg-6">
                <div class="gallery-card h-100 p-4">
                    <div class="text-center mb-4">
                        <div class="tool-icon mb-3">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <h4>Generador de Avatars</h4>
                        <p class="text-muted">Crea avatars personalizados con iniciales</p>
                    </div>
                    
                    <form method="POST">
                        <input type="hidden" name="accion" value="avatar">
                        
                        <div class="mb-3">
                            <label for="nombre" class="form-label">
                                <i class="fas fa-user"></i> Nombre Completo
                            </label>
                            <input type="text" class="form-control" id="nombre" name="nombre" 
                                   placeholder="Juan Pérez" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-magic"></i> Generar Avatar
                        </button>
                    </form>
                </div>
            </div>

            <!-- Banner Creator -->
            <div class="col-lg-6">
                <div class="gallery-card h-100 p-4">
                    <div class="text-center mb-4">
                        <div class="tool-icon mb-3">
                            <i class="fas fa-rectangle-ad"></i>
                        </div>
                        <h4>Creador de Banners</h4>
                        <p class="text-muted">Genera banners promocionales</p>
                    </div>
                    
                    <form method="POST">
                        <input type="hidden" name="accion" value="banner">
                        
                        <div class="mb-3">
                            <label for="texto_banner" class="form-label">
                                <i class="fas fa-font"></i> Texto del Banner
                            </label>
                            <input type="text" class="form-control" id="texto_banner" name="texto_banner" 
                                   placeholder="¡Oferta Especial!" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="color" class="form-label">
                                <i class="fas fa-palette"></i> Color de Fondo
                            </label>
                            <select class="form-select" name="color">
                                <option value="#667eea">Azul Corporativo</option>
                                <option value="#48bb78">Verde Éxito</option>
                                <option value="#f56565">Rojo Alerta</option>
                                <option value="#ed8936">Naranja Vibrante</option>
                                <option value="#9f7aea">Morado Elegante</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-paint-brush"></i> Crear Banner
                        </button>
                    </form>
                </div>
            </div>

            <!-- Chart Generator -->
            <div class="col-lg-6">
                <div class="gallery-card h-100 p-4">
                    <div class="text-center mb-4">
                        <div class="tool-icon mb-3">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h4>Generador de Gráficos</h4>
                        <p class="text-muted">Crea gráficos simples con datos</p>
                    </div>
                    
                    <form method="POST">
                        <input type="hidden" name="accion" value="grafico">
                        
                        <div class="mb-3">
                            <label for="titulo" class="form-label">
                                <i class="fas fa-heading"></i> Título del Gráfico
                            </label>
                            <input type="text" class="form-control" id="titulo" name="titulo" 
                                   placeholder="Ventas Mensuales" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="valores" class="form-label">
                                <i class="fas fa-list-ol"></i> Valores (separados por comas)
                            </label>
                            <input type="text" class="form-control" id="valores" name="valores" 
                                   placeholder="10,25,30,15,40" required>
                            <div class="form-text">Ejemplo: 10,25,30,15,40</div>
                        </div>
                        
                        <button type="submit" class="btn btn-info w-100">
                            <i class="fas fa-chart-line"></i> Generar Gráfico
                        </button>
                    </form>
                </div>
            </div>

            <!-- Logo Creator -->
            <div class="col-lg-6">
                <div class="gallery-card h-100 p-4">
                    <div class="text-center mb-4">
                        <div class="tool-icon mb-3">
                            <i class="fas fa-trademark"></i>
                        </div>
                        <h4>Creador de Logos</h4>
                        <p class="text-muted">Diseña logos empresariales básicos</p>
                    </div>
                    
                    <form method="POST">
                        <input type="hidden" name="accion" value="logo">
                        
                        <div class="mb-3">
                            <label for="iniciales" class="form-label">
                                <i class="fas fa-font"></i> Iniciales (2-3 letras)
                            </label>
                            <input type="text" class="form-control" id="iniciales" name="iniciales" 
                                   placeholder="TPA" maxlength="3" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="nombre_empresa" class="form-label">
                                <i class="fas fa-building"></i> Nombre de la Empresa
                            </label>
                            <input type="text" class="form-control" id="nombre_empresa" name="nombre_empresa" 
                                   placeholder="Tech Pro Advance" required>
                        </div>
                        
                        <button type="submit" class="btn btn-warning w-100">
                            <i class="fas fa-crown"></i> Crear Logo
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Galería de Imágenes Existentes -->
        <?php if (!empty($imagenesExistentes)): ?>
            <div class="row">
                <div class="col-12">
                    <div class="gallery-card p-4">
                        <h3 class="text-center mb-4">
                            <i class="fas fa-folder-open"></i> Galería de Imágenes Generadas
                        </h3>
                        
                        <div class="gallery-grid">
                            <?php foreach ($imagenesExistentes as $imagen): ?>
                                <div class="gallery-item">
                                    <img src="<?= $imagen ?>" alt="Imagen generada">
                                    <div class="gallery-overlay">
                                        <h6><?= basename($imagen) ?></h6>
                                        <small><?= date('d/m/Y H:i', filemtime($imagen)) ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-12">
                    <div class="gallery-card p-4 text-center">
                        <i class="fas fa-image fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No hay imágenes generadas aún</h4>
                        <p class="text-muted">Usa las herramientas de arriba para crear tu primera imagen</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Información Técnica -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="gallery-card p-4">
                    <h3 class="text-center mb-4">
                        <i class="fas fa-cogs"></i> Capacidades Técnicas
                    </h3>
                    
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <i class="fas fa-palette fa-3x text-primary mb-3"></i>
                            <h5>Manipulación de Color</h5>
                            <p class="text-muted">Soporte completo para RGB, HSL y colores hexadecimales</p>
                        </div>
                        
                        <div class="col-md-3 text-center">
                            <i class="fas fa-vector-square fa-3x text-success mb-3"></i>
                            <h5>Formas Geométricas</h5>
                            <p class="text-muted">Creación de círculos, rectángulos y formas personalizadas</p>
                        </div>
                        
                        <div class="col-md-3 text-center">
                            <i class="fas fa-font fa-3x text-warning mb-3"></i>
                            <h5>Tipografía Avanzada</h5>
                            <p class="text-muted">Renderizado de texto con múltiples fuentes y estilos</p>
                        </div>
                        
                        <div class="col-md-3 text-center">
                            <i class="fas fa-file-image fa-3x text-info mb-3"></i>
                            <h5>Formatos Múltiples</h5>
                            <p class="text-muted">Exportación en PNG, JPG, GIF y WebP</p>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12 text-center">
                            <h5><i class="fas fa-tools text-primary"></i> Tecnología</h5>
                            <div class="d-flex justify-content-center gap-3 flex-wrap mt-3">
                                <span class="badge bg-primary fs-6">Intervention Image v3.11.4</span>
                                <span class="badge bg-success fs-6">GD Library</span>
                                <span class="badge bg-info fs-6">ImageMagick Compatible</span>
                                <span class="badge bg-warning fs-6">PHP 8.2</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Validación de formularios
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');
            
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const button = form.querySelector('button[type="submit"]');
                    button.disabled = true;
                    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generando...';
                    
                    // Re-habilitar después de 3 segundos en caso de error
                    setTimeout(() => {
                        button.disabled = false;
                        button.innerHTML = button.innerHTML.replace('<i class="fas fa-spinner fa-spin"></i> Generando...', button.innerHTML);
                    }, 3000);
                });
            });
            
            // Validación del campo de valores
            const valoresInput = document.getElementById('valores');
            if (valoresInput) {
                valoresInput.addEventListener('input', function() {
                    const valor = this.value;
                    const valores = valor.split(',').map(v => v.trim()).filter(v => v !== '');
                    
                    if (valores.length < 3 && valor !== '') {
                        this.setCustomValidity('Debe proporcionar al menos 3 valores');
                    } else {
                        this.setCustomValidity('');
                    }
                });
            }
        });
    </script>
</body>
</html>
