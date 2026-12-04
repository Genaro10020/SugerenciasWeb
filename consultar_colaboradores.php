<?php
session_start();
header("Content-Type: application/json");

$variables = json_decode(file_get_contents('php://input'), true);
$pagina    = isset($variables['numero_pagina']) ? max(0, (int)$variables['numero_pagina']) : 0;
$palabra   = isset($variables['palabra']) ? trim($variables['palabra']) : '';
$sinLimite = !empty($variables['sin_limite']);

include "conexionGhoner.php";

$sqlStats = "SELECT
                SUM(CASE WHEN password != '123456' THEN 1 ELSE 0 END) AS registrados,
                SUM(CASE WHEN password = '123456' THEN 1 ELSE 0 END) AS no_registrados
                FROM usuarios_colocaboradores_sugerencias";

$resStats      = mysqli_query($conexion, $sqlStats);
$filaStats     = mysqli_fetch_assoc($resStats);
$registrados   = (int)($filaStats['registrados'] ?? 0);
$noRegistrados = (int)($filaStats['no_registrados'] ?? 0);

$whereSql = "";
$params   = [];
$tipos    = "";

if ($palabra !== '') {
    $like = "%" . $palabra . "%";
    $condiciones = [
        "colaborador LIKE ?",
        "planta LIKE ?",
        "status LIKE ?"
    ];

    $params = [$like, $like, $like];
    $tipos  = "sss";

    if (ctype_digit($palabra)) {
        $condiciones[] = "numero_nomina = ?";
        $params[]      = (int)$palabra;
        $tipos         .= "i";
    } else {
        $condiciones[] = "CAST(numero_nomina AS CHAR) LIKE ?";
        $params[]      = $like;
    $tipos            .= "s";
    }

    if (stripos('activo', $palabra) !== false) {
        $condiciones[] = "(status IS NULL OR status = '' OR status != 'Baja')";
    }

    $whereSql = " WHERE (" . implode(" OR ", $condiciones) . ")";
}

$sql = "SELECT SQL_CALC_FOUND_ROWS id, colaborador, numero_nomina, password, planta, status
        FROM usuarios_colocaboradores_sugerencias
        $whereSql
        ORDER BY id DESC";

if (!$sinLimite) {
    $sql      .= " LIMIT 50 OFFSET ?";
    $tipos    .= "i";
    $params[] .= $pagina;
}

$stmt = $conexion->prepare($sql);
if ($tipos !== "") {
    $stmt->bind_param($tipos, ...$params);
}

$stmt->execute();
$res = $stmt->get_result();

$resultado = [];
while ($fila = $res->fetch_assoc()) {
    $resultado[] = $fila;
}

$stmt->close();

$resTotal           = mysqli_query($conexion, "SELECT FOUND_ROWS() AS total");
$totalCoincidencias = (int)mysqli_fetch_assoc($resTotal)['total'];

echo json_encode([
    'datos'         => $resultado,
    'total'         => $totalCoincidencias,
    'Registrados'   => $registrados,
    'NoRegistrados' => $noRegistrados
]);
?>