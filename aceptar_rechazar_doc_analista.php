
<?php

header("Content-Type: application/json; charset=UTF-8");

include "conexionGhoner.php";

$resultado = [];

$accion = $_POST['accion_'] ?? '';
$id_concentrado = $_POST['id_concentrado'] ?? '';
$nombreAnalistaFactibilidad = $_POST['nombreAnalistaFactibilidad'] ?? '';
$motivoRechazo = $_POST['motivo_rechazo'] ?? '';
$folio = $_POST['folio_'] ?? '';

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

} elseif ($accion == "rechazar") {
    $actualizar = "UPDATE concentrado_sugerencias 
                   SET cumplimiento = '99',
                        status = 'En Implementación',
                       status_PPT = 'Rechazado',
                       motivo_rechazo_ppt = '$motivoRechazo'
                   WHERE id = '$id_concentrado'";

    $query = mysqli_query($conexion, $actualizar);
    $updateOk = ($query === true);
    $estatus = "Rechazada";
    $asunto = "Tu sugerencia ha sido rechazada";
    $detalle = "
        <p>Tu sugerencia ha sido rechazada.</p>
        <p><strong>Motivo del rechazo:</strong></p>
        <p>" . htmlspecialchars($motivoRechazo, ENT_QUOTES, 'UTF-8') . "</p>
    ";
}

// Consultar correo del analista
$nombreAnalistaFactibilidad = mysqli_real_escape_string(
    $conexion,
    $nombreAnalistaFactibilidad
);

$consulta = "SELECT email 
             FROM usuarios_sugerencias 
             WHERE TRIM(nombre) = '$nombreAnalistaFactibilidad' 
             AND tipo = 'Analista'";
$resultado = mysqli_query($conexion, $consulta);

if ($updateOk && $resultado && mysqli_num_rows($resultado) > 0) {
    $registerOk = true;
    $row = mysqli_fetch_assoc($resultado);
    $email = $row['email'];
    // Evitar problemas con caracteres especiales
    $folioHtml = htmlspecialchars($folio, ENT_QUOTES, 'UTF-8');
    $estatusHtml = htmlspecialchars($estatus, ENT_QUOTES, 'UTF-8');
    // Construir mensaje HTML
    $mensaje = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Notificación de PPT sugerencias</title>
    </head>
    <body>
        <h3>Notificación de PPT sugerencias</h3>
        <p>Detalles:</p>
        ' . $detalle . '
        <hr>
        <table>
            <tr>
                <td><strong>Ruta del sistema:</strong></td>
                <td>https://vvnorth.com/Sugerencia/</td>
            </tr>
            <tr>
                <td><strong>Folio:</strong></td>
                <td>' . $folioHtml . '</td>
            </tr>
            <tr>
                <td><strong>Estatus:</strong></td>
                <td>' . $estatusHtml . '</td>
            </tr>
        </table>
        <p>Saludos.</p>
    </body>
    </html>';

    // Cabeceras del correo
    $cabeceras  = "MIME-Version: 1.0\r\n";
    $cabeceras .= "Content-Type: text/html; charset=UTF-8\r\n";
    $cabeceras .= "From: Sistema de Sugerencias <iscgenarovp@gmail.com>\r\n";

    // Destinatario
    $para = $email;

    // Enviar correo mediante mail()
    if (filter_var($para, FILTER_VALIDATE_EMAIL)) {
        $mail = mail($para, $asunto, $mensaje, $cabeceras);
        if ($mail) {
            error_log("Correo enviado correctamente a: " . $para);
        } else {
            error_log("Error al enviar correo a: " . $para);
        }
    } else {
        error_log("Correo del analista no válido: " . $para);
    }
}

// Respuesta JSON
echo json_encode([
    "Update" => $updateOk,
    "Register" => $registerOk,
    "Email" => $email,
    "Envio" => $mail,
    "Estatus" => $estatus ?? '',
    "Mensaje" => $updateOk
        ? ($mail
            ? "Actualización y correo procesados correctamente"
            : "Actualización realizada, pero no se confirmó el envío del correo")
        : "Error al actualizar el registro"
]);

?>
