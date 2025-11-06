<?php

declare(strict_types=1);

namespace TallerPHP\MVC\Controllers;

use TallerPHP\MVC\Models\VentaModel;
use TallerPHP\MVC\Views\VentaView;

/**
 * Controlador para gestionar ventas
 * Maneja toda la lógica de negocio relacionada con ventas
 */
class VentaController extends BaseController
{
    /**
     * Acción principal - muestra el análisis completo de ventas
     */
    public function indexAction(): string
    {
        // Cargar datos de muestra si no existen
        if (empty(VentaModel::findAll())) {
            VentaModel::cargarDatosMuestra();
        }

        // Obtener estadísticas generales
        $estadisticasGenerales = VentaModel::getEstadisticasGenerales();
        
        // Obtener ventas por producto
        $ventasPorProducto = VentaModel::getTotalVentasPorProducto();
        
        // Obtener ventas por cliente
        $ventasPorCliente = VentaModel::getTotalVentasPorCliente();

        $this->data = [
            'estadisticas_generales' => $estadisticasGenerales,
            'ventas_por_producto' => $ventasPorProducto,
            'ventas_por_cliente' => $ventasPorCliente
        ];

        $view = new VentaView($this->data, 'Análisis de Ventas');
        return $this->render($view);
    }

    /**
     * Acción para listar todas las ventas
     */
    public function listarAction(): string
    {
        $ventas = VentaModel::findAll();

        $this->data = [
            'ventas' => $ventas
        ];

        $view = new VentaView($this->data, 'Lista de Ventas');
        return $this->render($view);
    }

    /**
     * Acción para mostrar ventas por cliente
     */
    public function clienteAction(): string
    {
        $cliente = $this->getParam('nombre');
        
        if (!$cliente) {
            return $this->handleError('Debe especificar un nombre de cliente');
        }

        $ventas = VentaModel::findByCliente($cliente);
        
        if (empty($ventas)) {
            return $this->handleError("No se encontraron ventas para el cliente: {$cliente}");
        }

        $this->data = [
            'ventas' => $ventas
        ];

        $view = new VentaView($this->data, "Ventas del Cliente: {$cliente}");
        return $this->render($view);
    }

    /**
     * Acción para mostrar ventas por producto
     */
    public function productoAction(): string
    {
        $producto = $this->getParam('nombre');
        
        if (!$producto) {
            return $this->handleError('Debe especificar un nombre de producto');
        }

        $ventas = VentaModel::findByProducto($producto);
        
        if (empty($ventas)) {
            return $this->handleError("No se encontraron ventas para el producto: {$producto}");
        }

        $this->data = [
            'ventas' => $ventas
        ];

        $view = new VentaView($this->data, "Ventas del Producto: {$producto}");
        return $this->render($view);
    }

    /**
     * Acción para mostrar estadísticas de productos
     */
    public function productosAction(): string
    {
        $ventasPorProducto = VentaModel::getTotalVentasPorProducto();

        $this->data = [
            'ventas_por_producto' => $ventasPorProducto
        ];

        $view = new VentaView($this->data, 'Análisis de Ventas por Producto');
        return $this->render($view);
    }

    /**
     * Acción para mostrar estadísticas de clientes
     */
    public function clientesAction(): string
    {
        $ventasPorCliente = VentaModel::getTotalVentasPorCliente();

        $this->data = [
            'ventas_por_cliente' => $ventasPorCliente
        ];

        $view = new VentaView($this->data, 'Análisis de Ventas por Cliente');
        return $this->render($view);
    }

    /**
     * Acción para crear una nueva venta
     */
    public function crearAction(): string
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $ventaData = [
                    'producto' => $this->requireParam('producto'),
                    'cantidad' => (int)$this->requireParam('cantidad'),
                    'precio_unitario' => (float)$this->requireParam('precio_unitario'),
                    'cliente' => $this->requireParam('cliente'),
                    'fecha' => $this->getParam('fecha', date('Y-m-d'))
                ];

                $venta = new VentaModel($ventaData);
                
