<?php

declare(strict_types=1);

namespace TallerPHP\MVC\Controllers;

use TallerPHP\MVC\Views\BaseView;

/**
 * Clase base para todos los controladores
 * Implementa el patrón MVC y maneja la lógica común
 */
abstract class BaseController
{
    protected array $data = [];
    protected string $action = '';
    protected array $params = [];

    /**
     * Constructor que inicializa el controlador
     */
    public function __construct(string $action = 'index', array $params = [])
    {
        $this->action = $action;
        $this->params = $params;
    }

    /**
     * Método principal que ejecuta la acción solicitada
     */
    public function execute(): string
    {
        try {
            // Verificar si el método de acción existe
            $methodName = $this->action . 'Action';
            if (!method_exists($this, $methodName)) {
                return $this->handleError("Acción '{$this->action}' no encontrada");
            }

            // Ejecutar la acción
            return $this->$methodName();
            
        } catch (\Exception $e) {
            return $this->handleError("Error: " . $e->getMessage());
        }
    }

    /**
     * Renderiza una vista con los datos proporcionados
     */
    protected function render(BaseView $view): string
    {
        return $view->render();
    }

    /**
     * Maneja errores y retorna una vista de error
     */
    protected function handleError(string $message): string
    {
        $this->data['error'] = $message;
        
        // Crear una vista básica de error
        return "
        <!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Error</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    max-width: 800px;
                    margin: 50px auto;
                    padding: 20px;
                    background-color: #f5f5f5;
                }
                .error-container {
                    background-color: #f8d7da;
                    color: #721c24;
                    padding: 20px;
                    border: 1px solid #f5c6cb;
                    border-radius: 10px;
                    text-align: center;
                }
                .error-title {
                    font-size: 1.5em;
                    margin-bottom: 15px;
                }
                .back-link {
                    margin-top: 20px;
                }
                .back-link a {
                    color: #007bff;
                    text-decoration: none;
                    padding: 10px 20px;
                    background-color: white;
                    border: 1px solid #007bff;
                    border-radius: 5px;
                }
            </style>
        </head>
        <body>
            <div class='error-container'>
                <div class='error-title'>🚨 Error</div>
                <div>{$message}</div>
                <div class='back-link'>
                    <a href='?action=dashboard'>Volver al Dashboard</a>
                </div>
            </div>
        </body>
        </html>";
    }

    /**
     * Obtiene un parámetro de la URL o POST
     */
    protected function getParam(string $key, mixed $default = null): mixed
    {
        return $_GET[$key] ?? $_POST[$key] ?? $this->params[$key] ?? $default;
    }

    /**
     * Valida que un parámetro esté presente
     */
    protected function requireParam(string $key): mixed
    {
        $value = $this->getParam($key);
        if ($value === null) {
            throw new \InvalidArgumentException("Parámetro requerido '{$key}' no encontrado");
        }
        return $value;
    }

    /**
     * Redirecciona a otra acción
     */
    protected function redirect(string $action, array $params = []): string
    {
        $url = "?action={$action}";
        foreach ($params as $key => $value) {
            $url .= "&{$key}=" . urlencode((string)$value);
        }
        
        return "
        <script>
            window.location.href = '{$url}';
        </script>
        <p>Redirigiendo... <a href='{$url}'>Hacer clic aquí si no se redirecciona automáticamente</a></p>";
    }

    /**
     * Métodos abstractos que deben implementar las clases hijas
     */
    abstract public function indexAction(): string;
}
