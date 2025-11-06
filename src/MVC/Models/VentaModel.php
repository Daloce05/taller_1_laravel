<?php

declare(strict_types=1);

namespace TallerPHP\MVC\Models;

/**
 * Modelo para manejar ventas
 * Extiende BaseModel para heredar funcionalidad básica
 */
class VentaModel extends BaseModel
{
    private static array $ventas = [];
    private static int $nextId = 1;

    protected array $validationRules = [
        'producto' => ['required', 'string'],
        'cantidad' => ['required', 'numeric', 'positive'],
        'precio_unitario' => ['required', 'numeric', 'positive'],
        'cliente' => ['required', 'string'],
        'fecha' => ['required', 'string']
    ];

    /**
     * Constructor para crear una nueva venta
     */
    public function __construct(array $data = [])
    {
        // Si no tiene ID, asignar uno nuevo
        if (!isset($data['id'])) {
            $data['id'] = self::$nextId++;
        }

        // Calcular total si no está presente
        if (!isset($data['total']) && isset($data['cantidad']) && isset($data['precio_unitario'])) {
            $data['total'] = $data['cantidad'] * $data['precio_unitario'];
        }

        // Establecer fecha actual si no está presente
        if (!isset($data['fecha'])) {
            $data['fecha'] = date('Y-m-d');
        }
        
        parent::__construct($data);
    }

    /**
     * Guarda la venta en la "base de datos" (array estático)
     */
    public function save(): bool
    {
        if (!$this->validate()) {
            return false;
        }

        // Calcular total antes de guardar
        $this->set('total', $this->get('cantidad') * $this->get('precio_unitario'));

        $id = $this->get('id');
        self::$ventas[$id] = $this->data;
        
        return true;
    }

    /**
     * Busca una venta por ID
     */
    public static function find(int $id): ?self
    {
        if (!isset(self::$ventas[$id])) {
            return null;
        }

        return new self(self::$ventas[$id]);
    }

    /**
     * Obtiene todas las ventas
     */
    public static function findAll(): array
    {
        $ventas = [];
        foreach (self::$ventas as $data) {
            $ventas[] = new self($data);
        }
        return $ventas;
    }

    /**
     * Elimina una venta
     */
    public function delete(): bool
    {
        $id = $this->get('id');
        if (isset(self::$ventas[$id])) {
            unset(self::$ventas[$id]);
            return true;
        }
        return false;
    }

    /**
     * Busca ventas por cliente
     */
    public static function findByCliente(string $cliente): array
    {
        $ventas = [];
        foreach (self::$ventas as $data) {
            if ($data['cliente'] === $cliente) {
                $ventas[] = new self($data);
            }
        }
        return $ventas;
    }

    /**
     * Busca ventas por producto
     */
    public static function findByProducto(string $producto): array
    {
        $ventas = [];
        foreach (self::$ventas as $data) {
            if ($data['producto'] === $producto) {
                $ventas[] = new self($data);
            }
        }
        return $ventas;
    }

    /**
     * Obtiene el total de ventas por producto
     */
    public static function getTotalVentasPorProducto(): array
    {
        $totales = [];
        
        foreach (self::$ventas as $venta) {
            $producto = $venta['producto'];
            if (!isset($totales[$producto])) {
                $totales[$producto] = [
                    'cantidad_vendida' => 0,
                    'total_ingresos' => 0,
                    'numero_ventas' => 0
                ];
            }
            
            $totales[$producto]['cantidad_vendida'] += $venta['cantidad'];
            $totales[$producto]['total_ingresos'] += $venta['total'];
            $totales[$producto]['numero_ventas']++;
        }
        
        return $totales;
    }

    /**
     * Obtiene el total de ventas por cliente
     */
    public static function getTotalVentasPorCliente(): array
    {
        $totales = [];
        
        foreach (self::$ventas as $venta) {
            $cliente = $venta['cliente'];
            if (!isset($totales[$cliente])) {
                $totales[$cliente] = [
                    'total_compras' => 0,
                    'numero_compras' => 0,
                    'productos_comprados' => []
                ];
            }
            
            $totales[$cliente]['total_compras'] += $venta['total'];
            $totales[$cliente]['numero_compras']++;
            
            if (!in_array($venta['producto'], $totales[$cliente]['productos_comprados'])) {
                $totales[$cliente]['productos_comprados'][] = $venta['producto'];
            }
        }
        
        return $totales;
    }

