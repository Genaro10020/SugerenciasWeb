<?php
session_start();
header("Content-Type: application/json; charset=utf-8");
$variables = json_decode(file_get_contents('php://input'), true);

$numero_actividad = (int)($variables['numero_actividad'] ?? 0);
$folio            = $variables['folio'] ?? '';
$actividad        = $variables['actividad'] ?? '';
$comentarios      = $variables['comentarios'] ?? '';
$responsable_plan = $variables['responsable_plan'] ?? '';
$num_nomina       = (int)($variables['num_nomina'] ?? 0);

$fecha_inicial = date("Y-m-d", strtotime($variables['fecha_inicial_actividad'] ?? ''));
$fecha_final   = date("Y-m-d", strtotime($variables['fecha_final_actividad'] ?? ''));

$tipo           = $variables['tipo_nueva_actualizar'] ?? '';
$id             = (int)($variables['id'] ?? 0);
$id_concentrado = (int)($variables['id_concentrado'] ?? 0);
$check          = $variables['check_mc'] ?? '';

if ($check == "Pendiente") {
    $check = "Pendiente";
} else if ($check == "Rechazado" || $check == "Aceptado") {
    $check = "Corregido";
} else {
    $check = "";
}

include "conexionGhoner.php";

if ($tipo == "nuevo") {
    $stmt = $conexion->prepare(
        "INSERT INTO plan_trabajo_sugerencias 
        (id_concentrado, num_actividad, folio, actividad, comentarios, responsable, fecha_inicial, fecha_final, porcentaje, enviado_o_no, nomina) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, '0', '', ?)"
    );
    $stmt->bind_param(
        "iissssssi",
        $id_concentrado,
        $numero_actividad,
        $folio,
        $actividad,
        $comentarios,
        $responsable_plan,
        $fecha_inicial,
        $fecha_final,
        $num_nomina
    );
    $query = $stmt->execute();
    $stmt->close();

    if ($query === true) {
        $resultado = "si";
    } else {
        $resultado = "no create";
    }
} else if ($tipo == "actualizar") {
    $stmt = $conexion->prepare(
        "UPDATE plan_trabajo_sugerencias 
          SET actividad = ?, comentarios = ?, responsable = ?, fecha_inicial = ?, fecha_final = ?, enviado_o_no = '', nomina = ? 
          WHERE id = ?"
    );
    $stmt->bind_param(
        "sssssii",
        $actividad,
        $comentarios,
        $responsable_plan,
        $fecha_inicial,
        $fecha_final,
        $num_nomina,
        $id
    );
    $query = $stmt->execute();
    $stmt->close();

    $stmt2 = $conexion->prepare("UPDATE concentrado_sugerencias SET check_mc = ? WHERE id = ?");
    $stmt2->bind_param("si", $check, $id_concentrado);
    $query2 = $stmt2->execute();
    $stmt2->close();

    if ($query === true && $query2 === true) {
        $resultado = "si";
    } else {
        $resultado = "no update";
    }
} else {
    $resultado = "No existe esa opción, nada más nuevo y actualizar.";
}

echo json_encode($resultado);
?>