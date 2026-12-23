<?php

require_once('modelo/encuestas_model.php');

class encuestas_controller
{
    private $model;

    public function __construct()
    {
        //$this->model = new empleados_model();
        $this->model = new encuestas_model();
    }

    public function consultarModulos_ClimaLaboral()
    {
        echo $this->model->consultarModulos_ClimaLaboral();
    }

    public function crearModulo_ClimaLaboral()
    {
        $data['nombre'] = $_REQUEST['nombre'];
        $data['descripcion'] = $_REQUEST['descripcion'];
        $data['orden'] = $_REQUEST['orden'];
        $data['activo'] = $_REQUEST['activo'];
        echo $this->model->crearModulo_ClimaLaboral($data);
    }

    public function consultarPreguntas_ClimaLaboral()
    {
        $data['id_modulo'] = $_REQUEST['id_modulo'];
        echo $this->model->consultarPreguntas_ClimaLaboral($data);
    }

    public function guardarPregunta_ClimaLaboral()
    {
        $data['texto_pregunta'] = $_REQUEST['texto_pregunta'];
        $data['tipo_respuesta'] = $_REQUEST['tipo_respuesta'];
        $data['orden'] = $_REQUEST['orden'];
        $data['activa'] = $_REQUEST['activa'];
        $data['id_modulo_select'] = $_REQUEST['id_modulo_select'];
        echo $this->model->guardarPregunta_ClimaLaboral($data);
    }

    public function actualizarPregunta_ClimaLaboral()
    {
        $data['id_pregunta'] = $_REQUEST['id_pregunta'];
        $data['texto_pregunta'] = $_REQUEST['texto_pregunta'];
        $data['tipo_respuesta'] = $_REQUEST['tipo_respuesta'];
        $data['orden'] = $_REQUEST['orden'];
        $data['activa'] = $_REQUEST['activa'];
        $data['id_modulo_select'] = $_REQUEST['id_modulo_select'];

        echo $this->model->actualizarPregunta_ClimaLaboral($data);
    }

    public function eliminarPregunta_ClimaLaboral()
    {
        $data['id_pregunta'] = $_REQUEST['id_pregunta'];
        echo $this->model->eliminarPregunta_ClimaLaboral($data);
    }

    public function actualizarModulo_ClimaLaboral()
    {
        $data['id_modulo'] = $_REQUEST['id_modulo'];
        $data['nombre'] = $_REQUEST['nombre'];
        $data['descripcion'] = $_REQUEST['descripcion'];
        $data['orden'] = $_REQUEST['orden'];
        $data['activo'] = $_REQUEST['activo'];
        echo $this->model->actualizarModulo_ClimaLaboral($data);
    }

    public function crearPeriodoEncuesta_ClimaLaboral()
    {
        $data['nombre_periodo'] = $_REQUEST['nombre_periodo'];
        $data['fecha_inicio'] = $_REQUEST['fecha_inicio'];
        $data['fecha_fin'] = $_REQUEST['fecha_fin'];
        $data['modulos'] = $_REQUEST['modulos'];
        $data['estado'] = $_REQUEST['estado'];

        echo $this->model->crearPeriodoEncuesta_ClimaLaboral($data);
    }

    public function consultarEncuestas_ClimaLaboral()
    {
        echo $this->model->consultarEncuestas_ClimaLaboral();
    }

    public function consultarEncuestaPorId_ClimaLaboral()
    {
        $data['id_encuesta'] = $_REQUEST['id_encuesta'];
        echo $this->model->consultarEncuestaPorId_ClimaLaboral($data);
    }

    public function consultarModulosEncuesta_ClimaLaboral()
    {
        $data['id_encuesta'] = $_REQUEST['id_encuesta'];
        echo $this->model->consultarModulosEncuesta_ClimaLaboral($data);
    }
    public function actualizarPeriodoEncuesta_ClimaLaboral()
    {
        $data['id_encuesta'] = $_REQUEST['id_encuesta'];
        $data['nombre_periodo'] = $_REQUEST['nombre_periodo'];
        $data['fecha_inicio'] = $_REQUEST['fecha_inicio'];
        $data['fecha_fin'] = $_REQUEST['fecha_fin'];
        $data['modulos'] = $_REQUEST['modulos'];
        $data['estado'] = $_REQUEST['estado'];

        echo $this->model->actualizarPeriodoEncuesta_ClimaLaboral($data);
    }

    public function guardarRespuestas_ClimaLaboral()
    {
        $data['id_periodo'] = $_REQUEST['id_periodo'];
        $data['respuestas'] = $_REQUEST['respuestas'];
        echo $this->model->guardarRespuestas_ClimaLaboral($data);
    }
    public function consultarResultadosEncuesta_ClimaLaboral()
    {
        $data['id_periodo'] = $_REQUEST['id_periodo'];
        echo $this->model->consultarResultadosEncuesta_ClimaLaboral($data);
    }

    public function obtenerEstadisticasDashboard_ClimaLaboral()
    {
        echo $this->model->obtenerEstadisticasDashboard_ClimaLaboral();
    }
    public function obtenerActividadReciente_ClimaLaboral()
    {
        echo $this->model->obtenerActividadReciente_ClimaLaboral();
    }

    public function obtenerAreasMejora_ClimaLaboral()
    {
        echo $this->model->obtenerAreasMejora_ClimaLaboral();
    }

    public function obtenerSatisfaccionModulos_ClimaLaboral()
    {
        echo $this->model->obtenerSatisfaccionModulos_ClimaLaboral();
    }

    public function obtenerTendenciasParticipacion_ClimaLaboral()
    {
        echo $this->model->obtenerTendenciasParticipacion_ClimaLaboral();
    }

    public function obtenerResultadosEncuesta_ClimaLaboral()
    {
        $data['id_periodo'] = $_REQUEST['id_periodo'];
        echo $this->model->obtenerResultadosEncuesta_ClimaLaboral($data);
    }

}