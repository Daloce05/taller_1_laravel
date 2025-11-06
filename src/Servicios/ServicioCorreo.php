<?php

declare(strict_types=1);

namespace TallerPHP\Servicios;

use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Address;

/**
 * Servicio de Envío de Correos Electrónicos usando Symfony Mailer
 * 
 * Implementa funcionalidades avanzadas de envío de correos para:
 * - Notificaciones de empleados
 * - Reportes de ventas
 * - Alertas del sistema
 * - Comunicaciones empresariales
 */
class ServicioCorreo
{
    private Mailer $mailer;
    private string $remitente_email;
    private string $remitente_nombre;

    public function __construct(
        string $smtp_host = 'smtp.gmail.com',
        int $smtp_port = 587,
        string $smtp_usuario = '',
        string $smtp_password = '',
        string $remitente_email = 'sistema@tallerphp.com',
        string $remitente_nombre = 'Sistema Taller PHP'
    ) {
        // Configurar transporte SMTP
        $dsn = sprintf(
            'smtp://%s:%s@%s:%d',
            urlencode($smtp_usuario),
            urlencode($smtp_password),
            $smtp_host,
            $smtp_port
        );

        $transport = Transport::fromDsn($dsn);
        $this->mailer = new Mailer($transport);
        $this->remitente_email = $remitente_email;
        $this->remitente_nombre = $remitente_nombre;
    }

