<style>
    .upload-container {
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 25px;
        margin-bottom: 30px;
    }

    .file-input-label {
        display: block;
        margin-bottom: 15px;
        font-weight: 500;
        color: #495057;
    }

    .custom-file-upload {
        border: 2px dashed #ced4da;
        border-radius: 6px;
        padding: 30px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        margin-bottom: 15px;
    }

    .custom-file-upload:hover {
        border-color: #80bdff;
        background-color: #f8f9fa;
    }

    .custom-file-upload i {
        font-size: 48px;
        color: #6c757d;
        margin-bottom: 10px;
    }

    .file-name {
        margin-top: 10px;
        font-size: 14px;
        color: #6c757d;
    }

    .btn-process {
        width: 100%;
        padding: 10px;
        font-weight: 500;
    }

    .summary-card {
        margin-bottom: 15px;
    }

    .vacation-details {
        max-height: 700px;
        overflow-y: auto;
    }
</style>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto">
                <!-- Panel de subida con Bootstrap -->
                <div class="upload-container">
                    <h4 class="mb-4 text-center">Proceso checador</h4>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <h5 class="mt-4">1. Seleccione el rango de fechas</h5>
                        </div>
                        <div class="col-md-6">
                            <label for="inicio_fecha" class="form-label">Fecha de inicio</label>
                            <input class="form-control" type="date" id="inicio_fecha" />
                        </div>
                        <div class="col-md-6">
                            <label for="fin_fecha" class="form-label">Fecha de fin</label>
                            <input class="form-control" type="date" id="fin_fecha" />
                        </div>
                    </div>
                    <br>
                    <form id="uploadForm">
                        <h5 class="mt-4">2. Suba el archivo Excel</h5>
                        <div class="mb-3">
                            <label for="formFile" class="file-input-label">Seleccione un archivo Excel (.xlsx,
                                .xls)</label>

                            <div class="custom-file-upload" onclick="$('#formFile').click()">
                                <i class="bi bi-cloud-arrow-up"></i>
                                <div id="fileLabel">Arrastre y suelte su archivo aquí o haga clic para seleccionar</div>
                                <div id="fileName" class="file-name"></div>
                            </div>

                            <input class="form-control d-none" type="file" id="formFile" accept=".xlsx,.xls">
                        </div>

                        <button type="button" class="btn btn-primary btn-process" onclick="loadFile()">
                            <i class="bi bi-gear"></i> Procesar Archivo
                        </button>
                    </form>
                </div>

                <!-- Contenedor de pestañas EasyUI -->
                <div class="easyui-tabs" style="width:100%;height:600px;margin-top:20px;">
                    <div title="Resumen General" style="padding:10px;">
                        <div id="summaryPanel" style="width:100%;height:550px;padding:10px;overflow-y:auto;">
                            <div id="summaryContent" class="p-3">
                                <h4 class="mb-4">Resumen de Asistencias</h4>
                                <p>Suba un archivo Excel para comenzar</p>
                            </div>
                        </div>
                    </div>
                    <div title="Asistencias" style="padding:10px;">
                        <table id="employeeData" class="easyui-datagrid" style="width:100%;height:550px;"></table>
                    </div>
                    <div title="Horas extras" style="padding:10px;">
                        <div style="margin-bottom:10px;">
                            <button class="btn btn-success" onclick="exportToExcel()">
                                <i class="bi bi-file-excel"></i> Exportar a Excel
                            </button>
                        </div>
                        <table id="attendanceData" class="easyui-datagrid" style="width:100%;height:450px;"></table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        let employees = [];
        let attendanceRecords = [];
        let summaryData = {};
        let vacationsData = {};
        let employeeTypeMap = {}; // Mapa para almacenar tipo de empleado por ID
        let employeeRoleMap = {}; // Mapa para almacenar rol de empleado por ID

        $(document).ready(function () {
            // FECHAS - MODIFICADO para que sea de MIÉRCOLES a MIÉRCOLES
            const hoy = new Date();
            const diaSemana = hoy.getDay(); // 0=Domingo, 1=Lunes, ..., 6=Sábado

            // Encontrar el miércoles más reciente
            let diasDesdeMiercoles;
            if (diaSemana >= 3) { // 3 = Miércoles
                diasDesdeMiercoles = diaSemana - 3;
            } else {
                // Si hoy es antes del miércoles, ir al miércoles anterior
                diasDesdeMiercoles = 7 - (3 - diaSemana);
            }

            const ultimoMiercoles = new Date(hoy);
            ultimoMiercoles.setDate(hoy.getDate() - diasDesdeMiercoles);

            const miercolesAnterior = new Date(ultimoMiercoles);
            miercolesAnterior.setDate(ultimoMiercoles.getDate() - 7);

            function formatearFecha(fecha) {
                const y = fecha.getFullYear();
                const m = String(fecha.getMonth() + 1).padStart(2, '0');
                const d = String(fecha.getDate()).padStart(2, '0');
                return `${y}-${m}-${d}`;
            }

            // Establecer rango de miércoles a miércoles
            document.getElementById('inicio_fecha').value = formatearFecha(miercolesAnterior);
            document.getElementById('fin_fecha').value = formatearFecha(ultimoMiercoles);

            $('#formFile').change(function (e) {
                const file = e.target.files[0];
                if (file) {
                    $('#fileName').text(file.name);
                    $('#fileLabel').text('Archivo seleccionado:');
                } else {
                    $('#fileName').text('');
                    $('#fileLabel').text('Arrastre y suelte su archivo aquí o haga clic para seleccionar');
                }
            });

            // Permitir arrastrar y soltar
            const uploadArea = $('.custom-file-upload')[0];

            uploadArea.addEventListener('dragover', (e) => {
                e.preventDefault();
                $(uploadArea).css({ 'border-color': '#80bdff', 'background-color': '#e9ecef' });
            });

            uploadArea.addEventListener('dragleave', () => {
                $(uploadArea).css({ 'border-color': '#ced4da', 'background-color': 'white' });
            });

            uploadArea.addEventListener('drop', (e) => {
                e.preventDefault();
                $(uploadArea).css({ 'border-color': '#28a745', 'background-color': 'white' });

                if (e.dataTransfer.files.length) {
                    $('#formFile')[0].files = e.dataTransfer.files;
                    const file = e.dataTransfer.files[0];
                    $('#fileName').text(file.name);
                    $('#fileLabel').text('Archivo seleccionado:');
                }
            });
        });

        // Función para formatear ID de empleado (añadir ceros a la izquierda)
        function formatEmployeeId(id) {
            if (!id) return id;
            const idStr = String(id).trim();
            if (idStr.length >= 3) return idStr;
            return idStr.padStart(3, '0');
        }

        // Función para cargar y procesar el archivo Excel
        function loadFile() {
            const fileInput = $('#formFile')[0].files[0];
            if (!fileInput) {
                $.messager.alert('Error', 'Por favor seleccione un archivo Excel.', 'error');
                return;
            }

            // Mostrar carga
            $('#fileName').html(`<span class="text-primary">Procesando ${fileInput.name}...</span>`);

            const reader = new FileReader();
            reader.onload = function (e) {
                try {
                    const data = new Uint8Array(e.target.result);
                    const workbook = XLSX.read(data, { type: 'array' });

                    if (!workbook.SheetNames || workbook.SheetNames.length === 0) {
                        throw new Error('El archivo no contiene hojas de cálculo');
                    }

                    const firstSheet = workbook.Sheets[workbook.SheetNames[0]];
                    const excelData = XLSX.utils.sheet_to_json(firstSheet, { header: 1, defval: "" });

                    if (!excelData || excelData.length === 0) {
                        throw new Error('La hoja de cálculo está vacía');
                    }

                    // Procesar los datos específicos del formato de asistencia
                    processAttendanceData(excelData);

                    // Obtener datos de vacaciones
                    getVacationData();

                } catch (error) {
                    $.messager.alert('Error', 'Error al procesar el archivo: ' + error.message, 'error');
                    resetData();
                    $('#fileName').html(`<span class="text-danger">Error al procesar ${fileInput.name}</span>`);
                }
            };
            reader.onerror = function () {
                $.messager.alert('Error', 'Error al leer el archivo', 'error');
                resetData();
                $('#fileName').html(`<span class="text-danger">Error al leer ${fileInput.name}</span>`);
            };
            reader.readAsArrayBuffer(fileInput);
        }

        // Función para obtener datos de vacaciones
        function getVacationData() {
            const formattedEmployeeIds = employees.map(emp => formatEmployeeId(emp.id));
            const employeeIds = formattedEmployeeIds.join(',');

            $.ajax({
                url: 'index.php?c=empleados&m=obtenerVacacionesEmpleados',
                method: 'get',
                data: {
                    num_emp: employeeIds,
                    inicio_fecha: $('#inicio_fecha').val(),
                    fin_fecha: $('#fin_fecha').val()
                },
                dataType: 'json',
                success: function (data) {
                    if (data && !data.error) {
                        vacationsData = data;
                        getEmployeeTypes();
                    } else {
                        $.messager.alert('Error', 'Error al obtener datos de vacaciones: ' + (data.msg || 'Error desconocido'), 'error');
                    }
                },
                error: function () {
                    $.messager.alert('Error', 'Error al cargar los datos de vacaciones', 'error');
                }
            });
        }

        // Función para obtener tipos de empleados desde la base de datos
        function getEmployeeTypes() {
            const formattedEmployeeIds = employees.map(emp => formatEmployeeId(emp.id));
            const employeeIds = formattedEmployeeIds.join(',');

            $.ajax({
                url: 'index.php?c=empleados&m=consultarIdEmpleado',
                method: 'get',
                data: { num_emp: employeeIds },
                dataType: 'json',
                success: function (data) {
                    if (data && data.registros) {
                        data.registros.forEach(emp => {
                            const employeeType = emp.type_recam || 'OPERADOR';
                            employeeTypeMap[emp.employee_number_id] = employeeType;
                            employeeRoleMap[emp.employee_number_id] = emp.role_name || '';
                        });

                        showSummary();
                        displayEmployeeData();
                        displayAttendanceData();

                        $('#fileName').html(`<span class="text-success">${$('#formFile')[0].files[0].name} procesado correctamente</span>`);
                    } else {
                        $.messager.alert('Error', 'Error al obtener tipos de empleados', 'error');
                    }
                },
                error: function () {
                    $.messager.alert('Error', 'Error al cargar los tipos de empleados', 'error');
                }
            });
        }

        // Función para procesar los datos de asistencia - MODIFICADA para agrupar por empleado
        function processAttendanceData(data) {
            employees = [];
            attendanceRecords = [];
            summaryData = {
                totalEmployees: 0,
                totalRecords: 0,
                totalDays: 0,
                startDate: null,
                endDate: null
            };

            let currentEmployee = null;
            let dates = new Set();
            
            // Primero, identificar todos los empleados y sus registros
            for (let i = 0; i < data.length; i++) {
                const row = data[i];
                if (!row || row.length === 0) continue;

                // Detectar fila de empleado (ID numérico)
                if (/^\d+$/.test(row[0])) {
                    // Guardar el empleado anterior si existe
                    if (currentEmployee) {
                        employees.push(currentEmployee);
                    }

                    // Crear nuevo empleado
                    currentEmployee = {
                        id: row[0],
                        formattedId: formatEmployeeId(row[0]),
                        name: row[1] || 'Nombre no disponible',
                        totalAssistances: 0,
                        records: []
                    };

                    summaryData.totalEmployees++;
                }
                // Detectar registro de asistencia (formato día fecha)
                else if (currentEmployee && /^[A-Za-záéíóú]{3}\s\d{2}\/\d{2}\/\d{4}$/.test(row[0])) {
                    const dateStr = row[0];
                    const timeEntries = row[1] || '';

                    const attendanceRecord = {
                        employeeId: currentEmployee.formattedId,
                        originalEmployeeId: currentEmployee.id,
                        employeeName: currentEmployee.name,
                        date: dateStr,
                        entries: timeEntries
                    };

                    currentEmployee.records.push(attendanceRecord);
                    currentEmployee.totalAssistances++;
                    summaryData.totalRecords++;
                    dates.add(dateStr);
                }
                // Detectar total de asistencias
                else if (currentEmployee && row[0] === 'Total de Asistencias para el Empleado') {
                    currentEmployee.totalAssistances = parseInt(row[1]) || 0;
                }
            }

            // Guardar el último empleado
            if (currentEmployee) {
                employees.push(currentEmployee);
            }

            // Crear attendanceRecords ordenados por empleado y fecha
            attendanceRecords = [];
            
            // Ordenar empleados por ID numérico
            employees.sort((a, b) => {
                const idA = parseInt(a.id) || 0;
                const idB = parseInt(b.id) || 0;
                return idA - idB;
            });

            // Para cada empleado, ordenar sus registros por fecha (miércoles a miércoles)
            employees.forEach(emp => {
                // Ordenar registros del empleado por fecha
                emp.records.sort((a, b) => {
                    // Extraer fecha de los strings "Mié 12/02/2025"
                    const getDateObj = (dateStr) => {
                        const parts = dateStr.split(' ');
                        if (parts.length < 2) return new Date(0);
                        const dateParts = parts[1].split('/');
                        if (dateParts.length < 3) return new Date(0);
                        return new Date(`${dateParts[2]}-${dateParts[1]}-${dateParts[0]}`);
                    };
                    
                    const dateA = getDateObj(a.date);
                    const dateB = getDateObj(b.date);
                    return dateA - dateB;
                });
                
                // Agregar todos los registros del empleado a attendanceRecords en orden
                attendanceRecords.push(...emp.records);
            });

            if (dates.size > 0) {
                const dateArray = Array.from(dates).map(d => {
                    const parts = d.split(' ')[1].split('/');
                    return new Date(`${parts[2]}-${parts[1]}-${parts[0]}`);
                }).sort((a, b) => a - b);

                const filteredDates = dateArray.slice(1);
                summaryData.startDate = filteredDates[0];
                summaryData.endDate = filteredDates[filteredDates.length - 1];
                summaryData.totalDays = filteredDates.length;
            }
        }

        // FUNCIONES PARA CÁLCULO DE HORAS
        function parseTime(timeStr) {
            const [hours, minutes] = timeStr.split(':').map(Number);
            return { totalMinutes: (hours * 60) + minutes };
        }

        function formatTime(totalMinutes) {
            const hours = Math.floor(totalMinutes / 60);
            const minutes = totalMinutes % 60;
            return `${hours}h ${minutes}m`;
        }

        function parseExtraHoursToMinutes(extraHoursStr) {
            if (!extraHoursStr || extraHoursStr === "0h 0m") return 0;
            
            const match = extraHoursStr.match(/(\d+)h\s*(\d+)m/);
            if (match) {
                const hours = parseInt(match[1]) || 0;
                const minutes = parseInt(match[2]) || 0;
                return (hours * 60) + minutes;
            }
            return 0;
        }

        function calculateTotalMinutesWorked(entries) {
            const records = entries.split(',').map(entry => entry.trim());
            let totalMinutes = 0;

            for (let i = 0; i < records.length; i += 2) {
                if (i + 1 < records.length) {
                    const [inTime, inType] = records[i].split(' ');
                    const [outTime, outType] = records[i + 1].split(' ');
                    
                    if (inType === 'IN' && outType === 'OT') {
                        const inParsed = parseTime(inTime);
                        const outParsed = parseTime(outTime);
                        
                        let diff = outParsed.totalMinutes - inParsed.totalMinutes;
                        if (diff < 0) diff += 1440;
                        
                        totalMinutes += diff;
                    }
                }
            }

            return totalMinutes;
        }

        function calculateTotalMinutesWorkedWithTolerance(entries, toleranciaMinutos) {
            const records = entries.split(',').map(entry => entry.trim());
            let firstIn = null;
            let lastOut = null;

            for (let i = 0; i < records.length; i++) {
                const [time, type] = records[i].split(' ');
                if (type === 'IN' && !firstIn) {
                    firstIn = time;
                }
                if (type === 'OT') {
                    lastOut = time;
                }
            }

            if (!firstIn || !lastOut) return 0;

            const inTime = parseTime(firstIn);
            const outTime = parseTime(lastOut);

            const tiempoConTolerancia = (outTime.totalMinutes + toleranciaMinutos) - (inTime.totalMinutes - toleranciaMinutos);

            return tiempoConTolerancia < 0 ? tiempoConTolerancia + 1440 : tiempoConTolerancia;
        }

        function determineShiftType(timeEntries) {
            const entries = [...timeEntries];
            const firstInEntry = entries.find(entry => entry.includes('IN'));
            const lastOutEntry = [...entries].reverse().find(entry => entry.includes('OT'));

            if (!firstInEntry || !lastOutEntry) return 'Matutino';

            const [inTime] = firstInEntry.split(' ');
            const [outTime] = lastOutEntry.split(' ');

            const [inHours, inMinutes] = inTime.split(':').map(Number);
            const [outHours, outMinutes] = outTime.split(':').map(Number);

            const inTotalMinutes = inHours * 60 + inMinutes;
            const outTotalMinutes = outHours * 60 + outMinutes;

            // Turno nocturno: 
            // - Entrada después de las 18:00 (1080 minutos) 
            // - O salida antes de las 6:00 (360 minutos)
            // - O jornada que cruza la medianoche (entrada tarde y salida temprano)
            const isNightShift = (
                inTotalMinutes >= 1080 || 
                outTotalMinutes <= 360 ||
                (inTotalMinutes >= 720 && outTotalMinutes <= 480) // Jornada que cruza medianoche
            );

            return isNightShift ? 'Nocturno' : 'Matutino';
        }

        // Función principal para calcular horas de trabajo - VERSIÓN CORREGIDA CON VIERNES NOCTURNO DE 8 HORAS
        function calculateWorkHours(entries, dateStr, employeeType, roleName) {
            const [diaSemanaStr, fechaStr] = dateStr.split(' ');
            const [day, month, year] = fechaStr.split('/');
            
            // Crear fecha de manera más confiable
            const date = new Date(Date.UTC(year, month - 1, day));
            const dayOfWeek = date.getUTCDay(); // 0=Domingo, 1=Lunes, 2=Martes, 3=Miércoles, 4=Jueves, 5=Viernes, 6=Sábado
            
            // Mapa de días de la semana en español para verificación
            const diasSemana = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];

            const timeEntries = entries.split(',').map(entry => entry.trim());
            
            // Determinar el turno basado en las entradas
            const shiftType = determineShiftType(timeEntries);
            
            // Determinar si es fin de semana basado en el día de la semana (0=Domingo, 6=Sábado)
            const esFinDeSemana = (dayOfWeek === 0 || dayOfWeek === 6);
            
            // También verificar por el texto del día en español como respaldo
            const esSabadoPorTexto = diaSemanaStr.toLowerCase().includes('sáb');
            const esDomingoPorTexto = diaSemanaStr.toLowerCase().includes('dom');
            
            if (esFinDeSemana || esSabadoPorTexto || esDomingoPorTexto) {
                let realMinutes = calculateTotalMinutesWorked(entries);
                return {
                    shift: "Fin de semana",
                    expectedTime: "0h 0m",
                    realTime: formatTime(realMinutes),
                    extraHours: realMinutes > 0 ? formatTime(realMinutes) : "0h 0m",
                    entries: entries
                };
            }

            const TOLERANCIA_MINUTOS = 10;
            let realMinutesWorked = calculateTotalMinutesWorked(entries);
            let realMinutesWithTolerance = calculateTotalMinutesWorkedWithTolerance(entries, TOLERANCIA_MINUTOS);

            // Horas esperadas según el día y turno
            const EXPECTED_MINUTES_MATUTINO = 570; // 9.5 horas (todos los días)
            const EXPECTED_MINUTES_NOCTURNO_NORMAL = 510; // 8.5 horas (lunes a jueves)
            const EXPECTED_MINUTES_NOCTURNO_VIERNES = 480; // 8 horas (viernes) - CORREGIDO

            let expectedTimeDisplay = "9h 30m";
            let expectedMinutes = EXPECTED_MINUTES_MATUTINO;
            
            // Ajustar según turno y día
            if (shiftType === "Nocturno") {
                if (dayOfWeek === 5) { // Viernes
                    expectedMinutes = EXPECTED_MINUTES_NOCTURNO_VIERNES;
                    expectedTimeDisplay = "8h 0m"; // CORREGIDO a 8 horas
                } else {
                    expectedMinutes = EXPECTED_MINUTES_NOCTURNO_NORMAL;
                    expectedTimeDisplay = "8h 30m";
                }
            }

            let extraMinutes = 0;
            
            if (roleName && roleName.toUpperCase() === 'CHOFER') {
                extraMinutes = realMinutesWorked;
            }
            else {
                // Calcular exceso de jornada (si trabajó más de lo esperado)
                let excesoJornada = Math.max(0, realMinutesWorked - expectedMinutes);
                
                // Para turno matutino, también considerar horas después del límite
                if (shiftType === "Matutino" && dayOfWeek >= 1 && dayOfWeek <= 5) {
                    let extraHoursStartMinutes = 0;
                    if (dayOfWeek === 1) { // Lunes
                        extraHoursStartMinutes = 17 * 60; // 5:00 PM (17:00)
                    } else if (dayOfWeek >= 2 && dayOfWeek <= 5) { // Martes a Viernes
                        extraHoursStartMinutes = 16 * 60 + 30; // 4:30 PM (16:30)
                    }
                    
                    // Obtener la última hora de salida (OT)
                    let lastOut = null;
                    for (let i = 0; i < timeEntries.length; i++) {
                        const [time, type] = timeEntries[i].split(' ');
                        if (type === 'OT') {
                            lastOut = time;
                        }
                    }
                    
                    if (lastOut && extraHoursStartMinutes > 0) {
                        const [outHours, outMinutes] = lastOut.split(':').map(Number);
                        const outTotalMinutes = outHours * 60 + outMinutes;
                        
                        // Solo calcular extras si la salida es después del límite
                        if (outTotalMinutes > extraHoursStartMinutes) {
                            const extrasPorHoraSalida = outTotalMinutes - extraHoursStartMinutes;
                            // Las extras son el máximo entre el exceso de jornada y las horas después del límite
                            extraMinutes = Math.max(excesoJornada, extrasPorHoraSalida);
                        } else {
                            extraMinutes = excesoJornada;
                        }
                    } else {
                        extraMinutes = excesoJornada;
                    }
                } else {
                    // Para turno nocturno, solo contar el exceso de jornada
                    extraMinutes = excesoJornada;
                }
            }

            return {
                shift: shiftType,
                expectedTime: expectedTimeDisplay,
                realTime: formatTime(realMinutesWithTolerance),
                extraHours: extraMinutes > 0 ? formatTime(extraMinutes) : "0h 0m",
                entries: entries
            };
        }

        // Función para mostrar el resumen
        function showSummary() {
            if (employees.length === 0) {
                $('#summaryContent').html('<p>No hay datos de asistencia cargados</p>');
                return;
            }

            const startDate = new Date($('#inicio_fecha').val());
            const endDate = new Date($('#fin_fecha').val());

            const empleadosEnRango = new Set();
            let totalRegistrosEnRango = 0;
            let fechasUnicasEnRango = new Set();

            attendanceRecords.forEach(record => {
                const [_, fechaStr] = record.date.split(' ');
                const [day, month, year] = fechaStr.split('/');
                const recordDate = new Date(`${year}-${month}-${day}`);

                if (recordDate >= startDate && recordDate <= endDate) {
                    empleadosEnRango.add(record.employeeId);
                    totalRegistrosEnRango++;
                    fechasUnicasEnRango.add(record.date);
                }
            });

            let summaryContent = `
                <h4 class="mb-4">Resumen de Asistencias</h4>
                <div class="row">
                    <div class="col-md-4">
                        <div class="card summary-card">
                            <div class="card-body">
                                <h5 class="card-title">Empleados</h5>
                                <p class="card-text display-4">${empleadosEnRango.size}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card summary-card">
                            <div class="card-body">
                                <h5 class="card-title">Registros</h5>
                                <p class="card-text display-4">${totalRegistrosEnRango}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card summary-card">
                            <div class="card-body">
                                <h5 class="card-title">Días</h5>
                                <p class="card-text display-4">${fechasUnicasEnRango.size}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="card summary-card">
                            <div class="card-body">
                                <h5 class="card-title">Período de Referencia</h5>
                                <p class="card-text">
                                    <strong>De miércoles a miércoles:</strong><br>
                                    ${$('#inicio_fecha').val()} a ${$('#fin_fecha').val()} 
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card summary-card">
                            <div class="card-body">
                                <h5 class="card-title">Promedio por empleado</h5>
                                <p class="card-text">
                                    ${empleadosEnRango.size > 0 ? (totalRegistrosEnRango / empleadosEnRango.size).toFixed(1) : 0} registros
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <h5 class="mt-4 mb-3">Top 5 Empleados con más registros</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Registros</th>
                            </tr>
                        </thead>
                        <tbody>`;

            const registrosPorEmpleado = {};
            attendanceRecords.forEach(record => {
                const [_, fechaStr] = record.date.split(' ');
                const [day, month, year] = fechaStr.split('/');
                const recordDate = new Date(`${year}-${month}-${day}`);

                if (recordDate >= startDate && recordDate <= endDate) {
                    if (!registrosPorEmpleado[record.employeeId]) {
                        registrosPorEmpleado[record.employeeId] = {
                            id: record.employeeId,
                            name: record.employeeName,
                            count: 0
                        };
                    }
                    registrosPorEmpleado[record.employeeId].count++;
                }
            });

            const topEmployees = Object.values(registrosPorEmpleado)
                .sort((a, b) => b.count - a.count)
                .slice(0, 5);

            topEmployees.forEach(emp => {
                summaryContent += `
                    <tr>
                        <td>${emp.id}</td>
                        <td>${emp.name}</td>
                        <td>${emp.count}</td>
                    </tr>`;
            });

            summaryContent += `
                        </tbody>
                    </table>
                </div>`;

            $('#summaryContent').html(summaryContent);
        }

        // Función para mostrar datos de empleados
        function displayEmployeeData() {
            if (employees.length === 0) {
                $.messager.alert('Información', 'No hay datos de empleados en el archivo cargado', 'info');
                return;
            }

            const startDate = new Date($('#inicio_fecha').val());
            const endDate = new Date($('#fin_fecha').val());

            const processedEmployees = employees.map(emp => {
                const validRecords = emp.records.filter(record => {
                    const [_, fechaStr] = record.date.split(' ');
                    const [day, month, year] = fechaStr.split('/');
                    const recordDate = new Date(`${year}-${month}-${day}`);
                    return recordDate >= startDate && recordDate <= endDate;
                });

                return {
                    ...emp,
                    records: validRecords,
                    totalAsistencias: validRecords.length
                };
            });

            $('#employeeData').datagrid({
                columns: [[
                    { field: 'employee_number_id', title: 'ID', width: 40, sortable: true, align: 'center' },
                    { field: 'name', title: 'Nombre', width: 300, sortable: true },
                    { field: 'role_name', title: 'Puesto', width: 200, sortable: true },
                    {
                        field: 'type_recam',
                        title: 'Tipo',
                        width: 140,
                        sortable: true,
                        align: 'center',
                        formatter: function (value, row) {
                            const empType = employeeTypeMap[row.employee_number_id] || 'OPERADOR';
                            return empType;
                        },
                        styler: function (value, row) {
                            const empType = employeeTypeMap[row.employee_number_id] || 'OPERADOR';
                            if (empType === 'OPERADOR') {
                                return 'background-color: #577bea; color: white; font-weight: bold;';
                            } else if (empType === 'ADMINISTRATIVO') {
                                return 'background-color: #f5b041; color: white; font-weight: bold;';
                            }
                            return '';
                        }
                    },
                    {
                        field: 'totalAsistencias',
                        title: 'Asistencias',
                        width: 80,
                        align: 'center',
                        formatter: function (value, row) {
                            const emp = processedEmployees.find(e => e.formattedId == row.employee_number_id);
                            const empType = employeeTypeMap[row.employee_number_id] || 'OPERADOR';
                            const diasEsperados = empType === 'ADMINISTRATIVO' ? 6 : 7;
                            const diasActuales = emp ? emp.totalAsistencias : 0;

                            let icon = '';
                            if (diasActuales < diasEsperados) {
                                icon = ' <i class="bi bi-exclamation-triangle" title="Faltan días"></i>';
                            } else if (diasActuales > diasEsperados) {
                                icon = ' <i class="bi bi-check-circle" title="Completo"></i>';
                            }

                            return `${diasActuales} / ${diasEsperados}${icon}`;
                        },
                        styler: function (value, row) {
                            const emp = processedEmployees.find(e => e.formattedId == row.employee_number_id);
                            const empType = employeeTypeMap[row.employee_number_id] || 'OPERADOR';
                            const diasEsperados = empType === 'ADMINISTRATIVO' ? 6 : 7;
                            const diasActuales = emp ? emp.totalAsistencias : 0;

                            if (diasActuales < diasEsperados) {
                                return 'background-color:#ffe6e6;color:#d32f2f;font-weight:bold;';
                            } else if (diasActuales > diasEsperados) {
                                return 'background-color:#e6f7e6;color:#2e7d32;';
                            } else if (diasActuales === diasEsperados) {
                                return 'background-color:#e6f7e6;';
                            }
                        }
                    },
                    {
                        field: 'estadoAsistencia',
                        title: 'Estado',
                        width: 80,
                        align: 'center',
                        formatter: function (value, row) {
                            const emp = processedEmployees.find(e => e.formattedId == row.employee_number_id);
                            const empType = employeeTypeMap[row.employee_number_id] || 'OPERADOR';
                            const diasEsperados = empType === 'ADMINISTRATIVO' ? 6 : 7;
                            const diasActuales = emp ? emp.totalAsistencias : 0;

                            if (diasActuales < diasEsperados) {
                                return '<span class="badge bg-danger">Incompleto</span>';
                            } else if (diasActuales > diasEsperados) {
                                return '<span class="badge bg-success">Completo+</span>';
                            } else {
                                return '<span class="badge bg-success">Completo</span>';
                            }
                        }
                    },
                    {
                        field: 'vacaciones',
                        title: 'Días Vacaciones',
                        width: 60,
                        align: 'center',
                        formatter: function (value, row) {
                            if (!vacationsData || !vacationsData.registros || !vacationsData.registros[row.employee_number_id]) {
                                return '<span class="text-muted">N/A</span>';
                            }
                            const vacaciones = vacationsData.registros[row.employee_number_id];
                            const diasAprobados = vacaciones.aprobados || 0;
                            return `
                                <a href="javascript:void(0)" 
                                   onclick="showVacationDetails('${row.employee_number_id}')" 
                                   class="vacation-link"
                                   title="Aprobados: ${diasAprobados} días">
                                    ${diasAprobados} días
                                </a>`;
                        }
                    },
                    {
                        field: 'action',
                        title: 'Acciones',
                        width: 100,
                        align: 'center',
                        formatter: function (value, row) {
                            return `<button class="btn btn-secondary" onclick="viewEmployeeDetails('${row.employee_number_id}')"><i class="bi bi-clipboard-pulse"></i></button>`;
                        }
                    }
                ]],
                rownumbers: true,
                singleSelect: true,
                pagination: false
            });

            const employeeIds = processedEmployees.map(emp => emp.formattedId).join(',');
            $.messager.progress({ title: 'Cargando', msg: 'Buscando información de empleados...' });

            $.ajax({
                url: 'index.php?c=empleados&m=consultarIdEmpleado',
                method: 'get',
                data: { num_emp: employeeIds },
                dataType: 'json',
                success: function (data) {
                    $.messager.progress('close');
                    if (data && data.registros) {
                        const combinedData = data.registros.map(emp => {
                            const excelEmp = processedEmployees.find(e => e.formattedId == emp.employee_number_id);
                            return {
                                ...emp,
                                totalAsistencias: excelEmp ? excelEmp.totalAsistencias : 0
                            };
                        });
                        $('#employeeData').datagrid('loadData', combinedData);
                        $('#employeeData').datagrid('enableFilter');
                        showComplianceSummary(combinedData);
                    } else {
                        $.messager.alert('Advertencia', 'No se encontraron empleados coincidentes en la base de datos', 'warning');
                    }
                },
                error: function () {
                    $.messager.progress('close');
                    $.messager.alert('Error', 'Error al cargar los datos de empleados', 'error');
                }
            });
        }
        
        function showComplianceSummary(employeesData) {
            let totalOperadores = 0;
            let totalAdministrativos = 0;
            let cumplenOperadores = 0;
            let cumplenAdministrativos = 0;

            employeesData.forEach(emp => {
                const empType = employeeTypeMap[emp.employee_number_id] || 'OPERADOR';
                const diasEsperados = empType === 'ADMINISTRATIVO' ? 6 : 7;
                const diasActuales = emp.totalAsistencias || 0;

                if (empType === 'OPERADOR') {
                    totalOperadores++;
                    if (diasActuales >= 7) cumplenOperadores++;
                } else if (empType === 'ADMINISTRATIVO') {
                    totalAdministrativos++;
                    if (diasActuales >= 6) cumplenAdministrativos++;
                }
            });

            let summaryContent = $('#summaryContent').html();
            summaryContent += `
                <div class="row mt-4">
                    <div class="col-md-12">
                        <h5>Resumen de Cumplimiento</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card summary-card">
                                    <div class="card-body">
                                        <h6 class="card-title">OPERADOR (Requieren 7 días)</h6>
                                        <div class="d-flex justify-content-between">
                                            <span>Total: ${totalOperadores}</span>
                                            <span class="text-success">Cumplen: ${cumplenOperadores}</span>
                                            <span class="text-danger">No cumplen: ${totalOperadores - cumplenOperadores}</span>
                                        </div>
                                        <div class="progress mt-2">
                                            <div class="progress-bar bg-success" style="width: ${totalOperadores > 0 ? (cumplenOperadores / totalOperadores * 100) : 0}%">
                                                ${totalOperadores > 0 ? Math.round(cumplenOperadores / totalOperadores * 100) : 0}%
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card summary-card">
                                    <div class="card-body">
                                        <h6 class="card-title">ADMINISTRATIVO (Requieren 6 días)</h6>
                                        <div class="d-flex justify-content-between">
                                            <span>Total: ${totalAdministrativos}</span>
                                            <span class="text-success">Cumplen: ${cumplenAdministrativos}</span>
                                            <span class="text-danger">No cumplen: ${totalAdministrativos - cumplenAdministrativos}</span>
                                        </div>
                                        <div class="progress mt-2">
                                            <div class="progress-bar bg-success" style="width: ${totalAdministrativos > 0 ? (cumplenAdministrativos / totalAdministrativos * 100) : 0}%">
                                                ${totalAdministrativos > 0 ? Math.round(cumplenAdministrativos / totalAdministrativos * 100) : 0}%
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;

            $('#summaryContent').html(summaryContent);
        }

        function showVacationDetails(employeeId) {
            const employee = $('#employeeData').datagrid('getRows').find(row => row.employee_number_id == employeeId);
            const employeeName = employee ? employee.name : 'Empleado ' + employeeId;

            const vacaciones = vacationsData.registros[employeeId] || {
                aprobados: 0,
                pendientes: 0,
                usados: 0,
                disponibles: 0,
                creados: 0,
                rechazados: 0,
                total: 0
            };

            const solicitudes = vacationsData.detalles[employeeId] || [];

            let content = `
                <div class="vacation-details">
                    <h4>Detalles de Vacaciones</h4>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Empleado:</strong> ${employeeName}</p>
                            <p><strong>ID:</strong> ${employeeId}</p>
                            <p><strong>Fecha Ingreso:</strong> ${vacaciones.hire_date || 'N/A'}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Total días solicitados:</strong> ${vacaciones.total}</p>
                            <p><strong>Días disponibles:</strong> ${vacaciones.disponibles}</p>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Resumen</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Estado</th>
                                            <th>Días</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><td>Creadas</td><td>${vacaciones.creados}</td></tr>
                                        <tr><td>En Proceso</td><td>${vacaciones.pendientes}</td></tr>
                                        <tr><td>Aprobadas</td><td>${vacaciones.aprobados}</td></tr>
                                        <tr><td>Rechazadas</td><td>${vacaciones.rechazados}</td></tr>
                                        <tr class="table-warning"><td>Usados</td><td>${vacaciones.usados}</td></tr>
                                        <tr class="table-success"><td><strong>Disponibles</strong></td><td><strong>${vacaciones.disponibles}</strong></td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5>Solicitudes (${solicitudes.length})</h5>
                            <div style="max-height: 300px; overflow-y: auto;">
                                <table class="table table-sm table-striped">
                                    <thead>
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Días</th>
                                            <th>Estado</th>
                                            <th>Período</th>
                                        </tr>
                                    </thead>
                                    <tbody>`;

            solicitudes.forEach(sol => {
                content += `
                                        <tr>
                                            <td>${sol.request_date}</td>
                                            <td>${sol.days}</td>
                                            <td><span class="badge ${getStatusBadgeClass(sol.estado)}">${sol.estado}</span></td>
                                            <td>${sol.tipo_periodo}</td>
                                        </tr>`;
            });

            content += `
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>`;

            $.messager.alert({
                title: `Vacaciones: ${employeeName}`,
                msg: content,
                width: 900,
                height: 650
            });
        }

        function getStatusBadgeClass(status) {
            switch (status) {
                case 'APROBADA': return 'bg-success';
                case 'PROCESO': return 'bg-warning text-dark';
                case 'CREADA': return 'bg-info';
                case 'RECHAZADA': return 'bg-danger';
                default: return 'bg-secondary';
            }
        }

        // Función para mostrar registros de asistencia
        function displayAttendanceData() {
            const startDate = new Date($('#inicio_fecha').val());
            const endDate = new Date($('#fin_fecha').val());

            const filteredRecords = attendanceRecords.filter(record => {
                const [_, fechaStr] = record.date.split(' ');
                const [day, month, year] = fechaStr.split('/');
                const recordDate = new Date(`${year}-${month}-${day}`);
                return recordDate >= startDate && recordDate <= endDate;
            });

            const formattedData = filteredRecords.map(record => {
                const employeeType = employeeTypeMap[record.employeeId] || 'OPERADOR';
                const roleName = employeeRoleMap[record.employeeId] || '';
                
                const hoursData = calculateWorkHours(record.entries, record.date, employeeType, roleName);
                return {
                    employeeId: record.employeeId,
                    employeeName: record.employeeName,
                    date: record.date,
                    shift: hoursData.shift,
                    expectedTime: hoursData.expectedTime,
                    realTime: hoursData.realTime,
                    extraHours: hoursData.extraHours,
                    extraMinutes: parseExtraHoursToMinutes(hoursData.extraHours), // Campo adicional para facilitar el filtro
                    entries: record.entries,
                    employeeType: employeeType
                };
            });

            $('#attendanceData').datagrid({
                columns: [[
                    { field: 'employeeId', title: 'ID', width: 40, sortable: true, align: 'center' },
                    { field: 'employeeName', title: 'Nombre', width: 200, sortable: true },
                    { field: 'date', title: 'Fecha', width: 120, sortable: true, align: 'center' },
                    {
                        field: 'shift',
                        title: 'Turno',
                        width: 100,
                        align: 'center',
                        styler: function (value, row) {
                            if (value === "Nocturno") {
                                return 'background-color:#e6f3ff;color:#0066cc;font-weight:bold;';
                            } else if (value === "Fin de semana") {
                                return 'background-color:#fff2e6;color:#ff6600;';
                            } else if (value === "Matutino") {
                                return 'background-color:#abebc6;color:#000;';
                            }
                        }
                    },
                    { field: 'expectedTime', title: 'Hr Base', width: 80, align: 'center' },
                    { field: 'realTime', title: 'Hr Trabajadas', width: 90, align: 'center' },
                    {
                        field: 'extraHours',
                        title: 'Horas Extras',
                        width: 84,
                        align: 'center',
                        styler: function (value, row) {
                            // Convertir el valor de horas extras a minutos para comparar
                            const extraMinutes = parseExtraHoursToMinutes(value);
                            
                            // Si tiene 50 minutos o más de horas extras, aplicar color rojo
                            if (extraMinutes >= 50) {
                                return 'background-color:#ff0000;color:white;font-weight:bold;';
                            }
                            // Si tiene horas extras pero menos de 50 minutos, aplicar color naranja suave
                            else if (extraMinutes > 0) {
                                if (row.shift === "Nocturno") {
                                    return 'background-color:#e6f3ff;color:#0066cc;font-weight:bold;';
                                } else {
                                    return 'background-color:#ffe6e6;color:#d32f2f;font-weight:bold;';
                                }
                            }
                        },
                        formatter: function (value, row) {
                            // Mantener el formato original
                            return value;
                        }
                    },
                    { field: 'entries', title: 'Registros', width: 280 }
                ]],
                data: formattedData,
                rownumbers: true,
                singleSelect: true,
                pagination: false
            });
            $('#attendanceData').datagrid('enableFilter');
        }

        function viewEmployeeDetails(employeeId) {
            const employeeType = employeeTypeMap[employeeId] || 'OPERADOR';
            const roleName = employeeRoleMap[employeeId] || '';

            const startDate = new Date($('#inicio_fecha').val());
            const endDate = new Date($('#fin_fecha').val());

            const excelEmployee = employees.find(emp => emp.formattedId === employeeId);

            const filteredRecords = excelEmployee ? excelEmployee.records.filter(record => {
                const [_, fechaStr] = record.date.split(' ');
                const [day, month, year] = fechaStr.split('/');
                const recordDate = new Date(`${year}-${month}-${day}`);
                return recordDate >= startDate && recordDate <= endDate;
            }) : [];

            const vacaciones = vacationsData?.registros?.[employeeId] || {
                aprobados: 0,
                pendientes: 0,
                usados: 0,
                disponibles: 0
            };

            $.ajax({
                url: 'index.php?c=empleados&m=consultarIdEmpleado',
                method: 'GET',
                data: { num_emp: employeeId },
                dataType: 'json',
                success: function (response) {
                    if (response.error || !response.registros || response.registros.length === 0) {
                        $.messager.alert('Error', response.msg || 'No se encontraron datos para este empleado', 'error');
                        return;
                    }

                    const dbEmployee = response.registros[0];

                    const recordsHtml = filteredRecords.map(record => {
                        const hoursData = calculateWorkHours(record.entries, record.date, employeeType, roleName);
                        return `
                            <tr>
                                <td>${record.date}</td>
                                <td>${record.entries.split(',').length}</td>
                                <td>${hoursData.realTime}</td>
                                <td>${hoursData.extraHours}</td>
                            </tr>`;
                    }).join('');

                    const diasEsperados = employeeType === 'ADMINISTRATIVO' ? 6 : 7;
                    const diasActuales = filteredRecords.length;
                    const cumplimientoClass = diasActuales < diasEsperados ? 'text-danger' : 'text-success';
                    const cumplimientoIcon = diasActuales < diasEsperados ?
                        '<i class="bi bi-exclamation-triangle"></i>' :
                        '<i class="bi bi-check-circle"></i>';

                    let content = `
                        <div class="employee-details">
                            <h4>Detalles del Empleado</h4>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <p><strong>ID:</strong> ${dbEmployee.employee_number_id}</p>
                                    <p><strong>Nombre:</strong> ${dbEmployee.name}</p>
                                    <p><strong>Tipo:</strong> ${employeeType}</p>
                                    <p><strong>Días Esperados:</strong> ${diasEsperados}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Departamento:</strong> ${dbEmployee.department || 'N/A'}</p>
                                    <p><strong>Supervisor:</strong> ${dbEmployee.supervisor || 'N/A'}</p>
                                    <p><strong>Fecha Ingreso:</strong> ${dbEmployee.hire_date || 'N/A'}</p>
                                    <p><strong>Asistencias:</strong> <span class="${cumplimientoClass}">${diasActuales} días ${cumplimientoIcon}</span></p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Vacaciones</h5>
                                    <table class="table table-bordered table-sm">
                                        <tbody>
                                            <tr><td>Aprobados</td><td>${vacaciones.aprobados}</td></tr>
                                            <tr><td>Pendientes</td><td>${vacaciones.pendientes}</td></tr>
                                            <tr><td>Usados</td><td>${vacaciones.usados}</td></tr>
                                            <tr class="table-success"><td>Disponibles</td><td>${vacaciones.disponibles}</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h5>Registros de Asistencia (${filteredRecords.length})</h5>
                                    <div style="max-height: 300px; overflow-y: auto;">
                                        <table class="table table-bordered table-sm">
                                            <thead>
                                                <tr><th>Fecha</th><th>Registros</th><th>Horas</th><th>Extras</th></tr>
                                            </thead>
                                            <tbody>
                                                ${recordsHtml}
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>`;

                    $.messager.alert({
                        title: `Detalles: ${dbEmployee.name}`,
                        msg: content,
                        width: 900,
                        height: 600
                    });
                },
                error: function (xhr, status, error) {
                    $.messager.alert('Error', 'Error al obtener los detalles del empleado: ' + error, 'error');
                }
            });
        }

        function resetData() {
            employees = [];
            attendanceRecords = [];
            summaryData = {};
            vacationsData = {};
            employeeTypeMap = {};
            employeeRoleMap = {};
            $('#employeeData').datagrid('loadData', []);
            $('#attendanceData').datagrid('loadData', []);
            $('#summaryContent').html('<p>Suba un archivo Excel para comenzar</p>');
        }

        function exportToExcel() {
            const data = $('#attendanceData').datagrid('getData').rows;

            if (!data || data.length === 0) {
                $.messager.alert('Advertencia', 'No hay datos para exportar', 'warning');
                return;
            }

            const ws = XLSX.utils.json_to_sheet(data.map(item => {
                return {
                    'ID Empleado': item.employeeId,
                    'Nombre': item.employeeName,
                    'Fecha': item.date,
                    'Turno': item.shift,
                    'Hr Base': item.expectedTime,
                    'Hr Trabajadas': item.realTime,
                    'Horas Extras': item.extraHours,
                    'Registros': item.entries
                };
            }));

            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Horas Extras");

            const fecha = new Date().toISOString().slice(0, 10);
            XLSX.writeFile(wb, `Horas_Extras_${fecha}.xlsx`);
        }
    </script>
</body>

</html>