    /**
     * Obtiene estadísticas generales de ventas
     */
    public static function getEstadisticasGenerales(): array
    {
        if (empty(self::$ventas)) {
            return [
                'total_ventas' => 0,
                'total_ingresos' => 0,
                'venta_promedio' => 0,
                'producto_mas_vendido' => null,
                'cliente_top' => null
            ];
        }

        $totalIngresos = 0;
        $ventasPorProducto = [];
        $ventasPorCliente = [];

        foreach (self::$ventas as $venta) {
            $totalIngresos += $venta['total'];
            
            // Contar productos
            if (!isset($ventasPorProducto[$venta['producto']])) {
                $ventasPorProducto[$venta['producto']] = 0;
            }
            $ventasPorProducto[$venta['producto']] += $venta['cantidad'];
            
            // Contar por cliente
            if (!isset($ventasPorCliente[$venta['cliente']])) {
                $ventasPorCliente[$venta['cliente']] = 0;
            }
            $ventasPorCliente[$venta['cliente']] += $venta['total'];
        }

        $productoMasVendido = array_key_first($ventasPorProducto);
        $maxCantidad = 0;
        foreach ($ventasPorProducto as $producto => $cantidad) {
            if ($cantidad > $maxCantidad) {
                $maxCantidad = $cantidad;
                $productoMasVendido = $producto;
            }
        }

        $clienteTop = array_key_first($ventasPorCliente);
        $maxCompras = 0;
        foreach ($ventasPorCliente as $cliente => $total) {
            if ($total > $maxCompras) {
                $maxCompras = $total;
                $clienteTop = $cliente;
            }
        }

        return [
            'total_ventas' => count(self::$ventas),
            'total_ingresos' => $totalIngresos,
            'venta_promedio' => $totalIngresos / count(self::$ventas),
            'producto_mas_vendido' => $productoMasVendido,
            'cliente_top' => $clienteTop
        ];
    }

    /**
     * Carga datos de muestra
     */
    public static function cargarDatosMuestra(): void
    {
        $ventas = [
            ['producto' => 'Laptop HP', 'cantidad' => 2, 'precio_unitario' => 15000, 'cliente' => 'Empresa ABC', 'fecha' => '2024-01-15'],
            ['producto' => 'Mouse Logitech', 'cantidad' => 10, 'precio_unitario' => 350, 'cliente' => 'Oficina Central', 'fecha' => '2024-01-16'],
            ['producto' => 'Teclado Mecánico', 'cantidad' => 5, 'precio_unitario' => 1200, 'cliente' => 'Empresa ABC', 'fecha' => '2024-01-17'],
            ['producto' => 'Monitor Samsung', 'cantidad' => 3, 'precio_unitario' => 8000, 'cliente' => 'Tech Solutions', 'fecha' => '2024-01-18'],
            ['producto' => 'Laptop HP', 'cantidad' => 1, 'precio_unitario' => 15000, 'cliente' => 'Freelancer Pro', 'fecha' => '2024-01-19'],
            ['producto' => 'Mouse Logitech', 'cantidad' => 15, 'precio_unitario' => 350, 'cliente' => 'Empresa ABC', 'fecha' => '2024-01-20'],
            ['producto' => 'Webcam Logitech', 'cantidad' => 8, 'precio_unitario' => 2500, 'cliente' => 'Oficina Central', 'fecha' => '2024-01-21'],
        ];

        foreach ($ventas as $ventaData) {
            $venta = new self($ventaData);
            $venta->save();
        }
    }

    /**
     * Limpia todas las ventas (útil para testing)
     */
    public static function clear(): void
    {
        self::$ventas = [];
        self::$nextId = 1;
    }
}
