<?php

class encuestas_model
{
    private $db;

    public function __construct()
    {
        // Asume que Conectar::conexion() está configurado adecuadamente
        $this->db = Conectar::conexion();
        mysqli_set_charset($this->db, 'utf8');
    }

    public function consultarModulos_ClimaLaboral()
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT 
                    modu.id_modulo,
                    modu.nombre_modulo,
                    modu.descripcion,
                    modu.orden,
                    modu.activo,
                    modu.fecha_creacion,
                    COUNT(pre.id_pregunta) AS total_preguntas
                FROM e_climalab_modulos AS modu
                LEFT JOIN e_climalab_preguntas AS pre 
                    ON modu.id_modulo = pre.id_modulo
                GROUP BY 
                    modu.id_modulo, modu.nombre_modulo, modu.descripcion, modu.orden, modu.activo, modu.fecha_creacion
                ORDER BY modu.orden;";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $modulos = array();

            while ($row = mysqli_fetch_assoc($result)) {
                $modulos[] = $row;
            }

            $respuesta = array(
                'error' => false,
                'msg' => 'Se encontraron modulos',
                'sql' => $sql,
                'registros' => $modulos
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

    public function crearModulo_ClimaLaboral($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $consultarExistencia = $this->consultarExistenciaModulo_ClimaLaboral($data['activo'], $data['orden'], null);

        if ($consultarExistencia['resultado'] > 0) {
            $respuesta = array(
                'error' => false,
                'msg' => 'Ya existe un modulo activo con el mismo orden',
                'sql' => '',
                'resultado' => '',
                'creado' => false
            );
        } else {

            $values = "";
            $values .= "'" . $data['nombre'] . "',";
            $values .= "'" . $data['descripcion'] . "',";
            $values .= "" . $data['orden'] . ",";
            $values .= "" . $data['activo'] . ",";
            $values = rtrim($values, ',');

            $sql = "INSERT INTO e_climalab_modulos (
                        nombre_modulo, 
                        descripcion,
                        orden,
                        activo) 
                        VALUES (" . $values . ")";

            $result = mysqli_query($this->db, $sql);

            if (!$result) {

                $respuesta = array(
                    'error' => true,
                    'msg' => 'Error al insertar: ' . mysqli_error($this->db),
                    'sql' => $sql,
                    'resultado' => ''
                );
            } else {
                $lastInsertId = mysqli_insert_id($this->db);

                $respuesta = array(
                    'error' => false,
                    'msg' => 'Todo Bien',
                    'sql' => $sql,
                    'resultado' => $result,
                    'id' => $lastInsertId,
                    'datos' => $data,
                    'creado' => true
                );
            }
        }

        return json_encode($respuesta);
    }
    public function consultarExistenciaModulo_ClimaLaboral($activo, $orden, $id)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");
        $condicion = '';
        $condicion .= " AND orden =   $orden  ";
        $condicion .= " AND activo =  $activo ";
        if ($id != null) {
            $condicion .= " AND id_modulo !=  $id ";
        }

        $sql = "SELECT count(*) total FROM e_climalab_modulos where 1=1 " . $condicion;

        $result = mysqli_query($this->db, $sql);

