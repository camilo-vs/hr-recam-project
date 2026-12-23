<script>
    // Función para formatear fecha a yyyy-mm-dd
    function formatDate(date) {
        var d = date.getDate();
        var m = date.getMonth() + 1;
        var y = date.getFullYear();
        return y + '-' + (m < 10 ? '0' + m : m) + '-' + (d < 10 ? '0' + d : d);
    }

    var hoy = new Date();
    var inicioAnio = new Date(hoy.getFullYear(), 0, 1); // 1 de enero del año actual

    $(document).ready(function () {
        // Configurar datebox para usar yyyy-mm-dd
        $('#fechaInicio').datebox({
            formatter: function (date) {
                return formatDate(date);
            },
            parser: function (s) {
                var parts = s.split('-');
                return new Date(parts[0], parts[1] - 1, parts[2]);
            }
        });

        $('#fechaFin').datebox({
            formatter: function (date) {
                return formatDate(date);
            },
            parser: function (s) {
                var parts = s.split('-');
                return new Date(parts[0], parts[1] - 1, parts[2]);
            }
        });

        // Establecer valores iniciales
        $('#fechaInicio').datebox('setValue', formatDate(inicioAnio));
        $('#fechaFin').datebox('setValue', formatDate(hoy));

        // Activar filtros en tablas
        $('#dgEstado').datagrid().datagrid('enableFilter');
        $('#dgEmpresa').datagrid().datagrid('enableFilter');

        // Función para cargar datos desde el servidor
        function cargarDatos() {
            var fechaInicio = $('#fechaInicio').datebox('getValue');
            var fechaFin = $('#fechaFin').datebox('getValue');

            // Validación de fechas
            if (fechaInicio > fechaFin) {
                $.messager.alert('Error', 'La fecha de inicio no puede ser mayor que la fecha de fin.', 'error');
                return;
            }

            $.ajax({
                url: 'index.php?c=cambios&m=consultarCambios',
                type: 'POST',
                dataType: 'json',
                data: {
                    fecha_inicio: fechaInicio,
                    fecha_fin: fechaFin
                },
                success: function (respuesta) {
                    if (respuesta.error) {
                        $.messager.alert('Error', respuesta.msg, 'error');
                    } else {
                        $('#dgEstado').datagrid('loadData', respuesta.estado.registros);
                        $('#dgEmpresa').datagrid('loadData', respuesta.empresa.registros);
                    }
                },
                error: function () {
                    $.messager.alert('Error', 'Hubo un problema al procesar la solicitud.', 'error');
                }
            });
        }

        // Cargar datos al inicio
        cargarDatos();

        // Al hacer clic en el botón "Filtrar"
        $('#btnFiltrar').click(function () {
            cargarDatos();
        });

        // Aplicar estilos de colores a columnas específicas
        function aplicarStylers() {
            var dg = $('#dgEmpresa');

            var NewCom = dg.datagrid('getColumnOption', 'new_company');
            NewCom.styler = function (value) {
                if (value === 'GPI') return 'background-color: #577bea; color: white; font-weight: bold;';
                if (value === 'RECAM') return 'background-color: #f5b041; color: white; font-weight: bold;';
                if (value === 'RECAM - GPI') return 'background-color: #cc25e3; color: white; font-weight: bold;';
                return '';
            };

            var PrevCom = dg.datagrid('getColumnOption', 'previous_company');
            PrevCom.styler = NewCom.styler;

            var dgEstado = $('#dgEstado');
            var statusCol = dgEstado.datagrid('getColumnOption', 'change_type');
            statusCol.styler = function (value) {
                if (value === 'ALTA') return 'background-color: #28a745; color: white; font-weight: bold;';
                if (value === 'BAJA') return 'background-color: #dc3545; color: white; font-weight: bold;';
                if (value === 'REINGRESO') return 'background-color: #9527F5; color: white; font-weight: bold;';
                return '';
            };

            dg.datagrid('reload');
            dgEstado.datagrid('reload');
        }

        aplicarStylers();
    });
</script>



<style>
    .contenedor {
        display: flex;
        width: 100%;
        height: 600px;
        gap: 10px;
        padding: 10px;
    }

    .panel {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .titulo {
        font-weight: bold;
        margin-bottom: 5px;
        text-align: center;
        background: #eee;
        padding: 5px;
        border-radius: 5px;
    }

    .card-fechas {
        max-width: 600px;
        margin: 5px auto;
        background: #ffffff;
        border-radius: 10px;
        border: 1px solid black;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        padding: 10px 20px;
        text-align: center;
    }

    .card-fechas h2 {
        margin-bottom: 20px;
        color: #333;
    }

    .filtro-fechas {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }

    .filtro-fechas label {
        font-weight: bold;
        color: #555;
    }

    .easyui-datebox {
        width: 150px;
    }

    #btnFiltrar {
        margin-top: 5px;
    }
</style>
<div class="card-fechas">
    <h2>Filtrar por Fechas</h2>
    <div class="filtro-fechas">
        <label for="fechaInicio">Inicio:</label>
        <input id="fechaInicio" class="easyui-datebox">
        <label for="fechaFin">Fin:</label>
        <input id="fechaFin" class="easyui-datebox">
        <a href="javascript:void(0)" id="btnFiltrar" class="easyui-linkbutton" iconCls="icon-search">Filtrar</a>
    </div>
</div>
<div class="contenedor">
    <div class="panel">
        <div class="titulo">Cambios de Estado</div>
        <table id="dgEstado" class="easyui-datagrid" style="width:100%; height:100%" rownumbers="true" fitColumns="true"
            singleSelect="true">
            <thead>
                <tr>
                    <th field="change_id" width="50" hidden>ID</th>
                    <th field="employee_number_id" width="70" align="center">NUM EMP</th>
                    <th field="name" width="220">Nombre</th>
                    <th field="change_type" width="100" align="center">Tipo Cambio</th>
                    <th field="change_date" width="100" align="center">Fecha</th>
                    <th field="name_cambio" width="150">Hecho por</th>
                </tr>
            </thead>
        </table>
    </div>

    <div class="panel">
        <div class="titulo">Cambios de Empresa</div>
        <table id="dgEmpresa" class="easyui-datagrid" style="width:100%; height:100%" rownumbers="true"
            fitColumns="true" singleSelect="true">
            <thead>
                <tr>
                    <th field="id" width="50" hidden>ID</th>
                    <th field="employee_number_id" width="70" align="center">NUM EMP</th>
                    <th field="name" width="300">Nombre</th>
                    <th field="previous_company" width="100" align="center">Anterior</th>
                    <th field="new_company" width="100" align="center">Nueva</th>
                    <th field="change_date" width="100" align="center">Fecha</th>
                    <th field="name_cambio" width="100">Hecho por</th>
                </tr>
            </thead>
        </table>
    </div>
</div>