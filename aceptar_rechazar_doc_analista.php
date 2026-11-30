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


// Ciclo todos los archivos
                    
    if($accion=="aceptar"){ //se da 100% en cumplimiento y se pone como implementacion

        $actualizar = "UPDATE concentrado_sugerencias SET cumplimiento ='100', status='Implementada', status_impacto = 'Midiendo',  status_PPT = 'Aceptada', motivo_rechazo_ppt = ''  WHERE id = '$id_concentrado'";//actauliando cantidad de documetos en BD.
        $query = mysqli_query($conexion,$actualizar);
        $updateOk = ($query === true);

         $estatus = "Aceptada";
         $asunto = "Tu sugerencia ha sido aceptada";
         $detalle = "
            <p>¡PPT Aceptada!</p>
            <p>Tu sugerencia con folio <strong>$folio</strong>
            ha sido <strong>ACEPTADA</strong>.</p>
        ";
        
    }else if($accion == "rechazar"){ //se queda en 99 el cumplimiento
        $actualizar = "UPDATE concentrado_sugerencias SET cumplimiento ='99', status_PPT = 'Rechazado', motivo_rechazo_ppt = '$motivoRechazo' WHERE id = '$id_concentrado'";//actauliando cantidad de documetos en BD.
        $query = mysqli_query($conexion,$actualizar);
        $updateOk = ($query === true);

        $estatus = "Rechazada";
        $asunto = "Tu sugerencia ha sido rechazada";

        $detalle = "
            <p>Te informamos que tu sugerencia con folio
            <strong>$folio</strong> ha sido <strong>RECHAZADA</strong>.</p>
            <p><strong>Motivo del rechazo:</strong></p>
            <p>$motivoRechazo</p>
            <p>Puedes revisarla en el portal de Sugerencias:</p>
            <p>
                <a href='https://vvnorth.com/Sugerencia' target='_blank'>https://vvnorth.com/Sugerencia</a>
            </p>
        ";
    }


  $consulta = "SELECT * FROM usuarios_sugerencias WHERE TRIM(nombre) = '$nombreAnalistaFactibilidad' && tipo = 'Analista'";
            $resultado = mysqli_query($conexion,$consulta);
            if (mysqli_num_rows($resultado)>0)
            {
                $registerOk = true;
                while ($row = mysqli_fetch_array($resultado)){
                    $email = $row['email'];
                }
                $para = $email;
                    $mensaje = '
                    <html>
                    <head>
                        <meta charset="UTF-8">
                        <title>Notificación de PPT sugerencia</title>
                    </head>
                    <body>
                        <h2>Notificación de PPT sugerencias</h2>
                        <p></p>
                        ' . $detalle . '
                        <hr>
                        <p><strong>Folio:</strong> ' . htmlspecialchars($folio, ENT_QUOTES, 'UTF-8') . '</p>
                        <p><strong>Estatus:</strong> ' . $estatus . '</p>
                    </body>
                    </html>';
                    $cabeceras = "MIME-Version: 1.0\r\n";
                    $cabeceras .= "Content-type: text/html; charset=UTF-8\r\n";
                    $cabeceras .= "From: Sugerencias <iscgenarovp@gmail.com>\r\n";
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