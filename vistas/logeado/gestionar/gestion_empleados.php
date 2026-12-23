<link src="assets/css/empleados.css" rel="stylesheet" />
<script>
    //Funcionalidad al cargar la pagina
    $(document).ready(function () {
        $('#cont_estado').hide();
        $('#cont_f_estado').hide();
        $('#cont_f_razon').hide();
        $('#btn_edit_img').hide();
        $('#userTable').datagrid({
            onSelect: function (index, row) {
                console.log(row);
                // Deshabilitar y habilitar botón según el estado
                if (row.estado !== 'BAJA') {
                    $('#cont_estado').hide();
                    $('#cont_f_estado').hide();
                    $('#cont_f_razon').hide();
                    $('#editButton').linkbutton('enable');
                    $('#btn_generar_doc').menubutton('enable');
                    $('#contratoButton').linkbutton('enable');
                    $('#bajaButton').linkbutton('enable');
                } else {
                    console.log(row);
                    $('#cont_estado').show();
                    $('#cont_f_estado').show();
                    $('#cont_f_razon').show();
                    $('#editButton').linkbutton('disable');
                    $('#btn_generar_doc').menubutton('disable');
                    $('#contratoButton').linkbutton('disable');
                    $('#bajaButton').linkbutton('enable');
                    $('#chan_f_b').val(row.change_date);
                    $('#chan_f_rz').val(row.reason);
                }
                $('input[name="labelEmployeeNumberId"]').val(row.employee_number_id);
                $('input[name="labelName"]').val(row.name);
                $('input[name="labelHireDate"]').val(row.hire_date);
                $('select[name="labelGenre"]').val(row.genre_wname);
                $('#nss').val(row.nss);
                $('#curp').val(row.curp);
                $('#rfc').val(row.rfc);
                $('#nationality').val(row.nationality);
                $('#place_of_birth').val(row.place_of_birth);
                $('#marital_status').val(row.marital_status);
                $('#phone').val(row.phone);
                $('#address').val(row.address);
                $('#date_recam').val(row.date_recam);
                $('#type_recam').val(row.type_recam);
                $('#birth_date').val(row.birth_date);
                $('select[name="labelRole"]').val(row.role_wname);
                $('input[name="labelDepartment"]').val(row.department);
                $('input[name="labelSupervisor"]').val(row.supervisor);
                $('#editTYPE').val(row.id_type);
                $('#btn_edit_img').hide();
                if (row.url_img == '' || row.url_img == null) {
                    document.getElementById('preview-imagen').src = "assets/img/empleados/sin_imagen.png";
                } else {
                    document.getElementById('preview-imagen').src = row.url_img;
                }
            },
            onUnselect: function (index, row) {
                // Deshabilitar botones cuando se deselecciona la fila
                if (row.estado != 'BAJA') {
                    $('#editButton').linkbutton('enable');
                    $('#contratoButton').linkbutton('enable');
                    $('#bajaButton').linkbutton('enable');
                } else {
                    $('#editButton').linkbutton('disable');
                    $('#contratoButton').linkbutton('disable');
                    $('#bajaButton').linkbutton('enable');
                }

                $('input[name="labelName"]').prop("disabled", true);
                $('select[name="labelGenre"]').prop("disabled", true);
                $('select[name="labelRole"]').prop("disabled", true);
                $('input[name="vacationDays"]').prop("disabled", true);
                $('#editTYPE').prop("disabled", true);
                $('#editID').prop("disabled", true);
                $('#nss').prop("disabled", true);
                $('#curp').prop("disabled", true);
                $('#rfc').prop("disabled", true);
                $('#nationality').prop("disabled", true);
                $('#place_of_birth').prop("disabled", true);
                $('#marital_status').prop("disabled", true);
                $('#birth_date').prop("disabled", true);
                $('#phone').prop("disabled", true);
                $('#address').prop("disabled", true);
                $('#date_recam').prop("disabled", true);
                $('#type_recam').prop("disabled", true);
                $('#editarUsuario').attr('hidden', true);
            }
        });

        $.ajax({
            url: 'index.php?c=empleados&m=consultarEmpleados',
            type: 'POST',
            dataType: 'json',
            cache: false,
            success: function (respuesta) {
                if (respuesta.error === true) {
                    $.messager.alert('Error', respuesta.msg, 'error');
                } else {
                    $('#userTable').datagrid('loadData', respuesta.registros);
                    $('#userTable').datagrid('enableFilter');
                }
            }
        });

        $.ajax({
            url: 'index.php?c=empleados&m=consultarDepartamentos',
            type: 'POST',
            dataType: 'json',
            cache: false,
            success: function (respuesta) {
                if (respuesta.error) {
                    $.messager.alert('Error', respuesta.msg, 'error');
                } else {
                    $('#r_puesto').combobox({
                        data: respuesta.departamentos,
                        valueField: 'role_id',
                        textField: 'name',
                        panelHeight: 'auto'
                    });
                    // Vaciar el select y agregar opción por defecto
                    var select = $('#editRole');
                    select.empty();
                    // Iterar el arreglo y agregar cada opción
                    $.each(respuesta.departamentos, function (index, departamento) {
                        select.append('<option value="' + departamento.role_id + '">' + departamento.name + '</option>');
                    });

                    // Vaciar el select y agregar opción por defecto
                    var select = $('#puesto');
                    select.empty();
                    // Iterar el arreglo y agregar cada opción
                    $.each(respuesta.departamentos, function (index, departamento) {
                        select.append('<option value="' + departamento.role_id + '">' + departamento.name + '</option>');
                    });
                }
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", error);
            }
        });
        //FUNCIONALIDADES FECHAS REPORTES
        $('#r_fecha_inicio').datebox({
            onChange: function (newValue, oldValue) {
                const fechaFin = $('#r_fecha_fin').datebox('getValue');

                if (newValue && fechaFin) {
                    const inicio = new Date(newValue);
                    const fin = new Date(fechaFin);
                    if (inicio > fin) {
                        $.messager.alert('Validación', 'La fecha de inicio no puede ser mayor que la fecha final.', 'warning');
                        // Opcional: limpiar el campo que causó el error
                        $('#r_fecha_inicio').datebox('clear');
                    }
                }
            }
        });

        $('#r_fecha_fin').datebox({
            onChange: function (newValue, oldValue) {
                const fechaInicio = $('#r_fecha_inicio').datebox('getValue');
                if (newValue && fechaInicio) {
                    const fin = new Date(newValue);
                    const inicio = new Date(fechaInicio);
                    if (fin < inicio) {
                        $.messager.alert('Validación', 'La fecha final no puede ser menor que la fecha de inicio.', 'warning');
                        // Opcional: limpiar el campo que causó el error
                        $('#r_fecha_fin').datebox('clear');
                    }
                }
            }
        });

        document.getElementById('input-imagen').addEventListener('change', function (e) {
            const archivo = e.target.files[0];
            if (archivo) {
                const lector = new FileReader();
                lector.onload = function (event) {
                    document.getElementById('preview-imagen').src = event.target.result;
                }
                lector.readAsDataURL(archivo);
            }
        });

    });

    function newUser() {
        $('#crearUsuario').show();
        $('#userDialog').dialog('open').dialog('setTitle', 'Nuevo Empleado');
        $('#userForm').form('clear');
        $('#employee_number_id').val('');
    }

    function editUser() {
        $('input[name="labelName"]').prop("disabled", false);
        $('input[name="labelEmployeeNumberId"]').prop("disabled", false);
        $('select[name="labelGenre"]').prop("disabled", false);
        $('select[name="labelRole"]').prop("disabled", false);
        $('#nss').prop("disabled", false);
        $('#curp').prop("disabled", false);
        $('#rfc').prop("disabled", false);
        $('#birth_date').prop("disabled", false);
        $('#phone').prop("disabled", false);
        $('#address').prop("disabled", false);
        $('#date_recam').prop("disabled", false);
        $('#type_recam').prop("disabled", false);
        $('#fecha_nacimiento').prop("disabled", false);
        $('#telefono').prop("disabled", false);
        $('#direaccion').prop("disabled", false);
        $('#editTYPE').prop("disabled", false);
        $('#place_of_birth').prop("disabled", false);
        $('#marital_status').prop("disabled", false);
        $('#nationality').prop("disabled", false);
        $('#editarUsuario').removeAttr('hidden');
        $('#btn_edit_img').show();
    }

    function submitForm() {
        if ($('#userForm')[0].checkValidity()) {
            var userData = $('#userForm').serialize();
            $.messager.progress({
                title: 'Procesando...',
                msg: 'Por favor espere mientras se crea el usuario.'
            });

            $.ajax({
                url: 'index.php?c=empleados&m=crearEmpleado',
                type: 'POST',
                dataType: 'json',
                data: userData,
                cache: false,
                success: function (respuesta) {
                    $.messager.progress('close');
                    if (respuesta.error == true) {
                        $.messager.alert('Error', respuesta.msg, 'error');
                    } else {
                        if (respuesta.creado != false) {
                            // Encadena la llamada a consultarDatosExtraTABLA
                            consultarDatosExtraTABLA().done(function (respExtra) {
                                if (respExtra.error === true) {
                                    $.messager.alert('Error', respExtra.msg, 'error');
                                    return;
                                }
                                let hire_date_raw = $('#new_hire_date').val(); // formato: yyyy-mm-dd
                                let parts = hire_date_raw.split('-'); // [yyyy, mm, dd]
                                let hire_date = `${parts[2]}/${parts[1]}/${parts[0]}`;

                                var newRow = {
                                    employee_number_id: respuesta.datos['employee_number_id'],
                                    name: respuesta.datos['username'],
                                    genre_wname: $('#genero option:selected').val(),
                                    estado: 'ACTIVO',
                                    genero: $('#genero option:selected').text(),
                                    role_name: $('#puesto option:selected').text(),
                                    role_wname: $('#puesto option:selected').val(),
                                    nss: $('#new_nss').val(),
                                    curp: $('#new_curp').val(),
                                    rfc: $('#new_rfc').val(),
                                    birth_date: $('#new_birth_date').val(),
                                    phone: $('#new_phone').val(),
                                    address: $('#new_address').val(),
                                    date_recam: $('#date_recam').val(),
                                    id_type: $('#new_empresa').val(),
                                    type: $('#new_empresa option:selected').text(),
                                    type_recam: $('#new_type_recam').val(),
                                    // Usando los valores obtenidos en la función consultarDatosExtraTABLA:
                                    supervisor: respExtra.supervisorName,
                                    department: respExtra.departmentName,
                                    hire_date: hire_date
                                };

                                $('#userTable').datagrid('insertRow', {
                                    index: 0,
                                    row: newRow
                                });
                                $('#userDialog').dialog('close');
                                $.messager.alert('Se realizo la petición', 'Se creo el nuevo usuario!', 'info');
                            }).fail(function (jqXHR, textStatus, errorThrown) {
                                console.error("Error en consultarDatosExtraTABLA:", errorThrown);
                                $.messager.alert('Error', 'No se pudieron obtener los datos extra.', 'error');
                            });
                        } else {
                            $.messager.alert('Error', respuesta.msg, 'error');
                        }
                    }
                }
            });
        } else {
            document.getElementById('userForm').reportValidity();

            // Validación personalizada de campos clave
            const campos = [{
                id: 'new_nss',
                errorId: 'nssError'
            },
            {
                id: 'new_curp',
                errorId: 'curpError'
            },
            {
                id: 'new_rfc',
                errorId: 'rfcError'
            },
            {
                id: 'new_phone',
                errorId: 'phoneError'
            }
            ];

            campos.forEach(campo => {
                const input = document.getElementById(campo.id);
                const errorElem = document.getElementById(campo.errorId);

                if (!input.checkValidity()) {
                    errorElem.textContent = input.title;
                } else {
                    errorElem.textContent = '';
                }
            });
        }
    }

    function updateForm() {
        var row = $('#userTable').datagrid('getSelected');
        if (!row) {
            $.messager.alert('Error', 'Por favor selecciona un usuario para actualizar.', 'error');
            return;
        }

        // Validación básica
        var idType = $('#editTYPE').val();
        var employeeID = $('#editID').val();
        var name = $('#editName').val();
        var genre = $('#editGenre').val();
        var role = $('#editRole').val();

        if (!idType || !employeeID || !name || !genre || !role) {
            $.messager.alert('Error', 'Por favor completa todos los campos obligatorios.', 'error');
            return;
        }

        // Comparar si hubo cambios
        if (
            valoresIguales(row.id_type, idType) &&
            valoresIguales(row.employee_number_id, employeeID) &&
            valoresIguales(row.name, name) &&
            valoresIguales(row.genre_wname, genre) &&
            valoresIguales(row.role_wname, role) &&
            valoresIguales(row.nss, $('#nss').val()) &&
            valoresIguales(row.curp, $('#curp').val()) &&
            valoresIguales(row.rfc, $('#rfc').val()) &&
            valoresIguales(row.nationality, $('#nationality').val()) &&
            valoresIguales(row.place_of_birth, $('#place_of_birth').val()) &&
            valoresIguales(row.marital_status, $('#marital_status').val()) &&
            valoresIguales(row.birth_date, $('#birth_date').val()) &&
            valoresIguales(row.phone, $('#phone').val()) &&
            valoresIguales(row.address, $('#address').val()) &&
            valoresIguales(row.date_recam, $('#date_recam').val()) &&
            valoresIguales(row.type_recam, $('#type_recam').val()) &&
            !$('#input-imagen').val()
        ) {
            $.messager.alert('Info', 'No se detecta ningún cambio.', 'info');
            return;
        }

        const userId = row.employee_number_id;
        let type;
        switch (idType) {
            case "1":
                type = "RECAM";
                break;
            case "2":
                type = "RECAM - GPI";
                break;
            default:
                type = "GPI";
        }

        const index = $('#userTable').datagrid('getRowIndex', row);

        // Crear FormData para incluir imagen
        var formData = new FormData($('#editForm')[0]);
        formData.append('id', userId);

        const imagen = $('#input-imagen')[0].files[0];
        if (imagen) {
            formData.append('imagen', imagen);
        }

        $.ajax({
            url: 'index.php?c=empleados&m=editarEmpleado',
            type: 'POST',
            data: formData,
            processData: false, // Importante para FormData
            contentType: false,
            dataType: 'json',
            success: function (respuesta) {
                $.messager.progress('close');
                if (respuesta.error === true) {
                    $.messager.alert('Error', respuesta.msg, 'error');
                } else {
                    if (respuesta.cambio) {
                        // Actualizar tabla
                        var updatedData = {
                            employee_number_id: employeeID,
                            type: type,
                            id_type: idType,
                            name: name,
                            url_img: respuesta.url ? respuesta.url : row.url_img,
                            genero: $('#editGenre option:selected').text(),
                            role_name: $('#editRole option:selected').text(),
                            role_wname: role,
                            department: $('#editDepartment').val(),
                            supervisor: $('#editSupervisor').val(),
                            nss: $('#nss').val(),
                            curp: $('#curp').val(),
                            rfc: $('#rfc').val(),
                            nationality: $('#nationality').val(),
                            place_of_birth: $('#place_of_birth').val(),
                            marital_status: $('#marital_status').val(),
                            birth_date: $('#birth_date').val(),
                            phone: $('#phone').val(),
                            address: $('#address').val(),
                            date_recam: $('#date_recam').val(),
                            type_recam: $('#type_recam').val(),
                            update_date: new Date().toLocaleString('es-ES', {
                                year: 'numeric',
                                month: '2-digit',
                                day: '2-digit',
                                hour: '2-digit',
                                minute: '2-digit',
                                second: '2-digit'
                            }).replace(",", ""),
                            updated_by: respuesta.created_by
                        };

                        $('#userTable').datagrid('updateRow', {
                            index: index,
                            row: updatedData
                        });

                        // Bloquear campos
                        $('#editTYPE, input[name="labelName"], input[name="labelEmployeeNumberId"]').prop("disabled", true);
                        $('select[name="labelGenre"], select[name="labelRole"]').prop("disabled", true);
                        $('input[name="vacationDays"], #nss, #curp, #rfc, #nationality, #place_of_birth, #marital_status, #birth_date, #phone, #address, #date_recam,#type_recam').prop("disabled", true);
                        $('#editarUsuario').attr('hidden', true);
                        $('#btn_edit_img').hide();
                        $('#userDialog').dialog('close');
                        $.messager.alert('Petición realizada', '¡El usuario fue actualizado correctamente!', 'info');
                    } else {
                        $.messager.alert('Error', respuesta.msg, 'error');
                    }
                }
            },
            error: function () {
                $.messager.alert('Error', 'Hubo un problema al procesar la solicitud. Intenta nuevamente.', 'error');
            }
        });
    }

    function valoresIguales(a, b) {
        const va = (a === null || a === undefined) ? '' : a.toString().trim();
        const vb = (b === null || b === undefined) ? '' : b.toString().trim();
        return va === vb;
    }

