<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require_once __DIR__ . '/../vendor/autoload.php';
class Home extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }
    public function index()
    {
        $this->views->getView($this, 'index');
    }

    public function procesarRecordatorios()
    {
        $recordatorios = $this->model->obtenerRecordatoriosPendientes();

        $enviados = 0;
        $errores = 0;

        foreach ($recordatorios as $recordatorio) {
            $participantes = $this->model->listarParticipantes(
                $recordatorio['id']
            );
            $resultado = $this->enviarCorreo(
                $recordatorio['correo'],
                $participantes,
                $recordatorio['title'],
                $recordatorio['fecha'],
                $recordatorio['tiempo_recordatorio'],
                $recordatorio['fecha_recordatorio'],
                $recordatorio['hora_recordatorio']
            );

            if ($resultado === true) {

                $this->model->marcarRecordatorioEnviado(
                    $recordatorio['id']
                );

                $enviados++;

            } else {

                $errores++;

                echo json_encode([
                    'estado' => false,
                    'msg' => 'No se pudo enviar el correo',
                    'error' => $resultado
                ], JSON_UNESCAPED_UNICODE);

                die();
            }
        }

        echo json_encode([
            'estado' => true,
            'procesados' => count($recordatorios),
            'enviados' => $enviados,
            'errores' => $errores
        ], JSON_UNESCAPED_UNICODE);

        die();
    }

    private function calcularFechaEnvio(
        $fecha,
        $tiempoRecordatorio,
        $fechaRecordatorio,
        $horaRecordatorio
    ) {
        // Si no hay recordatorio
        if (empty($tiempoRecordatorio)) {
            return null;
        }

        // Recordatorio personalizado
        if ($tiempoRecordatorio === 'personalizado') {

            if (empty($fechaRecordatorio) || empty($horaRecordatorio)) {
                return null;
            }

            return $fechaRecordatorio . ' ' . $horaRecordatorio . ':00';
        }

        // Como todavía tu evento solamente tiene fecha,
        // lo tomamos a las 00:00:00
        $fechaEvento = new DateTime($fecha . ' 00:00:00');

        switch ($tiempoRecordatorio) {

            case '15_minutos':
                $fechaEvento->modify('-15 minutes');
                break;

            case '30_minutos':
                $fechaEvento->modify('-30 minutes');
                break;

            case '1_hora':
                $fechaEvento->modify('-1 hour');
                break;

            case '2_horas':
                $fechaEvento->modify('-2 hours');
                break;

            case '1_dia':
                $fechaEvento->modify('-1 day');
                break;

            case '1_semana':
                $fechaEvento->modify('-1 week');
                break;

            default:
                return null;
        }

        return $fechaEvento->format('Y-m-d H:i:s');
    }
    //metodoo registrar
    public function registrar()
    {
        if (empty($_POST['title']) || empty($_POST['fecha']) || empty($_POST['color'])) {
            $mensaje = array('msg' => 'Todos los campos son requeridos', 'estado' => false, 'tipo' => 'warning');
        } else {
            $evento = $_POST['title'];
            $fecha = $_POST['fecha'];
            $color = $_POST['color'];
            $id = $_POST['id'];

            // Datos del recordatorio
            $correo = $_POST['correo'] ?? '';
            $telefono = $_POST['telefono'] ?? '';
            //aca agregamos participante
            $participante = isset($_POST['participante']) ? 1 : 0; // comprobamos si se envio o existe
            $correoParticipante = $_POST['correoParticipante'] ?? [];
            $telefonoParticipante = $_POST['telefonoParticipante'] ?? [];

            //aca termina participantes

            $notificarCorreo = isset($_POST['notificarCorreo']) ? 1 : 0;
            $notificarWhatsapp = isset($_POST['notificarWhatsapp']) ? 1 : 0;

            $tiempoRecordatorio = $_POST['tiempoRecordatorio'] ?? '';
            $fechaRecordatorio = $_POST['fechaRecordatorio'] ?? '';
            $horaRecordatorio = $_POST['horaRecordatorio'] ?? '';


            $fechaEnvioRecordatorio = $this->calcularFechaEnvio(
                $fecha,
                $tiempoRecordatorio,
                $fechaRecordatorio,
                $horaRecordatorio
            );

            if ($id == '') {
                $idEvento = $this->model->registrar(
                    $evento,
                    $fecha,
                    $color,
                    $correo,
                    $telefono,
                    $notificarCorreo,
                    $notificarWhatsapp,
                    $tiempoRecordatorio,
                    $fechaRecordatorio,
                    $horaRecordatorio,
                    $fechaEnvioRecordatorio
                );
                if ($idEvento > 0) {

                    if ($participante == 1) {

                        foreach ($correoParticipante as $indice => $correo) {

                            $telefono = $telefonoParticipante[$indice] ?? '';

                            if (!empty($correo) || !empty($telefono)) {

                                $this->model->registrarParticipante(
                                    $idEvento,
                                    $correo,
                                    $telefono
                                );
                            }
                        }
                    }
                    $mensaje = array('msg' => 'Evento Registrado!', 'estado' => true, 'tipo' => 'success');
                } else {
                    $mensaje = array('msg' => 'Error al registrar evento', 'estado' => false, 'tipo' => 'error');
                }
            } else {

                $resultado = $this->model->modificar(
                    $evento,
                    $fecha,
                    $color,
                    $correo,
                    $telefono,
                    $notificarCorreo,
                    $notificarWhatsapp,
                    $tiempoRecordatorio,
                    $fechaRecordatorio,
                    $horaRecordatorio,
                    $fechaEnvioRecordatorio,
                    $id
                );

                if ($resultado == 1) {

                    // Primero eliminamos los participantes anteriores
                    $this->model->eliminarParticipantes($id);

                    // Después guardamos los participantes actuales
                    if ($participante == 1) {

                        foreach ($correoParticipante as $indice => $correo) {

                            $telefono = $telefonoParticipante[$indice] ?? '';

                            if (!empty($correo) || !empty($telefono)) {

                                $this->model->registrarParticipante(
                                    $id,
                                    $correo,
                                    $telefono
                                );
                            }
                        }
                    }

                    $mensaje = array(
                        'msg' => 'Evento Modificado!',
                        'estado' => true,
                        'tipo' => 'success'
                    );

                } else {

                    $mensaje = array(
                        'msg' => 'Error al modificar evento',
                        'estado' => false,
                        'tipo' => 'error'
                    );
                }
            }

        }
        echo json_encode($mensaje, JSON_UNESCAPED_UNICODE);
        die();
    }
    public function listarParticipantes($eventoId)
    {
        $data = $this->model->listarParticipantes($eventoId);

        echo json_encode($data, JSON_UNESCAPED_UNICODE);

        die();
    }
    //metodo listar en el calendar
    public function listar()
    {
        $data = $this->model->listarEventos();
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
    //metodo elimnar
    public function eliminar($id)
    {
        $data = $this->model->eliminar($id);
        if ($data == 1) {
            $mensaje = array('msg' => 'Evento eliminado!', 'estado' => true, 'tipo' => 'success');
        } else {
            $mensaje = array('msg' => 'Error al eliminar evento', 'estado' => false, 'tipo' => 'error');
        }
        echo json_encode($mensaje, JSON_UNESCAPED_UNICODE);
        die();
    }
    //metodo para mover con el mouse un evento a otra fecha
    public function drop()
    {
        $fecha = $_POST['fecha'];
        $id = $_POST['id'];
        $data = $this->model->drop($fecha, $id);
        if ($data == 1) {
            $mensaje = array('msg' => 'Evento modificado!', 'estado' => true, 'tipo' => 'success');
        } else {
            $mensaje = array('msg' => 'Error al modificar evento', 'estado' => false, 'tipo' => 'error');
        }
        echo json_encode($mensaje, JSON_UNESCAPED_UNICODE);
        die();
    }

    //metodo para enviar correo
    private function enviarCorreo(
        $correo,
        $participante,
        $evento,
        $fecha,
        $tiempoRecordatorio,
        $fechaRecordatorio,
        $horaRecordatorio
    ) {
        $mail = new PHPMailer(true);

        try {

            // SMTP Gmail
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;

            // CUENTA QUE ENVÍA
            $mail->Username = 'correo@gmail.com';
            $mail->Password = 'password';

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // REMITENTE
            $mail->setFrom(
                'correo@gmail.com',
                'nombre'
            );

            // DESTINATARIO
            // Es el correo que ingresó el usuario
            if (!empty($correo)) {
                $mail->addAddress($correo);
            }
            // Agregamos todos los participantes
            foreach ($participante as $p) {

                if (!empty($p['correo'])) {
                    $mail->addAddress($p['correo']);
                }
            }

            // HTML
            $mail->isHTML(true);

            $mail->Subject = 'Recordatorio: ' . $evento;

            $mail->Body = "
        <!DOCTYPE html>
        <html lang='es'>

        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        </head>

        <body style='
            margin: 0;
            padding: 0;
            background-color: #f4f6f8;
            font-family: Arial, Helvetica, sans-serif;
        '>

            <div style='
                width: 100%;
                padding: 40px 0;
            '>

                <div style='
                    max-width: 600px;
                    margin: 0 auto;
                    background-color: #ffffff;
                    border-radius: 12px;
                    overflow: hidden;
                    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
                '>

                    <!-- ENCABEZADO -->

                    <div style='
                        background-color: #0dcaf0;
                        padding: 25px;
                        text-align: center;
                    '>

                        <h1 style='
                            margin: 0;
                            color: #ffffff;
                            font-size: 24px;
                        '>
                            🔔 Recordatorio de evento
                        </h1>

                    </div>

                    <!-- CONTENIDO -->

                    <div style='
                        padding: 30px;
                    '>

                        <p style='
                            margin-top: 0;
                            font-size: 16px;
                            color: #444444;
                        '>
                            Hola, tienes un evento próximo.
                        </p>

                        <!-- EVENTO -->

                        <div style='
                            background-color: #f8f9fa;
                            border-radius: 8px;
                            padding: 20px;
                            margin-top: 20px;
                        '>

                            <p style='
                                margin: 0 0 8px 0;
                                color: #777777;
                                font-size: 13px;
                            '>
                                EVENTO
                            </p>

                            <p style='
                                margin: 0;
                                color: #212529;
                                font-size: 22px;
                                font-weight: bold;
                            '>
                                {$evento}
                            </p>

                        </div>

                        <!-- FECHA DEL EVENTO -->

                        <div style='
                            margin-top: 20px;
                        '>

                            <p style='
                                margin: 0 0 5px 0;
                                color: #777777;
                                font-size: 13px;
                            '>
                                📅 FECHA DEL EVENTO
                            </p>

                            <p style='
                                margin: 0;
                                color: #212529;
                                font-size: 16px;
                                font-weight: bold;
                            '>
                                {$fecha}
                            </p>

                        </div>

                        <!-- RECORDATORIO -->

                        <div style='
                            margin-top: 20px;
                        '>

                            <p style='
                                margin: 0 0 5px 0;
                                color: #777777;
                                font-size: 13px;
                            '>
                                ⏰ RECORDATORIO
                            </p>

                            <p style='
                                margin: 0;
                                color: #212529;
                                font-size: 16px;
                            '>
                                {$tiempoRecordatorio}
                            </p>

                        </div>

                        <!-- FECHA Y HORA DEL RECORDATORIO -->

                        <div style='
                            margin-top: 20px;
                            padding: 15px;
                            border-left: 4px solid #0dcaf0;
                            background-color: #f8f9fa;
                        '>

                            <p style='
                                margin: 0 0 5px 0;
                                color: #777777;
                                font-size: 13px;
                            '>
                                📆 ENVÍO DEL RECORDATORIO
                            </p>

                            <p style='
                                margin: 0;
                                color: #212529;
                                font-size: 16px;
                                font-weight: bold;
                            '>
                                {$fechaRecordatorio} a las {$horaRecordatorio}
                            </p>

                        </div>

                        <!-- SEPARADOR -->

                        <hr style='
                            border: 0;
                            border-top: 1px solid #eeeeee;
                            margin: 30px 0;
                        '>

                        <p style='
                            margin: 0;
                            text-align: center;
                            color: #888888;
                            font-size: 13px;
                        '>
                            Este mensaje fue generado automáticamente por
                            <strong>MG Soluciones</strong>.
                        </p>

                    </div>

                </div>

            </div>

        </body>

        </html>
        ";

            // Enviar correo
            $mail->send();

            return true;

        } catch (Exception $e) {

            return $mail->ErrorInfo;
        }
    }

}