    /**
     * Envía correo de bienvenida a un nuevo empleado
     */
    public function enviarBienvenidaEmpleado(
        string $email_empleado,
        string $nombre_empleado,
        string $departamento,
        float $salario
    ): bool {
        try {
            $email = (new Email())
                ->from(new Address($this->remitente_email, $this->remitente_nombre))
                ->to(new Address($email_empleado, $nombre_empleado))
                ->subject('🎉 ¡Bienvenido al equipo de ' . $departamento . '!')
                ->html($this->generarPlantillaBienvenida($nombre_empleado, $departamento, $salario));

            $this->mailer->send($email);
            return true;
        } catch (\Exception $e) {
            error_log("Error enviando correo de bienvenida: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Envía reporte mensual de ventas por correo
     */
    public function enviarReporteVentas(
        string $email_destinatario,
        string $nombre_destinatario,
        array $resumen_ventas,
        string $periodo
    ): bool {
        try {
            $email = (new Email())
                ->from(new Address($this->remitente_email, $this->remitente_nombre))
                ->to(new Address($email_destinatario, $nombre_destinatario))
                ->subject('📊 Reporte de Ventas - ' . $periodo)
                ->html($this->generarPlantillaReporteVentas($nombre_destinatario, $resumen_ventas, $periodo));

            $this->mailer->send($email);
            return true;
        } catch (\Exception $e) {
            error_log("Error enviando reporte de ventas: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Envía alerta de objetivo cumplido
     */
    public function enviarAlertaObjetivo(
        string $email_empleado,
        string $nombre_empleado,
        string $tipo_objetivo,
        float $valor_logrado,
        float $meta_objetivo
    ): bool {
        try {
            $porcentaje = ($valor_logrado / $meta_objetivo) * 100;
            
            $email = (new Email())
                ->from(new Address($this->remitente_email, $this->remitente_nombre))
                ->to(new Address($email_empleado, $nombre_empleado))
                ->subject('🎯 ¡Objetivo Cumplido! - ' . $tipo_objetivo)
                ->html($this->generarPlantillaObjetivo($nombre_empleado, $tipo_objetivo, $valor_logrado, $meta_objetivo, $porcentaje));

            $this->mailer->send($email);
            return true;
        } catch (\Exception $e) {
            error_log("Error enviando alerta de objetivo: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Envía notificación de cálculo de salario
     */
    public function enviarNotificacionSalario(
        string $email_empleado,
        string $nombre_empleado,
        array $detalles_salario,
        string $periodo
    ): bool {
        try {
            $email = (new Email())
                ->from(new Address($this->remitente_email, $this->remitente_nombre))
                ->to(new Address($email_empleado, $nombre_empleado))
                ->subject('💰 Liquidación de Salario - ' . $periodo)
                ->html($this->generarPlantillaSalario($nombre_empleado, $detalles_salario, $periodo));

            $this->mailer->send($email);
            return true;
        } catch (\Exception $e) {
            error_log("Error enviando notificación de salario: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Genera plantilla HTML para correo de bienvenida
     */
    private function generarPlantillaBienvenida(string $nombre, string $departamento, float $salario): string
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
                .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }
                .content { padding: 30px; }
                .highlight { background: #f8f9ff; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #667eea; }
                .footer { background: #f8f9fa; padding: 20px; text-align: center; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🎉 ¡Bienvenido al Equipo!</h1>
                </div>
                <div class='content'>
                    <h2>Hola {$nombre},</h2>
                    <p>Es un placer darte la bienvenida a nuestro equipo. Te hemos asignado al departamento de <strong>{$departamento}</strong>.</p>
                    
                    <div class='highlight'>
                        <h3>📋 Detalles de tu Posición:</h3>
                        <ul>
                            <li><strong>Departamento:</strong> {$departamento}</li>
                            <li><strong>Salario:</strong> $" . number_format($salario, 2) . " COP</li>
                            <li><strong>Fecha de inicio:</strong> " . date('d/m/Y') . "</li>
                        </ul>
                    </div>

                    <p>Esperamos que tu experiencia con nosotros sea enriquecedora y exitosa. ¡Bienvenido a la familia!</p>
                    
                    <p>Saludos cordiales,<br><strong>Equipo de Recursos Humanos</strong></p>
                </div>
                <div class='footer'>
                    <p>Este es un correo automático del Sistema Taller PHP Avanzado</p>
                </div>
            </div>
        </body>
        </html>";
    }

    /**
     * Genera plantilla HTML para reporte de ventas
     */
    private function generarPlantillaReporteVentas(string $nombre, array $resumen, string $periodo): string
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
                .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); color: white; padding: 30px; text-align: center; }
                .content { padding: 30px; }
                .metrics { display: flex; justify-content: space-between; margin: 20px 0; }
                .metric { text-align: center; padding: 15px; background: #f8f9ff; border-radius: 5px; flex: 1; margin: 0 5px; }
                .metric-value { font-size: 24px; font-weight: bold; color: #667eea; }
                .metric-label { font-size: 12px; color: #666; text-transform: uppercase; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>📊 Reporte de Ventas</h1>
                    <h2>{$periodo}</h2>
                </div>
                <div class='content'>
                    <p>Estimado/a {$nombre},</p>
                    <p>Te presentamos el resumen de ventas del período {$periodo}:</p>
                    
                    <div class='metrics'>
                        <div class='metric'>
                            <div class='metric-value'>" . ($resumen['total_transacciones'] ?? 0) . "</div>
                            <div class='metric-label'>Ventas Totales</div>
                        </div>
                        <div class='metric'>
                            <div class='metric-value'>$" . number_format($resumen['total_ventas'] ?? 0, 0) . "</div>
                            <div class='metric-label'>Ingresos</div>
                        </div>
                        <div class='metric'>
                            <div class='metric-value'>$" . number_format($resumen['venta_promedio'] ?? 0, 0) . "</div>
                            <div class='metric-label'>Ticket Promedio</div>
                        </div>
                    </div>

                    <p>¡Excelente trabajo del equipo de ventas!</p>
                    
                    <p>Saludos,<br><strong>Departamento de Análisis</strong></p>
                </div>
            </div>
        </body>
        </html>";
    }

    /**
     * Genera plantilla HTML para alerta de objetivo
     */
    private function generarPlantillaObjetivo(string $nombre, string $tipo, float $valor, float $meta, float $porcentaje): string
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
                .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #f6ad55 0%, #ed8936 100%); color: white; padding: 30px; text-align: center; }
                .content { padding: 30px; }
                .achievement { background: #fff5ee; padding: 20px; border-radius: 10px; text-align: center; margin: 20px 0; border: 2px solid #f6ad55; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🎯 ¡Objetivo Cumplido!</h1>
                </div>
                <div class='content'>
                    <p>¡Felicidades {$nombre}!</p>
                    <p>Has cumplido exitosamente tu objetivo de <strong>{$tipo}</strong>.</p>
                    
                    <div class='achievement'>
                        <h2>🏆 Logro Alcanzado</h2>
                        <p><strong>Valor logrado:</strong> $" . number_format($valor, 2) . "</p>
                        <p><strong>Meta establecida:</strong> $" . number_format($meta, 2) . "</p>
                        <p><strong>Porcentaje de cumplimiento:</strong> " . number_format($porcentaje, 1) . "%</p>
                    </div>

                    <p>¡Sigue así! Tu dedicación y esfuerzo son fundamentales para el éxito del equipo.</p>
                    
                    <p>Saludos,<br><strong>Gerencia General</strong></p>
                </div>
            </div>
        </body>
        </html>";
    }

    /**
     * Genera plantilla HTML para notificación de salario
     */
    private function generarPlantillaSalario(string $nombre, array $detalles, string $periodo): string
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
                .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%); color: white; padding: 30px; text-align: center; }
                .content { padding: 30px; }
                .salary-detail { background: #f7fafc; padding: 15px; margin: 10px 0; border-radius: 5px; display: flex; justify-content: space-between; }
                .total { background: #667eea; color: white; padding: 15px; border-radius: 5px; display: flex; justify-content: space-between; font-weight: bold; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>💰 Liquidación de Salario</h1>
                    <h2>{$periodo}</h2>
                </div>
                <div class='content'>
                    <p>Estimado/a {$nombre},</p>
                    <p>A continuación encontrarás el detalle de tu liquidación salarial:</p>
                    
                    <div class='salary-detail'>
                        <span>Salario básico:</span>
                        <span>$" . number_format($detalles['salario_basico'] ?? 0, 2) . "</span>
                    </div>
                    
                    " . (isset($detalles['valor_horas_extra']) && $detalles['valor_horas_extra'] > 0 ? "
                    <div class='salary-detail'>
                        <span>Horas extra:</span>
                        <span>$" . number_format($detalles['valor_horas_extra'], 2) . "</span>
                    </div>" : "") . "
                    
                    " . (isset($detalles['auxilio_transporte']) && $detalles['auxilio_transporte'] > 0 ? "
                    <div class='salary-detail'>
                        <span>Auxilio de transporte:</span>
                        <span>$" . number_format($detalles['auxilio_transporte'], 2) . "</span>
                    </div>" : "") . "
                    
                    <div class='salary-detail'>
                        <span>Descuento salud (4%):</span>
                        <span>-$" . number_format($detalles['descuentos']['salud'] ?? 0, 2) . "</span>
                    </div>
                    
                    <div class='salary-detail'>
                        <span>Descuento pensión (4%):</span>
                        <span>-$" . number_format($detalles['descuentos']['pension'] ?? 0, 2) . "</span>
                    </div>
                    
                    <div class='total'>
                        <span>SALARIO NETO:</span>
                        <span>$" . number_format($detalles['salario_neto'] ?? 0, 2) . "</span>
                    </div>

                    <p>Si tienes alguna consulta sobre tu liquidación, no dudes en contactar al departamento de Nómina.</p>
                    
                    <p>Saludos,<br><strong>Departamento de Nómina</strong></p>
                </div>
            </div>
        </body>
        </html>";
    }

    /**
     * Método para configurar credenciales SMTP en tiempo de ejecución
     */
    public function configurarSMTP(string $host, int $puerto, string $usuario, string $password): void
    {
        $dsn = sprintf('smtp://%s:%s@%s:%d', urlencode($usuario), urlencode($password), $host, $puerto);
        $transport = Transport::fromDsn($dsn);
        $this->mailer = new Mailer($transport);
    }

    /**
     * Envía un correo personalizado
     */
    public function enviarCorreoPersonalizado(
        string $destinatario_email,
        string $destinatario_nombre,
        string $asunto,
        string $contenido_html,
        array $adjuntos = []
    ): bool {
        try {
            $email = (new Email())
                ->from(new Address($this->remitente_email, $this->remitente_nombre))
                ->to(new Address($destinatario_email, $destinatario_nombre))
                ->subject($asunto)
                ->html($contenido_html);

            // Agregar archivos adjuntos si se proporcionan
            foreach ($adjuntos as $archivo) {
                if (file_exists($archivo)) {
                    $email->attachFromPath($archivo);
                }
            }

            $this->mailer->send($email);
            return true;
        } catch (\Exception $e) {
            error_log("Error enviando correo personalizado: " . $e->getMessage());
            return false;
        }
    }
}
