<?php

class gestionar_cambios_model
{
    private $db;

    // Constantes para estados
    const ESTADO_CREADA = 0;
    const ESTADO_PROCESO = 1;
    const ESTADO_APROBADA = 2;
    const ESTADO_RECHAZADA = 3;
    
    // Tipos de constancias
    const TIPO_INGRESO = 'INGRESO';
    const TIPO_SALIDA = 'SALIDA';
    
    // Estados de empleados
    const EMPLEADO_ACTIVO = 1;
    const EMPLEADO_INACTIVO = 0;

    public function __construct() {
        $this->db = Conectar::conexion();
        mysqli_set_charset($this->db, 'utf8');
    }

    /**
     * Consulta consolidada de cambios
     * @param array $data Datos de filtro (fecha_inicio, fecha_fin)
     * @return string JSON con todos los resultados
     */
    public function consultarCambios($data) {
        // Validación y sanitización de fechas
        $fecha_inicio = $this->sanitizarFecha($data['fecha_inicio'] ?? '');
        $fecha_fin = $this->sanitizarFecha($data['fecha_fin'] ?? '');

        $resultados = [
            'estado' => $this->consultarCambiosEstado($fecha_inicio, $fecha_fin),
            'empresa' => $this->consultarCambiosEmpresa($fecha_inicio, $fecha_fin),
            'error' => false,
            'msg' => 'Consulta de cambios completada'
        ];

        return json_encode($resultados);
    }

    /**
     * Consulta datos para el dashboard
     * @return string JSON con datos para el dashboard
     */
    public function consultarInicio() {
        return json_encode([
            'vacacional' => $this->consultarUltimasConstanciasVacacionales(),
            'ingreso' => $this->consultarUltimasConstanciasIngreso(),
            'salida' => $this->consultarUltimasConstanciasSalida(),
            'cambios_empresa' => $this->consultarUltimosCambiosEmpresa(),
            'ultimos_empleados' => $this->consultarUltimosEmpleados()
        ]);
    }

    /*****************************************************************
     * MÉTODOS PRIVADOS PARA CONSULTAS ESPECÍFICAS
     *****************************************************************/

    /**
     * Consulta cambios de estado de empleados
     */
    private function consultarCambiosEstado($fecha_inicio, $fecha_fin) {
        $sql = "SELECT 
                    em_st_chan.change_id, 
                    em_st_chan.employee_id, 
                    UPPER(em_st_chan.change_type) as change_type, 
                    DATE_FORMAT(em_st_chan.change_date, '%d/%m/%Y') AS change_date, 
                    (SELECT UPPER(name) FROM users WHERE id = em_st_chan.changed_by_user_id) AS name_cambio,
                    emp.name,
                    emp.employee_number_id
                FROM employee_status_changes em_st_chan 
                INNER JOIN employees emp ON em_st_chan.employee_id = emp.employee_number_id
                WHERE em_st_chan.change_date BETWEEN ? AND ?
                ORDER BY change_date DESC";

        return $this->ejecutarConsultaPreparada(
            $sql,
            [$fecha_inicio, $fecha_fin],
            'Se encontraron los cambios de estado',
            'Error al consultar cambios de estado'
        );
    }

    /**
     * Consulta cambios de empresa de empleados
     */
    private function consultarCambiosEmpresa($fecha_inicio, $fecha_fin) {
        $fecha_inicio_datetime = "$fecha_inicio 00:00:00";
        $fecha_fin_datetime = "$fecha_fin 23:59:59";

        $sql = "SELECT 
                    emp_com_chan.id,
                    emp_com_chan.employee_id,
                    emp_com_chan.previous_company,
                    emp_com_chan.new_company,
                    (SELECT UPPER(name) FROM users WHERE id = emp_com_chan.changed_by_user_id) AS name_cambio,
                    DATE_FORMAT(emp_com_chan.change_date, '%d/%m/%Y') AS change_date,
                    emp.name,
                    emp.employee_number_id
                FROM employee_company_changes emp_com_chan
                INNER JOIN employees emp ON emp_com_chan.employee_id = emp.employee_number_id
                WHERE emp_com_chan.change_date BETWEEN ? AND ? 
                ORDER BY emp_com_chan.change_date DESC";

        $resultado = $this->ejecutarConsultaPreparada(
            $sql,
            [$fecha_inicio_datetime, $fecha_fin_datetime],
            'Se encontraron los cambios de empresa',
            'Error al consultar cambios de empresa'
        );

        return $resultado;
    }

