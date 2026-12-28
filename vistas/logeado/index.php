<?php
// Esta vista se incluye después de header_inicio.php y antes de footer.php.
?>
<link rel="stylesheet" href="assets/css/dashboard.css?v=1.0.0">

<div class="container-fluid dashboard-rh py-4 px-3 px-lg-4">
    <div class="dashboard-heading d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <div class="dashboard-eyebrow">RECAM LASER / RECURSOS HUMANOS</div>
            <h1 class="dashboard-title">Panel de indicadores</h1>
        </div>
        <div class="dashboard-date">
            <i class="bi bi-calendar3"></i>
            <span id="dashboardFecha">Actualizando información...</span>
            <button type="button" class="btn btn-sm btn-outline-secondary ms-2" id="btnActualizarDashboard">
                <i class="bi bi-arrow-clockwise"></i> Actualizar
            </button>
        </div>
    </div>

    <div id="dashboardError" class="alert alert-danger d-none" role="alert"></div>

    <!-- INDICADORES -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="kpi-card">
                <div class="kpi-icon"><i class="bi bi-people"></i></div>
                <div class="kpi-label">Personal activo</div>
                <div class="kpi-value" id="kpiActivos">—</div>
                <div class="kpi-foot">Empleados con estatus activo</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="kpi-card">
                <div class="kpi-icon"><i class="bi bi-person-plus"></i></div>
                <div class="kpi-label">Altas del mes</div>
                <div class="kpi-value" id="kpiAltas">—</div>
                <div class="kpi-foot">Según fecha de ingreso</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="kpi-card">
                <div class="kpi-icon kpi-icon-red"><i class="bi bi-person-dash"></i></div>
                <div class="kpi-label">Bajas del mes</div>
                <div class="kpi-value" id="kpiBajas">—</div>
                <div class="kpi-foot">Movimientos registrados este mes</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="kpi-card">
                <div class="kpi-icon"><i class="bi bi-clipboard-check"></i></div>
                <div class="kpi-label">Solicitudes pendientes</div>
                <div class="kpi-value" id="kpiPendientes">—</div>
                <div class="kpi-foot">Creadas o en proceso, últimos 12 meses</div>
            </div>
        </div>
    </div>

    <!-- GRAFICAS PRINCIPALES -->
    <div class="row g-3 mb-3">
        <div class="col-12 col-xl-7">
            <section class="dashboard-card h-100">
                <div class="dashboard-card-header">
                    <div><h2>Personal por departamento</h2><p>Empleados activos agrupados por departamento.</p></div>
                    <span class="card-symbol"><i class="bi bi-diagram-3"></i></span>
                </div>
                <div class="chart-wrap chart-tall"><canvas id="chartDepartamentos"></canvas></div>
            </section>
        </div>
        <div class="col-12 col-xl-5">
            <section class="dashboard-card h-100">
                <div class="dashboard-card-header">
                    <div><h2>Tipo de personal</h2><p>Distribución administrativa y operativa.</p></div>
                    <span class="card-symbol"><i class="bi bi-pie-chart"></i></span>
                </div>
                <div class="chart-wrap"><canvas id="chartTipoPersonal"></canvas></div>
                <div class="chart-summary" id="resumenTipoPersonal"></div>
            </section>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-xl-7">
            <section class="dashboard-card h-100">
                <div class="dashboard-card-header">
                    <div><h2>Altas y bajas</h2><p>Comportamiento de los últimos 12 meses.</p></div>
                    <span class="card-symbol"><i class="bi bi-graph-up-arrow"></i></span>
                </div>
                <div class="chart-wrap chart-tall"><canvas id="chartAltasBajas"></canvas></div>
            </section>
        </div>
        <div class="col-12 col-xl-5">
            <section class="dashboard-card h-100">
                <div class="dashboard-card-header">
                    <div><h2>Estado de solicitudes</h2><p>Solicitudes registradas en el sistema.</p></div>
                    <span class="card-symbol"><i class="bi bi-file-earmark-check"></i></span>
                </div>
                <div class="chart-wrap"><canvas id="chartSolicitudes"></canvas></div>
            </section>
        </div>
    </div>

    <!-- NOM035 AGREGADO -->
    <div class="row g-3 mb-3">
        <div class="col-12">
            <section class="dashboard-card">
                <div class="dashboard-card-header">
                    <div><h2>Indicadores NOM-035</h2><p>Resultados agregados de evaluaciones completadas. No se muestran datos individuales.</p></div>
                    <span class="card-symbol"><i class="bi bi-shield-check"></i></span>
                </div>
                <div class="row align-items-center g-3">
                    <div class="col-12 col-lg-5">
                        <div class="nom-total" id="nomTotal">—</div>
                        <div class="nom-caption">Evaluaciones completadas</div>
                        <div class="nom-note">Distribución general por nivel de riesgo registrado.</div>
                    </div>
                    <div class="col-12 col-lg-7">
                        <div class="chart-wrap chart-nom"><canvas id="chartNom035"></canvas></div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- TABLAS DE SEGUIMIENTO -->
    <div class="row g-3 mb-3">
        <div class="col-12 col-xl-6">
            <section class="dashboard-card h-100">
                <div class="dashboard-card-header">
                    <div><h2>Próximos regresos de vacaciones</h2><p>Regresos programados dentro de los próximos 30 días.</p></div>
                    <span class="card-symbol"><i class="bi bi-calendar-check"></i></span>
                </div>
                <div class="table-responsive">
                    <table class="table dashboard-table mb-0">
                        <thead><tr><th>Empleado</th><th>Regreso</th><th class="text-end">Días</th></tr></thead>
                        <tbody id="tablaRegresos"><tr><td colspan="3" class="text-center text-muted">Cargando...</td></tr></tbody>
                    </table>
                </div>
            </section>
        </div>
        <div class="col-12 col-xl-6">
            <section class="dashboard-card h-100">
                <div class="dashboard-card-header">
                    <div><h2>Últimos movimientos de personal</h2><p>Altas, bajas, reingresos y otros movimientos.</p></div>
                    <span class="card-symbol"><i class="bi bi-arrow-left-right"></i></span>
                </div>
                <div class="table-responsive">
                    <table class="table dashboard-table mb-0">
                        <thead><tr><th>Empleado</th><th>Movimiento</th><th>Fecha</th></tr></thead>
                        <tbody id="tablaMovimientos"><tr><td colspan="3" class="text-center text-muted">Cargando...</td></tr></tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12">
            <section class="dashboard-card">
                <div class="dashboard-card-header">
                    <div><h2>Últimos cambios de empresa</h2><p>Movimientos entre empresas registrados en el sistema.</p></div>
                    <span class="card-symbol"><i class="bi bi-building-check"></i></span>
                </div>
                <div class="table-responsive">
                    <table class="table dashboard-table mb-0">
                        <thead><tr><th>Empleado</th><th>Empresa anterior</th><th>Empresa nueva</th><th>Fecha</th></tr></thead>
                        <tbody id="tablaCambiosEmpresa"><tr><td colspan="4" class="text-center text-muted">Cargando...</td></tr></tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <div class="dashboard-updated text-end mt-3" id="dashboardActualizado"></div>
