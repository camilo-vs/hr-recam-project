<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Gestor de recursos humanos RECAM CORTELASER">
    <link rel="icon" type="image/x-icon" href="assets/img/logo_ico.ico">
    <meta name="author" content="Juan Camilo">
    <title>Sistema NOM-035 – Recam Laser</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script type="text/javascript" src="assets/easyui/js/jquery.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
    <link href="assets/css/norma_035.css" rel="stylesheet">
</head>

<body class="bg-light d-flex flex-column min-vh-100">
    <!-- Logo de la empresa en el centro -->
    <div class="container mt-4 mb-3 text-center">
        <img src="assets/img/logos/recam_logo_black.png" alt="Logo" style="max-height: 120px;" id="base_focus">
    </div>

    <!-- Contenedor principal dinámico -->
    <div id="mainContainer" class="container py-4 flex-grow-1">
        <!-- Se mostrará dinámicamente: pantalla de inicio o formularios -->
    </div>

    <!-- Botón flotante para volver al inicio -->
    <button id="floatingHomeBtn" class="btn btn-primary btn-floating shadow" style="display: none;"
        onclick="volverAlInicio()">
        <i class="bi bi-house-door"></i>
    </button>

    <!-- Footer -->
    <footer class="footer mt-auto" style="background: black;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-light" style="opacity: 0.7;">
                        <i class="bi bi-c-circle me-1"></i>2026 Recam Laser. Todos los derechos reservados.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="d-flex align-items-center justify-content-md-end gap-3">
                        <span class="protocol-badge" style="color:white">
                            <i class="bi bi-shield-check"></i> NOM-035-STPS-2018
                        </span>
                        <span class="text-light" style="opacity: 0.7;">
                            Versión 2.0
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Plantillas HTML -->
    <template id="templateWelcome">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-10 col-xl-9">
                <!-- Tarjeta principal con diseño más profesional -->
                <div class="welcome-card card border-0 shadow-sm mb-4" style="background: black;">
                    <div class="card-header bg-white text-dark border-0 py-3">
                        <div class="d-flex flex-column align-items-center text-center">
                            <h1 class="h3 fw-bold mb-1"><i class="bi bi-clipboard2-check fs-2 mb-2"></i> Sistema de
                                Evaluación NOM-035</h1>
                            <p class="small text-dark mb-0">Factores de Riesgo Psicosocial</p>
                        </div>
                    </div>


                    <div class="card-body p-4">
                        <!-- Separador visual -->
                        <hr class="my-4">

                        <!-- Entrada de número de empleado (solo se muestra si no hay empleado verificado) -->
                        <div id="employeeIdSection" class="employee-id-section mb-4">
                            <h4 class="text-white fw-semibold mb-3">
                                <i class="bi bi-person-badge me-2"></i>IDENTIFICACIÓN DE EMPLEADO
                            </h4>

                            <div class="input-group input-group-lg shadow-sm">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="bi bi-person-gear text-secondary"></i>
                                </span>
                                <input type="number" class="form-control border-start-0" id="employeeId"
                                    placeholder="Ingrese su número de empleado" min="1"
                                    onkeypress="if(event.key === 'Enter') verificarEmpleado()">
                                <button class="btn btn-dark px-4 text-light" type="button"
                                    onclick="verificarEmpleado()">
                                    <i class="bi bi-arrow-right me-2"></i>Continuar
                                </button>
                            </div>

                            <div class="mt-2">
                                <small class="text-ligth">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    Solo números permitidos. Presione Enter o haga clic en Continuar.
                                </small>
                            </div>

                            <div id="employeeValidation" class="validation-message mt-2"></div>
                        </div>

                        <!-- Información del empleado (aparece después de la validación o cuando ya está verificado) -->
                        <div id="employeeInfoContainer" class="mt-3"></div>
                    </div>
                </div>

                <!-- Panel de cuestionarios (se muestra automáticamente si hay empleado verificado) -->
                <div class="card border-0 shadow-sm" id="cont_encuesta" style="display: none;">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="fw-semibold mb-0 text-dark">
                            <i class="bi bi-clipboard2-data me-2"></i>CUESTIONARIOS DISPONIBLES
                        </h5>
                    </div>

                    <div class="card-body p-4">
                        <!-- Alertas informativas -->
                        <div class="alert alert-light border mb-4">
                            <div class="d-flex">
                                <div class="me-3">
                                    <i class="bi bi-info-circle fs-5 text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="alert-heading fw-semibold mb-2">Procedimiento de evaluación</h6>
                                    <p class="mb-2 small">El sistema consta de dos cuestionarios secuenciales:</p>
                                    <ol class="mb-0 small">
                                        <li class="mb-1">
                                            <strong class="text-dark">Guía de Referencia I:</strong><br>
                                            <span class="text-muted">Identificación de trabajadores sujetos a
                                                acontecimientos traumáticos severos.</span>
                                        </li>
                                        <li>
                                            <strong class="text-dark">Guía de Referencia III:</strong><br>
                                            <span class="text-muted">Identificación de factores de riesgo psicosocial y
                                                evaluación del entorno organizacional.</span>
                                        </li>
                                    </ol>
                                </div>
                            </div>
                        </div>

                        <!-- Tarjetas de cuestionarios -->
                        <div class="row g-3">
                            <!-- Cuestionario 1 -->
                            <div class="col-md-6">
                                <div class="card border h-100 hover-shadow" id="surveyCard1">
                                    <div class="card-body p-3">
                                        <div class="d-flex align-items-start mb-3">
                                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                                <i class="bi bi-clipboard2-pulse fs-4 text-primary"></i>
                                            </div>
                                            <div>
                                                <h6 class="card-title fw-semibold mb-1 text-dark">Guía de Referencia I
                                                </h6>
                                                <!-- El badge se actualizará dinámicamente -->
                                                <span id="badgeEncuesta1"
                                                    class="badge bg-warning bg-opacity-20 text-warning border border-warning border-opacity-25">Pendiente</span>
                                            </div>
                                        </div>

                                        <p class="card-text small text-muted mb-3">
                                            Evaluación preliminar para identificar exposición a eventos traumáticos
                                            severos en el entorno laboral.
                                        </p>

                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="bi bi-clock me-1"></i>Aprox. 10 min
                                            </small>
                                            <!-- El botón se actualizará dinámicamente -->
                                            <button id="btnEncuesta1" class="btn btn-outline-primary btn-sm px-3"
                                                onclick="iniciarEncuesta1()">
                                                <i class="bi bi-play-fill me-1"></i>Iniciar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Cuestionario 2 -->
                            <div class="col-md-6">
                                <div class="card border h-100 hover-shadow" id="surveyCard2">
                                    <div class="card-body p-3">
                                        <div class="d-flex align-items-start mb-3">
                                            <div class="bg-dark bg-opacity-10 p-2 rounded me-3">
                                                <i class="bi bi-clipboard2-data fs-4 text-dark"></i>
                                            </div>
                                            <div>
                                                <h6 class="card-title fw-semibold mb-1 text-dark">Guía de Referencia III
                                                </h6>
                                                <!-- El badge se actualizará dinámicamente -->
                                                <span id="badgeEncuesta2"
                                                    class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25">Bloqueado</span>
                                            </div>
                                        </div>

                                        <p class="card-text small text-muted mb-3">
                                            Evaluación completa de factores de riesgo psicosocial y análisis del entorno
                                            organizacional.
                                        </p>

                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="bi bi-clock me-1"></i>Aprox. 25 min
                                            </small>
                                            <!-- El botón se actualizará dinámicamente -->
                                            <button id="btnEncuesta2" class="btn btn-outline-secondary btn-sm px-3"
                                                onclick="iniciarEncuesta2()" disabled>
                                                <i class="bi bi-lock me-1"></i>Bloqueado
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Nota importante -->
                        <div class="alert alert-light border mt-4">
                            <div class="d-flex">
                                <div class="me-3">
                                    <i class="bi bi-exclamation-triangle fs-5 text-warning"></i>
                                </div>
                                <div>
                                    <h6 class="alert-heading fw-semibold mb-1 text-dark">Restricción de acceso</h6>
                                    <p class="mb-0 small text-muted">
                                        Para garantizar la validez del proceso, debe completar la Guía de Referencia I
                                        antes de poder acceder a la Guía de Referencia III.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <template id="templateSurvey1">
        <!-- Encuesta Guía de Referencia I -->
        <div class="card shadow-lg mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">
                        <i class="bi bi-clipboard2-pulse me-2"></i>Guía de Referencia I
                        <small class="d-block fs-6 mt-1">Acontecimientos Traumáticos Severos</small>
                    </h5>
                </div>
                <div>
                    <span class="badge bg-light text-primary me-2">Empleado: <span
                            id="currentEmployeeId1"></span></span>
                    <button class="btn btn-sm btn-outline-light" onclick="confirmarVolver()">
                        <i class="bi bi-arrow-left"></i> Volver
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Barra de progreso -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <label class="form-label fw-bold">Progreso del cuestionario</label>
                        <span id="progressText1" class="text-primary fw-bold">0%</span>
                    </div>
                    <div class="progress" style="height: 12px;">
                        <div id="progressBar1" class="progress-bar progress-bar-striped" style="width: 0%"></div>
                    </div>
                </div>

                <form id="formSurvey1">
                    <!-- Instrucciones -->
                    <div class="alert alert-info mb-4">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Instrucción:</strong> A continuación, se presentarán una serie de enunciados acerca de
                        la actividad laboral que usted realiza. Es necesario contestar a todos los enunciados, marcando
                        la respuesta que más se acerca a las condiciones en las que realiza su actividad laboral. No hay
                        respuestas buenas ni malas, agradecemos su sinceridad.
                    </div>
                    <!-- Pregunta 1 - CON ESPECIFICACIÓN DE EVENTOS -->
                    <div class="card question-card mb-4 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-start mb-3">
                                <span class="question-number">1</span>
                                <div class="w-100">
                                    <p class="fw-bold mb-3 requerido">
                                        ¿Ha presenciado o sufrido alguna vez, acontecimiento traumático?
                                    </p>

                                    <!-- Opciones Sí/No para la pregunta principal -->
                                    <div class="mb-4">
                                        <div class="d-flex gap-3">
                                            <button type="button" class="btn btn-outline-success btn-option"
                                                onclick="respuestaP1('SI', 1)">
                                                <i class="bi bi-check-circle me-2"></i>Sí
                                            </button>
                                            <button type="button" class="btn btn-outline-danger btn-option"
                                                onclick="respuestaP1('NO', 1)">
                                                <i class="bi bi-x-circle me-2"></i>No
                                            </button>
                                        </div>
                                        <div id="validationP1" class="validation-message">
                                            Por favor, seleccione una opción para continuar
                                        </div>
                                    </div>

                                    <!-- Sección para especificar eventos -->
                                    <div id="eventosTraumaticos1" class="fade-section mt-4">
                                        <div class="alert alert-info">
                                            <i class="bi bi-info-circle me-2"></i>
                                            Por favor, marque <strong>todas las opciones</strong> que correspondan a los
                                            acontecimientos que ha presenciado o sufrido.
                                        </div>

                                        <div class="mb-4">
                                            <p class="fw-bold mb-3 requerido">Especifique el(los) acontecimiento(s):</p>
                                            <div id="listaEventos1" class="mb-3">
                                                <!-- Los eventos se generarán dinámicamente -->
                                            </div>
                                            <div id="validationEventos1" class="validation-message">
                                                Debe seleccionar al menos un acontecimiento traumático
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="p1" id="p1_1">
                            <input type="hidden" name="eventos_seleccionados" id="eventosSeleccionados1">
                        </div>
                    </div>

                    <!-- Preguntas 2 a 15 -->
                    <div id="bloquePreguntas1" class="fade-section">
                        <div class="section-header mb-4 mt-5">
                            <h6 class="fw-bold mb-2 text-primary">
                                <i class="bi bi-clock-history me-2"></i>II. Recuerdos persistentes sobre el
                                acontecimiento (durante el último mes)
                            </h6>
                        </div>

                        <!-- Pregunta 2 -->
                        <div class="card question-card mb-3 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-start mb-3">
                                    <span class="question-number">2</span>
                                    <p class="fw-bold mb-0">
                                        ¿Ha tenido recuerdos recurrentes sobre el acontecimiento que le provocan
                                        malestares?
                                    </p>
                                </div>
                                <div class="btn-group">
                                    <input type="radio" class="btn-check" name="p2" id="p2_si_1" value="SI"
                                        onchange="responderPregunta(2, 'SI')">
                                    <label class="btn btn-outline-success" for="p2_si_1">
                                        <i class="bi bi-check-circle me-1"></i>Sí
                                    </label>
                                    <input type="radio" class="btn-check" name="p2" id="p2_no_1" value="NO"
                                        onchange="responderPregunta(2, 'NO')">
                                    <label class="btn btn-outline-danger" for="p2_no_1">
                                        <i class="bi bi-x-circle me-1"></i>No
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Pregunta 3 -->
                        <div class="card question-card mb-3 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-start mb-3">
                                    <span class="question-number">3</span>
                                    <p class="fw-bold mb-0">
                                        ¿Ha tenido sueños de carácter recurrente sobre el acontecimiento que le producen
                                        malestar?
                                    </p>
                                </div>
                                <div class="btn-group">
                                    <input type="radio" class="btn-check" name="p3" id="p3_si_1" value="SI"
                                        onchange="responderPregunta(3, 'SI')">
                                    <label class="btn btn-outline-success" for="p3_si_1">
                                        <i class="bi bi-check-circle me-1"></i>Sí
                                    </label>
                                    <input type="radio" class="btn-check" name="p3" id="p3_no_1" value="NO"
                                        onchange="responderPregunta(3, 'NO')">
                                    <label class="btn btn-outline-danger" for="p3_no_1">
                                        <i class="bi bi-x-circle me-1"></i>No
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Pregunta 4 -->
                        <div class="card question-card mb-3 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-start mb-3">
                                    <span class="question-number">4</span>
                                    <p class="fw-bold mb-0">
                                        ¿Ha tenido la sensación de que el acontecimiento vuelve a suceder o actúa como
                                        si estuviera sucediendo?
                                    </p>
                                </div>
                                <div class="btn-group">
                                    <input type="radio" class="btn-check" name="p4" id="p4_si_1" value="SI"
                                        onchange="responderPregunta(4, 'SI')">
                                    <label class="btn btn-outline-success" for="p4_si_1">
                                        <i class="bi bi-check-circle me-1"></i>Sí
                                    </label>
                                    <input type="radio" class="btn-check" name="p4" id="p4_no_1" value="NO"
                                        onchange="responderPregunta(4, 'NO')">
                                    <label class="btn btn-outline-danger" for="p4_no_1">
                                        <i class="bi bi-x-circle me-1"></i>No
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Pregunta 5 -->
                        <div class="card question-card mb-3 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-start mb-3">
                                    <span class="question-number">5</span>
                                    <p class="fw-bold mb-0">
                                        ¿Se ha sentido mal al recordar el acontecimiento?
                                    </p>
                                </div>
                                <div class="btn-group">
                                    <input type="radio" class="btn-check" name="p5" id="p5_si_1" value="SI"
                                        onchange="responderPregunta(5, 'SI')">
                                    <label class="btn btn-outline-success" for="p5_si_1">
                                        <i class="bi bi-check-circle me-1"></i>Sí
                                    </label>
                                    <input type="radio" class="btn-check" name="p5" id="p5_no_1" value="NO"
                                        onchange="responderPregunta(5, 'NO')">
                                    <label class="btn btn-outline-danger" for="p5_no_1">
                                        <i class="bi bi-x-circle me-1"></i>No
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="section-header mb-4 mt-5">
                            <h6 class="fw-bold mb-2 text-primary">
                                <i class="bi bi-emoji-frown me-2"></i>III. Esfuerzos por evitar circunstancias
                                parecidas o asociadas al acontecimiento (durante el último mes)
                            </h6>
                        </div>

                        <!-- Preguntas 6 a 12 -->
                        <div class="card question-card mb-3 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-start mb-3">
                                    <span class="question-number">6</span>
                                    <p class="fw-bold mb-0">
                                        ¿Ha hecho esfuerzos para evitar pensar o sentir algo relacionado con el
                                        acontecimiento?
                                    </p>
                                </div>
                                <div class="btn-group">
                                    <input type="radio" class="btn-check" name="p6" id="p6_si_1" value="SI"
                                        onchange="responderPregunta(6, 'SI')">
                                    <label class="btn btn-outline-success" for="p6_si_1">
                                        <i class="bi bi-check-circle me-1"></i>Sí
                                    </label>
                                    <input type="radio" class="btn-check" name="p6" id="p6_no_1" value="NO"
                                        onchange="responderPregunta(6, 'NO')">
                                    <label class="btn btn-outline-danger" for="p6_no_1">
                                        <i class="bi bi-x-circle me-1"></i>No
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Pregunta 7 -->
                        <div class="card question-card mb-3 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-start mb-3">
                                    <span class="question-number">7</span>
                                    <p class="fw-bold mb-0">
                                        ¿Ha hecho esfuerzos para evitar actividades, lugares o personas que motivan
                                        recuerdos del acontecimiento?
                                    </p>
                                </div>
                                <div class="btn-group">
                                    <input type="radio" class="btn-check" name="p7" id="p7_si_1" value="SI"
                                        onchange="responderPregunta(7, 'SI')">
                                    <label class="btn btn-outline-success" for="p7_si_1">
                                        <i class="bi bi-check-circle me-1"></i>Sí
                                    </label>
                                    <input type="radio" class="btn-check" name="p7" id="p7_no_1" value="NO"
                                        onchange="responderPregunta(7, 'NO')">
                                    <label class="btn btn-outline-danger" for="p7_no_1">
                                        <i class="bi bi-x-circle me-1"></i>No
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Pregunta 8 -->
                        <div class="card question-card mb-3 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-start mb-3">
                                    <span class="question-number">8</span>
                                    <p class="fw-bold mb-0">
                                        ¿Ha tenido dificultad para recordar alguna parte importante del acontecimiento?
                                    </p>
                                </div>
                                <div class="btn-group">
                                    <input type="radio" class="btn-check" name="p8" id="p8_si_1" value="SI"
                                        onchange="responderPregunta(8, 'SI')">
                                    <label class="btn btn-outline-success" for="p8_si_1">
                                        <i class="bi bi-check-circle me-1"></i>Sí
                                    </label>
                                    <input type="radio" class="btn-check" name="p8" id="p8_no_1" value="NO"
                                        onchange="responderPregunta(8, 'NO')">
                                    <label class="btn btn-outline-danger" for="p8_no_1">
                                        <i class="bi bi-x-circle me-1"></i>No
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Pregunta 9 -->
                        <div class="card question-card mb-3 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-start mb-3">
                                    <span class="question-number">9</span>
                                    <p class="fw-bold mb-0">
                                        ¿Ha disminuido su interés en las actividades que antes eran importantes para
                                        usted?
                                    </p>
                                </div>
                                <div class="btn-group">
                                    <input type="radio" class="btn-check" name="p9" id="p9_si_1" value="SI"
                                        onchange="responderPregunta(9, 'SI')">
                                    <label class="btn btn-outline-success" for="p9_si_1">
                                        <i class="bi bi-check-circle me-1"></i>Sí
                                    </label>
                                    <input type="radio" class="btn-check" name="p9" id="p9_no_1" value="NO"
                                        onchange="responderPregunta(9, 'NO')">
                                    <label class="btn btn-outline-danger" for="p9_no_1">
                                        <i class="bi bi-x-circle me-1"></i>No
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Pregunta 10 -->
                        <div class="card question-card mb-3 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-start mb-3">
                                    <span class="question-number">10</span>
                                    <p class="fw-bold mb-0">
                                        ¿Se ha sentido usted alejado o distante de los demás?
                                    </p>
                                </div>
                                <div class="btn-group">
                                    <input type="radio" class="btn-check" name="p10" id="p10_si_1" value="SI"
                                        onchange="responderPregunta(10, 'SI')">
                                    <label class="btn btn-outline-success" for="p10_si_1">
                                        <i class="bi bi-check-circle me-1"></i>Sí
                                    </label>
                                    <input type="radio" class="btn-check" name="p10" id="p10_no_1" value="NO"
                                        onchange="responderPregunta(10, 'NO')">
                                    <label class="btn btn-outline-danger" for="p10_no_1">
                                        <i class="bi bi-x-circle me-1"></i>No
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Pregunta 11 -->
                        <div class="card question-card mb-3 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-start mb-3">
                                    <span class="question-number">11</span>
                                    <p class="fw-bold mb-0">
                                        ¿Ha notado que tiene dificultad para expresar sus sentimientos?
                                    </p>
                                </div>
                                <div class="btn-group">
                                    <input type="radio" class="btn-check" name="p11" id="p11_si_1" value="SI"
                                        onchange="responderPregunta(11, 'SI')">
                                    <label class="btn btn-outline-success" for="p11_si_1">
                                        <i class="bi bi-check-circle me-1"></i>Sí
                                    </label>
                                    <input type="radio" class="btn-check" name="p11" id="p11_no_1" value="NO"
                                        onchange="responderPregunta(11, 'NO')">
                                    <label class="btn btn-outline-danger" for="p11_no_1">
                                        <i class="bi bi-x-circle me-1"></i>No
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Pregunta 12 -->
                        <div class="card question-card mb-3 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-start mb-3">
                                    <span class="question-number">12</span>
                                    <p class="fw-bold mb-0">
                                        ¿Ha tenido la impresión de que su vida se va a acortar, que va a morir antes que
                                        otras personas o que tiene un futuro limitado?
                                    </p>
                                </div>
                                <div class="btn-group">
                                    <input type="radio" class="btn-check" name="p12" id="p12_si_1" value="SI"
                                        onchange="responderPregunta(12, 'SI')">
                                    <label class="btn btn-outline-success" for="p12_si_1">
                                        <i class="bi bi-check-circle me-1"></i>Sí
                                    </label>
                                    <input type="radio" class="btn-check" name="p12" id="p12_no_1" value="NO"
                                        onchange="responderPregunta(12, 'NO')">
                                    <label class="btn btn-outline-danger" for="p12_no_1">
                                        <i class="bi bi-x-circle me-1"></i>No
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="section-header mb-4 mt-5">
                            <h6 class="fw-bold mb-2 text-primary">
                                <i class="bi bi-exclamation-triangle me-2"></i>IV. Afectación (durante el último mes)
                            </h6>
                        </div>

                        <!-- Pregunta 13 -->
                        <div class="card question-card mb-3 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-start mb-3">
                                    <span class="question-number">13</span>
                                    <p class="fw-bold mb-0">
                                        ¿Ha tenido dificultades para dormir?
                                    </p>
                                </div>
                                <div class="btn-group">
                                    <input type="radio" class="btn-check" name="p13" id="p13_si_1" value="SI"
                                        onchange="responderPregunta(13, 'SI')">
                                    <label class="btn btn-outline-success" for="p13_si_1">
                                        <i class="bi bi-check-circle me-1"></i>Sí
                                    </label>
                                    <input type="radio" class="btn-check" name="p13" id="p13_no_1" value="NO"
                                        onchange="responderPregunta(13, 'NO')">
                                    <label class="btn btn-outline-danger" for="p13_no_1">
                                        <i class="bi bi-x-circle me-1"></i>No
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Pregunta 14 -->
                        <div class="card question-card mb-3 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-start mb-3">
                                    <span class="question-number">14</span>
                                    <p class="fw-bold mb-0">
                                        ¿Ha estado particularmente irritable o le han dado arranques de ira?
                                    </p>
                                </div>
                                <div class="btn-group">
                                    <input type="radio" class="btn-check" name="p14" id="p14_si_1" value="SI"
                                        onchange="responderPregunta(14, 'SI')">
                                    <label class="btn btn-outline-success" for="p14_si_1">
                                        <i class="bi bi-check-circle me-1"></i>Sí
                                    </label>
                                    <input type="radio" class="btn-check" name="p14" id="p14_no_1" value="NO"
                                        onchange="responderPregunta(14, 'NO')">
                                    <label class="btn btn-outline-danger" for="p14_no_1">
                                        <i class="bi bi-x-circle me-1"></i>No
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Pregunta 15 -->
                        <div class="card question-card mb-3 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-start mb-3">
                                    <span class="question-number">15</span>
                                    <p class="fw-bold mb-0">
                                        ¿Ha tenido dificultad para concentrarse?
                                    </p>
                                </div>
                                <div class="btn-group">
                                    <input type="radio" class="btn-check" name="p15" id="p15_si_1" value="SI"
                                        onchange="responderPregunta(15, 'SI')">
                                    <label class="btn btn-outline-success" for="p15_si_1">
                                        <i class="bi bi-check-circle me-1"></i>Sí
                                    </label>
                                    <input type="radio" class="btn-check" name="p15" id="p15_no_1" value="NO"
                                        onchange="responderPregunta(15, 'NO')">
                                    <label class="btn btn-outline-danger" for="p15_no_1">
                                        <i class="bi bi-x-circle me-1"></i>No
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-outline-secondary" onclick="confirmarVolver()">
                            <i class="bi bi-arrow-left me-2"></i>Cancelar
                        </button>
                        <button type="button" class="btn btn-success px-4" onclick="enviarEncuesta1()">
                            <i class="bi bi-send-check me-2"></i>Guardar y Continuar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>

    <template id="templateSurvey2">
        <!-- Encuesta Guía de Referencia III -->
        <div class="card shadow-lg mb-4">
            <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">
                        <i class="bi bi-clipboard2-data me-2"></i>Guía de Referencia III
                        <small class="d-block fs-6 mt-1">Factores de Riesgo Psicosocial y Entorno Organizacional</small>
                    </h5>
                </div>
                <div>
                    <span class="badge bg-light text-dark me-2">Empleado: <span id="currentEmployeeId2"></span></span>
                    <button class="btn btn-sm btn-outline-light" onclick="confirmarVolver()">
                        <i class="bi bi-arrow-left"></i> Volver
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Barra de progreso -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <label class="form-label fw-bold">Progreso del cuestionario</label>
                        <span id="progressText2" class="text-dark fw-bold">0%</span>
                    </div>
                    <div class="progress" style="height: 12px;">
                        <div id="progressBar2" class="progress-bar progress-bar-striped bg-info" style="width: 0%">
                        </div>
                    </div>
                    <small class="text-muted">Responda todas las preguntas marcando la opción que mejor describa su
                        situación</small>
                </div>

                <form id="formSurvey2">
                    <!-- Instrucciones -->
                    <div class="alert alert-info mb-4">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Instrucción:</strong> A continuación, se presentarán una serie de enunciados acerca de
                        la actividad laboral que usted realiza. Es necesario contestar a todos los enunciados, marcando
                        la respuesta que más se acerca a las condiciones en las que realiza su actividad laboral. No hay
                        respuestas buenas ni malas, agradecemos su sinceridad.
                    </div>

                    <!-- Sección 1: Condiciones ambientales -->
                    <div class="section-header mb-4">
                        <h6 class="fw-bold mb-2 text-primary">
                            <i class="bi bi-building me-2"></i>Condiciones ambientales de su centro de trabajo
                        </h6>
                        <p class="mb-0 text-muted">Para responder las preguntas siguientes considere las condiciones
                            ambientales de su centro de trabajo</p>
                    </div>

                    <div class="table-responsive mb-5">
                        <table class="likert-table">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">No.</th>
                                    <th class="question-text">Pregunta</th>
                                    <th style="width: 100px;">Siempre</th>
                                    <th style="width: 120px;">Casi siempre</th>
                                    <th style="width: 120px;">Algunas veces</th>
                                    <th style="width: 100px;">Casi nunca</th>
                                    <th style="width: 80px;">Nunca</th>
                                </tr>
                            </thead>
                            <tbody id="seccionCondicionesAmbientales">
                                <!-- Las preguntas 1-5 se generarán aquí -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Sección 2: Cantidad y ritmo de trabajo -->
                    <div class="section-header mb-4">
                        <h6 class="fw-bold mb-2 text-primary">
                            <i class="bi bi-speedometer2 me-2"></i>Cantidad y ritmo de trabajo
                        </h6>
                        <p class="mb-0 text-muted">Para responder a las preguntas siguientes piense en la cantidad y
                            ritmo de trabajo que tiene</p>
                    </div>

                    <div class="table-responsive mb-5">
                        <table class="likert-table">
                            <tbody id="seccionCantidadRitmo">
                                <!-- Las preguntas 6-8 se generarán aquí -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Sección 3: Esfuerzo mental -->
                    <div class="section-header mb-4">
                        <h6 class="fw-bold mb-2 text-primary">
                            <i class="bi bi-cpu me-2"></i>Esfuerzo mental
                        </h6>
                        <p class="mb-0 text-muted">Las preguntas siguientes están relacionadas con el esfuerzo mental
                            que le exige su trabajo</p>
                    </div>

                    <div class="table-responsive mb-5">
                        <table class="likert-table">
                            <tbody id="seccionEsfuerzoMental">
                                <!-- Las preguntas 9-12 se generarán aquí -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Sección 4: Contenido del trabajo -->
                    <div class="section-header mb-4">
                        <h6 class="fw-bold mb-2 text-primary">
                            <i class="bi bi-briefcase me-2"></i>Contenido del trabajo
                        </h6>
                        <p class="mb-0 text-muted">Las preguntas siguientes están relacionadas con el contenido del
                            trabajo que usted desempeña</p>
                    </div>

                    <div class="table-responsive mb-5">
                        <table class="likert-table">
                            <tbody id="seccionJornadaTrabajo">
                                <!-- Las preguntas 13-22 se generarán aquí -->
                            </tbody>
                        </table>
                    </div>
                    <!-- Sección 6: Interferencia en la relación trabajo-familia -->
                    <div class="section-header mb-4">
                        <h6 class="fw-bold mb-2 text-primary">
                            <i class="bi bi-house-heart me-2"></i>Decisiones Laborales
                        </h6>
                        <p class="mb-0 text-muted">Las preguntas siguientes están relacionadas con las decisiones que
                            puede tomar en su trabajo</p>
                    </div>

                    <div class="table-responsive mb-5">
                        <table class="likert-table">
                            <tbody id="seccionDecisionesLaborales">
                                <!-- Las preguntas 29-30 se generarán aquí -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Sección 7: Liderazgo -->
                    <div class="section-header mb-4">
                        <h6 class="fw-bold mb-2 text-primary">
                            <i class="bi bi-arrow-repeat me-2"></i>Cambios en el trabajo
                        </h6>
                        <p class="mb-0 text-muted">Las preguntas siguientes están relacionadas con cualquier tipo de
                            cambio que ocurra en el trabajo</p>
                    </div>

                    <div class="table-responsive mb-5">
                        <table class="likert-table">
                            <tbody id="seccionCambioTrabajo">
                                <!-- Las preguntas 31-36 se generarán aquí -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Sección 8: Relaciones en el trabajo -->
                    <div class="section-header mb-4">
                        <h6 class="fw-bold mb-2 text-primary">
                            <i class="bi bi-info-square me-2"></i>Capacitación e información
                        </h6>
                        <p class="mb-0 text-muted">Las preguntas siguientes están relacionadas con la capacitación e
                            información que se le proporciona sobre el trabajo</p>
                    </div>

                    <div class="table-responsive mb-5">
                        <table class="likert-table">
                            <tbody id="seccionCapacitacionInformacion">
                                <!-- Las preguntas 37-41 se generarán aquí -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Sección 9: Entorno organizacional -->
                    <div class="section-header mb-4">
                        <h6 class="fw-bold mb-2 text-primary">
                            <i class="bi bi-person-badge me-2"></i>Relación con el jefe inmediato
                        </h6>
                        <p class="mb-0 text-muted">Las preguntas siguientes están relacionadas con la relación con su
                            jefe inmediato</p>
                    </div>

                    <div class="table-responsive mb-5">
                        <table class="likert-table">
                            <tbody id="seccionRelacionJefe">
                                <!-- Las preguntas 42-46 se generarán aquí -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Sección 10: Violencia -->
                    <div class="section-header mb-4">
                        <h6 class="fw-bold mb-2 text-primary">
                            <i class="bi bi-people me-2"></i>Relación con sus compañeros
                        </h6>
                        <p class="mb-0 text-muted">Las preguntas siguientes están relacionadas con la relación con sus
                            compañeros</p>
                    </div>

                    <div class="table-responsive mb-5">
                        <table class="likert-table">
                            <tbody id="seccionRelacionCompañeros">
                                <!-- Las preguntas 47-56 se generarán aquí -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Sección 11: Reconocimientos -->
                    <div class="section-header mb-4">
                        <h6 class="fw-bold mb-2 text-primary">
                            <i class="bi bi-award me-2"></i>Reconocimientos y estabilidad
                        </h6>
                        <p class="mb-0 text-muted">Información que recibe sobre su rendimiento en el trabajo, el
                            reconocimiento, el sentido de pertenencia y la estabilidad</p>
                    </div>

                    <div class="table-responsive mb-5">
                        <table class="likert-table">
                            <tbody id="seccionReconocimientos">
                                <!-- Las preguntas 57-64 se generarán aquí -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Sección 12: Violencia -->
                    <div class="section-header mb-4">
                        <h6 class="fw-bold mb-2 text-primary">
                            <i class="bi bi-shield-exclamation me-2"></i>Violencia laboral
                        </h6>
                        <p class="mb-0 text-muted">Las preguntas siguientes están relacionadas con actos de violencia en
                            su centro de trabajo</p>
                    </div>

                    <div class="table-responsive mb-5">
                        <table class="likert-table">
                            <tbody id="seccionViolencia">
                                <!-- Las preguntas 57-64 se generarán aquí -->
                            </tbody>
                        </table>
                    </div>
                    <div class="table-responsive mb-5" id="cont_violencia"></div>
                    <!-- Las secciones de Atención a Clientes y Supervisión se insertarán dinámicamente aquí -->

                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-outline-secondary" onclick="confirmarVolver()">
                            <i class="bi bi-arrow-left me-2"></i>Cancelar
                        </button>
                        <button type="button" class="btn btn-info px-4" onclick="enviarEncuesta2()">
                            <i class="bi bi-send-check me-2"></i>Finalizar Encuesta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>

    <script>
        // Variables globales
        let currentEmployeeId = null;
        let currentEmployeeData = null;
        let eventosTraumaticos = [];
        let empleadoYaVerificado = false;
        let atencionClientesRespuesta = null;
        let esJefeRespuesta = null;

        // Definir los eventos traumáticos según la NOM-035
        const eventosDefault = [
            { codigo: "1.1", descripcion: "Accidente que tenga como consecuencia la muerte, la pérdida de un miembro o una lesión grave" },
            { codigo: "1.2", descripcion: "Asaltos" },
            { codigo: "1.3", descripcion: "Actos violentos que derivaron en lesiones graves" },
            { codigo: "1.4", descripcion: "Secuestro" },
            { codigo: "1.5", descripcion: "Amenazas" },
            { codigo: "1.6", descripcion: "Cualquier otro que ponga en riesgo su vida o salud, y/o la de otras personas" }
        ];

        // Preguntas completas para la encuesta 2 (Factores psicosociales) - 64 preguntas
        const preguntasEncuesta2 = [
            // Sección 1: Condiciones ambientales (1-5)
            {
                seccion: "CondicionesAmbientales",
                nombre: "Condiciones ambientales",
                preguntas: [
                    { id: 1, texto: "El espacio donde trabajo me permite realizar mis actividades de manera segura e higiénica" },
                    { id: 2, texto: "Mi trabajo me exige hacer mucho esfuerzo físico" },
                    { id: 3, texto: "Me preocupa sufrir un accidente en mi trabajo" },
                    { id: 4, texto: "Considero que en mi trabajo se aplican las normas de seguridad y salud en el trabajo" },
                    { id: 5, texto: "Considero que las actividades que realizo son peligrosas" }
                ]
            },
            // Sección 2: Cantidad y ritmo de trabajo (6-8)
            {
                seccion: "CantidadRitmo",
                nombre: "Cantidad y ritmo de trabajo",
                preguntas: [
                    { id: 6, texto: "Por la cantidad de trabajo que tengo debo quedarme tiempo adicional a mi turno" },
                    { id: 7, texto: "Por la cantidad de trabajo que tengo debo trabajar sin parar" },
                    { id: 8, texto: "Considero que es necesario mantener un ritmo de trabajo acelerado" }
                ]
            },
            // Sección 3: Esfuerzo mental (9-12)
            {
                seccion: "EsfuerzoMental",
                nombre: "Esfuerzo mental",
                preguntas: [
                    { id: 9, texto: "Mi trabajo exige que esté muy concentrado" },
                    { id: 10, texto: "Mi trabajo requiere que memorice mucha información" },
                    { id: 11, texto: "En mi trabajo tengo que tomar decisiones difíciles muy rápido" },
                    { id: 12, texto: "Mi trabajo exige que atienda varios asuntos al mismo tiempo" }
                ]
            },
            // Sección 4: Jornada de trabajo (13-22)
            {
                seccion: "JornadaTrabajo",
                nombre: "Jornada de trabajo",
                preguntas: [
                    { id: 13, texto: "En mi trabajo soy responsable de cosas de mucho valor" },
                    { id: 14, texto: "Respondo ante mi jefe por los resultados de toda mi área de trabajo" },
                    { id: 15, texto: "En el trabajo me dan órdenes contradictorias" },
                    { id: 16, texto: "Considero que en mi trabajo me piden hacer cosas innecesarias" },
                    { id: 17, texto: "Trabajo horas extras más de tres veces a la semana" },
                    { id: 18, texto: "Mi trabajo me exige laborar en días de descanso, festivos o fines de semana" },
                    { id: 19, texto: "Considero que el tiempo en el trabajo es mucho y perjudica mis actividades familiares o personales" },
                    { id: 20, texto: "Debo atender asuntos de trabajo cuando estoy en casa" },
                    { id: 21, texto: "Pienso en las actividades familiares o personales cuando estoy en mi trabajo" },
                    { id: 22, texto: "Pienso que mis responsabilidades familiares afectan mi trabajo" }
                ]
            },
            // Sección 5: Decisiones Laborales (23-28)
            {
                seccion: "DecisionesLaborales",
                nombre: "Decisiones Laborales",
                preguntas: [
                    { id: 23, texto: "Mi trabajo permite que desarrolle nuevas habilidades" },
                    { id: 24, texto: "En mi trabajo puedo aspirar a un mejor puesto" },
                    { id: 25, texto: "Durante mi jornada de trabajo puedo tomar pausas cuando las necesito" },
                    { id: 26, texto: "Puedo decidir cuánto trabajo realizo durante la jornada laboral" },
                    { id: 27, texto: "Puedo decidir la velocidad a la que realizo mis actividades en mi trabajo" },
                    { id: 28, texto: "Puedo cambiar el orden de las actividades que realizo en mi trabajo" }
                ]
            },
            // Sección 6: Cualquier tipo de cambio que ocurra en el trabajo (29-30)
            {
                seccion: "CambioTrabajo",
                nombre: "Cualquier tipo de cambio que ocurra en el trabajo",
                preguntas: [
                    { id: 29, texto: "Los cambios que se presentan en mi trabajo dificultan mi labor" },
                    { id: 30, texto: "Cuando se presentan cambios en mi trabajo se tienen en cuenta mis ideas o aportaciones" }
                ]
            },
            // Sección 7: Capacitación e información que se le proporciona sobre el trabajo (31-36)
            {
                seccion: "CapacitacionInformacion",
                nombre: "Capacitación e información que se le proporciona sobre el trabajo",
                preguntas: [
                    { id: 31, texto: "Me informan con claridad cuáles son mis funciones" },
                    { id: 32, texto: "Me explican claramente los resultados que debo obtener en mi trabajo" },
                    { id: 33, texto: "Me explican claramente los objetivos de mi trabajo" },
                    { id: 34, texto: "Me informan con quién puedo resolver problemas o asuntos de trabajo" },
                    { id: 35, texto: "Me permiten asistir a capacitaciones relacionadas con mi trabajo" },
                    { id: 36, texto: "Recibo capacitación útil para hacer mi trabajo" }
                ]
            },
            // Sección 8: Relacion con el jefe inmediato (37-41)
            {
                seccion: "RelacionJefe",
                nombre: "Relacion con el jefe inmediato",
                preguntas: [
                    { id: 37, texto: "Mi jefe ayuda a organizar mejor el trabajo" },
                    { id: 38, texto: "Mi jefe tiene en cuenta mis puntos de vista y opiniones" },
                    { id: 39, texto: "Mi jefe me comunica a tiempo la información relacionada con el trabajo" },
                    { id: 40, texto: "La orientación que me da mi jefe me ayuda a realizar mejor mi trabajo" },
                    { id: 41, texto: "Mi jefe ayuda a solucionar los problemas que se presentan en el trabajo" }
                ]
            },
            // Sección 9: Relacion con sus compañeros (42-46)
            {
                seccion: "RelacionCompañeros",
                nombre: "Relacion con sus compañeros",
                preguntas: [
                    { id: 42, texto: "Puedo confiar en mis compañeros de trabajo" },
                    { id: 43, texto: "Entre compañeros solucionamos los problemas de trabajo de forma respetuosa" },
                    { id: 44, texto: "En mi trabajo me hacen sentir parte del grupo" },
                    { id: 45, texto: "Cuando tenemos que realizar trabajo de equipo los compañeros colaboran" },
                    { id: 46, texto: "Mis compañeros de trabajo me ayudan cuando tengo dificultades" }
                ]
            },
            // Sección 10: Reconocimientos (47-56)
            {
                seccion: "Reconocimientos",
                nombre: "Información que recibe sobre su rendimiento en el trabajo, el reconocimiento, el sentido de pertenencia y la estabilidad que le ofrece su trabajo",
                preguntas: [
                    { id: 47, texto: "Me informan sobre lo que hago bien en mi trabajo" },
                    { id: 48, texto: "La forma como evalúan mi trabajo en mi centro de trabajo me ayuda a mejorar mi desempeño" },
                    { id: 49, texto: "En mi centro de trabajo me pagan a tiempo mi salario" },
                    { id: 50, texto: "El pago que recibo es el que merezco por el trabajo que realizo" },
                    { id: 51, texto: "Si obtengo los resultados esperados en mi trabajo me recompensan o reconocen" },
                    { id: 52, texto: "Las personas que hacen bien el trabajo pueden crecer laboralmente" },
                    { id: 53, texto: "Considero que mi trabajo es estable" },
                    { id: 54, texto: "En mi trabajo existe continua rotación de personal" },
                    { id: 55, texto: "Siento orgullo de laborar en este centro de trabajo" },
                    { id: 56, texto: "Me siento comprometido con mi trabajo" }
                ]
            },
            // Sección 11: Violencia (57-64)
            {
                seccion: "Violencia",
                nombre: "Actos de violencia laboral (malos tratos, acoso, hostigamiento, acoso psicológico)",
                preguntas: [
                    { id: 57, texto: "En mi trabajo puedo expresarme libremente sin interrupciones" },
                    { id: 58, texto: "Recibo críticas constantes a mi persona y/o trabajo" },
                    { id: 59, texto: "Recibo burlas, calumnias, difamaciones, humillaciones o ridiculizaciones" },
                    { id: 60, texto: "Se ignora mi presencia o se me excluye de las reuniones de trabajo y en la toma de decisiones" },
                    { id: 61, texto: "Se manipulan las situaciones de trabajo para hacerme parecer un mal trabajador" },
                    { id: 62, texto: "Se ignoran mis éxitos laborales y se atribuyen a otros trabajadores" },
                    { id: 63, texto: "Me bloquean o impiden las oportunidades que tengo para obtener ascenso o mejora en mi trabajo" },
                    { id: 64, texto: "He presenciado actos de violencia en mi centro de trabajo" }
                ]
            }
        ];

        // Estado de las encuestas
        let estadoEncuesta1 = {};
        let estadoEncuesta2 = {};

        // Inicializar la aplicación
        document.addEventListener('DOMContentLoaded', function () {
            mostrarPantallaInicio();
            configurarBotonesFlotantes();
            cargarEventosTraumaticos();
        });

        function configurarBotonesFlotantes() {
            const observer = new MutationObserver(function () {
                const mainContainer = document.getElementById('mainContainer');
                const floatingBtn = document.getElementById('floatingHomeBtn');

                if (mainContainer && floatingBtn) {
                    const currentView = mainContainer.innerHTML;
                    if (!currentView.includes('welcome-card')) {
                        floatingBtn.style.display = 'block';
                    } else {
                        floatingBtn.style.display = 'none';
                    }
                }
            });

            const mainContainer = document.getElementById('mainContainer');
            if (mainContainer) {
                observer.observe(mainContainer, { childList: true, subtree: true });
            }
        }

        function cargarEventosTraumaticos() {
            $.ajax({
                url: 'index.php?c=norma_035&m=cargarEventosTraumaticos',
                type: 'GET',
                dataType: 'json',
                cache: false,
                success: function (response) {
                    if (response.success && response.data) {
                        eventosTraumaticos = response.data;
                    } else {
                        // Usar eventos por defecto si falla
                        eventosTraumaticos = eventosDefault;
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Error cargando eventos:", error);
                    eventosTraumaticos = eventosDefault;
                }
            });
        }

        function mostrarPantallaInicio() {
            const template = document.getElementById('templateWelcome');
            const clone = template.content.cloneNode(true);
            document.getElementById('mainContainer').innerHTML = '';
            document.getElementById('mainContainer').appendChild(clone);

            // Si ya tenemos un empleado verificado, mostrarlo automáticamente
            if (empleadoYaVerificado && currentEmployeeData) {
                mostrarEmpleadoYaVerificado();
            } else {
                // Resetear estado solo si no hay empleado verificado
                currentEmployeeId = null;
                currentEmployeeData = null;
                estadoEncuesta1 = {};
                estadoEncuesta2 = {};
                atencionClientesRespuesta = null;
                esJefeRespuesta = null;

                // Mostrar campo de entrada
                const employeeIdSection = document.getElementById('employeeIdSection');
                if (employeeIdSection) {
                    employeeIdSection.style.display = 'block';
                }

                // Ocultar sección de encuestas
                const contEncuesta = document.getElementById('cont_encuesta');
                if (contEncuesta) {
                    contEncuesta.style.display = 'none';
                }

                // Limpiar el campo de entrada
                setTimeout(() => {
                    const employeeIdInput = document.getElementById('employeeId');
                    if (employeeIdInput) {
                        employeeIdInput.value = '';
                        employeeIdInput.focus();
                    }
                }, 50);
            }
        }

        function mostrarEmpleadoYaVerificado() {
            // Ocultar campo de entrada
            const employeeIdSection = document.getElementById('employeeIdSection');
            if (employeeIdSection) {
                employeeIdSection.style.display = 'none';
            }

            // Mostrar información del empleado
            if (currentEmployeeData) {
                mostrarInfoEmpleado(currentEmployeeData);
                actualizarEstadoEncuestas(currentEmployeeData);

                // Mostrar sección de encuestas
                const contEncuesta = document.getElementById('cont_encuesta');
                if (contEncuesta) {
                    contEncuesta.style.display = 'block';
                }
            }
        }

        function verificarEmpleado() {
            const employeeId = document.getElementById('employeeId').value;
            const validationDiv = document.getElementById('employeeValidation');

            if (!employeeId || employeeId < 1) {
                validationDiv.textContent = "Por favor, ingrese un número de empleado válido";
                validationDiv.style.display = 'block';
                return;
            }

            validationDiv.style.display = 'none';

            $.ajax({
                url: 'index.php?c=norma_035&m=consultarNumEmp',
                type: 'POST',
                dataType: 'json',
                data: {
                    num_emp: employeeId
                },
                cache: false,
                beforeSend: function () {
                    // Mostrar loading
                    const infoContainer = document.getElementById('employeeInfoContainer');
                    if (infoContainer) {
                        infoContainer.innerHTML = `
                            <div class="alert alert-info employee-info">
                                <div class="d-flex align-items-center">
                                    <div class="spinner-border spinner-border-sm me-3" role="status">
                                        <span class="visually-hidden">Cargando...</span>
                                    </div>
                                    <div>Verificando empleado...</div>
                                </div>
                            </div>
                        `;
                    }

                    // Ocultar sección de encuestas temporalmente
                    const contEncuesta = document.getElementById('cont_encuesta');
                    if (contEncuesta) {
                        contEncuesta.style.display = 'none';
                    }
                },
                success: function (response) {

                    if (!response.error && response.registros && response.registros.length > 0) {

                        currentEmployeeId = employeeId;
                        currentEmployeeData = response.registros[0];
                        empleadoYaVerificado = true;

                        // Verificar si el empleado está activo
                        if (response.registros[0].estado === 'BAJA') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Empleado inactivo',
                                text: 'Este empleado se encuentra dado de baja y no puede realizar encuestas.',
                                confirmButtonText: 'Aceptar'
                            });
                            mostrarErrorEmpleado("Este empleado se encuentra dado de baja");
                            return;
                        }

                        mostrarInfoEmpleado(response.registros[0]);
                        actualizarEstadoEncuestas(response.registros[0]);

                        const contEncuesta = document.getElementById('cont_encuesta');
                        if (contEncuesta) {
                            contEncuesta.style.display = 'block';
                            setTimeout(() => {
                                contEncuesta.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }, 300);
                        }

                    } else {

                        empleadoYaVerificado = false;

                        Swal.fire({
                            icon: 'error',
                            title: 'Empleado no encontrado',
                            text: response.msg || "El número de empleado no existe en el sistema",
                            confirmButtonText: 'Aceptar'
                        });

                        mostrarErrorEmpleado(response.msg || "Empleado no encontrado");

                        const contEncuesta = document.getElementById('cont_encuesta');
                        if (contEncuesta) {
                            contEncuesta.style.display = 'none';
                        }
                    }
                },
                error: function (xhr, status, error) {
                    console.error("AJAX Error:", error);
                    empleadoYaVerificado = false;
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de conexión',
                        text: 'No se pudo verificar el empleado. Intente nuevamente.',
                        confirmButtonText: 'Aceptar'
                    });
                    mostrarErrorEmpleado("Error al verificar el empleado");

                    // Ocultar sección de encuestas
                    const contEncuesta = document.getElementById('cont_encuesta');
                    if (contEncuesta) {
                        contEncuesta.style.display = 'none';
                    }
                }
            });
        }

        function mostrarInfoEmpleado(employee) {
            const infoContainer = document.getElementById('employeeInfoContainer');
            if (infoContainer) {
                infoContainer.innerHTML = '';
                const infoDiv = document.createElement('div');
                infoDiv.className = 'alert alert-success employee-info';
                infoDiv.innerHTML = `
                    <div class="d-flex align-items-center">
                        <i class="bi bi-person-check me-3 fs-4"></i>
                        <div>
                            <h6 class="mb-1"><strong>${employee.name}</strong></h6>
                            <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                                <span class="badge bg-success">
                                    ACTIVO
                                </span>
                                <small class="text-muted">Núm. Empleado: ${currentEmployeeId}</small>
                                <button class="btn btn-sm btn-outline-secondary ms-auto" onclick="cambiarEmpleado()">
                                    <i class="bi bi-arrow-clockwise"></i> Cambiar
                                </button>
                            </div>
                            <div class="small">
                                <div class="mb-1"><i class="bi bi-building me-1"></i> Departamento: ${employee.department}</div>
                                <div><i class="bi bi-briefcase me-1"></i> Puesto: ${employee.role_name}</div>
                            </div>
                        </div>
                    </div>
                `;
                infoContainer.appendChild(infoDiv);
            }
        }

        function cambiarEmpleado() {
            Swal.fire({
                title: '¿Cambiar de empleado?',
                text: 'Se perderá la información del empleado actual',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, cambiar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    empleadoYaVerificado = false;
                    currentEmployeeId = null;
                    currentEmployeeData = null;
                    atencionClientesRespuesta = null;
                    esJefeRespuesta = null;
                    mostrarPantallaInicio();
                }
            });
        }

        function mostrarErrorEmpleado(mensaje) {
            const infoContainer = document.getElementById('employeeInfoContainer');
            if (infoContainer) {
                infoContainer.innerHTML = '';
                const errorDiv = document.createElement('div');
                errorDiv.className = 'alert alert-danger employee-info';
                errorDiv.innerHTML = `
                    <div class="d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i>
                        <div>
                            <strong>Error</strong><br>
                            <small>${mensaje}</small>
                        </div>
                    </div>
                `;
                infoContainer.appendChild(errorDiv);
            }
        }

        function actualizarEstadoEncuestas(employee) {
            const badgeEncuesta1 = document.getElementById('badgeEncuesta1');
            const btnEncuesta1 = document.getElementById('btnEncuesta1');
            const badgeEncuesta2 = document.getElementById('badgeEncuesta2');
            const btnEncuesta2 = document.getElementById('btnEncuesta2');

            // Encuesta 1
            if (employee.encuesta1_completada === "1") {
                if (badgeEncuesta1) {
                    badgeEncuesta1.className = 'badge bg-success bg-opacity-10 text-success border border-success border-opacity-25';
                    badgeEncuesta1.textContent = 'Completado';
                }
                if (btnEncuesta1) {
                    btnEncuesta1.disabled = true;
                    btnEncuesta1.innerHTML = '<i class="bi bi-check-circle me-1"></i>Completado';
                    btnEncuesta1.classList.remove('btn-outline-primary');
                    btnEncuesta1.classList.add('btn-outline-success');
                }
            } else {
                if (badgeEncuesta1) {
                    badgeEncuesta1.className = 'badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25';
                    badgeEncuesta1.textContent = 'Pendiente';
                }
                if (btnEncuesta1) {
                    btnEncuesta1.disabled = false;
                    btnEncuesta1.innerHTML = '<i class="bi bi-play-fill me-1"></i>Iniciar';
                    btnEncuesta1.classList.remove('btn-outline-success');
                    btnEncuesta1.classList.add('btn-outline-primary');
                }
            }

            // Encuesta 2
            if (employee.encuesta2_completada === "1") {
                if (badgeEncuesta2) {
                    badgeEncuesta2.className = 'badge bg-success bg-opacity-10 text-success border border-success border-opacity-25';
                    badgeEncuesta2.textContent = 'Completado';
                }
                if (btnEncuesta2) {
                    btnEncuesta2.disabled = true;
                    btnEncuesta2.innerHTML = '<i class="bi bi-check-circle me-1"></i>Completado';
                    btnEncuesta2.classList.remove('btn-outline-secondary');
                    btnEncuesta2.classList.add('btn-outline-success');
                }
            } else {
                if (badgeEncuesta2) {
                    // Verificar si puede acceder (encuesta 1 completada)
                    if (employee.encuesta1_completada === "1") {
                        badgeEncuesta2.className = 'badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25';
                        badgeEncuesta2.textContent = 'Pendiente';
                        if (btnEncuesta2) {
                            btnEncuesta2.disabled = false;
                            btnEncuesta2.innerHTML = '<i class="bi bi-play-fill me-1"></i>Iniciar';
                            btnEncuesta2.classList.remove('btn-outline-secondary', 'btn-outline-success');
                            btnEncuesta2.classList.add('btn-outline-info');
                        }
                    } else {
                        badgeEncuesta2.className = 'badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25';
                        badgeEncuesta2.textContent = 'Bloqueado';
                        if (btnEncuesta2) {
                            btnEncuesta2.disabled = true;
                            btnEncuesta2.innerHTML = '<i class="bi bi-lock me-1"></i>Bloqueado';
                        }
                    }
                }
            }
        }

        function iniciarEncuesta1() {
            if (!currentEmployeeId || !currentEmployeeData) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Empleado no verificado',
                    text: 'Primero debe verificar su número de empleado',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }

            // Verificar si ya está completada
            if (currentEmployeeData.encuesta1_completada === "1") {
                Swal.fire({
                    icon: 'info',
                    title: 'Encuesta ya completada',
                    text: 'Ya ha completado esta encuesta. Puede continuar con la Encuesta 2 si está pendiente.',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }

            Swal.fire({
                title: '¿Iniciar Guía de Referencia I?',
                text: 'Acontecimientos Traumáticos Severos (Aprox. 10 minutos)',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, iniciar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#0d6efd'
            }).then((result) => {
                if (result.isConfirmed) {
                    mostrarEncuesta1();
                }
            });
        }

        function iniciarEncuesta2() {
            if (!currentEmployeeId || !currentEmployeeData) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Empleado no verificado',
                    text: 'Primero debe verificar su número de empleado',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }

            // Verificar si ya está completada
            if (currentEmployeeData.encuesta2_completada === "1") {
                Swal.fire({
                    icon: 'info',
                    title: 'Encuesta ya completada',
                    text: 'Ya ha completado la Encuesta 2. No hay más evaluaciones pendientes.',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }

            // Verificar si completó la encuesta 1 primero
            if (currentEmployeeData.encuesta1_completada !== "1") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Encuesta 1 pendiente',
                    text: 'Debe completar la Guía de Referencia I antes de continuar con esta encuesta.',
                    confirmButtonText: 'Ir a Encuesta 1',
                    showCancelButton: true,
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        mostrarEncuesta1();
                    }
                });
                return;
            }

            Swal.fire({
                title: '¿Iniciar Guía de Referencia III?',
                text: 'Factores de Riesgo Psicosocial (Aprox. 25 minutos)',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, iniciar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#0d6efd'
            }).then((result) => {
                if (result.isConfirmed) {
                    mostrarEncuesta2();
                }
            });
        }

        function mostrarEncuesta1() {
            if (!currentEmployeeId || !currentEmployeeData) return;

            // Verificar si ya completó esta encuesta
            if (currentEmployeeData.encuesta1_completada === "1") {
                Swal.fire({
                    icon: 'info',
                    title: 'Encuesta ya completada',
                    text: 'Ya ha completado la Encuesta 1. Puede continuar con la Encuesta 2 si está pendiente.',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }

            const template = document.getElementById('templateSurvey1');
            const clone = template.content.cloneNode(true);
            document.getElementById('mainContainer').innerHTML = '';
            document.getElementById('mainContainer').appendChild(clone);

            window.scrollTo({ top: 0, behavior: 'smooth' });
            // Mostrar número de empleado
            document.getElementById('currentEmployeeId1').textContent = currentEmployeeId;

            // Inicializar eventos traumáticos
            inicializarEventos(1);

            // Inicializar estado de la encuesta
            for (let i = 1; i <= 15; i++) {
                estadoEncuesta1['p' + i] = null;
            }
            estadoEncuesta1.eventos1 = [];

            // Actualizar progreso inicial
            actualizarProgreso(1);

            // Configurar botones Sí/No para resaltar selección
            configurarBotonesSeleccion();
        }

        function mostrarEncuesta2() {
            if (!currentEmployeeId || !currentEmployeeData) return;

            // Verificar si ya completó esta encuesta
            if (currentEmployeeData.encuesta2_completada === "1") {
                Swal.fire({
                    icon: 'info',
                    title: 'Encuesta ya completada',
                    text: 'Ya ha completado la Encuesta 2. No hay más evaluaciones pendientes.',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }

            // Verificar si completó la encuesta 1 primero
            if (currentEmployeeData.encuesta1_completada !== "1") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Encuesta 1 pendiente',
                    text: 'Debe completar la Guía de Referencia I antes de continuar con esta encuesta.',
                    confirmButtonText: 'Ir a Encuesta 1',
                    showCancelButton: true,
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        mostrarEncuesta1();
                    }
                });
                return;
            }

            const template = document.getElementById('templateSurvey2');
            const clone = template.content.cloneNode(true);
            document.getElementById('mainContainer').innerHTML = '';
            document.getElementById('mainContainer').appendChild(clone);

            window.scrollTo({ top: 0, behavior: 'smooth' });

            // Mostrar número de empleado
            document.getElementById('currentEmployeeId2').textContent = currentEmployeeId;

            // Generar preguntas de la encuesta 2
            generarPreguntasEncuesta2();

            // Inicializar estado de la encuesta
            for (let i = 1; i <= 74; i++) {
                estadoEncuesta2['p' + i] = null;
            }

            // Actualizar progreso inicial
            actualizarProgreso(2);
        }

        function confirmarVolver() {
            Swal.fire({
                title: '¿Volver al inicio?',
                text: 'Los datos no guardados se perderán',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, volver',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    mostrarPantallaInicio();
                }
            });
        }

        function volverAlInicio() {
            // Si ya hay un empleado verificado, simplemente mostrar la pantalla con esa información
            mostrarPantallaInicio();
        }

        // Funciones para la encuesta 1
        function inicializarEventos(encuestaNum) {
            const listaEventos = document.getElementById(`listaEventos${encuestaNum}`);
            if (!listaEventos) return;

            listaEventos.innerHTML = '';

            // Usar eventos cargados o por defecto
            const eventos = eventosTraumaticos.length > 0 ? eventosTraumaticos : eventosDefault;

            eventos.forEach((evento, index) => {
                const div = document.createElement('div');
                div.className = 'event-item';
                div.innerHTML = `
                    <div class="form-check">
                        <input class="form-check-input event-checkbox" type="checkbox" 
                               id="evento_${index}_${encuestaNum}" value="${evento.codigo || evento.id_evento}"
                               onchange="toggleEvento(this, ${encuestaNum})">
                        <label class="form-check-label w-100" for="evento_${index}_${encuestaNum}">
                            <strong>${evento.codigo || 'E' + (index + 1)}</strong> - ${evento.descripcion}
                        </label>
                    </div>
                `;
                listaEventos.appendChild(div);
            });
        }

        function toggleEvento(checkbox, encuestaNum) {
            const eventosKey = `eventos${encuestaNum}`;
            if (!estadoEncuesta1[eventosKey]) estadoEncuesta1[eventosKey] = [];

            const eventoItem = checkbox.closest('.event-item');
            if (checkbox.checked) {
                eventoItem.classList.add('selected');
                if (!estadoEncuesta1[eventosKey].includes(checkbox.value)) {
                    estadoEncuesta1[eventosKey].push(checkbox.value);
                }
            } else {
                eventoItem.classList.remove('selected');
                estadoEncuesta1[eventosKey] = estadoEncuesta1[eventosKey].filter(e => e !== checkbox.value);
            }

            actualizarProgreso(1);
        }

        function respuestaP1(valor, encuestaNum) {
            // Remover selección previa
            const botones = document.querySelectorAll(`#formSurvey1 .btn-option`);
            botones.forEach(boton => boton.classList.remove('selected'));

            // Marcar botón seleccionado
            const botonSeleccionado = event.target.closest('.btn-option');
            if (botonSeleccionado) {
                botonSeleccionado.classList.add('selected');
            }

            estadoEncuesta1.p1 = valor;

            // Mostrar/ocultar secciones según respuesta
            const eventosSection = document.getElementById(`eventosTraumaticos${encuestaNum}`);
            const bloquePreguntas = document.getElementById(`bloquePreguntas${encuestaNum}`);

            if (valor === 'SI') {
                if (eventosSection) eventosSection.classList.add('show');
                if (bloquePreguntas) bloquePreguntas.classList.add('show');
            } else {
                if (eventosSection) eventosSection.classList.remove('show');
                if (bloquePreguntas) bloquePreguntas.classList.remove('show');
                estadoEncuesta1[`eventos${encuestaNum}`] = [];
            }

            actualizarProgreso(1);
        }

        function configurarBotonesSeleccion() {
            // Configurar eventos para botones Sí/No
            setTimeout(() => {
                const botones = document.querySelectorAll('#formSurvey1 .btn-check');
                botones.forEach(boton => {
                    boton.addEventListener('change', function () {
                        // Remover clase selected de todos los botones de este grupo
                        const name = this.getAttribute('name');
                        const labels = document.querySelectorAll(`label[for^="${name}_"]`);
                        labels.forEach(label => label.classList.remove('selected'));

                        // Agregar clase selected al botón seleccionado
                        const label = this.nextElementSibling;
                        if (label) label.classList.add('selected');
                    });
                });
            }, 100);
        }

        // Función para manejar respuestas de preguntas 2-15 en encuesta 1
        function responderPregunta(preguntaNum, valor) {
            estadoEncuesta1['p' + preguntaNum] = valor;
            actualizarProgreso(1);

            // Marcar visualmente el botón seleccionado
            const radio = document.querySelector(`input[name="p${preguntaNum}"][value="${valor}"]`);
            if (radio) {
                // Remover clase selected de todos los botones de este grupo
                const name = radio.getAttribute('name');
                const labels = document.querySelectorAll(`label[for^="${name}_"]`);
                labels.forEach(label => label.classList.remove('selected'));

                // Agregar clase selected al botón seleccionado
                const label = radio.nextElementSibling;
                if (label) label.classList.add('selected');
            }
        }

        function generarPreguntasEncuesta2() {
            // Generar preguntas para cada sección estándar
            preguntasEncuesta2.forEach(seccion => {
                const tbodyId = `seccion${seccion.seccion}`;
                const tbody = document.getElementById(tbodyId);
                if (!tbody) return;

                seccion.preguntas.forEach(pregunta => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${pregunta.id}</td>
                        <td class="question-text">${pregunta.texto}</td>
                        ${[1, 2, 3, 4, 5].map(valor => `
                            <td>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" 
                                           name="p${pregunta.id}" 
                                           id="p${pregunta.id}_${valor}" 
                                           value="${valor}"
                                           onchange="seleccionarRespuesta(${pregunta.id}, ${valor})">
                                    <label class="form-check-label scale-option" for="p${pregunta.id}_${valor}">
                                        ${obtenerEtiquetaEscala(valor)}
                                    </label>
                                </div>
                            </td>
                        `).join('')}
                    `;
                    tbody.appendChild(row);
                });
            });

            // Agregar la sección especial de atención a clientes
            const contenedorPrincipal = document.getElementById('formSurvey2');
            if (!contenedorPrincipal) return;

            // Crear contenedor para la sección de atención a clientes
            const seccionClientesContainer = document.createElement('div');
            seccionClientesContainer.id = 'seccionAtencionClientes';
            seccionClientesContainer.innerHTML = `
                 <div class="section-header mb-4 mt-5">
        <h6 class="fw-bold mb-2 text-primary">
            <i class="bi bi-person-arms-up me-2"></i>Atención a clientes y usuarios
        </h6>
        <p class="mb-0 text-muted">Las preguntas siguientes están relacionadas con la atención a clientes y usuarios.</p>
    </div>

    <div class="card question-card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex align-items-start mb-3">
                <span class="question-number">65</span>
                <div class="w-100">
                    <p class="fw-bold mb-3 requerido">
                        En mi trabajo debo brindar servicio a clientes o usuarios:
                    </p>
                    <div class="mb-4">
                        <div class="d-flex gap-3">
                            <button type="button" class="btn btn-outline-primary btn-option" onclick="responderAtencionClientes('SI')">
                                <i class="bi bi-check-circle me-2"></i>Sí
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-option" onclick="responderAtencionClientes('NO')">
                                <i class="bi bi-x-circle me-2"></i>No
                            </button>
                        </div>
                        <div id="validationAtencionClientes" class="validation-message">
                            Por favor, seleccione una opción para continuar
                        </div>
                        <small class="text-muted d-block mt-2">
                            Si su respuesta fue "SÍ", por favor responda las preguntas siguientes. Si su respuesta fue "NO" pase a las preguntas de la sección siguiente.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="preguntasAtencionClientes" class="fade-section">
        <div class="table-responsive mb-5">
            <table class="likert-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">No.</th>
                        <th class="question-text">Pregunta</th>
                        <th style="width: 100px;">Siempre</th>
                        <th style="width: 120px;">Casi siempre</th>
                        <th style="width: 120px;">Algunas veces</th>
                        <th style="width: 100px;">Casi nunca</th>
                        <th style="width: 80px;">Nunca</th>
                    </tr>
                </thead>
                <tbody id="tablaAtencionClientes">
                    <!-- Las preguntas 66-69 se generarán dinámicamente -->
                </tbody>
            </table>
        </div>
    </div>

    <div class="section-header mb-4 mt-5">
        <h6 class="fw-bold mb-2 text-primary">
            <i class="bi bi-person-badge me-2"></i>Supervisión de personal
        </h6>
        <p class="mb-0 text-muted">Las preguntas siguientes están relacionadas con las actitudes de las personas que supervisa.</p>
    </div>

    <div class="card question-card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex align-items-start mb-3">
                <span class="question-number">70</span>
                <div class="w-100">
                    <p class="fw-bold mb-3 requerido">
                        Soy jefe de otros trabajadores:
                    </p>
                    <div class="mb-4">
                        <div class="d-flex gap-3">
                            <button type="button" class="btn btn-outline-primary btn-option" onclick="responderEsJefe('SI')">
                                <i class="bi bi-check-circle me-2"></i>Sí
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-option" onclick="responderEsJefe('NO')">
                                <i class="bi bi-x-circle me-2"></i>No
                            </button>
                        </div>
                        <div id="validationEsJefe" class="validation-message">
                            Por favor, seleccione una opción para continuar
                        </div>
                        <small class="text-muted d-block mt-2">
                            Si su respuesta fue "SÍ", por favor responda las preguntas siguientes. Si su respuesta fue "NO", ha concluido el cuestionario.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="preguntasSupervision" class="fade-section">
        <div class="table-responsive mb-5">
            <table class="likert-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">No.</th>
                        <th class="question-text">Pregunta</th>
                        <th style="width: 100px;">Siempre</th>
                        <th style="width: 120px;">Casi siempre</th>
                        <th style="width: 120px;">Algunas veces</th>
                        <th style="width: 100px;">Casi nunca</th>
                        <th style="width: 80px;">Nunca</th>
                    </tr>
                </thead>
                <tbody id="tablaSupervision">
                    <!-- Las preguntas 71-74 se generarán dinámicamente -->
                </tbody>
            </table>
        </div>
    </div>
            `;

            // Insertar después de la sección de violencia
            const seccionViolencia = document.getElementById('cont_violencia');
            if (seccionViolencia && seccionViolencia.parentNode) {
                seccionViolencia.parentNode.insertBefore(seccionClientesContainer, seccionViolencia.nextSibling);
            } else {
                // Si no encuentra la sección de violencia, insertar antes del botón de enviar
                const botonEnviar = contenedorPrincipal.querySelector('button[onclick="enviarEncuesta2()"]');
                if (botonEnviar) {
                    contenedorPrincipal.insertBefore(seccionClientesContainer, botonEnviar);
                }
            }

            // Generar preguntas específicas de atención a clientes
            generarPreguntasAtencionClientes();

            // Generar preguntas específicas de supervisión
            generarPreguntasSupervision();
        }

        function generarPreguntasAtencionClientes() {
            const tbody = document.getElementById('tablaAtencionClientes');
            if (!tbody) return;

            const preguntasClientes = [
                { id: 66, texto: "Atiendo clientes o usuarios muy enojados" },
                { id: 67, texto: "Mi trabajo me exige atender personas muy necesitadas de ayuda o enfermas" },
                { id: 68, texto: "Para hacer mi trabajo debo demostrar sentimientos distintos a los míos" },
                { id: 69, texto: "Mi trabajo me exige atender situaciones de violencia" }
            ];

            preguntasClientes.forEach(pregunta => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${pregunta.id}</td>
                    <td class="question-text">${pregunta.texto}</td>
                    ${[1, 2, 3, 4, 5].map(valor => `
                        <td>
                            <div class="form-check">
                                <input class="form-check-input preguntas-clientes" type="radio" 
                                       name="p${pregunta.id}" 
                                       id="p${pregunta.id}_${valor}" 
                                       value="${valor}"
                                       onchange="seleccionarRespuesta(${pregunta.id}, ${valor})">
                                <label class="form-check-label scale-option" for="p${pregunta.id}_${valor}">
                                    ${obtenerEtiquetaEscala(valor)}
                                </label>
                            </div>
                        </td>
                    `).join('')}
                `;
                tbody.appendChild(row);
            });
        }

        function generarPreguntasSupervision() {
            const tbody = document.getElementById('tablaSupervision');
            if (!tbody) return;

            const preguntasSupervision = [
                { id: 71, texto: "Comunican tarde los asuntos de trabajo" },
                { id: 72, texto: "Dificultan el logro de los resultados del trabajo" },
                { id: 73, texto: "Cooperan poco cuando se necesita" },
                { id: 74, texto: "Ignoran las sugerencias para mejorar su trabajo" }
            ];

            preguntasSupervision.forEach(pregunta => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${pregunta.id}</td>
                    <td class="question-text">${pregunta.texto}</td>
                    ${[1, 2, 3, 4, 5].map(valor => `
                        <td>
                            <div class="form-check">
                                <input class="form-check-input preguntas-supervision" type="radio" 
                                       name="p${pregunta.id}" 
                                       id="p${pregunta.id}_${valor}" 
                                       value="${valor}"
                                       onchange="seleccionarRespuesta(${pregunta.id}, ${valor})">
                                <label class="form-check-label scale-option" for="p${pregunta.id}_${valor}">
                                    ${obtenerEtiquetaEscala(valor)}
                                </label>
                            </div>
                        </td>
                    `).join('')}
                `;
                tbody.appendChild(row);
            });
        }

        function responderAtencionClientes(respuesta) {
            atencionClientesRespuesta = respuesta;

            // Remover selección previa solo de los botones de atención a clientes
            const botonesClientes = document.querySelectorAll('#seccionAtencionClientes .btn-option[onclick*="responderAtencionClientes"]');
            botonesClientes.forEach(boton => {
                boton.classList.remove('selected', 'btn-success', 'btn-danger');
                boton.classList.add('btn-outline-primary', 'btn-outline-secondary');
            });

            // Marcar botón seleccionado con color permanente
            const botonSeleccionado = event.target.closest('.btn-option');
            if (botonSeleccionado) {
                botonSeleccionado.classList.remove('btn-outline-primary', 'btn-outline-secondary');
                if (respuesta === 'SI') {
                    botonSeleccionado.classList.add('selected', 'btn-success');
                } else {
                    botonSeleccionado.classList.add('selected', 'btn-danger');
                }
            }

            // Mostrar/ocultar preguntas específicas de atención a clientes
            const preguntasSection = document.getElementById('preguntasAtencionClientes');
            if (preguntasSection) {
                if (respuesta === 'SI') {
                    preguntasSection.classList.add('show');
                    // Inicializar estado de preguntas 66-69
                    for (let i = 66; i <= 69; i++) {
                        if (!estadoEncuesta2['p' + i]) {
                            estadoEncuesta2['p' + i] = null;
                        }
                    }
                } else {
                    preguntasSection.classList.remove('show');
                    // Limpiar estado de preguntas 66-69 si no aplican
                    for (let i = 66; i <= 69; i++) {
                        estadoEncuesta2['p' + i] = null;
                    }
                    // Desmarcar radios si existen
                    const radios = document.querySelectorAll('.preguntas-clientes:checked');
                    radios.forEach(radio => radio.checked = false);

                    // También limpiar visualmente las etiquetas de las opciones
                    const labels = document.querySelectorAll('.preguntas-clientes + .scale-option');
                    labels.forEach(label => label.classList.remove('selected'));
                }
            }

            // Guardar respuesta en estadoEncuesta2
            estadoEncuesta2['p65'] = respuesta === 'SI' ? 1 : 2; // 1=Sí, 2=No

            // Actualizar progreso
            actualizarProgreso(2);
        }


        function responderEsJefe(respuesta) {
            esJefeRespuesta = respuesta;

            // Remover selección previa solo de los botones de supervisión
            const botonesSupervision = document.querySelectorAll('#seccionAtencionClientes .btn-option[onclick*="responderEsJefe"]');
            botonesSupervision.forEach(boton => {
                boton.classList.remove('selected', 'btn-success', 'btn-danger');
                boton.classList.add('btn-outline-primary', 'btn-outline-secondary');
            });

            // Marcar botón seleccionado con color permanente
            const botonSeleccionado = event.target.closest('.btn-option');
            if (botonSeleccionado) {
                botonSeleccionado.classList.remove('btn-outline-primary', 'btn-outline-secondary');
                if (respuesta === 'SI') {
                    botonSeleccionado.classList.add('selected', 'btn-success');
                } else {
                    botonSeleccionado.classList.add('selected', 'btn-danger');
                }
            }

            // Mostrar/ocultar preguntas específicas de supervisión
            const preguntasSection = document.getElementById('preguntasSupervision');
            if (preguntasSection) {
                if (respuesta === 'SI') {
                    preguntasSection.classList.add('show');
                    // Inicializar estado de preguntas 71-74
                    for (let i = 71; i <= 74; i++) {
                        if (!estadoEncuesta2['p' + i]) {
                            estadoEncuesta2['p' + i] = null;
                        }
                    }
                } else {
                    preguntasSection.classList.remove('show');
                    // Limpiar estado de preguntas 71-74 si no aplican
                    for (let i = 71; i <= 74; i++) {
                        estadoEncuesta2['p' + i] = null;
                    }
                    // Desmarcar radios si existen
                    const radios = document.querySelectorAll('.preguntas-supervision:checked');
                    radios.forEach(radio => radio.checked = false);

                    // También limpiar visualmente las etiquetas de las opciones
                    const labels = document.querySelectorAll('.preguntas-supervision + .scale-option');
                    labels.forEach(label => label.classList.remove('selected'));
                }
            }

            // Guardar respuesta en estadoEncuesta2
            estadoEncuesta2['p70'] = respuesta === 'SI' ? 1 : 2; // 1=Sí, 2=No

            // Actualizar progreso
            actualizarProgreso(2);
        }

        function obtenerEtiquetaEscala(valor) {
            const etiquetas = {
                1: "Siempre",
                2: "Casi siempre",
                3: "Algunas veces",
                4: "Casi nunca",
                5: "Nunca"
            };
            return etiquetas[valor] || "";
        }

        function seleccionarRespuesta(preguntaId, valor) {
            estadoEncuesta2['p' + preguntaId] = valor;
            actualizarProgreso(2);

            // Marcar visualmente la opción seleccionada
            const radio = document.getElementById(`p${preguntaId}_${valor}`);
            if (radio) {
                // Remover clase selected de todas las opciones de esta pregunta
                const radios = document.querySelectorAll(`input[name="p${preguntaId}"]`);
                radios.forEach(r => {
                    const label = r.nextElementSibling;
                    if (label) label.classList.remove('selected');
                });

                // Agregar clase selected a la opción seleccionada
                const label = radio.nextElementSibling;
                if (label) label.classList.add('selected');
            }
        }

        function actualizarProgreso(encuestaNum) {
            let porcentaje = 0;

            if (encuestaNum === 1) {
                // Calcular progreso para encuesta 1
                const totalPreguntas = 15;
                let respondidas = 0;
                let totalAjustar = totalPreguntas; // Por defecto todas las preguntas

                // Verificar pregunta 1
                if (estadoEncuesta1.p1 !== null && estadoEncuesta1.p1 !== undefined) {
                    respondidas++;

                    if (estadoEncuesta1.p1 === 'SI') {
                        // Si es SÍ, debe responder eventos + preguntas 2-15
                        totalAjustar = totalPreguntas + 1; // +1 por eventos

                        // Contar eventos si hay al menos uno
                        if (estadoEncuesta1.eventos1 && estadoEncuesta1.eventos1.length > 0) {
                            respondidas++;
                        }

                        // Contar preguntas 2-15 respondidas
                        for (let i = 2; i <= totalPreguntas; i++) {
                            if (estadoEncuesta1['p' + i] !== null && estadoEncuesta1['p' + i] !== undefined) {
                                respondidas++;
                            }
                        }
                    } else {
                        // Si es NO, solo la pregunta 1 cuenta
                        totalAjustar = 1; // Solo pregunta 1
                    }
                }

                porcentaje = totalAjustar > 0 ? (respondidas / totalAjustar) * 100 : 0;

                // Actualizar UI
                const progressBar = document.getElementById('progressBar1');
                const progressText = document.getElementById('progressText1');
                if (progressBar) {
                    progressBar.style.width = `${porcentaje}%`;
                    progressBar.classList.remove('bg-danger', 'bg-warning', 'bg-info', 'bg-success');

                    if (porcentaje < 25) {
                        progressBar.classList.add('bg-danger');
                    } else if (porcentaje < 50) {
                        progressBar.classList.add('bg-warning');
                    } else if (porcentaje < 75) {
                        progressBar.classList.add('bg-info');
                    } else {
                        progressBar.classList.add('bg-success');
                    }
                }
                if (progressText) progressText.textContent = `${Math.round(porcentaje)}%`;

            } else if (encuestaNum === 2) {
                // Cálculo para encuesta 2
                const totalPreguntas = 74; // Ahora tenemos 74 preguntas máximo
                let respondidas = 0;
                let preguntasAplicables = 64; // Preguntas 1-64 son obligatorias para todos

                // Contar preguntas 1-64 respondidas
                for (let i = 1; i <= 64; i++) {
                    if (estadoEncuesta2['p' + i] !== null && estadoEncuesta2['p' + i] !== undefined) {
                        respondidas++;
                    }
                }

                // Manejar sección condicional de atención a clientes
                if (estadoEncuesta2['p65'] !== null && estadoEncuesta2['p65'] !== undefined) {
                    respondidas++;
                    preguntasAplicables++; // Pregunta 65 cuenta para todos

                    if (estadoEncuesta2['p65'] === 1) { // Sí atiende clientes
                        preguntasAplicables += 4; // Preguntas 66-69 son aplicables

                        // Contar preguntas 66-69 respondidas
                        for (let i = 66; i <= 69; i++) {
                            if (estadoEncuesta2['p' + i] !== null && estadoEncuesta2['p' + i] !== undefined) {
                                respondidas++;
                            }
                        }
                    }
                }

                // Manejar sección condicional de supervisión
                if (estadoEncuesta2['p70'] !== null && estadoEncuesta2['p70'] !== undefined) {
                    respondidas++;
                    preguntasAplicables++; // Pregunta 70 cuenta para todos

                    if (estadoEncuesta2['p70'] === 1) { // Sí es jefe
                        preguntasAplicables += 4; // Preguntas 71-74 son aplicables

                        // Contar preguntas 71-74 respondidas
                        for (let i = 71; i <= 74; i++) {
                            if (estadoEncuesta2['p' + i] !== null && estadoEncuesta2['p' + i] !== undefined) {
                                respondidas++;
                            }
                        }
                    }
                }

                porcentaje = preguntasAplicables > 0 ? (respondidas / preguntasAplicables) * 100 : 0;

                // Actualizar UI
                const progressBar = document.getElementById('progressBar2');
                const progressText = document.getElementById('progressText2');
                if (progressBar) {
                    progressBar.style.width = `${porcentaje}%`;
                    progressBar.classList.remove('bg-danger', 'bg-warning', 'bg-info', 'bg-success');

                    if (porcentaje < 25) {
                        progressBar.classList.add('bg-danger');
                    } else if (porcentaje < 50) {
                        progressBar.classList.add('bg-warning');
                    } else if (porcentaje < 75) {
                        progressBar.classList.add('bg-info');
                    } else {
                        progressBar.classList.add('bg-success');
                    }
                }
                if (progressText) progressText.textContent = `${Math.round(porcentaje)}%`;
            }
        }

        function enviarEncuesta1() {
            // Validaciones
            if (!estadoEncuesta1.p1) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pregunta 1 pendiente',
                    text: 'Por favor, responda la pregunta 1',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }

            if (estadoEncuesta1.p1 === 'SI' &&
                (!estadoEncuesta1.eventos1 || estadoEncuesta1.eventos1.length === 0)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Eventos requeridos',
                    text: 'Debe especificar al menos un acontecimiento traumático',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }

            // Si la respuesta es NO, no validar preguntas 2-15
            if (estadoEncuesta1.p1 === 'NO') {
                // Asegurar que las preguntas 2-15 estén como null
                for (let i = 2; i <= 15; i++) {
                    estadoEncuesta1['p' + i] = null;
                }
                estadoEncuesta1.eventos1 = [];
            } else {
                // Si es SÍ, validar que todas las preguntas 2-15 estén respondidas
                let todasRespondidas = true;
                const preguntasFaltantes = [];

                for (let i = 2; i <= 15; i++) {
                    if (!estadoEncuesta1['p' + i]) {
                        todasRespondidas = false;
                        preguntasFaltantes.push(i);
                    }
                }

                if (!todasRespondidas) {
                    const faltan = preguntasFaltantes.length;
                    Swal.fire({
                        icon: 'warning',
                        title: `Faltan ${faltan} pregunta${faltan > 1 ? 's' : ''}`,
                        text: `Por favor, responda todas las preguntas. Faltan las preguntas: ${preguntasFaltantes.join(', ')}`,
                        confirmButtonText: 'Aceptar'
                    });
                    return;
                }
            }

            // Preparar datos para enviar
            const datos = {
                employee_number_id: currentEmployeeId,
                p1: estadoEncuesta1.p1,
                eventos_seleccionados: estadoEncuesta1.eventos1 || []
            };

            // Agregar respuestas de preguntas 2-15
            for (let i = 2; i <= 15; i++) {
                datos['p' + i] = estadoEncuesta1['p' + i];
            }

            Swal.fire({
                title: 'Guardando encuesta...',
                text: 'Por favor espere',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: 'index.php?c=norma_035&m=guardarEncuesta1',
                type: 'POST',
                dataType: 'json',
                data: datos,
                cache: false,
                success: function (response) {
                    Swal.close();
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Encuesta completada!',
                            text: 'Guía de Referencia I guardada exitosamente',
                            confirmButtonText: 'Continuar'
                        }).then(() => {
                            // Actualizar datos del empleado
                            if (currentEmployeeData) {
                                currentEmployeeData.encuesta1_completada = "1";
                                currentEmployeeData.total_eventos = estadoEncuesta1.eventos1 ? estadoEncuesta1.eventos1.length : 0;
                            }

                            // Regresar al inicio
                            mostrarPantallaInicio();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error al guardar',
                            text: response.message || "Intente nuevamente",
                            confirmButtonText: 'Aceptar'
                        });
                    }
                },
                error: function (xhr, status, error) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de conexión',
                        text: 'No se pudo guardar la encuesta. Intente nuevamente.',
                        confirmButtonText: 'Aceptar'
                    });
                }
            });
        }

        function enviarEncuesta2() {
            // Validar preguntas obligatorias 1-64
            for (let i = 1; i <= 64; i++) {
                if (!estadoEncuesta2['p' + i]) {
                    Swal.fire({
                        icon: 'warning',
                        title: `Pregunta ${i} pendiente`,
                        text: `Por favor, responda la pregunta ${i}`,
                        confirmButtonText: 'Aceptar'
                    });
                    // Scroll a la pregunta faltante
                    const preguntaElement = document.querySelector(`input[name="p${i}"]`);
                    if (preguntaElement) {
                        preguntaElement.closest('tr').scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    return;
                }
            }

            // Validar pregunta 65 (atención a clientes)
            if (!estadoEncuesta2['p65']) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pregunta 65 pendiente',
                    text: 'Por favor, indique si atiende clientes o usuarios',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }

            // Si atiende clientes, validar preguntas 66-69
            if (estadoEncuesta2['p65'] === 1) {
                for (let i = 66; i <= 69; i++) {
                    if (!estadoEncuesta2['p' + i]) {
                        Swal.fire({
                            icon: 'warning',
                            title: `Pregunta ${i} pendiente`,
                            text: `Por favor, responda la pregunta ${i} sobre atención a clientes`,
                            confirmButtonText: 'Aceptar'
                        });
                        return;
                    }
                }
            }

            // Validar pregunta 70 (es jefe)
            if (!estadoEncuesta2['p70']) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pregunta 70 pendiente',
                    text: 'Por favor, indique si es jefe de otros trabajadores',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }

            // Si es jefe, validar preguntas 71-74
            if (estadoEncuesta2['p70'] === 1) {
                for (let i = 71; i <= 74; i++) {
                    if (!estadoEncuesta2['p' + i]) {
                        Swal.fire({
                            icon: 'warning',
                            title: `Pregunta ${i} pendiente`,
                            text: `Por favor, responda la pregunta ${i} sobre supervisión`,
                            confirmButtonText: 'Aceptar'
                        });
                        return;
                    }
                }
            }

            // Preparar datos para enviar (ahora con 74 preguntas máximo)
            const datos = {
                employee_number_id: currentEmployeeId
            };

            // Agregar todas las respuestas (1-74, pero algunas pueden ser null si no aplican)
            for (let i = 1; i <= 74; i++) {
                datos['p' + i] = estadoEncuesta2['p' + i] || null;
            }

            Swal.fire({
                title: 'Guardando encuesta...',
                text: 'Por favor espere',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: 'index.php?c=norma_035&m=guardarEncuesta2',
                type: 'POST',
                dataType: 'json',
                data: datos,
                cache: false,
                success: function (response) {
                    Swal.close();
                    if (response.success) {
                        // Calcular resultados
                        const resultados = calcularResultadosEncuesta2();

                        let mensajeHTML = `
                            <div class="text-start">
                                <p><strong>¡Encuesta completada exitosamente!</strong></p>
                                <p>Ha terminado todas las evaluaciones requeridas.</p>
                                <hr>
                                <p class="mb-1"><strong>Resultados aproximados:</strong></p>
                                <ul class="mb-0">
                                    <li><strong>Condiciones ambientales:</strong> ${resultados.condicionesAmbientales}</li>
                                    <li><strong>Carga de trabajo:</strong> ${resultados.cargaTrabajo}</li>
                                    <li><strong>Liderazgo:</strong> ${resultados.liderazgo}</li>
                                    <li><strong>Relaciones laborales:</strong> ${resultados.relacionesLaborales}</li>
                                </ul>
                            </div>
                        `;

                        Swal.fire({
                            icon: 'success',
                            title: '¡Evaluación completada!',
                            html: mensajeHTML,
                            confirmButtonText: 'Finalizar'
                        }).then(() => {
                            // Actualizar datos del empleado
                            if (currentEmployeeData) {
                                currentEmployeeData.encuesta2_completada = "1";
                            }

                            // Regresar al inicio
                            mostrarPantallaInicio();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error al guardar',
                            text: response.message || "Intente nuevamente",
                            confirmButtonText: 'Aceptar'
                        });
                    }
                },
                error: function (xhr, status, error) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de conexión',
                        text: 'No se pudo guardar la encuesta. Intente nuevamente.',
                        confirmButtonText: 'Aceptar'
                    });
                }
            });
        }

        function calcularResultadosEncuesta2() {
            // Cálculo simplificado de resultados
            let sumaCondiciones = 0;
            let sumaCarga = 0;
            let sumaLiderazgo = 0;
            let sumaRelaciones = 0;
            let contadorCondiciones = 0;
            let contadorCarga = 0;
            let contadorLiderazgo = 0;
            let contadorRelaciones = 0;

            // Preguntas 1-5: Condiciones ambientales
            for (let i = 1; i <= 5; i++) {
                if (estadoEncuesta2['p' + i]) {
                    sumaCondiciones += parseInt(estadoEncuesta2['p' + i]);
                    contadorCondiciones++;
                }
            }

            // Preguntas 6-12: Carga de trabajo (6-8) + Esfuerzo mental (9-12)
            for (let i = 6; i <= 12; i++) {
                if (estadoEncuesta2['p' + i]) {
                    sumaCarga += parseInt(estadoEncuesta2['p' + i]);
                    contadorCarga++;
                }
            }

            // Preguntas 33-40: Liderazgo
            for (let i = 33; i <= 40; i++) {
                if (estadoEncuesta2['p' + i]) {
                    sumaLiderazgo += parseInt(estadoEncuesta2['p' + i]);
                    contadorLiderazgo++;
                }
            }

            // Preguntas 41-48: Relaciones laborales
            for (let i = 41; i <= 48; i++) {
                if (estadoEncuesta2['p' + i]) {
                    sumaRelaciones += parseInt(estadoEncuesta2['p' + i]);
                    contadorRelaciones++;
                }
            }

            // Calcular promedios (invertidos para que menor sea mejor)
            const promedioCondiciones = contadorCondiciones > 0 ?
                (sumaCondiciones / contadorCondiciones).toFixed(1) : "N/A";
            const promedioCarga = contadorCarga > 0 ?
                (sumaCarga / contadorCarga).toFixed(1) : "N/A";
            const promedioLiderazgo = contadorLiderazgo > 0 ?
                (sumaLiderazgo / contadorLiderazgo).toFixed(1) : "N/A";
            const promedioRelaciones = contadorRelaciones > 0 ?
                (sumaRelaciones / contadorRelaciones).toFixed(1) : "N/A";

            // Interpretar resultados
            function interpretarResultado(promedio) {
                const valor = parseFloat(promedio);
                if (valor <= 2.0) return "Excelente";
                if (valor <= 3.0) return "Bueno";
                if (valor <= 4.0) return "Regular";
                return "Requiere atención";
            }

            return {
                condicionesAmbientales: interpretarResultado(promedioCondiciones),
                cargaTrabajo: interpretarResultado(promedioCarga),
                liderazgo: interpretarResultado(promedioLiderazgo),
                relacionesLaborales: interpretarResultado(promedioRelaciones),
                promedioCondiciones,
                promedioCarga,
                promedioLiderazgo,
                promedioRelaciones
            };
        }
    </script>
</body>

</html>