    /**
     * Consulta las últimas constancias vacacionales
     */
    private function consultarUltimasConstanciasVacacionales() {
         $sql = "SELECT 
                vr.request_vacation_id,
                vr.employee_number,
                e.name AS employee_name,
                e.hire_date,
                CASE
                    WHEN vr.state = 1 THEN 'CREADA'
                    WHEN vr.state = 2 THEN 'APROBADA'
                    WHEN vr.state = 3 THEN 'RECHAZADA'
                    ELSE 'DESCONOCIDO'
                END AS estado,
                DATE_FORMAT(vr.request_date, '%d/%m/%Y') AS request_date,
                vr.days,
                DATE_FORMAT(vr.start_date, '%d/%m/%Y') AS start_date,
                DATE_FORMAT(vr.finish_date, '%d/%m/%Y') AS finish_date,
                DATE_FORMAT(vr.back_date, '%d/%m/%Y') AS back_date,
                vr.work_shift,
                vr.year,
                vr.year_i,
                c.url AS url_doc,
                CASE
                    WHEN CURRENT_DATE BETWEEN 
                        STR_TO_DATE(CONCAT(vr.year_i, '-', MONTH(e.hire_date), '-', DAY(e.hire_date)), '%Y-%m-%d')
                        AND DATE_SUB(STR_TO_DATE(CONCAT(vr.year, '-', MONTH(e.hire_date), '-', DAY(e.hire_date)), '%Y-%m-%d'), INTERVAL 1 DAY)
                    THEN 'ACTUAL'
                    WHEN CURRENT_DATE < STR_TO_DATE(CONCAT(vr.year_i, '-', MONTH(e.hire_date), '-', DAY(e.hire_date)), '%Y-%m-%d')
                    THEN 'ADELANTADO'
                    WHEN CURRENT_DATE > DATE_SUB(STR_TO_DATE(CONCAT(vr.year, '-', MONTH(e.hire_date), '-', DAY(e.hire_date)), '%Y-%m-%d'), INTERVAL 1 DAY)
                        AND vr.year_i >= YEAR(e.hire_date)
                    THEN 'ANTERIOR'
                    ELSE 'FUERA_DE_PERIODO_VALIDO'
                END AS tipo_periodo
            FROM vacation_requests vr
            INNER JOIN employees e ON vr.employee_number = e.employee_number_id
            LEFT JOIN archivo_contancia c ON c.request_vacation_id = vr.request_vacation_id
            ORDER BY vr.request_vacation_id DESC
            LIMIT 5";

        return $this->ejecutarConsultaPreparada(
            $sql,
            [],
            'Se encontraron las últimas 3 constancias vacacionales del sistema',
            'Error al consultar constancias'
        );
    }

    /**
     * Consulta las últimas constancias de ingreso
     */
    private function consultarUltimasConstanciasIngreso() {
        return $this->consultarUltimasConstanciasMovimiento(0);
    }

    /**
     * Consulta las últimas constancias de salida
     */
    private function consultarUltimasConstanciasSalida() {
        return $this->consultarUltimasConstanciasMovimiento(1);
    }

    /**
     * Consulta los últimos cambios de empresa para el dashboard
     */
    private function consultarUltimosCambiosEmpresa() {
        $sql = "SELECT 
                    emp_com_chan.id,
                    emp_com_chan.employee_id,
                    emp_com_chan.previous_company,
                    emp_com_chan.new_company,
                    (SELECT UPPER(name) FROM users WHERE id = emp_com_chan.changed_by_user_id) AS name_cambio,
                    DATE_FORMAT(emp_com_chan.change_date, '%d/%m/%Y') AS change_date,
                    emp.name,
                    emp.employee_number_id
                FROM employee_company_changes emp_com_chan
                INNER JOIN employees emp ON emp_com_chan.employee_id = emp.employee_number_id
                ORDER BY emp_com_chan.change_date DESC
                LIMIT 5";

        return $this->ejecutarConsulta(
            $sql,
            'Se encontraron los últimos cambios de empresa',
            'Error al consultar últimos cambios de empresa'
        );
    }