                if ($venta->save()) {
                    return $this->redirect('ventas');
                } else {
                    $errores = implode(', ', $venta->getErrors());
                    return $this->handleError("Error al crear venta: {$errores}");
                }
                
            } catch (\Exception $e) {
                return $this->handleError("Error al crear venta: " . $e->getMessage());
            }
        }

        // Mostrar formulario de creación
        return $this->mostrarFormularioCreacion();
    }

    /**
     * Acción para ver detalles de una venta específica
     */
    public function verAction(): string
    {
        $id = (int)$this->getParam('id');
        
        if (!$id) {
            return $this->handleError('Debe especificar un ID de venta válido');
        }

        $venta = VentaModel::find($id);
        
        if (!$venta) {
            return $this->handleError("Venta con ID {$id} no encontrada");
        }

        $this->data = [
            'ventas' => [$venta]
        ];

        $view = new VentaView($this->data, "Detalles de la Venta #" . $venta->get('id'));
        return $this->render($view);
    }

    /**
     * Acción para eliminar una venta
     */
    public function eliminarAction(): string
    {
        $id = (int)$this->getParam('id');
        
        if (!$id) {
            return $this->handleError('Debe especificar un ID de venta válido');
        }

        $venta = VentaModel::find($id);
        
        if (!$venta) {
            return $this->handleError("Venta con ID {$id} no encontrada");
        }

        if ($venta->delete()) {
            return $this->redirect('ventas');
        } else {
            return $this->handleError("Error al eliminar la venta");
        }
    }

    /**
     * Acción para obtener estadísticas generales
     */
    public function estadisticasAction(): string
    {
        $estadisticasGenerales = VentaModel::getEstadisticasGenerales();

        $this->data = [
            'estadisticas_generales' => $estadisticasGenerales
        ];

        $view = new VentaView($this->data, 'Estadísticas Generales de Ventas');
        return $this->render($view);
    }

    /**
     * Muestra el formulario para crear una nueva venta
     */
    private function mostrarFormularioCreacion(): string
    {
        return "
        <!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Crear Nueva Venta</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    max-width: 600px;
                    margin: 50px auto;
                    padding: 20px;
                    background-color: #f5f5f5;
                }
                .form-container {
                    background-color: white;
                    padding: 30px;
                    border-radius: 10px;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                }
                .form-group {
                    margin-bottom: 20px;
                }
                label {
                    display: block;
                    margin-bottom: 5px;
                    font-weight: bold;
                    color: #333;
                }
                input, select {
                    width: 100%;
                    padding: 10px;
                    border: 1px solid #ddd;
                    border-radius: 5px;
                    font-size: 16px;
                }
                button {
                    background-color: #4CAF50;
                    color: white;
                    padding: 12px 20px;
                    border: none;
                    border-radius: 5px;
                    cursor: pointer;
                    font-size: 16px;
                    margin-right: 10px;
                }
                button:hover {
                    background-color: #45a049;
                }
                .cancel-btn {
                    background-color: #f44336;
                }
                .cancel-btn:hover {
                    background-color: #da190b;
                }
                .form-row {
                    display: flex;
                    gap: 15px;
                }
                .form-row .form-group {
                    flex: 1;
                }
            </style>
        </head>
        <body>
            <div class='form-container'>
                <h1>💰 Crear Nueva Venta</h1>
                <form method='POST'>
                    <div class='form-group'>
                        <label for='producto'>Producto:</label>
                        <select id='producto' name='producto' required>
                            <option value=''>Seleccionar producto</option>
                            <option value='Laptop HP'>Laptop HP</option>
                            <option value='Mouse Logitech'>Mouse Logitech</option>
                            <option value='Teclado Mecánico'>Teclado Mecánico</option>
                            <option value='Monitor Samsung'>Monitor Samsung</option>
                            <option value='Webcam Logitech'>Webcam Logitech</option>
                            <option value='Impresora Canon'>Impresora Canon</option>
                            <option value='Tablet iPad'>Tablet iPad</option>
                        </select>
                    </div>
                    
                    <div class='form-row'>
                        <div class='form-group'>
                            <label for='cantidad'>Cantidad:</label>
                            <input type='number' id='cantidad' name='cantidad' min='1' required>
                        </div>
                        
                        <div class='form-group'>
                            <label for='precio_unitario'>Precio Unitario:</label>
                            <input type='number' id='precio_unitario' name='precio_unitario' step='0.01' min='0' required>
                        </div>
                    </div>
                    
                    <div class='form-group'>
                        <label for='cliente'>Cliente:</label>
                        <input type='text' id='cliente' name='cliente' required>
                    </div>
                    
                    <div class='form-group'>
                        <label for='fecha'>Fecha:</label>
                        <input type='date' id='fecha' name='fecha' value='" . date('Y-m-d') . "' required>
                    </div>
                    
                    <button type='submit'>Crear Venta</button>
                    <button type='button' class='cancel-btn' onclick='window.location.href=\"?action=ventas\"'>Cancelar</button>
                </form>
            </div>
        </body>
        </html>";
    }
}
