<?php

declare(strict_types=1);

namespace TallerPHP\Common;

/**
 * Clase utilitaria para formateo de salida
 */
class OutputFormatter
{
    /**
     * Formatea un valor monetario
     */
    public static function formatCurrency(float $amount): string
    {
        return '$' . number_format($amount, 2);
    }
    
    /**
     * Formatea un porcentaje
     */
    public static function formatPercentage(float $percentage): string
    {
        return number_format($percentage, 1) . '%';
    }
    
    /**
     * Crea una línea separadora
     */
    public static function createSeparator(int $length = 60, string $char = '='): string
    {
        return str_repeat($char, $length);
    }
    
    /**
     * Formatea una tabla en consola
     */
    public static function formatTable(array $headers, array $rows, array $columnWidths = []): string
    {
        $output = '';
        
        // Calcular anchos de columna si no se proporcionan
        if (empty($columnWidths)) {
            $columnWidths = array_map('strlen', $headers);
            foreach ($rows as $row) {
                foreach ($row as $i => $cell) {
                    $columnWidths[$i] = max($columnWidths[$i], strlen((string)$cell));
                }
            }
        }
        
        // Crear formato
        $format = '| ' . implode(' | ', array_map(fn($w) => "%-{$w}s", $columnWidths)) . " |\n";
        
        // Línea superior
        $totalWidth = array_sum($columnWidths) + (count($columnWidths) * 3) + 1;
        $output .= str_repeat('-', $totalWidth) . "\n";
        
        // Headers
        $output .= sprintf($format, ...$headers);
        $output .= str_repeat('-', $totalWidth) . "\n";
        
        // Filas
        foreach ($rows as $row) {
            $output .= sprintf($format, ...$row);
        }
        
        // Línea inferior
        $output .= str_repeat('-', $totalWidth) . "\n";
        
        return $output;
    }
    
    /**
     * Obtiene un emoji de medalla según la posición
     */
    public static function getMedal(int $position): string
    {
        return match ($position) {
            1 => '🥇',
            2 => '🥈',
            3 => '🥉',
            default => sprintf('%2d.', $position)
        };
    }
}
