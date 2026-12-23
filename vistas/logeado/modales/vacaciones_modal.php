<div class="modal fade" id="miModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #000;">
                <h5 id="title_modal_vc" class="modal-title">Vacaciones por día de la semana</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3">
                <div class="semana-horizontal">
                    <!-- Lunes -->
                    <div class="dia-semana shadow-sm">
                        <div class="dia-nombre bg-primary text-white p-2 rounded-top">LUNES <span class="fecha-dia" id="fecha-lunes"></span></div>
                        <div class="empleados-lista p-2 bg-light rounded-bottom" id="lunes-lista">
                            <!-- Se llena con JS -->
                            <div class="text-muted text-center py-2">No hay vacaciones programadas</div>
                        </div>
                    </div>

                    <!-- Martes -->
                    <div class="dia-semana shadow-sm">
                        <div class="dia-nombre bg-primary text-white p-2 rounded-top">MARTES <span class="fecha-dia" id="fecha-martes"></span></div>
                        <div class="empleados-lista p-2 bg-light rounded-bottom" id="martes-lista">
                            <!-- Se llena con JS -->
                            <div class="text-muted text-center py-2">No hay vacaciones programadas</div>
                        </div>
                    </div>

                    <!-- Miércoles -->
                    <div class="dia-semana shadow-sm">
                        <div class="dia-nombre bg-primary text-white p-2 rounded-top">MIÉRCOLES <span class="fecha-dia" id="fecha-miercoles"></span></div>
                        <div class="empleados-lista p-2 bg-light rounded-bottom" id="miercoles-lista">
                            <!-- Se llena con JS -->
                            <div class="text-muted text-center py-2">No hay vacaciones programadas</div>
                        </div>
                    </div>

                    <!-- Jueves -->
                    <div class="dia-semana shadow-sm">
                        <div class="dia-nombre bg-primary text-white p-2 rounded-top">JUEVES <span class="fecha-dia" id="fecha-jueves"></span></div>
                        <div class="empleados-lista p-2 bg-light rounded-bottom" id="jueves-lista">
                            <!-- Se llena con JS -->
                            <div class="text-muted text-center py-2">No hay vacaciones programadas</div>
                        </div>
                    </div>

                    <!-- Viernes -->
                    <div class="dia-semana shadow-sm">
                        <div class="dia-nombre bg-primary text-white p-2 rounded-top">VIERNES <span class="fecha-dia" id="fecha-viernes"></span></div>
                        <div class="empleados-lista p-2 bg-light rounded-bottom" id="viernes-lista">
                            <!-- Se llena con JS -->
                            <div class="text-muted text-center py-2">No hay vacaciones programadas</div>
                        </div>
                    </div>

                    <!-- Sábado -->
                    <div class="dia-semana shadow-sm">
                        <div class="dia-nombre bg-primary text-white p-2 rounded-top">SÁBADO <span class="fecha-dia" id="fecha-sabado"></span></div>
                        <div class="empleados-lista p-2 bg-light rounded-bottom" id="sabado-lista">
                            <!-- Se llena con JS -->
                            <div class="text-muted text-center py-2">No hay vacaciones programadas</div>
                        </div>
                    </div>

                    <!-- Domingo -->
                    <div class="dia-semana shadow-sm" style="display:none">
                        <div class="dia-nombre bg-primary text-white p-2 rounded-top">DOMINGO</div>
                        <div class="empleados-lista p-2 bg-light rounded-bottom" id="domingo-lista">
                            <!-- Se llena con JS -->
                            <div class="text-muted text-center py-2">No hay vacaciones programadas</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" onclick="verificacionSolicitudVacaciones()" class="btn btn-primary">Generar</button>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<style>
    .semana-horizontal {
        display: flex;
        gap: 12px;
        overflow-x: auto;
        padding: 5px 3px 15px 3px;
    }

    .dia-semana {
        min-width: 160px;
        flex: 1;
        border-radius: 8px;
        transition: transform 0.2s;
    }

    .dia-semana:hover {
        transform: translateY(-3px);
    }

    .dia-nombre {
        text-align: center;
        font-weight: 600;
        letter-spacing: 0.5px;
        font-size: 0.95rem;
    }

    .empleados-lista {
        min-height: 150px;
        border: 1px solid #e9ecef;
        border-top: none;
    }

    .empleado-badge {
        display: block;
        background-color: #e3f2fd;
        color: #1565c0;
        padding: 6px 10px;
        border-radius: 16px;
        margin-bottom: 6px;
        font-size: 0.60rem;
        border: 1px solid #bbdefb;
        transition: all 0.2s;
    }

    .empleado-badge:hover {
        background-color: #bbdefb;
        transform: translateX(2px);
    }

    /* Scroll personalizado */
    .semana-horizontal::-webkit-scrollbar {
        height: 8px;
    }

    .semana-horizontal::-webkit-scrollbar-track {
        background: #f8f9fa;
        border-radius: 4px;
    }

    .semana-horizontal::-webkit-scrollbar-thumb {
        background: #adb5bd;
        border-radius: 4px;
    }

    .semana-horizontal::-webkit-scrollbar-thumb:hover {
        background: #6c757d;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .dia-semana {
            min-width: 140px;
        }
    }
</style>