</div>

<script>
(function ($) {
    'use strict';

    const endpointDashboard = 'index.php?c=dashboard&m=consultarDashboard';
    const charts = {};
    const amarillo = '#FFD000';
    const colores = ['#FFD000', '#343A40', '#6C757D', '#198754', '#DC3545', '#0D6EFD'];

    function numero(valor) {
        return Number(valor || 0).toLocaleString('es-MX');
    }

    function escapar(valor) {
        return $('<div>').text(valor == null ? '' : String(valor)).html();
    }

    function fecha(valor) {
        if (!valor) return '—';
        const partes = String(valor).substring(0, 10).split('-');
        return partes.length === 3 ? `${partes[2]}/${partes[1]}/${partes[0]}` : escapar(valor);
    }

    function renderChart(id, config) {
        const canvas = document.getElementById(id);
        if (!canvas) return;
        if (charts[id]) charts[id].destroy();
        charts[id] = new Chart(canvas, config);
    }

    function opcionesBase() {
        return {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { labels: { usePointStyle: true, boxWidth: 8, color: '#555' } }
            }
        };
    }

    function cargarDashboard() {
        $('#dashboardError').addClass('d-none').text('');
        $('#btnActualizarDashboard').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Actualizando');

        $.ajax({
            url: endpointDashboard,
            type: 'POST',
            dataType: 'json',
            cache: false
        }).done(function (data) {
            if (!data || data.success !== true) {
                throw new Error(data && data.message ? data.message : 'Respuesta inválida del servidor.');
            }

            const k = data.data.indicadores;
            $('#kpiActivos').text(numero(k.personal_activo));
            $('#kpiAltas').text(numero(k.altas_mes));
            $('#kpiBajas').text(numero(k.bajas_mes));
            $('#kpiPendientes').text(numero(k.solicitudes_pendientes));

            const departamentos = data.data.departamentos || [];
            renderChart('chartDepartamentos', {
                type: 'bar',
                data: {
                    labels: departamentos.map(x => x.departamento),
                    datasets: [{ label: 'Personal activo', data: departamentos.map(x => Number(x.total)), backgroundColor: amarillo, borderRadius: 6, maxBarThickness: 34 }]
                },
                options: { ...opcionesBase(), indexAxis: 'y', scales: { x: { beginAtZero: true, ticks: { precision: 0 } }, y: { grid: { display: false } } } }
            });

            renderChart('chartTipoPersonal', {
                type: 'doughnut',
                data: { labels: ['Administrativo', 'Operativo'], datasets: [{ data: [Number(k.administrativos), Number(k.operativos)], backgroundColor: [amarillo, '#343A40'], borderWidth: 0, hoverOffset: 5 }] },
                options: { ...opcionesBase(), cutout: '68%' }
            });
            $('#resumenTipoPersonal').html(`<span>Administrativos: <b>${numero(k.administrativos)}</b></span><span>Operativos: <b>${numero(k.operativos)}</b></span>`);

            const ab = data.data.altas_bajas;
            renderChart('chartAltasBajas', {
                type: 'line',
                data: { labels: ab.labels, datasets: [
                    { label: 'Altas', data: ab.altas, borderColor: '#198754', backgroundColor: 'rgba(25,135,84,.10)', tension: .3, fill: false },
                    { label: 'Bajas', data: ab.bajas, borderColor: '#DC3545', backgroundColor: 'rgba(220,53,69,.08)', tension: .3, fill: false }
                ] },
                options: { ...opcionesBase(), scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
            });

            const solicitudes = data.data.solicitudes_estado;
            renderChart('chartSolicitudes', {
                type: 'doughnut',
                data: { labels: solicitudes.labels, datasets: [{ data: solicitudes.values, backgroundColor: colores, borderWidth: 0 }] },
                options: { ...opcionesBase(), cutout: '60%' }
            });

            const nom = data.data.nom035;
            $('#nomTotal').text(numero(nom.total));
            renderChart('chartNom035', {
                type: 'bar',
                data: { labels: nom.labels, datasets: [{ label: 'Evaluaciones', data: nom.values, backgroundColor: [ '#198754', '#8BC34A', amarillo, '#FD7E14', '#DC3545' ], borderRadius: 5, maxBarThickness: 55 }] },
                options: { ...opcionesBase(), plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
            });

            const regresos = data.data.proximos_regresos || [];
            $('#tablaRegresos').html(regresos.length ? regresos.map(x => `<tr><td>${escapar(x.empleado)}</td><td>${fecha(x.back_date)}</td><td class="text-end">${numero(x.days)}</td></tr>`).join('') : '<tr><td colspan="3" class="text-center text-muted">No hay regresos programados en los próximos 30 días.</td></tr>');

            const movimientos = data.data.movimientos || [];
            $('#tablaMovimientos').html(movimientos.length ? movimientos.map(x => `<tr><td>${escapar(x.empleado)}</td><td><span class="movement-badge">${escapar(x.tipo)}</span></td><td>${fecha(x.fecha)}</td></tr>`).join('') : '<tr><td colspan="3" class="text-center text-muted">Sin movimientos registrados.</td></tr>');

            const cambios = data.data.cambios_empresa || [];
            $('#tablaCambiosEmpresa').html(cambios.length ? cambios.map(x => `<tr><td>${escapar(x.empleado)}</td><td>${escapar(x.empresa_anterior || '—')}</td><td>${escapar(x.empresa_nueva || '—')}</td><td>${fecha(x.fecha)}</td></tr>`).join('') : '<tr><td colspan="4" class="text-center text-muted">Sin cambios de empresa registrados.</td></tr>');

            $('#dashboardFecha').text(new Date().toLocaleDateString('es-MX', { year: 'numeric', month: 'long', day: 'numeric' }));
            $('#dashboardActualizado').text('Información consultada: ' + data.data.actualizado);
        }).fail(function (xhr) {
            let mensaje = 'No fue posible cargar los indicadores del dashboard.';
            if (xhr.responseJSON && xhr.responseJSON.message) mensaje = xhr.responseJSON.message;
            else if (xhr.status === 401) mensaje = 'La sesión expiró. Inicia sesión nuevamente.';
            $('#dashboardError').removeClass('d-none').text(mensaje);
            console.error('Dashboard RH:', xhr.responseText || xhr.statusText);
        }).always(function () {
            $('#btnActualizarDashboard').prop('disabled', false).html('<i class="bi bi-arrow-clockwise"></i> Actualizar');
        });
    }

    $(function () {
        cargarDashboard();
        $('#btnActualizarDashboard').on('click', cargarDashboard);
    });

})(jQuery);
</script>