function cambiarEstado() {
        var row = $('#userTable').datagrid('getSelected');
        if (!row) {
            $.messager.alert('Error', 'Selecciona un usuario.', 'error');
            return;
        }

        var index = $('#userTable').datagrid('getRowIndex', row);
        var cambio = (row.estado == 'ACTIVO') ? 'BAJA' : 'ACTIVO';
        var estado = (row.estado == 'ACTIVO') ? 0 : 1;
        var height_alert = 0;
        var $dialog;

        if (row.estado === 'BAJA') {
            $dialog = $('<div></div>').append(`
            <div style="padding:15px;">
                <label>Selecciona una opción:</label><br>
                <select id="opcionCambio" style="width:100%; margin-bottom:10px;">
                    <option value="ACTIVAR">ACTIVAR</option>
                    <option value="REINGRESO">REINGRESO</option>
                </select>
                <br>
                <label>Selecciona una fecha:</label><br>
                <input type="date" id="fechaCambio" style="width:100%; margin-top:5px;">
            </div>
        `);
            height_alert = 230;
        } else {
            $dialog = $('<div></div>').append(`
            <div style="padding:15px;">
                <label>Selecciona una fecha:</label><br>
                <input type="date" id="fechaCambio" style="width:100%; margin-top:5px;">
                <br><br>
                <label>Razón de la baja:</label><br>
                <textarea 
                    id="razonBaja" 
                    placeholder="Escribe el motivo de la baja..."
                    style="width:100%; height:70px; margin-top:5px; resize:none;"
                ></textarea>
            </div>
        `);
            height_alert = 310;
        }

        $dialog.dialog({
            modal: true,
            title: 'Cambio de estado',
            width: 350,
            height: height_alert,
            closed: false,
            cache: false,
            open: function() {
                // Establecer la fecha actual cuando se abre el diálogo
                var fechaActual = new Date().toISOString().split('T')[0];
                $('#fechaCambio').val(fechaActual);
            },
            buttons: [{
                text: 'Confirmar',
                handler: function() {
                    var fecha = $('#fechaCambio').val();
                    console.log('Fecha capturada:', fecha);

                    var opcion = null;
                    var razonBaja = null;
                    var estado;

                    if (row.estado === 'BAJA') {
                        opcion = $('#opcionCambio').val();
                        if (!opcion) {
                            $.messager.alert('Error', 'Por favor selecciona una opción.', 'error');
                            return;
                        }
                        if (opcion === 'REINGRESO') {
                            estado = 2;
                        } else if (opcion === 'ACTIVAR') {
                            estado = 1;
                        }
                    } else {
                        razonBaja = $('#razonBaja').val().trim();
                        console.log('razon cambio:', razonBaja);
                        if (!razonBaja) {
                            $.messager.alert('Error', 'Por favor escribe la razón de la baja.', 'error');
                            return;
                        }
                        estado = 0;
                    }

                    if (!fecha) {
                        $.messager.alert('Error', 'Por favor selecciona una fecha.', 'error');
                        return;
                    }

                    $.messager.confirm('Confirmación', 'Se cambiará el estado a ' + cambio + ' del usuario ' + row.name + '. ¿Está seguro?', function(r) {
                        if (r) {
                            var datos = {
                                employee_number_id: row.employee_number_id,
                                estado: estado,
                                fecha_cambio: fecha
                            };

                            if (razonBaja) {
                                datos.razon_baja = razonBaja;
                            }

                            $.ajax({
                                url: 'index.php?c=empleados&m=cambiarEstado',
                                type: 'POST',
                                dataType: 'json',
                                data: datos,
                                cache: false,
                                success: function(respuesta) {
                                    if (respuesta.error === true) {
                                        $.messager.alert('Error', respuesta.msg, 'error');
                                    } else if (respuesta.cambio) {
                                        var partes = fecha.split('-');
                                        var fechaFormateada = partes[2] + '/' + partes[1] + '/' + partes[0];
                                        var updatedData = {
                                            estado: cambio,
                                            update_date: new Date().toLocaleString('es-ES'),
                                            updated_by: respuesta.created_by,
                                            change_date: fechaFormateada,
                                            change_type: respuesta.id_updated.toUpperCase()
                                        };

                                        $('#userTable').datagrid('updateRow', {
                                            index: index,
                                            row: updatedData
                                        });

                                        if (estado == 1) {
                                            $('#cont_estado').hide();
                                            $('#cont_f_estado').hide();
                                            $('#cont_f_razon').hide();
                                            $('#editButton').linkbutton('enable');
                                            $('#contratoButton').linkbutton('enable');
                                        } else {
                                            $('#cont_estado').show();
                                            $('#chan_f_b').val(fechaFormateada);
                                            $('#cont_f_estado').show();
                                            $('#cont_f_razon').show();
                                            $('#editButton').linkbutton('disable');
                                            $('#contratoButton').linkbutton('disable');
                                        }

                                        $('input[name="labelName"]').prop("disabled", true);
                                        $('select[name="labelGenre"]').prop("disabled", true);
                                        $('select[name="labelRole"]').prop("disabled", true);
                                        $('input[name="vacationDays"]').prop("disabled", true);
                                        $('#editarUsuario').attr('hidden', true);
                                        $.messager.alert('Éxito', '¡El usuario cambió su estado a ' + cambio + '!', 'info');
                                    } else {
                                        $.messager.alert('Error', respuesta.msg, 'error');
                                    }
                                    $dialog.dialog('destroy');
                                },
                                error: function() {
                                    $.messager.alert('Error', 'Error en la petición AJAX', 'error');
                                    $dialog.dialog('destroy');
                                }
                            });
                        }
                    });
                }
            }, {
                text: 'Cancelar',
                handler: function() {
                    $dialog.dialog('destroy');
                }
            }]
        });
    }

    function consultarNombre() {
        $('#alerta').remove();
        var row = $('#userTable').datagrid('getSelected');
        var name_actu = '';
        if (row != null) {
            name_actu = row.name;
        }
        if ($('#username').val() != name_actu) {
            $.ajax({
                url: 'index.php?c=usuarios&m=validarNombre',
                type: 'POST',
                dataType: 'json',
                data: {
                    name: $('#username').val()
                },
                cache: false,
                success: function (respuesta) {

                    if (respuesta.error === true) {
                        $.messager.alert('Error', respuesta.msg, 'error');
                    } else {
                        if (respuesta.registros['total'] > 0) {
                            $('#crearUsuario').prop('disabled', true);
                            $('#label_nombre').after('<p id="alerta" style="color:red;font-size:13px">El nombre del usuario ya esta dado de alta.</p>');
                        } else {
                            $('#crearUsuario').prop('disabled', false);
                        }
                    }
                }
            });
        }
    }

    //COLORES DE CELDAS
    $(function () {
        var dg = $('#userTable');

        // Obtener opciones de columna y aplicar styler a 'estado'
        var estadoCol = dg.datagrid('getColumnOption', 'estado');
        estadoCol.styler = function (value, row, index) {
            if (value === 'ACTIVO') {
                return 'background-color: green; color: white; font-weight: bold;';
            } else if (value === 'BAJA') {
                return 'background-color: red; color: white; font-weight: bold;';
            }
            return '';
        };

        // Obtener opciones de columna y aplicar styler a 'type'
        var tipoCol = dg.datagrid('getColumnOption', 'type');
        tipoCol.styler = function (value, row, index) {
            if (value === 'GPI') {
                return 'background-color: #577bea; color: white; font-weight: bold;';
            } else if (value === 'RECAM') {
                return 'background-color: #f5b041; color: white; font-weight: bold;';
            } else if (value === 'RECAM - GPI') {
                return 'background-color: #cc25e3; color: white; font-weight: bold;';
            }
            return '';
        };


        var realizadoCol = dg.datagrid('getColumnOption', 'change_type');
        realizadoCol.styler = function (value, row, index) {
            if (value === 'ALTA') {
                return 'background-color: #2EF3BB; color: white; font-weight: bold;';
            } else if (value === 'BAJA') {
                return 'background-color: #F35A2E; color: white; font-weight: bold;';
            } else if (value === 'REINGRESO') {
                return 'background-color: #2E66F3; color: white; font-weight: bold;';
            }
            return '';
        };

        var cambioCol = dg.datagrid('getColumnOption', 'change_date');
        cambioCol.styler = function (value, row, index) {
            if (value != null) {
                return 'background-color: #7F4995; color: white; font-weight: bold;';
            }
            return '';
        };

        // Recargar para aplicar estilos
        dg.datagrid('reload');
    });


    function consultarDatosExtraTABLA() {
        // Obtiene el índice seleccionado
        var index = $('#puesto').val();
        // Retorna el objeto AJAX (Deferred)
        return $.ajax({
            url: 'index.php?c=empleados&m=consultarDatosExtra',
            type: 'POST',
            dataType: 'json',
            data: {
                index: index
            },
            cache: false
        });
    }

    function consultarDatosExtra() {
        // Obtiene el índice seleccionado
        var index = $('#editRole').val();
        $.ajax({
            url: 'index.php?c=empleados&m=consultarDatosExtra',
            type: 'POST',
            dataType: 'json',
            data: {
                index: index
            },
            cache: false,
            success: function (respuesta) {
                if (respuesta.error === true) {
                    alert('Error: ' + respuesta.msg);
                } else {
                    $('input[name="labelSupervisor"]').val(respuesta.supervisorName);
                    $('input[name="labelDepartment"]').val(respuesta.departmentName);
                }
            },
            error: function (xhr, status, error) {
                console.error("Error AJAX:", error);
            }
        });
    }

    function openModalReport() {
        $('#r_empresa').combobox('setValue', '');
        $('#r_genero').combobox('setValue', '');
        $('#r_puesto').combobox('setValue', '');
        $('#r_fecha_inicio').datebox('clear');
        $('#r_fecha_fin').datebox('clear');
        $('#modal_report').dialog('open'); // Abre la modal

    }

    function generarReporte() {
        const empresa = $('#r_empresa').combobox('getValue');
        const genero = $('#r_genero').combobox('getValue');
        const puesto = $('#r_puesto').textbox('getValue');
        const fechaInicio = $('#r_fecha_inicio').datebox('getValue');
        const fechaFin = $('#r_fecha_fin').datebox('getValue');
        const estado = $('#r_estado').textbox('getValue');

        if (!empresa && !genero && !puesto && !fechaInicio && !fechaFin && !estado) {
            $.messager.alert('Validación', 'Debes llenar al menos un campo para generar el reporte.', 'warning');
            return;
        }

        if ((fechaInicio && !fechaFin) || (!fechaInicio && fechaFin)) {
            $.messager.alert('Validación', 'Debes llenar ambas fechas de ingreso (inicio y fin).', 'warning');
            return;
        }

        $.ajax({
            url: 'index.php?c=empleados&m=generarReporte',
            type: 'POST',
            dataType: 'json',
            data: {
                empresa: empresa,
                genero: genero,
                puesto: puesto,
                fechaInicio: fechaInicio,
                fechaFin: fechaFin,
                estado: estado
            },
            cache: false,
            success: function (respuesta) {
                if (!respuesta || !respuesta.registros || respuesta.registros.length === 0) {
                    $.messager.alert('Info', 'No se encontraron datos para el reporte.', 'info');
                    return;
                }

                // Obtener fecha y hora actual para el nombre del archivo
                const ahora = new Date();
                const yyyy = ahora.getFullYear();
                const mm = String(ahora.getMonth() + 1).padStart(2, '0');
                const dd = String(ahora.getDate()).padStart(2, '0');
                const hh = String(ahora.getHours()).padStart(2, '0');
                const min = String(ahora.getMinutes()).padStart(2, '0');
                const ss = String(ahora.getSeconds()).padStart(2, '0');

                const nombreArchivo = `reporte_empleados_${yyyy}-${mm}-${dd}_${hh}-${min}-${ss}.xlsx`;

                // Crear hoja de cálculo y libro
                const worksheet = XLSX.utils.json_to_sheet(respuesta.registros);
                const workbook = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(workbook, worksheet, "Reporte");

                // Descargar archivo Excel con fecha/hora
                XLSX.writeFile(workbook, nombreArchivo);
            },
            error: function (xhr, status, error) {
                console.error("Error AJAX:", error);
            }
        });
    }


    function generarContrato(tipo) {
        const selectedUser = $('#userTable').datagrid('getSelected');

        if (!selectedUser) {
            $.messager.alert('Error', 'Por favor seleccione un usuario primero', 'error');
            return;
        }

        // Campos obligatorios a verificar
        const fieldNames = {
            'marital_status': 'Estado Civil',
            'place_of_birth': 'Lugar de Nacimiento',
            'nationality': 'Nacionalidad',
            'birth_date': 'Fecha de Nacimiento',
            'genre_wname': 'Género',
            'date_recam': 'Fecha de alta Recam',
            'address': 'Dirección'
        };

        // Verificar si faltan datos
        const missingFields = Object.keys(fieldNames)
            .filter(field => !selectedUser[field])
            .map(field => fieldNames[field]);

        if (missingFields.length > 0) {
            $.messager.alert('Datos incompletos',
                `El usuario no tiene los siguientes datos requeridos:<br><br>
             • ${missingFields.join('<br>• ')}<br><br>
             Complete esta información antes de generar el contrato.`,
                'error');
            return;
        }

        // Si todos los datos están completos, mostrar diálogo para salario
        $('#salarioInput').numberbox('clear');
        $('#actividadesInput').textbox('clear');
        $('#beneficiarioInput').textbox('clear');
        $('#generoInput').combobox('clear');
        if (tipo == 'Temporal') {
            $('#salarioDialog')
                .data('tipoContrato', 'Temporal')
                .dialog('open')
                .dialog('center')
                .dialog('setTitle', 'Contrato Temporal');
        } else {
            $('#salarioDialog')
                .data('tipoContrato', 'Permanente')
                .dialog('open')
                .dialog('center')
                .dialog('setTitle', 'Contrato Permanente');
        }
    }

    function modalAltaEmpleado() {
        const selectedUser = $('#userTable').datagrid('getSelected');

        if (!selectedUser) {
            $.messager.alert('Error', 'Por favor seleccione un usuario primero', 'error');
            return;
        }

        const fieldNames = {
            'name': 'Nombre del empleado',
            'date_recam': 'Fecha de alta Recam',
            'role_name': 'Puesto',
            'nss': 'Número de seguridad social',
            'rfc': 'RFC',
            'curp': 'CURP'
        };

        const missingFields = Object.keys(fieldNames)
            .filter(field => !selectedUser[field])
            .map(field => fieldNames[field]);

        if (missingFields.length > 0) {
            $.messager.alert('Datos incompletos',
                `El usuario no tiene los siguientes datos requeridos:<br><br>
             • ${missingFields.join('<br>• ')}<br><br>
             Complete esta información antes de generar el contrato.`,
                'error');
            return;
        }

        // Limpia campos
        $('#salarioBase').numberbox('clear');
        $('#salarioConvenido').numberbox('clear');
        $('#observacionesContrato').textbox('clear');

        // Muestra el diálogo
        $('#altaPersonalDialog').dialog('open');
    }

  function modalUsuarioMie() {
        const selectedUser = $('#userTable').datagrid('getSelected');

        if (!selectedUser) {
            $.messager.alert('Error', 'Por favor seleccione un usuario primero', 'error');
            return;
        }

        const fieldNames = {
            'name': 'Nombre del empleado',
            'role_name': 'Puesto',
            'nss': 'Número de seguridad social',
            'rfc': 'RFC',
            'curp': 'CURP'
        };

        const missingFields = Object.keys(fieldNames)
            .filter(field => !selectedUser[field])
            .map(field => fieldNames[field]);

        if (missingFields.length > 0) {
            $.messager.alert('Datos incompletos',
                `El usuario no tiene los siguientes datos requeridos:<br><br>
             • ${missingFields.join('<br>• ')}<br><br>
             Complete esta información antes de generar el contrato.`,
                'error');
            return;
        }

        $('#nombreEmpleado').textbox('setValue', selectedUser.name);
        $('#usuarioMIE').textbox('setValue', selectedUser.username);

        // Limpiar los campos que captura el usuario
        $('#passwordMIE').textbox('clear');
        $('#tipoSolicitud').combobox('setValue', 'crear');

        // Colocar la fecha actual
        $('#fechaEntrega').datebox('setValue', new Date().toLocaleDateString('es-MX'));

        // Muestra el diálogo
        $('#entregaCredencialesDialog').dialog('open');
    }

    function generarExpediente() {
        const selectedUser = $('#userTable').datagrid('getSelected');

        if (!selectedUser) {
            $.messager.alert('Error', 'Por favor seleccione un usuario primero', 'error');
            return;
        }

        // Limpia selección previa
        $('#expedienteForm')[0].reset();

        // Abre el diálogo
        $('#expedienteDialog').dialog('open');
    }
    function actualizarSalarioTexto(newValue) {
        if (!newValue || isNaN(newValue)) {
            $('#salarioTextoInput').textbox('setValue', '');
            return;
        }

        // Convertir el número a texto
        salarioTextoGenerado = convertirSalarioATexto(newValue);
        $('#salarioTextoInput').textbox('setValue', salarioTextoGenerado);
    }

    function convertirSalarioATexto(numero) {
        const entero = Math.floor(numero);
        const decimal = Math.round((numero - entero) * 100);

        let texto = NumeroALetras(entero);

        // Ajustes para gramática correcta
        texto = texto.replace(/^UN MIL/, 'MIL'); // Para 1000-1999
        texto = texto.replace(/UNO MIL/g, 'UN MIL'); // Para números como 21000

        return `${texto} PESOS ${decimal.toString().padStart(2, '0')}/100 M.N`;
    }

    function NumeroALetras(numero) {
        // Implementación completa
        const unidades = ['', 'UN', 'DOS', 'TRES', 'CUATRO', 'CINCO', 'SEIS', 'SIETE', 'OCHO', 'NUEVE'];
        const decenas = ['', 'DIEZ', 'VEINTE', 'TREINTA', 'CUARENTA', 'CINCUENTA', 'SESENTA', 'SETENTA', 'OCHENTA', 'NOVENTA'];
        const especiales = ['DIEZ', 'ONCE', 'DOCE', 'TRECE', 'CATORCE', 'QUINCE', 'DIECISEIS', 'DIECISIETE', 'DIECIOCHO', 'DIECINUEVE'];
        const centenas = ['CIEN', 'CIENTO', 'DOSCIENTOS', 'TRESCIENTOS', 'CUATROCIENTOS',
            'QUINIENTOS', 'SEISCIENTOS', 'SETECIENTOS', 'OCHOCIENTOS', 'NOVECIENTOS'
        ];

        let entero = Math.floor(numero);
        let letras = '';

        if (entero === 0) return 'CERO';

        // Manejo de miles
        if (entero >= 1000) {
            const miles = Math.floor(entero / 1000);
            const resto = entero % 1000;

            letras = (miles === 1 ? 'MIL' : NumeroALetras(miles) + ' MIL');
            if (resto > 0) {
                letras += ' ' + NumeroALetras(resto);
            }
            return letras;
        }

        // Manejo de centenas
        if (entero >= 100) {
            const centena = Math.floor(entero / 100);
            const resto = entero % 100;

            letras = centenas[centena];
            if (resto > 0) {
                letras += ' ' + NumeroALetras(resto);
            }
            return letras;
        }

        // Manejo de decenas
        if (entero >= 20) {
            const decena = Math.floor(entero / 10);
            const resto = entero % 10;

            letras = decenas[decena];
            if (resto > 0) {
                letras += ' Y ' + unidades[resto];
            }
            return letras;
        }

        // Números especiales (10-19)
        if (entero >= 10) {
            return especiales[entero - 10];
        }

        // Unidades (1-9)
        return unidades[entero];
    }

    // Verificar si la librería no está cargada
    if (typeof NumeroALetras === 'undefined') {
        window.NumeroALetras = NumeroALetras;
    }


    function confirmarSalario() {
        //Validar Datos
        var salario = $('#salarioInput').numberbox('getValue');
        var salarioTexto = $('#salarioTextoInput').textbox('getValue');
        var actividades = $('#actividadesInput').textbox('getValue');
        var txt_ajax = '';
        var beneficiario = $('#beneficiarioInput').textbox('getValue');
        var beneficiario_genero = $('#generoInput').combobox('getValue');
        if (!salario || !salarioTexto || !actividades || !beneficiario) {
            $.messager.alert('Error', 'Capturar la información obligatoria', 'error');
            return;
        }
        var listaActividades = actividades.split('\n')
            .filter(function (item) { return item.trim() !== ''; });
        //Recolectar todos los datos
        var row = $('#userTable').datagrid('getSelected');

        var tipoContrato = $('#salarioDialog').data('tipoContrato');
        if (tipoContrato == 'Permanente') {
            txt_ajax = 'generarContrato';
        } else {
            txt_ajax = 'generarContratoTemporal';
        }
        var datos = {
            id: row.employee_number_id,
            nombre: row.name,
            puesto: row.role_name,
            fecha_nacimiento: row.birth_date,
            genero: row.genero,
            origen: row.place_of_birth,
            nacionalidad: row.nationality,
            estado_civil: row.marital_status,
            direccion: row.address,
            rfc: row.rfc,
            curp: row.curp,
            nss: row.nss,
            salario: salario,
            texto_salario: salarioTexto,
            actividades: listaActividades,
            beneficiario: beneficiario,
            fecha_contrato: row.date_recam,
            beneficiario_genero: beneficiario_genero
        }

        $.messager.progress({
            title: 'Procesando...',
            msg: 'Por favor espere mientras se crea el documento.'
        });

        // Enviar datos por POST
        $.ajax({
            url: 'index.php?c=pdf&m=' + txt_ajax + '',
            method: 'POST',
            data: datos,
            xhrFields: {
                responseType: 'blob'
            },
            success: function (response) {
                $.messager.progress('close');

                // Crear un enlace temporal para descargar el PDF
                var blob = new Blob([response], {
                    type: 'application/pdf'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'contrato_' + row.name + '.pdf';
                link.click();
            },
            error: function (xhr, status, error) {
                // Ocultar loader
                ocultarLoader();

                console.error('Error generando PDF:', error);
                alert('Hubo un error al generar el PDF');
            }
        });
    }
    function generarAltaPersonal() {
        var salarioBase = $('#salarioBase').numberbox('getValue');
        var salarioConvenido = $('#salarioConvenido').numberbox('getValue');
        var observacionesContrato = $('#observacionesContrato').textbox('getValue');
        var fecha_contrato = $('#fechaInicioContrato').datebox('getValue');
        if (!salarioBase || !salarioConvenido) {
            $.messager.alert('Error', 'Capturar la información obligatoria', 'error');
            return;
        }
        var row = $('#userTable').datagrid('getSelected');
        var datos = {
            id: row.employee_number_id,
            nombre: row.name,
            date_recam: row.date_recam,
            puesto: row.role_name,
            rfc: row.rfc,
            curp: row.curp,
            nss: row.nss,
            salarioBase: salarioBase,
            salarioConvenido: salarioConvenido,
            observacionesContrato: observacionesContrato,
            fecha_contrato: fecha_contrato
        }

        $.messager.progress({
            title: 'Procesando...',
            msg: 'Por favor espere mientras se crea el documento.'
        });

        $.ajax({
            url: 'index.php?c=pdf&m=generarAltaPersonal',
            method: 'POST',
            data: datos,
            xhrFields: {
                responseType: 'blob'
            },
            success: function (response) {
                $.messager.progress('close');

                // Crear un enlace temporal para descargar el PDF
                var blob = new Blob([response], {
                    type: 'application/pdf'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'contrato_' + row.name + '.pdf';
                link.click();
                $('#salarioDialog').dialog('close');
            },
            error: function (xhr, status, error) {
                // Ocultar loader
                ocultarLoader();

                console.error('Error generando PDF:', error);
                alert('Hubo un error al generar el PDF');
            }
        });
    }

  function generarDocumentoEntregaMIE() {

        var tipoSolicitud = $('#tipoSolicitud').combobox('getValue');
        var usuarioMIE = $('#usuarioMIE').textbox('getValue');
        var password = $('#passwordMIE').textbox('getValue');
        var fechaEntrega = $('#fechaEntrega').datebox('getValue');

        if (!tipoSolicitud || !password || !fechaEntrega) {
            $.messager.alert(
                'Error',
                'Capture toda la información obligatoria.',
                'error'
            );
            return;
        }

        var row = $('#userTable').datagrid('getSelected');
 

        var datos = {
            id: row.employee_number_id,
            employee_number: row.employee_number,
            nombre: row.name,
            area: row.department,
            jefe_directo: row.supervisor,
            puesto: row.role_name,
            usuario: usuarioMIE,
            password: password,
            fecha_entrega: fechaEntrega,
            tipo_solicitud: tipoSolicitud
        };

        $.messager.progress({
            title: 'Procesando...',
            msg: 'Generando documento de entrega de credenciales...'
        });

        $.ajax({
            url: 'index.php?c=pdf&m=generarEntregaCredencialesMIE',
            type: 'POST',
            data: datos,
            xhrFields: {
                responseType: 'blob'
            },
            success: function(response) {

                $.messager.progress('close');

                var blob = new Blob([response], {
                    type: 'application/pdf'
                });

                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'Entrega_Credenciales_' + row.employee_number + '.pdf';
                link.click();

                $('#entregaCredencialesDialog').dialog('close');
            },
            error: function(xhr, status, error) {

                $.messager.progress('close');

                console.error(error);

                $.messager.alert(
                    'Error',
                    'Ocurrió un problema al generar el documento.',
                    'error'
                );
            }
        });
    }

    function generarExpedientePDF() {
        const selectedUser = $('#userTable').datagrid('getSelected');
        if (!selectedUser) {
            $.messager.alert('Error', 'Seleccione un usuario antes de generar el expediente.', 'error');
            return;
        }

        const fecha = $('#fechaExpediente').datebox('getValue');
        if (!fecha) {
            $.messager.alert('Error', 'Seleccione la fecha del expediente.', 'error');
            return;
        }

        const documentos = {};
        $('#expedienteForm input[name="docs"]').each(function () {
            const nombreDoc = $(this).val();
            documentos[nombreDoc] = $(this).is(':checked');
        });

        if (documentos.length === 0) {
            $.messager.alert('Error', 'Seleccione al menos un documento para generar el expediente.', 'error');
            return;
        }

        const datos = {
            id: selectedUser.employee_number_id,
            nombre: selectedUser.name,
            puesto: selectedUser.role_name,
            fecha_expediente: fecha,
            documentos: documentos
        };

        $.messager.progress({
            title: 'Procesando...',
            msg: 'Generando expediente, por favor espere.'
        });

        $.ajax({
            url: 'index.php?c=pdf&m=generarExpediente',
            method: 'POST',
            data: datos,
            xhrFields: { responseType: 'blob' },
            success: function (response) {
                $.messager.progress('close');
                const blob = new Blob([response], { type: 'application/pdf' });
                const link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'expediente_' + selectedUser.name + '.pdf';
                link.click();
                $('#expedienteDialog').dialog('close');
            },
            error: function (xhr, status, error) {
                $.messager.progress('close');
                console.error('Error generando expediente:', error);
                $.messager.alert('Error', 'Hubo un error al generar el expediente.', 'error');
            }
        });
    }
    function ocultarLoader() {
        $.messager.progress('close');
    }

</script>
<style>
    .btn-cerrar {
        background: #d9534f;
        color: white;
    }

    .btn-generar {
        background: #5cb85c;
        color: white;
    }
</style>

<body>
    <div class="container-fluid py-4">
        <!-- Tabla de usuarios -->
        <div class="row mb-4">
            <div class="col-12">
                <table id="userTable" class="easyui-datagrid w-100" title="Gestiónar empleados" style="height:360px;"
                    data-options="singleSelect:true,collapsible:true" toolbar="#toolbar">
                    <thead>
                        <tr>
                            <th data-options="field:'employee_number_id',width:100" align="center">Num Emp</th>
                            <th data-options="field:'name',width:280">Nombre</th>
                            <th data-options="field:'type',width:100" align="center">Empresa</th>
                            <th data-options="field:'estado',width:100" align="center">Estado</th>
                            <th data-options="field:'department',width:130" align="center">Departamento</th>
                            <th data-options="field:'role_name',width:240">Cargo</th>
                            <th data-options="field:'supervisor',width:280">Supervisor</th>
                            <th data-options="field:'hire_date',width:155" align="center">Fecha de alta</th>
                            <th data-options="field:'change_date',width:280" align="center">Cambio de estado</th>
                            <th data-options="field:'change_type',width:155" align="center">Realizado</th>
                            <th data-options="field:'role_wname',width:155" hidden></th>
                            <th data-options="field:'genre_wname',width:155" hidden></th>
                        </tr>
                    </thead>
                </table>

                <!-- Botones de la tabla -->
                <div id="toolbar" class="mt-2">
                    <?php if ($_SESSION['user_type'] != 3): ?>
                        <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-add" plain="true"
                            onclick="newUser()">Nuevo Empleado</a>
                        <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-remove" plain="true"
                            onclick="cambiarEstado()" id="bajaButton" disabled>Cambiar Estado</a>
                    <?php endif; ?>

                    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-print" plain="true"
                        onclick="openModalReport()">Generar Reporte</a>
                </div>
            </div>
        </div>

        <!-- Formulario de edición -->
        <div class="row">
            <div class="col-12">
                <form id="editForm">
                    <div class="card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0">Detalles del Empleado</h4>
                            <?php if ($_SESSION['user_type'] != 3): ?>
                                <div style="display: flex; gap: 10px;">
                                    <a href="javascript:void(0)" class="easyui-menubutton" id="btn_generar_doc"
                                        data-options="menu:'#menuGenerar'" iconCls="icon-print">
                                        Generar
                                    </a>
                                    <div id="menuGenerar" style="width:230px;">
                                        <div onclick="generarContrato('Temporal')">Generar Contrato Temporal</div>
                                        <div onclick="generarContrato('Permanente')">Generar Contrato Permanente</div>
                                        <div onclick="modalUsuarioMie()">Alta usuario MIE</div>
                                        <div onclick="generarExpediente()">Expediente</div>
                                        <div onclick="modalAltaEmpleado()">Alta de Personal</div>
                                    </div>
                                    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-edit" plain="true"
                                        onclick="editUser()" id="editButton" disabled>Editar Usuario</a>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="row mb-2">
                            <div class="col-md-2 text-center">
                                <img src="assets/img/empleados/sin_imagen.png" id="preview-imagen"
                                    style="width: 260px; height: 260px; object-fit: cover; border: 1px solid black;"
                                    class="mb-2 rounded" />


                                <!-- Botón con estilo Bootstrap -->
                                <label for="input-imagen" class="btn btn-primary btn-sm w-100" id="btn_edit_img">
                                    Subir Imagen
                                </label>
                                <input type="file" id="input-imagen" accept="image/*" style="display: none;" />
                            </div>


                            <div class="col-md-10">
                                <div class="row">
                                    <div class="col-md-1" id="cont_estado">
                                        <label>Estado</label>
                                        <input type="text" class="form-control" disabled value="BAJA"
                                            style="background-color: red;color:white">
                                    </div>
                                    <div class="col-md-2" id="cont_f_estado">
                                        <label>Fecha Baja</label>
                                        <input type="text" class="form-control" id="chan_f_b" disabled
                                            style="background-color: red;color:white">
                                    </div>
                                    <div class="col-md-9" id="cont_f_razon">
                                        <label>Razón baja</label>
                                        <input type="text" class="form-control" id="chan_f_rz" disabled
                                            style="background-color: red;color:white">
                                    </div>
                                    <div class="col-md-1">
                                        <label>Num Emp</label>
                                        <input type="text" class="form-control" id="editID" name="labelEmployeeNumberId"
                                            disabled>
                                    </div>
                                    <div class="col-md-1">
                                        <label>Empresa</label>
                                        <select id="editTYPE" name="labelType" class="form-control" disabled>
                                            <option value=""></option>
                                            <option value="0">GPI</option>
                                            <option value="1">RECAM</option>
                                            <option value="2">RECAM - GPI</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label>Nombre</label>
                                        <input type="text" class="form-control" id="editName" name="labelName" disabled>
                                    </div>
                                    <div class="col-md-2">
                                        <label>Fecha de ingreso</label>
                                        <input type="text" class="form-control" name="labelHireDate" readonly disabled>
                                    </div>
                                    <div class="col-md-2">
                                        <label>Género</label>
                                        <select id="editGenre" name="labelGenre" class="form-control" disabled>
                                            <option value=""></option>
                                            <option value="0">FEMENINO</option>
                                            <option value="1">MASCULINO</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label>NSS</label>
                                        <input type="text" class="form-control" id="nss" name="nss" disabled>
                                    </div>
                                    <div class="col-md-4">
                                        <label>CURP</label>
                                        <input type="text" class="form-control" id="curp" name="curp" disabled>
                                    </div>
                                    <div class="col-md-4">
                                        <label>RFC</label>
                                        <input type="text" class="form-control" id="rfc" name="rfc" disabled>
                                    </div>
                                    <div class="col-md-4" style="margin-top:0.5%;">
                                        <label>Nacionalidad</label>
                                        <input type="text" class="form-control" id="nationality" name="nationality"
                                            placeholder="País de origen" disabled>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="place_of_birth " class="form-label">Origen</label>
                                        <input type="text" class="form-control" id="place_of_birth"
                                            name="place_of_birth" placeholder="Ciudad de origen" disabled>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="marital_status " class="form-label">Estado Civil</label>
                                        <select class="form-select" id="marital_status" name="marital_status" disabled>
                                            <option value="" selected>Seleccione su estado civil</option>
                                            <option value="SOLTERO">SOLTERO/A</option>
                                            <option value="CASADO">CASADO/A</option>
                                            <option value="DIVORCIADO">DIVORCIADO/A</option>
                                            <option value="VIUDO">VIUDO/A</option>
                                            <option value="SEPARADO">SEPARADO/A</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <hr>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Fecha de nacimiento</label>
                                        <input type="date" class="form-control" id="birth_date" name="birth_date"
                                            disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Teléfono</label>
                                        <input type="number" class="form-control" id="phone" name="phone" disabled>
                                    </div>
                                    <div class="col-md-12">
                                        <label>Dirección</label>
                                        <input type="text" class="form-control" id="address" name="address" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <h5>Información laboral</h5>
                        </div>
                        <hr>

                        <div class="row mb-2">
                            <div class="col-md-2">
                                <label for="type_recam">Tipo Cliente</label>
                                <select class="form-control" id="type_recam" name="type_recam" disabled>
                                    <option value="">Seleccione una opción</option>
                                    <option value="1">Administrativo</option>
                                    <option value="2">Operativo</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>Alta Recam</label>
                                <input type="date" class="form-control" id="date_recam" name="date_recam" disabled>
                            </div>
                            <div class="col-md-4">
                                <label>Puesto del empleado</label>
                                <select id="editRole" name="labelRole" class="form-control"
                                    onchange="consultarDatosExtra()" disabled></select>
                            </div>
                            <div class="col-md-4">
                                <label>Departamento</label>
                                <input type="text" class="form-control" id="editDepartment" name="labelDepartment"
                                    disabled>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label>Supervisor</label>
                            <input type="text" class="form-control" id="editSupervisor" name="labelSupervisor" disabled>
                        </div>

                        <hr>

                        <div class="mt-4">
                            <button type="button" class="btn btn-warning w-100" id="editarUsuario"
                                onclick="updateForm()" hidden>Editar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>

<!--MODAL-->
<div id="userDialog" class="easyui-dialog" title="Crear Empleado" style="width:800px;height:auto;padding:10px"
    closed="true" buttons="#dlg-buttons">
    <form id="userForm" method="post">
        <!-- ... dentro del <form> ... -->
        <div class="row">
            <div class="col-md-6 py-2">
                <label for="new_hire_date">Fecha de ingreso:</label>
                <input id="new_hire_date" name="new_hire_date" type="date" class="form-control" required>
            </div>
            <div class="col-md-6 py-2">
                <label for="employee_number_id">Número de empleado:</label>
                <input id="employee_number_id" name="employee_number_id" type="number" class="form-control"
                    placeholder="Ej. 12345" required>
            </div>
            <div class="col-md-6 py-2">
                <label for="new_empresa">Empresa</label>
                <select id="new_empresa" name="new_empresa" class="form-control" required>
                    <option value="0">GPI</option>
                    <option value="1">RECAM</option>
                    <option value="2">RECAM - GPI</option>
                </select>
            </div>
            <div class="col-md-6 py-2">
                <label for="new_type_recam">Tipo Cliente</label>
                <select class="form-control" id="new_type_recam" name="new_type_recam" required>
                    <option value="1">Administrativo</option>
                    <option value="2">Operativo</option>
                </select>
            </div>
            <div class="col-md-6 py-2">
                <label for="username">Nombre:</label>
                <input id="username" name="username" type="text" class="form-control" placeholder="Nombre completo"
                    required>
            </div>
            <div class="col-md-6 py-2">
                <label for="genero">Género:</label>
                <select id="genero" name="genero" class="form-control">
                    <option value="0">Femenino</option>
                    <option value="1">Masculino</option>
                </select>
            </div>
            <div class="col-md-6 py-2">
                <label for="puesto">Puesto:</label>
                <select id="puesto" name="puesto" class="form-control">
                    <option value="">Seleccione un puesto</option>
                </select>
            </div>
            <div class="col-md-6 py-2">
                <label for="new_nss">NSS:</label>
                <input id="new_nss" name="new_nss" type="text" class="form-control" pattern="^\d{11}$" maxlength="11"
                    minlength="11" placeholder="11 dígitos" title="Debe contener exactamente 11 dígitos numéricos">
                <small id="nssError" class="text-danger"></small>
            </div>
            <div class="col-md-6 py-2">
                <label for="new_curp">CURP:</label>
                <input id="new_curp" name="new_curp" type="text" class="form-control" pattern="^[a-zA-Z0-9]{18}$"
                    maxlength="18" placeholder="18 caracteres alfanuméricos"
                    title="CURP inválida. Debe tener 18 caracteres alfanuméricos según el formato oficial">
                <small id="curpError" class="text-danger"></small>
            </div>
            <div class="col-md-6 py-2">
                <label for="new_rfc">RFC:</label>
                <input id="new_rfc" name="new_rfc" type="text" class="form-control" pattern="^[a-zA-Z0-9]{13}$"
                    maxlength="13" placeholder="13 caracteres alfanuméricos"
                    title="RFC inválido. Debe tener 12 o 13 caracteres con el formato correcto">
                <small id="rfcError" class="text-danger"></small>
            </div>
            <div class="col-md-6 py-2">
                <label for="new_birth_date">Fecha de nacimiento:</label>
                <input id="new_birth_date" name="new_birth_date" type="date" class="form-control">
            </div>
            <div class="col-md-6 py-2">
                <label for="new_phone">Teléfono:</label>
                <input id="new_phone" name="new_phone" type="tel" class="form-control" pattern="^\d{10}$" maxlength="10"
                    minlength="10" placeholder="10 dígitos numéricos"
                    title="Debe contener exactamente 10 dígitos numéricos">
                <small id="phoneError" class="text-danger"></small>
            </div>
            <div class="col-md-12 py-2">
                <label for="new_address">Dirección:</label>
                <textarea id="new_address" name="new_address" class="form-control" rows="2"
                    placeholder="Calle, número, colonia, ciudad..."></textarea>
            </div>
        </div>

    </form>
</div>
<!-- Botones del modal -->
<div id="dlg-buttons">
    <button type="button" class="btn btn-success" id="crearUsuario" onclick="submitForm()">Crear</button>
    <button type="button" class="btn btn-danger" onclick="$('#userDialog').dialog('close')">Cancelar</button>
</div>

<!-- MODAL REPORTES -->
<div id="modal_report" class="easyui-dialog" title="Reporte de Empleados" style="width:500px;height:auto;padding:10px"
    closed="true" modal="true" buttons="#dlg-buttons">

    <form id="formReporte" method="post" style="display: flex; flex-direction: column; gap: 10px;">
        <!-- Empresa -->
        <div class="row" style="width: 100%;">
            <div class="col-md-6">
                <label for="r_estado">Estado:</label>
                <select id="r_estado" name="r_estado" class="easyui-combobox form-control" style="width:100%"
                    editable="false" panelHeight="auto">
                    <option value="1">ACTIVO</option>
                    <option value="0">BAJA</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="empresa">Empresa:</label>
                <select id="r_empresa" name="empresa" class="easyui-combobox form-control" style="width:100%"
                    editable="false" panelHeight="auto">
                    <option value="">-- Selecciona una empresa --</option>
                    <option value="0">GPI</option>
                    <option value="1">RECAM</option>
                    <option value="2">RECAM - GPI</option>
                </select>
            </div>
        </div>

        <!-- Rango de fechas de ingreso -->
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-weight: bold;">Fecha de ingreso:</label>
            <div style="display: flex; gap: 10px; align-items: center;">
                <label for="fecha_inicio">Inicio:</label>
                <input id="r_fecha_inicio" name="fecha_inicio" class="easyui-datebox" style="width:45%">
                <label for="fecha_fin">Fin:</label>
                <input id="r_fecha_fin" name="fecha_fin" class="easyui-datebox" style="width:45%">
            </div>
        </div>

        <!-- Género -->
        <div>
            <label for="genero">Género:</label>
            <select id="r_genero" name="genero" class="easyui-combobox" style="width:100%" editable="false"
                panelHeight="auto">
                <option value="">-- Selecciona género --</option>
                <option value="M">Masculino</option>
                <option value="F">Femenino</option>
                <option value="O">Otro</option>
            </select>
        </div>

        <!-- Puesto -->
        <div>
            <label for="puesto">Puesto:</label>
            <select id="r_puesto" name="puesto" class="easyui-combobox" editable="false" style="width:100%"></select>
        </div>
    </form>
</div>

<div id="dlg-buttons">
    <a href="javascript:void(0)" class="easyui-linkbutton btn-generar" onclick="generarReporte()">Generar</a>
    <a href="javascript:void(0)" class="easyui-linkbutton btn-cerrar"
        onclick="$('#modal_report').dialog('close')">Cerrar</a>
</div>


<!-- Diálogo para capturar salario -->
<div id="salarioDialog" class="easyui-dialog" title="Generara Contrato" style="width:550px;padding:20px"
    data-options="closed:true,modal:true,buttons:'#salarioDialog-buttons'">
    <div style="margin-bottom:15px">
        <label>Salario mensual ($):</label>
        <input id="salarioInput" class="easyui-numberbox" data-options="
            precision:2,
            decimalSeparator:'.',
            groupSeparator:',',
            prefix:'$ ',
            required:true,
            onChange: actualizarSalarioTexto" style="width:200px">
    </div>
    <div style="margin-bottom:15px">
        <label>Salario en texto:</label>
        <input id="salarioTextoInput" class="easyui-textbox" data-options="multiline:true,editable:true"
            style="width:100%;height:80px">
    </div>
    <div style="color:#666;font-size:11px">
        <i>* Revise el texto del salario y realice ajustes si es necesario</i>
    </div>
    <br>
    <div style="margin-bottom:15px">
        <label>Actividades del empleado (una por línea):</label>
        <input id="actividadesInput" class="easyui-textbox"
            data-options="required:true,multiline:true,prompt:'Ingrese cada actividad en una línea separada...'"
            style="width:100%;height:100px">
    </div>


    <div style="margin-bottom:15px">
        <label>Beneficiario Género:</label>
        <input id="generoInput" class="easyui-combobox" name="genero" data-options="
            valueField: 'value',
            textField: 'label',
            editable: false,
            required: true,
            prompt:'Seleccione género',
            panelHeight: 70,
            data: [
                {label: 'Hombre', value: 'H'},
                {label: 'Mujer', value: 'M'}
            ]
        " style="width:100%">
    </div>

    <div style="margin-bottom:15px">
        <label>Beneficiario (nombre completo):</label>
        <input id="beneficiarioInput" class="easyui-textbox"
            data-options="required:true,multiline:true,prompt:'Nombre completo del beneficiario'"
            style="width:100%;height:100px">
    </div>


    <div style="color:#666;font-size:11px">
        <i>* Revise toda la información y realice ajustes si es necesario</i>
    </div>
</div>
<div id="salarioDialog-buttons">
    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-ok" onclick="confirmarSalario()">Generar
        Contrato</a>
    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel"
        onclick="$('#salarioDialog').dialog('close')">Cancelar</a>
</div>

<div id="altaPersonalDialog" class="easyui-dialog" title="Datos del Contrato" style="width:450px;padding:20px"
    data-options="closed:true,modal:true,buttons:'#altaPersonalDialog-buttons'">

    <div style="margin-bottom:15px">
        <label>Fecha de inicio de contrato:</label>
        <input id="fechaInicioContrato" class="easyui-datebox" data-options="required:true,editable:false"
            style="width:100%">
    </div>

    <div style="margin-bottom:15px">
        <label>Salario base mensual ($):</label>
        <input id="salarioBase" class="easyui-numberbox"
            data-options="precision:2,decimalSeparator:'.',groupSeparator:',',prefix:'$ ',required:true"
            style="width:100%">
    </div>

    <div style="margin-bottom:15px">
        <label>Salario diario ($):</label>
        <input id="salarioConvenido" class="easyui-numberbox"
            data-options="precision:2,decimalSeparator:'.',groupSeparator:',',prefix:'$ ',required:true"
            style="width:100%">
    </div>

    <div style="margin-bottom:15px">
        <label>Observaciones del contrato:</label>
        <input id="observacionesContrato" class="easyui-textbox"
            data-options="multiline:true,prompt:'Escriba aquí cualquier observación adicional...'"
            style="width:100%;height:100px">
    </div>
</div>

<div id="altaPersonalDialog-buttons">
    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-ok"
        onclick="generarAltaPersonal()">Confirmar</a>
    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel"
        onclick="$('#altaPersonalDialog').dialog('close')">Cancelar</a>
</div>
<!-- Modal para crear usuario MIE -->
<div id="entregaCredencialesDialog" class="easyui-dialog"
    title="Generación de Documento de Entrega de Usuario y Contraseña"
    style="width:500px;padding:20px"
    data-options="closed:true,modal:true,buttons:'#entregaCredencialesDialog-buttons'">

    <div style="margin-bottom:15px">
        <label>Nombre del empleado:</label>
        <input id="nombreEmpleado" class="easyui-textbox"
            data-options="required:true"
            style="width:100%">
    </div>

    <div style="margin-bottom:15px">
        <label>Usuario MIE:</label>
        <input id="usuarioMIE" class="easyui-textbox"
            data-options="required:true"
            style="width:100%">
    </div>

    <div style="margin-bottom:15px">
        <label>Contraseña:</label>
        <input id="passwordMIE" class="easyui-textbox"
            data-options="required:true"
            style="width:100%">
    </div>

    <div style="margin-bottom:15px">
        <label>Fecha de entrega:</label>
        <input id="fechaEntrega" class="easyui-datebox"
            data-options="required:true,editable:false"
            style="width:100%">
    </div>

    <div style="margin-bottom:15px">
        <label>Tipo de solicitud:</label>
        <select id="tipoSolicitud" class="easyui-combobox"
            data-options="
            required:true,
            editable:false,
            panelHeight:'auto',
            valueField:'value',
            textField:'text',
            data:[
                {value:'crear', text:'Crear usuario'},
                {value:'modificar', text:'Modificar usuario'}
            ]"
            style="width:100%">
        </select>
    </div>

</div>

<div id="entregaCredencialesDialog-buttons">
    <a href="javascript:void(0)"
        class="easyui-linkbutton"
        iconCls="icon-ok"
        onclick="generarDocumentoEntregaMIE()">
        Generar Documento
    </a>

    <a href="javascript:void(0)"
        class="easyui-linkbutton"
        iconCls="icon-cancel"
        onclick="$('#entregaCredencialesDialog').dialog('close')">
        Cancelar
    </a>
</div>
<!-- Modal EXPEDIENTE -->
<div id="expedienteDialog" class="easyui-dialog" title="Generar Expediente"
    style="width:400px;padding:10px;height:540px;" data-options="modal:true,closed:true,buttons:'#expedienteButtons'">
    <form id="expedienteForm">
        <label for="fechaExpediente">Fecha:</label>
        <input id="fechaExpediente" name="fecha" class="easyui-datebox" style="width:100%;" required>

        <h4>Seleccione los documentos:</h4>
        <div style="max-height:100%;overflow-y:auto;">
            <label><input type="checkbox" name="docs" value="Requisición de personal"> Requisición de
                personal</label><br>
            <label><input type="checkbox" name="docs" value="Solicitud de empleo / Currículum Vitae"> Solicitud de
                empleo / Currículum Vitae</label><br>
            <label><input type="checkbox" name="docs" value="Acta de nacimiento"> Acta de nacimiento</label><br>
            <label><input type="checkbox" name="docs" value="Credencial de elector IFE"> Credencial de elector
                IFE</label><br>
            <label><input type="checkbox" name="docs" value="Registro federal de contribuyentes (RFC)"> Registro federal
                de contribuyentes (RFC)</label><br>
            <label><input type="checkbox" name="docs" value="Clave única de registro poblacional (CURP)">
                CURP</label><br>
            <label><input type="checkbox" name="docs" value="Número de seguro social"> Número de seguro
                social</label><br>
            <label><input type="checkbox" name="docs" value="Aviso de retención de INFONAVIT"> Aviso de retención
                INFONAVIT</label><br>
            <label><input type="checkbox" name="docs" value="Comprobante de domicilio"> Comprobante de
                domicilio</label><br>
            <label><input type="checkbox" name="docs" value="Comprobante de estudios"> Comprobante de
                estudios</label><br>
            <label><input type="checkbox" name="docs" value="Carta de recomendación"> Carta de recomendación</label><br>
            <label><input type="checkbox" name="docs" value="Licencia de conducir"> Licencia de conducir</label><br>
            <label><input type="checkbox" name="docs" value="Constancia IMSS"> Constancia movimientos afiliatorios
                IMSS</label><br>
            <label><input type="checkbox" name="docs" value="Contrato Individual de Trabajo"> Contrato Individual de
                Trabajo</label><br>
            <label><input type="checkbox" name="docs" value="Descripción de puesto"> Descripción de puesto</label><br>
            <label><input type="checkbox" name="docs" value="Carta renuncia"> Carta renuncia</label><br>
        </div>
    </form>
</div>

<!-- Botones del modal -->
<div id="expedienteButtons">
    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-save"
        onclick="generarExpedientePDF()">Generar</a>
    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel"
        onclick="$('#expedienteDialog').dialog('close')">Cancelar</a>
</div>