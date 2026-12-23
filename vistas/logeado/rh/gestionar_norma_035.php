<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>

<style>
    .card {
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        margin-bottom: 1rem;
        border: none;
    }

    .card-header {
        border-radius: 10px 10px 0 0 !important;
        font-weight: 600;
    }

    .badge {
        border-radius: 20px;
        padding: 0.35em 0.65em;
        font-weight: 500;
    }

    .progress {
        border-radius: 10px;
    }

    .chart-container {
        position: relative;
        height: 280px;
        margin-bottom: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .chart-container canvas {
        max-width: 100%;
        max-height: 100%;
        width: auto !important;
        height: auto !important;
    }

    .pregunta-card {
        cursor: pointer;
        transition: all 0.2s;
    }

    .pregunta-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .respuesta-1 {
        background-color: #dc3545;
        color: white;
    }

    .respuesta-2 {
        background-color: #fd7e14;
        color: white;
    }

    .respuesta-3 {
        background-color: #ffc107;
        color: #333;
    }

    .respuesta-4 {
        background-color: #8bc34a;
        color: white;
    }

    .respuesta-5 {
        background-color: #28a745;
        color: white;
    }

    .accordion-button:not(.collapsed) {
        background-color: #e7f1ff;
    }

    .dominio-card {
        border-left: 4px solid;
        transition: transform 0.2s;
    }

    .dominio-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .nivel-Nulo {
        background-color: #28a745;
        color: white;
    }

    .nivel-Bajo {
        background-color: #8bc34a;
        color: white;
    }

    .nivel-Medio {
        background-color: #ffc107;
        color: #333;
    }

    .nivel-Alto {
        background-color: #fd7e14;
        color: white;
    }

    .nivel-MuyAlto {
        background-color: #dc3545;
        color: white;
    }

    .eventos-table {
        font-size: 0.9rem;
    }

    .eventos-table td {
        vertical-align: middle;
    }

    .full-width-card {
        width: 100%;
        margin-left: 0;
        margin-right: 0;
    }

    .pregunta-selector {
        max-width: 300px;
        margin: 0 auto;
    }

    .stat-card {
        transition: transform 0.2s;
        cursor: pointer;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .nivel-tag {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .small-chart-container {
        height: 250px;
        margin-bottom: 15px;
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .small-chart-container canvas {
        max-width: 100%;
        max-height: 100%;
        width: auto !important;
        height: auto !important;
    }

    .dominio-card-custom {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 15px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        height: 100%;
        position: relative;
    }

    .categoria-card {
        background: white;
        border-radius: 12px;
        padding: 10px;
        margin-bottom: 20px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        height: 100%;
        position: relative;
    }

    .nivel-indicador {
        display: inline-block;
        width: 12px;
        height: 12px;
        border-radius: 2px;
        margin-right: 5px;
    }

    .grafica-card {
        transition: transform 0.2s;
        cursor: pointer;
        height: 100%;
        position: relative;
    }

    .grafica-card .card-body {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 15px;
    }

    .grafica-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }

    .titulo-grafica {
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 10px;
        text-align: center;
    }

    /* Estilo para leyendas compactas */
    .legend-compact {
        font-size: 0.7rem;
        max-height: 60px;
        overflow-y: auto;
        line-height: 1.3;
    }

    .legend-compact span {
        display: inline-block;
        margin-right: 8px;
        margin-bottom: 3px;
    }

    /* Estilos para botones de descarga */
    .btn-descarga-individual {
        position: absolute;
        top: 5px;
        right: 5px;
        opacity: 0.7;
        z-index: 10;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .btn-descarga-individual:hover {
        opacity: 1;
        transform: scale(1.1);
    }

    .grafica-card:hover .btn-descarga-individual,
    .categoria-card:hover .btn-descarga-individual,
    .dominio-card-custom:hover .btn-descarga-individual {
        opacity: 1;
    }

    canvas {
        cursor: pointer;
    }
</style>

<body>
    <div class="container-fluid p-4">

        <div id="dashboardGeneral" class="row mt-2"></div>
        <!-- Botones para descargar gráficas -->
        <div class="row mt-3 mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <button id="btnDescargarTodas" class="btn btn-success me-2">
                            <i class="fas fa-download me-2"></i>Descargar TODAS las gráficas (ZIP)
                        </button>
                        <button id="btnDescargarGraficasEmpleados" class="btn btn-info me-2">
                            <i class="fas fa-chart-pie me-2"></i>Descargar Gráficas de Empleados
                        </button>
                        <button id="btnDescargarDashboard" class="btn btn-primary me-2">
                            <i class="fas fa-chart-line me-2"></i>Descargar Dashboard NOM-035
                        </button>
                        <span class="text-muted ms-3">
                            <i class="fas fa-info-circle"></i> Haz clic en cualquier gráfica para descargarla individualmente
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección de Gráficas Circulares de Empleados -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Estadísticas de Empleados - Gráficas Circulares</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Gráfica 1: Género -->
                            <div class="col-md-6 col-lg-3 mb-4">
                                <div class="card grafica-card h-100">
                                    <div class="card-header bg-light text-center">
                                        <strong><i class="fas fa-venus-mars me-2"></i>Género</strong>
                                    </div>
                                    <div class="card-body">
                                        <div class="chart-container" style="height: 220px;">
                                            <canvas id="chartGenero"></canvas>
                                        </div>
                                        <div class="text-center mt-2 legend-compact" id="legendGenero"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Gráfica 2: Estado Civil -->
                            <div class="col-md-6 col-lg-3 mb-4">
                                <div class="card grafica-card h-100">
                                    <div class="card-header bg-light text-center">
                                        <strong><i class="fas fa-heart me-2"></i>Estado Civil</strong>
                                    </div>
                                    <div class="card-body">
                                        <div class="chart-container" style="height: 220px;">
                                            <canvas id="chartEstadoCivil"></canvas>
                                        </div>
                                        <div class="text-center mt-2 legend-compact" id="legendEstadoCivil"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Gráfica 3: Antigüedad -->
                            <div class="col-md-6 col-lg-3 mb-4">
                                <div class="card grafica-card h-100">
                                    <div class="card-header bg-light text-center">
                                        <strong><i class="fas fa-calendar-alt me-2"></i>Antigüedad</strong>
                                    </div>
                                    <div class="card-body">
                                        <div class="chart-container" style="height: 220px;">
                                            <canvas id="chartAntiguedad"></canvas>
                                        </div>
                                        <div class="text-center mt-2 legend-compact" id="legendAntiguedad"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Gráfica 4: Edad -->
                            <div class="col-md-6 col-lg-3 mb-4">
                                <div class="card grafica-card h-100">
                                    <div class="card-header bg-light text-center">
                                        <strong><i class="fas fa-birthday-cake me-2"></i>Edad</strong>
                                    </div>
                                    <div class="card-body">
                                        <div class="chart-container" style="height: 220px;">
                                            <canvas id="chartEdad"></canvas>
                                        </div>
                                        <div class="text-center mt-2 legend-compact" id="legendEdad"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <!-- Gráfica 5: Tipo de Contratación -->
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card grafica-card h-100">
                                    <div class="card-header bg-light text-center">
                                        <strong><i class="fas fa-file-signature me-2"></i>Tipo de Contratación</strong>
                                    </div>
                                    <div class="card-body">
                                        <div class="chart-container" style="height: 220px;">
                                            <canvas id="chartContratacion"></canvas>
                                        </div>
                                        <div class="text-center mt-2 legend-compact" id="legendContratacion"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Gráfica 6: Departamento -->
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card grafica-card h-100">
                                    <div class="card-header bg-light text-center">
                                        <strong><i class="fas fa-building me-2"></i>Departamento</strong>
                                    </div>
                                    <div class="card-body">
                                        <div class="chart-container" style="height: 220px;">
                                            <canvas id="chartDepartamento"></canvas>
                                        </div>
                                        <div class="text-center mt-2 legend-compact" id="legendDepartamento"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Gráfica 7: Puesto -->
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card grafica-card h-100">
                                    <div class="card-header bg-light text-center">
                                        <strong><i class="fas fa-briefcase me-2"></i>Puesto</strong>
                                    </div>
                                    <div class="card-body">
                                        <div class="chart-container" style="height: 220px;">
                                            <canvas id="chartPuesto"></canvas>
                                        </div>
                                        <div class="text-center mt-2 legend-compact" id="legendPuesto"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <!-- Gráfica 8: Tipo de Personal -->
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card grafica-card h-100">
                                    <div class="card-header bg-light text-center">
                                        <strong><i class="fas fa-users me-2"></i>Tipo Personal</strong>
                                    </div>
                                    <div class="card-body">
                                        <div class="chart-container" style="height: 220px;">
                                            <canvas id="chartTipoPersonal"></canvas>
                                        </div>
                                        <div class="text-center mt-2 legend-compact" id="legendTipoPersonal"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Gráfica 9: Tipo de Jornada -->
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card grafica-card h-100">
                                    <div class="card-header bg-light text-center">
                                        <strong><i class="fas fa-clock me-2"></i>Tipo de Jornada</strong>
                                    </div>
                                    <div class="card-body">
                                        <div class="chart-container" style="height: 220px;">
                                            <canvas id="chartJornada"></canvas>
                                        </div>
                                        <div class="text-center mt-2 legend-compact" id="legendJornada"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráfica de Encuesta 1 -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>¿Ha presenciado o sufrido alguna vez, acontecimiento traumático?</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-5">
                                <div class="chart-container" style="height: 350px;">
                                    <canvas id="chartEncuesta1"></canvas>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div id="resumenPregunta" class="mt-3">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="card bg-danger text-white stat-card">
                                                <div class="card-body text-center">
                                                    <h6>Respuestas SÍ</h6>
                                                    <h2 id="totalSI">0</h2>
                                                    <small id="porcentajeSI">0%</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="card bg-success text-white stat-card">
                                                <div class="card-body text-center">
                                                    <h6>Respuestas NO</h6>
                                                    <h2 id="totalNO">0</h2>
                                                    <small id="porcentajeNO">0%</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="alert alert-info mt-3 text-center" id="infoAdicional">
                                        <i class="fas fa-info-circle me-1"></i> ¿Ha presenciado o sufrido alguna vez, acontecimiento traumático? - Identificación de factores de riesgo psicosocial
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de evaluación NOM-035 -->
        <div class="row mt-2 mb-2">
            <div class="col-12">
                <button id="btnExportarExcel" class="btn btn-success">
                    <i class="fas fa-file-excel me-2"></i>Exportar a Excel
                </button>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-table me-2"></i>Evaluación NOM-035 por Empleado</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                            <table class="table table-bordered table-hover table-sm mb-0" id="tablaEvaluacionNOM035" style="font-size: 0.8rem;">
                                <thead class="table-dark sticky-top">
                                    <tr>
                                        <th rowspan="2" style="vertical-align: middle; background-color: #2c3e50; color: white;">NOMBRE</th>
                                        <th colspan="5" style="text-align: center; background-color: #34495e; color: white;">CATEGORÍAS</th>
                                        <th colspan="10" style="text-align: center; background-color: #34495e; color: white;">DOMINIOS</th>
                                    </tr>
                                    <tr>
                                        <th style="background-color: #2980b9;">Ambiente de trabajo</th>
                                        <th style="background-color: #2980b9;">Factores propios de la actividad</th>
                                        <th style="background-color: #2980b9;">Organización del tiempo de trabajo</th>
                                        <th style="background-color: #2980b9;">Liderazgo y relaciones en el trabajo</th>
                                        <th style="background-color: #2980b9;">Entorno organizacional</th>
                                        <th style="background-color: #27ae60;">Condiciones en el ambiente de trabajo</th>
                                        <th style="background-color: #27ae60;">Carga de trabajo</th>
                                        <th style="background-color: #27ae60;">Falta de control sobre el trabajo</th>
                                        <th style="background-color: #27ae60;">Jornada de trabajo</th>
                                        <th style="background-color: #27ae60;">Interferencia en la relación trabajo-familia</th>
                                        <th style="background-color: #27ae60;">Liderazgo</th>
                                        <th style="background-color: #27ae60;">Relaciones en el trabajo</th>
                                        <th style="background-color: #27ae60;">Violencia</th>
                                        <th style="background-color: #27ae60;">Reconocimiento del desempeño</th>
                                        <th style="background-color: #27ae60;">Insuficiente sentido de pertenencia e inestabilidad</th>
                                    </tr>
                                </thead>
                                <tbody id="tablaEvaluacionBody">
                                    <tr>
                                        <td colspan="15" class="text-center text-muted">
                                            <i class="fas fa-spinner fa-spin me-2"></i>Cargando datos...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-light">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Niveles:
                            <span class="badge nivel-Nulo" style="background-color:#28a745;">N</span> = Nulo,
                            <span class="badge nivel-Bajo" style="background-color:#8bc34a;">B</span> = Bajo,
                            <span class="badge nivel-Medio" style="background-color:#ffc107; color:#333;">M</span> = Medio,
                            <span class="badge nivel-Alto" style="background-color:#fd7e14;">A</span> = Alto,
                            <span class="badge nivel-MuyAlto" style="background-color:#dc3545;">MA</span> = Muy Alto
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de Empleados -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-users me-2"></i> Empleados Evaluados
                    </div>
                    <div class="card-body p-0">
                        <table id="userTable" class="easyui-datagrid" style="width:100%;height:400px" data-options="singleSelect:true, fitColumns:true">
                            <thead>
                                <tr>
                                    <th data-options="field:'employee_number_id',width:80" align="center">Núm. Emp</th>
                                    <th data-options="field:'name',width:280">Nombre</th>
                                    <th data-options="field:'estado',width:90" align="center">Estado</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detalles del Empleado -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <i class="fas fa-id-badge me-2"></i> Detalles del Empleado
                    </div>
                    <div class="card-body">
                        <form id="editForm" hidden>
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold"># Empleado:</label>
                                    <input type="text" class="form-control" id="editID" readonly disabled>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-bold">Nombre:</label>
                                    <input type="text" class="form-control" id="editName" disabled>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Fecha Ingreso:</label>
                                    <input type="text" class="form-control" id="editHireDate" readonly disabled>
                                </div>
                                <div class="col-md-4" id="divEstado" style="display:none;">
                                    <label class="form-label fw-bold">Estado:</label>
                                    <input type="text" class="form-control bg-warning" id="emp_change" disabled>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Género:</label>
                                    <select id="editGenre" class="form-control" disabled>
                                        <option value=""></option>
                                        <option value="0">Femenino</option>
                                        <option value="1">Masculino</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Puesto:</label>
                                    <select id="editRole" class="form-control" disabled></select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Departamento:</label>
                                    <input type="text" class="form-control" id="editDepartment" disabled>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Supervisor:</label>
                                    <input type="text" class="form-control" id="editSupervisor" disabled>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div id="resultadosConsultas" class="row" style="display: none;">
                    <div class="col-12">
                        <div id="loadingConsultas" class="text-center py-5">
                            <div class="spinner-border text-primary" role="status"></div>
                            <p class="mt-2">Cargando evaluación NOM-035...</p>
                        </div>
                        <div id="resultadoEncuesta1"></div>
                        <div id="resultadoEncuesta2" class="full-width-card"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Variable para almacenar el período seleccionado
        let periodoSeleccionado = 1;

        // Plugin para mostrar porcentaje en las barras
        const percentageLabelPlugin = {
            id: 'percentageLabel',
            afterDatasetsDraw(chart, args, options) {
                const {
                    ctx,
                    data
                } = chart;
                ctx.save();
                ctx.font = 'bold 14px Arial';
                ctx.textAlign = 'center';

                if (chart.config.type === 'bar') {
                    ctx.font = 'bold 13px Arial';
                    chart.data.datasets.forEach((dataset, datasetIndex) => {
                        const meta = chart.getDatasetMeta(datasetIndex);
                        if (!meta.hidden) {
                            meta.data.forEach((element, index) => {
                                const value = dataset.data[index];
                                if (value > 0) {
                                    const barHeight = element.y - element.getProps(['y'], true).y;
                                    if (barHeight < 25) {
                                        ctx.fillStyle = '#333';
                                        ctx.fillText(value, element.x, element.y - 8);
                                    } else {
                                        ctx.fillStyle = '#fff';
                                        ctx.fillText(value, element.x, element.y - (barHeight / 2));
                                    }
                                }
                            });
                        }
                    });
                } else if (chart.config.type === 'doughnut') {
                    chart.data.datasets.forEach((dataset, datasetIndex) => {
                        const meta = chart.getDatasetMeta(datasetIndex);
                        if (!meta.hidden) {
                            const total = dataset.data.reduce((a, b) => a + b, 0);
                            meta.data.forEach((element, index) => {
                                const value = dataset.data[index];
                                if (total > 0 && value > 0) {
                                    const percentage = ((value / total) * 100).toFixed(1);
                                    const angle = (element.startAngle + element.endAngle) / 2;
                                    const radius = (element.outerRadius + element.innerRadius) / 2;
                                    const x = element.x + Math.cos(angle) * radius;
                                    const y = element.y + Math.sin(angle) * radius;

                                    ctx.fillStyle = 'rgba(0,0,0,0.7)';
                                    ctx.fillText(`${percentage}%`, x - 1, y - 1);
                                    ctx.fillStyle = '#fff';
                                    ctx.fillText(`${percentage}%`, x, y);
                                }
                            });
                        }
                    });
                }
                ctx.restore();
            }
        };

        Chart.register(percentageLabelPlugin);

        const GRUPO_A = new Set([1, 4, 23, 24, 25, 26, 27, 28, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 55, 56, 57]);

        function obtenerPuntajeNOM035(itemNumero, valorRespuesta) {
            return GRUPO_A.has(itemNumero) ? parseInt(valorRespuesta) - 1 : 5 - parseInt(valorRespuesta);
        }

        const TEXTO_RESPUESTA = {
            1: {
                texto: 'Siempre',
                clase: 'respuesta-1'
            },
            2: {
                texto: 'Casi siempre',
                clase: 'respuesta-2'
            },
            3: {
                texto: 'Algunas veces',
                clase: 'respuesta-3'
            },
            4: {
                texto: 'Casi nunca',
                clase: 'respuesta-4'
            },
            5: {
                texto: 'Nunca',
                clase: 'respuesta-5'
            }
        };

        const DOMINIOS_CONFIG = {
            'Condiciones en el ambiente de trabajo': {
                items: [1, 2, 3, 4, 5],
                rangos: {
                    Nulo: [0, 4],
                    Bajo: [5, 8],
                    Medio: [9, 10],
                    Alto: [11, 13],
                    MuyAlto: [14, 100]
                }
            },
            'Carga de trabajo': {
                items: [6, 7, 8, 9, 10, 11, 12, 65, 66, 67, 68, 13, 14, 15, 16],
                rangos: {
                    Nulo: [0, 14],
                    Bajo: [15, 20],
                    Medio: [21, 26],
                    Alto: [27, 36],
                    MuyAlto: [37, 100]
                }
            },
            'Falta de control sobre el trabajo': {
                items: [23, 24, 25, 26, 27, 28, 29, 30, 35, 36],
                rangos: {
                    Nulo: [0, 10],
                    Bajo: [11, 15],
                    Medio: [16, 20],
                    Alto: [21, 24],
                    MuyAlto: [25, 100]
                }
            },
            'Jornada de trabajo': {
                items: [17, 18],
                rangos: {
                    Nulo: [0, 0],
                    Bajo: [1, 1],
                    Medio: [2, 3],
                    Alto: [4, 5],
                    MuyAlto: [6, 100]
                }
            },
            'Interferencia en la relación trabajo-familia': {
                items: [19, 20, 21, 22],
                rangos: {
                    Nulo: [0, 3],
                    Bajo: [4, 5],
                    Medio: [6, 7],
                    Alto: [8, 9],
                    MuyAlto: [10, 100]
                }
            },
            'Liderazgo': {
                items: [31, 32, 33, 34, 37, 38, 39, 40, 41],
                rangos: {
                    Nulo: [0, 8],
                    Bajo: [9, 11],
                    Medio: [12, 15],
                    Alto: [16, 19],
                    MuyAlto: [20, 100]
                }
            },
            'Relaciones en el trabajo': {
                items: [42, 43, 44, 45, 46, 69, 70, 71, 72],
                rangos: {
                    Nulo: [0, 9],
                    Bajo: [10, 12],
                    Medio: [13, 16],
                    Alto: [17, 20],
                    MuyAlto: [21, 100]
                }
            },
            'Violencia': {
                items: [57, 58, 59, 60, 61, 62, 63, 64],
                rangos: {
                    Nulo: [0, 6],
                    Bajo: [7, 9],
                    Medio: [10, 12],
                    Alto: [13, 15],
                    MuyAlto: [16, 100]
                }
            },
            'Reconocimiento del desempeño': {
                items: [47, 48, 49, 50, 51, 52],
                rangos: {
                    Nulo: [0, 5],
                    Bajo: [6, 9],
                    Medio: [10, 13],
                    Alto: [14, 17],
                    MuyAlto: [18, 100]
                }
            },
            'Insuficiente sentido de pertenencia e inestabilidad': {
                items: [53, 54, 55, 56],
                rangos: {
                    Nulo: [0, 3],
                    Bajo: [4, 5],
                    Medio: [6, 7],
                    Alto: [8, 9],
                    MuyAlto: [10, 100]
                }
            }
        };

        const RANGOS_CATEGORIA = {
            'Ambiente de trabajo': {
                Nulo: [0, 4],
                Bajo: [5, 8],
                Medio: [9, 10],
                Alto: [11, 13],
                MuyAlto: [14, 100]
            },
            'Factores propios de la actividad': {
                Nulo: [0, 14],
                Bajo: [15, 29],
                Medio: [30, 44],
                Alto: [45, 59],
                MuyAlto: [60, 100]
            },
            'Organización del tiempo de trabajo': {
                Nulo: [0, 4],
                Bajo: [5, 6],
                Medio: [7, 9],
                Alto: [10, 12],
                MuyAlto: [13, 100]
            },
            'Liderazgo y relaciones en el trabajo': {
                Nulo: [0, 13],
                Bajo: [14, 28],
                Medio: [29, 41],
                Alto: [42, 57],
                MuyAlto: [58, 100]
            },
            'Entorno organizacional': {
                Nulo: [0, 9],
                Bajo: [10, 13],
                Medio: [14, 17],
                Alto: [18, 22],
                MuyAlto: [23, 100]
            }
        };

        const RANGOS_FINAL = {
            Nulo: [0, 49],
            Bajo: [50, 74],
            Medio: [75, 98],
            Alto: [99, 139],
            MuyAlto: [140, 400]
        };

        function calcularEvaluacionCompleta(respuesta) {
            let puntajeTotal = 0,
                respuestasDetalle = {},
                puntajesDominio = {},
                puntajesCategoria = {};

            for (let d in DOMINIOS_CONFIG) puntajesDominio[d] = 0;
            for (let c in RANGOS_CATEGORIA) puntajesCategoria[c] = 0;

            for (let i = 1; i <= 72; i++) {
                let val = respuesta[`p${i}`];
                if (val !== undefined && val !== '') {
                    let punt = obtenerPuntajeNOM035(i, parseInt(val));
                    respuestasDetalle[i] = {
                        original: val,
                        puntaje: punt,
                        texto: TEXTO_RESPUESTA[parseInt(val)] || {
                            texto: 'No respondido',
                            clase: 'bg-secondary'
                        }
                    };
                    puntajeTotal += punt;

                    for (let [dom, cfg] of Object.entries(DOMINIOS_CONFIG))
                        if (cfg.items.includes(i)) {
                            puntajesDominio[dom] += punt;
                            break;
                        }

                    if (i >= 1 && i <= 5) puntajesCategoria['Ambiente de trabajo'] += punt;
                    else if ([6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 65, 66, 67, 68].includes(i))
                        puntajesCategoria['Factores propios de la actividad'] += punt;
                    else if ([17, 18, 19, 20, 21, 22].includes(i))
                        puntajesCategoria['Organización del tiempo de trabajo'] += punt;
                    else if ([31, 32, 33, 34, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 57, 58, 59, 60, 61, 62, 63, 64, 69, 70, 71, 72].includes(i))
                        puntajesCategoria['Liderazgo y relaciones en el trabajo'] += punt;
                    else if ([47, 48, 49, 50, 51, 52, 53, 54, 55, 56].includes(i))
                        puntajesCategoria['Entorno organizacional'] += punt;
                }
            }

            let nivelesDominio = {},
                nivelesCategoria = {},
                nivelFinal = 'Nulo';

            for (let [dom, punt] of Object.entries(puntajesDominio))
                for (let [nivel, [min, max]] of Object.entries(DOMINIOS_CONFIG[dom].rangos))
                    if (punt >= min && punt <= max) {
                        nivelesDominio[dom] = nivel;
                        break;
                    }

            for (let [cat, punt] of Object.entries(puntajesCategoria))
                for (let [nivel, [min, max]] of Object.entries(RANGOS_CATEGORIA[cat]))
                    if (punt >= min && punt <= max) {
                        nivelesCategoria[cat] = nivel;
                        break;
                    }

            for (let [nivel, [min, max]] of Object.entries(RANGOS_FINAL))
                if (puntajeTotal >= min && puntajeTotal <= max) {
                    nivelFinal = nivel;
                    break;
                }

            return {
                puntajeTotal,
                nivelFinal,
                respuestasDetalle,
                puntajesDominio,
                nivelesDominio,
                puntajesCategoria,
                nivelesCategoria
            };
        }

        let datosEncuesta2Total = null,
            datosEncuesta1Total = null,
            chartEncuesta1 = null,
            allCharts = [],
            chartsEmpleados = [];

        function destruirCharts() {
            if (chartEncuesta1) chartEncuesta1.destroy();
            allCharts.forEach(c => c && typeof c.destroy === 'function' && c.destroy());
            allCharts = [];
            chartsEmpleados.forEach(c => c && typeof c.destroy === 'function' && c.destroy());
            chartsEmpleados = [];
        }

        function procesarDatosEncuesta1() {
            let siCount = 0,
                noCount = 0;

            if (!datosEncuesta1Total || datosEncuesta1Total.length === 0) {
                return {
                    SI: 0,
                    NO: 0
                };
            }

            datosEncuesta1Total.forEach(item => {
                let v = item[`p1`];
                if (v !== undefined && v !== null && v !== '') {
                    if (v === 'SI' || v === 'SÍ' || v === 'Si' || v === 'Sí' || v === 'si' || v === 'sí' || v === 1 || v === '1' || v === true || v === 'true') {
                        siCount++;
                    } else if (v === 'NO' || v === 'No' || v === 'no' || v === 0 || v === '0' || v === false || v === 'false') {
                        noCount++;
                    }
                }
            });

            return {
                SI: siCount,
                NO: noCount
            };
        }

        function actualizarGraficaCircular() {
            let datos = procesarDatosEncuesta1();
            let total = datos.SI + datos.NO;
            let pSI = total > 0 ? ((datos.SI / total) * 100).toFixed(1) : 0;
            let pNO = total > 0 ? ((datos.NO / total) * 100).toFixed(1) : 0;

            $('#totalSI').text(datos.SI);
            $('#totalNO').text(datos.NO);
            $('#porcentajeSI').text(pSI + '%');
            $('#porcentajeNO').text(pNO + '%');

            let nivelRiesgo = '';
            let alertaClase = 'info';
            if (pSI > 50) {
                nivelRiesgo = '⚠️ ¡ALTO RIESGO! Más del 50% de los empleados han presenciado o sufrido un acontecimiento traumático.';
                alertaClase = 'danger';
            } else if (pSI > 30) {
                nivelRiesgo = '⚠️ Riesgo medio. Más del 30% de los empleados han presenciado o sufrido un acontecimiento traumático.';
                alertaClase = 'warning';
            } else if (pSI > 0) {
                nivelRiesgo = '✓ Riesgo bajo. Poco porcentaje de empleados han presenciado o sufrido un acontecimiento traumático.';
                alertaClase = 'success';
            } else {
                nivelRiesgo = '✓ Sin riesgo identificado. Ningún empleado reportó haber presenciado o sufrido un acontecimiento traumático.';
                alertaClase = 'success';
            }

            $('#infoAdicional').html(`<i class="fas fa-info-circle me-1"></i><strong>Pregunta:</strong> ¿Ha presenciado o sufrido alguna vez, acontecimiento traumático?<br>${total} empleados respondieron.<br>${nivelRiesgo}`)
                .removeClass('alert-info alert-danger alert-warning alert-success')
                .addClass(`alert-${alertaClase}`);

            if (chartEncuesta1) chartEncuesta1.destroy();

            if (total === 0) {
                const ctx = document.getElementById('chartEncuesta1').getContext('2d');
                chartEncuesta1 = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Sin datos'],
                        datasets: [{
                            data: [1],
                            backgroundColor: ['#cccccc'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            },
                            tooltip: {
                                enabled: false
                            }
                        },
                        cutout: '60%'
                    }
                });
                return;
            }

            chartEncuesta1 = new Chart(document.getElementById('chartEncuesta1'), {
                type: 'doughnut',
                data: {
                    labels: [`SÍ (Factor de Riesgo)`, `NO (Sin Riesgo)`],
                    datasets: [{
                        data: [datos.SI, datos.NO],
                        backgroundColor: ['#dc3545', '#28a745'],
                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    animation: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(ctx) {
                                    let total = datos.SI + datos.NO,
                                        porc = ((ctx.raw / total) * 100).toFixed(1);
                                    return `${ctx.label}: ${ctx.raw} (${porc}%)`;
                                }
                            }
                        },
                        title: {
                            display: true,
                            text: `¿Ha presenciado o sufrido alguna vez, acontecimiento traumático?`,
                            font: {
                                size: 14,
                                weight: 'bold'
                            }
                        }
                    },
                    cutout: '60%'
                }
            });
        }

        function crearGraficaEncuesta1() {
            if (datosEncuesta1Total?.length) {
                actualizarGraficaCircular();
            } else {
                let canvas = document.getElementById('chartEncuesta1');
                if (canvas) {
                    const ctx = canvas.getContext('2d');
                    if (chartEncuesta1) chartEncuesta1.destroy();
                    chartEncuesta1 = new Chart(ctx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Sin datos disponibles'],
                            datasets: [{
                                data: [1],
                                backgroundColor: ['#cccccc'],
                                borderWidth: 0
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                },
                                tooltip: {
                                    enabled: false
                                },
                                title: {
                                    display: true,
                                    text: 'No hay datos de la encuesta disponibles',
                                    font: {
                                        size: 14
                                    }
                                }
                            },
                            cutout: '60%'
                        }
                    });
                }
            }
        }

        function calcularEdad(birthDateStr) {
            if (!birthDateStr) return null;
            let partes = birthDateStr.split('-');
            if (partes.length !== 3) return null;
            let fechaNac = new Date(parseInt(partes[0]), parseInt(partes[1]) - 1, parseInt(partes[2]));
            let hoy = new Date();
            let edad = hoy.getFullYear() - fechaNac.getFullYear();
            let m = hoy.getMonth() - fechaNac.getMonth();
            if (m < 0 || (m === 0 && hoy.getDate() < fechaNac.getDate())) {
                edad--;
            }
            return edad;
        }

        function crearGraficasEmpleados(empleados) {
            if (!empleados || empleados.length === 0) return;

            chartsEmpleados.forEach(chart => chart && typeof chart.destroy === 'function' && chart.destroy());
            chartsEmpleados = [];

            let totalEmpleados = empleados.length;

            let generoData = {
                Masculino: 0,
                Femenino: 0
            };
            empleados.forEach(emp => {
                if (emp.genero === 'Masculino') generoData.Masculino++;
                else if (emp.genero === 'Femenino') generoData.Femenino++;
            });

            let estadoCivilData = {};
            empleados.forEach(emp => {
                let estado = emp.marital_status || 'No especificado';
                estadoCivilData[estado] = (estadoCivilData[estado] || 0) + 1;
            });

            let antiguedadData = {
                'Menos de 1 año': 0,
                '1-3 años': 0,
                '3-5 años': 0,
                '5-10 años': 0,
                'Más de 10 años': 0
            };
            const fechaActual = new Date();
            empleados.forEach(emp => {
                if (emp.hire_date) {
                    let partes = emp.hire_date.split('/');
                    let fechaIngreso = new Date(partes[2], partes[1] - 1, partes[0]);
                    let diffYears = (fechaActual - fechaIngreso) / (1000 * 60 * 60 * 24 * 365.25);
                    if (diffYears < 1) antiguedadData['Menos de 1 año']++;
                    else if (diffYears < 3) antiguedadData['1-3 años']++;
                    else if (diffYears < 5) antiguedadData['3-5 años']++;
                    else if (diffYears < 10) antiguedadData['5-10 años']++;
                    else antiguedadData['Más de 10 años']++;
                }
            });
            antiguedadData = Object.fromEntries(Object.entries(antiguedadData).filter(([k, v]) => v > 0));

            let edadData = {
                '18-25 años': 0,
                '26-35 años': 0,
                '36-45 años': 0,
                '46-55 años': 0,
                '56+ años': 0
            };
            empleados.forEach(emp => {
                if (emp.birth_date) {
                    let edad = calcularEdad(emp.birth_date);
                    if (edad !== null) {
                        if (edad >= 18 && edad <= 25) edadData['18-25 años']++;
                        else if (edad >= 26 && edad <= 35) edadData['26-35 años']++;
                        else if (edad >= 36 && edad <= 45) edadData['36-45 años']++;
                        else if (edad >= 46 && edad <= 55) edadData['46-55 años']++;
                        else if (edad >= 56) edadData['56+ años']++;
                    }
                }
            });
            edadData = Object.fromEntries(Object.entries(edadData).filter(([k, v]) => v > 0));

            let contratacionData = {
                'RECAM': 0,
                'RECAM - GPI': 0,
                'GPI': 0
            };
            empleados.forEach(emp => {
                if (emp.type === 'RECAM') contratacionData['RECAM']++;
                else if (emp.type === 'RECAM - GPI') contratacionData['RECAM - GPI']++;
                else if (emp.type === 'GPI') contratacionData['GPI']++;
                else if (emp.type && !contratacionData[emp.type]) contratacionData[emp.type] = (contratacionData[emp.type] || 0) + 1;
            });
            contratacionData = Object.fromEntries(Object.entries(contratacionData).filter(([k, v]) => v > 0));

            let departamentoData = {};
            empleados.forEach(emp => {
                let dept = emp.department || 'No especificado';
                departamentoData[dept] = (departamentoData[dept] || 0) + 1;
            });
            let deptosOrdenados = Object.entries(departamentoData).sort((a, b) => b[1] - a[1]);
            let departamentoFinal = Object.fromEntries(deptosOrdenados);

            let puestoData = {};
            empleados.forEach(emp => {
                let puesto = emp.role_name || 'No especificado';
                puestoData[puesto] = (puestoData[puesto] || 0) + 1;
            });
            let puestosOrdenados = Object.entries(puestoData).sort((a, b) => b[1] - a[1]);
            let puestoFinal = Object.fromEntries(puestosOrdenados);

            let tipoPersonalData = {
                'OPERATIVO': 0,
                'ADMINISTRATIVO': 0
            };
            empleados.forEach(emp => {
                if (emp.type_recam === 'OPERATIVO') tipoPersonalData['OPERATIVO']++;
                else if (emp.type_recam === 'ADMINISTRATIVO') tipoPersonalData['ADMINISTRATIVO']++;
            });

            let jornadaData = {
                'Mixta': 0,
                'Rotativa': 0
            };
            empleados.forEach(emp => {
                if (emp.type_recam === 'ADMINISTRATIVO') {
                    jornadaData['Mixta']++;
                } else if (emp.type_recam === 'OPERATIVO') {
                    jornadaData['Rotativa']++;
                }
            });

            const coloresBase = ['#3498db', '#e74c3c', '#2ecc71', '#f39c12', '#9b59b6', '#1abc9c', '#e67e22', '#34495e', '#16a085', '#c0392b', '#27ae60', '#2980b9', '#8e44ad', '#d35400', '#7f8c8d', '#2c3e50', '#f1c40f', '#e84393', '#6c5ce7', '#00b894'];

            function generarColores(cantidad) {
                let colores = [];
                for (let i = 0; i < cantidad; i++) {
                    colores.push(coloresBase[i % coloresBase.length]);
                }
                return colores;
            }

            function crearDonaConLeyenda(id, labels, data, coloresUsados) {
                let ctx = document.getElementById(id);
                if (!ctx) return null;

                const maxLegendItems = 12;
                const showFullLegend = labels.length <= maxLegendItems;

                let chart = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: data,
                            backgroundColor: coloresUsados,
                            borderWidth: 0,
                            hoverOffset: 10
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        animation: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(ctx) {
                                        let total = data.reduce((a, b) => a + b, 0);
                                        let porcentaje = ((ctx.raw / total) * 100).toFixed(1);
                                        let label = ctx.label || '';
                                        return `${label}: ${ctx.raw} (${porcentaje}%)`;
                                    }
                                }
                            }
                        },
                        cutout: '55%',
                        layout: {
                            padding: {
                                top: 5,
                                bottom: 5
                            }
                        }
                    }
                });

                let legendHtml = '';
                if (showFullLegend) {
                    for (let i = 0; i < labels.length; i++) {
                        let total = data.reduce((a, b) => a + b, 0);
                        let porcentaje = total > 0 ? ((data[i] / total) * 100).toFixed(1) : 0;
                        legendHtml += `<span><span class="nivel-indicador" style="background-color: ${coloresUsados[i]};"></span> ${labels[i]}: ${porcentaje}%</span>`;
                    }
                } else {
                    for (let i = 0; i < maxLegendItems - 1; i++) {
                        let total = data.reduce((a, b) => a + b, 0);
                        let porcentaje = total > 0 ? ((data[i] / total) * 100).toFixed(1) : 0;
                        legendHtml += `<span><span class="nivel-indicador" style="background-color: ${coloresUsados[i]};"></span> ${labels[i]}: ${porcentaje}%</span>`;
                    }
                    let restoData = data.slice(maxLegendItems - 1).reduce((a, b) => a + b, 0);
                    let total = data.reduce((a, b) => a + b, 0);
                    let restoPorcentaje = total > 0 ? ((restoData / total) * 100).toFixed(1) : 0;
                    if (restoData > 0) {
                        legendHtml += `<span><span class="nivel-indicador" style="background-color: #95a5a6;"></span> Otros (${labels.length - (maxLegendItems - 1)} más): ${restoPorcentaje}%</span>`;
                    }
                }
                $(`#${id.replace('chart', 'legend')}`).html(legendHtml);

                const contenedor = ctx.closest('.grafica-card');
                if (contenedor && !contenedor.querySelector('.btn-descarga-individual')) {
                    const btnDescarga = document.createElement('button');
                    btnDescarga.innerHTML = '<i class="fas fa-download"></i>';
                    btnDescarga.className = 'btn btn-sm btn-secondary btn-descarga-individual';
                    btnDescarga.title = 'Descargar esta gráfica';
                    contenedor.appendChild(btnDescarga);

                    btnDescarga.addEventListener('click', (e) => {
                        e.stopPropagation();
                        descargarCanvasComoImagen(id, `grafica_${id}_${Date.now()}`);
                    });
                }

                ctx.style.cursor = 'pointer';
                ctx.title = 'Click para descargar esta gráfica';
                ctx.addEventListener('click', (e) => {
                    e.stopPropagation();
                    descargarCanvasComoImagen(id, `grafica_${id}_${Date.now()}`);
                });

                return chart;
            }

            crearDonaConLeyenda('chartGenero', Object.keys(generoData), Object.values(generoData), ['#3498db', '#e91e63']);
            crearDonaConLeyenda('chartEstadoCivil', Object.keys(estadoCivilData), Object.values(estadoCivilData), generarColores(Object.keys(estadoCivilData).length));
            crearDonaConLeyenda('chartAntiguedad', Object.keys(antiguedadData), Object.values(antiguedadData), generarColores(Object.keys(antiguedadData).length));

            if (Object.keys(edadData).length > 0) {
                crearDonaConLeyenda('chartEdad', Object.keys(edadData), Object.values(edadData), generarColores(Object.keys(edadData).length));
            } else {
                $(`#legendEdad`).html('<span class="text-muted">No hay datos de edad disponibles</span>');
            }

            crearDonaConLeyenda('chartContratacion', Object.keys(contratacionData), Object.values(contratacionData), generarColores(Object.keys(contratacionData).length));
            crearDonaConLeyenda('chartDepartamento', Object.keys(departamentoFinal), Object.values(departamentoFinal), generarColores(Object.keys(departamentoFinal).length));
            crearDonaConLeyenda('chartPuesto', Object.keys(puestoFinal), Object.values(puestoFinal), generarColores(Object.keys(puestoFinal).length));
            crearDonaConLeyenda('chartTipoPersonal', Object.keys(tipoPersonalData), Object.values(tipoPersonalData), ['#e74c3c', '#3498db']);
            crearDonaConLeyenda('chartJornada', Object.keys(jornadaData), Object.values(jornadaData), ['#f39c12', '#9b59b6']);
        }

        function crearDashboardGeneral() {
            if (!datosEncuesta2Total?.length) {
                $('#dashboardGeneral').html(`
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-danger text-white">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Dashboard General NOM-035</h5>
                                    <div class="d-flex align-items-center">
                                        <label for="selectPeriodoDashboard" class="fw-bold me-2 mb-0 text-white">
                                            <i class="fas fa-calendar-alt me-1"></i>Período:
                                        </label>
                                        <select id="selectPeriodoDashboard" class="form-select" style="width: auto; min-width: 150px; background: rgba(255,255,255,0.9);">
                                            <option value="1">Período 1</option>
                                            <option value="2">Período 2</option>
                                            <option value="3">Período 3</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body text-center py-5">
                                <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                                <h5>No hay datos disponibles para el período seleccionado</h5>
                                <p class="text-muted">Selecciona otro período o espera a que se carguen los datos.</p>
                            </div>
                        </div>
                    </div>
                `);

                // Configurar el selector del dashboard
                $('#selectPeriodoDashboard').on('change', function() {
                    const periodo = parseInt($(this).val());
                    periodoSeleccionado = periodo;
                    cargarDatosPorPeriodo(periodo);
                });
                return;
            }

            destruirCharts();

            let niveles = {
                    Nulo: 0,
                    Bajo: 0,
                    Medio: 0,
                    Alto: 0,
                    MuyAlto: 0
                },
                puntajesTotales = [],
                dominiosData = {},
                categoriasData = {};

            datosEncuesta2Total.forEach(resp => {
                let eval = calcularEvaluacionCompleta(resp);
                niveles[eval.nivelFinal]++;
                puntajesTotales.push(eval.puntajeTotal);

                for (let [dom, punt] of Object.entries(eval.puntajesDominio)) {
                    if (!dominiosData[dom]) dominiosData[dom] = {
                        Nulo: 0,
                        Bajo: 0,
                        Medio: 0,
                        Alto: 0,
                        MuyAlto: 0,
                        totalPuntaje: 0,
                        count: 0,
                        maxPuntos: DOMINIOS_CONFIG[dom].items.length * 4
                    };
                    let nivel = eval.nivelesDominio[dom];
                    if (nivel) dominiosData[dom][nivel]++;
                    dominiosData[dom].totalPuntaje += punt;
                    dominiosData[dom].count++;
                }

                for (let [cat, punt] of Object.entries(eval.puntajesCategoria)) {
                    if (!categoriasData[cat]) categoriasData[cat] = {
                        Nulo: 0,
                        Bajo: 0,
                        Medio: 0,
                        Alto: 0,
                        MuyAlto: 0
                    };
                    let nivel = eval.nivelesCategoria[cat];
                    if (nivel) categoriasData[cat][nivel]++;
                }
            });

            let total = datosEncuesta2Total.length,
                puntajePromedio = puntajesTotales.reduce((a, b) => a + b, 0) / total;

            let dashboardHtml = `
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Dashboard General NOM-035</h5>
                            <div class="d-flex align-items-center">
                                <label for="selectPeriodoDashboard" class="fw-bold me-2 mb-0 text-white">
                                    <i class="fas fa-calendar-alt me-1"></i>Período:
                                </label>
                                <select id="selectPeriodoDashboard" class="form-select" style="width: auto; min-width: 150px; background: rgba(255,255,255,0.9);">
                                    <option value="1" ${periodoSeleccionado === 1 ? 'selected' : ''}>Período 1</option>
                                    <option value="2" ${periodoSeleccionado === 2 ? 'selected' : ''}>Período 2</option>
                                    <option value="3" ${periodoSeleccionado === 3 ? 'selected' : ''}>Período 3</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body">
                                        <h6>Total Evaluados</h6>
                                        <h2>${total}</h2>
                                        <small>Período ${periodoSeleccionado}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body">
                                        <h6>Puntaje Promedio</h6>
                                        <h2>${puntajePromedio.toFixed(0)}</h2>
                                        <small>${puntajePromedio<50?'Nulo':puntajePromedio<75?'Bajo':puntajePromedio<99?'Medio':puntajePromedio<140?'Alto':'Muy Alto'}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body">
                                        <h6>Sin Riesgo</h6>
                                        <h2>${niveles.Nulo+niveles.Bajo}</h2>
                                        <small>${((niveles.Nulo+niveles.Bajo)/total*100).toFixed(1)}%</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-danger text-white">
                                    <div class="card-body">
                                        <h6>Alto/Muy Alto</h6>
                                        <h2>${niveles.Alto+niveles.MuyAlto}</h2>
                                        <small>${((niveles.Alto+niveles.MuyAlto)/total*100).toFixed(1)}%</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card grafica-card" style="position: relative;">
                                    <div class="card-header bg-light"><strong>Nivel de Riesgo General (Cfinal)</strong></div>
                                    <div class="card-body">
                                        <div class="chart-container" style="height:300px">
                                            <canvas id="chartNivelRiesgoBarras"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header bg-light"><strong>Nivel de Riesgo por Categoría (Ccat) - Análisis Individual</strong></div>
                                    <div class="card-body">
                                        <div class="row" id="categoriasGraficasContainer"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header bg-light"><strong>Puntajes por Dominio (Cdom) - Evaluación con Niveles Nulo, Bajo, Medio, Alto, Muy Alto</strong></div>
                                    <div class="card-body">
                                        <div class="row" id="dominiosGraficasContainer"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;

            $('#dashboardGeneral').html(dashboardHtml);

            // Configurar el selector del dashboard
            $('#selectPeriodoDashboard').on('change', function() {
                const periodo = parseInt($(this).val());
                periodoSeleccionado = periodo;
                cargarDatosPorPeriodo(periodo);
            });

            let nivelesData = [niveles.Nulo, niveles.Bajo, niveles.Medio, niveles.Alto, niveles.MuyAlto];
            let ctxBar = document.getElementById('chartNivelRiesgoBarras').getContext('2d');
            let chartNivelRiesgo = new Chart(ctxBar, {
                type: 'bar',
                data: {
                    labels: ['Nulo (0-49)', 'Bajo (50-74)', 'Medio (75-98)', 'Alto (99-139)', 'Muy Alto (140+)'],
                    datasets: [{
                        label: 'Empleados',
                        data: nivelesData,
                        backgroundColor: ['#28a745', '#8bc34a', '#ffc107', '#fd7e14', '#dc3545'],
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    animation: false,
                    plugins: {
                        legend: {
                            position: 'top'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(ctx) {
                                    let valor = ctx.raw;
                                    let porcentaje = ((valor / total) * 100).toFixed(1);
                                    return `${ctx.dataset.label}: ${valor} (${porcentaje}%)`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Número de Empleados'
                            }
                        }
                    }
                }
            });
            allCharts.push(chartNivelRiesgo);

            agregarBotonDescargaACanvas('chartNivelRiesgoBarras');

            let categoriasList = Object.keys(categoriasData);
            let containerCat = $('#categoriasGraficasContainer');
            containerCat.empty();
            categoriasList.forEach(cat => {
                let dataCat = categoriasData[cat];
                let catData = [dataCat.Nulo || 0, dataCat.Bajo || 0, dataCat.Medio || 0, dataCat.Alto || 0, dataCat.MuyAlto || 0];
                let catTotal = catData.reduce((a, b) => a + b, 0);
                let canvasId = `chartCat_${cat.replace(/\s/g,'')}`;
                let cardHtml = `<div class="col-md-6 col-lg-4 mb-3"><div class="categoria-card" style="position: relative;"><h6 class="text-center fw-bold">${cat}</h6><br><div class="small-chart-container"><canvas id="${canvasId}"></canvas></div><div class="text-center small text-muted">Niveles de Riesgo (Ccat)</div></div></div>`;
                containerCat.append(cardHtml);
                let ctxCat = document.getElementById(canvasId).getContext('2d');
                let chartCat = new Chart(ctxCat, {
                    type: 'bar',
                    data: {
                        labels: ['Nulo', 'Bajo', 'Medio', 'Alto', 'Muy Alto'],
                        datasets: [{
                            label: 'Empleados',
                            data: catData,
                            backgroundColor: ['#28a745', '#8bc34a', '#ffc107', '#fd7e14', '#dc3545'],
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        animation: false,
                        layout: {
                            padding: {
                                top: 25
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(ctx) {
                                        let valor = ctx.raw;
                                        let porcentaje = catTotal > 0 ? ((valor / catTotal) * 100).toFixed(1) : 0;
                                        return `${valor} empleados (${porcentaje}%)`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Empleados'
                                }
                            }
                        }
                    }
                });
                allCharts.push(chartCat);
                agregarBotonDescargaACanvas(canvasId);
            });

            let dominiosList = Object.keys(dominiosData);
            let containerDom = $('#dominiosGraficasContainer');
            containerDom.empty();
            dominiosList.forEach(dom => {
                let dataDom = dominiosData[dom];
                let promedio = dataDom.totalPuntaje / dataDom.count;
                let maxPuntos = dataDom.maxPuntos;
                let porcentaje = (promedio / maxPuntos * 100).toFixed(1);
                let nivelRiesgo = '';
                let colorNivel = '#28a745';
                if (promedio >= DOMINIOS_CONFIG[dom].rangos.MuyAlto[0]) {
                    nivelRiesgo = 'Muy Alto';
                    colorNivel = '#dc3545';
                } else if (promedio >= DOMINIOS_CONFIG[dom].rangos.Alto[0]) {
                    nivelRiesgo = 'Alto';
                    colorNivel = '#fd7e14';
                } else if (promedio >= DOMINIOS_CONFIG[dom].rangos.Medio[0]) {
                    nivelRiesgo = 'Medio';
                    colorNivel = '#ffc107';
                } else if (promedio >= DOMINIOS_CONFIG[dom].rangos.Bajo[0]) {
                    nivelRiesgo = 'Bajo';
                    colorNivel = '#8bc34a';
                } else {
                    nivelRiesgo = 'Nulo';
                    colorNivel = '#28a745';
                }

                let nivelesDist = [{
                        name: 'Nulo',
                        count: dataDom.Nulo || 0,
                        color: '#28a745'
                    },
                    {
                        name: 'Bajo',
                        count: dataDom.Bajo || 0,
                        color: '#8bc34a'
                    },
                    {
                        name: 'Medio',
                        count: dataDom.Medio || 0,
                        color: '#ffc107'
                    },
                    {
                        name: 'Alto',
                        count: dataDom.Alto || 0,
                        color: '#fd7e14'
                    },
                    {
                        name: 'Muy Alto',
                        count: dataDom.MuyAlto || 0,
                        color: '#dc3545'
                    }
                ];
                let domTotal = nivelesDist.reduce((sum, n) => sum + n.count, 0);
                let canvasId = `chartDomBar_${dom.replace(/\s/g,'')}`;
                let cardHtml = `<div class="col-md-6 col-lg-4 mb-3"><div class="dominio-card-custom" style="position: relative;"><div class="d-flex justify-content-between align-items-center mb-2"><strong>${dom}</strong><span class="badge" style="background-color:${colorNivel}; color:white;">${nivelRiesgo}</span></div><div class="progress mb-3" style="height:8px"><div class="progress-bar" style="width:${porcentaje}%; background-color:${colorNivel};"></div></div><div class="small-chart-container" style="height:200px"><canvas id="${canvasId}"></canvas></div><div class="mt-2"><small class="text-muted">Distribución por niveles (Cdom):</small><div class="row mt-1 text-center">`;
                nivelesDist.forEach(n => {
                    let pct = domTotal > 0 ? ((n.count / domTotal) * 100).toFixed(1) : 0;
                    cardHtml += `<div class="col-2 p-0"><div style="background-color:${n.color}; border-radius:4px; padding:2px; margin:1px; color:white; font-size:10px;">${n.count}<br><small>${n.name}</small></div><small class="text-muted" style="font-size:8px;">${pct}%</small></div>`;
                });
                cardHtml += `</div></div></div></div>`;
                containerDom.append(cardHtml);

                let domData = [dataDom.Nulo || 0, dataDom.Bajo || 0, dataDom.Medio || 0, dataDom.Alto || 0, dataDom.MuyAlto || 0];
                let ctxDomDist = document.getElementById(canvasId).getContext('2d');
                let chartDom = new Chart(ctxDomDist, {
                    type: 'bar',
                    data: {
                        labels: ['Nulo', 'Bajo', 'Medio', 'Alto', 'Muy Alto'],
                        datasets: [{
                            label: 'Empleados',
                            data: domData,
                            backgroundColor: ['#28a745', '#8bc34a', '#ffc107', '#fd7e14', '#dc3545'],
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        animation: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(ctx) {
                                        let valor = ctx.raw;
                                        let porcentaje = domTotal > 0 ? ((valor / domTotal) * 100).toFixed(1) : 0;
                                        return `${valor} empleados (${porcentaje}%)`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Empleados'
                                },
                                ticks: {
                                    stepSize: 1
                                }
                            },
                            x: {
                                ticks: {
                                    font: {
                                        size: 9
                                    }
                                }
                            }
                        },
                        layout: {
                            padding: {
                                top: 20
                            }
                        }
                    }
                });
                allCharts.push(chartDom);
                agregarBotonDescargaACanvas(canvasId);
            });
        }

        function agregarBotonDescargaACanvas(canvasId) {
            setTimeout(() => {
                const canvas = document.getElementById(canvasId);
                if (canvas) {
                    const contenedor = canvas.closest('.grafica-card, .categoria-card, .dominio-card-custom');
                    if (contenedor && !contenedor.querySelector('.btn-descarga-individual')) {
                        const btnDescarga = document.createElement('button');
                        btnDescarga.innerHTML = '<i class="fas fa-download"></i>';
                        btnDescarga.className = 'btn btn-sm btn-secondary btn-descarga-individual';
                        btnDescarga.title = 'Descargar esta gráfica';
                        contenedor.appendChild(btnDescarga);

                        btnDescarga.addEventListener('click', (e) => {
                            e.stopPropagation();
                            descargarCanvasComoImagen(canvasId, `grafica_${canvasId}_${Date.now()}`);
                        });
                    }

                    canvas.style.cursor = 'pointer';
                    canvas.title = 'Click para descargar esta gráfica';
                    canvas.addEventListener('click', (e) => {
                        e.stopPropagation();
                        descargarCanvasComoImagen(canvasId, `grafica_${canvasId}_${Date.now()}`);
                    });
                }
            }, 500);
        }

        function descargarCanvasComoImagen(canvasId, nombreArchivo) {
            return new Promise((resolve, reject) => {
                try {
                    const canvas = document.getElementById(canvasId);
                    if (!canvas) {
                        console.warn(`Canvas ${canvasId} no encontrado`);
                        reject(new Error(`Canvas ${canvasId} no encontrado`));
                        return;
                    }

                    const enlace = document.createElement('a');
                    enlace.download = `${nombreArchivo}.png`;
                    enlace.href = canvas.toDataURL('image/png');
                    enlace.click();

                    setTimeout(() => {
                        resolve(true);
                    }, 100);
                } catch (error) {
                    console.error(`Error al descargar ${nombreArchivo}:`, error);
                    reject(error);
                }
            });
        }

        function obtenerTodasLasGraficas() {
            const graficas = [];

            const chartsEmpleadosIds = [{
                    id: 'chartGenero',
                    nombre: '01_Genero'
                },
                {
                    id: 'chartEstadoCivil',
                    nombre: '02_Estado_Civil'
                },
                {
                    id: 'chartAntiguedad',
                    nombre: '03_Antiguedad'
                },
                {
                    id: 'chartEdad',
                    nombre: '04_Edad'
                },
                {
                    id: 'chartContratacion',
                    nombre: '05_Tipo_Contratacion'
                },
                {
                    id: 'chartDepartamento',
                    nombre: '06_Departamento'
                },
                {
                    id: 'chartPuesto',
                    nombre: '07_Puesto'
                },
                {
                    id: 'chartTipoPersonal',
                    nombre: '08_Tipo_Personal'
                },
                {
                    id: 'chartJornada',
                    nombre: '09_Tipo_Jornada'
                },
                {
                    id: 'chartEncuesta1',
                    nombre: '10_Encuesta_1_Traumaticos'
                }
            ];

            const dashboardCharts = [{
                id: 'chartNivelRiesgoBarras',
                nombre: '11_Nivel_Riesgo_General'
            }];

            const categoriasContainer = document.getElementById('categoriasGraficasContainer');
            if (categoriasContainer) {
                const categoriasCharts = categoriasContainer.querySelectorAll('canvas');
                categoriasCharts.forEach((canvas, index) => {
                    if (canvas.id) {
                        dashboardCharts.push({
                            id: canvas.id,
                            nombre: `12_Categoria_${index + 1}`
                        });
                    }
                });
            }

            const dominiosContainer = document.getElementById('dominiosGraficasContainer');
            if (dominiosContainer) {
                const dominiosCharts = dominiosContainer.querySelectorAll('canvas');
                dominiosCharts.forEach((canvas, index) => {
                    if (canvas.id) {
                        dashboardCharts.push({
                            id: canvas.id,
                            nombre: `13_Dominio_${index + 1}`
                        });
                    }
                });
            }

            return {
                graficasEmpleados: chartsEmpleadosIds,
                graficasDashboard: dashboardCharts
            };
        }

        async function descargarTodasGraficas() {
            const {
                graficasEmpleados,
                graficasDashboard
            } = obtenerTodasLasGraficas();
            const todasLasGraficas = [...graficasEmpleados, ...graficasDashboard];

            const btn = document.getElementById('btnDescargarTodas');
            const textoOriginal = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generando ZIP...';
            btn.disabled = true;

            try {
                const zip = new JSZip();
                let contadorExitoso = 0;

                for (const grafica of todasLasGraficas) {
                    const canvas = document.getElementById(grafica.id);
                    if (canvas) {
                        try {
                            const blob = await new Promise((resolve) => {
                                canvas.toBlob(resolve, 'image/png');
                            });
                            if (blob) {
                                zip.file(`${grafica.nombre}.png`, blob);
                                contadorExitoso++;
                            }
                        } catch (error) {
                            console.error(`Error al procesar ${grafica.nombre}:`, error);
                        }
                    }
                }

                if (contadorExitoso > 0) {
                    const content = await zip.generateAsync({
                        type: 'blob'
                    });
                    saveAs(content, `Graficas_NOM035_${new Date().toISOString().slice(0,19).replace(/:/g, '-')}.zip`);
                    alert(`✅ Se descargaron ${contadorExitoso} gráficas correctamente.`);
                } else {
                    alert('❌ No se encontraron gráficas para descargar.');
                }
            } catch (error) {
                console.error('Error al crear ZIP:', error);
                alert('❌ Error al generar el archivo ZIP.');
            } finally {
                btn.innerHTML = textoOriginal;
                btn.disabled = false;
            }
        }

        async function descargarGraficasEmpleados() {
            const {
                graficasEmpleados
            } = obtenerTodasLasGraficas();
            const zip = new JSZip();
            let contador = 0;

            const btn = document.getElementById('btnDescargarGraficasEmpleados');
            const textoOriginal = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generando...';
            btn.disabled = true;

            for (const grafica of graficasEmpleados) {
                const canvas = document.getElementById(grafica.id);
                if (canvas) {
                    try {
                        const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/png'));
                        if (blob) {
                            zip.file(`${grafica.nombre}.png`, blob);
                            contador++;
                        }
                    } catch (error) {
                        console.error(`Error: ${grafica.nombre}`, error);
                    }
                }
            }

            if (contador > 0) {
                const content = await zip.generateAsync({
                    type: 'blob'
                });
                saveAs(content, `Graficas_Empleados_${new Date().toISOString().slice(0,19).replace(/:/g, '-')}.zip`);
                alert(`✅ Se descargaron ${contador} gráficas de empleados.`);
            } else {
                alert('❌ No se encontraron gráficas de empleados.');
            }

            btn.innerHTML = textoOriginal;
            btn.disabled = false;
        }

        async function descargarDashboard() {
            const {
                graficasDashboard
            } = obtenerTodasLasGraficas();
            const zip = new JSZip();
            let contador = 0;

            const btn = document.getElementById('btnDescargarDashboard');
            const textoOriginal = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generando...';
            btn.disabled = true;

            for (const grafica of graficasDashboard) {
                const canvas = document.getElementById(grafica.id);
                if (canvas) {
                    try {
                        const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/png'));
                        if (blob) {
                            zip.file(`${grafica.nombre}.png`, blob);
                            contador++;
                        }
                    } catch (error) {
                        console.error(`Error: ${grafica.nombre}`, error);
                    }
                }
            }

            if (contador > 0) {
                const content = await zip.generateAsync({
                    type: 'blob'
                });
                saveAs(content, `Dashboard_NOM035_${new Date().toISOString().slice(0,19).replace(/:/g, '-')}.zip`);
                alert(`✅ Se descargaron ${contador} gráficas del dashboard.`);
            } else {
                alert('❌ No se encontraron gráficas del dashboard.');
            }

            btn.innerHTML = textoOriginal;
            btn.disabled = false;
        }

        function mostrarRespuestasDetalladas(respuesta) {
            let eval = calcularEvaluacionCompleta(respuesta),
                nivelColor = eval.nivelFinal === 'Nulo' ? 'success' : eval.nivelFinal === 'Bajo' ? 'info' : eval.nivelFinal === 'Medio' ? 'warning' : 'danger';

            let html = `<div class="col-12"><div class="card border-${nivelColor} mb-4 full-width-card"><div class="card-header bg-${nivelColor} text-white"><div class="d-flex justify-content-between"><h5 class="mb-0"><i class="fas fa-clipboard-list me-2"></i>Encuesta 2 - Evaluación NOM-035</h5><span class="badge bg-light text-dark">${respuesta.fecha_respuesta||'Fecha no disponible'}</span></div></div><div class="card-body"><div class="alert alert-${nivelColor} mb-4"><div class="row"><div class="col-md-6"><h4>Puntaje Total: <strong>${eval.puntajeTotal}</strong> puntos</h4><p>Nivel de Riesgo: <span class="badge nivel-${eval.nivelFinal}">${eval.nivelFinal}</span></p></div><div class="col-md-6"><div class="progress" style="height:25px"><div class="progress-bar bg-${nivelColor}" style="width:${Math.min(100,(eval.puntajeTotal/200)*100)}%">${eval.puntajeTotal} pts</div></div><small>Rango: ${eval.puntajeTotal<50?'Nulo (0-49)':eval.puntajeTotal<75?'Bajo (50-74)':eval.puntajeTotal<99?'Medio (75-98)':eval.puntajeTotal<140?'Alto (99-139)':'Muy Alto (140+)'}</small></div></div></div><h6 class="border-bottom pb-2 mb-3"><i class="fas fa-chart-bar me-2"></i>Resumen por Categoría</h6><div class="row mb-4">`;

            for (let [cat, punt] of Object.entries(eval.puntajesCategoria)) {
                let nivel = eval.nivelesCategoria[cat] || 'N/A',
                    color = nivel === 'Nulo' ? 'success' : nivel === 'Bajo' ? 'info' : nivel === 'Medio' ? 'warning' : nivel === 'Alto' ? 'orange' : 'danger';
                html += `<div class="col-md-6 mb-3"><div class="card pregunta-card"><div class="card-body py-2"><div class="d-flex justify-content-between"><span><strong>${cat}</strong></span><span class="badge bg-${color}">${nivel}</span></div><small>Puntaje: ${punt} puntos</small></div></div></div>`;
            }

            html += `</div><h6 class="border-bottom pb-2 mb-3"><i class="fas fa-project-diagram me-2"></i>Resumen por Dominio</h6><div class="row mb-4">`;

            for (let [dom, punt] of Object.entries(eval.puntajesDominio)) {
                let nivel = eval.nivelesDominio[dom] || 'N/A',
                    color = nivel === 'Nulo' ? 'success' : nivel === 'Bajo' ? 'info' : nivel === 'Medio' ? 'warning' : nivel === 'Alto' ? 'orange' : 'danger',
                    maxPuntos = DOMINIOS_CONFIG[dom].items.length * 4;
                html += `<div class="col-md-4 mb-2"><div class="card small"><div class="card-body p-2"><div class="d-flex justify-content-between"><small><strong>${dom}</strong></small><small class="badge bg-${color}">${nivel}</small></div><div class="progress mt-1" style="height:5px"><div class="progress-bar bg-${color}" style="width:${(punt/maxPuntos*100)}%"></div></div><small>${punt} / ${maxPuntos} pts</small></div></div></div>`;
            }

            html += `</div><h6 class="border-bottom pb-2 mb-3"><i class="fas fa-list-check me-2"></i>Respuestas Detalladas</h6><div class="accordion" id="accordionPreguntas">`;

            for (let bloque = 0; bloque < 8; bloque++) {
                let inicio = bloque * 9 + 1,
                    fin = Math.min(inicio + 8, 72);
                html += `<div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button ${bloque>0?'collapsed':''}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse${bloque}">Preguntas ${inicio} - ${fin}</button></h2><div id="collapse${bloque}" class="accordion-collapse collapse ${bloque===0?'show':''}" data-bs-parent="#accordionPreguntas"><div class="accordion-body"><div class="row">`;
                for (let i = inicio; i <= fin; i++) {
                    let resp = eval.respuestasDetalle[i];
                    if (resp) html += `<div class="col-md-3 col-sm-4 col-6 mb-2"><div class="card ${resp.texto.clase} text-center p-2 small"><strong>Pregunta ${i}</strong><small>${resp.texto.texto}</small><span class="badge bg-light text-dark mt-1">Puntaje: ${resp.puntaje}</span></div></div>`;
                }
                html += `</div></div></div></div>`;
            }
            html += `</div></div></div></div>`;
            $('#resultadoEncuesta2').html(html);
        }

        function mostrarEncuesta1yEventos(encuestaData, eventosData) {
            let html = `<div class="col-12"><div class="card border-primary mb-4"><div class="card-header bg-primary text-white"><div class="d-flex justify-content-between"><h5 class="mb-0"><i class="fas fa-clipboard-check me-2"></i>Encuesta 1 - Guía I (Identificación)</h5><span class="badge bg-light text-primary">${eventosData?.length||0} Eventos</span></div></div><div class="card-body">`;

            if (!encuestaData?.length) {
                html += `<div class="alert alert-warning">No hay respuestas de la Encuesta 1 registradas</div>`;
            } else {
                encuestaData.forEach(item => {
                    let siCount = 0,
                        noCount = 0;
                    for (let i = 1; i <= 15; i++) {
                        let val = item[`p${i}`];
                        if (val === 'SI' || val === 'SÍ' || val === 'Si' || val === 'Sí' || val === 'si' || val === 'sí' || val === 1 || val === '1') {
                            siCount++;
                        } else if (val === 'NO' || val === 'No' || val === 'no' || val === 0 || val === '0') {
                            noCount++;
                        }
                    }
                    html += `<div class="card mb-3"><div class="card-header bg-light"><strong>Respuesta del ${item.fecha_respuesta}</strong><span class="badge bg-${item.completado?'success':'warning'} float-end">${item.completado?'COMPLETADO':'PENDIENTE'}</span></div><div class="card-body"><div class="row"><div class="col-md-12 mb-2"><div class="d-flex flex-wrap gap-2">`;
                    for (let i = 1; i <= 15; i++) {
                        let val = item[`p${i}`];
                        if (val) {
                            let esSI = (val === 'SI' || val === 'SÍ' || val === 'Si' || val === 'Sí' || val === 'si' || val === 'sí' || val === 1 || val === '1');
                            html += `<span class="badge bg-${esSI?'danger':'success'} bg-opacity-10 text-${esSI?'danger':'success'} p-2"><i class="fas ${esSI?'fa-exclamation-circle':'fa-check-circle'} me-1"></i>P${i}: ${val}</span>`;
                        }
                    }
                    html += `</div></div></div><div class="alert alert-${siCount>7?'danger':'info'} mt-2 mb-0"><i class="fas ${siCount>7?'fa-exclamation-triangle':'fa-info-circle'} me-2"></i>Respuestas Positivas (SÍ): ${siCount} | Negativas (NO): ${noCount}${siCount>7?'<br><strong>⚠️ Alto número de factores de riesgo identificados</strong>':''}</div></div></div>`;
                });
            }

            html += `<hr><h6 class="text-danger"><i class="fas fa-shield-exclamation me-2"></i>Eventos Traumáticos</h6>`;
            if (!eventosData?.length) {
                html += `<div class="alert alert-info">No hay eventos traumáticos reportados</div>`;
            } else {
                html += `<div class="table-responsive"><table class="table table-hover eventos-table"><thead class="table-light"><tr><th>Código</th><th>Evento</th><th>Empleado</th></thead><tbody>`;
                eventosData.forEach(e => {
                    html += `<tr><td><span class="badge bg-danger">${e.codigo}</span></td><td>${e.descripcion}</td><td><small>${e.nombre_empleado}</small></td></tr>`;
                });
                html += `</tbody></table></div>`;
            }
            html += `</div></div></div>`;
            $('#resultadoEncuesta1').html(html);
        }

        let encuesta1Data = null;

        function consultarEncuesta1(employeeId) {
            $.ajax({
                url: 'index.php?c=norma_035&m=consultarEncuesta1',
                type: 'POST',
                dataType: 'json',
                data: {
                    employee_number_id: employeeId,
                    periodo: periodoSeleccionado
                },
                cache: false,
                success: resp => {
                    encuesta1Data = resp.error ? null : resp.datos;
                }
            });
        }

        function consultarEncuesta2(employeeId, callback) {
            $('#loadingConsultas').show();
            $.ajax({
                url: 'index.php?c=norma_035&m=consultarEncuesta2',
                type: 'POST',
                dataType: 'json',
                data: {
                    employee_number_id: employeeId,
                    periodo: periodoSeleccionado
                },
                cache: false,
                success: resp => {
                    $('#loadingConsultas').hide();
                    if (!resp.error && resp.datos?.length) mostrarRespuestasDetalladas(resp.datos[0]);
                    else $('#resultadoEncuesta2').html(`<div class="col-12"><div class="card border-warning"><div class="card-header bg-warning text-white"><h5 class="mb-0">Encuesta 2</h5></div><div class="card-body text-center"><h5>No hay evaluación registrada para el período ${periodoSeleccionado}</h5></div></div></div>`);
                    if (callback) callback();
                },
                error: () => {
                    $('#loadingConsultas').hide();
                    $('#resultadoEncuesta2').html(`<div class="alert alert-danger">Error</div>`);
                    if (callback) callback();
                }
            });
        }

        function consultarEventosTraumaticos(employeeId) {
            $.ajax({
                url: 'index.php?c=norma_035&m=consultarEventosTraumaticos',
                type: 'POST',
                dataType: 'json',
                data: {
                    employee_number_id: employeeId,
                    periodo: periodoSeleccionado
                },
                cache: false,
                success: resp => {
                    mostrarEncuesta1yEventos(encuesta1Data, resp.error ? [] : resp.datos);
                },
                error: () => {
                    mostrarEncuesta1yEventos(encuesta1Data, []);
                }
            });
        }

        function limpiarResultados() {
            $('#resultadosConsultas').hide();
            $('#resultadoEncuesta1').html('');
            $('#resultadoEncuesta2').html('');
        }

        function cargarDatosEncuesta1Total(periodo) {
            $.ajax({
                url: 'index.php?c=norma_035&m=consultarEncuesta1Total',
                type: 'POST',
                dataType: 'json',
                data: {
                    periodo: periodo || 1
                },
                cache: false,
                success: resp => {
                    if (!resp.error && resp.datos?.length) {
                        datosEncuesta1Total = resp.datos;
                        crearGraficaEncuesta1();
                    } else {
                        datosEncuesta1Total = [];
                        crearGraficaEncuesta1();
                    }
                },
                error: () => {
                    datosEncuesta1Total = [];
                    crearGraficaEncuesta1();
                }
            });
        }

        function llenarTablaEvaluacion(empleadosConEvaluacion) {
            const tbody = $('#tablaEvaluacionBody');
            tbody.empty();

            if (!empleadosConEvaluacion || empleadosConEvaluacion.length === 0) {
                tbody.html(`<tr><td colspan="15" class="text-center text-muted">No hay datos de evaluación disponibles para el período ${periodoSeleccionado}</td></tr>`);
                return;
            }

            const getNivelBadge = (nivel) => {
                if (!nivel || nivel === 'N/A') {
                    return '<span class="badge bg-secondary">-</span>';
                }
                const clases = {
                    'Nulo': 'nivel-Nulo',
                    'Bajo': 'nivel-Bajo',
                    'Medio': 'nivel-Medio',
                    'Alto': 'nivel-Alto',
                    'MuyAlto': 'nivel-MuyAlto'
                };
                const textos = {
                    'Nulo': 'N',
                    'Bajo': 'B',
                    'Medio': 'M',
                    'Alto': 'A',
                    'MuyAlto': 'MA'
                };
                const estiloAdicional = nivel === 'Medio' ? 'color:#333;' : '';
                return `<span class="badge ${clases[nivel] || 'nivel-Medio'}" style="${estiloAdicional}">${textos[nivel] || nivel.substring(0,1)}</span>`;
            };

            empleadosConEvaluacion.forEach(emp => {
                const categorias = emp.niveles_categoria || {};
                const dominios = emp.niveles_dominio || {};

                const row = $('<tr>');
                row.append($('<td>').html(`<strong>${emp.name || 'N/A'}</strong>`));

                row.append($('<td>').html(getNivelBadge(categorias['Ambiente de trabajo'])));
                row.append($('<td>').html(getNivelBadge(categorias['Factores propios de la actividad'])));
                row.append($('<td>').html(getNivelBadge(categorias['Organización del tiempo de trabajo'])));
                row.append($('<td>').html(getNivelBadge(categorias['Liderazgo y relaciones en el trabajo'])));
                row.append($('<td>').html(getNivelBadge(categorias['Entorno organizacional'])));

                row.append($('<td>').html(getNivelBadge(dominios['Condiciones en el ambiente de trabajo'])));
                row.append($('<td>').html(getNivelBadge(dominios['Carga de trabajo'])));
                row.append($('<td>').html(getNivelBadge(dominios['Falta de control sobre el trabajo'])));
                row.append($('<td>').html(getNivelBadge(dominios['Jornada de trabajo'])));
                row.append($('<td>').html(getNivelBadge(dominios['Interferencia en la relación trabajo-familia'])));
                row.append($('<td>').html(getNivelBadge(dominios['Liderazgo'])));
                row.append($('<td>').html(getNivelBadge(dominios['Relaciones en el trabajo'])));
                row.append($('<td>').html(getNivelBadge(dominios['Violencia'])));
                row.append($('<td>').html(getNivelBadge(dominios['Reconocimiento del desempeño'])));
                row.append($('<td>').html(getNivelBadge(dominios['Insuficiente sentido de pertenencia e inestabilidad'])));

                tbody.append(row);
            });
        }

        // Función para cargar evaluaciones de todos los empleados por período
        function cargarEvaluacionesTodosEmpleados(periodo) {
            $.ajax({
                url: 'index.php?c=norma_035&m=consultarEvaluacionesTodosEmpleados',
                type: 'POST',
                dataType: 'json',
                data: {
                    periodo: periodo || 1
                },
                cache: false,
                success: function(resp) {
                    if (!resp.error && resp.datos && resp.datos.length > 0) {
                        llenarTablaEvaluacion(resp.datos);
                    } else {
                        $('#tablaEvaluacionBody').html(`<tr><td colspan="15" class="text-center text-muted">No hay datos de evaluación disponibles para el período ${periodo || 1}</td></tr>`);
                    }
                },
                error: function() {
                    $('#tablaEvaluacionBody').html('<tr><td colspan="15" class="text-center text-danger">Error al cargar los datos</td></tr>');
                }
            });
        }

        // Función para cargar empleados con encuesta por período
        function cargarEmpleadosEncuesta035(periodo) {
            $.ajax({
                url: 'index.php?c=empleados&m=consultarEmpleadosEncuesta035',
                type: 'POST',
                dataType: 'json',
                data: {
                    periodo: periodo || 1
                },
                success: resp => {
                    if (!resp.error) {
                        $('#userTable').datagrid('loadData', resp.registros).datagrid('enableFilter');
                        if (resp.registros && resp.registros.length > 0) {
                            crearGraficasEmpleados(resp.registros);
                        }
                    }
                }
            });
        }

        // Función para cargar Encuesta 2 Total por período
        function cargarEncuesta2Total(periodo) {
            $.ajax({
                url: 'index.php?c=norma_035&m=consultarEncuesta2Total',
                type: 'POST',
                dataType: 'json',
                data: {
                    periodo: periodo || 1
                },
                success: resp => {
                    if (!resp.error && resp.datos?.length) {
                        datosEncuesta2Total = resp.datos;
                        crearDashboardGeneral();
                    } else {
                        datosEncuesta2Total = [];
                        crearDashboardGeneral();
                    }
                },
                error: err => {
                    console.error(err);
                    datosEncuesta2Total = [];
                    crearDashboardGeneral();
                }
            });
        }

        // Función principal para cargar todos los datos por período
        function cargarDatosPorPeriodo(periodo) {
            periodoSeleccionado = periodo;

            // Mostrar indicador de carga
            $('#tablaEvaluacionBody').html('<tr><td colspan="15" class="text-center text-muted"><i class="fas fa-spinner fa-spin me-2"></i>Cargando datos del período ' + periodo + '...</td></tr>');

            // Cargar todos los datos
            cargarEmpleadosEncuesta035(periodo);
            cargarEncuesta2Total(periodo);
            cargarEvaluacionesTodosEmpleados(periodo);
            cargarDatosEncuesta1Total(periodo);
        }

        // Función para exportar a Excel
        $('#btnExportarExcel').on('click', function() {
            exportarTablaAExcel(false);
        });

        function exportarTablaAExcel(completo = false) {
            const tabla = document.getElementById('tablaEvaluacionNOM035');

            if (!tabla) {
                alert('No se encontró la tabla para exportar');
                return;
            }

            const tablaClone = tabla.cloneNode(true);
            $(tablaClone).find('.btn-descarga-individual, .btn').remove();

            const style = `
            <style>
                th { background-color: #2c3e50; color: white; font-weight: bold; border: 1px solid #ccc; }
                td { border: 1px solid #ccc; padding: 5px; }
                table { border-collapse: collapse; width: 100%; }
                .nivel-Nulo { background-color: #28a745; color: white; }
                .nivel-Bajo { background-color: #8bc34a; color: white; }
                .nivel-Medio { background-color: #ffc107; color: #333; }
                .nivel-Alto { background-color: #fd7e14; color: white; }
                .nivel-MuyAlto { background-color: #dc3545; color: white; }
            </style>
            `;

            const contenido = `
            <html>
                <head>
                    <meta charset="UTF-8">
                    <title>Evaluación NOM-035 Empleados - Período ${periodoSeleccionado}</title>
                    ${style}
                </head>
                <body>
                    <h2>Evaluación NOM-035 - Reporte de Empleados</h2>
                    <p>Período: ${periodoSeleccionado}</p>
                    <p>Fecha de exportación: ${new Date().toLocaleString()}</p>
                    <p>Total de empleados evaluados: ${$('#tablaEvaluacionBody tr').length}</p>
                    ${tablaClone.outerHTML}
                    <hr>
                    <small>Niveles: N=Nulo, B=Bajo, M=Medio, A=Alto, MA=Muy Alto</small>
                </body>
            </html>
            `;

            const blob = new Blob([contenido], {
                type: 'application/vnd.ms-excel'
            });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            const fecha = new Date().toISOString().slice(0, 19).replace(/:/g, '-');

            link.href = url;
            link.download = `Evaluacion_NOM035_Periodo${periodoSeleccionado}_${fecha}.xls`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        }

        // Inicialización del DataGrid
        $('#userTable').datagrid({
            singleSelect: true,
            onSelect: function(index, row) {
                let employeeId = row.employee_number_id;
                $('#editID').val(employeeId);
                $('#editName').val(row.name);
                if (row.change_type) {
                    $('#divEstado').show();
                    $('#emp_change').val(row.change_type);
                } else $('#divEstado').hide();
                $('#editHireDate').val(row.hire_date);
                $('#editGenre').val(row.genre_wname);
                $('#editRole').val(row.role_wname);
                $('#editDepartment').val(row.department);
                $('#editSupervisor').val(row.supervisor);
                $('#editForm').prop('hidden', false);
                $('#resultadosConsultas').show();
                $('#loadingConsultas').show();
                $('#resultadoEncuesta1').html('');
                $('#resultadoEncuesta2').html('');
                consultarEncuesta1(employeeId);
                consultarEncuesta2(employeeId, () => consultarEventosTraumaticos(employeeId));
            },
            onUnselect: () => {
                $('#editForm').prop('hidden', true);
                limpiarResultados();
            }
        });

        // Eventos de descarga
        document.getElementById('btnDescargarTodas')?.addEventListener('click', descargarTodasGraficas);
        document.getElementById('btnDescargarGraficasEmpleados')?.addEventListener('click', descargarGraficasEmpleados);
        document.getElementById('btnDescargarDashboard')?.addEventListener('click', descargarDashboard);

        // Carga de departamentos
        $.ajax({
            url: 'index.php?c=empleados&m=consultarDepartamentos',
            type: 'POST',
            dataType: 'json',
            success: resp => {
                if (!resp.error) {
                    let sel = $('#editRole');
                    sel.empty().append('<option value=""></option>');
                    $.each(resp.departamentos, (i, d) => {
                        sel.append('<option value="' + d.role_id + '">' + d.name + '</option>');
                    });
                }
            }
        });

        // Inicialización con período 1
        $(document).ready(function() {
            cargarDatosPorPeriodo(1);

            // Configurar el estilo de la columna estado
            let dg = $('#userTable');
            let estadoCol = dg.datagrid('getColumnOption', 'estado');
            estadoCol.styler = function(value) {
                return value === 'ACTIVO' ? 'background-color:#28a745; color:white; font-weight:bold;' :
                    (value === 'BAJA' ? 'background-color:#dc3545; color:white; font-weight:bold;' : '');
            };
            dg.datagrid('reload');
        });

        // Cargar Bootstrap si no está disponible
        if (typeof bootstrap === 'undefined') {
            let script = document.createElement('script');
            script.src = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js';
            document.head.appendChild(script);
        }
    </script>

    <script src="assets/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>