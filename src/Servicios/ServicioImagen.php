<?php

declare(strict_types=1);

namespace TallerPHP\Servicios;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Interfaces\ImageInterface;

/**
 * Servicio de Manipulación de Imágenes usando Intervention Image
 * 
 * Proporciona funcionalidades avanzadas para:
 * - Redimensionamiento de imágenes
 * - Aplicación de filtros y efectos
 * - Generación de thumbnails
 * - Creación de gráficos empresariales
 * - Procesamiento de avatars de empleados
 * - Logos y marcas de agua
 */
class ServicioImagen
{
    private ImageManager $manager;
    private string $directorio_base;

    public function __construct(string $directorio_base = 'uploads/imagenes/')
    {
        $this->manager = new ImageManager(new Driver());
        $this->directorio_base = $directorio_base;
        
        // Crear directorio si no existe
        if (!is_dir($this->directorio_base)) {
            mkdir($this->directorio_base, 0755, true);
        }
    }

    /**
     * Genera avatar personalizado para empleado
     */
    public function generarAvatarEmpleado(
        string $nombre_empleado,
        string $departamento,
        int $ancho = 200,
        int $alto = 200
    ): string {
        // Crear imagen base
        $imagen = $this->manager->create($ancho, $alto)->fill('#667eea');
        
        // Obtener iniciales del nombre
        $iniciales = $this->obtenerIniciales($nombre_empleado);
        
        // Colores por departamento
        $colores_dept = [
            'Desarrollo' => '#667eea',
            'Ventas' => '#48bb78',
            'Marketing' => '#f6ad55',
            'Administración' => '#ed64a6',
            'default' => '#4a5568'
        ];
        
        $color_fondo = $colores_dept[$departamento] ?? $colores_dept['default'];
        
        // Llenar con color del departamento
        $imagen->fill($color_fondo);
        
        // Agregar círculo como marco
        $imagen->drawCircle($ancho/2, $alto/2, function ($circle) use ($ancho) {
            $circle->radius($ancho/2 - 10);
            $circle->background('rgba(255,255,255,0.1)');
            $circle->border(3, '#ffffff');
        });
        
        // Agregar texto (iniciales)
        $imagen->text($iniciales, $ancho/2, $alto/2, function ($font) {
            $font->filename(null); // Usar fuente del sistema
            $font->size(50);
            $font->color('#ffffff');
            $font->align('center');
            $font->valign('middle');
        });
        
        // Guardar imagen
        $nombre_archivo = 'avatar_' . preg_replace('/[^a-zA-Z0-9]/', '_', strtolower($nombre_empleado)) . '.png';
        $ruta_completa = $this->directorio_base . $nombre_archivo;
        
        $imagen->save($ruta_completa);
        
        return $ruta_completa;
    }