        if (!$result) {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'sql' => $sql,
                'resultado' => ''
            );
        } else {
            $row = mysqli_fetch_assoc($result);

            $respuesta = array(
                'error' => false,
                'msg' => 'Todo Bien',
                'sql' => $sql,
                'resultado' => $row['total']
            );
        }
        return $respuesta;
    }

    public function consultarPreguntas_ClimaLaboral($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");
        $condiciones = '';
        $condiciones .= ' AND id_modulo = ' . $data['id_modulo'] . '';
        $sql = "SELECT
                id_pregunta,
                id_modulo,
                texto_pregunta,
                tipo_respuesta,
                orden,
                activa,
                fecha_creacion
                FROM e_climalab_preguntas WHERE 1=1 " . $condiciones . " ORDER BY id_pregunta DESC";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $preguntas = array();

            while ($row = mysqli_fetch_assoc($result)) {
                $preguntas[] = $row;
            }

            $respuesta = array(
                'error' => false,
                'msg' => 'Se encontraron preguntas',
                'sql' => $sql,
                'registros' => $preguntas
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

    public function guardarPregunta_ClimaLaboral($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $consultarExistencia = $this->consultarExistenciaOrden($data['id_modulo_select'], $data['orden'], $data['activa'], null);

        if ($consultarExistencia['resultado'] > 0) {
            $respuesta = array(
                'error' => false,
                'msg' => 'Ya existe una pregunta activa con el mismo orden',
                'sql' => '',
                'resultado' => '',
                'creado' => false
            );
        } else {

            $values = "";
            $values .= "" . $data['id_modulo_select'] . ",";
            $values .= "'" . $data['texto_pregunta'] . "',";
            $values .= "'" . $data['tipo_respuesta'] . "',";
            $values .= "" . $data['orden'] . ",";
            $values .= "" . $data['activa'] . ",";
            $values = rtrim($values, ',');

            $sql = "INSERT INTO e_climalab_preguntas (
                        id_modulo, 
                        texto_pregunta,
                        tipo_respuesta,
                        orden,
                        activa) 
                        VALUES (" . $values . ")";

            $result = mysqli_query($this->db, $sql);

            if (!$result) {

                $respuesta = array(
                    'error' => true,
                    'msg' => 'Error al insertar: ' . mysqli_error($this->db),
                    'sql' => $sql,
                    'resultado' => ''
                );
            } else {
                $lastInsertId = mysqli_insert_id($this->db);

                $respuesta = array(
                    'error' => false,
                    'msg' => 'Se a creado la pregunta',
                    'sql' => $sql,
                    'resultado' => $result,
                    'id' => $lastInsertId,
                    'datos' => $data,
                    'creado' => true
                );
            }
        }

        return json_encode($respuesta);
    }

    public function consultarExistenciaOrden($id_modulo, $orden, $activa, $id)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");
        $condicion = '';
        $condicion .= " AND id_modulo =   $id_modulo  ";
        $condicion .= " AND orden =   $orden  ";
        $condicion .= " AND activa =  $activa ";
        if ($id != null) {
            $condicion .= " AND id_pregunta !=  $id ";
        }


        $sql = "SELECT count(*) total FROM e_climalab_preguntas where 1=1 " . $condicion;

        $result = mysqli_query($this->db, $sql);

        if (!$result) {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'sql' => $sql,
                'resultado' => ''
            );
        } else {
            $row = mysqli_fetch_assoc($result);

            $respuesta = array(
                'error' => false,
                'msg' => 'Todo Bien',
                'sql' => $sql,
                'resultado' => $row['total']
            );
        }
        return $respuesta;
    }

    public function actualizarPregunta_ClimaLaboral($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        if (!isset($_SESSION)) {
            session_start();
        }
        $consultarExistencia = $this->consultarExistenciaOrden($data['id_modulo_select'], $data['orden'], $data['activa'], $data['id_pregunta']);
        if ($consultarExistencia['resultado'] > 0) {
            $respuesta = array(
                'error' => false,
                'msg' => 'Ya existe una pregunta activa con el mismo orden',
                'sql' => '',
                'resultado' => '',
                'cambio' => false
            );
        } else {

            $set = '';
            $set .= "id_modulo = " . $data['id_modulo_select'] . ",";
            $set .= "texto_pregunta = '" . $data['texto_pregunta'] . "',";
            $set .= "tipo_respuesta = '" . $data['tipo_respuesta'] . "',";
            $set .= "orden = " . $data['orden'] . ",";
            $set .= "activa = " . $data['activa'] . ",";
            $set = substr($set, 0, -1);
            $condicion = "id_pregunta = " . $data['id_pregunta'] . "";

            $sqlUpdate = "UPDATE e_climalab_preguntas SET " . $set . " WHERE " . $condicion . "";

            $resultUpdate = mysqli_query($this->db, $sqlUpdate);

            if (!$resultUpdate) {
                $respuesta = array(
                    'error' => true,
                    'msg' => 'Error al actualizar: ' . mysqli_error($this->db),
                    'sql' => $sqlUpdate,
                    'respuesta' => $resultUpdate
                );
            } else {

                $respuesta = array(
                    'error' => false,
                    'msg' => 'Se actualizo la pregunta',
                    'sql' => $sqlUpdate,
                    'respuesta' => $resultUpdate,
                    'cambio' => TRUE,
                    'datos' => $data
                );
            }
        }
        return json_encode($respuesta);
    }

    public function eliminarPregunta_ClimaLaboral($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $condicion = "id_pregunta = " . $data['id_pregunta'] . "";

        $sqlDelete = "DELETE FROM e_climalab_preguntas WHERE " . $condicion . "";

        $resultDelete = mysqli_query($this->db, $sqlDelete);

        if (!$resultDelete) {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error al eliminar: ' . mysqli_error($this->db),
                'sql' => $sqlDelete,
                'respuesta' => $resultDelete
            );
        } else {
            $respuesta = array(
                'error' => false,
                'msg' => 'Se eliminó la pregunta correctamente',
                'sql' => $sqlDelete,
                'respuesta' => $resultDelete,
                'cambio' => TRUE,
                'datos' => $data
            );
        }
        return json_encode($respuesta);
    }

    public function actualizarModulo_ClimaLaboral($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $consultarExistencia = $this->consultarExistenciaModulo_ClimaLaboral($data['activo'], $data['orden'], $data['id_modulo']);

        if ($consultarExistencia['resultado'] > 0) {
            $respuesta = array(
                'error' => false,
                'msg' => 'Ya existe un modulo activo con el mismo orden',
                'sql' => '',
                'resultado' => '',
                'creado' => false
            );
        } else {

            $set = "";
            $set .= "nombre_modulo = '" . $data['nombre'] . "',";
            $set .= "descripcion ='" . $data['descripcion'] . "',";
            $set .= "orden =" . $data['orden'] . ",";
            $set .= "activo =" . $data['activo'] . ",";
            $set = substr($set, 0, -1);
            $condicion = "id_modulo = " . $data['id_modulo'] . "";

            $sqlUpdate = "UPDATE e_climalab_modulos SET " . $set . " WHERE " . $condicion . "";

            $result = mysqli_query($this->db, $sqlUpdate);

            if (!$result) {
                $respuesta = array(
                    'error' => true,
                    'msg' => 'Error al actualizar: ' . mysqli_error($this->db),
                    'sql' => $sqlUpdate,
                    'respuesta' => $result,
                    'cambio' => FALSE
                );
            } else {
                $respuesta = array(
                    'error' => false,
                    'msg' => 'Se actualizo la pregunta',
                    'sql' => $sqlUpdate,
                    'respuesta' => $result,
                    'cambio' => TRUE,
                    'datos' => $data
                );
            }
        }

        return json_encode($respuesta);
    }

    public function crearPeriodoEncuesta_ClimaLaboral($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $consultarExistencia = $this->consultarExistenciaFechas_ClimaLaboral($data['fecha_inicio'], $data['fecha_fin'], null);

        if ($consultarExistencia['resultado'] > 0) {
            $respuesta = array(
                'error' => false,
                'msg' => 'Ya existe una encuesta en ese rango de fechas',
                'sql' => '',
                'resultado' => '',
                'creado' => false
            );
        } else {
            // Iniciar transacción para asegurar consistencia
            mysqli_begin_transaction($this->db);

            try {
                // 1. Insertar en la tabla principal de periodos
                $values = "";
                $values .= "'" . mysqli_real_escape_string($this->db, $data['nombre_periodo']) . "',";
                $values .= "'" . mysqli_real_escape_string($this->db, $data['fecha_inicio']) . "',";
                $values .= "'" . mysqli_real_escape_string($this->db, $data['fecha_fin']) . "',";
                $values .= "'" . mysqli_real_escape_string($this->db, $data['estado']) . "',";
                $values = rtrim($values, ',');

                $sql_periodo = "INSERT INTO e_climalab_periodos (
                        nombre_periodo, 
                        fecha_inicio,
                        fecha_fin,
                        estado) 
                        VALUES (" . $values . ")";

                $result_periodo = mysqli_query($this->db, $sql_periodo);

                if (!$result_periodo) {
                    throw new Exception('Error al insertar periodo: ' . mysqli_error($this->db));
                }

                $lastInsertId = mysqli_insert_id($this->db);

                // 2. Insertar en la tabla de relación periodo_modulo
                if (isset($data['modulos']) && is_array($data['modulos']) && count($data['modulos']) > 0) {
                    $modulosInsertados = 0;

                    foreach ($data['modulos'] as $id_modulo) {
                        $id_modulo_clean = mysqli_real_escape_string($this->db, $id_modulo);

                        $sql_relacion = "INSERT INTO e_climalab_periodo_modulo (
                                id_periodo, 
                                id_modulo) 
                                VALUES ('$lastInsertId', '$id_modulo_clean')";

                        $result_relacion = mysqli_query($this->db, $sql_relacion);

                        if (!$result_relacion) {
                            // Si hay error de duplicado, continuar (por el UNIQUE KEY)
                            if (mysqli_errno($this->db) == 1062) { // Código de error para duplicado
                                continue;
                            } else {
                                throw new Exception('Error al insertar relación periodo-módulo: ' . mysqli_error($this->db));
                            }
                        }

                        $modulosInsertados++;
                    }

                    if ($modulosInsertados == 0) {
                        throw new Exception('No se pudieron insertar los módulos para esta encuesta');
                    }
                } else {
                    throw new Exception('No se proporcionaron módulos para la encuesta');
                }

                // Confirmar transacción
                mysqli_commit($this->db);

                $respuesta = array(
                    'error' => false,
                    'msg' => 'Encuesta creada exitosamente con ' . $modulosInsertados . ' módulo(s) asociado(s)',
                    'sql' => $sql_periodo,
                    'resultado' => $result_periodo,
                    'id' => $lastInsertId,
                    'datos' => $data,
                    'creado' => true,
                    'modulos_insertados' => $modulosInsertados
                );

            } catch (Exception $e) {
                // Revertir transacción en caso de error
                mysqli_rollback($this->db);

                $respuesta = array(
                    'error' => true,
                    'msg' => $e->getMessage(),
                    'sql' => isset($sql_periodo) ? $sql_periodo : '',
                    'resultado' => false,
                    'creado' => false
                );
            }
        }

        return json_encode($respuesta);
    }

    public function consultarExistenciaFechas_ClimaLaboral($fecha_inicio, $fecha_fin, $id)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $condicion = '';
        $condicion .= " AND fecha_inicio =   $fecha_inicio  ";
        $condicion .= " AND fecha_fin =   $fecha_fin  ";
        if ($id != null) {
            $condicion .= " AND id_periodo =   $id  ";
        }

        $sql = "SELECT count(*) total FROM e_climalab_periodos where 1=1 " . $condicion;

        $result = mysqli_query($this->db, $sql);

        if (!$result) {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'sql' => $sql,
                'resultado' => ''
            );
        } else {
            $row = mysqli_fetch_assoc($result);

            $respuesta = array(
                'error' => false,
                'msg' => 'Todo Bien',
                'sql' => $sql,
                'resultado' => $row['total']
            );
        }
        return $respuesta;
    }

    public function consultarEncuestas_ClimaLaboral()
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT 
                    id_periodo,
                    nombre_periodo,
                    DATE_FORMAT(fecha_inicio, '%d/%m/%Y') AS fecha_inicio,
                    DATE_FORMAT(fecha_fin, '%d/%m/%Y') AS fecha_fin,
                    estado,
                    DATE_FORMAT(fecha_creacion, '%d/%m/%Y %H:%i:%s') AS fecha_creacion
                FROM e_climalab_periodos;";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $encuestas = array();

            while ($row = mysqli_fetch_assoc($result)) {
                $encuestas[] = $row;
            }

            $respuesta = array(
                'error' => false,
                'msg' => 'Se encontraron encuestas',
                'sql' => $sql,
                'registros' => $encuestas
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
    public function consultarEncuestaPorId_ClimaLaboral($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT 
                    id_periodo,
                    nombre_periodo,
                    fecha_inicio,
                    fecha_fin,
                    estado
                FROM e_climalab_periodos WHERE id_periodo = " . $data['id_encuesta'] . ";";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $encuestas = array();

            while ($row = mysqli_fetch_assoc($result)) {
                $encuestas[] = $row;
            }

            $respuesta = array(
                'error' => false,
                'msg' => 'Se encontraron encuestas',
                'sql' => $sql,
                'registros' => $encuestas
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

    public function consultarModulosEncuesta_ClimaLaboral($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT 
                    modu.id_modulo,
                    modu.nombre_modulo,
                    modu.descripcion,
                    modu.orden,
                    modu.activo
                FROM e_climalab_modulos modu INNER JOIN  e_climalab_periodo_modulo pro_modu on modu.id_modulo = pro_modu.id_modulo 
                WHERE pro_modu.id_periodo = " . $data['id_encuesta'] . ";";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $encuestas = array();

            while ($row = mysqli_fetch_assoc($result)) {
                $encuestas[] = $row;
            }

            $respuesta = array(
                'error' => false,
                'msg' => 'Se encontraron encuestas',
                'sql' => $sql,
                'registros' => $encuestas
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

    public function actualizarPeriodoEncuesta_ClimaLaboral($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        // Verificar si existe el ID de la encuesta
        $consultarExistenciaId = $this->existenciaId_ClimaLaboral($data);

        if (count($consultarExistenciaId['registros']) == 0) {
            $respuesta = array(
                'error' => false,
                'msg' => 'No existe la encuesta que intenta actualizar',
                'actualizado' => false
            );
            return json_encode($respuesta);
        }

        // Verificar si hay solapamiento de fechas con otras encuestas (excluyendo la actual)
        $consultarExistenciaFechas = $this->consultarExistenciaFechas_ClimaLaboral(
            $data['fecha_inicio'],
            $data['fecha_fin'],
            $data['id_encuesta'] // Excluir la encuesta actual
        );

        if ($consultarExistenciaFechas['resultado'] > 0) {
            $respuesta = array(
                'error' => false,
                'msg' => 'Ya existe otra encuesta en ese rango de fechas',
                'actualizado' => false
            );
            return json_encode($respuesta);
        }

        // Iniciar transacción para asegurar consistencia
        mysqli_begin_transaction($this->db);

        try {
            // 1. Actualizar la tabla principal de periodos
            $sql_periodo = "UPDATE e_climalab_periodos SET 
                        nombre_periodo = '" . mysqli_real_escape_string($this->db, $data['nombre_periodo']) . "',
                        fecha_inicio = '" . mysqli_real_escape_string($this->db, $data['fecha_inicio']) . "',
                        fecha_fin = '" . mysqli_real_escape_string($this->db, $data['fecha_fin']) . "',
                        estado = '" . mysqli_real_escape_string($this->db, $data['estado']) . "'
                        WHERE id_periodo = '" . mysqli_real_escape_string($this->db, $data['id_encuesta']) . "'";

            $result_periodo = mysqli_query($this->db, $sql_periodo);

            if (!$result_periodo) {
                throw new Exception('Error al actualizar periodo: ' . mysqli_error($this->db));
            }

            // 2. Manejar los módulos - estrategia: eliminar todos y volver a insertar
            if (isset($data['modulos']) && is_array($data['modulos']) && count($data['modulos']) > 0) {

                // Primero eliminar todas las relaciones existentes para este periodo
                $sql_eliminar_relaciones = "DELETE FROM e_climalab_periodo_modulo 
                                       WHERE id_periodo = '" . mysqli_real_escape_string($this->db, $data['id_encuesta']) . "'";

                $result_eliminar = mysqli_query($this->db, $sql_eliminar_relaciones);

                if (!$result_eliminar) {
                    throw new Exception('Error al eliminar relaciones anteriores: ' . mysqli_error($this->db));
                }

                // Luego insertar las nuevas relaciones
                $modulosInsertados = 0;
                foreach ($data['modulos'] as $id_modulo) {
                    $id_modulo_clean = mysqli_real_escape_string($this->db, $id_modulo);

                    $sql_relacion = "INSERT INTO e_climalab_periodo_modulo (
                        id_periodo, 
                        id_modulo) 
                        VALUES ('" . mysqli_real_escape_string($this->db, $data['id_encuesta']) . "', '$id_modulo_clean')";

                    $result_relacion = mysqli_query($this->db, $sql_relacion);

                    if (!$result_relacion) {
                        // Si hay error de duplicado, continuar (por el UNIQUE KEY)
                        if (mysqli_errno($this->db) == 1062) { // Código de error para duplicado
                            continue;
                        } else {
                            throw new Exception('Error al insertar relación periodo-módulo: ' . mysqli_error($this->db));
                        }
                    }

                    $modulosInsertados++;
                }

                if ($modulosInsertados == 0) {
                    throw new Exception('No se pudieron insertar los módulos para esta encuesta');
                }
            } else {
                // Si no se proporcionaron módulos, eliminar todas las relaciones existentes
                $sql_eliminar_relaciones = "DELETE FROM e_climalab_periodo_modulo 
                                       WHERE id_periodo = '" . mysqli_real_escape_string($this->db, $data['id_encuesta']) . "'";

                $result_eliminar = mysqli_query($this->db, $sql_eliminar_relaciones);

                if (!$result_eliminar) {
                    throw new Exception('Error al eliminar relaciones: ' . mysqli_error($this->db));
                }

                $modulosInsertados = 0;
            }

            // Confirmar transacción
            mysqli_commit($this->db);

            $respuesta = array(
                'error' => false,
                'msg' => 'Encuesta actualizada exitosamente con ' . $modulosInsertados . ' módulo(s) asociado(s)',
                'sql' => $sql_periodo,
                'resultado' => $result_periodo,
                'id' => $data['id_encuesta'],
                'datos' => $data,
                'actualizado' => true,
                'modulos_insertados' => $modulosInsertados
            );

        } catch (Exception $e) {
            // Revertir transacción en caso de error
            mysqli_rollback($this->db);

            $respuesta = array(
                'error' => true,
                'msg' => $e->getMessage(),
                'sql' => isset($sql_periodo) ? $sql_periodo : '',
                'resultado' => false,
                'actualizado' => false
            );
        }

        return json_encode($respuesta);
    }

    public function existenciaId_ClimaLaboral($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT 
                    id_periodo,
                    nombre_periodo,
                    fecha_inicio,
                    fecha_fin,
                    estado
                FROM e_climalab_periodos WHERE id_periodo = " . $data['id_encuesta'] . ";";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $encuestas = array();

            while ($row = mysqli_fetch_assoc($result)) {
                $encuestas[] = $row;
            }

            $respuesta = array(
                'error' => false,
                'msg' => 'Se encontraron encuestas',
                'sql' => $sql,
                'registros' => $encuestas
            );
        } else {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'sql' => $sql,
                'registros' => []
            );
        }
        return $respuesta;
    }

    public function guardarRespuestas_ClimaLaboral($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        // Verificar que vengan los datos necesarios
        if (!isset($data['id_periodo']) || !isset($data['respuestas'])) {
            return array(
                'error' => true,
                'msg' => 'Datos incompletos: falta id_periodo o respuestas',
                'registros' => []
            );
        }

        $id_periodo = $data['id_periodo'];
        $respuestas = $data['respuestas'];
        $id_encuesta_unica = isset($data['id_encuesta_unica']) ? $data['id_encuesta_unica'] : uniqid() . bin2hex(random_bytes(8));

        $respuestas_guardadas = 0;
        $errores = array();

        // Iniciar transacción
        mysqli_begin_transaction($this->db);

        try {
            foreach ($respuestas as $index => $respuesta) {
                // Validar que la respuesta tenga los datos necesarios
                if (!isset($respuesta['id_modulo']) || !isset($respuesta['id_pregunta']) || !isset($respuesta['respuesta'])) {
                    $errores[] = "Respuesta $index incompleta";
                    continue;
                }

                $id_modulo = $respuesta['id_modulo'];
                $id_pregunta = $respuesta['id_pregunta'];
                $respuesta_texto = $respuesta['respuesta'];

                // Escapar valores para prevenir SQL injection
                $id_encuesta_unica_esc = mysqli_real_escape_string($this->db, $id_encuesta_unica);
                $id_modulo_esc = mysqli_real_escape_string($this->db, $id_modulo);
                $id_pregunta_esc = mysqli_real_escape_string($this->db, $id_pregunta);
                $respuesta_esc = mysqli_real_escape_string($this->db, $respuesta_texto);
                $ip_address = mysqli_real_escape_string($this->db, $_SERVER['REMOTE_ADDR']);
                $user_agent = mysqli_real_escape_string($this->db, $_SERVER['HTTP_USER_AGENT']);

                $sql = "INSERT INTO e_climalab_respuestas_encuesta 
                    (id_encuesta_unica, id_periodo, id_modulo, id_pregunta, respuesta, ip_address, user_agent) 
                    VALUES (
                        '$id_encuesta_unica_esc',
                        $id_periodo,
                        $id_modulo_esc,
                        $id_pregunta_esc,
                        '$respuesta_esc',
                        '$ip_address',
                        '$user_agent'
                    )";

                $result = mysqli_query($this->db, $sql);

                if ($result) {
                    $respuestas_guardadas++;
                } else {
                    $errores[] = "Error en respuesta $index: " . mysqli_error($this->db);
                }
            }

            // Si hubo errores, hacer rollback
            if (count($errores) > 0) {
                mysqli_rollback($this->db);
                return array(
                    'error' => true,
                    'msg' => 'Errores al guardar respuestas: ' . implode(', ', $errores),
                    'sql_errors' => $errores,
                    'respuestas_guardadas' => $respuestas_guardadas,
                    'total_respuestas' => count($respuestas)
                );
            }

            // Commit si todo salió bien
            mysqli_commit($this->db);

            $respuesta = array(
                'error' => false,
                'msg' => 'Respuestas guardadas correctamente',
                'id_encuesta_unica' => $id_encuesta_unica,
                'respuestas_guardadas' => $respuestas_guardadas,
                'total_respuestas' => count($respuestas)
            );

        } catch (Exception $e) {
            mysqli_rollback($this->db);
            $respuesta = array(
                'error' => true,
                'msg' => 'Error en la transacción: ' . $e->getMessage(),
                'respuestas_guardadas' => $respuestas_guardadas,
                'total_respuestas' => count($respuestas)
            );
        }

        return json_encode($respuesta);
    }
    public function consultarResultadosEncuesta_ClimaLaboral($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $id_periodo = mysqli_real_escape_string($this->db, $data['id_periodo']);

        $sql_general = "SELECT 
                COUNT(DISTINCT r.id_encuesta_unica) as total_encuestados,
                COUNT(r.id_respuesta) as total_respuestas,
                (
                    SELECT COUNT(*) 
                    FROM e_climalab_respuestas_encuesta r2
                    INNER JOIN e_climalab_preguntas p2 ON r2.id_pregunta = p2.id_pregunta
                    WHERE r2.id_periodo = $id_periodo 
                    AND p2.tipo_respuesta = 'escala_1_5'
                ) as respuestas_escala,
                COALESCE(
                    (
                        SELECT CAST(AVG(CAST(r3.respuesta AS DECIMAL(10,2))) AS DECIMAL(10,2))
                        FROM e_climalab_respuestas_encuesta r3
                        INNER JOIN e_climalab_preguntas p3 ON r3.id_pregunta = p3.id_pregunta
                        WHERE r3.id_periodo = $id_periodo 
                        AND p3.tipo_respuesta = 'escala_1_5'
                        AND r3.respuesta REGEXP '^[1-5]$'
                    ), 0
                ) as promedio_general
            FROM e_climalab_respuestas_encuesta r
            WHERE r.id_periodo = $id_periodo";

        $result_general = mysqli_query($this->db, $sql_general);
        $estadisticas = mysqli_fetch_assoc($result_general);

        // Consulta para resultados por módulo
        $sql_modulos = "SELECT 
                    m.id_modulo,
                    m.nombre_modulo,
                    m.descripcion,
                    COUNT(DISTINCT r.id_encuesta_unica) as participantes_modulo,
                    COUNT(r.id_respuesta) as respuestas_modulo,
                    AVG(CASE WHEN p.tipo_respuesta = 'escala_1_5' AND r.respuesta REGEXP '^[1-5]$' 
                          THEN CAST(r.respuesta AS DECIMAL(10,2)) ELSE NULL END) as promedio_modulo
                FROM e_climalab_modulos m
                INNER JOIN e_climalab_periodo_modulo pm ON m.id_modulo = pm.id_modulo AND pm.id_periodo = $id_periodo
                LEFT JOIN e_climalab_preguntas p ON m.id_modulo = p.id_modulo AND p.activa = 1
                LEFT JOIN e_climalab_respuestas_encuesta r ON p.id_pregunta = r.id_pregunta AND r.id_periodo = $id_periodo
                GROUP BY m.id_modulo, m.nombre_modulo, m.descripcion
                ORDER BY m.orden";

        $result_modulos = mysqli_query($this->db, $sql_modulos);
        $modulos = array();
        while ($row = mysqli_fetch_assoc($result_modulos)) {
            $modulos[] = $row;
        }

        // Consulta para resultados por pregunta con escalas
        $sql_preguntas = "SELECT 
                    p.id_pregunta,
                    p.texto_pregunta,
                    p.tipo_respuesta,
                    p.orden as orden_pregunta,
                    m.nombre_modulo,
                    m.id_modulo,
                    COUNT(r.id_respuesta) as total_respuestas,
                    AVG(CASE WHEN p.tipo_respuesta = 'escala_1_5' AND r.respuesta REGEXP '^[1-5]$' 
                          THEN CAST(r.respuesta AS DECIMAL(10,2)) ELSE NULL END) as promedio_pregunta,
                    -- Conteo por cada valor de la escala
                    COUNT(CASE WHEN r.respuesta = '5' THEN 1 END) as valor_5,
                    COUNT(CASE WHEN r.respuesta = '4' THEN 1 END) as valor_4,
                    COUNT(CASE WHEN r.respuesta = '3' THEN 1 END) as valor_3,
                    COUNT(CASE WHEN r.respuesta = '2' THEN 1 END) as valor_2,
                    COUNT(CASE WHEN r.respuesta = '1' THEN 1 END) as valor_1,
                    -- Conteo para respuestas sí/no
                    COUNT(CASE WHEN p.tipo_respuesta = 'si_no' AND r.respuesta = 'si' THEN 1 END) as respuestas_si,
                    COUNT(CASE WHEN p.tipo_respuesta = 'si_no' AND r.respuesta = 'no' THEN 1 END) as respuestas_no
                FROM e_climalab_preguntas p
                INNER JOIN e_climalab_modulos m ON p.id_modulo = m.id_modulo
                INNER JOIN e_climalab_periodo_modulo pm ON m.id_modulo = pm.id_modulo AND pm.id_periodo = $id_periodo
                LEFT JOIN e_climalab_respuestas_encuesta r ON p.id_pregunta = r.id_pregunta AND r.id_periodo = $id_periodo
                WHERE p.activa = 1
                GROUP BY p.id_pregunta, p.texto_pregunta, p.tipo_respuesta, p.orden, m.nombre_modulo, m.id_modulo
                ORDER BY m.orden, p.orden";

        $result_preguntas = mysqli_query($this->db, $sql_preguntas);
        $preguntas = array();
        while ($row = mysqli_fetch_assoc($result_preguntas)) {
            $preguntas[] = $row;
        }

        // Consulta para respuestas de texto libre
        $sql_texto_libre = "SELECT 
                    p.texto_pregunta,
                    m.nombre_modulo,
                    r.respuesta,
                    r.fecha_respuesta
                FROM e_climalab_respuestas_encuesta r
                INNER JOIN e_climalab_preguntas p ON r.id_pregunta = p.id_pregunta
                INNER JOIN e_climalab_modulos m ON p.id_modulo = m.id_modulo
                WHERE r.id_periodo = $id_periodo
                AND p.tipo_respuesta = 'texto'
                AND r.respuesta IS NOT NULL
                AND TRIM(r.respuesta) != ''
                ORDER BY r.fecha_respuesta DESC
                LIMIT 100";

        $result_texto_libre = mysqli_query($this->db, $sql_texto_libre);
        $texto_libre = array();
        while ($row = mysqli_fetch_assoc($result_texto_libre)) {
            $texto_libre[] = $row;
        }

        // Obtener información de las escalas
        $sql_escalas = "SELECT valor, etiqueta_corta, etiqueta_larga, color, orden 
                   FROM e_climalab_escalas_respuesta 
                   ORDER BY orden";
        $result_escalas = mysqli_query($this->db, $sql_escalas);
        $escalas = array();
        while ($row = mysqli_fetch_assoc($result_escalas)) {
            $escalas[] = $row;
        }

        // Obtener información del periodo
        $sql_periodo = "SELECT nombre_periodo, fecha_inicio, fecha_fin, estado 
                   FROM e_climalab_periodos 
                   WHERE id_periodo = $id_periodo";
        $result_periodo = mysqli_query($this->db, $sql_periodo);
        $periodo_info = mysqli_fetch_assoc($result_periodo);

        if ($result_general && $result_modulos && $result_preguntas) {
            $respuesta = array(
                'error' => false,
                'msg' => 'Resultados obtenidos correctamente',
                'periodo' => $periodo_info,
                'estadisticas_generales' => $estadisticas,
                'modulos' => $modulos,
                'preguntas' => $preguntas,
                'texto_libre' => $texto_libre,
                'escalas' => $escalas
            );
        } else {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error al obtener resultados: ' . mysqli_error($this->db),
                'periodo' => array(),
                'estadisticas_generales' => array(),
                'modulos' => array(),
                'preguntas' => array(),
                'texto_libre' => array(),
                'escalas' => array()
            );
        }

        return json_encode($respuesta);
    }

    public function consultarTendencias_ClimaLaboral($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT 
                p.id_periodo,
                p.nombre_periodo,
                p.fecha_inicio,
                p.fecha_fin,
                p.estado,
                COUNT(DISTINCT r.id_encuesta_unica) as total_encuestados,
                AVG(CASE WHEN pre.tipo_respuesta = 'escala_1_5' AND r.respuesta REGEXP '^[1-5]$' 
                      THEN CAST(r.respuesta AS DECIMAL(10,2)) ELSE NULL END) as promedio_general
            FROM e_climalab_periodos p
            LEFT JOIN e_climalab_respuestas_encuesta r ON p.id_periodo = r.id_periodo
            LEFT JOIN e_climalab_preguntas pre ON r.id_pregunta = pre.id_pregunta
            WHERE p.estado IN ('completado', 'activo')
            GROUP BY p.id_periodo, p.nombre_periodo, p.fecha_inicio, p.fecha_fin, p.estado
            ORDER BY p.fecha_inicio DESC
            LIMIT 6";

        $result = mysqli_query($this->db, $sql);
        $tendencias = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $tendencias[] = $row;
        }

        if ($result) {
            $respuesta = array(
                'error' => false,
                'msg' => 'Tendencias obtenidas correctamente',
                'tendencias' => $tendencias
            );
        } else {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error al obtener tendencias: ' . mysqli_error($this->db),
                'tendencias' => array()
            );
        }

        return json_encode($respuesta);
    }
    public function generarReportePDF_ClimaLaboral($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $id_periodo = mysqli_real_escape_string($this->db, $data['id_periodo']);

        // Obtener información del periodo
        $sql_periodo = "SELECT nombre_periodo, fecha_inicio, fecha_fin, estado 
                   FROM e_climalab_periodos 
                   WHERE id_periodo = $id_periodo";
        $result_periodo = mysqli_query($this->db, $sql_periodo);
        $periodo = mysqli_fetch_assoc($result_periodo);

        // Obtener datos para el reporte (similar a consultarResultadosEncuesta_ClimaLaboral)
        $sql_datos = "SELECT 
                    COUNT(DISTINCT id_encuesta_unica) as total_encuestados,
                    AVG(CAST(respuesta AS DECIMAL(10,2))) as promedio_general
                FROM e_climalab_respuestas_encuesta 
                WHERE id_periodo = $id_periodo 
                AND tipo_respuesta = 'escala_1_5'
                AND respuesta REGEXP '^[1-5]$'";

        $result_datos = mysqli_query($this->db, $sql_datos);
        $datos = mysqli_fetch_assoc($result_datos);

        // En un caso real, aquí generarías el PDF usando una librería como TCPDF o Dompdf
        // Por ahora retornamos los datos para que el frontend pueda manejarlos

        if ($periodo && $datos) {
            $respuesta = array(
                'error' => false,
                'msg' => 'Datos para reporte obtenidos',
                'periodo' => $periodo,
                'datos' => $datos,
                'fecha_generacion' => date('Y-m-d H:i:s')
            );
        } else {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error al generar reporte'
            );
        }

        return json_encode($respuesta);
    }


    public function obtenerEstadisticasDashboard_ClimaLaboral()
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        // 1. Encuestas activas
        $sql_encuestas_activas = "SELECT COUNT(*) as total FROM e_climalab_periodos WHERE estado = 'activo'";
        $result_encuestas = mysqli_query($this->db, $sql_encuestas_activas);
        $row_encuestas = mysqli_fetch_assoc($result_encuestas);
        $encuestas_activas = $row_encuestas['total'] ?? 0;

        // 2. Tasa de participación (simulada - necesitarías datos reales de empleados)
        $sql_total_respuestas = "SELECT COUNT(DISTINCT id_encuesta_unica) as total FROM e_climalab_respuestas_encuesta";
        $result_respuestas = mysqli_query($this->db, $sql_total_respuestas);
        $row_respuestas = mysqli_fetch_assoc($result_respuestas);
        $total_respuestas = $row_respuestas['total'] ?? 0;

        $tasa_participacion = 0;
        if ($total_respuestas > 0) {
            // Suponiendo 100 empleados totales (debes ajustar esto)
            $total_empleados = 100;
            $tasa_participacion = round(($total_respuestas / $total_empleados) * 100);
        }

        // 3. Satisfacción general
        $sql_satisfaccion = "SELECT AVG(CAST(respuesta AS DECIMAL(3,2))) as promedio 
                            FROM e_climalab_respuestas_encuesta 
                            WHERE respuesta REGEXP '^[1-5]$'";
        $result_satisfaccion = mysqli_query($this->db, $sql_satisfaccion);
        $row_satisfaccion = mysqli_fetch_assoc($result_satisfaccion);
        $satisfaccion_general = $row_satisfaccion['promedio'] ?? 0;

        // 4. Módulos con baja calificación (< 3)
        $sql_modulos_baja = "SELECT COUNT(*) as total 
                            FROM (
                                SELECT m.id_modulo, AVG(CAST(r.respuesta AS DECIMAL(3,2))) as promedio
                                FROM e_climalab_modulos m
                                JOIN e_climalab_preguntas p ON m.id_modulo = p.id_modulo
                                JOIN e_climalab_respuestas_encuesta r ON p.id_pregunta = r.id_pregunta
                                WHERE r.respuesta REGEXP '^[1-5]$'
                                GROUP BY m.id_modulo
                                HAVING promedio < 3
                            ) as modulos_bajos";
        $result_modulos_baja = mysqli_query($this->db, $sql_modulos_baja);
        $row_modulos_baja = mysqli_fetch_assoc($result_modulos_baja);
        $modulos_baja = $row_modulos_baja['total'] ?? 0;

        $estadisticas = [
            'encuestas_activas' => $encuestas_activas,
            'tasa_participacion' => $tasa_participacion,
            'satisfaccion_general' => $satisfaccion_general ? round($satisfaccion_general, 1) : 0,
            'modulos_baja_calificacion' => $modulos_baja,
            'tendencia_encuestas' => 0, // Implementar lógica de tendencias
            'tendencia_participacion' => 0,
            'tendencia_satisfaccion' => 0,
            'tendencia_modulos_baja' => 0
        ];

        $respuesta = [
            'error' => false,
            'estadisticas' => $estadisticas
        ];

        return json_encode($respuesta);
    }

    public function obtenerSatisfaccionModulos_ClimaLaboral()
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT m.id_modulo, m.nombre_modulo, 
                       AVG(CAST(r.respuesta AS DECIMAL(3,2))) as promedio_satisfaccion
                FROM e_climalab_modulos m
                JOIN e_climalab_preguntas p ON m.id_modulo = p.id_modulo
                JOIN e_climalab_respuestas_encuesta r ON p.id_pregunta = r.id_pregunta
                WHERE r.respuesta REGEXP '^[1-5]$'
                GROUP BY m.id_modulo, m.nombre_modulo
                ORDER BY m.orden";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $datos = array();
            while ($row = mysqli_fetch_assoc($result)) {
                $datos[] = $row;
            }

            $respuesta = [
                'error' => false,
                'datos' => $datos
            ];
        } else {
            $respuesta = [
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'datos' => []
            ];
        }

        return json_encode($respuesta);
    }

    public function obtenerTendenciasParticipacion_ClimaLaboral()
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT p.id_periodo, p.nombre_periodo,
                       COUNT(DISTINCT r.id_encuesta_unica) as total_encuestas,
                       ROUND((COUNT(DISTINCT r.id_encuesta_unica) / 100) * 100) as tasa_participacion
                FROM e_climalab_periodos p
                LEFT JOIN e_climalab_respuestas_encuesta r ON p.id_periodo = r.id_periodo
                GROUP BY p.id_periodo, p.nombre_periodo
                ORDER BY p.fecha_inicio DESC
                LIMIT 6";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $datos = array();
            while ($row = mysqli_fetch_assoc($result)) {
                $datos[] = $row;
            }

            $respuesta = [
                'error' => false,
                'datos' => $datos
            ];
        } else {
            $respuesta = [
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'datos' => []
            ];
        }

        return json_encode($respuesta);
    }

    public function obtenerActividadReciente_ClimaLaboral()
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        // Actividad de encuestas creadas
        $sql = "SELECT 'encuesta_creada' as tipo, 
                       CONCAT('Nueva encuesta \"', nombre_periodo, '\" creada') as descripcion,
                       fecha_creacion,
                       TIMESTAMPDIFF(HOUR, fecha_creacion, NOW()) as horas_transcurridas
                FROM e_climalab_periodos 
                ORDER BY fecha_creacion DESC 
                LIMIT 3";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $actividades = array();
            while ($row = mysqli_fetch_assoc($result)) {
                $tiempo = $this->formatearTiempoTranscurrido($row['horas_transcurridas']);
                $actividades[] = [
                    'tipo' => $row['tipo'],
                    'descripcion' => $row['descripcion'],
                    'tiempo_transcurrido' => $tiempo
                ];
            }

            $respuesta = [
                'error' => false,
                'actividades' => $actividades
            ];
        } else {
            $respuesta = [
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'actividades' => []
            ];
        }

        return json_encode($respuesta);
    }

    public function obtenerAreasMejora_ClimaLaboral()
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT m.id_modulo, m.nombre_modulo, 
                       AVG(CAST(r.respuesta AS DECIMAL(3,2))) as promedio,
                       COUNT(r.id_respuesta) as total_respuestas
                FROM e_climalab_modulos m
                JOIN e_climalab_preguntas p ON m.id_modulo = p.id_modulo
                JOIN e_climalab_respuestas_encuesta r ON p.id_pregunta = r.id_pregunta
                WHERE r.respuesta REGEXP '^[1-5]$'
                GROUP BY m.id_modulo, m.nombre_modulo
                HAVING promedio < 3.5
                ORDER BY promedio ASC
                LIMIT 5";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $areas_mejora = array();
            while ($row = mysqli_fetch_assoc($result)) {
                $areas_mejora[] = $row;
            }

            $respuesta = [
                'error' => false,
                'areas_mejora' => $areas_mejora
            ];
        } else {
            $respuesta = [
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'areas_mejora' => []
            ];
        }

        return json_encode($respuesta);
    }

    private function formatearTiempoTranscurrido($horas)
    {
        if ($horas < 1)
            return 'Hace unos minutos';
        if ($horas < 24)
            return 'Hace ' . $horas . ' horas';
        $dias = floor($horas / 24);
        if ($dias == 1)
            return 'Ayer';
        return 'Hace ' . $dias . ' días';
    }

    public function obtenerResultadosEncuesta_ClimaLaboral()
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $id_periodo = $_POST['id_periodo'] ?? null;

        if (!$id_periodo) {
            return json_encode([
                'error' => true,
                'msg' => 'ID de período no proporcionado',
                'datos' => null
            ]);
        }

        // Consulta para estadísticas generales
        $sql_estadisticas = "
    SELECT 
        COUNT(DISTINCT id_encuesta_unica) as total_encuestas,
        COUNT(*) as total_respuestas,
        ROUND(AVG(CASE 
            WHEN respuesta REGEXP '^[1-5]$' 
            THEN CAST(respuesta AS DECIMAL(3,1)) 
            ELSE NULL 
        END), 2) as satisfaccion_general,
        SUM(CASE WHEN respuesta = '1' THEN 1 ELSE 0 END) as respuestas_1,
        SUM(CASE WHEN respuesta = '2' THEN 1 ELSE 0 END) as respuestas_2,
        SUM(CASE WHEN respuesta = '3' THEN 1 ELSE 0 END) as respuestas_3,
        SUM(CASE WHEN respuesta = '4' THEN 1 ELSE 0 END) as respuestas_4,
        SUM(CASE WHEN respuesta = '5' THEN 1 ELSE 0 END) as respuestas_5
    FROM e_climalab_respuestas_encuesta 
    WHERE id_periodo = '$id_periodo'
