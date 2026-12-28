
<?php

class dashboard_model
{
    private $db;

    public function __construct()
    {
        $this->db = Conectar::conexion();
        mysqli_set_charset($this->db, 'utf8');
        mysqli_select_db($this->db, "db1qjlourbzb98");
    }

    /*
    |--------------------------------------------------------------------------
    | EJECUTAR CONSULTA Y DEVOLVER UN REGISTRO
    |--------------------------------------------------------------------------
    */
    private function consultarFila($sql)
    {
        $result = mysqli_query($this->db, $sql);

        if (!$result) {
            throw new Exception(
                'Error SQL: ' . mysqli_error($this->db)
            );
        }

        $fila = mysqli_fetch_assoc($result);
        mysqli_free_result($result);

        return $fila ? $fila : [];
    }

    /*
    |--------------------------------------------------------------------------
    | EJECUTAR CONSULTA Y DEVOLVER VARIOS REGISTROS
    |--------------------------------------------------------------------------
    */
    private function consultarFilas($sql)
    {
        $result = mysqli_query($this->db, $sql);

        if (!$result) {
            throw new Exception(
                'Error SQL: ' . mysqli_error($this->db)
            );
        }

        $registros = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $registros[] = $row;
        }

        mysqli_free_result($result);

        return $registros;
    }

    /*
    |--------------------------------------------------------------------------
    | INDICADORES GENERALES
    |--------------------------------------------------------------------------
    */
    public function indicadores()
    {
        $sql = "SELECT
                    COUNT(*) AS total_registros,

                    COALESCE(SUM(active = 1), 0) AS personal_activo,

                    COALESCE(SUM(active = 0), 0) AS personal_inactivo,

                    COALESCE(SUM(active = 1 AND type_recam = 1), 0)
                        AS administrativos,

                    COALESCE(SUM(active = 1 AND type_recam = 2), 0)
                        AS operativos,

                    COALESCE(SUM(active = 1 AND genre = 1), 0)
                        AS genero_1,

                    COALESCE(SUM(active = 1 AND genre = 0), 0)
                        AS genero_0

                FROM employees";

        $personal = $this->consultarFila($sql);

        // Altas del mes
        $sql = "SELECT COUNT(*) AS altas_mes
                FROM employees
                WHERE hire_date >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
                  AND hire_date < DATE_ADD(
                      LAST_DAY(CURDATE()), INTERVAL 1 DAY
                  )";

        $altas = $this->consultarFila($sql);

        // Bajas del mes
        $sql = "SELECT COUNT(*) AS bajas_mes
                FROM employee_status_changes
                WHERE LOWER(change_type) = 'baja'
                  AND change_date >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
                  AND change_date < DATE_ADD(
                      LAST_DAY(CURDATE()), INTERVAL 1 DAY
                  )";

        $bajas = $this->consultarFila($sql);

        // Solicitudes de los últimos 12 meses
        $sql = "SELECT
                    COALESCE(SUM(state IN (0,1)), 0)
                        AS solicitudes_pendientes,
                    COUNT(*) AS solicitudes_total
                FROM requests
                WHERE request_date >= DATE_SUB(
                    CURDATE(), INTERVAL 12 MONTH
                )";

        $solicitudes = $this->consultarFila($sql);

        return [
            'personal_activo' => (int)($personal['personal_activo'] ?? 0),
            'personal_inactivo' => (int)($personal['personal_inactivo'] ?? 0),
            'administrativos' => (int)($personal['administrativos'] ?? 0),
            'operativos' => (int)($personal['operativos'] ?? 0),
            'genero_1' => (int)($personal['genero_1'] ?? 0),
            'genero_0' => (int)($personal['genero_0'] ?? 0),
            'altas_mes' => (int)($altas['altas_mes'] ?? 0),
            'bajas_mes' => (int)($bajas['bajas_mes'] ?? 0),
            'solicitudes_pendientes' => (int)($solicitudes['solicitudes_pendientes'] ?? 0),
            'solicitudes_total_12m' => (int)($solicitudes['solicitudes_total'] ?? 0)
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | PERSONAL POR DEPARTAMENTO
    |--------------------------------------------------------------------------
    */
    public function personalPorDepartamento()
    {
        $sql = "SELECT
                    d.department_id,
                    UPPER(d.name) AS departamento,
                    COUNT(e.employee_number_id) AS total
                FROM departments d
                INNER JOIN roles r
                    ON r.department = d.department_id
                INNER JOIN employees e
                    ON e.role = r.role_id
                   AND e.active = 1
                GROUP BY d.department_id, d.name
                ORDER BY total DESC, d.name ASC";

        return $this->consultarFilas($sql);
    }

    /*
    |--------------------------------------------------------------------------
    | ALTAS Y BAJAS DE LOS ÚLTIMOS 12 MESES
    |--------------------------------------------------------------------------
    */
    public function altasBajas12Meses()
    {
        $sqlAltas = "SELECT
                        DATE_FORMAT(hire_date, '%Y-%m') AS periodo,
                        COUNT(*) AS total
                     FROM employees
                     WHERE hire_date >= DATE_FORMAT(
                         DATE_SUB(CURDATE(), INTERVAL 11 MONTH),
                         '%Y-%m-01'
                     )
                     AND hire_date < DATE_ADD(
                         LAST_DAY(CURDATE()), INTERVAL 1 DAY
                     )
                     GROUP BY DATE_FORMAT(hire_date, '%Y-%m')";

        $sqlBajas = "SELECT
                        DATE_FORMAT(change_date, '%Y-%m') AS periodo,
                        COUNT(*) AS total
                     FROM employee_status_changes
                     WHERE LOWER(change_type) = 'baja'
                     AND change_date >= DATE_FORMAT(
                         DATE_SUB(CURDATE(), INTERVAL 11 MONTH),
                         '%Y-%m-01'
                     )
                     AND change_date < DATE_ADD(
                         LAST_DAY(CURDATE()), INTERVAL 1 DAY
                     )
                     GROUP BY DATE_FORMAT(change_date, '%Y-%m')";

        $altas = $this->consultarFilas($sqlAltas);
        $bajas = $this->consultarFilas($sqlBajas);

        $mapAltas = [];
        $mapBajas = [];

        foreach ($altas as $row) {
            $mapAltas[$row['periodo']] = (int)$row['total'];
        }

        foreach ($bajas as $row) {
            $mapBajas[$row['periodo']] = (int)$row['total'];
        }

        $labels = [];
        $serieAltas = [];
        $serieBajas = [];

        $inicio = new DateTime('first day of this month');
        $inicio->modify('-11 months');

        for ($i = 0; $i < 12; $i++) {

            $periodo = $inicio->format('Y-m');

            $labels[] = $inicio->format('M Y');

            $serieAltas[] = $mapAltas[$periodo] ?? 0;
            $serieBajas[] = $mapBajas[$periodo] ?? 0;

            $inicio->modify('+1 month');
        }

        return [
            'labels' => $labels,
            'altas' => $serieAltas,
            'bajas' => $serieBajas
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | SOLICITUDES POR ESTADO
    |--------------------------------------------------------------------------
    */
    public function solicitudesPorEstado()
    {
        $sql = "SELECT
                    state,
                    COUNT(*) AS total
                FROM requests
                GROUP BY state
                ORDER BY state";

        $rows = $this->consultarFilas($sql);

        $nombres = [
            0 => 'Creadas',
            1 => 'En proceso',
            2 => 'Aprobadas',
            3 => 'Rechazadas'
        ];

        $resultado = [
            'labels' => [],
            'values' => []
        ];

        foreach ($rows as $row) {

            $estado = (int)$row['state'];

            $resultado['labels'][] =
                $nombres[$estado] ?? ('Estado ' . $estado);

            $resultado['values'][] = (int)$row['total'];
        }

        return $resultado;
    }

    /*
    |--------------------------------------------------------------------------
    | NOM-035: INFORMACIÓN AGREGADA
    |--------------------------------------------------------------------------
    */
    public function riesgoNom035Agregado()
    {
        $sql = "SELECT
                    riesgo_nivel,
                    COUNT(*) AS total
                FROM respuestas_encuesta2
                WHERE completado = 1
                  AND periodo = 2
                GROUP BY riesgo_nivel
                ORDER BY FIELD(
                    riesgo_nivel,
                    'NULO_O_DESPRECIABLE',
                    'BAJO',
                    'MEDIO',
                    'ALTO',
                    'MUY_ALTO'
                )";

        $rows = $this->consultarFilas($sql);

        $nombres = [
            'NULO_O_DESPRECIABLE' => 'Nulo o despreciable',
            'BAJO' => 'Bajo',
            'MEDIO' => 'Medio',
            'ALTO' => 'Alto',
            'MUY_ALTO' => 'Muy alto'
        ];

        $resultado = [
            'labels' => [],
            'values' => [],
            'total' => 0
        ];

        foreach ($rows as $row) {

            $nivel = $row['riesgo_nivel'];
            $total = (int)$row['total'];

            $resultado['labels'][] =
                $nombres[$nivel] ?? $nivel;

            $resultado['values'][] = $total;
            $resultado['total'] += $total;
        }

        return $resultado;
    }

    /*
    |--------------------------------------------------------------------------
    | PRÓXIMOS REGRESOS DE VACACIONES
    |--------------------------------------------------------------------------
    */
    public function proximosRegresos()
    {
        $sql = "SELECT
                    v.employee_number,
                    e.name AS empleado,
                    v.back_date,
                    v.days
                FROM vacation_requests v
                INNER JOIN employees e
                    ON e.employee_number_id = v.employee_number
                WHERE v.back_date BETWEEN CURDATE()
                    AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
                  AND v.state = 2
                  AND e.active = 1
                ORDER BY v.back_date ASC
                LIMIT 10";

        return $this->consultarFilas($sql);
    }

    /*
    |--------------------------------------------------------------------------
    | ÚLTIMOS MOVIMIENTOS DE PERSONAL
    |--------------------------------------------------------------------------
    */
    public function ultimosMovimientos()
    {
        $sql = "SELECT
                    h.employee_id AS numero_empleado,
                    COALESCE(e.name, 'Empleado no localizado') AS empleado,
                    UPPER(h.change_type) AS tipo,
                    h.change_date AS fecha,
                    h.reason AS motivo
                FROM employee_status_changes h
                LEFT JOIN employees e
                    ON e.employee_number_id = h.employee_id
                ORDER BY h.change_date DESC
                LIMIT 10";

        return $this->consultarFilas($sql);
    }

    /*
    |--------------------------------------------------------------------------
    | ÚLTIMOS CAMBIOS DE EMPRESA
    |--------------------------------------------------------------------------
    */
    public function ultimosCambiosEmpresa()
    {
        $sql = "SELECT
                    c.employee_id AS numero_empleado,
                    COALESCE(e.name, 'Empleado no localizado') AS empleado,
                    c.previous_company AS empresa_anterior,
                    c.new_company AS empresa_nueva,
                    c.change_date AS fecha
                FROM employee_company_changes c
                LEFT JOIN employees e
                    ON e.employee_number_id = c.employee_id
                ORDER BY c.change_date DESC
                LIMIT 10";

        return $this->consultarFilas($sql);
    }

    /*
    |--------------------------------------------------------------------------
    | CONSULTA GENERAL DEL DASHBOARD
    |--------------------------------------------------------------------------
    */
    public function obtenerDashboard()
    {
        return [
            'indicadores' => $this->indicadores(),
            'departamentos' => $this->personalPorDepartamento(),
            'altas_bajas' => $this->altasBajas12Meses(),
            'solicitudes_estado' => $this->solicitudesPorEstado(),
            'nom035' => $this->riesgoNom035Agregado(),
            'proximos_regresos' => $this->proximosRegresos(),
            'movimientos' => $this->ultimosMovimientos(),
            'cambios_empresa' => $this->ultimosCambiosEmpresa(),
            'actualizado' => date('Y-m-d H:i:s')
        ];
    }
}
?>