    /**
     * Crea gráfico de barras para ventas mensuales
     */
    public function generarGraficoVentas(
        array $datos_mensuales,
        string $titulo = 'Ventas Mensuales',
        int $ancho = 800,
        int $alto = 400
    ): string {
        // Crear lienzo
        $imagen = $this->manager->create($ancho, $alto)->fill('#ffffff');
        
        // Configurar área del gráfico
        $margen = 60;
        $area_grafico_ancho = $ancho - (2 * $margen);
        $area_grafico_alto = $alto - (2 * $margen);
        
        // Encontrar valor máximo para escalar
        $valor_maximo = max($datos_mensuales);
        $valor_maximo = $valor_maximo * 1.2; // Agregar 20% de espacio superior
        
        // Dibujar fondo del gráfico
        $imagen->drawRectangle($margen, $margen, function ($rectangle) use ($area_grafico_ancho, $area_grafico_alto) {
            $rectangle->size($area_grafico_ancho, $area_grafico_alto);
            $rectangle->background('#f8f9ff');
            $rectangle->border(2, '#667eea');
        });
        
        // Dibujar barras
        $numero_barras = count($datos_mensuales);
        $ancho_barra = ($area_grafico_ancho - 20) / $numero_barras;
        $espaciado = 10;
        
        $x_actual = $margen + 10;
        $colores_barras = ['#667eea', '#48bb78', '#f6ad55', '#ed64a6', '#4fd1c7', '#fc8181'];
        
        foreach ($datos_mensuales as $mes => $valor) {
            $altura_barra = ($valor / $valor_maximo) * $area_grafico_alto;
            $y_barra = $margen + $area_grafico_alto - $altura_barra;
            
            $color = $colores_barras[array_rand($colores_barras)];
            
            // Dibujar barra
            $imagen->drawRectangle($x_actual, $y_barra, function ($rectangle) use ($ancho_barra, $altura_barra, $color) {
                $rectangle->size($ancho_barra - $espaciado, $altura_barra);
                $rectangle->background($color);
            });
            
            // Etiqueta del mes
            $imagen->text($mes, $x_actual + ($ancho_barra/2), $alto - 20, function ($font) {
                $font->size(12);
                $font->color('#333333');
                $font->align('center');
            });
            
            // Valor de la barra
            $imagen->text('$' . number_format($valor, 0), $x_actual + ($ancho_barra/2), $y_barra - 10, function ($font) {
                $font->size(10);
                $font->color('#333333');
                $font->align('center');
            });
            
            $x_actual += $ancho_barra;
        }
        
        // Título del gráfico
        $imagen->text($titulo, $ancho/2, 30, function ($font) {
            $font->size(18);
            $font->color('#2d3748');
            $font->align('center');
        });
        
        // Guardar gráfico
        $nombre_archivo = 'grafico_ventas_' . date('Y_m_d_H_i_s') . '.png';
        $ruta_completa = $this->directorio_base . $nombre_archivo;
        
        $imagen->save($ruta_completa);
        
        return $ruta_completa;
    }

    /**
     * Genera gráfico circular (pie chart) para distribución por departamentos
     */
    public function generarGraficoPastel(
        array $datos_departamentos,
        string $titulo = 'Distribución por Departamentos',
        int $diametro = 400
    ): string {
        $ancho = $diametro + 200; // Espacio extra para leyenda
        $alto = $diametro + 100;
        
        // Crear imagen
        $imagen = $this->manager->create($ancho, $alto)->fill('#ffffff');
        
        // Calcular total
        $total = array_sum($datos_departamentos);
        
        // Centro del círculo
        $centro_x = $diametro / 2 + 50;
        $centro_y = $alto / 2;
        $radio = $diametro / 2 - 50;
        
        // Colores para cada sección
        $colores = ['#667eea', '#48bb78', '#f6ad55', '#ed64a6', '#4fd1c7', '#fc8181', '#9f7aea'];
        
        $angulo_inicio = 0;
        $indice_color = 0;
        $y_leyenda = 50;
        
        foreach ($datos_departamentos as $departamento => $valor) {
            $porcentaje = ($valor / $total) * 100;
            $angulo_fin = $angulo_inicio + (($valor / $total) * 360);
            
            $color = $colores[$indice_color % count($colores)];
            
            // Dibujar sector del pastel
            // Nota: Intervention Image v3 tiene una API diferente para formas complejas
            // Aquí simularemos con rectángulos para demostrar el concepto
            
            // Crear leyenda
            $imagen->drawRectangle(20, $y_leyenda, function ($rectangle) use ($color) {
                $rectangle->size(20, 15);
                $rectangle->background($color);
            });
            
            $imagen->text(
                $departamento . ': ' . number_format($porcentaje, 1) . '% (' . $valor . ')',
                50,
                $y_leyenda + 12,
                function ($font) {
                    $font->size(12);
                    $font->color('#333333');
                }
            );
            
            $angulo_inicio = $angulo_fin;
            $indice_color++;
            $y_leyenda += 25;
        }
        
        // Título
        $imagen->text($titulo, $ancho/2, 30, function ($font) {
            $font->size(16);
            $font->color('#2d3748');
            $font->align('center');
        });
        
        // Simular círculo principal (en lugar de sectores complejos)
        $imagen->drawCircle($centro_x, $centro_y, function ($circle) use ($radio) {
            $circle->radius($radio);
            $circle->background('#667eea');
            $circle->border(3, '#ffffff');
        });
        
        // Guardar imagen
        $nombre_archivo = 'grafico_pastel_' . date('Y_m_d_H_i_s') . '.png';
        $ruta_completa = $this->directorio_base . $nombre_archivo;
        
        $imagen->save($ruta_completa);
        
        return $ruta_completa;
    }