    /**
     * Consulta los últimos empleados con cambios
     */
    private function consultarUltimosEmpleados() {
        $sql = "SELECT
                    employee.name,
                    CASE
                        WHEN employee.active = ? THEN 'ACTIVO'
                        WHEN employee.active = ? THEN 'BAJA'
                        ELSE 'Desconocido'
                    END AS estado,
                    DATE_FORMAT(esc.change_date, '%d/%m/%Y') AS change_date
                FROM employees employee
                LEFT JOIN (
                    SELECT *
                    FROM (
                        SELECT *,
                            ROW_NUMBER() OVER (PARTITION BY employee_id ORDER BY regis_date DESC) AS rn
                        FROM employee_status_changes
                    ) AS ranked
                    WHERE rn = 1
                ) esc ON esc.employee_id = employee.employee_number_id
                WHERE esc.change_date IS NOT NULL
                ORDER BY esc.change_date DESC
                LIMIT 5";

        return $this->ejecutarConsultaPreparada(
            $sql,
            [self::EMPLEADO_ACTIVO, self::EMPLEADO_INACTIVO],
            'Se encontraron los últimos empleados con cambios',
            'Error al consultar últimos empleados'
        );
    }

    /*****************************************************************
     * MÉTODOS AUXILIARES REUTILIZABLES
     *****************************************************************/

    /**
     * Consulta genérica para constancias de movimiento (ingreso/salida)
     */
    private function consultarUltimasConstanciasMovimiento($tipo) {
       $sql = "SELECT 
            r.request_id,
            r.employee_number,
            r.type_request,
            e.name AS employee_name,
            CASE
                WHEN r.state = ? THEN 'CREADA'
                WHEN r.state = ? THEN 'PROCESO'
                WHEN r.state = ? THEN 'APROBADA'
                WHEN r.state = ? THEN 'RECHAZADA'
                ELSE 'Desconocido'
            END AS estado,
            DATE_FORMAT(r.required_date, '%d/%m/%Y') AS required_date,
            DATE_FORMAT(r.request_date, '%d/%m/%Y') AS request_date,
            c.url as url_doc
        FROM requests r
        INNER JOIN employees e ON r.employee_number = e.employee_number_id 
        LEFT JOIN archivo_contancia c ON c.request_id = r.request_id
        WHERE r.type_request = ?
        ORDER BY r.request_id DESC
        LIMIT 5";
    
        return $this->ejecutarConsultaPreparada(
            $sql,
            [
                self::ESTADO_CREADA,
                self::ESTADO_PROCESO,
                self::ESTADO_APROBADA,
                self::ESTADO_RECHAZADA,
                $tipo
            ],
            "Se encontraron las últimas constancias de $tipo",
            "Error al consultar constancias de $tipo"
        );
    }

    /**
     * Ejecuta una consulta SQL estándar
     */
    private function ejecutarConsulta($sql, $mensajeExito, $mensajeError) {
        mysqli_select_db($this->db, "db1qjlourbzb98");
        $result = mysqli_query($this->db, $sql);

        if (!$result) {
            return [
                'error' => true,
                'msg' => $mensajeError . ': ' . mysqli_error($this->db),
                'registros' => []
            ];
        }

        $requests = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $requests[] = $row;
        }

        return [
            'error' => false,
            'msg' => $mensajeExito,
            'registros' => $requests
        ];
    }

    /**
     * Ejecuta una consulta SQL preparada
     */
    private function ejecutarConsultaPreparada($sql, $params, $mensajeExito, $mensajeError) {
        mysqli_select_db($this->db, "db1qjlourbzb98");
        $stmt = mysqli_prepare($this->db, $sql);
        
        if (!$stmt) {
            return [
                'error' => true,
                'msg' => $mensajeError . ': ' . mysqli_error($this->db),
                'registros' => []
            ];
        }
        
        if (!empty($params)) {
            $types = str_repeat('s', count($params));
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        $requests = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $requests[] = $row;
        }
        
        mysqli_stmt_close($stmt);
        
        return [
            'error' => false,
            'msg' => $mensajeExito,
            'registros' => $requests
        ];
    }

    /**
     * Sanitiza una fecha para uso en consultas SQL
     */
    private function sanitizarFecha($fecha) {
        if (empty($fecha)) return '';
        
        // Intenta parsear la fecha en varios formatos
        $date = DateTime::createFromFormat('Y-m-d', $fecha);
        if (!$date) $date = DateTime::createFromFormat('d/m/Y', $fecha);
        if (!$date) $date = DateTime::createFromFormat('m/d/Y', $fecha);
        
        return $date ? $date->format('Y-m-d') : '';
    }
}