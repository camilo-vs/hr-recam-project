<style>
    .survey-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
    }

    .module-card {
        border-left: 4px solid #0d6efd;
        margin-bottom: 30px;
        transition: all 0.3s ease;
    }

    .module-card:hover {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .question-card {
        margin-bottom: 20px;
        padding: 15px;
        border-radius: 8px;
        background-color: #f8f9fa;
    }

    .progress-container {
        position: sticky;
        top: 0;
        background: white;
        z-index: 100;
        padding: 15px 0;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    .rating-scale {
        display: flex;
        justify-content: space-between;
        margin: 10px 0;
    }

    .rating-option {
        flex: 1;
        text-align: center;
        padding: 10px;
        border: 1px solid #dee2e6;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 80px;
    }

    .rating-option:hover {
        background-color: #e9ecef;
    }

    .rating-option.selected {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }

    .rating-number {
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .rating-label {
        font-size: 0.75rem;
        line-height: 1.2;
        text-align: center;
    }

    .btn-submit {
        padding: 12px 30px;
        font-size: 1.1rem;
    }

    .completion-message {
        text-align: center;
        padding: 40px 20px;
        display: none;
    }

    .completion-icon {
        font-size: 4rem;
        color: #198754;
        margin-bottom: 20px;
    }

    .navigation-buttons {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #dee2e6;
    }

    .back-button {
        position: absolute;
        top: 20px;
        left: 20px;
        z-index: 101;
    }

    .header-content {
        position: relative;
        padding-top: 10px;
    }

    .scale-labels {
        display: flex;
        justify-content: space-between;
        margin-top: 5px;
    }

    .scale-label {
        flex: 1;
        text-align: center;
        font-size: 0.7rem;
        color: #6c757d;
    }

    .completion-buttons {
        margin-top: 30px;
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }

    /* Estilos para cuando la encuesta está completada */
    .survey-completed .back-button,
    .survey-completed .progress-container,
    .survey-completed .header-content,
    .survey-completed #survey-content,
    .survey-completed .navigation-buttons {
        display: none !important;
    }

    .survey-completed .completion-message {
        display: block !important;
    }
</style>

<body>
    <div class="container-fluid py-4">

        <!-- Barra de progreso -->
        <div class="progress-container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="progress" style="height: 10px;">
                        <div id="survey-progress" class="progress-bar" role="progressbar" style="width: 0%"></div>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <span id="progress-text">0% completado</span>
                </div>
            </div>
        </div>
        <!-- Botón para regresar -->
        <div>
            <button id="btn-back" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Regresar
            </button>
        </div>


        <!-- Encabezado de la encuesta -->
        <div class="survey-container">
            <div class="header-content text-center mb-5">
                <h1 id="survey-title">Encuesta de Clima Laboral</h1>
                <p class="lead text-muted" id="survey-description">Tu opinión es importante para nosotros</p>
                <div id="survey-period-info" class="text-muted"></div>
            </div>

            <!-- Contenedor de módulos y preguntas -->
            <div id="survey-content">
                <!-- Los módulos y preguntas se cargarán aquí dinámicamente -->
            </div>

            <!-- Botones de navegación -->
            <div class="navigation-buttons d-flex justify-content-between">
                <button id="btn-prev" class="btn btn-outline-secondary" style="display: none;">
                    <i class="bi bi-arrow-left"></i> Módulo Anterior
                </button>
                <button id="btn-next" class="btn btn-primary">
                    Siguiente Módulo <i class="bi bi-arrow-right"></i>
                </button>
                <button id="btn-submit" class="btn btn-success btn-submit" style="display: none;">
                    <i class="bi bi-check-circle"></i> Enviar Encuesta
                </button>
            </div>

            <!-- Mensaje de finalización -->
            <div id="completion-message" class="completion-message">
                <div class="completion-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <h2>¡Gracias por completar la encuesta!</h2>
                <p class="lead">Tu opinión es valiosa para nosotros y nos ayudará a mejorar el ambiente laboral.</p>
                <div class="completion-buttons">
                    <button id="btn-return" class="btn btn-primary">
                        <i class="bi bi-house"></i> Volver al Inicio
                    </button>
                    <button id="btn-restart" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-repeat"></i> Realizar Otra Encuesta
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Variables globales
        let currentModuleIndex = 0;
        let surveyData = {
            period: {},
            modules: [],
            responses: {}
        };
        let idEncuestaUnica = '';

        // Obtener el ID del periodo de la URL
        function getPeriodIdFromUrl() {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get('id');
        }

        // Cargar datos de la encuesta
        function loadSurveyData() {
            const periodId = getPeriodIdFromUrl();

            if (!periodId) {
                showError('No se ha especificado un ID de periodo válido');
                return;
            }

            $.ajax({
                url: 'index.php?c=encuestas&m=consultarEncuestaPorId_ClimaLaboral',
                type: 'POST',
                dataType: 'json',
                data: { id_encuesta: periodId },
                cache: false,
                success: function (respuesta) {
                    if (respuesta.error) {
                        showError('Error al cargar la encuesta: ' + respuesta.msg);
                        return;
                    }

                    if (!respuesta.registros || respuesta.registros.length === 0) {
                        showError('No se encontró la encuesta solicitada');
                        return;
                    }

                    // Guardar datos del periodo
                    surveyData.period = respuesta.registros[0];

                    // Actualizar la interfaz con la información del periodo
                    updateSurveyHeader();

                    // Cargar los módulos de la encuesta
                    loadSurveyModules(periodId);
                },
                error: function (xhr, status, error) {
                    showError('Error al cargar los datos de la encuesta: ' + error);
                }
            });
        }

        // Cargar módulos de la encuesta
        function loadSurveyModules(periodId) {
            $.ajax({
                url: 'index.php?c=encuestas&m=consultarModulosEncuesta_ClimaLaboral',
                type: 'POST',
                dataType: 'json',
                data: { id_encuesta: periodId },
                cache: false,
                success: function (respuesta) {
                    if (respuesta.error) {
                        showError('Error al cargar los módulos: ' + respuesta.msg);
                        return;
                    }

                    if (!respuesta.registros || respuesta.registros.length === 0) {
                        showError('La encuesta no tiene módulos asignados');
                        return;
                    }

                    // Guardar módulos
                    surveyData.modules = respuesta.registros;

                    // Cargar preguntas para cada módulo
                    loadQuestionsForModules();
                },
                error: function (xhr, status, error) {
                    showError('Error al cargar los módulos: ' + error);
                }
            });
        }

        // Cargar preguntas para cada módulo
        function loadQuestionsForModules() {
            let modulesLoaded = 0;

            surveyData.modules.forEach((module, index) => {
                $.ajax({
                    url: 'index.php?c=encuestas&m=consultarPreguntas_ClimaLaboral',
                    type: 'POST',
                    dataType: 'json',
                    data: { id_modulo: module.id_modulo },
                    cache: false,
                    success: function (respuesta) {
                        if (!respuesta.error && respuesta.registros) {
                            // Agregar preguntas al módulo
                            surveyData.modules[index].questions = respuesta.registros;

                            // Inicializar respuestas para cada pregunta
                            respuesta.registros.forEach(question => {
                                const responseKey = `${module.id_modulo}_${question.id_pregunta}`;
                                surveyData.responses[responseKey] = '';
                            });
                        }

                        modulesLoaded++;

                        // Cuando todos los módulos estén cargados, renderizar la encuesta
                        if (modulesLoaded === surveyData.modules.length) {
                            renderSurvey();
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error al cargar preguntas para el módulo ' + module.id_modulo + ': ' + error);
                        modulesLoaded++;

                        if (modulesLoaded === surveyData.modules.length) {
                            renderSurvey();
                        }
                    }
                });
            });
        }

        // Actualizar encabezado de la encuesta
        function updateSurveyHeader() {
            const period = surveyData.period;

            document.getElementById('survey-title').textContent = period.nombre_periodo || 'Encuesta de Clima Laboral';

            const periodInfo = document.getElementById('survey-period-info');
            if (period.fecha_inicio && period.fecha_fin) {
                periodInfo.textContent = `Periodo: ${formatDate(period.fecha_inicio)} - ${formatDate(period.fecha_fin)}`;
            }
        }

        // Renderizar la encuesta
        function renderSurvey() {
            const container = document.getElementById('survey-content');
            container.innerHTML = '';

            // Si no hay módulos, mostrar mensaje
            if (!surveyData.modules || surveyData.modules.length === 0) {
                container.innerHTML = `
                    <div class="alert alert-warning text-center">
                        <i class="bi bi-exclamation-triangle"></i>
                        Esta encuesta no tiene módulos disponibles.
                    </div>
                `;
                return;
            }

            // Renderizar módulos
            surveyData.modules.forEach((module, index) => {
                const moduleElement = createModuleElement(module, index);
                container.appendChild(moduleElement);
            });

            // Mostrar el primer módulo
            showModule(currentModuleIndex);

            // Actualizar progreso
            updateProgress();

            // Actualizar navegación
            updateNavigationButtons();

            // Agregar event listeners a los inputs
            setTimeout(addEventListenersToInputs, 100);
        }

        // Crear elemento de módulo
function createModuleElement(module, index) {
    const moduleDiv = document.createElement('div');
    moduleDiv.className = 'module-card card mb-4';
    moduleDiv.id = `module-${index}`;
    moduleDiv.style.display = 'none';

    let questionsHTML = '';

    if (module.questions && module.questions.length > 0) {
        module.questions.forEach((question, qIndex) => {
            questionsHTML += createQuestionElement(question, module.id_modulo, qIndex);
        });
    } else {
        questionsHTML = `
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                Este módulo no tiene preguntas disponibles.
            </div>
        `;
    }

    const moduleTitle = module.nombre_modulo 
        ? `<h3 class="card-title mb-0">Módulo ${index + 1}: ${module.nombre_modulo}</h3>`
        : `<h3 class="card-title mb-0">Módulo ${index + 1}</h3>`;

    moduleDiv.innerHTML = `
        <div class="card-header">
            ${moduleTitle}
            ${module.descripcion ? `<p class="card-text text-muted mt-2">${module.descripcion}</p>` : ''}
        </div>
        <div class="card-body">
            ${questionsHTML}
        </div>
    `;

    return moduleDiv;
}

        // Crear elemento de pregunta
        function createQuestionElement(question, moduleId, index) {
            const responseKey = `${moduleId}_${question.id_pregunta}`;

            let inputHTML = '';

            switch (question.tipo_respuesta) {
                case 'escala_1_5':
                    inputHTML = createRatingScale(5, responseKey);
                    break;
                case 'si_no':
                    inputHTML = createYesNoOptions(responseKey);
                    break;
                case 'texto_libre':
                    inputHTML = createTextInput(responseKey);
                    break;
                case 'multiple_opcion':
                    inputHTML = createMultipleOptions(responseKey);
                    break;
                default:
                    inputHTML = createTextInput(responseKey);
            }

            return `
                <div class="question-card">
                    <h5 class="question-title">${index + 1}. ${question.texto_pregunta}</h5>
                    <div class="question-input mt-3">
                        ${inputHTML}
                    </div>
                </div>
            `;
        }

        // Crear escala de calificación con etiquetas específicas
        function createRatingScale(maxRating, responseKey) {
            let optionsHTML = '';

            // Definir las etiquetas para cada número
            const labels = {
                1: "Totalmente en desacuerdo",
                2: "Parcialmente en desacuerdo",
                3: "Indiferente",
                4: "Parcialmente de acuerdo",
                5: "Totalmente de acuerdo"
            };

            for (let i = 1; i <= maxRating; i++) {
                optionsHTML += `
                    <div class="rating-option" data-value="${i}" onclick="selectRatingOption(this, '${responseKey}')">
                        <div class="rating-number">${i}</div>
                        <div class="rating-label">${labels[i]}</div>
                    </div>
                `;
            }

            return `
                <div class="rating-scale">
                    ${optionsHTML}
                </div>
            `;
        }

        // Crear opciones Sí/No
        function createYesNoOptions(responseKey) {
            return `
                <div class="btn-group w-100" role="group">
                    <input type="radio" class="btn-check" name="${responseKey}" id="${responseKey}_si" value="si" autocomplete="off">
                    <label class="btn btn-outline-primary" for="${responseKey}_si">Sí</label>
                    
                    <input type="radio" class="btn-check" name="${responseKey}" id="${responseKey}_no" value="no" autocomplete="off">
                    <label class="btn btn-outline-primary" for="${responseKey}_no">No</label>
                </div>
            `;
        }

        // Crear entrada de texto
        function createTextInput(responseKey) {
            return `
                <textarea class="form-control" id="${responseKey}" rows="4" placeholder="Escribe tu respuesta aquí..."></textarea>
            `;
        }

        // Crear opciones múltiples
        function createMultipleOptions(responseKey) {
            // Por simplicidad, usaremos opciones predefinidas
            // En una implementación real, estas opciones vendrían de la base de datos
            const options = [
                'Muy en desacuerdo',
                'En desacuerdo',
                'Neutral',
                'De acuerdo',
                'Muy de acuerdo'
            ];

            let optionsHTML = '';

            options.forEach((option, index) => {
                optionsHTML += `
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="${responseKey}" id="${responseKey}_${index}" value="${option}">
                        <label class="form-check-label" for="${responseKey}_${index}">
                            ${option}
                        </label>
                    </div>
                `;
            });

            return optionsHTML;
        }

        // Mostrar módulo específico
        function showModule(index) {
            // Ocultar todos los módulos
            document.querySelectorAll('.module-card').forEach(module => {
                module.style.display = 'none';
            });

            // Mostrar el módulo actual
            const currentModule = document.getElementById(`module-${index}`);
            if (currentModule) {
                currentModule.style.display = 'block';
            }

            // Actualizar progreso
            updateProgress();

            // Actualizar botones de navegación
            updateNavigationButtons();

            // Restaurar respuestas guardadas para este módulo
            restoreModuleResponses(index);
        }

        // Restaurar respuestas guardadas para un módulo
        function restoreModuleResponses(moduleIndex) {
            const module = surveyData.modules[moduleIndex];
            if (!module.questions) return;

            module.questions.forEach(question => {
                const responseKey = `${module.id_modulo}_${question.id_pregunta}`;
                const savedResponse = surveyData.responses[responseKey];

                if (savedResponse) {
                    switch (question.tipo_respuesta) {
                        case 'escala_1_5':
                            // Seleccionar la opción de rating correspondiente
                            const ratingOption = document.querySelector(`.rating-option[data-value="${savedResponse}"][onclick*="${responseKey}"]`);
                            if (ratingOption) {
                                const parent = ratingOption.parentElement;
                                parent.querySelectorAll('.rating-option').forEach(opt => {
                                    opt.classList.remove('selected');
                                });
                                ratingOption.classList.add('selected');
                            }
                            break;
                        case 'si_no':
                        case 'multiple_opcion':
                            // Seleccionar el radio button correspondiente
                            const radio = document.querySelector(`input[name="${responseKey}"][value="${savedResponse}"]`);
                            if (radio) {
                                radio.checked = true;
                            }
                            break;
                        case 'texto_libre':
                            // Llenar el textarea
                            const textarea = document.getElementById(responseKey);
                            if (textarea) {
                                textarea.value = savedResponse;
                            }
                            break;
                    }
                }
            });
        }

        // Actualizar barra de progreso CORREGIDO
        function updateProgress() {
            const totalModules = surveyData.modules.length;
            // Asegurar que el progreso llegue al 100% en el último módulo
            const progress = Math.min(100, ((currentModuleIndex + 1) / totalModules) * 100);

            const progressBar = document.getElementById('survey-progress');
            const progressText = document.getElementById('progress-text');

            // Forzar el ancho al 100% cuando esté en el último módulo
            if (currentModuleIndex === totalModules - 1) {
                progressBar.style.width = '100%';
                progressText.textContent = `Módulo ${currentModuleIndex + 1} de ${totalModules} (100%)`;
            } else {
                progressBar.style.width = `${progress}%`;
                progressText.textContent = `Módulo ${currentModuleIndex + 1} de ${totalModules} (${Math.round(progress)}%)`;
            }
        }

        // Actualizar botones de navegación
        function updateNavigationButtons() {
            const btnPrev = document.getElementById('btn-prev');
            const btnNext = document.getElementById('btn-next');
            const btnSubmit = document.getElementById('btn-submit');

            // Mostrar/ocultar botón anterior
            if (currentModuleIndex > 0) {
                btnPrev.style.display = 'block';
            } else {
                btnPrev.style.display = 'none';
            }

            // Mostrar/ocultar botones siguiente y enviar
            if (currentModuleIndex < surveyData.modules.length - 1) {
                btnNext.style.display = 'block';
                btnSubmit.style.display = 'none';
            } else {
                btnNext.style.display = 'none';
                btnSubmit.style.display = 'block';
            }
        }

        // Seleccionar opción de calificación
        function selectRatingOption(element, responseKey) {
            // Quitar selección de todos los elementos del mismo grupo
            const parent = element.parentElement;
            parent.querySelectorAll('.rating-option').forEach(opt => {
                opt.classList.remove('selected');
            });

            // Seleccionar el elemento clickeado
            element.classList.add('selected');

            // Guardar la respuesta inmediatamente
            surveyData.responses[responseKey] = element.getAttribute('data-value');
        }

        // Agregar event listeners para capturar cambios en tiempo real
        function addEventListenersToInputs() {
            // Escuchar cambios en radio buttons
            document.querySelectorAll('input[type="radio"]').forEach(radio => {
                radio.addEventListener('change', function () {
                    const responseKey = this.name;
                    surveyData.responses[responseKey] = this.value;
                });
            });

            // Escuchar cambios en textareas
            document.querySelectorAll('textarea').forEach(textarea => {
                textarea.addEventListener('input', function () {
                    const responseKey = this.id;
                    if (this.value.trim() !== '') {
                        surveyData.responses[responseKey] = this.value.trim();
                    }
                });
            });
        }

        // Función mejorada para guardar respuestas del módulo actual
        function saveCurrentModuleResponses() {
            const currentModule = surveyData.modules[currentModuleIndex];

            if (!currentModule.questions) return;

            currentModule.questions.forEach(question => {
                const responseKey = `${currentModule.id_modulo}_${question.id_pregunta}`;
                let responseValue = '';

                switch (question.tipo_respuesta) {
                    case 'escala_1_5':
                        // Para escala, buscar el elemento seleccionado
                        const selectedRating = document.querySelector(`.rating-option.selected[data-value][onclick*="${responseKey}"]`);
                        if (selectedRating) {
                            responseValue = selectedRating.getAttribute('data-value');
                        }
                        break;
                    case 'si_no':
                    case 'multiple_opcion':
                        const selectedRadio = document.querySelector(`input[name="${responseKey}"]:checked`);
                        if (selectedRadio) {
                            responseValue = selectedRadio.value;
                        }
                        break;
                    case 'texto_libre':
                        const textArea = document.getElementById(responseKey);
                        if (textArea && textArea.value.trim() !== '') {
                            responseValue = textArea.value.trim();
                        }
                        break;
                }

                // Actualizar respuesta si se encontró un valor
                if (responseValue) {
                    surveyData.responses[responseKey] = responseValue;
                }
            });
        }

        // Función mejorada para validar módulo actual
        function validateCurrentModule() {
            const currentModule = surveyData.modules[currentModuleIndex];

            if (!currentModule.questions) return true;

            // Primero guardar las respuestas actuales
            saveCurrentModuleResponses();

            let unansweredQuestions = [];

            for (const question of currentModule.questions) {
                const responseKey = `${currentModule.id_modulo}_${question.id_pregunta}`;
                const response = surveyData.responses[responseKey];

                if (!response || response === '') {
                    unansweredQuestions.push(question.texto_pregunta);
                }
            }

            if (unansweredQuestions.length > 0) {
                const questionsList = unansweredQuestions.map((q, index) => `${index + 1}. ${q}`).join('\n');
                $.messager.alert('Validación', `Por favor responde las siguientes preguntas:\n\n${questionsList}`, 'warning');
                return false;
            }

            return true;
        }

        // Reiniciar la encuesta completamente
        function restartSurvey() {
            // Remover clase del body
            document.body.classList.remove('survey-completed');

            // Resetear variables
            currentModuleIndex = 0;
            surveyData.responses = {};

            // Reinicializar respuestas vacías
            surveyData.modules.forEach(module => {
                if (module.questions) {
                    module.questions.forEach(question => {
                        const responseKey = `${module.id_modulo}_${question.id_pregunta}`;
                        surveyData.responses[responseKey] = '';
                    });
                }
            });

            // Renderizar desde el inicio
            renderSurvey();
        }

        // Enviar todas las respuestas
        function submitSurvey() {
            // Validar último módulo
            if (!validateCurrentModule()) {
                return;
            }

            // Mostrar confirmación antes de enviar
            $.messager.confirm(
                'Confirmar envío',
                '¿Estás seguro de que quieres enviar tus respuestas? No podrás modificarlas después.',
                function (r) {
                    if (r) {
                        // Preparar datos para enviar
                        const periodId = getPeriodIdFromUrl();
                        const submissionData = {
                            id_periodo: periodId,
                            id_encuesta_unica: idEncuestaUnica || generateUniqueId(),
                            respuestas: []
                        };

                        // Convertir respuestas al formato esperado por el servidor
                        for (const key in surveyData.responses) {
                            const [id_modulo, id_pregunta] = key.split('_');
                            submissionData.respuestas.push({
                                id_modulo: id_modulo,
                                id_pregunta: id_pregunta,
                                respuesta: surveyData.responses[key]
                            });
                        }

                        // Guardar el ID único para futuras referencias
                        idEncuestaUnica = submissionData.id_encuesta_unica;

                        // Mostrar indicador de carga
                        $.messager.progress({
                            title: 'Enviando',
                            msg: 'Guardando tus respuestas...',
                            text: 'Por favor espere'
                        });

                        // Enviar al servidor
                        $.ajax({
                            url: 'index.php?c=encuestas&m=guardarRespuestas_ClimaLaboral',
                            type: 'POST',
                            dataType: 'json',
                            data: submissionData,
                            cache: false,
                            success: function (respuesta) {
                                $.messager.progress('close');

                                if (respuesta.error) {
                                    $.messager.alert('Error', 'No se pudieron guardar las respuestas: ' + respuesta.msg, 'error');
                                } else {
                                    // Mostrar mensaje de éxito
                                    showCompletionMessage();
                                }
                            },
                            error: function (xhr, status, error) {
                                $.messager.progress('close');
                                $.messager.alert('Error', 'Error al enviar las respuestas: ' + error, 'error');
                            }
                        });
                    }
                }
            );
        }

        // Generar ID único
        function generateUniqueId() {
            return Date.now().toString(36) + Math.random().toString(36).substr(2);
        }

        // Mostrar mensaje de finalización
        function showCompletionMessage() {
            // Agregar clase al body para ocultar todos los elementos
            document.body.classList.add('survey-completed');
        }

        // Formatear fecha
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('es-ES');
        }

        // Mostrar error
        function showError(message) {
            const container = document.getElementById('survey-content');
            container.innerHTML = `
                <div class="alert alert-danger text-center">
                    <i class="bi bi-exclamation-triangle"></i>
                    ${message}
                </div>
            `;

            // Ocultar botones de navegación
            document.querySelector('.navigation-buttons').style.display = 'none';
        }

        // Regresar a la página anterior
        function goBack() {
            // Verificar si hay respuestas sin guardar
            const hasResponses = Object.values(surveyData.responses).some(response => response !== '');

            if (hasResponses) {
                $.messager.confirm(
                    'Confirmar salida',
                    'Tienes respuestas sin enviar. ¿Estás seguro de que quieres salir?',
                    function (r) {
                        if (r) {
                            window.history.back();
                        }
                    }
                );
            } else {
                window.history.back();
            }
        }

        // Inicializar cuando el DOM esté listo
        document.addEventListener('DOMContentLoaded', function () {
            // Cargar datos de la encuesta
            loadSurveyData();

            // Configurar eventos de los botones
            document.getElementById('btn-prev').addEventListener('click', function () {
                if (currentModuleIndex > 0) {
                    saveCurrentModuleResponses();
                    currentModuleIndex--;
                    showModule(currentModuleIndex);
                }
            });

            document.getElementById('btn-next').addEventListener('click', function () {
                // Guardar respuestas primero
                saveCurrentModuleResponses();

                // Luego validar
                if (validateCurrentModule()) {
                    if (currentModuleIndex < surveyData.modules.length - 1) {
                        currentModuleIndex++;
                        showModule(currentModuleIndex);
                    }
                }
            });

            document.getElementById('btn-submit').addEventListener('click', function () {
                // Guardar respuestas del último módulo primero
                saveCurrentModuleResponses();
                submitSurvey();
            });

            document.getElementById('btn-back').addEventListener('click', function () {
                goBack();
            });

            document.getElementById('btn-return').addEventListener('click', function () {
                // Redirigir a la página principal o al dashboard
                window.location.href = 'index.php?c=paginas&m=clima_laboral';
            });

            document.getElementById('btn-restart').addEventListener('click', function () {
                restartSurvey();
            });
        });
    </script>
</body>

</html>