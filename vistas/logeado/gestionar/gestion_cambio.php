<link href="assets/css/cambios.css?v=1.0" rel="stylesheet">
<div class="historial-page">

    <!-- ENCABEZADO -->
    <div class="historial-header">
        <div>
            <h2>
                  <i class="bi bi-clock-history"></i>
                Historial de movimientos de personal
            </h2>
            <p>
                Consulta, seguimiento y análisis de los cambios realizados
                en los registros de empleados.
            </p>
        </div>

        <div class="header-label">
          <i class="bi bi-graph-up-arrow"></i>
            Panel de Recursos Humanos
        </div>
    </div>

    <!-- FILTROS -->
    <div class="historial-filter">

        <div class="filter-field">
            <label>Fecha inicial</label>
            <input id="fechaInicio" class="easyui-datebox">
        </div>

        <div class="filter-field">
            <label>Fecha final</label>
            <input id="fechaFin" class="easyui-datebox">
        </div>

        <div class="filter-actions">
            <a href="javascript:void(0)"
               id="btnFiltrar"
               class="easyui-linkbutton"
               iconCls="icon-search">
                Consultar
            </a>

            <a href="javascript:void(0)"
               id="btnLimpiar"
               class="easyui-linkbutton"
               iconCls="icon-reload">
                Restablecer
            </a>
        </div>

    </div>

    <!-- CARGANDO -->
    <div class="historial-loading" id="historialLoading">
        <i class="fa fa-spinner fa-spin"></i>
        Consultando movimientos...
    </div>

    <!-- RESUMEN -->
    <div class="historial-summary">

        <div class="summary-main">
            Se encontraron
            <strong id="totalResumen">0</strong>
            movimientos en el periodo seleccionado.
        </div>

        <div class="summary-date" id="fechaConsulta">
            Esperando consulta...
        </div>

    </div>

    <!-- INDICADORES -->
    <div class="historial-kpis">

        <div class="kpi-card"
             style="--kpi-bg:#e8f0ff;--kpi-color:#356ac3;">

            <div class="kpi-top">
                <div class="kpi-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
                Total movimientos
            </div>

            <div class="kpi-value" id="kpiTotal">0</div>
            <div class="kpi-description">Movimientos registrados</div>
        </div>

        <div class="kpi-card"
             style="--kpi-bg:#e4f6eb;--kpi-color:#26945b;">

            <div class="kpi-top">
                <div class="kpi-icon">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                Altas
            </div>

            <div class="kpi-value" id="kpiAltas">0</div>
            <div class="kpi-description">Nuevos ingresos</div>
        </div>

        <div class="kpi-card"
             style="--kpi-bg:#fdeaea;--kpi-color:#d64545;">

            <div class="kpi-top">
                <div class="kpi-icon">
                     <i class="bi bi-person-dash-fill"></i>
                </div>
                Bajas
            </div>

            <div class="kpi-value" id="kpiBajas">0</div>
            <div class="kpi-description">Salidas registradas</div>
        </div>

        <div class="kpi-card"
             style="--kpi-bg:#f1e9ff;--kpi-color:#8754c7;">

            <div class="kpi-top">
                <div class="kpi-icon">
                     <i class="bi bi-person-check-fill"></i>
                </div>
                Reingresos
            </div>

            <div class="kpi-value" id="kpiReingresos">0</div>
            <div class="kpi-description">Regresos de empleados</div>
        </div>

        <div class="kpi-card"
             style="--kpi-bg:#fff3d9;--kpi-color:#c48a19;">

            <div class="kpi-top">
                <div class="kpi-icon">
                    <i class="bi bi-buildings-fill"></i>
                </div>
                Cambios de empresa
            </div>

            <div class="kpi-value" id="kpiEmpresas">0</div>
            <div class="kpi-description">Transferencias registradas</div>
        </div>

    </div>

    <!-- GRÁFICAS -->
    <div class="historial-charts">

        <div class="chart-card">

            <div class="section-heading">
                <h3>
                  <i class="bi bi-pie-chart-fill"></i>
                    Distribución de movimientos
                </h3>
                <small>Por tipo de cambio</small>
            </div>

            <div class="chart-content">
                <canvas id="graficaEstados"></canvas>
            </div>

        </div>

        <div class="chart-card">

            <div class="section-heading">
                <h3>
                      <i class="bi bi-bar-chart-fill"></i>
                    Movimientos por empresa
                </h3>
                <small>Distribución de transferencias</small>
            </div>

            <div class="chart-content">
                <canvas id="graficaEmpresas"></canvas>
            </div>

        </div>

    </div>

    <!-- TABLAS -->
    <div class="historial-tables">

        <!-- TABLA ESTADOS -->
        <div class="table-card">

            <div class="section-heading">
                <h3>
                  <i class="bi bi-arrow-left-right"></i>
                    Cambios de estado
                </h3>
                <small>Altas, bajas y reingresos</small>
            </div>

            <div class="table-toolbar">

                <input type="text"
                       id="buscarEstado"
                       placeholder="Buscar empleado...">

                <select id="filtroEstado">
                    <option value="">Todos los movimientos</option>
                    <option value="ALTA">Altas</option>
                    <option value="BAJA">Bajas</option>
                    <option value="REINGRESO">Reingresos</option>
                </select>

                <a href="javascript:void(0)"
                   id="exportarEstado"
                   class="easyui-linkbutton"
                   iconCls="icon-save">
                    Exportar
                </a>

            </div>

            <table id="dgEstado" style="width:100%;height:390px"></table>

        </div>

        <!-- TABLA EMPRESAS -->
        <div class="table-card">

            <div class="section-heading">
                <h3>
                   <i class="bi bi-buildings-fill"></i>
                    Cambios de empresa
                </h3>
                <small>Historial de transferencias</small>
            </div>

            <div class="table-toolbar">

                <input type="text"
                       id="buscarEmpresa"
                       placeholder="Buscar empleado...">

                <a href="javascript:void(0)"
                   id="exportarEmpresa"
                   class="easyui-linkbutton"
                   iconCls="icon-save">
                    Exportar
                </a>

            </div>

            <table id="dgEmpresa" style="width:100%;height:390px"></table>

        </div>

    </div>

    <div class="historial-footer">
        RECAM LASER | Sistema de Recursos Humanos |
        Historial de movimientos de personal
    </div>

