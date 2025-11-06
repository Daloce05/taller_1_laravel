<?php

declare(strict_types=1);

namespace TallerPHP\Servicios;

use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Servicio de Generación de PDFs usando DomPDF
 * 
 * Genera documentos PDF profesionales para:
 * - Reportes de empleados
 * - Certificados laborales
 * - Reportes de ventas
 * - Facturas y comprobantes
 * - Análisis financieros
 */
class ServicioPDF
{
    private Dompdf $dompdf;
    private Options $opciones;

    public function __construct()
    {
        $this->opciones = new Options();
        $this->opciones->set('defaultFont', 'Arial');
        $this->opciones->set('isRemoteEnabled', true);
        $this->opciones->set('isHtml5ParserEnabled', true);
        $this->opciones->set('isFontSubsettingEnabled', true);
        
        $this->dompdf = new Dompdf($this->opciones);
    }

    /**
     * Genera reporte PDF de empleado con toda su información
     */
    public function generarReporteEmpleado(
        array $empleado_data,
        array $salario_detalle,
        array $historial_ventas = []
    ): string {
        $html = $this->generarPlantillaEmpleado($empleado_data, $salario_detalle, $historial_ventas);
        
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'portrait');
        $this->dompdf->render();
        
        return $this->dompdf->output();
    }

    /**
     * Genera certificado laboral en PDF
     */
    public function generarCertificadoLaboral(
        string $nombre_empleado,
        string $cargo,
        string $departamento,
        float $salario,
        string $fecha_ingreso,
        string $tipo_contrato = 'Indefinido'
    ): string {
        $html = $this->generarPlantillaCertificado($nombre_empleado, $cargo, $departamento, $salario, $fecha_ingreso, $tipo_contrato);
        
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'portrait');
        $this->dompdf->render();
        
        return $this->dompdf->output();
    }

    /**
     * Genera reporte completo de ventas en PDF
     */
    public function generarReporteVentas(
        array $resumen_ventas,
        array $ventas_detalle,
        string $periodo,
        array $analisis_financiero = []
    ): string {
        $html = $this->generarPlantillaVentas($resumen_ventas, $ventas_detalle, $periodo, $analisis_financiero);
        
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'landscape');
        $this->dompdf->render();
        
        return $this->dompdf->output();
    }

    /**
     * Genera factura o comprobante de venta
     */
    public function generarFactura(
        array $datos_venta,
        array $datos_cliente,
        array $items,
        float $total,
        string $numero_factura
    ): string {
        $html = $this->generarPlantillaFactura($datos_venta, $datos_cliente, $items, $total, $numero_factura);
        
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'portrait');
        $this->dompdf->render();
        
        return $this->dompdf->output();
    }

    /**
     * Genera dashboard analítico en PDF
     */
    public function generarDashboardPDF(
        array $kpis,
        array $analisis_empleados,
        array $analisis_ventas,
        array $proyecciones
    ): string {
        $html = $this->generarPlantillaDashboard($kpis, $analisis_empleados, $analisis_ventas, $proyecciones);
        
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'landscape');
        $this->dompdf->render();
        
        return $this->dompdf->output();
    }

    /**
     * Guarda el PDF en un archivo
     */
    public function guardarPDF(string $contenido_pdf, string $ruta_archivo): bool
    {
        try {
            file_put_contents($ruta_archivo, $contenido_pdf);
            return true;
        } catch (\Exception $e) {
            error_log("Error guardando PDF: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Descarga el PDF directamente al navegador
     */
    public function descargarPDF(string $contenido_pdf, string $nombre_archivo): void
    {
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $nombre_archivo . '"');
        header('Content-Length: ' . strlen($contenido_pdf));
        echo $contenido_pdf;
    }

    /**
     * Genera plantilla HTML para reporte de empleado
     */
    private function generarPlantillaEmpleado(array $empleado, array $salario, array $historial): string
    {
        $fecha_actual = date('d/m/Y');
        $historial_html = '';
        
        if (!empty($historial)) {
            $historial_html = '<h3>📊 Historial de Ventas</h3><table class="tabla-ventas">';
            $historial_html .= '<tr><th>Fecha</th><th>Cliente</th><th>Producto</th><th>Cantidad</th><th>Total</th></tr>';
            foreach ($historial as $venta) {
                $historial_html .= sprintf(
                    '<tr><td>%s</td><td>%s</td><td>%s</td><td>%d</td><td>$%s</td></tr>',
                    $venta['fecha'] ?? '',
                    $venta['cliente'] ?? '',
                    $venta['producto'] ?? '',
                    $venta['cantidad'] ?? 0,
                    number_format($venta['total'] ?? 0, 2)
                );
            }
            $historial_html .= '</table>';
        }

        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; color: #333; }
                .header { text-align: center; border-bottom: 3px solid #667eea; padding-bottom: 20px; margin-bottom: 30px; }
                .company-logo { font-size: 24px; font-weight: bold; color: #667eea; }
                .document-title { font-size: 20px; margin: 10px 0; }
                .employee-info { background: #f8f9ff; padding: 20px; border-radius: 5px; margin: 20px 0; }
                .info-row { display: flex; justify-content: space-between; margin: 10px 0; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
                .label { font-weight: bold; color: #555; }
                .value { color: #333; }
                .salary-section { background: #fff5ee; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #f6ad55; }
                .tabla-ventas { width: 100%; border-collapse: collapse; margin: 15px 0; }
                .tabla-ventas th, .tabla-ventas td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                .tabla-ventas th { background-color: #667eea; color: white; }
                .footer { text-align: center; margin-top: 40px; font-size: 12px; color: #666; }
                .total-highlight { background: #667eea; color: white; padding: 10px; text-align: center; border-radius: 5px; font-weight: bold; }
            </style>
        </head>
        <body>
            <div class='header'>
                <div class='company-logo'>🏢 TALLER PHP AVANZADO S.A.S</div>
                <div class='document-title'>📋 REPORTE COMPLETO DE EMPLEADO</div>
                <p>Generado el: {$fecha_actual}</p>
            </div>

            <div class='employee-info'>
                <h2>👤 Información Personal</h2>
                <div class='info-row'>
                    <span class='label'>Nombre Completo:</span>
                    <span class='value'>" . ($empleado['nombre'] ?? 'N/A') . "</span>
                </div>
                <div class='info-row'>
                    <span class='label'>ID Empleado:</span>
                    <span class='value'>" . ($empleado['id'] ?? 'N/A') . "</span>
                </div>
                <div class='info-row'>
                    <span class='label'>Cargo:</span>
                    <span class='value'>" . ($empleado['puesto'] ?? 'N/A') . "</span>
                </div>
                <div class='info-row'>
                    <span class='label'>Departamento:</span>
                    <span class='value'>" . ($empleado['departamento'] ?? 'N/A') . "</span>
                </div>
                <div class='info-row'>
                    <span class='label'>Fecha de Ingreso:</span>
                    <span class='value'>" . ($empleado['fecha_ingreso'] ?? date('d/m/Y')) . "</span>
                </div>
            </div>

            <div class='salary-section'>
                <h2>💰 Información Salarial</h2>
                <div class='info-row'>
                    <span class='label'>Salario Básico:</span>
                    <span class='value'>$" . number_format($salario['salario_basico'] ?? 0, 2) . "</span>
                </div>
                " . (isset($salario['valor_horas_extra']) && $salario['valor_horas_extra'] > 0 ? "
                <div class='info-row'>
                    <span class='label'>Horas Extra (" . ($salario['horas_extra'] ?? 0) . " horas):</span>
                    <span class='value'>$" . number_format($salario['valor_horas_extra'], 2) . "</span>
                </div>" : "") . "
                " . (isset($salario['auxilio_transporte']) && $salario['auxilio_transporte'] > 0 ? "
                <div class='info-row'>
                    <span class='label'>Auxilio de Transporte:</span>
                    <span class='value'>$" . number_format($salario['auxilio_transporte'], 2) . "</span>
                </div>" : "") . "
                <div class='info-row'>
                    <span class='label'>Total Devengado:</span>
                    <span class='value'>$" . number_format($salario['total_devengado'] ?? 0, 2) . "</span>
                </div>
                <div class='info-row'>
                    <span class='label'>Descuento Salud (4%):</span>
                    <span class='value'>-$" . number_format($salario['descuentos']['salud'] ?? 0, 2) . "</span>
                </div>
                <div class='info-row'>
                    <span class='label'>Descuento Pensión (4%):</span>
                    <span class='value'>-$" . number_format($salario['descuentos']['pension'] ?? 0, 2) . "</span>
                </div>
                <div class='total-highlight'>
                    SALARIO NETO: $" . number_format($salario['salario_neto'] ?? 0, 2) . "
                </div>
            </div>

            {$historial_html}

            <div class='footer'>
                <p>Este documento fue generado automáticamente por el Sistema de Gestión Empresarial</p>
                <p>Taller PHP Avanzado - " . date('Y') . " | Documento confidencial</p>
            </div>
        </body>
        </html>";
    }

    /**
     * Genera plantilla HTML para certificado laboral
     */
    private function generarPlantillaCertificado(
        string $nombre,
        string $cargo,
        string $departamento,
        float $salario,
        string $fecha_ingreso,
        string $tipo_contrato
    ): string {
        $fecha_actual = date('d/m/Y');
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; margin: 40px; color: #333; line-height: 1.6; }
                .header { text-align: center; margin-bottom: 50px; }
                .company-logo { font-size: 28px; font-weight: bold; color: #667eea; margin-bottom: 10px; }
                .company-info { font-size: 14px; color: #666; }
                .certificate-title { font-size: 24px; font-weight: bold; text-align: center; margin: 40px 0; color: #2d3748; border: 3px solid #667eea; padding: 20px; background: #f8f9ff; }
                .content { margin: 30px 0; text-align: justify; font-size: 16px; }
                .employee-details { background: #f8f9ff; padding: 20px; border-radius: 5px; margin: 30px 0; border-left: 4px solid #667eea; }
                .signature-section { margin-top: 80px; }
                .signature-line { border-top: 2px solid #333; width: 300px; margin: 50px auto 10px auto; text-align: center; }
                .footer { text-align: center; margin-top: 50px; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='header'>
                <div class='company-logo'>🏢 TALLER PHP AVANZADO S.A.S</div>
                <div class='company-info'>
                    NIT: 900.123.456-7<br>
                    Bogotá D.C., Colombia<br>
                    Tel: +57 (1) 123-4567
                </div>
            </div>

            <div class='certificate-title'>
                📜 CERTIFICACIÓN LABORAL
            </div>

            <div class='content'>
                <p><strong>EL SUSCRITO REPRESENTANTE LEGAL DE TALLER PHP AVANZADO S.A.S</strong></p>
                
                <p><strong>CERTIFICA QUE:</strong></p>
                
                <p>El(la) señor(a) <strong>{$nombre}</strong>, identificado(a) con cédula de ciudadanía número _____________, 
                labora en esta empresa desde el <strong>{$fecha_ingreso}</strong> hasta la fecha, desempeñando el cargo de 
                <strong>{$cargo}</strong> en el departamento de <strong>{$departamento}</strong>.</p>

                <div class='employee-details'>
                    <h3>📋 Detalles del Empleado:</h3>
                    <p><strong>Cargo:</strong> {$cargo}</p>
                    <p><strong>Departamento:</strong> {$departamento}</p>
                    <p><strong>Tipo de Contrato:</strong> {$tipo_contrato}</p>
                    <p><strong>Salario Básico Mensual:</strong> $" . number_format($salario, 2) . " COP</p>
                    <p><strong>Fecha de Ingreso:</strong> {$fecha_ingreso}</p>
                </div>

                <p>Durante su permanencia en la empresa, el empleado ha demostrado responsabilidad, puntualidad y 
                excelente desempeño en sus funciones asignadas.</p>

                <p>Esta certificación se expide a solicitud del interesado(a) para los fines que considere conveniente.</p>

                <p>Expedida en Bogotá D.C., a los " . date('d') . " días del mes de " . $this->obtenerNombreMes(date('n')) . " de " . date('Y') . ".</p>
            </div>

            <div class='signature-section'>
                <div class='signature-line'>
                    <strong>GERENTE GENERAL</strong><br>
                    TALLER PHP AVANZADO S.A.S
                </div>
            </div>

            <div class='footer'>
                <p>Este documento tiene validez únicamente con la firma y sello de la empresa</p>
                <p>Documento generado el: {$fecha_actual}</p>
            </div>
        </body>
        </html>";
    }

    /**
     * Genera plantilla HTML para reporte de ventas
     */
    private function generarPlantillaVentas(array $resumen, array $ventas, string $periodo, array $analisis): string
    {
        $fecha_actual = date('d/m/Y');
        $ventas_html = '';
        
        foreach ($ventas as $venta) {
            $ventas_html .= sprintf(
                '<tr><td>%s</td><td>%s</td><td>%s</td><td>%d</td><td>$%s</td><td>$%s</td></tr>',
                $venta['fecha'] ?? '',
                $venta['cliente'] ?? '',
                $venta['producto'] ?? '',
                $venta['cantidad'] ?? 0,
                number_format($venta['precio_unitario'] ?? 0, 2),
                number_format($venta['total'] ?? 0, 2)
            );
        }

        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; margin: 15px; color: #333; }
                .header { text-align: center; border-bottom: 3px solid #48bb78; padding-bottom: 15px; margin-bottom: 20px; }
                .company-logo { font-size: 20px; font-weight: bold; color: #48bb78; }
                .kpis { display: flex; justify-content: space-around; margin: 20px 0; }
                .kpi { text-align: center; background: #f0fff4; padding: 15px; border-radius: 5px; border: 1px solid #48bb78; }
                .kpi-value { font-size: 18px; font-weight: bold; color: #48bb78; }
                .kpi-label { font-size: 12px; color: #555; }
                .tabla-ventas { width: 100%; border-collapse: collapse; margin: 15px 0; font-size: 12px; }
                .tabla-ventas th, .tabla-ventas td { border: 1px solid #ddd; padding: 6px; text-align: left; }
                .tabla-ventas th { background-color: #48bb78; color: white; }
                .footer { text-align: center; margin-top: 30px; font-size: 10px; color: #666; }
            </style>
        </head>
        <body>
            <div class='header'>
                <div class='company-logo'>🏢 TALLER PHP AVANZADO S.A.S</div>
                <h2>📊 REPORTE DE VENTAS - {$periodo}</h2>
                <p>Generado el: {$fecha_actual}</p>
            </div>

            <div class='kpis'>
                <div class='kpi'>
                    <div class='kpi-value'>" . ($resumen['total_transacciones'] ?? 0) . "</div>
                    <div class='kpi-label'>Total Ventas</div>
                </div>
                <div class='kpi'>
                    <div class='kpi-value'>$" . number_format($resumen['total_ventas'] ?? 0, 0) . "</div>
                    <div class='kpi-label'>Ingresos Totales</div>
                </div>
                <div class='kpi'>
                    <div class='kpi-value'>$" . number_format($resumen['venta_promedio'] ?? 0, 0) . "</div>
                    <div class='kpi-label'>Ticket Promedio</div>
                </div>
                <div class='kpi'>
                    <div class='kpi-value'>$" . number_format($resumen['venta_mayor'] ?? 0, 0) . "</div>
                    <div class='kpi-label'>Venta Mayor</div>
                </div>
            </div>

            <h3>📈 Detalle de Ventas</h3>
            <table class='tabla-ventas'>
                <tr>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Unit.</th>
                    <th>Total</th>
                </tr>
                {$ventas_html}
            </table>

            " . (!empty($analisis) ? "
            <h3>📊 Análisis Financiero</h3>
            <div style='background: #fff5ee; padding: 15px; border-radius: 5px; border-left: 4px solid #f6ad55;'>
                <p><strong>ROI Estimado:</strong> " . number_format($analisis['roi'] ?? 0, 1) . "%</p>
                <p><strong>Margen de Utilidad:</strong> " . number_format($analisis['margen'] ?? 0, 1) . "%</p>
                <p><strong>Proyección Anual:</strong> $" . number_format($analisis['proyeccion_anual'] ?? 0, 2) . "</p>
            </div>" : "") . "

            <div class='footer'>
                <p>Reporte generado automáticamente por el Sistema de Gestión de Ventas</p>
                <p>Taller PHP Avanzado - " . date('Y') . " | Confidencial</p>
            </div>
        </body>
        </html>";
    }

    /**
     * Genera plantilla HTML para factura
     */
    private function generarPlantillaFactura(array $venta, array $cliente, array $items, float $total, string $numero): string
    {
        $fecha_actual = date('d/m/Y');
        $items_html = '';
        $subtotal = 0;
        
        foreach ($items as $item) {
            $total_item = $item['cantidad'] * $item['precio_unitario'];
            $subtotal += $total_item;
            $items_html .= sprintf(
                '<tr><td>%s</td><td>%d</td><td>$%s</td><td>$%s</td></tr>',
                $item['producto'],
                $item['cantidad'],
                number_format($item['precio_unitario'], 2),
                number_format($total_item, 2)
            );
        }
        
        $iva = $subtotal * 0.19; // IVA 19%
        $total_con_iva = $subtotal + $iva;

        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; color: #333; }
                .header { display: flex; justify-content: space-between; border-bottom: 2px solid #667eea; padding-bottom: 20px; margin-bottom: 30px; }
                .company-info { flex: 1; }
                .invoice-info { flex: 1; text-align: right; }
                .company-logo { font-size: 20px; font-weight: bold; color: #667eea; }
                .invoice-number { font-size: 18px; font-weight: bold; color: #667eea; }
                .client-info { background: #f8f9ff; padding: 15px; border-radius: 5px; margin: 20px 0; }
                .items-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                .items-table th, .items-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
                .items-table th { background-color: #667eea; color: white; }
                .totals { width: 50%; margin-left: auto; margin-top: 20px; }
                .total-row { display: flex; justify-content: space-between; margin: 5px 0; padding: 5px 0; }
                .final-total { border-top: 2px solid #333; font-weight: bold; font-size: 18px; }
                .footer { text-align: center; margin-top: 40px; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='header'>
                <div class='company-info'>
                    <div class='company-logo'>🏢 TALLER PHP AVANZADO S.A.S</div>
                    <p>NIT: 900.123.456-7<br>
                    Dirección: Calle 123 #45-67<br>
                    Bogotá D.C., Colombia<br>
                    Tel: +57 (1) 123-4567</p>
                </div>
                <div class='invoice-info'>
                    <div class='invoice-number'>FACTURA Nº {$numero}</div>
                    <p><strong>Fecha:</strong> {$fecha_actual}</p>
                    <p><strong>Vencimiento:</strong> " . date('d/m/Y', strtotime('+30 days')) . "</p>
                </div>
            </div>

            <div class='client-info'>
                <h3>📋 Información del Cliente</h3>
                <p><strong>Cliente:</strong> " . ($cliente['nombre'] ?? 'N/A') . "</p>
                <p><strong>Documento:</strong> " . ($cliente['documento'] ?? 'N/A') . "</p>
                <p><strong>Dirección:</strong> " . ($cliente['direccion'] ?? 'N/A') . "</p>
                <p><strong>Teléfono:</strong> " . ($cliente['telefono'] ?? 'N/A') . "</p>
            </div>

            <h3>📦 Detalle de Productos/Servicios</h3>
            <table class='items-table'>
                <tr>
                    <th>Producto/Servicio</th>
                    <th>Cantidad</th>
                    <th>Valor Unitario</th>
                    <th>Valor Total</th>
                </tr>
                {$items_html}
            </table>

            <div class='totals'>
                <div class='total-row'>
                    <span>Subtotal:</span>
                    <span>$" . number_format($subtotal, 2) . "</span>
                </div>
                <div class='total-row'>
                    <span>IVA (19%):</span>
                    <span>$" . number_format($iva, 2) . "</span>
                </div>
                <div class='total-row final-total'>
                    <span>TOTAL A PAGAR:</span>
                    <span>$" . number_format($total_con_iva, 2) . "</span>
                </div>
            </div>

            <div style='margin-top: 40px; background: #f0f8ff; padding: 15px; border-radius: 5px;'>
                <h4>💳 Información de Pago</h4>
                <p><strong>Banco:</strong> Banco de Prueba<br>
                <strong>Cuenta Corriente:</strong> 123-456789-01<br>
                <strong>Beneficiario:</strong> TALLER PHP AVANZADO S.A.S</p>
            </div>

            <div class='footer'>
                <p>Gracias por su confianza. Esta factura fue generada electrónicamente.</p>
                <p>Para cualquier consulta, contáctenos al +57 (1) 123-4567</p>
            </div>
        </body>
        </html>";
    }

    /**
     * Genera plantilla HTML para dashboard
     */
    private function generarPlantillaDashboard(array $kpis, array $empleados, array $ventas, array $proyecciones): string
    {
        $fecha_actual = date('d/m/Y H:i');

        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; margin: 15px; color: #333; font-size: 12px; }
                .header { text-align: center; border-bottom: 3px solid #667eea; padding-bottom: 15px; margin-bottom: 20px; }
                .company-logo { font-size: 18px; font-weight: bold; color: #667eea; }
                .kpis-grid { display: flex; justify-content: space-around; margin: 20px 0; }
                .kpi-card { text-align: center; background: #f8f9ff; padding: 15px; border-radius: 5px; border: 1px solid #667eea; flex: 1; margin: 0 5px; }
                .kpi-value { font-size: 16px; font-weight: bold; color: #667eea; }
                .kpi-label { font-size: 10px; color: #555; }
                .section { margin: 20px 0; background: #f9f9f9; padding: 15px; border-radius: 5px; }
                .section-title { font-size: 14px; font-weight: bold; color: #2d3748; margin-bottom: 10px; }
                .metrics-row { display: flex; justify-content: space-between; margin: 10px 0; }
                .metric { text-align: center; }
                .metric-value { font-weight: bold; color: #667eea; }
                .footer { text-align: center; margin-top: 30px; font-size: 10px; color: #666; }
            </style>
        </head>
        <body>
            <div class='header'>
                <div class='company-logo'>🏢 TALLER PHP AVANZADO S.A.S</div>
                <h2>📊 DASHBOARD EJECUTIVO</h2>
                <p>Reporte generado el: {$fecha_actual}</p>
            </div>

            <div class='kpis-grid'>
                <div class='kpi-card'>
                    <div class='kpi-value'>$" . number_format($kpis['utilidad_proyectada'] ?? 0, 0) . "</div>
                    <div class='kpi-label'>Utilidad Proyectada</div>
                </div>
                <div class='kpi-card'>
                    <div class='kpi-value'>" . number_format($kpis['roi_empresa'] ?? 0, 1) . "%</div>
                    <div class='kpi-label'>ROI Empresarial</div>
                </div>
                <div class='kpi-card'>
                    <div class='kpi-value'>$" . number_format($kpis['ingresos_por_empleado'] ?? 0, 0) . "</div>
                    <div class='kpi-label'>Ingresos/Empleado</div>
                </div>
                <div class='kpi-card'>
                    <div class='kpi-value'>" . number_format($kpis['margen_utilidad'] ?? 0, 1) . "%</div>
                    <div class='kpi-label'>Margen Utilidad</div>
                </div>
            </div>

            <div class='section'>
                <div class='section-title'>👥 Análisis de Talento Humano</div>
                <div class='metrics-row'>
                    <div class='metric'>
                        <div class='metric-value'>" . ($empleados['total'] ?? 0) . "</div>
                        <div>Total Empleados</div>
                    </div>
                    <div class='metric'>
                        <div class='metric-value'>$" . number_format($empleados['salario_promedio'] ?? 0, 0) . "</div>
                        <div>Salario Promedio</div>
                    </div>
                    <div class='metric'>
                        <div class='metric-value'>$" . number_format($empleados['nomina_mensual'] ?? 0, 0) . "</div>
                        <div>Nómina Mensual</div>
                    </div>
                </div>
            </div>

            <div class='section'>
                <div class='section-title'>🛒 Análisis de Ventas</div>
                <div class='metrics-row'>
                    <div class='metric'>
                        <div class='metric-value'>" . ($ventas['total_transacciones'] ?? 0) . "</div>
                        <div>Total Ventas</div>
                    </div>
                    <div class='metric'>
                        <div class='metric-value'>$" . number_format($ventas['total_ventas'] ?? 0, 0) . "</div>
                        <div>Ingresos (6 meses)</div>
                    </div>
                    <div class='metric'>
                        <div class='metric-value'>$" . number_format($ventas['venta_promedio'] ?? 0, 0) . "</div>
                        <div>Ticket Promedio</div>
                    </div>
                </div>
            </div>

            <div class='section'>
                <div class='section-title'>📈 Proyecciones Financieras</div>
                <div class='metrics-row'>
                    <div class='metric'>
                        <div class='metric-value'>$" . number_format($proyecciones['ingresos_anuales'] ?? 0, 0) . "</div>
                        <div>Ingresos Proyectados</div>
                    </div>
                    <div class='metric'>
                        <div class='metric-value'>$" . number_format($proyecciones['gastos_nomina'] ?? 0, 0) . "</div>
                        <div>Gastos Nómina</div>
                    </div>
                    <div class='metric'>
                        <div class='metric-value'>" . number_format($proyecciones['crecimiento'] ?? 0, 1) . "%</div>
                        <div>Crecimiento Mensual</div>
                    </div>
                </div>
            </div>

            <div class='footer'>
                <p>Dashboard ejecutivo generado automáticamente por el Sistema de Gestión Empresarial</p>
                <p>Taller PHP Avanzado - " . date('Y') . " | Documento confidencial y de uso interno</p>
            </div>
        </body>
        </html>";
    }

    /**
     * Obtiene el nombre del mes en español
     */
    private function obtenerNombreMes(int $numero_mes): string
    {
        $meses = [
            1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
            5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
            9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
        ];
        
        return $meses[$numero_mes] ?? 'mes';
    }

    /**
     * Generar reporte de empleados
     */
    public function generarReporteEmpleados(array $datos): void
    {
        $html = $this->generarHTMLReporteEmpleados($datos);
        $this->generarPDF($html, "Reporte_Empleados_" . date('Y-m-d') . ".pdf");
    }

    /**
     * Generar reporte de ventas
     */
    public function generarReporteVentas(array $datos): void
    {
        $html = $this->generarHTMLReporteVentas($datos);
        $this->generarPDF($html, "Reporte_Ventas_" . date('Y-m-d') . ".pdf");
    }

    /**
     * Generar reporte financiero
     */
    public function generarReporteFinanciero(array $datos): void
    {
        $html = $this->generarHTMLReporteFinanciero($datos);
        $this->generarPDF($html, "Reporte_Financiero_" . date('Y-m-d') . ".pdf");
    }

    /**
     * Generar PDF con nombre personalizado
     */
    private function generarPDF(string $html, string $nombre_archivo): void
    {
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'portrait');
        $this->dompdf->render();
        
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $nombre_archivo . '"');
        header('Content-Length: ' . strlen($this->dompdf->output()));
        echo $this->dompdf->output();
    }

    /**
     * Generar HTML para reporte de empleados
     */
    private function generarHTMLReporteEmpleados(array $datos): string
    {
        $empleadosHTML = '';
        foreach ($datos['empleados'] as $index => $empleado) {
            $salarioFormateado = number_format($empleado['salario'], 0, ',', '.');
            $empleadosHTML .= "
                <tr style='background: " . ($index % 2 == 0 ? '#f8f9fa' : 'white') . ";'>
                    <td style='padding: 12px; border: 1px solid #dee2e6;'>{$empleado['nombre']}</td>
                    <td style='padding: 12px; border: 1px solid #dee2e6;'>{$empleado['cargo']}</td>
                    <td style='padding: 12px; border: 1px solid #dee2e6; text-align: right;'>$" . $salarioFormateado . "</td>
                    <td style='padding: 12px; border: 1px solid #dee2e6; text-align: center;'>{$empleado['fecha_ingreso']}</td>
                </tr>";
        }

        $promedioSalario = number_format($datos['promedio_salario'], 0, ',', '.');

        return "
        <style>
            body { 
                font-family: Arial, sans-serif; 
                margin: 30px;
                color: #333;
            }
            .header {
                text-align: center;
                background: linear-gradient(135deg, #667eea, #764ba2);
                color: white;
                padding: 30px;
                border-radius: 10px;
                margin-bottom: 30px;
            }
            .info-box {
                background: #f8f9fa;
                padding: 20px;
                border-radius: 8px;
                margin: 20px 0;
                border-left: 5px solid #667eea;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin: 20px 0;
            }
            th {
                background: #667eea;
                color: white;
                padding: 15px;
                text-align: left;
                border: 1px solid #dee2e6;
            }
            .summary {
                background: #e3f2fd;
                padding: 20px;
                border-radius: 8px;
                margin-top: 30px;
            }
        </style>
        
        <div class='header'>
            <h1>📊 {$datos['titulo']}</h1>
            <p style='font-size: 18px; margin: 0;'>Reporte generado el: {$datos['fecha']}</p>
        </div>

        <div class='info-box'>
            <h3>📋 Resumen Ejecutivo</h3>
            <p><strong>Total de empleados:</strong> {$datos['total_empleados']}</p>
            <p><strong>Salario promedio:</strong> $" . $promedioSalario . "</p>
            <p><strong>Fecha del reporte:</strong> {$datos['fecha']}</p>
        </div>

        <h2>👥 Listado de Empleados</h2>
        <table>
            <thead>
                <tr>
                    <th>Nombre Completo</th>
                    <th>Cargo</th>
                    <th>Salario</th>
                    <th>Fecha de Ingreso</th>
                </tr>
            </thead>
            <tbody>
                {$empleadosHTML}
            </tbody>
        </table>

        <div class='summary'>
            <h3>📈 Estadísticas Generales</h3>
            <ul>
                <li><strong>Empleados activos:</strong> {$datos['total_empleados']}</li>
                <li><strong>Salario promedio:</strong> $" . $promedioSalario . "</li>
                <li><strong>Nómina total aproximada:</strong> $" . number_format(array_sum(array_column($datos['empleados'], 'salario')), 0, ',', '.') . "</li>
            </ul>
        </div>";
    }

    /**
     * Generar HTML para reporte de ventas
     */
    private function generarHTMLReporteVentas(array $datos): string
    {
        $ventasHTML = '';
        foreach ($datos['ventas'] as $index => $venta) {
            $totalFormateado = number_format($venta['total'], 0, ',', '.');
            $precioFormateado = number_format($venta['precio_unitario'], 0, ',', '.');
            $ventasHTML .= "
                <tr style='background: " . ($index % 2 == 0 ? '#f8f9fa' : 'white') . ";'>
                    <td style='padding: 12px; border: 1px solid #dee2e6;'>{$venta['fecha']}</td>
                    <td style='padding: 12px; border: 1px solid #dee2e6;'>{$venta['cliente']}</td>
                    <td style='padding: 12px; border: 1px solid #dee2e6;'>{$venta['producto']}</td>
                    <td style='padding: 12px; border: 1px solid #dee2e6; text-align: center;'>{$venta['cantidad']}</td>
                    <td style='padding: 12px; border: 1px solid #dee2e6; text-align: right;'>$" . $precioFormateado . "</td>
                    <td style='padding: 12px; border: 1px solid #dee2e6; text-align: right; font-weight: bold;'>$" . $totalFormateado . "</td>
                </tr>";
        }

        $ingresosFormateados = number_format($datos['ingresos_totales'], 0, ',', '.');

        return "
        <style>
            body { 
                font-family: Arial, sans-serif; 
                margin: 30px;
                color: #333;
            }
            .header {
                text-align: center;
                background: linear-gradient(135deg, #48bb78, #38a169);
                color: white;
                padding: 30px;
                border-radius: 10px;
                margin-bottom: 30px;
            }
            .info-box {
                background: #f0fff4;
                padding: 20px;
                border-radius: 8px;
                margin: 20px 0;
                border-left: 5px solid #48bb78;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin: 20px 0;
                font-size: 14px;
            }
            th {
                background: #48bb78;
                color: white;
                padding: 15px 8px;
                text-align: left;
                border: 1px solid #dee2e6;
            }
            .summary {
                background: #e6fffa;
                padding: 20px;
                border-radius: 8px;
                margin-top: 30px;
            }
        </style>
        
        <div class='header'>
            <h1>📈 {$datos['titulo']}</h1>
            <p style='font-size: 18px; margin: 0;'>Periodo: {$datos['periodo']}</p>
            <p style='font-size: 16px; margin: 0;'>Generado el: {$datos['fecha']}</p>
        </div>

        <div class='info-box'>
            <h3>💰 Resumen de Ventas</h3>
            <p><strong>Total de transacciones:</strong> {$datos['total_ventas']}</p>
            <p><strong>Ingresos totales:</strong> $" . $ingresosFormateados . "</p>
            <p><strong>Promedio por venta:</strong> $" . number_format($datos['ingresos_totales'] / $datos['total_ventas'], 0, ',', '.') . "</p>
        </div>

        <h2>🛒 Detalle de Ventas</h2>
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Producto/Servicio</th>
                    <th>Cant.</th>
                    <th>Precio Unit.</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                {$ventasHTML}
            </tbody>
        </table>

        <div class='summary'>
            <h3>📊 Análisis de Resultados</h3>
            <ul>
                <li><strong>Ventas procesadas:</strong> {$datos['total_ventas']} transacciones</li>
                <li><strong>Ingresos generados:</strong> $" . $ingresosFormateados . "</li>
                <li><strong>Ticket promedio:</strong> $" . number_format($datos['ingresos_totales'] / $datos['total_ventas'], 0, ',', '.') . "</li>
                <li><strong>Periodo analizado:</strong> {$datos['periodo']}</li>
            </ul>
        </div>";
    }

    /**
     * Generar HTML para reporte financiero
     */
    private function generarHTMLReporteFinanciero(array $datos): string
    {
        $totalIngresos = array_sum($datos['ingresos']);
        $totalGastos = array_sum($datos['gastos']);
        
        $ingresosHTML = '';
        $gastosHTML = '';
        
        foreach ($datos['ingresos'] as $mes => $ingreso) {
            $ingresosHTML .= "
                <tr>
                    <td style='padding: 10px; border: 1px solid #dee2e6; text-transform: capitalize;'>{$mes}</td>
                    <td style='padding: 10px; border: 1px solid #dee2e6; text-align: right; color: #48bb78; font-weight: bold;'>$" . number_format($ingreso, 0, ',', '.') . "</td>
                </tr>";
        }
        
        foreach ($datos['gastos'] as $mes => $gasto) {
            $gastosHTML .= "
                <tr>
                    <td style='padding: 10px; border: 1px solid #dee2e6; text-transform: capitalize;'>{$mes}</td>
                    <td style='padding: 10px; border: 1px solid #dee2e6; text-align: right; color: #f56565; font-weight: bold;'>$" . number_format($gasto, 0, ',', '.') . "</td>
                </tr>";
        }

        return "
        <style>
            body { 
                font-family: Arial, sans-serif; 
                margin: 30px;
                color: #333;
            }
            .header {
                text-align: center;
                background: linear-gradient(135deg, #4299e1, #3182ce);
                color: white;
                padding: 30px;
                border-radius: 10px;
                margin-bottom: 30px;
            }
            .kpi-box {
                display: inline-block;
                width: 30%;
                background: #f7fafc;
                padding: 20px;
                border-radius: 8px;
                margin: 10px 1%;
                border-left: 5px solid #4299e1;
                text-align: center;
            }
            table {
                width: 48%;
                border-collapse: collapse;
                margin: 20px 1%;
                display: inline-table;
                vertical-align: top;
            }
            th {
                background: #4299e1;
                color: white;
                padding: 15px;
                text-align: left;
                border: 1px solid #dee2e6;
            }
            .summary {
                background: #ebf8ff;
                padding: 30px;
                border-radius: 8px;
                margin-top: 30px;
                text-align: center;
            }
        </style>
        
        <div class='header'>
            <h1>💼 {$datos['titulo']}</h1>
            <p style='font-size: 18px; margin: 0;'>Periodo: {$datos['periodo']}</p>
            <p style='font-size: 16px; margin: 0;'>Generado el: {$datos['fecha']}</p>
        </div>

        <div style='text-align: center; margin: 30px 0;'>
            <div class='kpi-box'>
                <h3 style='color: #48bb78; margin: 0;'>$" . number_format($totalIngresos, 0, ',', '.') . "</h3>
                <p style='margin: 5px 0;'>Ingresos Totales</p>
            </div>
            
            <div class='kpi-box'>
                <h3 style='color: #f56565; margin: 0;'>$" . number_format($totalGastos, 0, ',', '.') . "</h3>
                <p style='margin: 5px 0;'>Gastos Totales</p>
            </div>
            
            <div class='kpi-box'>
                <h3 style='color: #4299e1; margin: 0;'>{$datos['margen_utilidad']}%</h3>
                <p style='margin: 5px 0;'>Margen de Utilidad</p>
            </div>
        </div>

        <div style='text-align: center;'>
            <table>
                <thead>
                    <tr><th colspan='2' style='text-align: center; background: #48bb78;'>💰 INGRESOS POR MES</th></tr>
                    <tr><th>Mes</th><th>Ingresos</th></tr>
                </thead>
                <tbody>{$ingresosHTML}</tbody>
            </table>

            <table>
                <thead>
                    <tr><th colspan='2' style='text-align: center; background: #f56565;'>💸 GASTOS POR MES</th></tr>
                    <tr><th>Mes</th><th>Gastos</th></tr>
                </thead>
                <tbody>{$gastosHTML}</tbody>
            </table>
        </div>

        <div class='summary'>
            <h2>📈 Resumen Ejecutivo</h2>
            <div style='text-align: left; max-width: 600px; margin: 0 auto;'>
                <p><strong>📊 Utilidad Bruta:</strong> $" . number_format($datos['utilidad_bruta'], 0, ',', '.') . "</p>
                <p><strong>📈 Margen de Utilidad:</strong> {$datos['margen_utilidad']}%</p>
                <p><strong>💰 Ingresos Promedio Mensual:</strong> $" . number_format($totalIngresos / 3, 0, ',', '.') . "</p>
                <p><strong>💸 Gastos Promedio Mensual:</strong> $" . number_format($totalGastos / 3, 0, ',', '.') . "</p>
                <p><strong>🎯 Rendimiento:</strong> " . ($datos['margen_utilidad'] > 30 ? "Excelente" : ($datos['margen_utilidad'] > 20 ? "Bueno" : "Mejorable")) . "</p>
            </div>
        </div>";
    }
}
