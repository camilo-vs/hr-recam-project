<?php

require_once('modelo/norma_035_model.php');

class norma_035_controller
{
    private $model;

    public function __construct()
    {
        //$this->model = new empleados_model();
        $this->model = new norma_035_model();
    }

    public function consultarNumEmp()
    {
        $data['num_emp'] = $_REQUEST['num_emp'] ?? null;
        echo $this->model->consultarNumEmp($data);
    }
    public function cargarEventosTraumaticos()
    {
        echo $this->model->cargarEventosTraumaticos();
    }
    public function guardarEncuesta1()
    {
        $data['employee_number_id'] = $_REQUEST['employee_number_id'];
        $data['p1'] = $_REQUEST['p1'];
        $data['p2'] = $_REQUEST['p2'];
        $data['p3'] = $_REQUEST['p3'];
        $data['p4'] = $_REQUEST['p4'];
        $data['p5'] = $_REQUEST['p5'];
        $data['p6'] = $_REQUEST['p6'];
        $data['p7'] = $_REQUEST['p7'];
        $data['p8'] = $_REQUEST['p8'];
        $data['p9'] = $_REQUEST['p9'];
        $data['p10'] = $_REQUEST['p10'];
        $data['p11'] = $_REQUEST['p11'];
        $data['p12'] = $_REQUEST['p12'];
        $data['p13'] = $_REQUEST['p13'];
        $data['p14'] = $_REQUEST['p14'];
        $data['p15'] = $_REQUEST['p15'];
        $data['eventos_seleccionados'] = $_REQUEST['eventos_seleccionados'] ?? [];
        echo $this->model->guardarEncuesta1($data);
    }
    public function guardarEncuesta2()
    {
        $data = array();

        $data['employee_number_id'] = $_REQUEST['employee_number_id'];

        for ($i = 1; $i <= 74; $i++) {
            $key = 'p' . $i;
            $data[$key] = isset($_REQUEST[$key]) ? $_REQUEST[$key] : null;
        }

        echo $this->model->guardarEncuesta2($data);
    }

    public function consultarEncuesta1()
    {
        $data['employee_number_id'] = $_REQUEST['employee_number_id'];
        echo $this->model->consultarEncuesta1($data);
    }
    public function consultarEncuesta2()
    {
        $data['employee_number_id'] = $_REQUEST['employee_number_id'];
        echo $this->model->consultarEncuesta2($data);
    }
    public function consultarEventosTraumaticos()
    {
        $data['employee_number_id'] = $_REQUEST['employee_number_id'];
        echo $this->model->consultarEventosTraumaticos($data);
    }
    public function consultarDashboardGeneral()
    {
        echo $this->model->consultarDashboardGeneral();
    }
    public function consultarEncuesta1Total()
    {
        echo $this->model->consultarEncuesta1Total();
    }
    public function consultarEncuesta2Total()
    {
        $data['periodo'] = $_REQUEST['periodo'];
        echo $this->model->consultarEncuesta2Total($data);
    }
    public function consultarEvaluacionesTodosEmpleados()
    {
        $data['periodo'] = $_REQUEST['periodo'];
        echo $this->model->consultarEvaluacionesTodosEmpleados($data);
    }
}
