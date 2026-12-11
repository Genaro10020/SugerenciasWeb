<?php
session_start();
ini_set('display_errors', 0);
header("Content-Type: application/json; charset=utf-8");

$variables = json_decode(file_get_contents('php://input'), true);
$var_tipo_de_cierre    = !empty(trim($variables['var_tipo_de_cierre'] ?? ''))
    ? trim($variables['var_tipo_de_cierre'])
    : 'Cerrada/No Factible';
$causa_no_factibilidad = $variables['causa_no_factibilidad'] ?? '';
$id_concentrado        = (int)($variables['id_concentrado'] ?? 0);
$no_factible           = $variables['no_factible'] ?? false;
$folio                 = $variables['folio'] ?? '';
$nombre_sugerencia     = $variables['nombre_sugerencia'] ?? '';

$resultados = [];
include "conexionGhoner.php";

$stmt = $conexion->prepare("UPDATE concentrado_sugerencias SET cumplimiento = 99, status = ?, causa_no_factibilidad = ? WHERE id = ?");
$stmt->bind_param("ssi", $var_tipo_de_cierre, $causa_no_factibilidad, $id_concentrado);
$resultado = $stmt->execute();
$stmt->close();

if ($resultado) {
    $resultados[0] = "correcto";

    if ($no_factible == true) {
        $analista_de_factibilidad = $_SESSION["nombre"] ?? '';
        $planta = $_SESSION["planta"] ?? '';

        $stmtGerente = $conexion->prepare("SELECT email FROM usuarios_sugerencias WHERE planta = ? AND tipo = 'Gerente' LIMIT 1");
        $stmtGerente->bind_param("s", $planta);
        $stmtGerente->execute();
        $dato = $stmtGerente->get_result();

        if ($dato && $dato->num_rows > 0) {
            $row = $dato->fetch_assoc();
            $email = $row['email'];

            if (preg_match("/prueba/i", $folio)) {
                $para = 'agonzalezd@enerya.com,gvillanuevap@enerya.com';
            } else {
                $para = $email . ',agonzalezd@enerya.com,gvillanuevap@enerya.com';
            }

            $titulo = 'Analista ' . $analista_de_factibilidad . ' envió Sugerencia a no factibilidad';
            $mensaje = '
            <html>
                <head>
                <title>Datos de la sugerencia</title>
                </head>
                <body>
                <p>¡Sugerencia enviada a no factibilidad!.<br>
                <table>
                    <tr>
                        <th colspan="2">Información básica de la sugerencia:</th>
                    </tr>
                    <tr>
                        <td>Analista:</td><td>' . $analista_de_factibilidad . '</td>
                    </tr>
                    <tr>
                        <td>Folio: </td><td>' . $folio . '</td>
                    </tr>
                    <tr>
                        <td>Nombre de la sugerencia:</td><td>' . $nombre_sugerencia . '</td>
                    </tr>
                    <tr>
                        <td>Causa no factibilidad:</td><td>' . $causa_no_factibilidad . '</td>
                    </tr>
                    <tr>
                        <td>Ruta del sistema: </td><td>https://vvnorth.com/Sugerencia/</td>
                    </tr>
                </table>
                </body>
            </html>';

            $cabeceras  = 'MIME-Version: 1.0' . "\r\n";
            $cabeceras .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $cabeceras .= 'From: Sugerencias <iscgenarovp@gmail.com>' . "\r\n";

            $mail = @mail($para, $titulo, $mensaje, $cabeceras);
            if ($mail) {
                $resultados[] = "enviado";
            } else {
                $resultados[] = "no se envio";
            }
        }
        $stmtGerente->close();
    }
} else {
    $resultados[] = "mal";
}

echo json_encode($resultados);
?>