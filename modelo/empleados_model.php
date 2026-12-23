<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class empleados__model
{
    private $db;

    public function __construct()
    {
        $this->db = Conectar::conexion();
        mysqli_set_charset($this->db, 'utf8');
    }

    public function consultarDepartamentos()
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT role_id, UPPER(name) as name FROM roles ORDER BY name;";
        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $users = array();

            while ($row = mysqli_fetch_assoc($result)) {
                $users[] = $row;
            }

            $respuesta = array(
                'error' => false,
                'msg' => 'Consulta correcta',
                'sql' => $sql,
                'departamentos' => $users
            );
        } else {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'sql' => $sql,
                'departamentos' => []
            );
        }
        return json_encode($respuesta);
    }

    public function consultarDatosExtra($index)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        // Consulta única con JOINs:
        $sql = "SELECT 
                    r.role_id,
                    UPPER(r.name) AS roleName,
                    UPPER(d.name) AS departmentName,
                    IFNULL(s.name, 'No asignado') AS supervisorName
                FROM roles r
                INNER JOIN departments d ON r.department = d.department_id
                LEFT JOIN employees s ON d.supervisor_number = s.employee_number_id
                WHERE r.role_id = $index";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            if (mysqli_num_rows($result) == 0) {
                $respuesta = array(
                    'error' => true,
                    'sql' => $sql
                );
            } else {
                $data = mysqli_fetch_assoc($result);
                $respuesta = array(
                    'error' => false,
                    'msg' => 'Consulta correcta',
                    'departmentName' => $data['departmentName'],
                    'supervisorName' => $data['supervisorName'],
                    'roleName' => $data['roleName'],
                    'sql' => $sql
                );
            }
        } else {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'sql' => $sql
            );
        }
        return json_encode($respuesta);
    }


    public function consultarEmpleados()
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT
                employee.employee_number_id,
                employee.name,
                CASE
                    WHEN employee.active = 1 THEN 'ACTIVO'
                    WHEN employee.active = 0 THEN 'BAJA'
                    ELSE 'Desconocido'
                END AS estado,
                CASE
                    WHEN employee.genre = 1 THEN 'Masculino'
                    WHEN employee.genre = 0 THEN 'Femenino'
                    ELSE 'Desconocido'
                END AS genero,
                employee.genre AS genre_wname,
                role.role_id AS role_wname,
                UPPER(role.name) AS role_name,
                DATE_FORMAT(employee.hire_date, '%d/%m/%Y') AS hire_date,
                UPPER(sup.name) AS supervisor,
                UPPER(dept.name) AS department,
                DATE_FORMAT(employee.update_date, '%d/%m/%Y %H:%i:%s') AS update_date,
                employee.nss,
                employee.rfc,
                employee.curp,
                employee.phone,
                employee.address,
                employee.birth_date,
                employee.date_recam,
                employee.type as id_type,
                employee.url_img,
                employee.type_recam,
                emp_last.change_date,
                employee.nationality,
                employee.place_of_birth,
                employee.marital_status,
                CASE
                    WHEN employee.type = 2 THEN 'RECAM - GPI'
                    WHEN employee.type = 1 THEN 'RECAM'
                    WHEN employee.type = 0 THEN 'GPI'
                    ELSE 'Desconocido'
                END AS type,
                UPPER(users.name) AS usr_change_type,
                DATE_FORMAT(emp_last.change_date, '%d/%m/%Y') AS change_date,
                emp_last.reason,
                UPPER(emp_last.change_type) AS change_type
            FROM
                employees employee
                INNER JOIN roles role ON employee.role = role.role_id
                INNER JOIN departments dept ON role.department = dept.department_id
                LEFT JOIN employees sup ON dept.supervisor_number = sup.employee_number_id
                LEFT JOIN (
                    SELECT
                        esc.*,
                        ROW_NUMBER() OVER (
                            PARTITION BY esc.employee_id
                            ORDER BY esc.regis_date DESC
                        ) AS rn
                    FROM
                        employee_status_changes esc
                ) emp_last ON emp_last.employee_id = employee.employee_number_id AND emp_last.rn = 1
                LEFT JOIN users ON users.id = emp_last.changed_by_user_id
            ORDER BY
                employee.employee_number_id ASC";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $users = array();

            while ($row = mysqli_fetch_assoc($result)) {
                $users[] = $row;
            }

            $respuesta = array(
                'error' => false,
                'msg' => 'Se encontraron los usuarios',
                'sql' => $sql,
                'registros' => $users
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

    public function consultarEmpleadosSolicitud()
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT
                    employee.employee_number_id,
                    employee.name,
                    CASE
                        WHEN employee.active = 1 THEN 'ACTIVO'
                        WHEN employee.active = 0 THEN 'BAJA'
                        ELSE 'Desconocido'
                    END AS estado,
                    CASE
                        WHEN employee.genre = 1 THEN 'Masculino'
                        WHEN employee.genre = 0 THEN 'Femenino'
                        ELSE 'Desconocido'
                    END AS genero,
                     CASE 
                    WHEN  employee.type_recam = 1 THEN 'ADMINISTRATIVO'
                    WHEN  employee.type_recam = 2 THEN 'OPERATIVO'
                END AS type_recam,
                   employee.marital_status,
                    employee.genre AS genre_wname,
                    role.role_id AS role_wname,
                    UPPER(role.name) AS role_name,
                    CASE
                        WHEN emp_last.change_type = 'reingreso' THEN DATE_FORMAT(emp_last.change_date, '%d/%m/%Y')
                        WHEN emp_last.change_type = 'REINGRESO' THEN DATE_FORMAT(emp_last.change_date, '%d/%m/%Y')
                        ELSE DATE_FORMAT(employee.hire_date, '%d/%m/%Y')
                    END AS hire_date,
                    UPPER(sup.name) AS supervisor,
                    UPPER(dept.name) AS department,
                    DATE_FORMAT(employee.update_date, '%d/%m/%Y %H:%i:%s') AS update_date,
                    employee.nss,
                    employee.rfc,
                    employee.curp,
                    employee.phone,
                    employee.address,
                    employee.birth_date,
                    employee.type as id_type,
                     CASE
                        WHEN employee.type = 2 THEN 'RECAM - GPI'
                        WHEN employee.type = 1 THEN 'RECAM'
                        WHEN employee.type = 0 THEN 'GPI'
                        ELSE 'Desconocido'
                    END AS type,
                    UPPER(emp_last.change_type) AS change_type
                FROM employees employee
                INNER JOIN roles role ON employee.role = role.role_id
                INNER JOIN departments dept ON role.department = dept.department_id
                LEFT JOIN (
                    SELECT
                        esc.*,
                        ROW_NUMBER() OVER (
                            PARTITION BY esc.employee_id
                            ORDER BY esc.regis_date DESC
                        ) AS rn
                    FROM
                        employee_status_changes esc
                ) emp_last ON emp_last.employee_id = employee.employee_number_id AND emp_last.rn = 1
                LEFT JOIN employees sup ON dept.supervisor_number = sup.employee_number_id
                WHERE employee.active = 1
                ORDER BY employee.employee_number_id ASC";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $users = array();

            while ($row = mysqli_fetch_assoc($result)) {
                $users[] = $row;
            }

            $respuesta = array(
                'error' => false,
                'msg' => 'Se encontraron los usuarios',
                'sql' => $sql,
                'registros' => $users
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

    public function consultarEmpleadosEncuesta035()
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT
                    employee.employee_number_id,
                    employee.name,
                    CASE
                        WHEN employee.active = 1 THEN 'ACTIVO'
                        WHEN employee.active = 0 THEN 'BAJA'
                        ELSE 'Desconocido'
                    END AS estado,
                    CASE
                        WHEN employee.genre = 1 THEN 'Masculino'
                        WHEN employee.genre = 0 THEN 'Femenino'
                        ELSE 'Desconocido'
                    END AS genero,
                     CASE 
                    WHEN  employee.type_recam = 1 THEN 'ADMINISTRATIVO'
                    WHEN  employee.type_recam = 2 THEN 'OPERATIVO'
                END AS type_recam,
                   employee.marital_status,
                    employee.genre AS genre_wname,
                    role.role_id AS role_wname,
                    UPPER(role.name) AS role_name,
                    CASE
                        WHEN emp_last.change_type = 'reingreso' THEN DATE_FORMAT(emp_last.change_date, '%d/%m/%Y')
                        WHEN emp_last.change_type = 'REINGRESO' THEN DATE_FORMAT(emp_last.change_date, '%d/%m/%Y')
                        ELSE DATE_FORMAT(employee.hire_date, '%d/%m/%Y')
                    END AS hire_date,
                    UPPER(sup.name) AS supervisor,
                    UPPER(dept.name) AS department,
                    DATE_FORMAT(employee.update_date, '%d/%m/%Y %H:%i:%s') AS update_date,
                    employee.nss,
                    employee.rfc,
                    employee.curp,
                    employee.phone,
                    employee.address,
                    employee.birth_date,
                    employee.type as id_type,
                     CASE
                        WHEN employee.type = 2 THEN 'RECAM - GPI'
                        WHEN employee.type = 1 THEN 'RECAM'
                        WHEN employee.type = 0 THEN 'GPI'
                        ELSE 'Desconocido'
                    END AS type,
                    UPPER(emp_last.change_type) AS change_type
                FROM employees employee
                INNER JOIN roles role ON employee.role = role.role_id
                INNER JOIN respuestas_encuesta2 nom ON  employee.employee_number_id = nom.employee_number_id AND nom.periodo = 2
                INNER JOIN departments dept ON role.department = dept.department_id
                LEFT JOIN (
                    SELECT
                        esc.*,
                        ROW_NUMBER() OVER (
                            PARTITION BY esc.employee_id
                            ORDER BY esc.regis_date DESC
                        ) AS rn
                    FROM
                        employee_status_changes esc
                ) emp_last ON emp_last.employee_id = employee.employee_number_id AND emp_last.rn = 1
                LEFT JOIN employees sup ON dept.supervisor_number = sup.employee_number_id
                WHERE employee.active = 1
                ORDER BY employee.employee_number_id ASC";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $users = array();

            while ($row = mysqli_fetch_assoc($result)) {
                $users[] = $row;
            }

            $respuesta = array(
                'error' => false,
                'msg' => 'Se encontraron los usuarios',
                'sql' => $sql,
                'registros' => $users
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
    public function crearEmpleado($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $consultarExistencia = $this->consultarExistencia($data['employee_number_id']);
        if ($consultarExistencia['error']) {
            $respuesta = array(
                'error' => true,
                'msg' => $consultarExistencia['msg'],
                'sql' => $consultarExistencia['sql'],
                'resultado' => ''
            );
        } else {
            if ($consultarExistencia['resultado'] > 0) {
                $respuesta = array(
                    'error' => false,
                    'msg' => 'El numero de empleado ya se encuentra registrado',
                    'sql' => '',
                    'resultado' => '',
                    'creado' => false
                );
            } else {

                if (!isset($_SESSION)) {
                    session_start();
                }

                $values = "";
                $values .= "'" . mysqli_real_escape_string($this->db, $data['new_hire_date']) . "',";
                $values .= "'" . mysqli_real_escape_string($this->db, $data['employee_number_id']) . "',";
                $values .= intval($data['puesto']) . ",";                              // numérico
                $values .= "'" . mysqli_real_escape_string($this->db, $data['username']) . "',";
                $values .= intval($data['genero']) . ",";                              // numérico
                $values .= "'" . mysqli_real_escape_string($this->db, $data['new_nss']) . "',";
                $values .= "'" . mysqli_real_escape_string($this->db, $data['new_curp']) . "',";
                $values .= "'" . mysqli_real_escape_string($this->db, $data['new_rfc']) . "',";
                $values .= "'" . mysqli_real_escape_string($this->db, $data['new_birth_date']) . "',";
                $values .= "'" . mysqli_real_escape_string($this->db, $data['new_phone']) . "',";
                $values .= "'" . mysqli_real_escape_string($this->db, $data['new_address']) . "',";
                $values .= intval($data['new_empresa']) . ",";
                $values .= intval($data['new_type_recam']) . ",";
                $values .= intval($_SESSION['id']);

                $sql = "INSERT INTO employees (
                        hire_date,
                        employee_number_id,
                        role,
                        name,
                        genre,
                        nss,
                        curp,
                        rfc,
                        birth_date,
                        phone,
                        address,
                        type,
                        type_recam,
                        created_by
                        ) 
                        VALUES ($values)";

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
                        'created_by' => $_SESSION['usuario'],
                        'creado' => true,
                    );
                }
            }

            return json_encode($respuesta);
        }
    }

    public function editarEmpleado($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        if (!isset($_SESSION)) {
            session_start();
        }



        // 3. Solo verificar existencia si el número de empleado cambia
        if ($data['employee_number_id'] === $data['employee_number_change'] || $this->consultarExistencia($data['employee_number_change'])['resultado'] == 0) {

            // 1. Obtener empresa anterior
            $queryOldType = "SELECT type, employee_number_id FROM employees WHERE employee_number_id = '" . $data['employee_number_id'] . "'";
            $resultOldType = mysqli_query($this->db, $queryOldType);
            $rowOldType = mysqli_fetch_assoc($resultOldType);
            $previousCompany = ($rowOldType && isset($rowOldType['type'])) ? $rowOldType['type'] : null;

            // 2. Si se modifica el tipo (empresa) y hay valor
            if (isset($data['editTYPE']) && $data['editTYPE'] !== '' && $data['editTYPE'] != $previousCompany) {

                switch ($data['editTYPE']) {
                    case '0':
                        $newCompany = 'GPI';
                        break;
                    case '1':
                        $newCompany = 'RECAM';
                        break;
                    case '2':
                        $newCompany = 'RECAM - GPI';
                        break;
                    default:
                        $newCompany = null;
                        break;
                }

                switch ($previousCompany) {
                    case '0':
                        $previousCompany = 'GPI';
                        break;
                    case '1':
                        $previousCompany = 'RECAM';
                        break;
                    case '2':
                        $previousCompany = 'RECAM - GPI';
                        break;
                    default:
                        $previousCompany = null;
                        break;
                }

                $insertCambio = "
                INSERT INTO employee_company_changes (employee_id, previous_company, new_company, changed_by_user_id, change_date)
                VALUES (
                    '" . $data['employee_number_id'] . "',
                    " . ($previousCompany !== null ? "'" . $previousCompany . "'" : "NULL") . ",
                    '" . $newCompany . "',
                    " . $_SESSION['id'] . ",
                    NOW()
                )
            ";
                mysqli_query($this->db, $insertCambio);
            }

            $set = "";
            $set .= "employee_number_id = '" . $data['employee_number_change'] . "', ";
            $set .= ($data['editTYPE'] != '') ? "type = '" . $data['editTYPE'] . "', " : "type = null, ";
            $set .= "name = '" . $data['username'] . "', ";
            $set .= "genre = '" . $data['genero'] . "', ";
            $set .= "role = '" . $data['role'] . "', ";
            $set .= ($data['nss'] != '') ? "nss = '" . $data['nss'] . "', " : "nss = null, ";
            $set .= ($data['curp'] != '') ? "curp = '" . $data['curp'] . "', " : "curp = curp, ";
            $set .= ($data['rfc'] != '') ? "rfc = '" . $data['rfc'] . "', " : "rfc = null, ";
            $set .= ($data['nationality'] != '') ? "nationality = '" . $data['nationality'] . "', " : "nationality = null, ";
            $set .= ($data['place_of_birth'] != '') ? "place_of_birth = '" . $data['place_of_birth'] . "', " : "place_of_birth = null, ";
            $set .= ($data['marital_status'] != '') ? "marital_status = '" . $data['marital_status'] . "', " : "marital_status = null, ";
            $set .= ($data['date_recam'] != '') ? "date_recam = '" . $data['date_recam'] . "', " : "date_recam = null, ";
            $set .= ($data['birth_date'] != '') ? "birth_date = '" . $data['birth_date'] . "', " : "birth_date = null, ";
            $set .= ($data['phone'] != '') ? "phone = '" . $data['phone'] . "', " : "phone = null, ";
            $set .= ($data['address'] != '') ? "address = '" . $data['address'] . "', " : "address = null, ";
            $set .= ($data['type_recam'] != '') ? "type_recam = '" . $data['type_recam'] . "', " : "type_recam = null, ";

            if (isset($data['imagen']) && is_array($data['imagen']) && $data['imagen']['tmp_name'] != '') {
                $extension = pathinfo($data['imagen']['name'], PATHINFO_EXTENSION);
                $nombreArchivo = 'empleado_' . $data['employee_number_change'] . '.' . $extension;
                $rutaDestino = 'assets/img/empleados/' . $nombreArchivo;

                if (file_exists($rutaDestino)) {
                    unlink($rutaDestino);
                }

                if (move_uploaded_file($data['imagen']['tmp_name'], $rutaDestino)) {
                    $set .= "url_img = '" . $rutaDestino . "', ";
                }
            } else {
                $rutaDestino = null;
            }

            $set .= "updated_by = " . $_SESSION['id'] . ", ";
            $set .= "update_date = NOW()";

            $condicion = "employee_number_id = '" . $data['employee_number_id'] . "'";
            $sqlUpdate = "UPDATE employees SET $set WHERE $condicion";
        
            $resultUpdate = mysqli_query($this->db, $sqlUpdate);

            if (!$resultUpdate) {
                $respuesta = [
                    'error' => true,
                    'msg' => 'Error al actualizar: ' . mysqli_error($this->db),
                    'sql' => $sqlUpdate,
                ];
            } else {
                $respuesta = [
                    'error' => false,
                    'msg' => 'Todo Bien',
                    'sql' => $sqlUpdate,
                    'cambio' => true,
                    'datos' => $data,
                    'url' => $rutaDestino,
                    'created_by' => $_SESSION['usuario']
                ];
            }
        } else {
            $respuesta = [
                'error' => false,
                'msg' => 'El número de empleado ya existe!',
                'cambio' => false
            ];
        }

        return json_encode($respuesta);
    }




    public function cambiarEstado($data)
    {

        mysqli_select_db($this->db, "db1qjlourbzb98");

        if (!isset($_SESSION)) {
            session_start();
        }
        $cambio = '';
        if ($data['estado'] == 1) {
            $cambio = 1;
        } else if ($data['estado'] == 0) {
            $cambio = 0;
        } else if ($data['estado'] == 2) {
            $cambio = 1;
        }

        $set = '';
        $set .= "active = '" . $cambio . "',";
        $set .= "updated_by = " . $_SESSION['id'] . ",";
        $set .= "update_date = NOW(),";
        $set = substr($set, 0, -1);
        $condicion = "employee_number_id = " . $data['employee_number_id'] . "";

        $sqlUpdate = "UPDATE employees SET " . $set . " WHERE " . $condicion . "";

        $resultUpdate = mysqli_query($this->db, $sqlUpdate);

        if (!$resultUpdate) {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error al actualizar: ' . mysqli_error($this->db),
                'sql' => $sqlUpdate,
                'respuesta' => $resultUpdate
            );
        } else {
            $registro_cambio = $this->registrarCambio($data, $_SESSION['id']);
            $respuesta = array(
                'error' => false,
                'msg' => 'Todo Bien',
                'sql' => $sqlUpdate,
                'respuesta' => $resultUpdate,
                'cambio' => TRUE,
                'datos' => $data,
                'insertRegistros' => $registro_cambio,
                'id_updated' => $_SESSION['usuario']
            );
        }


        return json_encode($respuesta);
    }

    public function registrarCambio($data, $id)
    {
        $cambio = '';
        if ($data['estado'] == 1) {
            $cambio = 'alta';
        } else if ($data['estado'] == 0) {
            $cambio = 'baja';
        } else if ($data['estado'] == 2) {
            $cambio = 'reingreso';
        }

        $values = "";
        $values .= '"' . $data['employee_number_id'] . '",';
        $values .= '"' . $cambio . '",';
        $values .= '"' . $data['fecha_cambio'] . '",';
        $values .= '"' . $data['razon_baja'] . '",';
        $values .= '' . $id . '';

        $sql = "INSERT INTO employee_status_changes (
                employee_id,
                change_type,
                change_date,
                reason,
                changed_by_user_id) 
                VALUES ($values)";
       
        $result = mysqli_query($this->db, $sql);

        if (!$result) {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error al insertar: ' . mysqli_error($this->db),
                'sql' => $sql,
                'resultado' => ''
            );
        } else {
            $respuesta = array(
                'error' => false,
                'msg' => 'Todo Bien',
                'sql' => $sql,
                'resultado' => $result,
                'creado' => true,
            );
        }
        return $respuesta;
    }
    public function consultarExistencia($employee_number_id)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");
        $condicion = '';
        $condicion .= " AND employee_number_id LIKE '" . $employee_number_id . "'";

        $sql = "SELECT count(*) total FROM employees where 1=1 " . $condicion;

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

    public function validarNombre($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");
        $condicion = '';
        $condicion .= " AND employee_number_id LIKE '" . $data['employee_number_id'] . "'";

        $sql = "SELECT count(*) total FROM employees where 1=1 " . $condicion;

        $result = mysqli_query($this->db, $sql);

        if (!$result) {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'sql' => $sql,
                'registros' => ''
            );
        } else {
            $row = mysqli_fetch_assoc($result);

            $respuesta = array(
                'error' => false,
                'msg' => 'Todo Bien',
                'sql' => $sql,
                'registros' => $row
            );
        }
        return json_encode($respuesta);
    }

    public function generarReporte($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $condiciones = " WHERE 1 = 1 ";

        if ($data['empresa'] != '') {
            $empresa = mysqli_real_escape_string($this->db, $data['empresa']);
            $condiciones .= " AND employee.type = '$empresa'";
        }

        if (!empty($data['genero'])) {
            $genero = mysqli_real_escape_string($this->db, $data['genero']);
            $condiciones .= " AND employee.genre = '$genero'";
        }

        if (!empty($data['puesto'])) {
            $puesto = mysqli_real_escape_string($this->db, $data['puesto']);
            $condiciones .= " AND employee.role = '$puesto'";
        }

        if (!empty($data['fechaInicio']) && !empty($data['fechaFin'])) {
            $fechaInicio = mysqli_real_escape_string($this->db, $data['fechaInicio']);
            $fechaFin = mysqli_real_escape_string($this->db, $data['fechaFin']);

            // Convertir de dd/mm/yyyy a yyyy-mm-dd
            $fechaInicio = DateTime::createFromFormat('d/m/Y', $fechaInicio)->format('Y-m-d');
            $fechaFin = DateTime::createFromFormat('d/m/Y', $fechaFin)->format('Y-m-d');
            $condiciones .= " AND employee.hire_date BETWEEN '$fechaInicio' AND '$fechaFin'";
        }

        if ($data['estado'] != '') {
            $estado = mysqli_real_escape_string($this->db, $data['estado']);
            $condiciones .= " AND employee.active = '$estado'";
        }


        $sql = "SELECT
                    employee.employee_number_id as NUMERO_DE_EMPLEADO,
                        CASE
                           WHEN employee.type = 2 THEN 'RECAM - GPI'
                            WHEN employee.type = 1 THEN 'RECAM'
                            WHEN employee.type = 0 THEN 'GPI'
                        ELSE 'Desconocido'
                    END AS EMPRESA,
                    employee.name as NOMBRE_DEL_EMPLEADO,
                    CASE
                        WHEN employee.active = 1 THEN 'ACTIVO'
                        WHEN employee.active = 0 THEN 'BAJA'
                        ELSE 'Desconocido'
                    END AS ESTADO,
                    CASE
                        WHEN employee.genre = 1 THEN 'MASCULINO'
                        WHEN employee.genre = 0 THEN 'FEMENINO'
                        ELSE 'Desconocido'
                    END AS GENERO,
                    UPPER(role.name) AS PUESTO_DEL_EMPLEADO,
                    DATE_FORMAT(employee.hire_date, '%d/%m/%Y') AS FECHA_DE_ALTA,
                    sup.name AS SUPERVISOR,
                    UPPER(dept.name) AS DEPARTAMENTO,
                    employee.nss AS NSS,
                    employee.rfc AS RFC,
                    employee.curp AS CURP,
                    employee.phone AS TELEFONO,
                    employee.address AS DIRECCION,
                    DATE_FORMAT(employee.birth_date, '%d/%m/%Y') AS FECHA_DE_NACIMIENTO
                
                FROM employees employee
                INNER JOIN roles role ON employee.role = role.role_id
                INNER JOIN departments dept ON role.department = dept.department_id
                LEFT JOIN employees sup ON dept.supervisor_number = sup.employee_number_id
                $condiciones
                ORDER BY employee.employee_number_id ASC";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $users = array();
            while ($row = mysqli_fetch_assoc($result)) {
                $users[] = $row;
            }

            return json_encode([
                'error' => false,
                'msg' => 'Se encontraron los usuarios',
                'sql' => $sql,
                'registros' => $users
            ]);
        } else {
            return json_encode([
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'sql' => $sql,
                'registros' => []
            ]);
        }
    }

    public function consultarIdEmpleado($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        // Base de la consulta SQL
        $sql = "SELECT
                employee.employee_number_id,
                employee.name,
                CASE 
                    WHEN  employee.type_recam = 1 THEN 'ADMINISTRATIVO'
                    WHEN  employee.type_recam = 2 THEN 'OPERADOR'
                END AS type_recam,
                CASE
                    WHEN employee.active = 1 THEN 'ACTIVO'
                    WHEN employee.active = 0 THEN 'BAJA'
                    ELSE 'Desconocido'
                END AS estado,
                employee.genre AS genre_wname,
                employee.marital_status,
                role.role_id AS role_wname,
                UPPER(role.name) AS role_name,
                DATE_FORMAT(employee.hire_date, '%d/%m/%Y') AS hire_date,
                UPPER(sup.name) AS supervisor,
                UPPER(dept.name) AS department,
                DATE_FORMAT(employee.update_date, '%d/%m/%Y %H:%i:%s') AS update_date,
                CASE
                    WHEN employee.type = 2 THEN 'RECAM - GPI'
                    WHEN employee.type = 1 THEN 'RECAM'
                    WHEN employee.type = 0 THEN 'GPI'
                    ELSE 'Desconocido'
                END AS type
            FROM
                employees employee
                INNER JOIN roles role ON employee.role = role.role_id
                INNER JOIN departments dept ON role.department = dept.department_id
                LEFT JOIN employees sup ON dept.supervisor_number = sup.employee_number_id
                LEFT JOIN (
                    SELECT
                        *
                    FROM
                        (
                            SELECT
                                esc.*,
                                ROW_NUMBER() OVER (
                                    PARTITION BY
                                        esc.employee_id
                                    ORDER BY
                                        esc.regis_date DESC
                                ) AS rn
                            FROM
                                employee_status_changes esc
                        ) AS ranked
                    WHERE
                        rn = 1
                ) emp_last ON emp_last.employee_id = employee.employee_number_id
                LEFT JOIN users ON users.id = emp_last.changed_by_user_id";

        // Agregar condición WHERE si se proporcionan IDs específicos
        if (isset($data['num_emp']) && !empty($data['num_emp'])) {
            $employeeIds = $data['num_emp'];

            // Convertir la cadena de IDs separados por comas a un array
            $idArray = explode(',', $employeeIds);

            // Limpiar y validar cada ID
            $cleanIds = array();
            foreach ($idArray as $id) {
                $cleanId = mysqli_real_escape_string($this->db, trim($id));
                if (is_numeric($cleanId)) {
                    $cleanIds[] = $cleanId;
                }
            }

            // Si hay IDs válidos, agregar condición WHERE
            if (!empty($cleanIds)) {
                $idsString = implode(',', $cleanIds);
                $sql .= " WHERE employee.employee_number_id IN ($idsString)";
            }
        }

        // Ordenamiento final
        $sql .= " ORDER BY employee.employee_number_id ASC";

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $users = array();

            while ($row = mysqli_fetch_assoc($result)) {
                $users[] = $row;
            }

            $respuesta = array(
                'error' => false,
                'msg' => 'Se encontraron los usuarios',
                'sql' => $sql, // Para depuración
                'registros' => $users
            );
        } else {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error en la consulta: ' . mysqli_error($this->db),
                'sql' => $sql, // Para depuración
                'registros' => []
            );
        }
        return json_encode($respuesta);
    }

    public function obtenerVacacionesEmpleados($data)
    {
        mysqli_select_db($this->db, "db1qjlourbzb98");

        $sql = "SELECT 
                vr.request_vacation_id,
                vr.employee_number,
                e.name AS employee_name,
                e.hire_date,
                CASE
                    WHEN vr.state = 0 THEN 'CREADA'
                    WHEN vr.state = 1 THEN 'PROCESO'
                    WHEN vr.state = 2 THEN 'APROBADA'
                    WHEN vr.state = 3 THEN 'RECHAZADA'
                    ELSE 'Desconocido'
                END AS estado,
                DATE_FORMAT(vr.request_date, '%d/%m/%Y') AS request_date,
                vr.days AS dias_totales,
                GREATEST(
                    0,
                    DATEDIFF(
                        LEAST(vr.finish_date, '" . $data['fin_fecha'] . "'),
                        GREATEST(vr.start_date, '" . $data['inicio_fecha'] . "')
                    ) + 1
                ) AS days,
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
            WHERE 1=1";

        // Filtro por empleados si se especifican
        if (isset($data['num_emp']) && !empty($data['num_emp'])) {
            $employeeIds = $data['num_emp'];
            $idArray = explode(',', $employeeIds);
            $cleanIds = array();

            foreach ($idArray as $id) {
                $cleanId = mysqli_real_escape_string($this->db, trim($id));
                if (is_numeric($cleanId)) {
                    $cleanIds[] = $cleanId;
                }
            }

            if (!empty($cleanIds)) {
                $idsString = implode(',', $cleanIds);
                $sql .= " AND vr.employee_number IN ($idsString)";
            }
        }

        if (!empty($data['inicio_fecha']) && !empty($data['fin_fecha'])) {
            $fechaInicio = mysqli_real_escape_string($this->db, $data['inicio_fecha']);
            $fechaFin = mysqli_real_escape_string($this->db, $data['fin_fecha']);

            // Cambiar la condición para buscar superposición en lugar de contención completa
            $sql .= " AND vr.start_date <= '$fechaFin' AND vr.finish_date >= '$fechaInicio'";
        }

        $result = mysqli_query($this->db, $sql);

        if ($result) {
            $solicitudes = array();
            $resumen = array();

            while ($row = mysqli_fetch_assoc($result)) {
                $employeeId = $row['employee_number'];

                // Agregar a solicitudes detalladas
                $solicitudes[$employeeId][] = $row;

                // Calcular resumen por empleado
                if (!isset($resumen[$employeeId])) {
                    $resumen[$employeeId] = array(
                        'employee_name' => $row['employee_name'],
                        'hire_date' => $row['hire_date'],
                        'aprobados' => 0,
                        'pendientes' => 0,
                        'usados' => 0,
                        'creados' => 0,
                        'rechazados' => 0,
                        'total' => 0
                    );
                }

                // Acumular por estado
                switch ($row['estado']) {
                    case 'APROBADA':
                        $resumen[$employeeId]['aprobados'] += $row['days'];
                        if (strtotime($row['start_date']) <= time()) {
                            $resumen[$employeeId]['usados'] += $row['days'];
                        }
                        break;
                    case 'PROCESO':
                        $resumen[$employeeId]['pendientes'] += $row['days'];
                        break;
                    case 'CREADA':
                        $resumen[$employeeId]['creados'] += $row['days'];
                        break;
                    case 'RECHAZADA':
                        $resumen[$employeeId]['rechazados'] += $row['days'];
                        break;
                }

                $resumen[$employeeId]['total'] += $row['days'];
            }

            // Calcular días disponibles para cada empleado
            foreach ($resumen as &$emp) {
                $emp['disponibles'] = $emp['aprobados'] - $emp['usados'];
            }

            $respuesta = array(
                'error' => false,
                'msg' => 'Datos de vacaciones obtenidos',
                'registros' => $resumen,
                'detalles' => $solicitudes
            );
        } else {
            $respuesta = array(
                'error' => true,
                'msg' => 'Error al obtener vacaciones: ' . mysqli_error($this->db),
                'registros' => [],
                'detalles' => []
            );
        }

        return json_encode($respuesta);
    }
}
