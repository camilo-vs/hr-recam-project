<?php
namespace App\Controllers;

require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class pdf_controller
{
    public function formatearFecha($fecha)
    {
        if (empty($fecha)) {
            return '';
        }
        // Lista de posibles formatos
        $formatos = [
            'd-m-Y H:i:s',
            'Y-m-d',         // ej: 2025-04-09
            'Y-m-d H:i:s',   // ej: 2025-04-09 14:00:00
            'd/m/Y H:i:s',   // ej: 13/04/2019 13:52:41
            'd/m/Y'          // ej: 13/04/2019
        ];

        foreach ($formatos as $formato) {
            $dt = \DateTime::createFromFormat($formato, $fecha);
            if ($dt !== false) {
                return $dt->format('d/m/Y');
            }
        }

        return ''; // Si ningún formato fue válido
    }

    private function generarPdfConDompdf($html, $nombreArchivo)
    {
        // Configurar opciones de DomPDF
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Enviar el PDF al navegador
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
        echo $dompdf->output();
        exit;
    }

    public function generarPDF()
    {
        // Recoger datos del POST
        $datos = $_POST;
        $dias_disponibles_restantes = 0;

        if (
            isset($datos['dias_disponibles'], $datos['dias_solicitados']) &&
            is_numeric($datos['dias_disponibles']) && is_numeric($datos['dias_solicitados'])
        ) {
            $dias_disponibles_restantes = $datos['dias_disponibles'] - $datos['dias_solicitados'];
        }

        // Extraer datos con valores por defecto
        $datosCompletos = [
            'requestId' => $datos['id'] ?? '',
            'fecha_solicitud_dia' => $datos['fecha_solicitud_dia'] ?? '',
            'fecha_solicitud_mes' => $datos['fecha_solicitud_mes'] ?? '',
            'fecha_solicitud_anio' => $datos['fecha_solicitud_anio'] ?? '',

            'nombre_empleado' => $datos['nombre_empleado'] ?? '',
            'no_empleado' => $datos['no_empleado'] ?? '',
            'departamento' => strtoupper($datos['departamento'] ?? ''),
            'tiempo_servicio_anio' => $datos['tiempo_servicio_anio'] ?? '',
            'tiempo_servicio_mes' => $datos['tiempo_servicio_mes'] ?? '',

            'fecha_ingreso_dia' => $datos['fecha_ingreso_dia'] ?? '',
            'fecha_ingreso_mes' => $datos['fecha_ingreso_mes'] ?? '',
            'fecha_ingreso_anio' => $datos['fecha_ingreso_anio'] ?? '',

            'dias_disponibles' => $dias_disponibles_restantes,
            'dias_corresponden' => $datos['dias_corresponden'] ?? '',
            'dias_solicitados' => $datos['dias_solicitados'] ?? '',

            'fecha_desde_dia' => $datos['fecha_desde_dia'] ?? '',
            'fecha_desde_mes' => $datos['fecha_desde_mes'] ?? '',
            'fecha_desde_anio' => $datos['fecha_desde_anio'] ?? '',

            'fecha_hasta_dia' => $datos['fecha_hasta_dia'] ?? '',
            'fecha_hasta_mes' => $datos['fecha_hasta_mes'] ?? '',
            'fecha_hasta_anio' => $datos['fecha_hasta_anio'] ?? '',

            'fecha_regreso_dia' => $datos['fecha_regreso_dia'] ?? '',
            'fecha_regreso_mes' => $datos['fecha_regreso_mes'] ?? '',
            'fecha_regreso_anio' => $datos['fecha_regreso_anio'] ?? ''
        ];

        // Capturar HTML de la plantilla
        ob_start();
        extract($datosCompletos);
        include __DIR__ . '/../vistas/PDF/pdf.html';
        $html = ob_get_clean();

        // Generar nombre del archivo
        $nombreArchivo = 'solicitud_vacaciones_' . $datosCompletos['no_empleado'] . '.pdf';

        // Generar PDF con DomPDF
        $this->generarPdfConDompdf($html, $nombreArchivo);
    }
    private function formatearConHora($fecha)
    {
        if (!$fecha)
            return '';

        // Intenta crear el objeto DateTime desde el formato ISO 8601 (ej. 2025-07-10T10:04)
        try {
            $dt = new \DateTime($fecha);
            return $dt->format('d/m/Y h:i A'); // Formato con AM/PM
        } catch (\Exception $e) {
            return '';
        }
    }
    public function generarPDFI()
    {
        // Recoger datos del POST
        $datos = $_POST;

        // Extraer datos con valores por defecto
        $datosCompletos = [
            'fecha_solicitud' => $this->formatearFecha($datos['fecha_solicitud']) ?? date('d/m/Y'),
            'fecha_solicitada' => $this->formatearConHora($datos['fecha_solicitada']) ?? '',
            'nombre_empleado' => $datos['nombre_empleado'] ?? '',
            'no_empleado' => $datos['no_empleado'] ?? '',
            'departamento' => strtoupper($datos['departamento'] ?? ''),
            'motivo' => strtoupper($datos['motivo_salida'] ?? '')
        ];

        // Capturar HTML de la plantilla
        ob_start();
        extract($datosCompletos);
        include __DIR__ . '/../vistas/PDF/pdfI.html';
        $html = ob_get_clean();

        // Generar nombre del archivo
        $nombreArchivo = 'solicitud_I_' . $datosCompletos['no_empleado'] . '.pdf';

        // Generar PDF con DomPDF
        $this->generarPdfConDompdf($html, $nombreArchivo);
    }

    public function generarPDFS()
    {
        // Recoger datos del POST
        $datos = $_POST;

        // Extraer datos con valores por defecto
        $datosCompletos = [
            'fecha_solicitud' => $this->formatearFecha($datos['fecha_solicitud']) ?? date('d/m/Y'),
            'fecha_solicitada' => $this->formatearConHora($datos['fecha_solicitada']),
            'nombre_empleado' => $datos['nombre_empleado'] ?? '',
            'no_empleado' => $datos['no_empleado'] ?? '',
            'departamento' => strtoupper($datos['departamento'] ?? ''),
            'checkRegreso_salida' => $datos['checkRegreso_salida'] ?? '',
            'horaRegreso_salida' => $datos['horaRegreso_salida'] ?? '',
            'motivo_salida' => $datos['motivo_salida'] ?? '',
            'hora_regreso' => !empty($datos['horaRegreso_salida'])
                ? date('h:i A', strtotime($datos['horaRegreso_salida']))
                : ''
        ];
        // Capturar HTML de la plantilla
        ob_start();
        extract($datosCompletos);
        include __DIR__ . '/../vistas/PDF/pdfS.html';
        $html = ob_get_clean();

        // Generar nombre del archivo
        $nombreArchivo = 'solicitud_S_' . $datosCompletos['no_empleado'] . '.pdf';

        // Generar PDF con DomPDF
        $this->generarPdfConDompdf($html, $nombreArchivo);
    }

    public function generarContrato()
    {
        // Recoger datos del POST
        $datos = $_POST;

        // Función para convertir a mayúsculas con acentos (definida como closure)
        $aMayusculas = function ($texto) {
            return mb_strtoupper($texto, 'UTF-8');
        };

        // Procesar fecha de nacimiento
        $fechaNacimiento = \DateTime::createFromFormat('Y-m-d', $datos['fecha_nacimiento'] ?? '');
        $fechaContrato = \DateTime::createFromFormat('Y-m-d', $datos['fecha_contrato'] ?? '');

        $fechaFormateada = 'NO ESPECIFICADA';
        $edad = '';

        if ($fechaNacimiento) {
            // Formatear fecha (03 DE JUNIO DEL 2024)
            $meses = [
                'January' => 'ENERO',
                'February' => 'FEBRERO',
                'March' => 'MARZO',
                'April' => 'ABRIL',
                'May' => 'MAYO',
                'June' => 'JUNIO',
                'July' => 'JULIO',
                'August' => 'AGOSTO',
                'September' => 'SEPTIEMBRE',
                'October' => 'OCTUBRE',
                'November' => 'NOVIEMBRE',
                'December' => 'DICIEMBRE'
            ];
            $fechaContratoTemp = $fechaContrato->format('d \D\E F \D\E\L Y');
            $fechaContratoFormateada = str_replace(array_keys($meses), array_values($meses), $fechaContratoTemp);

            $fechaTemp = $fechaNacimiento->format('d \D\E F \D\E\L Y');
            $fechaFormateada = str_replace(array_keys($meses), array_values($meses), $fechaTemp);

            // Calcular edad
            $hoy = new \DateTime();
            $edad = $hoy->diff($fechaNacimiento)->y . ' años';
        }

        // Procesar actividades (convertir a array y limpiar)
        $actividades = $datos['actividades'] ?? [];
        if (is_string($actividades)) {
            $actividades = explode("\n", $actividades);
        }

        $actividades = array_filter($actividades, function ($item) {
            return !empty($item);
        });
        $txt_genero = '';

        if($datos['beneficiario_genero'] == 'H'){
            $txt_genero = 'el señor';
        }else{
             $txt_genero = 'la señora';
        }
        // Estructurar datos para la plantilla
        $datosCompletos = [
            'no_empleado' => $aMayusculas($datos['id'] ?? ''),
            'nombre_empleado' => $aMayusculas($datos['nombre'] ?? ''),
            'puesto' => $aMayusculas($datos['puesto'] ?? ''),
            'fecha_nacimiento' => $fechaFormateada,
            'fecha_contrato' => $fechaContratoFormateada,
            'edad' => $edad,
            'genero' => $aMayusculas($datos['genero'] ?? ''),
            'origen' => $aMayusculas($datos['origen'] ?? ''),
            'nacionalidad' => $aMayusculas($datos['nacionalidad'] ?? ''),
            'estado_civil' => $aMayusculas($datos['estado_civil'] ?? ''),
            'direccion' => $aMayusculas($datos['direccion'] ?? ''),
            'rfc' => $aMayusculas($datos['rfc'] ?? ''),
            'curp' => $aMayusculas($datos['curp'] ?? ''),
            'nss' => $aMayusculas($datos['nss'] ?? ''),
            'salario' => number_format($datos['salario'] ?? 0, 2, '.', ','),
            'salario_texto' => $aMayusculas($datos['texto_salario'] ?? ''),
            'beneficiario' => $aMayusculas($datos['beneficiario'] ?? ''),
            'beneficiario_genero' => $txt_genero,
            'actividades' => $actividades,
            'actividades_html' => empty($actividades) ? '' :
                '<OL><LI>' . implode('</LI><LI>', array_map('htmlspecialchars', $actividades)) . '</LI></OL>'
        ];

        // Generar PDF
        ob_start();
        extract($datosCompletos);
        include __DIR__ . '/../vistas/PDF/contrato.html';
        $html = ob_get_clean();

        $nombreArchivo = 'CONTRATO_' . $datosCompletos['no_empleado'] . '.PDF';
        $this->generarPdfConDompdf($html, $nombreArchivo);
    }
    public function generarContratoTemporal()
    {
        // Recoger datos del POST
        $datos = $_POST;

        // Función para convertir a mayúsculas con acentos (definida como closure)
        $aMayusculas = function ($texto) {
            return mb_strtoupper($texto, 'UTF-8');
        };

        // Procesar fecha de nacimiento
        $fechaNacimiento = \DateTime::createFromFormat('Y-m-d', $datos['fecha_nacimiento'] ?? '');
        $fechaContrato = \DateTime::createFromFormat('Y-m-d', $datos['fecha_contrato'] ?? '');

        $fechaFormateada = 'NO ESPECIFICADA';
        $edad = '';
        $fechaContratoFormateada = 'NO ESPECIFICADA';
        $fechaFinalContrato = 'NO ESPECIFICADA'; // Inicializar variable

        if ($fechaContrato) {
            // Formatear fecha del contrato (03 DE JUNIO DEL 2024)
            $meses = [
                'January' => 'ENERO',
                'February' => 'FEBRERO',
                'March' => 'MARZO',
                'April' => 'ABRIL',
                'May' => 'MAYO',
                'June' => 'JUNIO',
                'July' => 'JULIO',
                'August' => 'AGOSTO',
                'September' => 'SEPTIEMBRE',
                'October' => 'OCTUBRE',
                'November' => 'NOVIEMBRE',
                'December' => 'DICIEMBRE'
            ];

            // Formatear fecha de inicio del contrato
            $fechaContratoTemp = $fechaContrato->format('d \D\E F \D\E\L Y');
            $fechaContratoFormateada = str_replace(array_keys($meses), array_values($meses), $fechaContratoTemp);

            // Calcular fecha final del contrato (sumar 3 meses)
            $fechaFinal = clone $fechaContrato; // Clonar para no modificar la original
            $fechaFinal->modify('+30 days');
            // Formatear fecha final del contrato
            $fechaFinalTemp = $fechaFinal->format('d \D\E F \D\E\L Y');
            $fechaFinalContrato = str_replace(array_keys($meses), array_values($meses), $fechaFinalTemp);
        }

        if ($fechaNacimiento) {
            // Formatear fecha de nacimiento
            $fechaTemp = $fechaNacimiento->format('d \D\E F \D\E\L Y');
            $fechaFormateada = str_replace(array_keys($meses), array_values($meses), $fechaTemp);

            // Calcular edad
            $hoy = new \DateTime();
            $edad = $hoy->diff($fechaNacimiento)->y . ' años';
        }

        // Procesar actividades (convertir a array y limpiar)
        $actividades = $datos['actividades'] ?? [];
        if (is_string($actividades)) {
            $actividades = explode("\n", $actividades);
        }

        $actividades = array_filter($actividades, function ($item) {
            return !empty($item);
        });

        $txt_genero = '';

        if($datos['beneficiario_genero'] == 'H'){
            $txt_genero = 'el señor';
        }else{
             $txt_genero = 'la señora';
        }
        // Estructurar datos para la plantilla
        $datosCompletos = [
            'no_empleado' => $aMayusculas($datos['id'] ?? ''),
            'nombre_empleado' => $aMayusculas($datos['nombre'] ?? ''),
            'puesto' => $aMayusculas($datos['puesto'] ?? ''),
            'fecha_nacimiento' => $fechaFormateada,
            'fecha_contrato' => $fechaContratoFormateada,
            'fecha_final_contrato' => $fechaFinalContrato,
            'edad' => $edad,
            'genero' => $aMayusculas($datos['genero'] ?? ''),
            'origen' => $aMayusculas($datos['origen'] ?? ''),
            'nacionalidad' => $aMayusculas($datos['nacionalidad'] ?? ''),
            'estado_civil' => $aMayusculas($datos['estado_civil'] ?? ''),
            'direccion' => $aMayusculas($datos['direccion'] ?? ''),
            'rfc' => $aMayusculas($datos['rfc'] ?? ''),
            'curp' => $aMayusculas($datos['curp'] ?? ''),
            'nss' => $aMayusculas($datos['nss'] ?? ''),
            'salario' => number_format($datos['salario'] ?? 0, 2, '.', ','),
            'salario_texto' => $aMayusculas($datos['texto_salario'] ?? ''),
            'beneficiario' => $aMayusculas($datos['beneficiario'] ?? ''),
            'beneficiario_genero' => $txt_genero,
            'actividades' => $actividades,
            'actividades_html' => empty($actividades) ? '' :
                '<OL><LI>' . implode('</LI><LI>', array_map('htmlspecialchars', $actividades)) . '</LI></OL>'
        ];

        // Generar PDF
        ob_start();
        extract($datosCompletos);
        include __DIR__ . '/../vistas/PDF/contrato_temporal.html';
        $html = ob_get_clean();

        $nombreArchivo = 'CONTRATO_' . $datosCompletos['no_empleado'] . '.PDF';
        $this->generarPdfConDompdf($html, $nombreArchivo);
    }
    public function generarAltaPersonal()
    {
        $datos = $_POST;

        $aMayusculas = function ($texto) {
            return mb_strtoupper($texto, 'UTF-8');
        };
        $formatearSalario = function ($valor) {
            $numero = floatval(str_replace(',', '', $valor));
            return '$ ' . number_format($numero, 2, '.', ',');
        };
             $formatearFecha = function ($fecha) {
            if (empty($fecha))
                return '';
            try {
                $dt = new \DateTime($fecha);
                return $dt->format('d.m.Y');
            } catch (\Exception $e) {
                return '';
            }
        };
        $datosCompletos = [
            'no_empleado' => $aMayusculas($datos['id'] ?? ''),
            'nombre_empleado' => $aMayusculas($datos['nombre'] ?? ''),
            'date_recam' => $aMayusculas($datos['date_recam'] ?? ''),
            'puesto' => $aMayusculas($datos['puesto'] ?? ''),
            'rfc' => $aMayusculas($datos['rfc'] ?? ''),
            'curp' => $aMayusculas($datos['curp'] ?? ''),
            'nss' => $aMayusculas($datos['nss'] ?? ''),
            'salarioBase' => $formatearSalario($datos['salarioBase'] ?? 0),
            'salarioConvenido' => $formatearSalario($datos['salarioConvenido'] ?? 0),
            'observacionesContrato' => $datos['observacionesContrato'] ?? '',
            'fecha_contrato' => $formatearFecha($datos['fecha_contrato'] ?? ''),
        ];
        ob_start();
        extract($datosCompletos);
        include __DIR__ . '/../vistas/PDF/alta_personal.html';
        $html = ob_get_clean();

        $nombreArchivo = 'ALTA_PERSONAL_' . $datosCompletos['nombre'] . '.PDF';
        $this->generarPdfConDompdf($html, $nombreArchivo);
    }
      public function generarEntregaCredencialesMIE(){
        $datos = $_POST;
        $nombreemp = $datos['nombre'] ?? '';

        $aMayusculas = function ($texto) {
            return mb_strtoupper($texto, 'UTF-8');
        };

             $formatearFecha = function ($fecha) {
            if (empty($fecha))
                return '';
            try {
                $dt = new \DateTime($fecha);
                return $dt->format('d.m.Y');
            } catch (\Exception $e) {
                return '';
            }
        };
        $datosCompletos = [
            'no_empleado' => $aMayusculas($datos['id'] ?? ''),
            'nombre_empleado' => $aMayusculas($datos['nombre'] ?? ''),
            'puesto' => $aMayusculas($datos['puesto'] ?? ''),
            'area' => $aMayusculas($datos['area'] ?? ''),
            'jefe_directo' => $aMayusculas($datos['jefe_directo'] ?? ''),
            'usuario' => $aMayusculas($datos['usuario'] ?? ''),
            'password' => $datos['password'] ?? '',
            'tipo_solicitud' => $aMayusculas($datos['tipo_solicitud'] ?? ''),
            'fecha_entrega' => $formatearFecha($datos['fecha_entrega'] ?? ''),
        ];
        ob_start();
        extract($datosCompletos);
        include __DIR__ . '/../vistas/PDF/usuarioMIE.html';
        $html = ob_get_clean();

        $nombreArchivo = 'ENTREGA_CREDENCIALES_MIE_' .
                 str_replace(' ', '_', $datosCompletos['nombre_empleado']) .
                 '.pdf';
        $this->generarPdfConDompdf($html, $nombreArchivo);
    }
    public function generarExpediente()
    {
        $datos = $_POST;

        // Funciones auxiliares
        $aMayusculas = fn($texto) => mb_strtoupper($texto ?? '', 'UTF-8');
        $formatearFecha = function ($fecha) {
            if (empty($fecha))
                return '';
            try {
                $dt = new \DateTime($fecha);
                return $dt->format('d.m.Y');
            } catch (\Exception $e) {
                return '';
            }
        };

        // Recibir datos básicos del empleado
        $nombre_empleado = $aMayusculas($datos['nombre'] ?? '');
        $puesto = $aMayusculas($datos['puesto'] ?? '');
        $fecha_expediente = $formatearFecha($datos['fecha_expediente'] ?? date('Y-m-d'));

        // Recibir el listado de documentos (true/false)
        $documentos = $datos['documentos'] ?? [];

        // Preparamos datos para la vista
        $datosCompletos = [
            'nombre_empleado' => $nombre_empleado,
            'puesto' => $puesto,
            'fecha_expediente' => $fecha_expediente,
            'documentos' => $documentos // ← Mantén el array original
        ];

        // Renderizamos la vista HTML para Dompdf
        ob_start();
        extract($datosCompletos);
        include __DIR__ . '/../vistas/PDF/expediente.html'; // Usa la plantilla de la Opción 1
        $html = ob_get_clean();

        // Nombre del archivo
        $nombreArchivo = 'EXPEDIENTE_' . preg_replace('/\s+/', '_', $nombre_empleado) . '.pdf';

        // Generar el PDF usando el mismo método que ya tienes
        $this->generarPdfConDompdf($html, $nombreArchivo);
    }
}