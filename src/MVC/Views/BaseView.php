<?php

declare(strict_types=1);

namespace TallerPHP\MVC\Views;

/**
 * Clase base para todas las vistas
 * Proporciona funcionalidad común para renderizar contenido
 */
abstract class BaseView
{
    protected array $data = [];
    protected string $title = '';

    /**
     * Constructor que recibe datos para la vista
     */
    public function __construct(array $data = [], string $title = '')
    {
        $this->data = $data;
        $this->title = $title;
    }

    /**
     * Renderiza la vista completa
     */
    public function render(): string
    {
        $content = $this->renderContent();
        return $this->renderLayout($content);
    }

    /**
     * Renderiza solo el contenido (sin layout)
     */
    abstract protected function renderContent(): string;

    /**
     * Renderiza el layout completo con el contenido
     */
    protected function renderLayout(string $content): string
    {
        return "
<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>{$this->title}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #4CAF50;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        h2 {
            color: #4CAF50;
            margin-top: 30px;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        .stat-value {
            font-size: 2em;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .stat-label {
            font-size: 0.9em;
            opacity: 0.9;
        }
        .currency {
            color: #4CAF50;
            font-weight: bold;
        }
        .medal {
            font-size: 1.2em;
            margin-right: 5px;
        }
        .gold { color: #FFD700; }
        .silver { color: #C0C0C0; }
        .bronze { color: #CD7F32; }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border: 1px solid #f5c6cb;
            border-radius: 5px;
            margin: 10px 0;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            margin: 10px 0;
        }
        .navigation {
            margin: 20px 0;
            text-align: center;
        }
        .nav-link {
            display: inline-block;
            padding: 10px 20px;
            margin: 0 10px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .nav-link:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class='container'>
        {$content}
    </div>
</body>
</html>";
    }

    /**
     * Formatea un número como moneda
     */
    protected function formatCurrency(float $amount): string
    {
        return '<span class="currency">$' . number_format($amount, 2, '.', ',') . '</span>';
    }

    /**
     * Genera una tabla HTML
     */
    protected function renderTable(array $headers, array $rows, string $tableClass = ''): string
    {
        $html = "<table class='{$tableClass}'>";
        
        // Headers
        $html .= "<thead><tr>";
        foreach ($headers as $header) {
            $html .= "<th>{$header}</th>";
        }
        $html .= "</tr></thead>";
        
        // Rows
        $html .= "<tbody>";
        foreach ($rows as $row) {
            $html .= "<tr>";
            foreach ($row as $cell) {
                $html .= "<td>{$cell}</td>";
            }
            $html .= "</tr>";
        }
        $html .= "</tbody>";
        
        $html .= "</table>";
        return $html;
    }

    /**
     * Genera una tarjeta de estadística
     */
    protected function renderStatCard(string $value, string $label): string
    {
        return "
            <div class='stat-card'>
                <div class='stat-value'>{$value}</div>
                <div class='stat-label'>{$label}</div>
            </div>";
    }

    /**
     * Genera un mensaje de error
     */
    protected function renderError(string $message): string
    {
        return "<div class='error'>{$message}</div>";
    }

    /**
     * Genera un mensaje de éxito
     */
    protected function renderSuccess(string $message): string
    {
        return "<div class='success'>{$message}</div>";
    }

    /**
     * Genera navegación
     */
    protected function renderNavigation(): string
    {
        return "
            <div class='navigation'>
                <a href='?action=empleados' class='nav-link'>Empleados</a>
                <a href='?action=ventas' class='nav-link'>Ventas</a>
                <a href='?action=dashboard' class='nav-link'>Dashboard</a>
            </div>";
    }
}
