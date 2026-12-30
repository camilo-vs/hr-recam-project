
<?php

require_once __DIR__ . '/../base_de_datos/conexion.php';

class gestionar_cambios_model
{
    private mysqli $db;

    private const DB_NAME = 'db1qjlourbzb98';

    public function __construct()
    {
        $this->db = Conectar::conexion();

        if ($this->db->connect_errno) {
            throw new RuntimeException('Error de conexión a la base de datos.');
        }

        if (!$this->db->select_db(self::DB_NAME)) {
            throw new RuntimeException('No se pudo seleccionar la base de datos.');
        }

        $this->db->set_charset('utf8mb4');
    }

    private function consultar(string $sql, string $inicio, string $fin): array
    {
        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            throw new RuntimeException($this->db->error);
        }

        $stmt->bind_param('ss', $inicio, $fin);

        if (!$stmt->execute()) {
            throw new RuntimeException($stmt->error);
        }

        $resultado = $stmt->get_result();
        $datos = $resultado->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $datos;
    }

    private function consultaSimple(string $sql): array
    {
        $resultado = $this->db->query($sql);

        if (!$resultado) {
            throw new RuntimeException($this->db->error);
        }

        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Cambios de estado de empleados.
     */
    public function consultarCambiosEstado(string $inicio, string $fin): array
    {
        $sql = "
            SELECT
                c.change_id,
                c.employee_id AS employee_number_id,
                COALESCE(e.name, 'Empleado no localizado') AS name,
                UPPER(c.change_type) AS change_type,
                DATE_FORMAT(c.change_date, '%d/%m/%Y') AS change_date,
                c.reason,
                COALESCE(u.name, 'Usuario no localizado') AS name_cambio
            FROM employee_status_changes c
            LEFT JOIN employees e
                ON e.employee_number_id = c.employee_id
            LEFT JOIN users u
                ON u.id = c.changed_by_user_id
            WHERE c.change_date >= ?
              AND c.change_date < DATE_ADD(?, INTERVAL 1 DAY)
            ORDER BY c.change_date DESC, c.change_id DESC
        ";

        return $this->consultar($sql, $inicio, $fin);
    }

    /**
     * Cambios de empresa.
     */
    public function consultarCambiosEmpresa(string $inicio, string $fin): array
    {
        $sql = "
            SELECT
                c.id,
                c.employee_id AS employee_number_id,
                COALESCE(e.name, 'Empleado no localizado') AS name,
                c.previous_company,
                c.new_company,
                DATE_FORMAT(c.change_date, '%d/%m/%Y') AS change_date,
                COALESCE(u.name, 'Usuario no localizado') AS name_cambio
            FROM employee_company_changes c
            LEFT JOIN employees e
                ON e.employee_number_id = c.employee_id
            LEFT JOIN users u
                ON u.id = c.changed_by_user_id
            WHERE c.change_date >= ?
              AND c.change_date < DATE_ADD(?, INTERVAL 1 DAY)
            ORDER BY c.change_date DESC, c.id DESC
        ";

        return $this->consultar($sql, $inicio, $fin);
    }

    /**
     * Indicadores generales.
     */
    public function obtenerIndicadores(string $inicio, string $fin): array
    {
        $sql = "
            SELECT
                COUNT(*) AS total,
                COALESCE(SUM(change_type = 'alta'), 0) AS altas,
                COALESCE(SUM(change_type = 'baja'), 0) AS bajas,
                COALESCE(SUM(change_type = 'reingreso'), 0) AS reingresos,
                COALESCE(SUM(change_type = 'otro'), 0) AS otros
            FROM employee_status_changes
            WHERE change_date >= ?
              AND change_date < DATE_ADD(?, INTERVAL 1 DAY)
        ";

        $estado = $this->consultar($sql, $inicio, $fin);

        $sqlEmpresa = "
            SELECT COUNT(*) AS total
            FROM employee_company_changes
            WHERE change_date >= ?
              AND change_date < DATE_ADD(?, INTERVAL 1 DAY)
        ";

        $empresa = $this->consultar($sqlEmpresa, $inicio, $fin);

        return [
            'total_movimientos' =>
                (int)($estado[0]['total'] ?? 0) +
                (int)($empresa[0]['total'] ?? 0),

            'altas' => (int)($estado[0]['altas'] ?? 0),
            'bajas' => (int)($estado[0]['bajas'] ?? 0),
            'reingresos' => (int)($estado[0]['reingresos'] ?? 0),
            'otros' => (int)($estado[0]['otros'] ?? 0),
            'cambios_empresa' => (int)($empresa[0]['total'] ?? 0)
        ];
    }

    /**
     * Movimientos agrupados por mes y tipo.
     */
    public function movimientosPorMes(string $inicio, string $fin): array
    {
        $sql = "
            SELECT
                DATE_FORMAT(change_date, '%Y-%m') AS periodo,
                UPPER(change_type) AS tipo,
                COUNT(*) AS total
            FROM employee_status_changes
            WHERE change_date >= ?
              AND change_date < DATE_ADD(?, INTERVAL 1 DAY)
            GROUP BY
                DATE_FORMAT(change_date, '%Y-%m'),
                change_type
            ORDER BY periodo ASC
        ";

        return $this->consultar($sql, $inicio, $fin);
    }

    /**
     * Distribución de cambios por empresa destino.
     */
    public function cambiosPorEmpresa(string $inicio, string $fin): array
    {
        $sql = "
            SELECT
                new_company AS empresa,
                COUNT(*) AS total
            FROM employee_company_changes
            WHERE change_date >= ?
              AND change_date < DATE_ADD(?, INTERVAL 1 DAY)
            GROUP BY new_company
            ORDER BY total DESC
        ";

        return $this->consultar($sql, $inicio, $fin);
    }

    /**
     * Motivos de baja.
     */
    public function motivosBaja(string $inicio, string $fin): array
    {
        $sql = "
            SELECT
                CASE
                    WHEN TRIM(reason) = '' THEN 'Sin motivo especificado'
                    ELSE TRIM(reason)
                END AS motivo,
                COUNT(*) AS total
            FROM employee_status_changes
            WHERE change_type = 'baja'
              AND change_date >= ?
              AND change_date < DATE_ADD(?, INTERVAL 1 DAY)
            GROUP BY motivo
            ORDER BY total DESC
        ";

        return $this->consultar($sql, $inicio, $fin);
    }

    /**
     * Consulta completa del módulo.
     */
    public function obtenerReporte(string $inicio, string $fin): array
    {
        return [
            'estado' => [
                'registros' => $this->consultarCambiosEstado($inicio, $fin)
            ],

            'empresa' => [
                'registros' => $this->consultarCambiosEmpresa($inicio, $fin)
            ],

            'indicadores' => $this->obtenerIndicadores($inicio, $fin),

            'movimientos_mes' => $this->movimientosPorMes($inicio, $fin),

            'empresas' => $this->cambiosPorEmpresa($inicio, $fin),

            'motivos_baja' => $this->motivosBaja($inicio, $fin)
        ];
    }
}
