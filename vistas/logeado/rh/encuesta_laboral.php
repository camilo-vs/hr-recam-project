<body>
    <div class="container-fluid py-4">
        <!-- Título y filtros -->
        <div class="row mb-4">
            <div class="col-md-12 text-center">
                <h2 class="mb-0">Panel de Encuestas de Clima Laboral</h2>
                <p class="text-muted">Administra y monitorea las encuestas de tu organización</p>
            </div>
        </div>

        <!-- Tarjetas de resumen -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card dashboard-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title text-muted">Encuestas Activas</h5>
                                <h2 class="stat-number" id="encuestas-activas">0</h2>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-clipboard-data text-primary" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                        <p class="card-text"><small class="text-muted" id="encuestas-activas-trend">Cargando...</small>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card dashboard-card success h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title text-muted">Tasa de Participación</h5>
                                <h2 class="stat-number" id="tasa-participacion">0%</h2>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-people text-success" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                        <p class="card-text"><small class="text-muted" id="tasa-participacion-trend">Cargando...</small>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card dashboard-card warning h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title text-muted">Satisfacción General</h5>
                                <h2 class="stat-number" id="satisfaccion-general">0/5</h2>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-graph-up text-warning" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                        <p class="card-text"><small class="text-muted"
                                id="satisfaccion-general-trend">Cargando...</small></p>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card dashboard-card danger h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title text-muted">Módulos con Baja Calificación</h5>
                                <h2 class="stat-number" id="areas-mejora">0</h2>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-exclamation-triangle text-danger" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                        <p class="card-text"><small class="text-muted" id="areas-mejora-trend">Cargando...</small></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráficos y contenido principal -->
        <div class="row">
            <!-- Columna izquierda: Gráficos y estadísticas -->
            <div class="col-lg-8">
                <!-- Pestañas de navegación -->
                <ul class="nav nav-tabs mb-4" id="dashboardTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="overview-tab" data-bs-toggle="tab"
                            data-bs-target="#overview" type="button" role="tab">Resumen</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="surveys-tab" data-bs-toggle="tab" data-bs-target="#surveys"
                            type="button" role="tab">Encuestas</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="modules-tab" data-bs-toggle="tab" data-bs-target="#modules"
                            type="button" role="tab">Módulos</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="reports-tab" data-bs-toggle="tab" data-bs-target="#reports"
                            type="button" role="tab">Reportes</button>
                    </li>
                </ul>

                <!-- Contenido de las pestañas -->
                <div class="tab-content" id="dashboardTabsContent">
                    <!-- Pestaña de Resumen -->
                    <div class="tab-pane fade show active" id="overview" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="chart-container h-100">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0">Satisfacción por Módulo</h5>
                                        <button class="btn btn-sm btn-outline-primary" onclick="descargarGrafica('satisfactionByDepartmentChart', 'satisfaccion_por_modulo')">
                                            <i class="bi bi-download"></i> Descargar
                                        </button>
                                    </div>
                                    <canvas id="satisfactionByDepartmentChart"></canvas>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <div class="chart-container h-100">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0">Tendencias de Participación</h5>
                                        <button class="btn btn-sm btn-outline-primary" onclick="descargarGrafica('participationTrendsChart', 'tendencias_participacion')">
                                            <i class="bi bi-download"></i> Descargar
                                        </button>
                                    </div>
                                    <canvas id="participationTrendsChart"></canvas>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="chart-container">
                                    <h5 class="mb-3">Encuestas Recientes</h5>
                                    <div class="table-responsive">
                                        <table class="table table-hover" id="recentSurveysTable">
                                            <thead>
                                                <tr>
                                                    <th>Nombre de Encuesta</th>
                                                    <th>Fecha de Inicio</th>
                                                    <th>Fecha de Fin</th>
                                                    <th>Participación</th>
                                                    <th>Estado</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Los datos se cargarán dinámicamente -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pestaña de Encuestas -->
                    <div class="tab-pane fade" id="surveys" role="tabpanel">
                        <div class="chart-container">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="mb-0">Todas las Encuestas</h5>
                                <button class="btn btn-primary" data-bs-toggle="modal" onclick="modalNuevaEncuesta()">
                                    <i class="bi bi-plus-circle"></i> Crear Nueva Encuesta
                                </button>
                            </div>

                            <div class="row" id="surveysContainer">
                                <!-- Las tarjetas de encuestas se cargarán dinámicamente -->
                            </div>
                        </div>
                    </div>

                    <!-- Pestaña de Reportes -->
                    <div class="tab-pane fade" id="reports" role="tabpanel">
                        <div class="chart-container">
                            <h5 class="mb-4">Reportes y Análisis</h5>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">Reporte de Satisfacción General</h5>
                                            <p class="card-text">Análisis detallado de los niveles de satisfacción por
                                                módulo y factores clave.</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">Generado: 15/06/2023</small>
                                                <button class="btn btn-primary btn-sm">Descargar PDF</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">Análisis de Tendencias</h5>
                                            <p class="card-text">Comparativa de resultados con encuestas anteriores y
                                                evolución de indicadores.</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">Generado: 10/06/2023</small>
                                                <button class="btn btn-primary btn-sm">Descargar PDF</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <h6 class="mb-3">Generar Nuevo Reporte</h6>
                                    <div class="card">
                                        <div class="card-body">
                                            <form id="reportForm">
                                                <div class="row mb-3">
                                                    <div class="col-md-4">
                                                        <label for="reportType" class="form-label">Tipo de
                                                            Reporte</label>
                                                        <select class="form-select" id="reportType">
                                                            <option selected>Seleccionar tipo...</option>
                                                            <option>Reporte de Satisfacción General</option>
                                                            <option>Análisis por Módulo</option>
                                                            <option>Comparativa Histórica</option>
                                                            <option>Reporte de Áreas de Mejora</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="surveySelect" class="form-label">Encuesta</label>
                                                        <select class="form-select" id="surveySelect">
                                                            <!-- Las opciones se cargarán dinámicamente -->
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="dateRange" class="form-label">Rango de
                                                            Fechas</label>
                                                        <select class="form-select" id="dateRange">
                                                            <option selected>Últimos 30 días</option>
                                                            <option>Últimos 3 meses</option>
                                                            <option>Últimos 6 meses</option>
                                                            <option>Personalizado</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="d-grid">
                                                    <button type="submit" class="btn btn-primary">Generar
                                                        Reporte</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pestaña de Módulos -->
                    <div class="tab-pane fade" id="modules" role="tabpanel">
                        <div class="chart-container">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="mb-0">Módulos de Encuesta</h5>
                                <button class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#nuevoModuloModal">
                                    <i class="bi bi-plus-circle"></i> Nuevo Módulo
                                </button>
                            </div>

                            <div class="row" id="modulesContainer">
                                <!-- Los módulos se cargarán dinámicamente -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Columna derecha: Actividad reciente y áreas de mejora -->
            <div class="col-lg-4">
                <!-- Actividad Reciente -->
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Actividad Reciente</h5>
                    </div>
                    <div class="card-body" id="recentActivity">
                        <!-- La actividad reciente se cargará dinámicamente -->
                    </div>
                </div>

                <!-- Áreas de Mejora -->
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Áreas de Mejora</h5>
                    </div>
                    <div class="card-body" id="improvementAreas">
                        <!-- Las áreas de mejora se cargarán dinámicamente -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Nueva Encuesta -->
    <div class="modal fade" id="nuevaEncuestaModal" tabindex="-1" aria-labelledby="nuevaEncuestaModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="nuevaEncuestaModalLabel">Crear Nueva Encuesta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="alertContainer"></div>
                    <form id="nuevaEncuestaForm">
                        <div class="mb-3">
                            <label for="nombrePeriodo" class="form-label">Nombre del Periodo</label>
                            <input type="text" class="form-control" id="nombrePeriodo" required>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="fechaInicio" class="form-label">Fecha de Inicio</label>
                                <input type="date" class="form-control" id="fechaInicio" required>
                            </div>
                            <div class="col-md-6">
                                <label for="fechaFin" class="form-label">Fecha de Fin</label>
                                <input type="date" class="form-control" id="fechaFin" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="estadoEncuesta" class="form-label">Estado</label>
                            <select class="form-select" id="estadoEncuesta" required>
                                <option value="planificado">Planificado</option>
                                <option value="activo">Activo</option>
                                <option value="completado">Completado</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Módulos a Incluir</label>
                            <div id="modulosContainer">
                                <!-- Los módulos se cargarán dinámicamente -->
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="guardarEncuesta">Guardar Encuesta</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Nuevo Módulo -->
    <div class="modal fade" id="nuevoModuloModal" tabindex="-1" aria-labelledby="nuevoModuloModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="nuevoModuloModalLabel">Crear Nuevo Módulo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="nuevoModuloForm">
                        <div class="mb-3">
                            <label for="nombreModulo" class="form-label">Nombre del Módulo</label>
                            <input type="text" class="form-control" id="nombreModulo" required>
                        </div>
                        <div class="mb-3">
                            <label for="descripcionModulo" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcionModulo" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="ordenModulo" class="form-label">Orden</label>
                            <input type="number" class="form-control" id="ordenModulo" min="0" value="0">
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="activoModulo" checked>
                            <label class="form-check-label" for="activoModulo">Activo</label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button id="cerrarModal_nuevoModuloModal" type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="guardarModulo">Guardar Módulo</button>
                </div>
            </div>
        </div>
    </div>

    <div id="preguntasModal" class="easyui-dialog" title="Preguntas del módulo"
        style="width:800px;height:500px;padding:10px;" data-options="
        closed:true,
        modal:true,
        iconCls:'icon-search',
        buttons:'#dlg-buttons-preguntas'
     ">

        <div style="margin-bottom:10px;">
            <input id="id_modulo_select" type="hidden">
            <h4 id="preguntasModuloLabel" style="margin:0;font-weight:bold;"></h4>
        </div>

        <!-- Toolbar con botones -->
        <div id="toolbar-preguntas" style="padding:5px;">
            <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-add" plain="true"
                onclick="nuevaPregunta()">Nueva Pregunta</a>
            <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-edit" plain="true"
                onclick="editarPregunta()">Editar</a>
            <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-remove" plain="true"
                onclick="eliminarPregunta()">Eliminar</a>
        </div>

        <table id="preguntasTable" class="easyui-datagrid" style="width:100%;height:360px;" data-options="
        singleSelect:true,
        collapsible:true,
        fitColumns:true,
        toolbar:'#toolbar-preguntas',
        rownumbers:true,
        idField:'id_pregunta'
    ">
            <thead>
                <tr>
                    <th data-options="field:'id_pregunta',width:10,hidden:true">ID</th>
                    <th data-options="field:'texto_pregunta',width:70">Pregunta</th>
                    <th data-options="field:'tipo_respuesta',width:15,align:'center'">Tipo respuesta</th>
                    <th data-options="field:'orden',width:15,align:'center'">Orden</th>
                </tr>
            </thead>
        </table>

    </div>

    <!-- Botones del diálogo -->
    <div id="dlg-buttons-preguntas">
        <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel"
            onclick="cerrarPreguntasModal()">Cerrar</a>
    </div>

    <!-- Diálogo para nueva/editar pregunta -->
    <div id="preguntaDialog" class="easyui-dialog" title="Nueva Pregunta" style="width:500px;height:430px;padding:10px"
        data-options="
            closed:true,
            modal:true,
            iconCls:'icon-edit',
            buttons:'#dlg-buttons-pregunta'
        ">
        <form id="preguntaForm" method="post">
            <input type="hidden" id="id_pregunta" name="id_pregunta">
            <input type="hidden" id="id_modulo" name="id_modulo">

            <div style="margin-bottom:10px">
                <label for="texto_pregunta" style="display:block;margin-bottom:5px;font-weight:bold;">Pregunta:</label>
                <textarea id="texto_pregunta" name="texto_pregunta" class="easyui-validatebox"
                    data-options="required:true,validType:'length[1,500]'"
                    style="width:100%;height:80px;padding:5px;"></textarea>
            </div>

            <div style="margin-bottom:10px">
                <label for="tipo_respuesta" style="display:block;margin-bottom:5px;font-weight:bold;">Tipo de
                    Respuesta:</label>
                <select id="tipo_respuesta" name="tipo_respuesta" class="easyui-combobox"
                    data-options="required:true,editable:false,panelHeight: 'auto'" style="width:100%;">
                    <option value="escala_1_5">Escala 1-5</option>
                    <option value="si_no">Sí/No</option>
                    <option value="texto">Texto Libre</option>
                </select>
            </div>

            <div style="margin-bottom:10px">
                <label for="orden" style="display:block;margin-bottom:5px;font-weight:bold;">Orden:</label>
                <input id="orden" name="orden" class="easyui-numberbox" data-options="min:0,precision:0" value="0"
                    style="width:100%;">
            </div>

            <div style="margin-bottom:10px">
                <label for="activa" style="display:block;margin-bottom:5px;font-weight:bold;">Estado:</label>
                <select id="activa" name="activa" class="easyui-combobox"
                    data-options="editable:false,panelHeight: 'auto'" style="width:100%;">
                    <option value="1">Activa</option>
                    <option value="0">Inactiva</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Botones del diálogo de pregunta -->
    <div id="dlg-buttons-pregunta">
        <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-ok" onclick="guardarPregunta()">Guardar</a>
        <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel"
            onclick="cerrarPreguntaDialog()">Cancelar</a>
    </div>

    <!-- Modal para Editar Módulo -->
    <div class="modal fade" id="editarModuloModal" tabindex="-1" aria-labelledby="editarModuloModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editarModuloModalLabel">Editar Módulo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editarModuloForm">
                        <input type="hidden" id="editar_id_modulo" name="id_modulo">
                        <div class="mb-3">
                            <label for="editar_nombre_modulo" class="form-label">Nombre del Módulo</label>
                            <input type="text" class="form-control" id="editar_nombre_modulo" required>
                        </div>
                        <div class="mb-3">
                            <label for="editar_descripcion_modulo" class="form-label">Descripción</label>
                            <textarea class="form-control" id="editar_descripcion_modulo" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="editar_orden_modulo" class="form-label">Orden</label>
                            <input type="number" class="form-control" id="editar_orden_modulo" min="0" value="0">
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="editar_activo_modulo">
                            <label class="form-check-label" for="editar_activo_modulo">Activo</label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button id="cerrarModal_editarModuloModal" type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="actualizarModulo">Actualizar Módulo</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="resultadosEncuestaModal" tabindex="-1" aria-labelledby="resultadosEncuestaModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="resultadosEncuestaModalLabel">Resultados de Encuesta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Contenido dinámico de resultados -->
                    <div id="resultadosContainer">
                        <!-- Se cargará dinámicamente -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="exportarResultados">
                        <i class="bi bi-download"></i> Exportar PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Almacenar instancias de gráficos para poder descargarlas
        window.charts = {};

        // Función para descargar gráfica como PNG
        function descargarGrafica(chartId, nombreArchivo) {
            const canvas = document.getElementById(chartId);
            if (!canvas) {
                console.error('No se encontró el canvas:', chartId);
                return;
            }
            
            // Crear un enlace temporal para descargar
            const enlace = document.createElement('a');
            enlace.download = `${nombreArchivo}_${new Date().toISOString().slice(0,19).replace(/:/g, '-')}.png`;
            enlace.href = canvas.toDataURL('image/png');
            enlace.click();
        }

        // Función para descargar gráfica de una pregunta específica
        function descargarGraficaPregunta(preguntaId, nombrePregunta) {
            const canvas = document.getElementById(`chart_pregunta_${preguntaId}`);
            if (!canvas) {
                console.error('No se encontró el canvas para la pregunta:', preguntaId);
                return;
            }
            
            const nombreLimpio = nombrePregunta.substring(0, 50).replace(/[^a-z0-9]/gi, '_');
            const enlace = document.createElement('a');
            enlace.download = `pregunta_${nombreLimpio}_${new Date().toISOString().slice(0,19).replace(/:/g, '-')}.png`;
            enlace.href = canvas.toDataURL('image/png');
            enlace.click();
        }

        // Función para descargar todas las gráficas del dashboard
        function descargarTodasGraficas() {
            const graficas = [
                { id: 'satisfactionByDepartmentChart', nombre: 'satisfaccion_por_modulo' },
                { id: 'participationTrendsChart', nombre: 'tendencias_participacion' }
            ];
            
            graficas.forEach(grafica => {
                setTimeout(() => {
                    descargarGrafica(grafica.id, grafica.nombre);
                }, 500);
            });
        }

        // Función para obtener la etiqueta descriptiva del valor
        function getEtiquetaEscala(valor) {
            const etiquetas = {
                1: 'Totalmente en desacuerdo',
                2: 'Parcialmente en desacuerdo',
                3: 'Indiferente',
                4: 'Parcialmente de acuerdo',
                5: 'Totalmente de acuerdo'
            };
            return etiquetas[valor] || valor;
        }

        // Función para cargar estadísticas del dashboard
        function cargarEstadisticasDashboard() {
            $.ajax({
                url: 'index.php?c=encuestas&m=obtenerEstadisticasDashboard_ClimaLaboral',
                type: 'POST',
                dataType: 'json',
                cache: false,
                success: function (respuesta) {
                    if (respuesta.error) {
                        console.error('Error al cargar estadísticas:', respuesta.msg);
                        return;
                    }

                    const stats = respuesta.estadisticas;

                    // Actualizar tarjetas de estadísticas
                    document.getElementById('encuestas-activas').textContent = stats.encuestas_activas || 0;
                    document.getElementById('tasa-participacion').textContent = (stats.tasa_participacion || 0) + '%';
                    document.getElementById('satisfaccion-general').textContent = (stats.satisfaccion_general || 0) + '/5';
                    document.getElementById('areas-mejora').textContent = stats.modulos_baja_calificacion || 0;

                    // Actualizar tendencias
                    actualizarTendencias(stats);
                },
                error: function (xhr, status, error) {
                    console.error('Error al cargar estadísticas:', error);
                }
            });
        }

        // Función para actualizar las tendencias
        function actualizarTendencias(stats) {
            // Encuestas activas
            const trendEncuestas = document.getElementById('encuestas-activas-trend');
            if (stats.tendencia_encuestas > 0) {
                trendEncuestas.innerHTML = `<span class="text-success">+${stats.tendencia_encuestas} desde el mes pasado</span>`;
            } else if (stats.tendencia_encuestas < 0) {
                trendEncuestas.innerHTML = `<span class="text-danger">${stats.tendencia_encuestas} desde el mes pasado</span>`;
            } else {
                trendEncuestas.innerHTML = `<span class="text-muted">Sin cambios desde el mes pasado</span>`;
            }

            // Tasa de participación
            const trendParticipacion = document.getElementById('tasa-participacion-trend');
            if (stats.tendencia_participacion > 0) {
                trendParticipacion.innerHTML = `<span class="text-success">+${stats.tendencia_participacion}% desde la última encuesta</span>`;
            } else if (stats.tendencia_participacion < 0) {
                trendParticipacion.innerHTML = `<span class="text-danger">${stats.tendencia_participacion}% desde la última encuesta</span>`;
            } else {
                trendParticipacion.innerHTML = `<span class="text-muted">Sin cambios desde la última encuesta</span>`;
            }

            // Satisfacción general
            const trendSatisfaccion = document.getElementById('satisfaccion-general-trend');
            if (stats.tendencia_satisfaccion > 0) {
                trendSatisfaccion.innerHTML = `<span class="text-success">+${stats.tendencia_satisfaccion} desde el último trimestre</span>`;
            } else if (stats.tendencia_satisfaccion < 0) {
                trendSatisfaccion.innerHTML = `<span class="text-danger">${stats.tendencia_satisfaccion} desde el último trimestre</span>`;
            } else {
                trendSatisfaccion.innerHTML = `<span class="text-muted">Sin cambios desde el último trimestre</span>`;
            }

            // Módulos con baja calificación
            const trendAreas = document.getElementById('areas-mejora-trend');
            if (stats.tendencia_modulos_baja < 0) {
                trendAreas.innerHTML = `<span class="text-success">${stats.tendencia_modulos_baja} desde el último mes</span>`;
            } else if (stats.tendencia_modulos_baja > 0) {
                trendAreas.innerHTML = `<span class="text-danger">+${stats.tendencia_modulos_baja} desde el último mes</span>`;
            } else {
                trendAreas.innerHTML = `<span class="text-muted">Sin cambios desde el último mes</span>`;
            }
        }

        // Función para cargar gráficos con datos reales
        function inicializarGraficos() {
            cargarGraficoSatisfaccionModulos();
            cargarGraficoTendenciasParticipacion();
        }

        // Función para cargar gráfico de satisfacción por módulo
        function cargarGraficoSatisfaccionModulos() {
            $.ajax({
                url: 'index.php?c=encuestas&m=obtenerSatisfaccionModulos_ClimaLaboral',
                type: 'POST',
                dataType: 'json',
                cache: false,
                success: function (respuesta) {
                    if (respuesta.error) {
                        console.error('Error al cargar datos de módulos:', respuesta.msg);
                        return;
                    }

                    const datos = respuesta.datos;
                    const labels = datos.map(item => item.nombre_modulo);
                    const valores = datos.map(item => parseFloat(item.promedio_satisfaccion) || 0);

                    const satisfactionCtx = document.getElementById('satisfactionByDepartmentChart').getContext('2d');
                    window.charts.satisfactionByDepartmentChart = new Chart(satisfactionCtx, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Satisfacción (1-5)',
                                data: valores,
                                backgroundColor: valores.map(valor => {
                                    if (valor >= 4) return 'rgba(40, 167, 69, 0.7)';
                                    if (valor >= 3) return 'rgba(255, 193, 7, 0.7)';
                                    return 'rgba(220, 53, 69, 0.7)';
                                }),
                                borderColor: valores.map(valor => {
                                    if (valor >= 4) return 'rgb(40, 167, 69)';
                                    if (valor >= 3) return 'rgb(255, 193, 7)';
                                    return 'rgb(220, 53, 69)';
                                }),
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    max: 5,
                                    title: {
                                        display: true,
                                        text: 'Puntuación de Satisfacción'
                                    }
                                },
                                x: {
                                    title: {
                                        display: true,
                                        text: 'Módulos'
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function (context) {
                                            return `Satisfacción: ${context.parsed.y}/5`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                },
                error: function (xhr, status, error) {
                    console.error('Error al cargar datos de módulos:', error);
                }
            });
        }

        // Función para cargar gráfico de tendencias de participación
        function cargarGraficoTendenciasParticipacion() {
            $.ajax({
                url: 'index.php?c=encuestas&m=obtenerTendenciasParticipacion_ClimaLaboral',
                type: 'POST',
                dataType: 'json',
                cache: false,
                success: function (respuesta) {
                    if (respuesta.error) {
                        console.error('Error al cargar tendencias de participación:', respuesta.msg);
                        return;
                    }

                    const datos = respuesta.datos;
                    const labels = datos.map(item => item.nombre_periodo);
                    const valores = datos.map(item => parseFloat(item.tasa_participacion) || 0);

                    const trendsCtx = document.getElementById('participationTrendsChart').getContext('2d');
                    window.charts.participationTrendsChart = new Chart(trendsCtx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Tasa de Participación (%)',
                                data: valores,
                                fill: false,
                                borderColor: 'rgb(75, 192, 192)',
                                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                tension: 0.1,
                                pointBackgroundColor: valores.map(valor => {
                                    if (valor >= 80) return 'rgb(40, 167, 69)';
                                    if (valor >= 60) return 'rgb(255, 193, 7)';
                                    return 'rgb(220, 53, 69)';
                                }),
                                pointBorderColor: '#fff',
                                pointBorderWidth: 2,
                                pointRadius: 6
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    max: 100,
                                    title: {
                                        display: true,
                                        text: 'Tasa de Participación (%)'
                                    }
                                },
                                x: {
                                    title: {
                                        display: true,
                                        text: 'Periodos'
                                    }
                                }
                            },
                            plugins: {
                                tooltip: {
                                    callbacks: {
                                        label: function (context) {
                                            return `Participación: ${context.parsed.y}%`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                },
                error: function (xhr, status, error) {
                    console.error('Error al cargar tendencias de participación:', error);
                }
            });
        }

        // Función para cargar actividad reciente
        function cargarActividadReciente() {
            $.ajax({
                url: 'index.php?c=encuestas&m=obtenerActividadReciente_ClimaLaboral',
                type: 'POST',
                dataType: 'json',
                cache: false,
                success: function (respuesta) {
                    if (respuesta.error) {
                        console.error('Error al cargar actividad reciente:', respuesta.msg);
                        return;
                    }

                    const container = document.getElementById('recentActivity');
                    container.innerHTML = '';

                    if (!respuesta.actividades || respuesta.actividades.length === 0) {
                        container.innerHTML = `
                            <div class="text-center text-muted">
                                <i class="bi bi-info-circle"></i>
                                <p class="mb-0">No hay actividad reciente</p>
                            </div>
                        `;
                        return;
                    }

                    respuesta.actividades.forEach(actividad => {
                        const div = document.createElement('div');
                        div.className = 'd-flex mb-3';

                        let icono = '';
                        let color = '';

                        switch (actividad.tipo) {
                            case 'encuesta_creada':
                                icono = 'bi-plus-circle-fill';
                                color = 'text-primary';
                                break;
                            case 'encuesta_completada':
                                icono = 'bi-check-circle-fill';
                                color = 'text-success';
                                break;
                            case 'respuesta_recibida':
                                icono = 'bi-person-fill';
                                color = 'text-info';
                                break;
                            default:
                                icono = 'bi-clock-fill';
                                color = 'text-secondary';
                        }

                        div.innerHTML = `
                            <div class="flex-shrink-0">
                                <i class="${icono} ${color}"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-0">${actividad.descripcion}</p>
                                <small class="text-muted">${actividad.tiempo_transcurrido}</small>
                            </div>
                        `;
                        container.appendChild(div);
                    });
                },
                error: function (xhr, status, error) {
                    console.error('Error al cargar actividad reciente:', error);
                }
            });
        }

        // Función para cargar áreas de mejora (módulos con baja calificación)
        function cargarAreasMejora() {
            $.ajax({
                url: 'index.php?c=encuestas&m=obtenerAreasMejora_ClimaLaboral',
                type: 'POST',
                dataType: 'json',
                cache: false,
                success: function (respuesta) {
                    if (respuesta.error) {
                        console.error('Error al cargar áreas de mejora:', respuesta.msg);
                        return;
                    }

                    const container = document.getElementById('improvementAreas');
                    container.innerHTML = '';

                    if (!respuesta.areas_mejora || respuesta.areas_mejora.length === 0) {
                        container.innerHTML = `
                            <div class="alert alert-success text-center">
                                <i class="bi bi-check-circle"></i>
                                <p class="mb-0">¡Excelente! Todos los módulos tienen buena calificación</p>
                            </div>
                        `;
                        return;
                    }

                    respuesta.areas_mejora.forEach(area => {
                        const div = document.createElement('div');
                        div.className = 'mb-3';

                        const porcentaje = ((parseFloat(area.promedio) / 5) * 100);
                        const nivel = parseFloat(area.promedio) < 3 ? 'danger' : 'warning';

                        div.innerHTML = `
                            <h6 class="text-${nivel}">${area.nombre_modulo}</h6>
                            <p class="small text-muted">Puntuación: ${parseFloat(area.promedio).toFixed(1)}/5</p>
                            <div class="progress mb-2" style="height: 8px;">
                                <div class="progress-bar bg-${nivel}" style="width: ${porcentaje}%"></div>
                            </div>
                            <p class="small text-muted">${area.total_respuestas} respuestas analizadas</p>
                        `;
                        container.appendChild(div);
                    });

                    // Agregar botón para ver detalles
                    const btn = document.createElement('button');
                    btn.className = 'btn btn-outline-primary btn-sm w-100 mt-2';
                    btn.textContent = 'Ver Plan de Mejora';
                    btn.onclick = function () {
                        $.messager.alert('Información', 'Funcionalidad de plan de mejora en desarrollo', 'info');
                    };
                    container.appendChild(btn);
                },
                error: function (xhr, status, error) {
                    console.error('Error al cargar áreas de mejora:', error);
                }
            });
        }

        // ========== FUNCIONES EXISTENTES ==========

        function modalNuevaEncuesta() {
            $.ajax({
                url: 'index.php?c=encuestas&m=consultarModulos_ClimaLaboral',
                type: 'POST',
                dataType: 'json',
                cache: false,
                success: function (respuesta) {
                    if (respuesta.error) {
                        console.error('Error al cargar módulos:', respuesta.msg);
                        return;
                    }

                    renderizarModulosNuevaEncuesta(respuesta.registros);

                    document.getElementById('nuevaEncuestaForm').reset();
                    document.getElementById('nuevaEncuestaModalLabel').textContent = 'Crear Nueva Encuesta';
                    document.getElementById('guardarEncuesta').textContent = 'Guardar Encuesta';
                    document.getElementById('guardarEncuesta').removeAttribute('data-id-encuesta');

                    var modal = new bootstrap.Modal(document.getElementById('nuevaEncuestaModal'));
                    modal.show();
                },
                error: function (xhr, status, error) {
                    console.error('Error en la petición AJAX:', error);
                    const container = document.getElementById('modulosContainer');
                    container.innerHTML = `
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                    Error al cargar los módulos. Por favor, intente nuevamente.
                </div>
            `;
                }
            });
        }

        function renderizarModulosNuevaEncuesta(modulos) {
            const container = document.getElementById('modulosContainer');
            container.innerHTML = '';

            if (!modulos || modulos.length === 0) {
                container.innerHTML = `
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                No hay módulos disponibles. Crea algunos módulos primero.
            </div>
        `;
                return;
            }

            const modulosActivos = modulos.filter(modulo => modulo.activo === '1' && parseInt(modulo.total_preguntas) > 0);

            if (modulosActivos.length === 0) {
                container.innerHTML = `
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i>
                No hay módulos activos disponibles.
            </div>
        `;
                return;
            }

            modulosActivos.forEach(modulo => {
                const div = document.createElement('div');
                div.className = 'form-check mb-3';
                div.innerHTML = `
            <input class="form-check-input modulo-checkbox" 
                   type="checkbox" 
                   value="${modulo.id_modulo}" 
                   id="modulo-${modulo.id_modulo}" 
                   data-nombre="${modulo.nombre_modulo}">
            <label class="form-check-label" for="modulo-${modulo.id_modulo}">
                <strong>${modulo.nombre_modulo}</strong>
                ${modulo.descripcion ? `<br><small class="text-muted">${modulo.descripcion}</small>` : ''}
                <br><small class="text-muted">Orden: ${modulo.orden} - Preguntas: ${modulo.total_preguntas}</small>
            </label>
        `;
                container.appendChild(div);
            });
        }

        function cargarEncuestasRecientes() {
            $.ajax({
                url: 'index.php?c=encuestas&m=consultarEncuestas_ClimaLaboral',
                type: 'POST',
                dataType: 'json',
                cache: false,
                success: function (respuesta) {
                    if (respuesta.error) {
                        console.error('Error al cargar encuestas:', respuesta.msg);
                        return;
                    }

                    if (!respuesta.registros || respuesta.registros.length === 0) {
                        return;
                    }

                    const tbody = document.querySelector('#recentSurveysTable tbody');
                    tbody.innerHTML = '';

                    respuesta.registros.forEach(encuesta => {
                        const participacion = Math.floor(Math.random() * 30) + 70;

                        let estadoClass, estadoText;
                        switch (encuesta.estado) {
                            case 'activo':
                                estadoClass = 'bg-success';
                                estadoText = 'Activa';
                                break;
                            case 'completado':
                                estadoClass = 'bg-secondary';
                                estadoText = 'Completada';
                                break;
                            case 'planificado':
                                estadoClass = 'bg-warning';
                                estadoText = 'Planificada';
                                break;
                            default:
                                estadoClass = 'bg-secondary';
                                estadoText = encuesta.estado;
                        }

                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                    <td>${encuesta.nombre_periodo}</td>
                    <td>${formatearFecha(encuesta.fecha_inicio)}</td>
                    <td>${formatearFecha(encuesta.fecha_fin)}</td>
                    <td>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: ${participacion}%"></div>
                        </div>
                        <small>${participacion}%</small>
                    </td>
                    <td><span class="badge ${estadoClass}">${estadoText}</span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" onclick="verResultados(${encuesta.id_periodo},'${encuesta.nombre_periodo}')"><i class="bi bi-eye"></i></button>
                        <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-download"></i></button>
                    </td>
                `;
                        tbody.appendChild(tr);
                    });
                },
                error: function (xhr, status, error) {
                    console.error('Error en la petición AJAX:', error);
                }
            });
        }

        function cargarTarjetasEncuestas() {
            $.ajax({
                url: 'index.php?c=encuestas&m=consultarEncuestas_ClimaLaboral',
                type: 'POST',
                dataType: 'json',
                cache: false,
                success: function (respuesta) {
                    if (respuesta.error) {
                        console.error('Error al cargar encuestas:', respuesta.msg);
                        return;
                    }

                    if (!respuesta.registros || respuesta.registros.length === 0) {
                        return;
                    }

                    const container = document.getElementById('surveysContainer');
                    container.innerHTML = '';

                    respuesta.registros.forEach(encuesta => {
                        let estadoClass, estadoText;
                        switch (encuesta.estado) {
                            case 'activo':
                                estadoClass = 'bg-success';
                                estadoText = 'Activa';
                                break;
                            case 'completado':
                                estadoClass = 'bg-secondary';
                                estadoText = 'Completada';
                                break;
                            case 'planificado':
                                estadoClass = 'bg-warning';
                                estadoText = 'Planificada';
                                break;
                            default:
                                estadoClass = 'bg-secondary';
                                estadoText = encuesta.estado;
                        }

                        const col = document.createElement('div');
                        col.className = 'col-md-4 mb-4';
                        col.innerHTML = `
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <h5 class="card-title">${encuesta.nombre_periodo}</h5>
                                <span class="badge ${estadoClass}">${estadoText}</span>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted">Periodo: ${encuesta.fecha_inicio} - ${encuesta.fecha_fin}</small>
                            </div>
                            <div class="d-grid gap-2">
                                <a class="btn btn-outline-primary btn-sm" onclick="verResultados(${encuesta.id_periodo},'${encuesta.nombre_periodo}')" >Ver Resultados</a>
                                <button class="btn btn-outline-secondary btn-sm" onclick="editarEncuesta(${encuesta.id_periodo})">Editar Encuesta</button>
                                <a class="btn btn-outline-warning btn-sm"  href="index.php?c=paginas&m=contestar_clima_laboral&id=${encuesta.id_periodo}" >Responder</a>
                            </div>
                        </div>
                    </div>
                `;
                        container.appendChild(col);
                    });
                },
                error: function (xhr, status, error) {
                    console.error('Error en la petición AJAX:', error);
                }
            });
        }

        function editarEncuesta(id_encuesta) {
            $.ajax({
                url: 'index.php?c=encuestas&m=consultarEncuestaPorId_ClimaLaboral',
                type: 'POST',
                dataType: 'json',
                data: { id_encuesta: id_encuesta },
                cache: false,
                success: function (respuesta) {
                    if (respuesta.error) {
                        $.messager.alert('Error', respuesta.msg, 'error');
                        return;
                    }

                    const encuesta = respuesta.registros[0];

                    document.getElementById('nombrePeriodo').value = encuesta.nombre_periodo;
                    document.getElementById('fechaInicio').value = encuesta.fecha_inicio;
                    document.getElementById('fechaFin').value = encuesta.fecha_fin;
                    document.getElementById('estadoEncuesta').value = encuesta.estado;

                    cargarModulosParaEdicion(encuesta.id_periodo);

                    document.getElementById('nuevaEncuestaModalLabel').textContent = 'Editar Encuesta';
                    document.getElementById('guardarEncuesta').textContent = 'Actualizar Encuesta';
                    document.getElementById('guardarEncuesta').setAttribute('data-id-encuesta', id_encuesta);

                    const modal = new bootstrap.Modal(document.getElementById('nuevaEncuestaModal'));
                    modal.show();
                },
                error: function (xhr, status, error) {
                    $.messager.alert('Error', 'Error al cargar la encuesta: ' + error, 'error');
                }
            });
        }

        function cargarModulosParaEdicion(id_encuesta) {
            $.ajax({
                url: 'index.php?c=encuestas&m=consultarModulos_ClimaLaboral',
                type: 'POST',
                dataType: 'json',
                cache: false,
                success: function (respuestaTodosModulos) {
                    if (respuestaTodosModulos.error) {
                        console.error('Error al cargar todos los módulos:', respuestaTodosModulos.msg);
                        return;
                    }

                    $.ajax({
                        url: 'index.php?c=encuestas&m=consultarModulosEncuesta_ClimaLaboral',
                        type: 'POST',
                        dataType: 'json',
                        data: { id_encuesta: id_encuesta },
                        cache: false,
                        success: function (respuestaModulosEncuesta) {
                            if (respuestaModulosEncuesta.error) {
                                console.error('Error al cargar módulos de la encuesta:', respuestaModulosEncuesta.msg);
                                return;
                            }

                            renderizarModulosParaEdicion(
                                respuestaTodosModulos.registros,
                                respuestaModulosEncuesta.registros
                            );
                        },
                        error: function (xhr, status, error) {
                            console.error('Error al cargar módulos de la encuesta:', error);
                        }
                    });
                },
                error: function (xhr, status, error) {
                    console.error('Error al cargar todos los módulos:', error);
                }
            });
        }

        function renderizarModulosParaEdicion(todosModulos, modulosEncuesta) {
            const container = document.getElementById('modulosContainer');
            container.innerHTML = '';

            if (!todosModulos || todosModulos.length === 0) {
                container.innerHTML = `
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                No hay módulos disponibles.
            </div>
        `;
                return;
            }

            const modulosSeleccionadosIds = modulosEncuesta.map(modulo => parseInt(modulo.id_modulo));

            const modulosActivos = todosModulos.filter(modulo =>
                modulo.activo === '1' && parseInt(modulo.total_preguntas) > 0
            );

            if (modulosActivos.length === 0) {
                container.innerHTML = `
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i>
                No hay módulos activos disponibles.
            </div>
        `;
                return;
            }

            modulosActivos.forEach(modulo => {
                const estaSeleccionado = modulosSeleccionadosIds.includes(parseInt(modulo.id_modulo));

                const div = document.createElement('div');
                div.className = 'form-check mb-3';
                div.innerHTML = `
            <input class="form-check-input modulo-checkbox" 
                   type="checkbox" 
                   value="${modulo.id_modulo}" 
                   id="modulo-${modulo.id_modulo}" 
                   data-nombre="${modulo.nombre_modulo}"
                   ${estaSeleccionado ? 'checked' : ''}>
            <label class="form-check-label" for="modulo-${modulo.id_modulo}">
                <strong>${modulo.nombre_modulo}</strong>
                ${modulo.descripcion ? `<br><small class="text-muted">${modulo.descripcion}</small>` : ''}
                <br><small class="text-muted">Orden: ${modulo.orden} - Preguntas: ${modulo.total_preguntas}</small>
            </label>
        `;
                container.appendChild(div);
            });
        }

        function cargarModulos(tipo = 'cards') {
            $.ajax({
                url: 'index.php?c=encuestas&m=consultarModulos_ClimaLaboral',
                type: 'POST',
                dataType: 'json',
                cache: false,
                success: function (respuesta) {
                    $.messager.progress('close');

                    if (respuesta.error) {
                        $.messager.alert('Error', respuesta.msg, 'error');
                        return;
                    }

                    window.modulos = respuesta.registros;

                    if (tipo === 'cards') {
                        renderizarModulosCards(respuesta.registros);
                    } else if (tipo === 'checkbox') {
                        renderizarModulosCheckbox(respuesta.registros);
                    }
                },
                error: function (xhr, status, error) {
                    $.messager.progress('close');
                    $.messager.alert('Error', 'Error al cargar los módulos: ' + error, 'error');
                    console.error('Error en la petición AJAX:', error);
                }
            });
        }

        function renderizarModulosCards(modulos) {
            const container = document.getElementById('modulesContainer');
            container.innerHTML = '';

            modulos.forEach(modulo => {
                const col = document.createElement('div');
                col.className = 'col-md-6 mb-4';
                col.innerHTML = `
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <h5 class="card-title">${modulo.nombre_modulo}</h5>
                        <span class="badge ${modulo.activo === '1' ? 'bg-success' : 'bg-secondary'}">
                            ${modulo.activo === '1' ? 'Activo' : 'Inactivo'}
                        </span>
                    </div>
                    <p class="card-text text-muted">${modulo.descripcion}</p>
                    <div class="mb-3">
                        <small class="text-muted">Orden: ${modulo.orden}</small>
                    </div>
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-primary btn-sm" onclick="verPreguntas(${modulo.id_modulo}, '${modulo.nombre_modulo}')">
                            Ver Preguntas
                        </button>
                        <button class="btn btn-outline-secondary btn-sm" onclick="editarModulo(${modulo.id_modulo})">
                            Editar Módulo
                        </button>
                    </div>
                </div>
            </div>
        `;
                container.appendChild(col);
            });
        }

        function renderizarModulosCheckbox(modulos) {
            const container = document.getElementById('modulosContainer');
            container.innerHTML = '';

            modulos.forEach(modulo => {
                const div = document.createElement('div');
                div.className = 'form-check mb-2';
                div.innerHTML = `
            <input class="form-check-input" type="checkbox" value="${modulo.id_modulo}" id="modulo-${modulo.id_modulo}" checked>
            <label class="form-check-label" for="modulo-${modulo.id_modulo}">
                ${modulo.nombre_modulo} - ${modulo.descripcion}
            </label>
        `;
                container.appendChild(div);
            });
        }

        function formatearFecha(fecha) {
            const date = new Date(fecha);
            return date.toLocaleDateString('es-ES');
        }

        document.getElementById('guardarEncuesta').addEventListener('click', function () {
            const idEncuesta = this.getAttribute('data-id-encuesta');
            const nombrePeriodo = document.getElementById('nombrePeriodo').value;
            const fechaInicio = document.getElementById('fechaInicio').value;
            const fechaFin = document.getElementById('fechaFin').value;
            const estado = document.getElementById('estadoEncuesta').value;
            const modulosSeleccionados = obtenerModulosSeleccionados();

            limpiarAlertas();

            if (!nombrePeriodo.trim()) {
                mostrarAlerta('warning', 'El nombre del periodo es obligatorio');
                return;
            }

            if (!fechaInicio || !fechaFin) {
                mostrarAlerta('warning', 'Las fechas de inicio y fin son obligatorias');
                return;
            }

            if (new Date(fechaInicio) > new Date(fechaFin)) {
                mostrarAlerta('warning', 'La fecha de inicio no puede ser posterior a la fecha de fin');
                return;
            }

            if (modulosSeleccionados.length === 0) {
                mostrarAlerta('warning', 'Debe seleccionar al menos un módulo');
                return;
            }

            const datosEncuesta = {
                nombre_periodo: nombrePeriodo,
                fecha_inicio: fechaInicio,
                fecha_fin: fechaFin,
                estado: estado,
                modulos: modulosSeleccionados.map(modulo => modulo.id_modulo)
            };

            if (idEncuesta) {
                datosEncuesta.id_encuesta = idEncuesta;
            }

            const url = idEncuesta ?
                'index.php?c=encuestas&m=actualizarPeriodoEncuesta_ClimaLaboral' :
                'index.php?c=encuestas&m=crearPeriodoEncuesta_ClimaLaboral';

            const mensajeExito = idEncuesta ?
                'Encuesta actualizada correctamente' :
                'Encuesta creada correctamente';

            $.ajax({
                url: url,
                type: 'POST',
                dataType: 'json',
                data: datosEncuesta,
                beforeSend: function () {
                    const boton = document.getElementById('guardarEncuesta');
                    boton.innerHTML = '<span class="spinner-border spinner-border-sm"></span> ' +
                        (idEncuesta ? 'Actualizando...' : 'Guardando...');
                    boton.disabled = true;
                },
                success: function (respuesta) {
                    const boton = document.getElementById('guardarEncuesta');
                    boton.innerHTML = idEncuesta ? 'Actualizar Encuesta' : 'Guardar Encuesta';
                    boton.disabled = false;

                    if (respuesta.error) {
                        mostrarAlerta('danger', respuesta.msg);
                    } else {
                        if (respuesta.creado || respuesta.actualizado) {
                            mostrarAlerta('success', mensajeExito);

                            setTimeout(() => {
                                const modal = bootstrap.Modal.getInstance(document.getElementById('nuevaEncuestaModal'));
                                modal.hide();

                                document.getElementById('nuevaEncuestaForm').reset();
                                document.getElementById('nuevaEncuestaModalLabel').textContent = 'Crear Nueva Encuesta';
                                document.getElementById('guardarEncuesta').textContent = 'Guardar Encuesta';
                                document.getElementById('guardarEncuesta').removeAttribute('data-id-encuesta');

                                cargarEncuestasRecientes();
                                cargarTarjetasEncuestas();
                            }, 1500);
                        } else {
                            mostrarAlerta('danger', respuesta.msg);
                        }
                    }
                },
                error: function (xhr, status, error) {
                    const boton = document.getElementById('guardarEncuesta');
                    boton.innerHTML = idEncuesta ? 'Actualizar Encuesta' : 'Guardar Encuesta';
                    boton.disabled = false;

                    mostrarAlerta('danger', 'Error al ' + (idEncuesta ? 'actualizar' : 'crear') + ' la encuesta: ' + error);
                }
            });
        });

        function obtenerModulosSeleccionados() {
            const modulosSeleccionados = [];
            const checkboxes = document.querySelectorAll('.modulo-checkbox:checked');

            checkboxes.forEach(checkbox => {
                modulosSeleccionados.push({
                    id_modulo: checkbox.value,
                    nombre: checkbox.getAttribute('data-nombre')
                });
            });

            return modulosSeleccionados;
        }

        function mostrarAlerta(tipo, mensaje) {
            const alertContainer = document.getElementById('alertContainer');

            const alertHTML = `
        <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
            <strong>${tipo === 'success' ? '¡Éxito!' : tipo === 'warning' ? 'Advertencia:' : 'Error:'}</strong> ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;

            alertContainer.innerHTML = alertHTML;
            alertContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function limpiarAlertas() {
            document.getElementById('alertContainer').innerHTML = '';
        }

        document.getElementById('guardarModulo').addEventListener('click', function () {
            const nombreModulo = document.getElementById('nombreModulo').value;
            const descripcionModulo = document.getElementById('descripcionModulo').value;
            const ordenModulo = document.getElementById('ordenModulo').value;
            const activoModulo = document.getElementById('activoModulo').checked;

            this.blur();

            $.ajax({
                url: 'index.php?c=encuestas&m=crearModulo_ClimaLaboral',
                type: 'POST',
                dataType: 'json',
                data: {
                    nombre: nombreModulo,
                    descripcion: descripcionModulo,
                    orden: ordenModulo,
                    activo: activoModulo
                },
                cache: false,
                success: function (respuesta) {
                    $.messager.progress('close');

                    if (respuesta.error == true) {
                        $.messager.alert('Error', respuesta.msg, 'error');
                    } else {
                        if (respuesta.creado) {
                            $('#cerrarModal_nuevoModuloModal').trigger('click');
                            cargarModulos();
                            $.messager.alert('Éxito', 'Módulo creado correctamente', 'info');
                        } else {
                            $.messager.alert('No se pudo crear', respuesta.msg, 'info');
                        }
                    }
                },
                error: function (xhr, status, error) {
                    $.messager.progress('close');
                    $.messager.alert('Error', 'Error al crear el módulo: ' + error, 'error');
                    console.error('Error en la petición AJAX:', error);
                }
            });
        });

        function editarModulo(id_modulo) {
            const modulo = window.modulos.find(m => m.id_modulo == id_modulo);

            if (!modulo) {
                $.messager.alert('Error', 'No se pudo encontrar el módulo', 'error');
                return;
            }

            document.getElementById('editar_id_modulo').value = modulo.id_modulo;
            document.getElementById('editar_nombre_modulo').value = modulo.nombre_modulo;
            document.getElementById('editar_descripcion_modulo').value = modulo.descripcion || '';
            document.getElementById('editar_orden_modulo').value = modulo.orden;
            document.getElementById('editar_activo_modulo').checked = modulo.activo === '1';

            const modal = new bootstrap.Modal(document.getElementById('editarModuloModal'));
            modal.show();
        }

        document.getElementById('actualizarModulo').addEventListener('click', function () {
            const id_modulo = document.getElementById('editar_id_modulo').value;
            const nombre_modulo = document.getElementById('editar_nombre_modulo').value;
            const descripcion_modulo = document.getElementById('editar_descripcion_modulo').value;
            const orden_modulo = document.getElementById('editar_orden_modulo').value;
            const activo_modulo = document.getElementById('editar_activo_modulo').checked;

            this.blur();

            $.ajax({
                url: 'index.php?c=encuestas&m=actualizarModulo_ClimaLaboral',
                type: 'POST',
                dataType: 'json',
                data: {
                    id_modulo: id_modulo,
                    nombre: nombre_modulo,
                    descripcion: descripcion_modulo,
                    orden: orden_modulo,
                    activo: activo_modulo
                },
                cache: false,
                success: function (respuesta) {
                    $.messager.progress('close');

                    if (respuesta.error == true) {
                        $.messager.alert('Error', respuesta.msg, 'error');
                    } else {
                        if (respuesta.cambio) {
                            const modal = bootstrap.Modal.getInstance(document.getElementById('editarModuloModal'));
                            modal.hide();
                            cargarModulos();
                            $.messager.alert('Éxito', 'Módulo actualizado correctamente', 'info');
                        } else {
                            $.messager.alert('No se pudo actualizar', respuesta.msg, 'info');
                        }
                    }
                },
                error: function (xhr, status, error) {
                    $.messager.progress('close');
                    $.messager.alert('Error', 'Error al actualizar el módulo: ' + error, 'error');
                    console.error('Error en la petición AJAX:', error);
                }
            });
        });

        function verPreguntas(id, nombre) {
            $('#preguntasModuloLabel').text("Modulo:" + nombre);

            $.ajax({
                url: 'index.php?c=encuestas&m=consultarPreguntas_ClimaLaboral',
                type: 'POST',
                dataType: 'json',
                data: { id_modulo: id },
                cache: false,
                success: function (respuesta) {
                    if (respuesta.error === true) {
                        $.messager.alert('Error', respuesta.msg, 'error');
                    } else {
                        $('#preguntasTable').datagrid('loadData', respuesta.registros);
                        $('#id_modulo_select').val(id);
                        $('#preguntasModal').dialog('open');
                    }
                },
                error: function (xhr, status, error) {
                    $.messager.progress('close');
                    $.messager.alert('Error', 'Error al cargar los módulos: ' + error, 'error');
                    console.error('Error en la petición AJAX:', error);
                }
            });
        }

        function nuevaPregunta() {
            $('#preguntaForm').form('clear');
            $('#id_pregunta').val('');
            $('#preguntaDialog').dialog('open').dialog('setTitle', 'Nueva Pregunta');
        }

        function editarPregunta() {
            const row = $('#preguntasTable').datagrid('getSelected');
            if (!row) {
                $.messager.alert('Advertencia', 'Por favor seleccione una pregunta para editar', 'warning');
                return;
            }

            $('#preguntaForm').form('load', row);
            $('#preguntaDialog').dialog('open').dialog('setTitle', 'Editar Pregunta');
        }

        function guardarPregunta() {
            if (!$('#preguntaForm').form('validate')) {
                $.messager.alert('Error', 'Por favor complete todos los campos requeridos correctamente', 'error');
                return;
            }

            const idModuloSelect = $('#id_modulo_select').val();
            const formData = $('#preguntaForm').serialize();
            const dataWithModule = formData + '&id_modulo_select=' + encodeURIComponent(idModuloSelect);

            const url = $('#id_pregunta').val() ? 'actualizarPregunta_ClimaLaboral' : 'guardarPregunta_ClimaLaboral';
            const operation = $('#id_pregunta').val() ? 'actualizada' : 'creada';

            $.ajax({
                url: 'index.php?c=encuestas&m=' + url,
                type: 'POST',
                data: dataWithModule,
                dataType: 'json',
                beforeSend: function () {
                    $.messager.progress({
                        title: 'Procesando',
                        msg: 'Guardando pregunta...',
                        text: 'Por favor espere'
                    });
                },
                success: function (response) {
                    $.messager.progress('close');

                    if (response.error === false) {
                        $.messager.alert('Éxito', response.msg || `Pregunta ${operation} correctamente`, 'info', function () {
                            if (response.id) {
                                $('#id_pregunta').val(response.id);
                            }
                            if (url == "guardarPregunta_ClimaLaboral") {
                                if (response.creado === true) {
                                    var newRow = {
                                        id_pregunta: response.id,
                                        texto_pregunta: response.datos['texto_pregunta'],
                                        tipo_respuesta: response.datos['tipo_respuesta'],
                                        orden: response.datos['orden'],
                                    };
                                    $('#preguntasTable').datagrid('insertRow', {
                                        index: 0,
                                        row: newRow
                                    });
                                    $('#preguntaDialog').dialog('close');
                                    $('#preguntasTable').datagrid('reload');
                                }
                            } else {
                                if (response.cambio === true) {
                                    const row = $('#preguntasTable').datagrid('getSelected');
                                    if (row) {
                                        const rowIndex = $('#preguntasTable').datagrid('getRowIndex', row);
                                        $('#preguntasTable').datagrid('updateRow', {
                                            index: rowIndex,
                                            row: response.datos
                                        });
                                    } else {
                                        $('#preguntasTable').datagrid('reload');
                                    }
                                    $('#preguntaDialog').dialog('close');
                                    $('#preguntasTable').datagrid('reload');
                                }
                            }
                        });
                    } else {
                        $.messager.alert('Error', response.msg || 'Error inesperado al guardar la pregunta', 'error');
                    }
                },
                error: function (xhr, status, error) {
                    $.messager.progress('close');
                    $.messager.alert('Error', `Error de conexión: ${error}`, 'error');
                    console.error('Error AJAX:', error);
                }
            });
        }

        function cerrarPreguntasModal() {
            $('#preguntasModal').dialog('close');
        }

        function cerrarPreguntaDialog() {
            $('#preguntaDialog').dialog('close');
        }

        function eliminarPregunta() {
            const row = $('#preguntasTable').datagrid('getSelected');
            if (!row) {
                $.messager.alert('Advertencia', 'Por favor seleccione una pregunta para eliminar', 'warning');
                return;
            }

            $.messager.confirm('Confirmar', '¿Está seguro que desea eliminar esta pregunta?', function (r) {
                if (r) {
                    $.ajax({
                        url: 'index.php?c=encuestas&m=eliminarPregunta_ClimaLaboral',
                        type: 'POST',
                        dataType: 'json',
                        data: { id_pregunta: row.id_pregunta },
                        cache: false,
                        success: function (respuesta) {
                            if (respuesta.error) {
                                $.messager.alert('Error', respuesta.msg, 'error');
                            } else {
                                $.messager.alert('Éxito', 'Pregunta eliminada correctamente', 'info');
                                const rowIndex = $('#preguntasTable').datagrid('getRowIndex', row);
                                $('#preguntasTable').datagrid('deleteRow', rowIndex);
                            }
                        },
                        error: function (xhr, status, error) {
                            $.messager.alert('Error', 'Error al eliminar la pregunta: ' + error, 'error');
                        }
                    });
                }
            });
        }

        // Función para ver resultados de encuesta
        function verResultados(id_periodo, nombre_encuesta) {
            const modal = new bootstrap.Modal(document.getElementById('resultadosEncuestaModal'));
            const resultadosContainer = document.getElementById('resultadosContainer');

            resultadosContainer.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Cargando resultados...</span>
            </div>
            <p class="mt-2">Cargando resultados...</p>
        </div>
    `;

            document.getElementById('resultadosEncuestaModalLabel').textContent = `Resultados: ${nombre_encuesta}`;
            modal.show();

            cargarResultadosEncuesta(id_periodo, nombre_encuesta);
        }

        // Función para cargar resultados desde el servidor
        function cargarResultadosEncuesta(id_periodo, nombre_encuesta) {
            $.ajax({
                url: 'index.php?c=encuestas&m=obtenerResultadosEncuesta_ClimaLaboral',
                type: 'POST',
                dataType: 'json',
                data: { id_periodo: id_periodo },
                cache: false,
                success: function (respuesta) {
                    const resultadosContainer = document.getElementById('resultadosContainer');

                    if (respuesta.error) {
                        resultadosContainer.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle"></i>
                        Error al cargar los resultados: ${respuesta.msg}
                    </div>
                `;
                        return;
                    }

                    renderizarResultados(respuesta.datos, nombre_encuesta);
                },
                error: function (xhr, status, error) {
                    const resultadosContainer = document.getElementById('resultadosContainer');
                    resultadosContainer.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                    Error de conexión: ${error}
                </div>
            `;
                }
            });
        }

        // Función para renderizar los resultados con gráficas individuales por pregunta
        function renderizarResultados(datos, nombre_encuesta) {
            const resultadosContainer = document.getElementById('resultadosContainer');

            if (!datos || !datos.estadisticas_generales) {
                resultadosContainer.innerHTML = `
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                No hay datos disponibles para mostrar.
            </div>
        `;
                return;
            }

            const stats = datos.estadisticas_generales;
            const modulos = datos.modulos || [];

            resultadosContainer.innerHTML = `
        <!-- Encabezado -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-0">${nombre_encuesta}</h4>
                            <button class="btn btn-light btn-sm" onclick="descargarTodasGraficasResultados()">
                                <i class="bi bi-download"></i> Descargar todas las gráficas
                            </button>
                        </div>
                        <div class="row text-center">
                            <div class="col-md-3 mb-2 mb-md-0">
                                <div class="bg-white bg-opacity-25 rounded p-2">
                                    <h3 class="mb-0">${stats.total_encuestas || 0}</h3>
                                    <small>Total Encuestas</small>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2 mb-md-0">
                                <div class="bg-white bg-opacity-25 rounded p-2">
                                    <h3 class="mb-0">${stats.satisfaccion_general || 0}/5</h3>
                                    <small>Satisfacción General</small>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2 mb-md-0">
                                <div class="bg-white bg-opacity-25 rounded p-2">
                                    <h3 class="mb-0">${stats.tasa_participacion || 0}%</h3>
                                    <small>Tasa Participación</small>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2 mb-md-0">
                                <div class="bg-white bg-opacity-25 rounded p-2">
                                    <h3 class="mb-0">${stats.total_respuestas || 0}</h3>
                                    <small>Total Respuestas</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Gráfico de satisfacción por módulo -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Satisfacción por Módulo</h5>
                        <button class="btn btn-sm btn-outline-primary" onclick="descargarGrafica('satisfaccionModulosChart', 'satisfaccion_por_modulo')">
                            <i class="bi bi-download"></i> Descargar
                        </button>
                    </div>
                    <div class="card-body">
                        <canvas id="satisfaccionModulosChart" height="80"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Resultados detallados por módulo con gráficas por pregunta -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Análisis Detallado por Módulo y Pregunta</h5>
                    </div>
                    <div class="card-body">
                        <div class="accordion" id="modulosAccordion">
                            ${generarHTMLModulosConGraficas(modulos)}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;

            inicializarGraficosResultados(datos);
            inicializarGraficasPreguntas(modulos);
        }

        // Función para generar HTML de módulos con gráficas individuales
        function generarHTMLModulosConGraficas(modulos) {
            if (!modulos || modulos.length === 0) {
                return `
            <div class="text-center text-muted py-4">
                <i class="bi bi-info-circle fs-1"></i>
                <p class="mb-0">No hay módulos con datos disponibles.</p>
            </div>
        `;
            }

            return modulos.map((modulo, index) => `
        <div class="accordion-item">
            <h2 class="accordion-header" id="heading${index}">
                <button class="accordion-button ${index !== 0 ? 'collapsed' : ''}" type="button" data-bs-toggle="collapse" 
                    data-bs-target="#collapse${index}" aria-expanded="${index === 0 ? 'true' : 'false'}" aria-controls="collapse${index}">
                    <div class="d-flex justify-content-between align-items-center w-100 me-3">
                        <div>
                            <span class="fw-bold fs-5">${modulo.nombre_modulo}</span>
                            <span class="badge bg-secondary ms-2">${modulo.total_preguntas || 0} preguntas</span>
                        </div>
                        <div class="text-end">
                            <span class="badge ${parseFloat(modulo.promedio_satisfaccion) >= 4 ? 'bg-success' : parseFloat(modulo.promedio_satisfaccion) >= 3 ? 'bg-warning' : 'bg-danger'} fs-6">
                                ${modulo.promedio_satisfaccion || 0}/5
                            </span>
                            <small class="text-muted ms-2">${modulo.total_respuestas || 0} respuestas</small>
                        </div>
                    </div>
                </button>
            </h2>
            <div id="collapse${index}" class="accordion-collapse collapse ${index === 0 ? 'show' : ''}" aria-labelledby="heading${index}" 
                data-bs-parent="#modulosAccordion">
                <div class="accordion-body">
                    ${generarHTMLPreguntasConGraficas(modulo.preguntas, modulo.id_modulo, index)}
                </div>
            </div>
        </div>
    `).join('');
        }

        // Función para generar HTML de preguntas con canvas para gráficas
        function generarHTMLPreguntasConGraficas(preguntas, idModulo, moduloIndex) {
            if (!preguntas || preguntas.length === 0) {
                return `<p class="text-muted text-center">No hay preguntas en este módulo.</p>`;
            }

            return preguntas.map((pregunta, preguntaIndex) => {
                const canvasId = `chart_pregunta_${pregunta.id_pregunta}`;
                
                return `
        <div class="card mb-3 pregunta-card" data-pregunta-id="${pregunta.id_pregunta}">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h6 class="card-title fw-bold mb-0">${escapeHtml(pregunta.texto_pregunta)}</h6>
                    <button class="btn btn-sm btn-outline-secondary" onclick="descargarGraficaPregunta(${pregunta.id_pregunta}, '${escapeHtml(pregunta.texto_pregunta).substring(0, 50)}')">
                        <i class="bi bi-download"></i>
                    </button>
                </div>
                
                <div class="row">
                    <div class="col-md-7">
                        <canvas id="${canvasId}" style="max-height: 250px; width: 100%;"></canvas>
                    </div>
                    <div class="col-md-5">
                        ${generarInfoAdicionalPregunta(pregunta)}
                    </div>
                </div>
                
                <div class="text-muted small mt-2">
                    <i class="bi bi-bar-chart"></i> 
                    Tipo: ${getTipoRespuestaTexto(pregunta.tipo_respuesta)} | 
                    Respuestas: ${pregunta.total_respuestas || 0}
                    ${pregunta.promedio_respuesta ? ` | Promedio: ${pregunta.promedio_respuesta}` : ''}
                </div>
            </div>
        </div>
    `;
            }).join('');
        }

        // Función para generar información adicional de la pregunta
        function generarInfoAdicionalPregunta(pregunta) {
            if (pregunta.tipo_respuesta === 'escala_1_5') {
                const distribucion = pregunta.distribucion_respuestas || {};
                const total = pregunta.total_respuestas || 1;
                return `
                    <div class="bg-light p-2 rounded">
                        <small class="text-muted d-block mb-2">Distribución de respuestas:</small>
                        ${[1, 2, 3, 4, 5].map(puntuacion => {
                            const cantidad = distribucion[puntuacion] || 0;
                            const porcentaje = (cantidad / total * 100).toFixed(1);
                            return `
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="small">${puntuacion} - ${getEtiquetaEscala(puntuacion).substring(0, 30)}</span>
                                    <div class="flex-grow-1 mx-2">
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar ${puntuacion >= 4 ? 'bg-success' : puntuacion >= 3 ? 'bg-warning' : 'bg-danger'}" 
                                                 style="width: ${porcentaje}%"></div>
                                        </div>
                                    </div>
                                    <span class="small">${cantidad} (${porcentaje}%)</span>
                                </div>
                            `;
                        }).join('')}
                    </div>
                `;
            } else if (pregunta.tipo_respuesta === 'si_no') {
                const distribucion = pregunta.distribucion_respuestas || {};
                const total = pregunta.total_respuestas || 1;
                const si = distribucion['Sí'] || distribucion['Si'] || distribucion['SI'] || 0;
                const no = distribucion['No'] || distribucion['NO'] || 0;
                const siPorcentaje = (si / total * 100).toFixed(1);
                const noPorcentaje = (no / total * 100).toFixed(1);
                return `
                    <div class="bg-light p-2 rounded">
                        <small class="text-muted d-block mb-2">Resumen:</small>
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="bi bi-check-circle-fill text-success"></i> Sí</span>
                            <strong>${si} (${siPorcentaje}%)</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span><i class="bi bi-x-circle-fill text-danger"></i> No</span>
                            <strong>${no} (${noPorcentaje}%)</strong>
                        </div>
                    </div>
                `;
            } else if (pregunta.tipo_respuesta === 'texto') {
                const comentarios = pregunta.comentarios || [];
                if (comentarios.length === 0) {
                    return `
                        <div class="bg-light p-2 rounded text-center text-muted">
                            <i class="bi bi-chat"></i>
                            <p class="small mb-0">No hay comentarios para esta pregunta.</p>
                        </div>
                    `;
                }
                const mostrarComentarios = comentarios.slice(0, 3);
                return `
                    <div class="bg-light p-2 rounded">
                        <small class="text-muted d-block mb-2">Últimos comentarios:</small>
                        ${mostrarComentarios.map(c => `
                            <div class="small mb-1 pb-1 border-bottom">
                                <i class="bi bi-chat-quote"></i>
                                "${escapeHtml(c.texto.substring(0, 100))}${c.texto.length > 100 ? '...' : ''}"
                            </div>
                        `).join('')}
                        ${comentarios.length > 3 ? `<small class="text-muted">+${comentarios.length - 3} comentarios más</small>` : ''}
                    </div>
                `;
            }
            return '';
        }

        // Función para obtener texto del tipo de respuesta
        function getTipoRespuestaTexto(tipo) {
            const tipos = {
                'escala_1_5': 'Escala 1-5',
                'si_no': 'Sí/No',
                'texto': 'Texto Libre'
            };
            return tipos[tipo] || tipo;
        }

        // Función para inicializar gráficas individuales de preguntas
        function inicializarGraficasPreguntas(modulos) {
            if (!modulos) return;
            
            modulos.forEach(modulo => {
                if (modulo.preguntas) {
                    modulo.preguntas.forEach(pregunta => {
                        const canvasId = `chart_pregunta_${pregunta.id_pregunta}`;
                        const canvas = document.getElementById(canvasId);
                        if (canvas) {
                            crearGraficaPregunta(canvas, pregunta);
                        }
                    });
                }
            });
        }

        // Función para crear la gráfica de una pregunta específica
        function crearGraficaPregunta(canvas, pregunta) {
            const ctx = canvas.getContext('2d');
            
            if (pregunta.tipo_respuesta === 'escala_1_5') {
                const distribucion = pregunta.distribucion_respuestas || {};
                const data = [1, 2, 3, 4, 5].map(p => distribucion[p] || 0);
                
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['1 - Totalmente en desacuerdo', '2 - Parcialmente en desacuerdo', '3 - Indiferente', '4 - Parcialmente de acuerdo', '5 - Totalmente de acuerdo'],
                        datasets: [{
                            label: 'Respuestas',
                            data: data,
                            backgroundColor: ['#dc3545', '#fd7e14', '#ffc107', '#20c997', '#28a745'],
                            borderRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const total = data.reduce((a, b) => a + b, 0);
                                        const porcentaje = total > 0 ? (context.raw / total * 100).toFixed(1) : 0;
                                        return `${context.raw} respuestas (${porcentaje}%)`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: { display: true, text: 'Número de respuestas' },
                                ticks: { stepSize: 1 }
                            },
                            x: {
                                title: { display: true, text: 'Calificación' },
                                ticks: {
                                    callback: function(val, index) {
                                        const labels = ['1', '2', '3', '4', '5'];
                                        return labels[index];
                                    }
                                }
                            }
                        }
                    }
                });
            } else if (pregunta.tipo_respuesta === 'si_no') {
                const distribucion = pregunta.distribucion_respuestas || {};
                const si = distribucion['Sí'] || distribucion['Si'] || distribucion['SI'] || 0;
                const no = distribucion['No'] || distribucion['NO'] || 0;
                
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Sí', 'No'],
                        datasets: [{
                            data: [si, no],
                            backgroundColor: ['#28a745', '#dc3545'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: { position: 'bottom' },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const total = si + no;
                                        const porcentaje = total > 0 ? (context.raw / total * 100).toFixed(1) : 0;
                                        return `${context.label}: ${context.raw} (${porcentaje}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            } else if (pregunta.tipo_respuesta === 'texto') {
                const totalRespuestas = pregunta.total_respuestas || 0;
                
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Respuestas'],
                        datasets: [{
                            label: 'Total de respuestas',
                            data: [totalRespuestas],
                            backgroundColor: ['#17a2b8'],
                            borderRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return `${context.raw} respuestas recibidas`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: { display: true, text: 'Cantidad de respuestas' },
                                ticks: { stepSize: 1 }
                            }
                        }
                    }
                });
            }
        }

        // Función para descargar gráfica de una pregunta
        function descargarGraficaPregunta(preguntaId, nombrePregunta) {
            const canvas = document.getElementById(`chart_pregunta_${preguntaId}`);
            if (!canvas) {
                console.error('No se encontró el canvas para la pregunta:', preguntaId);
                return;
            }
            
            const nombreLimpio = nombrePregunta.substring(0, 50).replace(/[^a-z0-9]/gi, '_');
            const enlace = document.createElement('a');
            enlace.download = `pregunta_${nombreLimpio}_${new Date().toISOString().slice(0,19).replace(/:/g, '-')}.png`;
            enlace.href = canvas.toDataURL('image/png');
            enlace.click();
        }

        // Función para descargar todas las gráficas de resultados
        function descargarTodasGraficasResultados() {
            // Descargar gráfica de satisfacción por módulo
            setTimeout(() => {
                const canvasSatisfaccion = document.getElementById('satisfaccionModulosChart');
                if (canvasSatisfaccion) {
                    const enlace = document.createElement('a');
                    enlace.download = `satisfaccion_por_modulo_${new Date().toISOString().slice(0,19).replace(/:/g, '-')}.png`;
                    enlace.href = canvasSatisfaccion.toDataURL('image/png');
                    enlace.click();
                }
            }, 500);
            
            // Descargar gráficas de preguntas
            const preguntasCards = document.querySelectorAll('.pregunta-card');
            preguntasCards.forEach((card, index) => {
                setTimeout(() => {
                    const canvas = card.querySelector('canvas');
                    const preguntaTexto = card.querySelector('.card-title')?.innerText || `pregunta_${index}`;
                    if (canvas) {
                        const nombreLimpio = preguntaTexto.substring(0, 50).replace(/[^a-z0-9]/gi, '_');
                        const enlace = document.createElement('a');
                        enlace.download = `pregunta_${nombreLimpio}_${new Date().toISOString().slice(0,19).replace(/:/g, '-')}.png`;
                        enlace.href = canvas.toDataURL('image/png');
                        enlace.click();
                    }
                }, index * 1000);
            });
        }

        // Función para escapar HTML
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Función para inicializar gráficos en los resultados
        function inicializarGraficosResultados(datos) {
            const ctxSatisfaccion = document.getElementById('satisfaccionModulosChart');
            if (ctxSatisfaccion && datos.modulos) {
                const modulos = datos.modulos;
                new Chart(ctxSatisfaccion, {
                    type: 'bar',
                    data: {
                        labels: modulos.map(m => m.nombre_modulo),
                        datasets: [{
                            label: 'Satisfacción (1-5)',
                            data: modulos.map(m => parseFloat(m.promedio_satisfaccion) || 0),
                            backgroundColor: modulos.map(m => {
                                const score = parseFloat(m.promedio_satisfaccion) || 0;
                                if (score >= 4) return 'rgba(40, 167, 69, 0.7)';
                                if (score >= 3) return 'rgba(255, 193, 7, 0.7)';
                                return 'rgba(220, 53, 69, 0.7)';
                            }),
                            borderColor: modulos.map(m => {
                                const score = parseFloat(m.promedio_satisfaccion) || 0;
                                if (score >= 4) return 'rgb(40, 167, 69)';
                                if (score >= 3) return 'rgb(255, 193, 7)';
                                return 'rgb(220, 53, 69)';
                            }),
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 5,
                                title: { display: true, text: 'Puntuación' }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return `Satisfacción: ${context.parsed.y}/5`;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        }

        // Event listener para exportar resultados
        document.getElementById('exportarResultados').addEventListener('click', function () {
            descargarTodasGraficasResultados();
        });

        // Inicializar la aplicación cuando se carga la página
        document.addEventListener('DOMContentLoaded', function () {
            cargarEncuestasRecientes();
            cargarTarjetasEncuestas();
            cargarModulos();
            cargarEstadisticasDashboard();
            cargarActividadReciente();
            cargarAreasMejora();
            inicializarGraficos();
        });
    </script>

    <style>
        /* Estilos adicionales para hacer todo más compacto */
        .accordion-button {
            font-size: 0.9rem;
        }

        .accordion-body {
            font-size: 0.85rem;
        }

        .card-header {
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
        }

        .card-body {
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
        }

        .progress-bar .small {
            font-size: 0.7rem;
            font-weight: bold;
        }

        .comentarios-container .card {
            border-left: 3px solid #007bff;
            font-size: 0.8rem;
        }

        .escala-1-5 .progress,
        .si-no-chart .progress {
            background-color: #e9ecef;
        }

        .pregunta-card {
            transition: all 0.3s ease;
        }

        .pregunta-card:hover {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .bg-opacity-25 {
            --bs-bg-opacity: 0.25;
        }
    </style>
</body>