    /**
     * Procesa imagen de perfil subida por usuario
     */
    public function procesarImagenPerfil(
        string $ruta_imagen_original,
        string $nombre_empleado,
        int $tamaño = 300
    ): string {
        try {
            // Cargar imagen original
            $imagen = $this->manager->read($ruta_imagen_original);
            
            // Redimensionar manteniendo proporción
            $imagen->scale(width: $tamaño, height: $tamaño);
            
            // Hacer cuadrada (crop desde el centro)
            $imagen->crop($tamaño, $tamaño);
            
            // Aplicar filtros
            $imagen->brightness(5); // Aumentar brillo ligeramente
            $imagen->contrast(10); // Aumentar contraste
            
            // Agregar borde circular
            $imagen->drawCircle($tamaño/2, $tamaño/2, function ($circle) use ($tamaño) {
                $circle->radius($tamaño/2 - 5);
                $circle->border(10, '#667eea');
            });
            
            // Guardar imagen procesada
            $nombre_archivo = 'perfil_' . preg_replace('/[^a-zA-Z0-9]/', '_', strtolower($nombre_empleado)) . '.jpg';
            $ruta_completa = $this->directorio_base . $nombre_archivo;
            
            $imagen->save($ruta_completa, quality: 90);
            
            return $ruta_completa;
        } catch (\Exception $e) {
            error_log("Error procesando imagen de perfil: " . $e->getMessage());
            return '';
        }
    }

    /**
     * Genera thumbnail de imagen
     */
    public function generarThumbnail(
        string $ruta_imagen_original,
        int $ancho = 150,
        int $alto = 150,
        string $sufijo = '_thumb'
    ): string {
        try {
            $imagen = $this->manager->read($ruta_imagen_original);
            
            // Redimensionar con crop inteligente
            $imagen->cover($ancho, $alto);
            
            // Generar nombre del thumbnail
            $info_archivo = pathinfo($ruta_imagen_original);
            $nombre_thumbnail = $info_archivo['filename'] . $sufijo . '.' . $info_archivo['extension'];
            $ruta_thumbnail = $this->directorio_base . $nombre_thumbnail;
            
            $imagen->save($ruta_thumbnail, quality: 85);
            
            return $ruta_thumbnail;
        } catch (\Exception $e) {
            error_log("Error generando thumbnail: " . $e->getMessage());
            return '';
        }
    }

    /**
     * Aplica marca de agua a imagen
     */
    public function aplicarMarcaAgua(
        string $ruta_imagen,
        string $texto_marca = 'TALLER PHP AVANZADO',
        string $posicion = 'bottom-right'
    ): string {
        try {
            $imagen = $this->manager->read($ruta_imagen);
            
            // Obtener dimensiones
            $ancho = $imagen->width();
            $alto = $imagen->height();
            
            // Calcular posición
            $x = $y = 0;
            switch ($posicion) {
                case 'top-left':
                    $x = 20;
                    $y = 30;
                    break;
                case 'top-right':
                    $x = $ancho - 200;
                    $y = 30;
                    break;
                case 'bottom-left':
                    $x = 20;
                    $y = $alto - 20;
                    break;
                case 'bottom-right':
                default:
                    $x = $ancho - 200;
                    $y = $alto - 20;
                    break;
            }
            
            // Aplicar marca de agua
            $imagen->text($texto_marca, $x, $y, function ($font) {
                $font->size(14);
                $font->color('rgba(255,255,255,0.7)');
                $font->align('right');
            });
            
            // Guardar imagen con marca de agua
            $info_archivo = pathinfo($ruta_imagen);
            $nombre_con_marca = $info_archivo['filename'] . '_marca.' . $info_archivo['extension'];
            $ruta_con_marca = $this->directorio_base . $nombre_con_marca;
            
            $imagen->save($ruta_con_marca);
            
            return $ruta_con_marca;
        } catch (\Exception $e) {
            error_log("Error aplicando marca de agua: " . $e->getMessage());
            return '';
        }
    }

