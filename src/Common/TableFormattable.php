<?php

declare(strict_types=1);

namespace TallerPHP\Common;

/**
 * Interfaz para objetos que pueden ser formateados como tabla
 */
interface TableFormattable
{
    /**
     * Obtiene los headers de la tabla
     * 
     * @return array
     */
    public function getTableHeaders(): array;
    
    /**
     * Obtiene una fila de datos para la tabla
     * 
     * @return array
     */
    public function getTableRow(): array;
}
