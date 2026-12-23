<?php

require_once('modelo/gestionar_cambios_model.php');

class gestionar_cambios_controller
{
    private $model;

    public function __construct()
    {
        //$this->model = new empleados_model();
        $this->model = new gestionar_cambios_model();
    }

    public function consultarCambios()
    {
        $data['fecha_inicio'] = $_REQUEST['fecha_inicio'];
        $data['fecha_fin'] = $_REQUEST['fecha_fin'];
        echo $this->model->consultarCambios($data);
    }

    public function consultarInicio(){
        echo $this->model->consultarInicio();
    }
}