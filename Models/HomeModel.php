<?php
class HomeModel extends Query
{
    public function __construct()
    {
        parent::__construct();
    }
    public function registrar(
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
    ) {

        $sql = "INSERT INTO eventos (title,
                                     fecha,
                                      color,
                                      correo,
                                        telefono,
                                        notificar_correo,
                                        notificar_whatsapp,
                                        tiempo_recordatorio,
                                        fecha_recordatorio,
                                        hora_recordatorio,
                                        fecha_envio_recordatorio,
                                        recordatorio_enviado) VALUES 
                                        (?,?,?,?,?,?,?,?,?,?,?,?)";
        $array = array(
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
            0
        );
        $idEvento = $this->insertar($sql, $array);
        return $idEvento;
    }

    public function modificar(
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
    ) {
        $sql = "UPDATE eventos SET
                title=?,
                fecha=?,
                color=?,
                correo=?,
                telefono=?,
                notificar_correo=?,
                notificar_whatsapp=?,
                tiempo_recordatorio=?,
                fecha_recordatorio=?,
                hora_recordatorio=?,
                fecha_envio_recordatorio=?,
                recordatorio_enviado=0
            WHERE id=?";

        $array = array(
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

        $data = $this->save($sql, $array);

        if ($data == 1) {
            return 1;
        } else {
            return 0;
        }
    }
    //eliminar para el id del user principal

    public function eliminar($id)
    {

        $sql = "DELETE FROM  eventos  WHERE id=?";
        $array = array($id);
        $data = $this->save($sql, $array);
        if ($data == 1) {

            $msg = 1;
        } else {
            $msg = 0;
        }
        return $msg;
    }
    //eliminar para el participante de la otra tabla
    public function eliminarParticipantes($eventoId)
    {
        $sql = "DELETE FROM participantes WHERE evento_id = ?";
        $array = array($eventoId);

        return $this->save($sql, $array);
    }
    public function listarEventos()
    {
        $sql = "SELECT 
                id,
                title AS title,
                fecha AS start,
                color,
                correo,
                telefono,
                notificar_correo,
                notificar_whatsapp,
                tiempo_recordatorio,
                fecha_recordatorio,
                hora_recordatorio
            FROM eventos"; //se agrega los alias porque fullcalendar solo muestra con esos parametros
        return $this->selectAll($sql);

    }
    public function drop($fecha, $id)
    {

        $sql = "UPDATE eventos  SET  fecha=? WHERE id=?";
        $array = array($fecha, $id);
        $data = $this->save($sql, $array);
        if ($data == 1) {
            $msg = 1;
        } else {
            $msg = 0;
        }
        return $msg;
    }

    public function obtenerRecordatoriosPendientes()
    {
        $sql = "SELECT *
            FROM eventos
            WHERE fecha_envio_recordatorio <= NOW()
            AND recordatorio_enviado = 0
            AND notificar_correo = 1";

        return $this->selectAll($sql);
    }
    public function marcarRecordatorioEnviado($id)
    {
        $sql = "UPDATE eventos
            SET recordatorio_enviado = 1
            WHERE id = ?";

        $array = array($id);

        return $this->save($sql, $array);
    }

    public function registrarParticipante($eventoId, $correo, $telefono)
    {
        $sql = "INSERT INTO participantes (evento_id, correo, telefono)
            VALUES (?, ?, ?)";

        $array = array($eventoId, $correo, $telefono);

        return $this->save($sql, $array);
    }

    public function listarParticipantes($eventoId)
    {
        $sql = "SELECT id, evento_id, correo, telefono
            FROM participantes
            WHERE evento_id = " . intval($eventoId);

        return $this->selectAll($sql);
    }

}

?>