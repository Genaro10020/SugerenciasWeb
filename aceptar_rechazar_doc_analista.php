<?php
 include "conexionGhoner.php";  
// Para almacenar la ruta de los archivos cargados

$resultado = [];
///////////////////////////header("Content-Type: application/json");
$accion = $_POST['accion_'];

if(isset($_POST['id_concentrado'])){
    $id_concentrado=$_POST['id_concentrado']; 
}
if(isset($_POST['nombreAnalistaFactibilidad'])){
    $nombreAnalistaFactibilidad=$_POST['nombreAnalistaFactibilidad']; 
}
if(isset($_POST['motivo_rechazo'])){
    $motivoRechazo = $_POST['motivo_rechazo'];
}

$folio=$_POST['folio_']; 

$updateOk = false;
$registerOk = false;
$mail = false;
$email = ''; 
                    
        if ($accion == "aceptar") {
            $actualizar = "UPDATE concentrado_sugerencias
                        SET cumplimiento = '100',
                            status = 'Implementada',
                            status_impacto = 'Midiendo',
                            status_PPT = 'Aceptada',
                            motivo_rechazo_ppt = ''
                        WHERE id = '$id_concentrado'";

            $query = mysqli_query($conexion, $actualizar);
            $updateOk = ($query === true);

            $estatus = "Aceptada";
            $asunto = "Tu sugerencia ha sido aceptada";

            $detalle = "
                <p>¡Tu PPT ha sido aceptada!</p>
                <p>Te informamos que tu sugerencia ha sido aceptada satisfactoriamente.</p>
            ";
    } else if ($accion == "rechazar") {

        $actualizar = "UPDATE concentrado_sugerencias
                    SET cumplimiento = '99',
                        status_PPT = 'Rechazado',
                        motivo_rechazo_ppt = '$motivoRechazo'
                    WHERE id = '$id_concentrado'";

        $query = mysqli_query($conexion, $actualizar);
        $updateOk = ($query === true);

        $estatus = "Rechazada";
        $asunto = "Tu sugerencia ha sido rechazada";
        $detalle = $motivoRechazo;
    }


        $consulta = "SELECT email FROM usuarios_sugerencias
                    WHERE TRIM(nombre) = '$nombreAnalistaFactibilidad'
                    AND tipo = 'Analista'";
        $resultado = mysqli_query($conexion, $consulta);

       if ($updateOk && $resultado && mysqli_num_rows($resultado) > 0) {
            $registerOk = true;
            $row = mysqli_fetch_assoc($resultado);
            $email = $row['email'];
            $para = $email;
            $folioHtml = htmlspecialchars($folio, ENT_QUOTES, 'UTF-8');
            $estatusHtml = htmlspecialchars($estatus, ENT_QUOTES, 'UTF-8');

            $mensaje = '
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <title>Notificación de PPT sugerencias</title>
            </head>
            <body>

                <h5>Notificación de PPT sugerencias</h5>
                <p>Detalles:</p>
                ' . $detalle . '
                <hr>
                <p><strong>Folio:</strong> ' . $folioHtml . '</p>
                <p><strong>Estatus:</strong> ' . $estatusHtml . '</p>
                <p>Saludos.</p>

            </body>
            </html>';
            $cabeceras = "MIME-Version: 1.0\r\n";
            $cabeceras .= "Content-type: text/html; charset=UTF-8\r\n";
            $cabeceras .= "From: Sugerencias <iscgenarovp@gmail.com>\r\n";
            $cabeceras .= "Reply-To: iscgenarovp@gmail.com\r\n";

            $mail = mail($para, $asunto, $mensaje, $cabeceras);
        }

        echo json_encode([
            "Update" => $updateOk,
            "Register" => $registerOk,
            "Email" => $email,
            "Envio" => $mail,
            "Estatus" => $estatus,
            "Mensaje" => $updateOk
                ? ($mail ? "Actualización y correo procesados correctamente"
                        : "Actualización realizada, pero no se confirmó el envío del correo")
                : "Error al actualizar el registro"
        ]);
?>