    /**
     * Crea logo empresarial personalizado
     */
    public function generarLogoEmpresa(
        string $nombre_empresa = 'TALLER PHP',
        string $eslogan = 'Soluciones Avanzadas',
        int $ancho = 400,
        int $alto = 200
    ): string {
        // Crear imagen
        $imagen = $this->manager->create($ancho, $alto)->fill('#ffffff');
        
        // Fondo con gradiente simulado
        $imagen->drawRectangle(0, 0, function ($rectangle) use ($ancho, $alto) {
            $rectangle->size($ancho, $alto);
            $rectangle->background('#667eea');
        });
        
        // Agregar círculo decorativo
        $imagen->drawCircle(50, $alto/2, function ($circle) {
            $circle->radius(30);
            $circle->background('rgba(255,255,255,0.2)');
        });
        
        // Texto principal
        $imagen->text($nombre_empresa, $ancho/2, $alto/2 - 20, function ($font) {
            $font->size(24);
            $font->color('#ffffff');
            $font->align('center');
        });
        
        // Eslogan
        $imagen->text($eslogan, $ancho/2, $alto/2 + 20, function ($font) {
            $font->size(12);
            $font->color('rgba(255,255,255,0.8)');
            $font->align('center');
        });
        
        // Guardar logo
        $nombre_archivo = 'logo_empresa.png';
        $ruta_completa = $this->directorio_base . $nombre_archivo;
        
        $imagen->save($ruta_completa);
        
        return $ruta_completa;
    }

    /**
     * Optimiza imagen para web
     */
    public function optimizarParaWeb(
        string $ruta_imagen,
        int $ancho_maximo = 1200,
        int $calidad = 85
    ): string {
        try {
            $imagen = $this->manager->read($ruta_imagen);
            
            // Redimensionar si es muy grande
            if ($imagen->width() > $ancho_maximo) {
                $imagen->scale(width: $ancho_maximo);
            }
            
            // Generar nombre optimizado
            $info_archivo = pathinfo($ruta_imagen);
            $nombre_optimizado = $info_archivo['filename'] . '_optimized.' . $info_archivo['extension'];
            $ruta_optimizada = $this->directorio_base . $nombre_optimizado;
            
            $imagen->save($ruta_optimizada, quality: $calidad);
            
            return $ruta_optimizada;
        } catch (\Exception $e) {
            error_log("Error optimizando imagen: " . $e->getMessage());
            return '';
        }
    }

