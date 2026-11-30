<?php
session_start();
header('Content-Type: application/json');
$variables = json_decode(file_get_contents('php://input'), true);
include "conexionGhoner.php";

$user = $_SESSION['usuario'];
$resultado = [];
$tipo = $variables['tipo'] ?? '';

$pagina = isset($variables['pagina']) ? max(1, (int)$variables['pagina']) : 1;
$limite = isset($variables['limite']) ? max(1, (int)$variables['limite']) : 50;
$offset = ($pagina - 1) * $limite;

if ($tipo == "admin") {

    $sqlTotal = "SELECT COUNT(*) AS total 
                    FROM usuarios_colocaboradores_sugerencias
                    INNER JOIN seguridad_syma ON usuarios_colocaboradores_sugerencias.numero_nomina = seguridad_syma.numero_nomina";
    $resTotal = mysqli_query($conexion, $sqlTotal);
    $totalRegistros = (int)mysqli_fetch_assoc($resTotal)['total'];

    $stmt = $conexion->prepare("SELECT ucs.colaborador,
                seguridad_syma.*,
                rss.usuario,
                CASE 
                    WHEN seguridad_syma.planta = 'Enerya' THEN ae.area
                    WHEN seguridad_syma.planta = 'Riasa' THEN ar.area
                    ELSE NULL
                END AS nombreArea
            FROM usuarios_colocaboradores_sugerencias AS ucs
            INNER JOIN seguridad_syma ON ucs.numero_nomina = seguridad_syma.numero_nomina
            LEFT JOIN responsables_secciones_syma AS rss ON rss.nomina = seguridad_syma.iniciado_por
            LEFT JOIN areas_enerya_syma AS ae ON seguridad_syma.planta = 'Enerya' AND ae.id = seguridad_syma.area
            LEFT JOIN areas_riasa_syma AS ar ON seguridad_syma.planta = 'Riasa' AND ar.id = seguridad_syma.area
            ORDER BY seguridad_syma.id DESC
            LIMIT ? OFFSET ?");

    $stmt->bind_param("ii", $limite, $offset);
    $stmt->execute();
    $query = $stmt->get_result();

    while ($fila = $query->fetch_assoc()) {
        $resultado[] = $fila;
    }
    $stmt->close();

    echo json_encode([
        'datos' => $resultado,
        'total' => $totalRegistros,
        'pagina' => $pagina,
        'limite' => $limite,
        'totalPaginas' => (int)ceil($totalRegistros / $limite)
    ]);
    exit;

} elseif ($tipo === "responsableHallazgo") {

    $ids_areas = [];
    $totalRegistros = 0;

    $consulta = $conexion->prepare("SELECT rss.id_seccion, sy.seccion, sy.planta
                FROM responsables_secciones_syma AS rss
                INNER JOIN secciones_syma AS sy ON sy.id = rss.id_seccion
                WHERE rss.nomina = ?");

    $consulta->bind_param("i", $user);
    $consulta->execute();
    $resultArea = $consulta->get_result();
    $tabla = null;
    $planta = null;

    if ($resultArea->num_rows > 0) {
        while ($dato = $resultArea->fetch_assoc()) {
            $IDarea = $dato['id_seccion'];
            $planta = $dato['planta'];

            if ($planta == "Enerya") {
                $tabla = "areas_enerya_syma";
            } elseif ($planta == "Riasa") {
                $tabla = "areas_riasa_syma";
            }

            $areaTabla = $conexion->prepare("SELECT `id` FROM $tabla WHERE `id_seccion` = ?");
            $areaTabla->bind_param("i", $IDarea);
            $areaTabla->execute();
            $resultAT = $areaTabla->get_result();

            while ($datoa = $resultAT->fetch_assoc()) {
                $ids_areas[] = $datoa['id'];
            }
            $areaTabla->close();
        }

        if (count($ids_areas) > 0) {
            $placeholderIdsAreas = implode(',', array_fill(0, count($ids_areas), '?'));
            $contenidoCount = array_merge([$planta], $ids_areas);
            $tiposCount = "s" . str_repeat('i', count($ids_areas));

            $stmtCount = $conexion->prepare("SELECT COUNT(*) AS total
                FROM usuarios_colocaboradores_sugerencias AS ucs
                INNER JOIN seguridad_syma ON ucs.numero_nomina = seguridad_syma.numero_nomina
                WHERE seguridad_syma.planta = ? AND seguridad_syma.area IN ($placeholderIdsAreas)");
            $stmtCount->bind_param($tiposCount, ...$contenidoCount);
            $stmtCount->execute();
            $totalRegistros = (int)$stmtCount->get_result()->fetch_assoc()['total'];
            $stmtCount->close();

            $query = $conexion->prepare("SELECT ucs.colaborador,
                    ucs.numero_nomina,
                    seguridad_syma.*,
                    rss.usuario,
                    areas.area AS nombreArea
                FROM usuarios_colocaboradores_sugerencias AS ucs
                INNER JOIN seguridad_syma ON ucs.numero_nomina = seguridad_syma.numero_nomina
                INNER JOIN $tabla AS areas ON areas.id = seguridad_syma.area
                LEFT JOIN responsables_secciones_syma AS rss ON rss.nomina = seguridad_syma.iniciado_por
                WHERE seguridad_syma.planta = ? AND seguridad_syma.area IN ($placeholderIdsAreas) 
                ORDER BY seguridad_syma.id DESC
                LIMIT ? OFFSET ?");

            $contenido = array_merge([$planta], $ids_areas, [$limite, $offset]);
            $tipos = "s" . str_repeat('i', count($ids_areas)) . "ii";

            if (!$query->bind_param($tipos, ...$contenido)) {
                error_log("Error en bind_param():" . $query->error);
                http_response_code(500);
                exit("Ocurrió un error interno.");
            }
            if (!$query->execute()) {
                error_log("Error en execute():" . $query->error);
                http_response_code(500);
                exit("Ocurrió un error interno.");
            }
            $result = $query->get_result();
            $resultado = $result->fetch_all(MYSQLI_ASSOC);
            $query->close();
        }
    }
    $consulta->close();

    echo json_encode([
        'datos' => $resultado,
        'total' => $totalRegistros,
        'pagina' => $pagina,
        'limite' => $limite,
        'totalPaginas' => $totalRegistros > 0 ? (int)ceil($totalRegistros / $limite) : 1
    ]);
    exit;

} else if ($tipo == "usuarios") {

    $consulta = "SELECT * FROM seguridad_syma WHERE numero_nomina='$user' ORDER BY id DESC";
    $query = mysqli_query($conexion, $consulta);
    while ($fila = mysqli_fetch_array($query)) {
        $resultado[] = $fila;
    }

} else if ($tipo == "status_btn") {

    $consulta = "SELECT status FROM seguridad_syma ORDER BY id DESC";
    $query = mysqli_query($conexion, $consulta);
    while ($fila = mysqli_fetch_array($query)) {
        $resultado[] = $fila;
    }
}

echo json_encode($resultado);