<?php

declare(strict_types=1);

namespace TallerPHP\MVC;

use TallerPHP\MVC\Controllers\BaseController;
use TallerPHP\MVC\Controllers\DashboardController;
use TallerPHP\MVC\Controllers\EmpleadoController;
use TallerPHP\MVC\Controllers\VentaController;

/**
 * Router principal que implementa el patrón Front Controller
 * Maneja todas las peticiones y las dirige al controlador apropiado
 */
class Router
{
    private array $routes = [];
    private string $defaultController = 'dashboard';
    private string $defaultAction = 'index';

    /**
     * Constructor que inicializa las rutas
     */
    public function __construct()
    {
        $this->initializeRoutes();
    }

    /**
     * Inicializa las rutas del sistema
     */
    private function initializeRoutes(): void
    {
        $this->routes = [
            // Dashboard routes
            'dashboard' => [
                'controller' => DashboardController::class,
                'actions' => ['index']
            ],
            
            // Empleados routes
            'empleados' => [
                'controller' => EmpleadoController::class,
                'actions' => ['index', 'listar', 'departamento', 'ranking', 'crear', 'ver', 'eliminar', 'estadisticas']
            ],
            
            // Ventas routes
            'ventas' => [
                'controller' => VentaController::class,
                'actions' => ['index', 'listar', 'cliente', 'producto', 'productos', 'clientes', 'crear', 'ver', 'eliminar', 'estadisticas']
            ]
        ];
    }

    /**
     * Maneja la petición y la dirige al controlador apropiado
     */
    public function handleRequest(): string
    {
        try {
            // Obtener la acción de la URL
            $requestedController = $_GET['action'] ?? $this->defaultController;
            $requestedAction = $_GET['subaction'] ?? $this->defaultAction;
            
            // Parsear el controlador y acción
            $controllerInfo = $this->parseRoute($requestedController, $requestedAction);
            
            if (!$controllerInfo) {
                return $this->handleNotFound($requestedController, $requestedAction);
            }

            // Crear instancia del controlador
            $controller = $this->createController(
                $controllerInfo['controller'], 
                $controllerInfo['action']
            );

            // Ejecutar la acción
            return $controller->execute();
            
        } catch (\Exception $e) {
            return $this->handleError($e);
        }
    }

    /**
     * Parsea la ruta solicitada
     */
    private function parseRoute(string $requestedController, string $requestedAction): ?array
    {
        // Si es una ruta simple (controller/action en un solo parámetro)
        if (strpos($requestedController, '/') !== false) {
            $parts = explode('/', $requestedController);
            $requestedController = $parts[0];
            $requestedAction = $parts[1] ?? $this->defaultAction;
        }

        // Verificar si el controlador existe
        if (!isset($this->routes[$requestedController])) {
            return null;
        }

        $route = $this->routes[$requestedController];
        
        // Verificar si la acción está permitida
        if (!in_array($requestedAction, $route['actions'])) {
            $requestedAction = $this->defaultAction;
        }

        return [
            'controller' => $route['controller'],
            'action' => $requestedAction
        ];
    }

    /**
     * Crea una instancia del controlador
     */
    private function createController(string $controllerClass, string $action): BaseController
    {
        if (!class_exists($controllerClass)) {
            throw new \Exception("Controlador {$controllerClass} no encontrado");
        }

        return new $controllerClass($action, $_GET);
    }

    /**
     * Maneja rutas no encontradas
     */
    private function handleNotFound(string $controller, string $action): string
    {
        http_response_code(404);
        
        return "
        <!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>404 - Página No Encontrada</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    max-width: 800px;
                    margin: 50px auto;
                    padding: 20px;
                    background-color: #f5f5f5;
                    text-align: center;
                }
                .error-container {
                    background-color: white;
                    padding: 40px;
                    border-radius: 10px;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                }
                .error-code {
                    font-size: 4em;
                    color: #f44336;
                    margin-bottom: 20px;
                }
                .error-message {
                    font-size: 1.2em;
                    color: #333;
                    margin-bottom: 30px;
                }
                .available-routes {
                    text-align: left;
                    margin: 30px 0;
                    padding: 20px;
                    background-color: #f9f9f9;
                    border-radius: 5px;
                }
                .route-link {
                    display: inline-block;
                    margin: 5px 10px;
                    padding: 10px 15px;
                    background-color: #4CAF50;
                    color: white;
                    text-decoration: none;
                    border-radius: 5px;
                    transition: background-color 0.3s;
                }
                .route-link:hover {
                    background-color: #45a049;
                }
            </style>
        </head>
        <body>
            <div class='error-container'>
                <div class='error-code'>404</div>
                <div class='error-message'>
                    Página no encontrada: <strong>{$controller}/{$action}</strong>
                </div>
                
                <div class='available-routes'>
                    <h3>Rutas Disponibles:</h3>
                    <a href='?action=dashboard' class='route-link'>🏠 Dashboard</a>
                    <a href='?action=empleados' class='route-link'>👥 Empleados</a>
                    <a href='?action=ventas' class='route-link'>💰 Ventas</a>
                </div>
                
                <p>
                    <a href='?action=dashboard' style='color: #4CAF50; text-decoration: none; font-weight: bold;'>
                        ← Volver al Dashboard
                    </a>
                </p>
            </div>
        </body>
        </html>";
    }

    /**
     * Maneja errores del sistema
     */
    private function handleError(\Exception $e): string
    {
        http_response_code(500);
        
        // En producción, no mostrar detalles del error
        $showDetails = true; // Cambiar a false en producción
        
        return "
        <!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Error del Sistema</title>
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
                    padding: 30px;
                    border: 1px solid #f5c6cb;
                    border-radius: 10px;
                    text-align: center;
                }
                .error-title {
                    font-size: 1.8em;
                    margin-bottom: 20px;
                }
                .error-details {
                    background-color: #fff;
                    padding: 15px;
                    border-radius: 5px;
                    margin: 20px 0;
                    text-align: left;
                    font-family: monospace;
                    font-size: 0.9em;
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
                <div class='error-title'>🚨 Error del Sistema</div>
                <div>Ha ocurrido un error inesperado en el sistema.</div>
                
                " . ($showDetails ? "
                <div class='error-details'>
                    <strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "<br>
                    <strong>Archivo:</strong> " . htmlspecialchars($e->getFile()) . "<br>
                    <strong>Línea:</strong> " . $e->getLine() . "
                </div>
                " : "") . "
                
                <div class='back-link'>
                    <a href='?action=dashboard'>Volver al Dashboard</a>
                </div>
            </div>
        </body>
        </html>";
    }

    /**
     * Obtiene las rutas disponibles para documentación
     */
    public function getAvailableRoutes(): array
    {
        $routes = [];
        
        foreach ($this->routes as $controller => $config) {
            foreach ($config['actions'] as $action) {
                $routes[] = [
                    'controller' => $controller,
                    'action' => $action,
                    'url' => "?action={$controller}" . ($action !== 'index' ? "&subaction={$action}" : "")
                ];
            }
        }
        
        return $routes;
    }

    /**
     * Genera una URL para una ruta específica
     */
    public function generateUrl(string $controller, string $action = 'index', array $params = []): string
    {
        $url = "?action={$controller}";
        
        if ($action !== 'index') {
            $url .= "&subaction={$action}";
        }
        
        foreach ($params as $key => $value) {
            $url .= "&{$key}=" . urlencode((string)$value);
        }
        
        return $url;
    }
}
