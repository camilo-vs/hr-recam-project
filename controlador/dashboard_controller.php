
<?php

require_once('modelo/dashboard_model.php');

class dashboard_controller
{
    private $model;

    function __construct()
    {
        $this->model = new dashboard_model();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Consultar indicadores del dashboard
     */
    function consultarDashboard()
    {
        // Validar sesión
        if (!isset($_SESSION['usuario'])) {

            http_response_code(401);

            header('Content-Type: application/json; charset=utf-8');

            echo json_encode([
                'success' => false,
                'message' => 'Sesión no válida.'
            ]);

            exit();
        }

        // Respuesta JSON
        header('Content-Type: application/json; charset=utf-8');

        try {

            // Consultar información del modelo
            $resultado = $this->model->obtenerDashboard();

            echo json_encode([
                'success' => true,
                'data' => $resultado
            ], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

        } catch (Throwable $e) {

            http_response_code(500);

            error_log('Dashboard RH: ' . $e->getMessage());

            echo json_encode([
                'success' => false,
                'message' => 'No fue posible consultar los indicadores.'
            ], JSON_UNESCAPED_UNICODE);

        }

        exit();
    }
}
?>