";

        // Consulta para módulos
        $sql_modulos = "
    SELECT 
        m.id_modulo,
        m.nombre_modulo,
        m.descripcion,
        COUNT(DISTINCT r.id_encuesta_unica) as total_encuestas_modulo,
        COUNT(r.id_respuesta) as total_respuestas_modulo,
        ROUND(AVG(CASE 
            WHEN r.respuesta REGEXP '^[1-5]$' 
            THEN CAST(r.respuesta AS DECIMAL(3,1)) 
            ELSE NULL 
        END), 2) as promedio_satisfaccion
    FROM e_climalab_respuestas_encuesta r
    INNER JOIN e_climalab_modulos m ON r.id_modulo = m.id_modulo
    WHERE r.id_periodo = '$id_periodo'
    GROUP BY m.id_modulo, m.nombre_modulo, m.descripcion
    ORDER BY m.orden ASC
";

        // Consulta para preguntas (CORREGIDA PARA INCLUIR PROMEDIO SI/NO)
        $sql_preguntas = "
    SELECT 
        p.id_pregunta,
        p.texto_pregunta,
        p.tipo_respuesta,
        p.orden,
        m.id_modulo,
        m.nombre_modulo,
        COUNT(r.id_respuesta) as total_respuestas,
        ROUND(AVG(CASE 
            WHEN p.tipo_respuesta = 'escala_1_5' AND r.respuesta REGEXP '^[1-5]$'
            THEN CAST(r.respuesta AS DECIMAL(3,1)) 
            ELSE NULL 
        END), 2) as promedio_respuesta,
        -- NUEVO: Calcular porcentaje de Sí para preguntas si_no
        ROUND((SUM(CASE WHEN LOWER(r.respuesta) = 'si' THEN 1 ELSE 0 END) / COUNT(r.id_respuesta)) * 100, 2) as porcentaje_si,
        SUM(CASE WHEN r.respuesta = '1' THEN 1 ELSE 0 END) as escala_1,
        SUM(CASE WHEN r.respuesta = '2' THEN 1 ELSE 0 END) as escala_2,
        SUM(CASE WHEN r.respuesta = '3' THEN 1 ELSE 0 END) as escala_3,
        SUM(CASE WHEN r.respuesta = '4' THEN 1 ELSE 0 END) as escala_4,
        SUM(CASE WHEN r.respuesta = '5' THEN 1 ELSE 0 END) as escala_5,
        SUM(CASE WHEN LOWER(r.respuesta) = 'si' THEN 1 ELSE 0 END) as si_count,
        SUM(CASE WHEN LOWER(r.respuesta) = 'no' THEN 1 ELSE 0 END) as no_count
    FROM e_climalab_respuestas_encuesta r
    INNER JOIN e_climalab_preguntas p ON r.id_pregunta = p.id_pregunta
    INNER JOIN e_climalab_modulos m ON r.id_modulo = m.id_modulo
    WHERE r.id_periodo = '$id_periodo'
    GROUP BY p.id_pregunta, p.texto_pregunta, p.tipo_respuesta, p.orden, m.id_modulo, m.nombre_modulo
    ORDER BY m.orden ASC, p.orden ASC
