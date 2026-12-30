<?php

/**
 * HEADER PRINCIPAL
 * RECAM LASER - Sistema de Recursos Humanos
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Validar sesión
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?c=paginas&m=login');
    exit();
}

// Permisos
$userType = isset($_SESSION['user_type'])
    ? (int) $_SESSION['user_type']
    : 99;

// Configuración
$versionSistema = '5.1.0';
$metodoActual = $_GET['m'] ?? 'inicio';

// Función para identificar menú activo
if (!function_exists('menuActivo')) {
    function menuActivo($metodo, $actual)
    {
        return $metodo === $actual ? 'active' : '';
    }
}
?>

<!doctype html>
<html lang="es" data-bs-theme="light">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="Gestor de Recursos Humanos RECAM LASER">
    <meta name="author" content="Juan Camilo - Nataniel">

    <title>Gestor de Recursos Humanos | RECAM LASER</title>

    <!-- FAVICON -->
    <link rel="icon" type="image/x-icon" href="assets/img/logo_ico.ico">

    <!-- BOOTSTRAP -->
    <link href="assets/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- BOOTSTRAP ICONS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- DOCSEARCH -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@docsearch/css@3">

    <!-- EASYUI -->
    <link rel="stylesheet" href="assets/easyui/themes/default/easyui.css">
    <link rel="stylesheet" href="assets/easyui/themes/icon.css">
    <link rel="stylesheet" href="assets/easyui/themes/color.css">

    <!-- SELECT2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet">

    <!-- CSS HEADER -->
    <link href="assets/css/header.css?v=5.1.5" rel="stylesheet">

    <!-- JQUERY -->
    <script src="assets/easyui/js/jquery.min.js"></script>

    <!-- EASYUI -->
    <script src="assets/easyui/js/jquery.easyui.min.js"></script>
    <script src="assets/easyui/filter/datagrid-filter.js"></script>

    <!-- SHEETJS -->
    <script src="https://cdn.sheetjs.com/xlsx-latest/package/dist/xlsx.full.min.js"></script>

    <!-- CHART JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

    <!-- ==================================================
     HEADER PRINCIPAL - ESCRITORIO Y MÓVIL
================================================== -->

    <nav class="navbar navbar-expand-lg navbar-dark recam-navbar">

        <div class="container-fluid px-3 px-lg-4">

            <!-- LOGOTIPO -->

            <a class="navbar-brand recam-brand"
                href="index.php?c=paginas&m=inicio">

                <img
                    src="assets/img/logos/logo_recam.png"
                    alt="RECAM LASER">
            </a>


            <!-- BOTÓN MENÚ MÓVIL -->

            <button
                class="navbar-toggler recam-toggler"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#menuLateral"
                aria-controls="menuLateral"
                aria-label="Abrir menú">

                <i class="bi bi-list"></i>

            </button>


            <!-- ==================================================
             NAVEGACIÓN DE ESCRITORIO
        ================================================== -->

            <div class="collapse navbar-collapse d-none d-lg-flex"
                id="navbarNav">

                <ul class="navbar-nav recam-menu mx-auto">


                    <!-- INICIO -->

                    <li class="nav-item">

                        <a
                            class="nav-link <?= menuActivo('inicio', $metodoActual) ?>"
                            href="index.php?c=paginas&m=inicio">

                            <i class="bi bi-grid-1x2"></i>

                            <span>Inicio</span>

                        </a>

                    </li>


                    <!-- GESTIÓN -->

                    <?php if ($userType <= 4): ?>

                        <li class="nav-item dropdown">

                            <a
                                class="nav-link dropdown-toggle"
                                href="#"
                                role="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">

                                <i class="bi bi-people"></i>

                                <span>Gestión</span>

                            </a>

                            <ul class="dropdown-menu recam-dropdown">

                                <li>
                                    <span class="dropdown-header">
                                        GESTIÓN DE PERSONAL
                                    </span>
                                </li>

                                <li>
                                    <a
                                        class="dropdown-item"
                                        href="index.php?c=paginas&m=gestion_empleados">

                                        <i class="bi bi-person-vcard"></i>
                                        Empleados

                                    </a>
                                </li>
                                <?php if ($userType === 1): ?>
                                    <li>
                                        <a
                                            class="dropdown-item"
                                            href="index.php?c=paginas&m=gestion_cambios">

                                            <i class="bi bi-arrow-left-right"></i>
                                            Cambios

                                        </a>
                                    </li>

                                    <li>
                                        <a
                                            class="dropdown-item"
                                            href="index.php?c=paginas&m=gestor_asistencia">

                                            <i class="bi bi-clock-history"></i>
                                            Horas extras

                                        </a>
                                    </li>

                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>

                                    <li>
                                        <span class="dropdown-header">
                                            ADMINISTRACIÓN
                                        </span>
                                    </li>

                                    <li>
                                        <a
                                            class="dropdown-item"
                                            href="index.php?c=paginas&m=gestion_usuarios">

                                            <i class="bi bi-person-gear"></i>
                                            Usuarios

                                        </a>
                                    </li>

                                <?php endif; ?>

                            </ul>

                        </li>

                    <?php endif; ?>

                    <?php if ($userType === 1): ?>
                        <!-- CONSTANCIAS -->

                        <li class="nav-item">

                            <a
                                class="nav-link <?= menuActivo('solicitud_vacaciones', $metodoActual) ?>"
                                href="index.php?c=paginas&m=solicitud_vacaciones">

                                <i class="bi bi-file-earmark-text"></i>

                                <span>Constancias</span>

                            </a>

                        </li>

                    <?php endif; ?>
                    <!-- ENCUESTAS -->

                    <?php if ($userType <= 4): ?>

                        <li class="nav-item dropdown">

                            <a
                                class="nav-link dropdown-toggle"
                                href="#"
                                role="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">

                                <i class="bi bi-clipboard-data"></i>

                                <span>Encuestas</span>

                            </a>

                            <ul class="dropdown-menu recam-dropdown">

                                <li>
                                    <a
                                        class="dropdown-item"
                                        href="index.php?c=paginas&m=clima_laboral">

                                        <i class="bi bi-emoji-smile"></i>
                                        Clima laboral

                                    </a>
                                </li>

                            </ul>

                        </li>


                        <!-- NORMAS -->

                        <li class="nav-item dropdown">

                            <a
                                class="nav-link dropdown-toggle"
                                href="#"
                                role="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">

                                <i class="bi bi-shield-check"></i>

                                <span>Normas</span>

                            </a>

                            <ul class="dropdown-menu recam-dropdown">

                                <li>
                                    <a
                                        class="dropdown-item"
                                        href="index.php?c=paginas&m=norma_035">

                                        <i class="bi bi-file-earmark-check"></i>
                                        Norma-035

                                    </a>
                                </li>

                                <li>
                                    <a
                                        class="dropdown-item"
                                        href="index.php?c=paginas&m=gestionar_norma_035">

                                        <i class="bi bi-gear"></i>
                                        Gestionar Norma-035

                                    </a>
                                </li>

                            </ul>

                        </li>

                    <?php endif; ?>

                </ul>


                <!-- PANEL DERECHO -->

                <div class="navbar-right">

                    <!-- VERSIÓN -->

                    <div class="system-version">

                        <span class="version-indicator"></span>

                        <div>

                            <small>VERSIÓN DEL SISTEMA</small>

                            <strong>
                                v<?= htmlspecialchars($versionSistema) ?>
                            </strong>

                        </div>

                    </div>


                    <!-- SALIR -->

                    <a
                        href="index.php?c=paginas&m=logout"
                        class="btn-logout"
                        title="Cerrar sesión">

                        <i class="bi bi-box-arrow-right"></i>

                        <span>Salir</span>

                    </a>

                </div>

            </div>

        </div>

    </nav>


    <!-- ==================================================
     MENÚ LATERAL MÓVIL
     
     IMPORTANTE:
     Está FUERA del NAVBAR para no modificar su altura.
================================================== -->

    <div
        class="offcanvas offcanvas-end recam-offcanvas d-lg-none"
        tabindex="-1"
        id="menuLateral"
        aria-labelledby="menuLateralLabel">


        <!-- CABECERA -->

        <div class="offcanvas-header">

            <div class="recam-mobile-brand">

                <img
                    src="assets/img/logos/recam_logo_white.png"
                    alt="RECAM LASER">

                <div>

                    <strong>RECAM LASER</strong>

                    <small>Recursos Humanos</small>

                </div>

            </div>

            <button
                type="button"
                class="btn-close btn-close-white"
                data-bs-dismiss="offcanvas"
                aria-label="Cerrar">

            </button>

        </div>


        <!-- CONTENIDO -->

        <div class="offcanvas-body">


            <!-- PRINCIPAL -->

            <div class="mobile-menu-label">
                MENÚ PRINCIPAL
            </div>

            <a
                class="mobile-link <?= menuActivo('inicio', $metodoActual) ?>"
                href="index.php?c=paginas&m=inicio">

                <i class="bi bi-grid-1x2"></i>
                Inicio

            </a>


            <!-- GESTIÓN -->

            <?php if ($userType <= 3): ?>

                <div class="mobile-menu-label">
                    GESTIÓN DE PERSONAL
                </div>

                <a
                    class="mobile-link <?= menuActivo('gestion_empleados', $metodoActual) ?>"
                    href="index.php?c=paginas&m=gestion_empleados">

                    <i class="bi bi-person-vcard"></i>
                    Empleados

                </a>

                <a
                    class="mobile-link <?= menuActivo('gestion_cambios', $metodoActual) ?>"
                    href="index.php?c=paginas&m=gestion_cambios">

                    <i class="bi bi-arrow-left-right"></i>
                    Cambios

                </a>

                <a
                    class="mobile-link <?= menuActivo('gestor_asistencia', $metodoActual) ?>"
                    href="index.php?c=paginas&m=gestor_asistencia">

                    <i class="bi bi-clock-history"></i>
                    Horas extras

                </a>

                <?php if ($userType === 1): ?>

                    <a
                        class="mobile-link <?= menuActivo('gestion_usuarios', $metodoActual) ?>"
                        href="index.php?c=paginas&m=gestion_usuarios">

                        <i class="bi bi-person-gear"></i>
                        Usuarios

                    </a>

                <?php endif; ?>

            <?php endif; ?>


            <!-- DOCUMENTOS -->

            <div class="mobile-menu-label">
                DOCUMENTOS
            </div>

            <a
                class="mobile-link <?= menuActivo('solicitud_vacaciones', $metodoActual) ?>"
                href="index.php?c=paginas&m=solicitud_vacaciones">

                <i class="bi bi-file-earmark-text"></i>
                Generar constancias

            </a>


            <!-- ENCUESTAS Y NORMAS -->

            <?php if ($userType <= 3): ?>

                <div class="mobile-menu-label">
                    ENCUESTAS Y NORMATIVIDAD
                </div>

                <a
                    class="mobile-link <?= menuActivo('clima_laboral', $metodoActual) ?>"
                    href="index.php?c=paginas&m=clima_laboral">

                    <i class="bi bi-clipboard-data"></i>
                    Clima laboral

                </a>

                <a
                    class="mobile-link <?= menuActivo('norma_035', $metodoActual) ?>"
                    href="index.php?c=paginas&m=norma_035">

                    <i class="bi bi-shield-check"></i>
                    Norma-035

                </a>

                <a
                    class="mobile-link <?= menuActivo('gestionar_norma_035', $metodoActual) ?>"
                    href="index.php?c=paginas&m=gestionar_norma_035">

                    <i class="bi bi-gear"></i>
                    Gestionar Norma-035

                </a>

            <?php endif; ?>


            <!-- FOOTER MÓVIL -->

            <div class="mobile-footer">

                <div class="mobile-version">

                    <span class="version-indicator"></span>

                    <span>Sistema actualizado</span>

                    <strong>
                        v<?= htmlspecialchars($versionSistema) ?>
                    </strong>

                </div>

                <a
                    href="index.php?c=paginas&m=logout"
                    class="mobile-logout">

                    <i class="bi bi-box-arrow-right"></i>

                    Cerrar sesión

                </a>

                <small>
                    RECAM LASER · Recursos Humanos
                </small>

            </div>

        </div>

    </div>

    <!-- ==================================================
     FIN HEADER

     NO CERRAR BODY NI HTML.
     El footer.php se encarga de ello.
================================================== -->