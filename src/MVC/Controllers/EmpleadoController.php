<?php

declare(strict_types=1);

namespace TallerPHP\MVC\Controllers;

use TallerPHP\MVC\Models\EmpleadoModel;
use TallerPHP\MVC\Views\EmpleadoView;

/**
 * Controlador para gestionar empleados
 * Maneja toda la lógica de negocio relacionada con empleados
 */
class EmpleadoController extends BaseController
{
    /**
     * Acción principal - muestra el análisis completo de empleados
     */
    public function indexAction(): string
    {
        // Cargar datos de muestra si no existen
        if (empty(EmpleadoModel::findAll())) {
            EmpleadoModel::cargarDatosMuestra();
        }

        // Obtener estadísticas por departamento
        $estadisticas = EmpleadoModel::getEstadisticasPorDepartamento();
        
        // Obtener ranking de mejores salarios
        $ranking = EmpleadoModel::getRankingMejoresSalarios(5);

        $this->data = [
            'estadisticas' => $estadisticas,
            'ranking' => $ranking
        ];

        $view = new EmpleadoView($this->data, 'Análisis de Empleados');
        return $this->render($view);
    }

    /**
     * Acción para listar todos los empleados
     */
    public function listarAction(): string
    {
        $empleados = EmpleadoModel::findAll();

        $this->data = [
            'empleados' => $empleados
        ];

        $view = new EmpleadoView($this->data, 'Lista de Empleados');
        return $this->render($view);
    }

    /**
     * Acción para mostrar empleados por departamento
     */
    public function departamentoAction(): string
    {
        $departamento = $this->getParam('dept');
        
        if (!$departamento) {
            return $this->handleError('Debe especificar un departamento');
        }

        $empleados = EmpleadoModel::findByDepartamento($departamento);
        
        if (empty($empleados)) {
            return $this->handleError("No se encontraron empleados en el departamento: {$departamento}");
        }

        $this->data = [
            'empleados' => $empleados
        ];

        $view = new EmpleadoView($this->data, "Empleados del Departamento: {$departamento}");
        return $this->render($view);
    }

    /**
     * Acción para mostrar el ranking de empleados
     */
    public function rankingAction(): string
    {
        $limite = (int)$this->getParam('limite', 10);
        $ranking = EmpleadoModel::getRankingMejoresSalarios($limite);

        $this->data = [
            'ranking' => $ranking
        ];

        $view = new EmpleadoView($this->data, "Top {$limite} Empleados por Salario");
        return $this->render($view);
    }

    /**
     * Acción para crear un nuevo empleado
     */
    public function crearAction(): string
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $empleadoData = [
                    'nombre' => $this->requireParam('nombre'),
                    'salario' => (float)$this->requireParam('salario'),
                    'departamento' => $this->requireParam('departamento')
                ];

                $empleado = new EmpleadoModel($empleadoData);
                
                if ($empleado->save()) {
                    return $this->redirect('empleados');
                } else {
                    $errores = implode(', ', $empleado->getErrors());
                    return $this->handleError("Error al crear empleado: {$errores}");
                }
                
            } catch (\Exception $e) {
                return $this->handleError("Error al crear empleado: " . $e->getMessage());
            }
        }

        // Mostrar formulario de creación
        return $this->mostrarFormularioCreacion();
    }

    /**
     * Acción para ver detalles de un empleado específico
     */
    public function verAction(): string
    {
        $id = (int)$this->getParam('id');
        
        if (!$id) {
            return $this->handleError('Debe especificar un ID de empleado válido');
        }

        $empleado = EmpleadoModel::find($id);
        
        if (!$empleado) {
            return $this->handleError("Empleado con ID {$id} no encontrado");
        }

        $this->data = [
            'empleados' => [$empleado]
        ];

        $view = new EmpleadoView($this->data, "Detalles del Empleado: " . $empleado->get('nombre'));
        return $this->render($view);
    }

    /**
     * Acción para eliminar un empleado
     */
    public function eliminarAction(): string
    {
        $id = (int)$this->getParam('id');
        
        if (!$id) {
            return $this->handleError('Debe especificar un ID de empleado válido');
        }

        $empleado = EmpleadoModel::find($id);
        
        if (!$empleado) {
            return $this->handleError("Empleado con ID {$id} no encontrado");
        }

        if ($empleado->delete()) {
            return $this->redirect('empleados');
        } else {
            return $this->handleError("Error al eliminar el empleado");
        }
    }

    /**
     * Acción para obtener estadísticas específicas
     */
    public function estadisticasAction(): string
    {
        $estadisticas = EmpleadoModel::getEstadisticasPorDepartamento();

        $this->data = [
            'estadisticas' => $estadisticas
        ];

        $view = new EmpleadoView($this->data, 'Estadísticas Detalladas de Empleados');
        return $this->render($view);
    }

    /**
     * Muestra el formulario para crear un nuevo empleado
     */
    private function mostrarFormularioCreacion(): string
    {
        return "
        <!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Crear Nuevo Empleado</title>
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
            </style>
        </head>
        <body>
            <div class='form-container'>
                <h1>👤 Crear Nuevo Empleado</h1>
                <form method='POST'>
                    <div class='form-group'>
                        <label for='nombre'>Nombre:</label>
                        <input type='text' id='nombre' name='nombre' required>
                    </div>
                    
                    <div class='form-group'>
                        <label for='salario'>Salario:</label>
                        <input type='number' id='salario' name='salario' step='0.01' min='0' required>
                    </div>
                    
                    <div class='form-group'>
                        <label for='departamento'>Departamento:</label>
                        <select id='departamento' name='departamento' required>
                            <option value=''>Seleccionar departamento</option>
                            <option value='Ventas'>Ventas</option>
                            <option value='Desarrollo'>Desarrollo</option>
                            <option value='Marketing'>Marketing</option>
                            <option value='Recursos Humanos'>Recursos Humanos</option>
                            <option value='Finanzas'>Finanzas</option>
                            <option value='Operaciones'>Operaciones</option>
                        </select>
                    </div>
                    
                    <button type='submit'>Crear Empleado</button>
                    <button type='button' class='cancel-btn' onclick='window.location.href=\"?action=empleados\"'>Cancelar</button>
                </form>
            </div>
        </body>
        </html>";
    }
}