    /**
     * Obtiene información detallada de la imagen
     */
    public function obtenerInfoImagen(string $ruta_imagen): array
    {
        try {
            $imagen = $this->manager->read($ruta_imagen);
            
            return [
                'ancho' => $imagen->width(),
                'alto' => $imagen->height(),
                'formato' => pathinfo($ruta_imagen, PATHINFO_EXTENSION),
                'tamaño_archivo' => filesize($ruta_imagen),
                'tamaño_mb' => round(filesize($ruta_imagen) / 1024 / 1024, 2),
                'ruta' => $ruta_imagen,
                'url_relativa' => str_replace($_SERVER['DOCUMENT_ROOT'], '', $ruta_imagen)
            ];
        } catch (\Exception $e) {
            error_log("Error obteniendo info de imagen: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene las iniciales de un nombre
     */
    private function obtenerIniciales(string $nombre): string
    {
        $palabras = explode(' ', trim($nombre));
        $iniciales = '';
        
        foreach ($palabras as $palabra) {
            if (!empty($palabra)) {
                $iniciales .= strtoupper(substr($palabra, 0, 1));
                if (strlen($iniciales) >= 2) break; // Máximo 2 iniciales
            }
        }
        
        return $iniciales ?: 'XX';
    }

    /**
     * Limpia archivos temporales antiguos
     */
    public function limpiarArchivosTemporales(int $dias_antiguedad = 7): int
    {
        $archivos_eliminados = 0;
        $tiempo_limite = time() - ($dias_antiguedad * 24 * 60 * 60);
        
        $archivos = glob($this->directorio_base . '*');
        
        foreach ($archivos as $archivo) {
            if (is_file($archivo) && filemtime($archivo) < $tiempo_limite) {
                if (unlink($archivo)) {
                    $archivos_eliminados++;
                }
            }
        }
        
        return $archivos_eliminados;
    }

    /**
     * Crear banner promocional
     */
    public function crearBanner(string $texto, string $color_fondo = '#667eea', int $ancho = 800, int $alto = 200): string
    {
        // Crear imagen del banner
        $imagen = $this->manager->create($ancho, $alto)->fill($color_fondo);
        
        // Añadir gradiente sutil
        for ($i = 0; $i < $alto; $i++) {
            $alpha = (int)(127 * ($i / $alto));
            $imagen->drawRectangle(0, $i, $ancho, $i + 1, function ($draw) use ($alpha) {
                $draw->background('rgba(255,255,255,' . ($alpha / 255) . ')');
            });
        }
        
        // Añadir texto principal
        $imagen->text($texto, $ancho / 2, $alto / 2, function ($font) {
            $font->size(36);
            $font->color('#ffffff');
            $font->align('center');
            $font->valign('middle');
        });
        
        // Añadir borde decorativo
        $imagen->drawRectangle(0, 0, $ancho - 1, $alto - 1, function ($draw) {
            $draw->border(3, '#ffffff');
        });
        
        $nombre_archivo = 'banner_' . time() . '.png';
        $ruta_completa = '../public/imagenes/' . $nombre_archivo;
        
        // Crear directorio si no existe
        if (!is_dir('../public/imagenes/')) {
            mkdir('../public/imagenes/', 0755, true);
        }
        
        $imagen->save($ruta_completa);
        
        return 'imagenes/' . $nombre_archivo;
    }

    /**
     * Crear logo empresarial simple
     */
    public function crearLogoEmpresa(string $iniciales, string $nombre_empresa, int $tamaño = 300): string
    {
        $imagen = $this->manager->create($tamaño, $tamaño)->fill('#ffffff');
        
        // Crear círculo de fondo con gradiente
        $radio = $tamaño / 3;
        $centro_x = $tamaño / 2;
        $centro_y = $tamaño / 2;
        
        // Fondo circular
        $imagen->drawCircle($centro_x, $centro_y, $radio * 2, function ($draw) {
            $draw->background('#667eea');
            $draw->border(5, '#764ba2');
        });
        
        // Iniciales en el centro
        $imagen->text(strtoupper($iniciales), $centro_x, $centro_y - 20, function ($font) {
            $font->size(60);
            $font->color('#ffffff');
            $font->align('center');
            $font->valign('middle');
        });
        
        // Nombre de la empresa debajo
        $imagen->text($nombre_empresa, $centro_x, $centro_y + $radio + 40, function ($font) {
            $font->size(24);
            $font->color('#333333');
            $font->align('center');
            $font->valign('middle');
        });
        
        // Línea decorativa
        $imagen->drawLine(
            $centro_x - 80, $centro_y + $radio + 20,
            $centro_x + 80, $centro_y + $radio + 20,
            function ($draw) {
                $draw->color('#667eea');
                $draw->width(3);
            }
        );
        
        $nombre_archivo = 'logo_' . strtolower(str_replace(' ', '_', $nombre_empresa)) . '_' . time() . '.png';
        $ruta_completa = '../public/imagenes/' . $nombre_archivo;
        
        // Crear directorio si no existe
        if (!is_dir('../public/imagenes/')) {
            mkdir('../public/imagenes/', 0755, true);
        }
        
        $imagen->save($ruta_completa);
        
        return 'imagenes/' . $nombre_archivo;
    }

    /**
     * Generar avatar simple con iniciales
     */
    public function generarAvatar(string $nombre, int $tamaño = 150): string
    {
        // Obtener iniciales
        $palabras = explode(' ', trim($nombre));
        $iniciales = '';
        foreach ($palabras as $palabra) {
            if (!empty($palabra)) {
                $iniciales .= strtoupper($palabra[0]);
                if (strlen($iniciales) >= 2) break;
            }
        }
        
        if (empty($iniciales)) {
            $iniciales = 'U';
        }
        
        // Crear imagen circular
        $imagen = $this->manager->create($tamaño, $tamaño)->fill('#667eea');
        
        // Crear círculo
        $imagen->drawCircle($tamaño / 2, $tamaño / 2, $tamaño - 10, function ($draw) {
            $draw->background('#764ba2');
        });
        
        // Añadir iniciales
        $imagen->text($iniciales, $tamaño / 2, $tamaño / 2, function ($font) use ($tamaño) {
            $font->size((int)($tamaño * 0.4));
            $font->color('#ffffff');
            $font->align('center');
            $font->valign('middle');
        });
        
        $nombre_archivo = 'avatar_' . strtolower(str_replace(' ', '_', $nombre)) . '_' . time() . '.png';
        $ruta_completa = '../public/imagenes/' . $nombre_archivo;
        
        // Crear directorio si no existe
        if (!is_dir('../public/imagenes/')) {
            mkdir('../public/imagenes/', 0755, true);
        }
        
        $imagen->save($ruta_completa);
        
        return 'imagenes/' . $nombre_archivo;
    }

    /**
     * Crear gráfico simple de barras
     */
    public function crearGraficoSimple(array $valores, string $titulo, int $ancho = 600, int $alto = 400): string
    {
        $imagen = $this->manager->create($ancho, $alto)->fill('#ffffff');
        
        // Título
        $imagen->text($titulo, $ancho / 2, 30, function ($font) {
            $font->size(24);
            $font->color('#333333');
            $font->align('center');
        });
        
        // Configuración del gráfico
        $margen_izq = 80;
        $margen_der = 50;
        $margen_superior = 80;
        $margen_inferior = 80;
        
        $area_grafico_ancho = $ancho - $margen_izq - $margen_der;
        $area_grafico_alto = $alto - $margen_superior - $margen_inferior;
        
        $valor_maximo = max($valores);
        $num_barras = count($valores);
        $ancho_barra = $area_grafico_ancho / $num_barras * 0.7;
        $espacio_barra = $area_grafico_ancho / $num_barras * 0.3;
        
        // Dibujar ejes
        $imagen->drawLine(
            $margen_izq, $margen_superior,
            $margen_izq, $margen_superior + $area_grafico_alto,
            function ($draw) {
                $draw->color('#333333');
                $draw->width(2);
            }
        );
        
        $imagen->drawLine(
            $margen_izq, $margen_superior + $area_grafico_alto,
            $margen_izq + $area_grafico_ancho, $margen_superior + $area_grafico_alto,
            function ($draw) {
                $draw->color('#333333');
                $draw->width(2);
            }
        );
        
        // Dibujar barras
        $colores = ['#667eea', '#48bb78', '#f56565', '#ed8936', '#9f7aea'];
        
        for ($i = 0; $i < $num_barras; $i++) {
            $valor = $valores[$i];
            $altura_barra = ($valor / $valor_maximo) * $area_grafico_alto;
            
            $x1 = $margen_izq + ($i * ($ancho_barra + $espacio_barra)) + $espacio_barra / 2;
            $y1 = $margen_superior + $area_grafico_alto - $altura_barra;
            $x2 = $x1 + $ancho_barra;
            $y2 = $margen_superior + $area_grafico_alto;
            
            $color = $colores[$i % count($colores)];
            
            $imagen->drawRectangle($x1, $y1, $x2, $y2, function ($draw) use ($color) {
                $draw->background($color);
            });
            
            // Etiqueta del valor
            $imagen->text($valor, $x1 + $ancho_barra / 2, $y1 - 10, function ($font) {
                $font->size(12);
                $font->color('#333333');
                $font->align('center');
            });
            
            // Etiqueta del índice
            $imagen->text($i + 1, $x1 + $ancho_barra / 2, $y2 + 20, function ($font) {
                $font->size(12);
                $font->color('#333333');
                $font->align('center');
            });
        }
        
        $nombre_archivo = 'grafico_' . strtolower(str_replace(' ', '_', $titulo)) . '_' . time() . '.png';
        $ruta_completa = '../public/imagenes/' . $nombre_archivo;
        
        // Crear directorio si no existe
        if (!is_dir('../public/imagenes/')) {
            mkdir('../public/imagenes/', 0755, true);
        }
        
        $imagen->save($ruta_completa);
        
        return 'imagenes/' . $nombre_archivo;
    }
}
