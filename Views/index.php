<!doctype html>
<html lang="es">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="<?php echo base_url; ?>Assets/css/bootstrap.min.css" rel="stylesheet">
    <!-- importamos para el calendar-->
    <link rel="stylesheet" href="<?= base_url; ?>Assets/fullcalendar-7.0.2/dist/skeleton.css">
    <link rel="stylesheet" href="<?= base_url; ?>Assets/fullcalendar-7.0.2/dist/themes/classic/theme.css">
    <link rel="stylesheet" href="<?= base_url; ?>Assets/fullcalendar-7.0.2/dist/themes/classic/palette.css">
    <link href="<?= base_url; ?>Assets/css/custom.css" rel="stylesheet">

    <title>MG Soluciones</title>
</head>
<!--metood de la ventana al darle click a una fecha-->

<body>
    <div class="container">
        <div id='calendar'> </div>
    </div>
    <div class="modal fade" id="myModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="myModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h5 class="modal-title" id="myModaltitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                    </button>
                </div>
                <form id="formulario">
                    <div class="modal-body">
                        <!--para el titulo-->
                        <div class="form-floating mb-3">
                            <input type="hidden" id="id" name="id">
                            <input type="text" class="form-control" id="title" name="title">
                            <label for="title" class="form-label">Evento</label>
                        </div>
                        <!--para la fecha-->
                        <div class="form-floating mb-3">
                            <input type="date" class="form-control" id="fecha" name="fecha">
                            <label for="fecha" class="form-label">Fecha</label>
                        </div>
                        <!--para la descripción-->
                        <div class="form-floating mb-3">
                            <input type="color" class="form-control" id="color" name="color">
                            <label for="color" class="form-label">color</label>
                        </div>
                        <!-- Participantes -->
                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="participante" name="participante">

                            <label for="participante" class="form-check-label">
                                ¿Tiene participantes?
                            </label>
                        </div>

                        <!-- Contenedor de participantes -->
                        <div id="datosParticipante" class="d-none">

                            <div id="listaParticipantes">

                                <!-- Participante 1 -->
                                <div class="participante-item border rounded p-3 mb-3">

                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <strong>Participante 1</strong>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <input type="email" class="form-control" name="correoParticipante[]"
                                            placeholder="Correo">

                                        <label>Correo del participante</label>
                                    </div>

                                    <div class="form-floating">
                                        <input type="tel" class="form-control" name="telefonoParticipante[]"
                                            placeholder="Teléfono">
                                        <label>Teléfono del participante</label>
                                    </div>
                                </div>
                            </div>

                            <button type="button" class="btn btn-outline-info btn-sm" id="btnAgregarParticipante">
                                + Agregar participante
                            </button>

                        </div>
                        <!-- Fin participantes -->

                        <!--metodo recordatorio-->
                        <!-- Recordatorio -->
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="recordatorio">

                            <label class="form-check-label" for="recordatorio">
                                Recordatorio PARA TI
                            </label>
                        </div>

                        <!-- Opciones del recordatorio -->
                        <div id="opcionesRecordatorio" class="d-none">

                            <!-- Correo -->
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="notificarCorreo"
                                    name="notificarCorreo">

                                <label class="form-check-label" for="notificarCorreo">
                                    Correo electrónico
                                </label>
                            </div>

                            <div id="campoCorreo" class="form-floating mb-3 d-none">
                                <input type="email" class="form-control" id="correo" name="correo">

                                <label for="correo">
                                    Correo electrónico
                                </label>
                            </div>

                            <!-- WhatsApp -->
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="notificarWhatsapp"
                                    name="notificarWhatsapp">

                                <label class="form-check-label" for="notificarWhatsapp">
                                    WhatsApp
                                </label>
                            </div>

                            <div id="campoWhatsapp" class="form-floating mb-3 d-none">
                                <input type="tel" class="form-control" id="telefono" name="telefono">

                                <label for="telefono">
                                    Número de WhatsApp
                                </label>
                            </div>
                            <!--personalizado-->
                            <!-- Cuándo enviar el recordatorio -->
                            <div id="opcionesTiempoRecordatorio" class="d-none">

                                <label for="tiempoRecordatorio" class="form-label">
                                    ¿Cuándo quieres recibir el recordatorio?
                                </label>

                                <select class="form-select" id="tiempoRecordatorio" name="tiempoRecordatorio">
                                    <option value="">Seleccionar...</option>
                                    <option value="15_minutos">15 minutos antes</option>
                                    <option value="30_minutos">30 minutos antes</option>
                                    <option value="1_hora">1 hora antes</option>
                                    <option value="2_horas">2 horas antes</option>
                                    <option value="1_dia">1 día antes</option>
                                    <option value="1_semana">1 semana antes</option>
                                    <option value="personalizado">Personalizado</option>
                                </select>

                            </div>

                            <!-- Recordatorio personalizado -->
                            <div id="recordatorioPersonalizado" class="d-none mt-3">

                                <div class="form-floating mb-3">
                                    <input type="date" class="form-control" id="fechaRecordatorio"
                                        name="fechaRecordatorio">

                                    <label for="fechaRecordatorio">
                                        Fecha del recordatorio
                                    </label>
                                </div>

                                <div class="form-floating mb-3">
                                    <input type="time" class="form-control" id="horaRecordatorio"
                                        name="horaRecordatorio">

                                    <label for="horaRecordatorio">
                                        Hora del recordatorio
                                    </label>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="modal-footer">
                        <!--aca estan los botones-->
                        <button class="btn btn-warning" type="button" data-bs-dismiss="modal"> Cancelar </button>
                        <button class="btn btn-danger" type="button" id="btnEliminar"> Eliminar </button>
                        <button class="btn btn-info" id="btnAccion" type="submit"> Registrar</button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <!--estilo del calendar-->
    <script src="<?= base_url; ?>Assets/fullcalendar-7.0.2/dist/fullcalendar.global.js"></script>
    <script src="<?= base_url; ?>Assets/fullcalendar-7.0.2/dist/themes/classic/global.js"></script>
    <script src="<?= base_url; ?>Assets/fullcalendar-7.0.2/dist/locales-all/global.js"></script>


    <!-- Bootstrap JS -->
    <script src="<?= base_url; ?>Assets/js/bootstrap.bundle.min.js"></script>
    <!--para alerta-->
    <script src="<?= base_url; ?>Assets/js/sweetalert2.all.min.js"></script>
    <script>
    const base_url = '<?= base_url; ?>';
    </script>

    <script src="<?= base_url; ?>Assets/js/app.js"></script>

</body>

</html>