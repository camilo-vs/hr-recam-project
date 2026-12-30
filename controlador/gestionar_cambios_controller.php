<?php

require_once('modelo/gestionar_cambios_model.php');

class gestionar_cambios_controller
{
    function __construct()
    {
        $this->model = new gestionar_cambios_model();
    }

    /**
     * Consulta principal de cambios.
     * Ruta: index.php?c=cambios&m=consultarCambios
     */
    public function consultarCambios()
    {
        header('Content-Type: application/json; charset=utf-8');

        try {

            $inicio = $_POST['fecha_inicio'] ?? '';
            $fin = $_POST['fecha_fin'] ?? '';

            // Validar formato de fechas
            $fechaInicio = DateTime::createFromFormat('!Y-m-d', $inicio);
            $fechaFin = DateTime::createFromFormat('!Y-m-d', $fin);

            if (
                !$fechaInicio ||
                !$fechaFin ||
                $fechaInicio->format('Y-m-d') !== $inicio ||
                $fechaFin->format('Y-m-d') !== $fin
            ) {
                throw new InvalidArgumentException(
                    'Las fechas proporcionadas no son válidas.'
                );
            }

            if ($fechaInicio > $fechaFin) {
                throw new InvalidArgumentException(
                    'La fecha inicial no puede ser mayor que la fecha final.'
                );
            }

            $reporte = $this->model->obtenerReporte(
                $inicio,
                $fin
            );

            echo json_encode([
                'error' => false,
                'msg' => 'Consulta realizada correctamente',
                'estado' => $reporte['estado'],
                'empresa' => $reporte['empresa'],
                'indicadores' => $reporte['indicadores'],
                'movimientos_mes' => $reporte['movimientos_mes'],
                'empresas' => $reporte['empresas'],
                'motivos_baja' => $reporte['motivos_baja']
            ], JSON_UNESCAPED_UNICODE);

        } catch (InvalidArgumentException $e) {

            http_response_code(400);

            echo json_encode([
                'error' => true,
                'msg' => $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);

        } catch (Throwable $e) {

            error_log(
                'Error en consultarCambios: ' . $e->getMessage()
            );

            http_response_code(500);

            echo json_encode([
                'error' => true,
                'msg' => 'Ocurrió un error al consultar los movimientos.'
            ], JSON_UNESCAPED_UNICODE);
        }
    }
}