";

        // NUEVA CONSULTA: Obtener respuestas de texto para cada pregunta
        $sql_respuestas_texto = "
    SELECT 
        r.id_pregunta,
        r.respuesta as texto,
        DATE_FORMAT(r.fecha_respuesta, '%d/%m/%Y %H:%i') as fecha_formateada
    FROM e_climalab_respuestas_encuesta r
    INNER JOIN e_climalab_preguntas p ON r.id_pregunta = p.id_pregunta
    WHERE r.id_periodo = '$id_periodo'
    AND p.tipo_respuesta = 'texto'
    AND LENGTH(TRIM(r.respuesta)) > 0
    ORDER BY r.id_pregunta, r.fecha_respuesta DESC
";

        $resultados = array();

        try {
            // Ejecutar consulta de estadísticas
            $result_estadisticas = mysqli_query($this->db, $sql_estadisticas);
            if ($result_estadisticas) {
                $estadisticas = mysqli_fetch_assoc($result_estadisticas);

                $resultados['estadisticas_generales'] = [
                    'total_encuestas' => $estadisticas['total_encuestas'] ?? 0,
                    'total_respuestas' => $estadisticas['total_respuestas'] ?? 0,
                    'satisfaccion_general' => $estadisticas['satisfaccion_general'] ?? 0,
                    'distribucion_respuestas' => [
                        1 => $estadisticas['respuestas_1'] ?? 0,
                        2 => $estadisticas['respuestas_2'] ?? 0,
                        3 => $estadisticas['respuestas_3'] ?? 0,
                        4 => $estadisticas['respuestas_4'] ?? 0,
                        5 => $estadisticas['respuestas_5'] ?? 0
                    ]
                ];
            } else {
                throw new Exception('Error en consulta de estadísticas: ' . mysqli_error($this->db));
            }

            // Ejecutar consulta de módulos
            $result_modulos = mysqli_query($this->db, $sql_modulos);
            if ($result_modulos) {
                $modulos_data = array();
                while ($row = mysqli_fetch_assoc($result_modulos)) {
                    $modulos_data[] = $row;
                }
            } else {
                throw new Exception('Error en consulta de módulos: ' . mysqli_error($this->db));
            }

            // Ejecutar consulta de preguntas
            $result_preguntas = mysqli_query($this->db, $sql_preguntas);
            if ($result_preguntas) {
                $preguntas_data = array();
                while ($row = mysqli_fetch_assoc($result_preguntas)) {
                    $preguntas_data[] = $row;
                }
            } else {
                throw new Exception('Error en consulta de preguntas: ' . mysqli_error($this->db));
            }

            // Ejecutar consulta de respuestas de texto
            $result_textos = mysqli_query($this->db, $sql_respuestas_texto);
            $respuestas_texto_data = array();
            if ($result_textos) {
                while ($row = mysqli_fetch_assoc($result_textos)) {
                    $id_pregunta = $row['id_pregunta'];
                    if (!isset($respuestas_texto_data[$id_pregunta])) {
                        $respuestas_texto_data[$id_pregunta] = array();
                    }
                    $respuestas_texto_data[$id_pregunta][] = [
                        'texto' => $row['texto'],
                        'fecha' => $row['fecha_formateada']
                    ];
                }
            }

            // Estructurar módulos con sus preguntas
            $resultados['modulos'] = array();
            foreach ($modulos_data as $modulo) {
                $modulo_id = $modulo['id_modulo'];

                // Filtrar preguntas de este módulo
                $preguntas_modulo = array_filter($preguntas_data, function ($pregunta) use ($modulo_id) {
                    return $pregunta['id_modulo'] == $modulo_id;
                });

                // Procesar preguntas
                $preguntas_procesadas = array();
                foreach ($preguntas_modulo as $pregunta) {
                    $pregunta_procesada = [
                        'id_pregunta' => $pregunta['id_pregunta'],
                        'texto_pregunta' => $pregunta['texto_pregunta'],
                        'tipo_respuesta' => $pregunta['tipo_respuesta'],
                        'orden' => $pregunta['orden'],
                        'total_respuestas' => $pregunta['total_respuestas'],
                        'promedio_respuesta' => $pregunta['promedio_respuesta'],
                        'distribucion_respuestas' => []
                    ];

                    // Estructurar distribución según tipo de respuesta
                    switch ($pregunta['tipo_respuesta']) {
                        case 'escala_1_5':
                            $pregunta_procesada['distribucion_respuestas'] = [
                                1 => $pregunta['escala_1'] ?? 0,
                                2 => $pregunta['escala_2'] ?? 0,
                                3 => $pregunta['escala_3'] ?? 0,
                                4 => $pregunta['escala_4'] ?? 0,
                                5 => $pregunta['escala_5'] ?? 0
                            ];
                            break;

                        case 'si_no':
                            $pregunta_procesada['distribucion_respuestas'] = [
                                'Sí' => $pregunta['si_count'] ?? 0,
                                'No' => $pregunta['no_count'] ?? 0
                            ];
                            // AGREGAR EL PORCENTAJE DE SÍ COMO PROMEDIO
                            $pregunta_procesada['promedio_respuesta'] = $pregunta['porcentaje_si'] . '%';
                            break;

                        case 'texto':
                            // Obtener las respuestas de texto para esta pregunta
                            $id_pregunta = $pregunta['id_pregunta'];
                            $pregunta_procesada['comentarios'] = $respuestas_texto_data[$id_pregunta] ?? [];
                            break;
                    }

                    $preguntas_procesadas[] = $pregunta_procesada;
                }

                $resultados['modulos'][] = [
                    'id_modulo' => $modulo['id_modulo'],
                    'nombre_modulo' => $modulo['nombre_modulo'],
                    'descripcion' => $modulo['descripcion'],
                    'total_respuestas' => $modulo['total_respuestas_modulo'],
                    'total_encuestas' => $modulo['total_encuestas_modulo'],
                    'promedio_satisfaccion' => $modulo['promedio_satisfaccion'],
                    'preguntas' => $preguntas_procesadas
                ];
            }

            $respuesta = [
                'error' => false,
                'msg' => 'Datos obtenidos correctamente',
                'datos' => $resultados
            ];

        } catch (Exception $e) {
            $respuesta = [
                'error' => true,
                'msg' => $e->getMessage(),
                'datos' => null
            ];
        }

        return json_encode($respuesta);
    }
}