</div>

<script>
(function () {

    var graficaEstados = null;
    var graficaEmpresas = null;

    var registrosEstado = [];
    var registrosEmpresa = [];

    var hoy = new Date();
    var inicioAnio = new Date(hoy.getFullYear(), 0, 1);

    var consultaEnCurso = false;

    // ==========================================
    // FECHAS
    // ==========================================

    function formatDate(date) {

        var d = date.getDate();
        var m = date.getMonth() + 1;
        var y = date.getFullYear();

        return y + '-' +
            (m < 10 ? '0' + m : m) + '-' +
            (d < 10 ? '0' + d : d);
    }

    function normalizarTexto(valor) {
        return String(valor == null ? '' : valor)
            .trim()
            .toUpperCase();
    }

    // ==========================================
    // EXTRAER REGISTROS
    // ==========================================

    function obtenerRegistros(bloque) {

        if (Array.isArray(bloque)) {
            return bloque;
        }

        if (bloque && Array.isArray(bloque.registros)) {
            return bloque.registros;
        }

        if (bloque && Array.isArray(bloque.rows)) {
            return bloque.rows;
        }

        if (bloque && bloque.registros &&
            Array.isArray(bloque.registros.rows)) {
            return bloque.registros.rows;
        }

        return [];
    }

    // ==========================================
    // COLORES
    // ==========================================

    function colorearEstado(value) {

        value = normalizarTexto(value);

        if (value === 'ALTA') {
            return 'background-color:#28a745;color:white;font-weight:bold;text-align:center;';
        }

        if (value === 'BAJA') {
            return 'background-color:#dc3545;color:white;font-weight:bold;text-align:center;';
        }

        if (value === 'REINGRESO') {
            return 'background-color:#9527F5;color:white;font-weight:bold;text-align:center;';
        }

        return '';
    }

    function colorearEmpresa(value) {

        value = normalizarTexto(value);

        if (value === 'GPI') {
            return 'background-color:#577bea;color:white;font-weight:bold;text-align:center;';
        }

        if (value === 'RECAM') {
            return 'background-color:#f5b041;color:white;font-weight:bold;text-align:center;';
        }

        if (value === 'RECAM - GPI') {
            return 'background-color:#cc25e3;color:white;font-weight:bold;text-align:center;';
        }

        return '';
    }

    // ==========================================
    // INICIALIZAR TABLAS
    // ==========================================

    function inicializarTablas() {

        $('#dgEstado').datagrid({

            width: '100%',
            height: 390,

            rownumbers: true,
            fitColumns: true,
            singleSelect: true,

            pagination: true,
            pageSize: 10,
            pageList: [10, 20, 30, 50],

            emptyMsg: 'No se encontraron movimientos.',

            columns: [[

                {
                    field: 'change_id',
                    title: 'ID',
                    width: 50,
                    hidden: true
                },
                {
                    field: 'employee_number_id',
                    title: 'NUM EMP',
                    width: 75,
                    align: 'center'
                },
                {
                    field: 'name',
                    title: 'Nombre',
                    width: 190
                },
                {
                    field: 'change_type',
                    title: 'Tipo cambio',
                    width: 100,
                    align: 'center',
                    styler: colorearEstado
                },
                {
                    field: 'change_date',
                    title: 'Fecha',
                    width: 100,
                    align: 'center'
                },
                {
                    field: 'name_cambio',
                    title: 'Hecho por',
                    width: 140
                }

            ]]
        });

        $('#dgEmpresa').datagrid({

            width: '100%',
            height: 390,

            rownumbers: true,
            fitColumns: true,
            singleSelect: true,

            pagination: true,
            pageSize: 10,
            pageList: [10, 20, 30, 50],

            emptyMsg: 'No se encontraron transferencias.',

            columns: [[

                {
                    field: 'id',
                    title: 'ID',
                    width: 50,
                    hidden: true
                },
                {
                    field: 'employee_number_id',
                    title: 'NUM EMP',
                    width: 75,
                    align: 'center'
                },
                {
                    field: 'name',
                    title: 'Nombre',
                    width: 180
                },
                {
                    field: 'previous_company',
                    title: 'Anterior',
                    width: 100,
                    align: 'center',
                    styler: colorearEmpresa
                },
                {
                    field: 'new_company',
                    title: 'Nueva',
                    width: 100,
                    align: 'center',
                    styler: colorearEmpresa
                },
                {
                    field: 'change_date',
                    title: 'Fecha',
                    width: 100,
                    align: 'center'
                },
                {
                    field: 'name_cambio',
                    title: 'Hecho por',
                    width: 120
                }

            ]]
        });
    }

    // ==========================================
    // FILTRAR TABLAS
    // ==========================================

    function buscarEnRegistro(registro, texto, campos) {

        texto = normalizarTexto(texto);

        if (!texto) {
            return true;
        }

        return campos.some(function (campo) {

            return normalizarTexto(registro[campo])
                .indexOf(texto) !== -1;

        });
    }

    function aplicarFiltrosEstado() {

        var texto = $('#buscarEstado').val();
        var tipo = normalizarTexto($('#filtroEstado').val());

        var filtrados = registrosEstado.filter(function (registro) {

            var coincideTexto = buscarEnRegistro(
                registro,
                texto,
                [
                    'employee_number_id',
                    'name',
                    'change_type',
                    'name_cambio',
                    'change_date'
                ]
            );

            var coincideTipo = !tipo ||
                normalizarTexto(registro.change_type) === tipo;

            return coincideTexto && coincideTipo;
        });

        $('#dgEstado').datagrid('loadData', {
            total: filtrados.length,
            rows: filtrados
        });
    }

    function aplicarFiltrosEmpresa() {

        var texto = $('#buscarEmpresa').val();

        var filtrados = registrosEmpresa.filter(function (registro) {

            return buscarEnRegistro(
                registro,
                texto,
                [
                    'employee_number_id',
                    'name',
                    'previous_company',
                    'new_company',
                    'name_cambio',
                    'change_date'
                ]
            );
        });

        $('#dgEmpresa').datagrid('loadData', {
            total: filtrados.length,
            rows: filtrados
        });
    }

    // ==========================================
    // INDICADORES
    // ==========================================

    function actualizarIndicadores(estado, empresa, indicadores) {

        indicadores = indicadores || {};

        var altas = estado.filter(function (r) {
            return normalizarTexto(r.change_type) === 'ALTA';
        }).length;

        var bajas = estado.filter(function (r) {
            return normalizarTexto(r.change_type) === 'BAJA';
        }).length;

        var reingresos = estado.filter(function (r) {
            return normalizarTexto(r.change_type) === 'REINGRESO';
        }).length;

        var total = indicadores.total_movimientos !== undefined
            ? indicadores.total_movimientos
            : estado.length + empresa.length;

        $('#kpiTotal').text(total);

        $('#kpiAltas').text(
            indicadores.altas !== undefined
                ? indicadores.altas
                : altas
        );

        $('#kpiBajas').text(
            indicadores.bajas !== undefined
                ? indicadores.bajas
                : bajas
        );

        $('#kpiReingresos').text(
            indicadores.reingresos !== undefined
                ? indicadores.reingresos
                : reingresos
        );

        $('#kpiEmpresas').text(
            indicadores.cambios_empresa !== undefined
                ? indicadores.cambios_empresa
                : empresa.length
        );

        $('#totalResumen').text(total);
    }

    // ==========================================
    // GRÁFICAS
    // ==========================================

    function actualizarGraficas(estado, empresa, resumenEmpresas) {

        if (typeof Chart === 'undefined') {
            console.error('Chart.js no está cargado.');
            return;
        }

        var altas = estado.filter(function (r) {
            return normalizarTexto(r.change_type) === 'ALTA';
        }).length;

        var bajas = estado.filter(function (r) {
            return normalizarTexto(r.change_type) === 'BAJA';
        }).length;

        var reingresos = estado.filter(function (r) {
            return normalizarTexto(r.change_type) === 'REINGRESO';
        }).length;

        // GRÁFICA DE ESTADOS

        if (graficaEstados) {
            graficaEstados.destroy();
        }

        graficaEstados = new Chart(
            document.getElementById('graficaEstados'),
            {
                type: 'doughnut',

                data: {
                    labels: ['Altas', 'Bajas', 'Reingresos'],

                    datasets: [{
                        data: [altas, bajas, reingresos],

                        backgroundColor: [
                            '#28a66a',
                            '#e05252',
                            '#9563d8'
                        ],

                        borderWidth: 3,
                        borderColor: '#ffffff',
                        hoverOffset: 7
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    cutout: '65%',

                    plugins: {
                        legend: {
                            position: 'bottom',

                            labels: {
                                usePointStyle: true,
                                padding: 18
                            }
                        }
                    }
                }
            }
        );

        // GRÁFICA DE EMPRESAS

        var nombres = [];
        var cantidades = [];

        if (Array.isArray(resumenEmpresas) &&
            resumenEmpresas.length > 0) {

            resumenEmpresas.forEach(function (item) {
                nombres.push(item.empresa);
                cantidades.push(Number(item.total) || 0);
            });

        } else {

            var conteo = {};

            empresa.forEach(function (registro) {

                var nombre = normalizarTexto(registro.new_company);

                if (!nombre) {
                    nombre = 'SIN ESPECIFICAR';
                }

                conteo[nombre] = (conteo[nombre] || 0) + 1;
            });

            nombres = Object.keys(conteo);
            cantidades = Object.values(conteo);
        }

        var colores = {
            'GPI': '#577bea',
            'RECAM': '#f5b041',
            'RECAM - GPI': '#cc25e3'
        };

        var coloresGrafica = nombres.map(function (nombre) {
            return colores[normalizarTexto(nombre)] || '#78909c';
        });

        if (graficaEmpresas) {
            graficaEmpresas.destroy();
        }

        graficaEmpresas = new Chart(
            document.getElementById('graficaEmpresas'),
            {
                type: 'bar',

                data: {
                    labels: nombres,

                    datasets: [{
                        label: 'Movimientos',
                        data: cantidades,
                        backgroundColor: coloresGrafica,
                        borderRadius: 7,
                        maxBarThickness: 65
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            display: false
                        }
                    },

                    scales: {
                        y: {
                            beginAtZero: true,

                            ticks: {
                                precision: 0
                            }
                        },

                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            }
        );
    }

    // ==========================================
    // EXPORTAR CSV
    // ==========================================

    function escaparCSV(valor) {

        valor = String(valor == null ? '' : valor);

        return '"' + valor.replace(/"/g, '""') + '"';
    }

    function exportarCSV(datos, columnas, nombreArchivo) {

        if (!datos.length) {

            $.messager.alert(
                'Información',
                'No hay registros para exportar.',
                'info'
            );

            return;
        }

        var lineas = [];

        lineas.push(
            columnas.map(function (columna) {
                return escaparCSV(columna.titulo);
            }).join(',')
        );

        datos.forEach(function (registro) {

            var fila = columnas.map(function (columna) {
                return escaparCSV(registro[columna.campo]);
            });

            lineas.push(fila.join(','));
        });

        // BOM para que Excel reconozca correctamente UTF-8
        var contenido = '\uFEFF' + lineas.join('\r\n');

        var blob = new Blob(
            [contenido],
            {
                type: 'text/csv;charset=utf-8;'
            }
        );

        var url = URL.createObjectURL(blob);

        var enlace = document.createElement('a');

        enlace.href = url;
        enlace.download = nombreArchivo;

        document.body.appendChild(enlace);
        enlace.click();
        document.body.removeChild(enlace);

        URL.revokeObjectURL(url);
    }

    // ==========================================
    // CONSULTAR INFORMACIÓN
    // ==========================================

    function cargarDatos() {

        if (consultaEnCurso) {
            return;
        }

        var fechaInicio = $('#fechaInicio').datebox('getValue');
        var fechaFin = $('#fechaFin').datebox('getValue');

        if (!fechaInicio || !fechaFin) {

            $.messager.alert(
                'Validación',
                'Selecciona ambas fechas.',
                'warning'
            );

            return;
        }

        if (fechaInicio > fechaFin) {

            $.messager.alert(
                'Validación',
                'La fecha inicial no puede ser mayor que la fecha final.',
                'warning'
            );

            return;
        }

        consultaEnCurso = true;

        $('#btnFiltrar').linkbutton('disable');
        $('#historialLoading').show();

        $.ajax({

            url: 'index.php?c=cambios&m=consultarCambios',

            type: 'POST',

            dataType: 'json',

            data: {
                fecha_inicio: fechaInicio,
                fecha_fin: fechaFin
            },

            success: function (respuesta) {

                console.log('Respuesta completa:', respuesta);

                if (!respuesta || respuesta.error) {

                    $.messager.alert(
                        'Error',
                        respuesta ? respuesta.msg : 'Respuesta vacía del servidor.',
                        'error'
                    );

                    return;
                }

                // Recuperar los arreglos del controlador

                registrosEstado = obtenerRegistros(respuesta.estado);
                registrosEmpresa = obtenerRegistros(respuesta.empresa);

                console.log('Estados:', registrosEstado);
                console.log('Empresas:', registrosEmpresa);

                // Limpiar filtros de búsqueda

                $('#buscarEstado').val('');
                $('#buscarEmpresa').val('');
                $('#filtroEstado').val('');

                // Cargar tablas

                aplicarFiltrosEstado();
                aplicarFiltrosEmpresa();

                // Indicadores

                actualizarIndicadores(
                    registrosEstado,
                    registrosEmpresa,
                    respuesta.indicadores
                );

                // Gráficas

                actualizarGraficas(
                    registrosEstado,
                    registrosEmpresa,
                    respuesta.empresas
                );

                // Resumen de consulta

                $('#fechaConsulta').text(
                    'Periodo: ' + fechaInicio + ' al ' + fechaFin
                );

                if (!registrosEstado.length &&
                    !registrosEmpresa.length) {

                    $.messager.show({
                        title: 'Consulta',
                        msg: 'No se encontraron movimientos en el periodo seleccionado.',
                        timeout: 3500,
                        showType: 'slide'
                    });
                }

            },

            error: function (xhr, status, error) {

                console.error('Error AJAX:', error);
                console.error(xhr.responseText);

                $.messager.alert(
                    'Error',
                    'No fue posible consultar los movimientos. Revisa la consola del navegador.',
                    'error'
                );
            },

            complete: function () {

                consultaEnCurso = false;

                $('#btnFiltrar').linkbutton('enable');
                $('#historialLoading').hide();
            }
        });
    }

    // ==========================================
    // EVENTOS
    // ==========================================

    $(document).ready(function () {

        // Configurar fechas

        $('#fechaInicio, #fechaFin').datebox({

            formatter: formatDate,

            parser: function (s) {

                var partes = s.split('-');

                return new Date(
                    parseInt(partes[0], 10),
                    parseInt(partes[1], 10) - 1,
                    parseInt(partes[2], 10)
                );
            }
        });

        $('#fechaInicio').datebox(
            'setValue',
            formatDate(inicioAnio)
        );

        $('#fechaFin').datebox(
            'setValue',
            formatDate(hoy)
        );

        // Inicializar tablas antes de cargar datos

        inicializarTablas();

        // Consultar

        cargarDatos();

        $('#btnFiltrar').on('click', function () {
            cargarDatos();
        });

        // Restablecer fechas

        $('#btnLimpiar').on('click', function () {

            $('#fechaInicio').datebox(
                'setValue',
                formatDate(inicioAnio)
            );

            $('#fechaFin').datebox(
                'setValue',
                formatDate(hoy)
            );

            cargarDatos();
        });

        // Búsqueda en tabla de estados

        var temporizadorEstado;

        $('#buscarEstado').on('input', function () {

            clearTimeout(temporizadorEstado);

            temporizadorEstado = setTimeout(function () {
                aplicarFiltrosEstado();
            }, 250);
        });

        // Filtro por tipo de movimiento

        $('#filtroEstado').on('change', function () {
            aplicarFiltrosEstado();
        });

        // Búsqueda en tabla de empresas

        var temporizadorEmpresa;

        $('#buscarEmpresa').on('input', function () {

            clearTimeout(temporizadorEmpresa);

            temporizadorEmpresa = setTimeout(function () {
                aplicarFiltrosEmpresa();
            }, 250);
        });

        // Exportar estados

        $('#exportarEstado').on('click', function () {

            exportarCSV(
                registrosEstado,
                [
                    {
                        campo: 'employee_number_id',
                        titulo: 'Numero empleado'
                    },
                    {
                        campo: 'name',
                        titulo: 'Nombre'
                    },
                    {
                        campo: 'change_type',
                        titulo: 'Tipo de movimiento'
                    },
                    {
                        campo: 'change_date',
                        titulo: 'Fecha'
                    },
                    {
                        campo: 'name_cambio',
                        titulo: 'Realizado por'
                    }
                ],
                'historial_cambios_estado.csv'
            );
        });

        // Exportar empresas

        $('#exportarEmpresa').on('click', function () {

            exportarCSV(
                registrosEmpresa,
                [
                    {
                        campo: 'employee_number_id',
                        titulo: 'Numero empleado'
                    },
                    {
                        campo: 'name',
                        titulo: 'Nombre'
                    },
                    {
                        campo: 'previous_company',
                        titulo: 'Empresa anterior'
                    },
                    {
                        campo: 'new_company',
                        titulo: 'Empresa nueva'
                    },
                    {
                        campo: 'change_date',
                        titulo: 'Fecha'
                    },
                    {
                        campo: 'name_cambio',
                        titulo: 'Realizado por'
                    }
                ],
                'historial_cambios_empresa.csv'
            );
        });

    });

})();
</script>
