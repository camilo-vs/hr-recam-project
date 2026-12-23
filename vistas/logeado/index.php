<script>
  $(document).ready(function () {
    //CONSULTAS DE INICIO
    $.ajax({
      url: 'index.php?c=cambios&m=consultarInicio',
      type: 'POST',
      dataType: 'json',
      success: function (respuesta) {
        console.log(respuesta);
        $('#t_vaca').datagrid('loadData', respuesta.vacacional.registros);
        $('#t_ingreso').datagrid('loadData', respuesta.ingreso.registros);
        $('#t_salida').datagrid('loadData', respuesta.salida.registros);
        $('#t_alta_baja').datagrid('loadData', respuesta.ultimos_empleados.registros);
        $('#t_ulti_empresa').datagrid('loadData', respuesta.cambios_empresa.registros);
      },
      error: function () {
        $.messager.alert('Error', 'Hubo un problema al procesar la solicitud.', 'error');
      }
    });
  });


  //COLORES DE CELDAS
  $(function () {
    var dg_vacaciones = $('#t_vaca');

    // Definir el estilo dinámico en base a la columna 'estado' tabla VACACIONES
    var estadoCol = dg_vacaciones.datagrid('getColumnOption', 'estado');
    estadoCol.styler = function (value, row, index) {
      if (value === 'CREADA') {
        return 'background-color: black; color: white; font-weight: bold;';
      } else if (value === 'PROCESO') {
        return 'background-color: orange; color: white; font-weight: bold;';
      } else if (value === 'APROBADA') {
        return 'background-color: green; color: white; font-weight: bold;';
      } else if (value === 'RECHAZADA') {
        return 'background-color: red; color: white; font-weight: bold;';
      } else {
        return '';
      }
    };


    var dg_ingreso = $('#t_ingreso');

    // Definir el estilo dinámico en base a la columna 'estado' tabla VACACIONES
    var estadoCol = dg_ingreso.datagrid('getColumnOption', 'estado');
    estadoCol.styler = function (value, row, index) {
      if (value === 'CREADA') {
        return 'background-color: black; color: white; font-weight: bold;';
      } else if (value === 'PROCESO') {
        return 'background-color: orange; color: white; font-weight: bold;';
      } else if (value === 'APROBADA') {
        return 'background-color: green; color: white; font-weight: bold;';
      } else if (value === 'RECHAZADA') {
        return 'background-color: red; color: white; font-weight: bold;';
      } else {
        return '';
      }
    };


    var dg_salida = $('#t_salida');

    // Definir el estilo dinámico en base a la columna 'estado' tabla VACACIONES
    var estadoCol = dg_salida.datagrid('getColumnOption', 'estado');
    estadoCol.styler = function (value, row, index) {
      if (value === 'CREADA') {
        return 'background-color: black; color: white; font-weight: bold;';
      } else if (value === 'PROCESO') {
        return 'background-color: orange; color: white; font-weight: bold;';
      } else if (value === 'APROBADA') {
        return 'background-color: green; color: white; font-weight: bold;';
      } else if (value === 'RECHAZADA') {
        return 'background-color: red; color: white; font-weight: bold;';
      } else {
        return '';
      }
    };

    var dg_ulti_emp = $('#t_ulti_empresa');

    var NewCom = dg_ulti_emp.datagrid('getColumnOption', 'new_company');
    NewCom.styler = function (value) {
      if (value === 'GPI') return 'background-color: #577bea; color: white; font-weight: bold;';
      if (value === 'RECAM') return 'background-color: #f5b041; color: white; font-weight: bold;';
      if (value === 'RECAM - GPI') return 'background-color: #cc25e3; color: white; font-weight: bold;';
      return '';
    };

    var PrevCom = dg_ulti_emp.datagrid('getColumnOption', 'previous_company');
    PrevCom.styler = NewCom.styler;

    var dgEstado = $('#t_alta_baja');
    var statusCol = dgEstado.datagrid('getColumnOption', 'estado');
    statusCol.styler = function (value) {
      if (value === 'ACTIVO') return 'background-color: #28a745; color: white; font-weight: bold;';
      if (value === 'BAJA') return 'background-color: #dc3545; color: white; font-weight: bold;';
      return '';
    };

    dg_salida.datagrid('reload');
    dg_ingreso.datagrid('reload');
    dg_vacaciones.datagrid('reload');
    dg_ulti_emp.datagrid('reload');
    dgEstado.datagrid('reload');
  });
</script>


<div class="container py-4">
  <!-- Bienvenida -->
  <div class="alert alert-primary mb-4" role="alert">
    <h4 class="alert-heading">Bienvenidos <?= $_SESSION['usuario'] ?>!</h4>
  </div>

  <!-- Fila de 3 tarjetas -->
  <div class="row g-4">
    <!-- Constancias con pestañas -->
    <div class="col-md-6">
      <div class="card h-100">
        <div class="card-header">
          <strong>Últimas Constancias Generadas</strong>
        </div>
        <div class="card-body p-2">
          <div class="easyui-tabs" style="width:100%;height:300px;">
            <div title="Vacaciones" style="padding:10px">
              <table id="t_vaca" class="easyui-datagrid" style="width:100%;height:220px"
                data-options="singleSelect:true,fitColumns:true">
                <thead>
                  <tr>
                    <th field="employee_name" width="50">Empleado</th>
                    <th field="request_date" width="20" align="center">Fecha Regreso</th>
                    <th field="estado" width="15" align="center">Estado</th>
                  </tr>
                </thead>
              </table>
            </div>
            <div title="Ingreso" style="padding:10px">
              <table id="t_ingreso" class="easyui-datagrid" style="width:100%;height:220px"
                data-options="singleSelect:true,fitColumns:true">
                <thead>
                  <tr>
                    <th field="employee_name" width="50">Empleado</th>
                    <th field="required_date" width="20" align="center">Fecha</th>
                    <th field="estado" width="15" align="center">Estado</th>
                  </tr>
                </thead>
              </table>
            </div>
            <div title="Salida" style="padding:10px">
              <table id="t_salida" class="easyui-datagrid" style="width:100%;height:220px"
                data-options="singleSelect:true,fitColumns:true">
                <thead>
                  <tr>
                    <th field="employee_name" width="50">Empleado</th>
                    <th field="required_date" width="20" align="center">Fecha</th>
                    <th field="estado" width="15" align="center">Estado</th>
                  </tr>
                </thead>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Últimas interacciones -->
    <div class="col-md-6">
      <div class="card h-100">
        <div class="card-header">
          <strong>Últimos cambios de empresa</strong>
        </div>
        <div class="card-body p-2">
          <table id="t_ulti_empresa" class="easyui-datagrid" style="width:100%;height:300px"
            data-options="fitColumns:true,singleSelect:true">
            <thead>
              <tr>
                <th field="name" width="50">Nombre</th>
                <th field="previous_company" width="25" align="center">Emp Anti</th>
                <th field="new_company" width="25" align="center">Emp Nueva</th>
                <th field="change_date" width="20">Fecha</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>

    <!-- Últimos usuarios -->
    <div class="col-md-6">
      <div class="card h-100">
        <div class="card-header">
          <strong>Últimos Usuarios (Altas y Bajas)</strong>
        </div>
        <div class="card-body p-2">
          <table id="t_alta_baja" class="easyui-datagrid" style="width:100%;height:300px"
            data-options="fitColumns:true,singleSelect:true">
            <thead>
              <tr>
                <th field="name" width="70">Nombre</th>
                <th field="estado" width="25" align="center">Estado</th>
                <th field="change_date" width="20" align="center">Fecha</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>