<?php

class norma_035_model
{
    private $db;

    public function __construct()
    {
        // Asume que Conectar::conexion() está configurado adecuadamente
        $this->db = Conectar::conexion();
        mysqli_set_charset($this->db, 'utf8');
    }

    public function consultarNumEmp($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT 
                    employee.employee_number_id,
                    employee.name,
                    role.role_id AS role_wname,
                    UPPER(role.name) AS role_name,
                    UPPER(dept.name) AS department,
                    CASE
                        WHEN employee.active = 1 THEN 'ACTIVO'
                        WHEN employee.active = 0 THEN 'BAJA'
                        ELSE 'Desconocido'
                    END AS estado,
                    IFNULL(MAX(enc1.completado), FALSE) AS encuesta1_completada,
                    MAX(enc1.fecha_respuesta) AS fecha_encuesta1,
                    IFNULL(MAX(enc2.completado), FALSE) AS encuesta2_completada,
                    MAX(enc2.fecha_respuesta) AS fecha_encuesta2,
                    CASE 
                        WHEN COUNT(DISTINCT ee.id_evento) > 0 THEN TRUE
                        ELSE FALSE
                    END AS tiene_eventos,
                    COUNT(DISTINCT ee.id_evento) AS total_eventos,
                    MAX(enc2.riesgo_nivel) AS riesgo_nivel,
                    enc2.periodo
                FROM employees employee
                INNER JOIN roles role ON employee.role = role.role_id
                INNER JOIN departments dept ON role.department = dept.department_id
                LEFT JOIN respuestas_encuesta1 enc1 ON employee.employee_number_id = enc1.employee_number_id
                LEFT JOIN respuestas_encuesta2 enc2 ON employee.employee_number_id = enc2.employee_number_id AND enc2.periodo = 3
                LEFT JOIN empleado_eventos ee ON employee.employee_number_id = ee.employee_number_id
                WHERE employee.employee_number_id = '" . $data['num_emp'] . "'
                GROUP BY employee.employee_number_id, employee.name, role.role_id, role.name, dept.name, employee.active";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $empleados = array();

            while ($row = mysqli_fetch_assoc($result)) {
                $empleados[] = $row;
            }

            $respuesta = array(
                'error' => false,
                'msg' => 'Se encontraro el empleado',
                'sql' => $sql,
                'registros' => $empleados
            );
        } else {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'sql' => $sql,
                'registros' => []
            );
        }
        return json_encode($respuesta);
    }
    public function cargarEventosTraumaticos()
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");
        $sql = "SELECT id_evento,
                        codigo, 
                        descripcion 
                        FROM eventos_traumaticos WHERE activo = 1 ORDER BY codigo";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $evento_traumaticos = array();

            while ($row = mysqli_fetch_assoc($result)) {
                $evento_traumaticos[] = $row;
            }

            $respuesta = array(
                'error' => false,
                'msg' => 'Se encontraron enventos traumaticos',
                'sql' => $sql,
                'registros' => $evento_traumaticos
            );
        } else {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'sql' => $sql,
                'registros' => []
            );
        }
        return json_encode($respuesta);
    }

    public function guardarEncuesta1($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        // Iniciar transacción para asegurar consistencia
        mysqli_begin_transaction($this->db);

        try {
            // Verificar si ya existe una respuesta previa para este empleado
            $sql_check = "SELECT id_respuesta FROM respuestas_encuesta1 
                      WHERE employee_number_id = '" . mysqli_real_escape_string($this->db, $data['employee_number_id']) . "'";
            $result_check = mysqli_query($this->db, $sql_check);

            if (!$result_check) {
                throw new Exception('Error al verificar existencia: ' . mysqli_error($this->db));
            }

            if (mysqli_num_rows($result_check) > 0) {
                // Actualizar respuesta existente
                $respuesta_id = mysqli_fetch_assoc($result_check)['id_respuesta'];

                $sql_update = "UPDATE respuestas_encuesta1 SET 
                          p1 = '" . mysqli_real_escape_string($this->db, $data['p1']) . "',
                          p2 = " . ($data['p2'] ? "'" . mysqli_real_escape_string($this->db, $data['p2']) . "'" : "NULL") . ",
                          p3 = " . ($data['p3'] ? "'" . mysqli_real_escape_string($this->db, $data['p3']) . "'" : "NULL") . ",
                          p4 = " . ($data['p4'] ? "'" . mysqli_real_escape_string($this->db, $data['p4']) . "'" : "NULL") . ",
                          p5 = " . ($data['p5'] ? "'" . mysqli_real_escape_string($this->db, $data['p5']) . "'" : "NULL") . ",
                          p6 = " . ($data['p6'] ? "'" . mysqli_real_escape_string($this->db, $data['p6']) . "'" : "NULL") . ",
                          p7 = " . ($data['p7'] ? "'" . mysqli_real_escape_string($this->db, $data['p7']) . "'" : "NULL") . ",
                          p8 = " . ($data['p8'] ? "'" . mysqli_real_escape_string($this->db, $data['p8']) . "'" : "NULL") . ",
                          p9 = " . ($data['p9'] ? "'" . mysqli_real_escape_string($this->db, $data['p9']) . "'" : "NULL") . ",
                          p10 = " . ($data['p10'] ? "'" . mysqli_real_escape_string($this->db, $data['p10']) . "'" : "NULL") . ",
                          p11 = " . ($data['p11'] ? "'" . mysqli_real_escape_string($this->db, $data['p11']) . "'" : "NULL") . ",
                          p12 = " . ($data['p12'] ? "'" . mysqli_real_escape_string($this->db, $data['p12']) . "'" : "NULL") . ",
                          p13 = " . ($data['p13'] ? "'" . mysqli_real_escape_string($this->db, $data['p13']) . "'" : "NULL") . ",
                          p14 = " . ($data['p14'] ? "'" . mysqli_real_escape_string($this->db, $data['p14']) . "'" : "NULL") . ",
                          p15 = " . ($data['p15'] ? "'" . mysqli_real_escape_string($this->db, $data['p15']) . "'" : "NULL") . ",
                          completado = 1,
                          fecha_respuesta = CURRENT_TIMESTAMP
                          WHERE id_respuesta = " . $respuesta_id;

                $result_update = mysqli_query($this->db, $sql_update);

                if (!$result_update) {
                    throw new Exception('Error al actualizar respuesta: ' . mysqli_error($this->db));
                }

                // Eliminar eventos previos del empleado
                $sql_delete_events = "DELETE FROM empleado_eventos 
                                 WHERE employee_number_id = '" . mysqli_real_escape_string($this->db, $data['employee_number_id']) . "'";
                $result_delete = mysqli_query($this->db, $sql_delete_events);

                if (!$result_delete) {
                    throw new Exception('Error al eliminar eventos previos: ' . mysqli_error($this->db));
                }
            } else {
                // Insertar nueva respuesta
                $fields = "employee_number_id, p1";
                $values = "'" . mysqli_real_escape_string($this->db, $data['employee_number_id']) . "', 
                      '" . mysqli_real_escape_string($this->db, $data['p1']) . "'";

                // Agregar solo las preguntas que tienen valor (no null)
                for ($i = 2; $i <= 15; $i++) {
                    if (isset($data['p' . $i]) && $data['p' . $i] !== null) {
                        $fields .= ", p" . $i;
                        $values .= ", '" . mysqli_real_escape_string($this->db, $data['p' . $i]) . "'";
                    }
                }

                $fields .= ", completado";
                $values .= ", 1";

                $sql_insert = "INSERT INTO respuestas_encuesta1 ($fields) VALUES ($values)";

                $result_insert = mysqli_query($this->db, $sql_insert);

                if (!$result_insert) {
                    throw new Exception('Error al insertar respuesta: ' . mysqli_error($this->db));
                }

                $respuesta_id = mysqli_insert_id($this->db);
            }

            // Insertar eventos seleccionados (si los hay)
            if (isset($data['eventos_seleccionados']) && is_array($data['eventos_seleccionados']) && count($data['eventos_seleccionados']) > 0) {
                $eventos_values = array();

                foreach ($data['eventos_seleccionados'] as $codigo_evento) {
                    // Primero obtener el id_evento basado en el código
                    $sql_get_evento = "SELECT id_evento FROM eventos_traumaticos 
                                  WHERE codigo = '" . mysqli_real_escape_string($this->db, $codigo_evento) . "' 
                                  AND activo = 1";
                    $result_evento = mysqli_query($this->db, $sql_get_evento);

                    if ($result_evento && mysqli_num_rows($result_evento) > 0) {
                        $row_evento = mysqli_fetch_assoc($result_evento);
                        $id_evento = $row_evento['id_evento'];

                        $eventos_values[] = "('" . mysqli_real_escape_string($this->db, $data['employee_number_id']) . "', 
                                          $id_evento)";
                    }
                }

                if (!empty($eventos_values)) {
                    $sql_insert_eventos = "INSERT INTO empleado_eventos (employee_number_id, id_evento) 
                                      VALUES " . implode(', ', $eventos_values);

                    $result_eventos = mysqli_query($this->db, $sql_insert_eventos);

                    if (!$result_eventos) {
                        throw new Exception('Error al insertar eventos: ' . mysqli_error($this->db));
                    }
                }
            }

            // Confirmar transacción
            mysqli_commit($this->db);

            $respuesta = array(
                'success' => true,
                'msg' => 'Encuesta guardada exitosamente',
                'id_respuesta' => $respuesta_id ?? null,
                'employee_number_id' => $data['employee_number_id'],
                'eventos_count' => isset($data['eventos_seleccionados']) ? count($data['eventos_seleccionados']) : 0
            );
        } catch (Exception $e) {
            // Revertir transacción en caso de error
            mysqli_rollback($this->db);

            $respuesta = array(
                'success' => false,
                'msg' => 'Error: ' . $e->getMessage(),
                'sql_error' => isset($sql_insert) ? $sql_insert : (isset($sql_update) ? $sql_update : ''),
                'employee_number_id' => $data['employee_number_id'] ?? null
            );
        }

        return json_encode($respuesta);
    }

    public function guardarEncuesta2($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        mysqli_begin_transaction($this->db);

        try {

            /* ===============================
           NORMALIZACIÓN NOM-035
        =============================== */

            // Convertir "0" a NULL automáticamente
            for ($i = 1; $i <= 74; $i++) {
                $field = 'p' . $i;
                if (isset($data[$field]) && ($data[$field] === "0" || $data[$field] === 0)) {
                    $data[$field] = null;
                }
            }

            // Sección Atención a clientes
            if (isset($data['p65']) && intval($data['p65']) === 2) {
                for ($i = 66; $i <= 69; $i++) {
                    $data['p' . $i] = null;
                }
            }

            // Sección Supervisión
            if (isset($data['p70']) && intval($data['p70']) === 2) {
                for ($i = 71; $i <= 74; $i++) {
                    $data['p' . $i] = null;
                }
            }

            /* ===============================
           VERIFICAR SI YA EXISTE RESPUESTA
        =============================== */

            $sql_check = "SELECT id_respuesta FROM respuestas_encuesta2 
                  WHERE employee_number_id = '" . mysqli_real_escape_string($this->db, $data['employee_number_id']) . "'
                  AND periodo = 3"; // Verificar solo para el periodo 2

            $result_check = mysqli_query($this->db, $sql_check);

            if (!$result_check) {
                throw new Exception('Error al verificar existencia: ' . mysqli_error($this->db));
            }

            $is_update = false;
            $respuesta_id = null;

            if (mysqli_num_rows($result_check) > 0) {
                $is_update = true;
                $respuesta_id = mysqli_fetch_assoc($result_check)['id_respuesta'];
            }

            /* ===============================
           CALCULAR PUNTAJES SEGÚN NOM-035
        =============================== */

            // Calcular puntajes de dominios específicos
            $puntajes = $this->calcularPuntajesNOM035($data);

            /* ===============================
           INSERTAR O ACTUALIZAR
        =============================== */

            if ($is_update) {
                // UPDATE
                $update_fields = array();

                // Campos de preguntas
                for ($i = 1; $i <= 74; $i++) {
                    $field = 'p' . $i;
                    if (array_key_exists($field, $data)) {
                        if ($data[$field] === null) {
                            $update_fields[] = "$field = NULL";
                        } else {
                            $update_fields[] = "$field = " . intval($data[$field]);
                        }
                    }
                }

                // Campos de puntajes calculados
                $update_fields[] = "puntaje_condiciones_ambientales = " . $puntajes['puntaje_condiciones_ambientales'];
                $update_fields[] = "puntaje_carga_trabajo = " . $puntajes['puntaje_carga_trabajo'];
                $update_fields[] = "puntaje_falta_control = " . $puntajes['puntaje_falta_control'];
                $update_fields[] = "puntaje_jornada_trabajo = " . $puntajes['puntaje_jornada_trabajo'];
                $update_fields[] = "puntaje_interferencia_relacion_trabajo_familia = " . $puntajes['puntaje_interferencia_relacion_trabajo_familia'];
                $update_fields[] = "puntaje_liderazgo = " . $puntajes['puntaje_liderazgo'];
                $update_fields[] = "puntaje_relaciones_trabajo = " . $puntajes['puntaje_relaciones_trabajo'];
                $update_fields[] = "puntaje_violencia = " . $puntajes['puntaje_violencia'];

                $update_fields[] = "puntaje_ambiente_trabajo = " . $puntajes['puntaje_ambiente_trabajo'];
                $update_fields[] = "puntaje_factores_propios_actividad = " . $puntajes['puntaje_factores_propios_actividad'];
                $update_fields[] = "puntaje_organizacion_tiempo_trabajo = " . $puntajes['puntaje_organizacion_tiempo_trabajo'];
                $update_fields[] = "puntaje_liderazgo_relaciones_trabajo = " . $puntajes['puntaje_liderazgo_relaciones_trabajo'];
                $update_fields[] = "puntaje_entorno_organizacional = " . $puntajes['puntaje_entorno_organizacional'];

                $update_fields[] = "puntaje_total = " . $puntajes['puntaje_total'];
                $update_fields[] = "riesgo_nivel = '" . $puntajes['riesgo_nivel'] . "'";
                $update_fields[] = "requiere_analisis_individual = " . ($puntajes['requiere_analisis_individual'] ? '1' : '0');
                $update_fields[] = "requiere_intervencion = " . ($puntajes['requiere_intervencion'] ? '1' : '0');

                $update_fields[] = "completado = 1";
                $update_fields[] = "periodo = 3"; // Mantener periodo 3
                $update_fields[] = "fecha_respuesta = CURRENT_TIMESTAMP";

                $sql_update = "UPDATE respuestas_encuesta2 SET 
                      " . implode(', ', $update_fields) . "
                      WHERE id_respuesta = " . $respuesta_id;

                if (!mysqli_query($this->db, $sql_update)) {
                    throw new Exception('Error al actualizar respuesta: ' . mysqli_error($this->db));
                }
            } else {
                // INSERT
                $fields = array("employee_number_id");
                $values = array("'" . mysqli_real_escape_string($this->db, $data['employee_number_id']) . "'");

                // Campos de preguntas
                for ($i = 1; $i <= 74; $i++) {
                    $field = 'p' . $i;
                    if (array_key_exists($field, $data)) {
                        $fields[] = $field;
                        if ($data[$field] === null) {
                            $values[] = "NULL";
                        } else {
                            $values[] = intval($data[$field]);
                        }
                    }
                }

                // Campos de puntajes calculados
                $fields[] = "puntaje_condiciones_ambientales";
                $values[] = $puntajes['puntaje_condiciones_ambientales'];

                $fields[] = "puntaje_carga_trabajo";
                $values[] = $puntajes['puntaje_carga_trabajo'];

                $fields[] = "puntaje_falta_control";
                $values[] = $puntajes['puntaje_falta_control'];

                $fields[] = "puntaje_jornada_trabajo";
                $values[] = $puntajes['puntaje_jornada_trabajo'];

                $fields[] = "puntaje_interferencia_relacion_trabajo_familia";
                $values[] = $puntajes['puntaje_interferencia_relacion_trabajo_familia'];

                $fields[] = "puntaje_liderazgo";
                $values[] = $puntajes['puntaje_liderazgo'];

                $fields[] = "puntaje_relaciones_trabajo";
                $values[] = $puntajes['puntaje_relaciones_trabajo'];

                $fields[] = "puntaje_violencia";
                $values[] = $puntajes['puntaje_violencia'];

                $fields[] = "puntaje_ambiente_trabajo";
                $values[] = $puntajes['puntaje_ambiente_trabajo'];

                $fields[] = "puntaje_factores_propios_actividad";
                $values[] = $puntajes['puntaje_factores_propios_actividad'];

                $fields[] = "puntaje_organizacion_tiempo_trabajo";
                $values[] = $puntajes['puntaje_organizacion_tiempo_trabajo'];

                $fields[] = "puntaje_liderazgo_relaciones_trabajo";
                $values[] = $puntajes['puntaje_liderazgo_relaciones_trabajo'];

                $fields[] = "puntaje_entorno_organizacional";
                $values[] = $puntajes['puntaje_entorno_organizacional'];

                $fields[] = "puntaje_total";
                $values[] = $puntajes['puntaje_total'];

                $fields[] = "riesgo_nivel";
                $values[] = "'" . $puntajes['riesgo_nivel'] . "'";

                $fields[] = "requiere_analisis_individual";
                $values[] = $puntajes['requiere_analisis_individual'] ? '1' : '0';

                $fields[] = "requiere_intervencion";
                $values[] = $puntajes['requiere_intervencion'] ? '1' : '0';

                $fields[] = "completado";
                $values[] = "1";

                $fields[] = "periodo"; // Agregar campo periodo
                $values[] = "3"; // Valor fijo 2

                $sql_insert = "INSERT INTO respuestas_encuesta2 (" . implode(', ', $fields) . ") 
                       VALUES (" . implode(', ', $values) . ")";

                if (!mysqli_query($this->db, $sql_insert)) {
                    throw new Exception('Error al insertar respuesta: ' . mysqli_error($this->db));
                }

                $respuesta_id = mysqli_insert_id($this->db);
            }

            /* ===============================
           ACTUALIZAR ESTADO EMPLEADO
        =============================== */

            mysqli_commit($this->db);

            return json_encode([
                'success' => true,
                'msg' => 'Encuesta 2 guardada exitosamente',
                'id_respuesta' => $respuesta_id,
                'employee_number_id' => $data['employee_number_id'],
                'riesgo_nivel' => $puntajes['riesgo_nivel']
            ]);
        } catch (Exception $e) {

            mysqli_rollback($this->db);

            return json_encode([
                'success' => false,
                'msg' => 'Error: ' . $e->getMessage(),
                'employee_number_id' => $data['employee_number_id'] ?? null
            ]);
        }
    }

    /* ===============================
       FUNCIÓN PARA CALCULAR PUNTAJES NOM-035
    =============================== */

    private function calcularPuntajesNOM035($data)
    {
        // Convertir valores a enteros y manejar nulls
        for ($i = 1; $i <= 74; $i++) {
            if (!isset($data['p' . $i]) || $data['p' . $i] === null) {
                $data['p' . $i] = 0; // Para cálculo, consideramos null como 0
            } else {
                $data['p' . $i] = intval($data['p' . $i]);
            }
        }

        // 1. Condiciones ambientales (p1-p5)
        $puntaje_condiciones_ambientales = 0;
        for ($i = 1; $i <= 5; $i++) {
            $puntaje_condiciones_ambientales += $data['p' . $i];
        }

        // 2. Carga de trabajo (p6-p12)
        $puntaje_carga_trabajo = 0;
        for ($i = 6; $i <= 12; $i++) {
            $puntaje_carga_trabajo += $data['p' . $i];
        }

        // 3. Falta de control sobre el trabajo (p23-p28)
        $puntaje_falta_control = 0;
        for ($i = 23; $i <= 28; $i++) {
            $puntaje_falta_control += $data['p' . $i];
        }

        // 4. Jornada de trabajo (p13-p22)
        $puntaje_jornada_trabajo = 0;
        for ($i = 13; $i <= 22; $i++) {
            $puntaje_jornada_trabajo += $data['p' . $i];
        }

        // 5. Interferencia en la relación trabajo-familia (p29-p30)
        $puntaje_interferencia = 0;
        for ($i = 29; $i <= 30; $i++) {
            $puntaje_interferencia += $data['p' . $i];
        }

        // 6. Liderazgo (p37-p41, p71-p74 si aplica)
        $puntaje_liderazgo = 0;
        for ($i = 37; $i <= 41; $i++) {
            $puntaje_liderazgo += $data['p' . $i];
        }
        if ($data['p70'] == 1) { // Si supervisa personal
            for ($i = 71; $i <= 74; $i++) {
                $puntaje_liderazgo += $data['p' . $i];
            }
        }

        // 7. Relaciones en el trabajo (p42-p46)
        $puntaje_relaciones_trabajo = 0;
        for ($i = 42; $i <= 46; $i++) {
            $puntaje_relaciones_trabajo += $data['p' . $i];
        }

        // 8. Violencia (p57-p64, p66-p69 si aplica)
        $puntaje_violencia = 0;
        for ($i = 57; $i <= 64; $i++) {
            $puntaje_violencia += $data['p' . $i];
        }
        if ($data['p65'] == 1) { // Si atiende clientes
            for ($i = 66; $i <= 69; $i++) {
                $puntaje_violencia += $data['p' . $i];
            }
        }

        // Categorías integradoras según NOM-035
        $puntaje_ambiente_trabajo = $puntaje_condiciones_ambientales;
        $puntaje_factores_propios_actividad = $puntaje_carga_trabajo + $puntaje_falta_control;
        $puntaje_organizacion_tiempo_trabajo = $puntaje_jornada_trabajo + $puntaje_interferencia;
        $puntaje_liderazgo_relaciones_trabajo = $puntaje_liderazgo + $puntaje_relaciones_trabajo;
        $puntaje_entorno_organizacional = $puntaje_violencia;

        // Puntaje total
        $puntaje_total = $puntaje_condiciones_ambientales +
            $puntaje_carga_trabajo +
            $puntaje_falta_control +
            $puntaje_jornada_trabajo +
            $puntaje_interferencia +
            $puntaje_liderazgo +
            $puntaje_relaciones_trabajo +
            $puntaje_violencia;

        // Determinar nivel de riesgo según NOM-035
        // Nota: Estos rangos deben ajustarse según los criterios específicos de tu organización
        if ($puntaje_total <= 50) {
            $riesgo_nivel = 'NULO_O_DESPRECIABLE';
            $requiere_analisis = false;
            $requiere_intervencion = false;
        } elseif ($puntaje_total <= 100) {
            $riesgo_nivel = 'BAJO';
            $requiere_analisis = true;
            $requiere_intervencion = false;
        } elseif ($puntaje_total <= 150) {
            $riesgo_nivel = 'MEDIO';
            $requiere_analisis = true;
            $requiere_intervencion = true;
        } elseif ($puntaje_total <= 200) {
            $riesgo_nivel = 'ALTO';
            $requiere_analisis = true;
            $requiere_intervencion = true;
        } else {
            $riesgo_nivel = 'MUY_ALTO';
            $requiere_analisis = true;
            $requiere_intervencion = true;
        }

        return [
            'puntaje_condiciones_ambientales' => $puntaje_condiciones_ambientales,
            'puntaje_carga_trabajo' => $puntaje_carga_trabajo,
            'puntaje_falta_control' => $puntaje_falta_control,
            'puntaje_jornada_trabajo' => $puntaje_jornada_trabajo,
            'puntaje_interferencia_relacion_trabajo_familia' => $puntaje_interferencia,
            'puntaje_liderazgo' => $puntaje_liderazgo,
            'puntaje_relaciones_trabajo' => $puntaje_relaciones_trabajo,
            'puntaje_violencia' => $puntaje_violencia,

            'puntaje_ambiente_trabajo' => $puntaje_ambiente_trabajo,
            'puntaje_factores_propios_actividad' => $puntaje_factores_propios_actividad,
            'puntaje_organizacion_tiempo_trabajo' => $puntaje_organizacion_tiempo_trabajo,
            'puntaje_liderazgo_relaciones_trabajo' => $puntaje_liderazgo_relaciones_trabajo,
            'puntaje_entorno_organizacional' => $puntaje_entorno_organizacional,

            'puntaje_total' => $puntaje_total,
            'riesgo_nivel' => $riesgo_nivel,
            'requiere_analisis_individual' => $requiere_analisis,
            'requiere_intervencion' => $requiere_intervencion
        ];
    }

    public function consultarEncuesta1($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT 
                    r.id_respuesta,
                    r.employee_number_id,
                    DATE_FORMAT(r.fecha_respuesta, '%d/%m/%Y %H:%i:%s') AS fecha_respuesta,
                    r.p1, r.p2, r.p3, r.p4, r.p5,
                    r.p6, r.p7, r.p8, r.p9, r.p10,
                    r.p11, r.p12, r.p13, r.p14, r.p15,
                    r.completado,
                    e.name AS nombre_empleado
                FROM respuestas_encuesta1 r
                INNER JOIN employees e ON r.employee_number_id = e.employee_number_id
                WHERE r.employee_number_id = '" . mysqli_real_escape_string($this->db, $data['employee_number_id']) . "'
                ORDER BY r.fecha_respuesta DESC";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $datos = array();

            while ($row = mysqli_fetch_assoc($result)) {
                $datos[] = $row;
            }

            $respuesta = array(
                'error' => false,
                'msg' => count($datos) > 0 ? 'Se encontraron respuestas' : 'No hay respuestas registradas',
                'sql' => $sql,
                'datos' => $datos,
                'total' => count($datos)
            );
        } else {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'sql' => $sql,
                'datos' => []
            );
        }

        return json_encode($respuesta);
    }

    public function consultarEncuesta1Total()
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT 
                    r.id_respuesta,
                    r.employee_number_id,
                    DATE_FORMAT(r.fecha_respuesta, '%d/%m/%Y %H:%i:%s') AS fecha_respuesta,
                    r.p1, r.p2, r.p3, r.p4, r.p5,
                    r.p6, r.p7, r.p8, r.p9, r.p10,
                    r.p11, r.p12, r.p13, r.p14, r.p15,
                    r.completado,
                    e.name AS nombre_empleado
                FROM respuestas_encuesta1 r
                INNER JOIN employees e ON r.employee_number_id = e.employee_number_id
                ORDER BY r.fecha_respuesta DESC";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $datos = array();

            while ($row = mysqli_fetch_assoc($result)) {
                $datos[] = $row;
            }

            $respuesta = array(
                'error' => false,
                'msg' => count($datos) > 0 ? 'Se encontraron respuestas' : 'No hay respuestas registradas',
                'sql' => $sql,
                'datos' => $datos,
                'total' => count($datos)
            );
        } else {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'sql' => $sql,
                'datos' => []
            );
        }

        return json_encode($respuesta);
    }

    // Método para consultar Encuesta 2 (Guía III) - NOM-035
    public function consultarEncuesta2($data): bool|string
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT 
                    r.id_respuesta,
                    r.employee_number_id,
                    DATE_FORMAT(r.fecha_respuesta, '%d/%m/%Y %H:%i:%s') AS fecha_respuesta,
                    r.p1, r.p2, r.p3, r.p4, r.p5,
                    r.p6, r.p7, r.p8, r.p9, r.p10,
                    r.p11, r.p12, r.p13, r.p14, r.p15,
                    r.p16, r.p17, r.p18, r.p19, r.p20,
                    r.p21, r.p22, r.p23, r.p24, r.p25,
                    r.p26, r.p27, r.p28, r.p29, r.p30,
                    r.p31, r.p32, r.p33, r.p34, r.p35,
                    r.p36, r.p37, r.p38, r.p39, r.p40,
                    r.p41, r.p42, r.p43, r.p44, r.p45,
                    r.p46, r.p47, r.p48, r.p49, r.p50,
                    r.p51, r.p52, r.p53, r.p54, r.p55,
                    r.p56, r.p57, r.p58, r.p59, r.p60,
                    r.p61, r.p62, r.p63, r.p64,
                    r.completado,
                    r.puntaje_total,
                    r.riesgo_nivel,
                    e.name AS nombre_empleado
                FROM respuestas_encuesta2 r
                INNER JOIN employees e ON r.employee_number_id = e.employee_number_id
                WHERE r.employee_number_id = '" . mysqli_real_escape_string($this->db, $data['employee_number_id']) . "'
                ORDER BY r.fecha_respuesta DESC";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $datos = array();

            while ($row = mysqli_fetch_assoc($result)) {
                $datos[] = $row;
            }

            $respuesta = array(
                'error' => false,
                'msg' => count($datos) > 0 ? 'Se encontraron respuestas' : 'No hay respuestas registradas',
                'sql' => $sql,
                'datos' => $datos,
                'total' => count($datos)
            );
        } else {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'sql' => $sql,
                'datos' => []
            );
        }

        return json_encode($respuesta);
    }
    public function consultarEncuesta2Total($data): bool|string
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT 
                    r.id_respuesta,
                    r.employee_number_id,
                    DATE_FORMAT(r.fecha_respuesta, '%d/%m/%Y %H:%i:%s') AS fecha_respuesta,
                    r.p1, r.p2, r.p3, r.p4, r.p5,
                    r.p6, r.p7, r.p8, r.p9, r.p10,
                    r.p11, r.p12, r.p13, r.p14, r.p15,
                    r.p16, r.p17, r.p18, r.p19, r.p20,
                    r.p21, r.p22, r.p23, r.p24, r.p25,
                    r.p26, r.p27, r.p28, r.p29, r.p30,
                    r.p31, r.p32, r.p33, r.p34, r.p35,
                    r.p36, r.p37, r.p38, r.p39, r.p40,
                    r.p41, r.p42, r.p43, r.p44, r.p45,
                    r.p46, r.p47, r.p48, r.p49, r.p50,
                    r.p51, r.p52, r.p53, r.p54, r.p55,
                    r.p56, r.p57, r.p58, r.p59, r.p60,
                    r.p61, r.p62, r.p63, r.p64,
                    e.name AS nombre_empleado
                FROM respuestas_encuesta2 r
                INNER JOIN employees e ON r.employee_number_id = e.employee_number_id
                WHERE periodo = '" . mysqli_real_escape_string($this->db, $data['periodo']) . "'
                ORDER BY r.fecha_respuesta DESC";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $datos = array();

            while ($row = mysqli_fetch_assoc($result)) {
                $datos[] = $row;
            }

            $respuesta = array(
                'error' => false,
                'msg' => count($datos) > 0 ? 'Se encontraron respuestas' : 'No hay respuestas registradas',
                'sql' => $sql,
                'datos' => $datos,
                'total' => count($datos)
            );
        } else {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'sql' => $sql,
                'datos' => []
            );
        }

        return json_encode($respuesta);
    }
    // Método para consultar Eventos Traumáticos del empleado - NOM-035
    public function consultarEventosTraumaticos($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT 
                    ee.id,
                    ee.employee_number_id,
                    DATE_FORMAT(ee.fecha_seleccion, '%d/%m/%Y %H:%i:%s') AS fecha_seleccion,
                    et.codigo,
                    et.descripcion,
                    et.activo,
                    e.name AS nombre_empleado
                FROM empleado_eventos ee
                INNER JOIN eventos_traumaticos et ON ee.id_evento = et.id_evento
                INNER JOIN employees e ON ee.employee_number_id = e.employee_number_id
                WHERE ee.employee_number_id = '" . mysqli_real_escape_string($this->db, $data['employee_number_id']) . "'
                AND et.activo = 1
                ORDER BY ee.fecha_seleccion DESC";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $datos = array();

            while ($row = mysqli_fetch_assoc($result)) {
                $datos[] = $row;
            }

            $respuesta = array(
                'error' => false,
                'msg' => count($datos) > 0 ? 'Se encontraron eventos' : 'No hay eventos registrados',
                'sql' => $sql,
                'datos' => $datos,
                'total' => count($datos)
            );
        } else {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'sql' => $sql,
                'datos' => []
            );
        }

        return json_encode($respuesta);
    }

    // Método para consultar datos del dashboard general
    public function consultarDashboardGeneral()
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        try {
            // 1. Obtener total de empleados activos
            $sql_total = "SELECT COUNT(*) as total FROM employees WHERE active = 1";
            $result_total = mysqli_query($this->db, $sql_total);
            $total_empleados = mysqli_fetch_assoc($result_total)['total'];

            // 2. Obtener empleados que completaron Encuesta 1
            $sql_encuesta1 = "SELECT COUNT(DISTINCT employee_number_id) as total 
                         FROM respuestas_encuesta1 
                         WHERE completado = 1";
            $result_enc1 = mysqli_query($this->db, $sql_encuesta1);
            $encuesta1_completada = mysqli_fetch_assoc($result_enc1)['total'];

            // 3. Obtener empleados que completaron Encuesta 2
            $sql_encuesta2 = "SELECT COUNT(DISTINCT employee_number_id) as total 
                         FROM respuestas_encuesta2 
                         WHERE completado = 1";
            $result_enc2 = mysqli_query($this->db, $sql_encuesta2);
            $encuesta2_completada = mysqli_fetch_assoc($result_enc2)['total'];

            // 4. Obtener empleados con eventos traumáticos
            $sql_eventos = "SELECT COUNT(DISTINCT ee.employee_number_id) as total 
                       FROM empleado_eventos ee
                       INNER JOIN eventos_traumaticos et ON ee.id_evento = et.id_evento
                       WHERE et.activo = 1";
            $result_eventos = mysqli_query($this->db, $sql_eventos);
            $empleados_con_eventos = mysqli_fetch_assoc($result_eventos)['total'];

            // 5. Distribución de niveles de riesgo
            $sql_riesgo = "SELECT 
                      COALESCE(riesgo_nivel, 'SIN_EVALUAR') as nivel,
                      COUNT(*) as total
                      FROM (
                          SELECT DISTINCT e.employee_number_id, 
                                 COALESCE(r2.riesgo_nivel, 'SIN_EVALUAR') as riesgo_nivel
                          FROM employees e
                          LEFT JOIN respuestas_encuesta2 r2 ON e.employee_number_id = r2.employee_number_id
                          WHERE e.active = 1
                      ) as subquery
                      GROUP BY nivel";

            $result_riesgo = mysqli_query($this->db, $sql_riesgo);
            $distribucion_riesgo = array();
            $total_evaluados = 0;

            while ($row = mysqli_fetch_assoc($result_riesgo)) {
                $distribucion_riesgo[$row['nivel']] = (int) $row['total'];
                if ($row['nivel'] != 'SIN_EVALUAR') {
                    $total_evaluados += $row['total'];
                }
            }

            // Agregar total
            $distribucion_riesgo['total_empleados'] = $total_empleados;
            $distribucion_riesgo['total_evaluados'] = $total_evaluados;

            // 6. Estadísticas de respuestas Encuesta 1 (SI/NO)
            $sql_respuestas1 = "SELECT 
                           SUM(CASE WHEN p1 = 'SI' THEN 1 ELSE 0 END) as p1_si,
                           SUM(CASE WHEN p1 = 'NO' THEN 1 ELSE 0 END) as p1_no,
                           SUM(CASE WHEN p2 = 'SI' THEN 1 ELSE 0 END) as p2_si,
                           SUM(CASE WHEN p2 = 'NO' THEN 1 ELSE 0 END) as p2_no,
                           SUM(CASE WHEN p3 = 'SI' THEN 1 ELSE 0 END) as p3_si,
                           SUM(CASE WHEN p3 = 'NO' THEN 1 ELSE 0 END) as p3_no,
                           SUM(CASE WHEN p4 = 'SI' THEN 1 ELSE 0 END) as p4_si,
                           SUM(CASE WHEN p4 = 'NO' THEN 1 ELSE 0 END) as p4_no,
                           SUM(CASE WHEN p5 = 'SI' THEN 1 ELSE 0 END) as p5_si,
                           SUM(CASE WHEN p5 = 'NO' THEN 1 ELSE 0 END) as p5_no,
                           SUM(CASE WHEN p6 = 'SI' THEN 1 ELSE 0 END) as p6_si,
                           SUM(CASE WHEN p6 = 'NO' THEN 1 ELSE 0 END) as p6_no,
                           SUM(CASE WHEN p7 = 'SI' THEN 1 ELSE 0 END) as p7_si,
                           SUM(CASE WHEN p7 = 'NO' THEN 1 ELSE 0 END) as p7_no,
                           SUM(CASE WHEN p8 = 'SI' THEN 1 ELSE 0 END) as p8_si,
                           SUM(CASE WHEN p8 = 'NO' THEN 1 ELSE 0 END) as p8_no,
                           SUM(CASE WHEN p9 = 'SI' THEN 1 ELSE 0 END) as p9_si,
                           SUM(CASE WHEN p9 = 'NO' THEN 1 ELSE 0 END) as p9_no,
                           SUM(CASE WHEN p10 = 'SI' THEN 1 ELSE 0 END) as p10_si,
                           SUM(CASE WHEN p10 = 'NO' THEN 1 ELSE 0 END) as p10_no,
                           SUM(CASE WHEN p11 = 'SI' THEN 1 ELSE 0 END) as p11_si,
                           SUM(CASE WHEN p11 = 'NO' THEN 1 ELSE 0 END) as p11_no,
                           SUM(CASE WHEN p12 = 'SI' THEN 1 ELSE 0 END) as p12_si,
                           SUM(CASE WHEN p12 = 'NO' THEN 1 ELSE 0 END) as p12_no,
                           SUM(CASE WHEN p13 = 'SI' THEN 1 ELSE 0 END) as p13_si,
                           SUM(CASE WHEN p13 = 'NO' THEN 1 ELSE 0 END) as p13_no,
                           SUM(CASE WHEN p14 = 'SI' THEN 1 ELSE 0 END) as p14_si,
                           SUM(CASE WHEN p14 = 'NO' THEN 1 ELSE 0 END) as p14_no,
                           SUM(CASE WHEN p15 = 'SI' THEN 1 ELSE 0 END) as p15_si,
                           SUM(CASE WHEN p15 = 'NO' THEN 1 ELSE 0 END) as p15_no
                           FROM respuestas_encuesta1 
                           WHERE completado = 1";

            $result_resp1 = mysqli_query($this->db, $sql_respuestas1);
            $respuestas_data = mysqli_fetch_assoc($result_resp1);

            // Calcular totales SI y NO
            $total_si = 0;
            $total_no = 0;

            for ($i = 1; $i <= 15; $i++) {
                $total_si += $respuestas_data["p{$i}_si"] ?? 0;
                $total_no += $respuestas_data["p{$i}_no"] ?? 0;
            }

            $respuestas_encuesta1 = array(
                'total_si' => $total_si,
                'total_no' => $total_no,
                'sin_responder' => ($total_empleados * 15) - ($total_si + $total_no),
                'porcentaje_si' => ($total_si + $total_no) > 0 ? round(($total_si / ($total_si + $total_no)) * 100, 2) : 0
            );

            // 7. Eventos traumáticos más comunes (Top 10)
            $sql_eventos_comunes = "SELECT 
                               et.codigo,
                               et.descripcion,
                               COUNT(DISTINCT ee.employee_number_id) as total_empleados,
                               COUNT(ee.id) as total_ocurrencias
                               FROM empleado_eventos ee
                               INNER JOIN eventos_traumaticos et ON ee.id_evento = et.id_evento
                               WHERE et.activo = 1
                               GROUP BY et.id_evento, et.codigo, et.descripcion
                               ORDER BY total_empleados DESC
                               LIMIT 10";

            $result_eventos_comunes = mysqli_query($this->db, $sql_eventos_comunes);
            $eventos_comunes = array();

            while ($row = mysqli_fetch_assoc($result_eventos_comunes)) {
                $eventos_comunes[] = $row;
            }

            // 8. Tendencia mensual (últimos 6 meses)
            $sql_tendencia = "SELECT 
                         DATE_FORMAT(fecha_respuesta, '%Y-%m') as mes,
                         COUNT(DISTINCT employee_number_id) as total_encuestas
                         FROM respuestas_encuesta2 
                         WHERE fecha_respuesta >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                         AND completado = 1
                         GROUP BY DATE_FORMAT(fecha_respuesta, '%Y-%m')
                         ORDER BY mes DESC
                         LIMIT 6";

            $result_tendencia = mysqli_query($this->db, $sql_tendencia);
            $tendencia_mensual = array();

            while ($row = mysqli_fetch_assoc($result_tendencia)) {
                $tendencia_mensual[] = $row;
            }

            // Preparar respuesta consolidada
            $datos_dashboard = array(
                'total_empleados' => (int) $total_empleados,
                'encuesta1_completada' => (int) $encuesta1_completada,
                'encuesta2_completada' => (int) $encuesta2_completada,
                'empleados_con_eventos' => (int) $empleados_con_eventos,
                'distribucion_riesgo' => $distribucion_riesgo,
                'respuestas_encuesta1' => $respuestas_encuesta1,
                'eventos_comunes' => $eventos_comunes,
                'tendencia_mensual' => $tendencia_mensual,
                'fecha_consulta' => date('Y-m-d H:i:s')
            );

            $respuesta = array(
                'error' => false,
                'msg' => 'Datos del dashboard obtenidos exitosamente',
                'datos' => $datos_dashboard
            );
        } catch (Exception $e) {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error al obtener datos del dashboard: ' . $e->getMessage(),
                'datos' => array()
            );
        }

        return json_encode($respuesta);
    }

    public function consultarEvaluacionesTodosEmpleados($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT 
            e.employee_number_id,
            e.name,
            r2.p1, r2.p2, r2.p3, r2.p4, r2.p5,
            r2.p6, r2.p7, r2.p8, r2.p9, r2.p10,
            r2.p11, r2.p12, r2.p13, r2.p14, r2.p15,
            r2.p16, r2.p17, r2.p18, r2.p19, r2.p20,
            r2.p21, r2.p22, r2.p23, r2.p24, r2.p25,
            r2.p26, r2.p27, r2.p28, r2.p29, r2.p30,
            r2.p31, r2.p32, r2.p33, r2.p34, r2.p35,
            r2.p36, r2.p37, r2.p38, r2.p39, r2.p40,
            r2.p41, r2.p42, r2.p43, r2.p44, r2.p45,
            r2.p46, r2.p47, r2.p48, r2.p49, r2.p50,
            r2.p51, r2.p52, r2.p53, r2.p54, r2.p55,
            r2.p56, r2.p57, r2.p58, r2.p59, r2.p60,
            r2.p61, r2.p62, r2.p63, r2.p64, r2.p65,
            r2.p66, r2.p67, r2.p68, r2.p69, r2.p70,
            r2.p71, r2.p72, r2.p73, r2.p74
        FROM respuestas_encuesta2 r2
        INNER JOIN employees e ON r2.employee_number_id = e.employee_number_id
        INNER JOIN (
            SELECT employee_number_id, MAX(fecha_respuesta) as max_fecha
            FROM respuestas_encuesta2
            WHERE completado = 1
            GROUP BY employee_number_id
        ) ultima ON r2.employee_number_id = ultima.employee_number_id 
                AND r2.fecha_respuesta = ultima.max_fecha
                where periodo = '" . mysqli_real_escape_string($this->db, $data['periodo']) . "'
        ORDER BY e.name ASC";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $datos = array();

            $GRUPO_A = [1, 4, 23, 24, 25, 26, 27, 28, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 55, 56, 57];

            $DOMINIOS_CONFIG = [
                'Condiciones en el ambiente de trabajo' => [
                    'items' => [1, 2, 3, 4, 5],
                    'rangos' => ['Nulo' => [0, 4], 'Bajo' => [5, 8], 'Medio' => [9, 10], 'Alto' => [11, 13], 'MuyAlto' => [14, 100]]
                ],
                'Carga de trabajo' => [
                    'items' => [6, 7, 8, 9, 10, 11, 12, 65, 66, 67, 68, 13, 14, 15, 16],
                    'rangos' => ['Nulo' => [0, 14], 'Bajo' => [15, 20], 'Medio' => [21, 26], 'Alto' => [27, 36], 'MuyAlto' => [37, 100]]
                ],
                'Falta de control sobre el trabajo' => [
                    'items' => [23, 24, 25, 26, 27, 28, 29, 30, 35, 36],
                    'rangos' => ['Nulo' => [0, 10], 'Bajo' => [11, 15], 'Medio' => [16, 20], 'Alto' => [21, 24], 'MuyAlto' => [25, 100]]
                ],
                'Jornada de trabajo' => [
                    'items' => [17, 18],
                    'rangos' => ['Nulo' => [0, 0], 'Bajo' => [1, 1], 'Medio' => [2, 3], 'Alto' => [4, 5], 'MuyAlto' => [6, 100]]
                ],
                'Interferencia en la relación trabajo-familia' => [
                    'items' => [19, 20, 21, 22],
                    'rangos' => ['Nulo' => [0, 3], 'Bajo' => [4, 5], 'Medio' => [6, 7], 'Alto' => [8, 9], 'MuyAlto' => [10, 100]]
                ],
                'Liderazgo' => [
                    'items' => [31, 32, 33, 34, 37, 38, 39, 40, 41],
                    'rangos' => ['Nulo' => [0, 8], 'Bajo' => [9, 11], 'Medio' => [12, 15], 'Alto' => [16, 19], 'MuyAlto' => [20, 100]]
                ],
                'Relaciones en el trabajo' => [
                    'items' => [42, 43, 44, 45, 46, 69, 70, 71, 72],
                    'rangos' => ['Nulo' => [0, 9], 'Bajo' => [10, 12], 'Medio' => [13, 16], 'Alto' => [17, 20], 'MuyAlto' => [21, 100]]
                ],
                'Violencia' => [
                    'items' => [57, 58, 59, 60, 61, 62, 63, 64],
                    'rangos' => ['Nulo' => [0, 6], 'Bajo' => [7, 9], 'Medio' => [10, 12], 'Alto' => [13, 15], 'MuyAlto' => [16, 100]]
                ],
                'Reconocimiento del desempeño' => [
                    'items' => [47, 48, 49, 50, 51, 52],
                    'rangos' => ['Nulo' => [0, 5], 'Bajo' => [6, 9], 'Medio' => [10, 13], 'Alto' => [14, 17], 'MuyAlto' => [18, 100]]
                ],
                'Insuficiente sentido de pertenencia e inestabilidad' => [
                    'items' => [53, 54, 55, 56],
                    'rangos' => ['Nulo' => [0, 3], 'Bajo' => [4, 5], 'Medio' => [6, 7], 'Alto' => [8, 9], 'MuyAlto' => [10, 100]]
                ]
            ];

            $RANGOS_CATEGORIA = [
                'Ambiente de trabajo' => ['Nulo' => [0, 4], 'Bajo' => [5, 8], 'Medio' => [9, 10], 'Alto' => [11, 13], 'MuyAlto' => [14, 100]],
                'Factores propios de la actividad' => ['Nulo' => [0, 14], 'Bajo' => [15, 29], 'Medio' => [30, 44], 'Alto' => [45, 59], 'MuyAlto' => [60, 100]],
                'Organización del tiempo de trabajo' => ['Nulo' => [0, 4], 'Bajo' => [5, 6], 'Medio' => [7, 9], 'Alto' => [10, 12], 'MuyAlto' => [13, 100]],
                'Liderazgo y relaciones en el trabajo' => ['Nulo' => [0, 13], 'Bajo' => [14, 28], 'Medio' => [29, 41], 'Alto' => [42, 57], 'MuyAlto' => [58, 100]],
                'Entorno organizacional' => ['Nulo' => [0, 9], 'Bajo' => [10, 13], 'Medio' => [14, 17], 'Alto' => [18, 22], 'MuyAlto' => [23, 100]]
            ];

            function obtenerPuntajeNOM035($itemNumero, $valorRespuesta, $GRUPO_A)
            {
                $valor = intval($valorRespuesta);
                if (in_array($itemNumero, $GRUPO_A)) {
                    return $valor - 1;
                } else {
                    return 5 - $valor;
                }
            }

            while ($row = mysqli_fetch_assoc($result)) {
                // Calcular puntajes para cada dominio
                $puntajesDominio = [];
                foreach ($DOMINIOS_CONFIG as $dom => $cfg) {
                    $puntajesDominio[$dom] = 0;
                    foreach ($cfg['items'] as $item) {
                        $campo = 'p' . $item;
                        if (isset($row[$campo]) && $row[$campo] !== null && $row[$campo] !== '') {
                            $puntajesDominio[$dom] += obtenerPuntajeNOM035($item, $row[$campo], $GRUPO_A);
                        }
                    }
                }

                // Calcular puntajes para cada categoría
                $puntajesCategoria = [
                    'Ambiente de trabajo' => 0,
                    'Factores propios de la actividad' => 0,
                    'Organización del tiempo de trabajo' => 0,
                    'Liderazgo y relaciones en el trabajo' => 0,
                    'Entorno organizacional' => 0
                ];

                for ($i = 1; $i <= 72; $i++) {  // ⚠️ Cambiado de 74 a 72 para coincidir con JS
                    $campo = 'p' . $i;
                    if (isset($row[$campo]) && $row[$campo] !== null && $row[$campo] !== '') {
                        $punt = obtenerPuntajeNOM035($i, $row[$campo], $GRUPO_A);

                        if ($i >= 1 && $i <= 5) {
                            $puntajesCategoria['Ambiente de trabajo'] += $punt;
                        } else if (in_array($i, [6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 65, 66, 67, 68])) {
                            $puntajesCategoria['Factores propios de la actividad'] += $punt;
                        } else if (in_array($i, [17, 18, 19, 20, 21, 22])) {
                            $puntajesCategoria['Organización del tiempo de trabajo'] += $punt;
                        }
                        // ✅ CORREGIDO: Eliminadas las preguntas 35 y 36 (ahora coincide con JavaScript)
                        else if (in_array($i, [31, 32, 33, 34, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 57, 58, 59, 60, 61, 62, 63, 64, 69, 70, 71, 72])) {
                            $puntajesCategoria['Liderazgo y relaciones en el trabajo'] += $punt;
                        } else if (in_array($i, [47, 48, 49, 50, 51, 52, 53, 54, 55, 56])) {
                            $puntajesCategoria['Entorno organizacional'] += $punt;
                        }
                    }
                }

                // Calcular niveles
                $nivelesDominio = [];
                foreach ($puntajesDominio as $dom => $punt) {
                    $nivelEncontrado = false;
                    foreach ($DOMINIOS_CONFIG[$dom]['rangos'] as $nivel => $rango) {
                        if ($punt >= $rango[0] && $punt <= $rango[1]) {
                            $nivelesDominio[$dom] = $nivel;
                            $nivelEncontrado = true;
                            break;
                        }
                    }
                    if (!$nivelEncontrado) {
                        $nivelesDominio[$dom] = 'N/A';
                    }
                }

                $nivelesCategoria = [];
                foreach ($puntajesCategoria as $cat => $punt) {
                    $nivelEncontrado = false;
                    foreach ($RANGOS_CATEGORIA[$cat] as $nivel => $rango) {
                        if ($punt >= $rango[0] && $punt <= $rango[1]) {
                            $nivelesCategoria[$cat] = $nivel;
                            $nivelEncontrado = true;
                            break;
                        }
                    }
                    if (!$nivelEncontrado) {
                        $nivelesCategoria[$cat] = 'N/A';
                    }
                }

                $datos[] = [
                    'employee_number_id' => $row['employee_number_id'],
                    'name' => $row['name'],
                    'niveles_categoria' => $nivelesCategoria,
                    'niveles_dominio' => $nivelesDominio
                ];
            }

            $respuesta = array(
                'error' => false,
                'msg' => count($datos) > 0 ? 'Se encontraron empleados con evaluación' : 'No hay empleados activos con evaluación registrada',
                'datos' => $datos,
                'total' => count($datos)
            );
        } else {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'datos' => []
            );
        }

        return json_encode($respuesta);
    }
}
