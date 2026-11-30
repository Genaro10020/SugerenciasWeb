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
$busqueda = isset($variables['busqueda']) ? trim($variables['busqueda']) : '';

function obtenerEstadosCoincidentes($texto) {
    if ($texto === '') return [];
    $mapa = [
        'sin_atender' => 'sin atender',
        'en_proceso' => 'en proceso',
        'atendido' => 'atendido',
        'esperando_syma' => 'en espera de validación syma reporte de responsable esperando syma',
        'finalizado' => 'finalizado'
    ];
    $coincidencias = [];
    $t = mb_strtolower($texto, 'UTF-8');
    foreach ($mapa as $clave => $etiqueta) {
        if (strpos($etiqueta, $t) !== false) {
            $coincidencias[] = $clave;
        }
    }
    return $coincidencias;
}

if ($tipo == "admin") {

    $whereSql = "";
    $params = [];
    $tiposParam = "";

    if ($busqueda !== '') {
        $like = "%" . $busqueda . "%";
        $condiciones = [
            "s.fecha_hallazgo LIKE ?",
            "s.tipo_hallazgo LIKE ?",
            "s.descripcion_hallazgo LIKE ?",
            "s.planta LIKE ?",
            "ae.area LIKE ?",
            "ar.area LIKE ?",
            "rss.usuario LIKE ?",
            "ucs.colaborador LIKE ?"
        ];
        $params = array_fill(0, 8, $like);
        $tiposParam = str_repeat('s', 8);

        if (ctype_digit($busqueda)) {
            $condiciones[] = "s.id = ?";
            $condiciones[] = "s.numero_nomina = ?";
            $params[] = (int)$busqueda;
            $params[] = (int)$busqueda;
            $tiposParam .= "ii";
        }

        $estados = obtenerEstadosCoincidentes($busqueda);
        if (!empty($estados)) {
            $placeholders = implode(',', array_fill(0, count($estados), '?'));
            $condiciones[] = "s.status IN ($placeholders)";
            foreach ($estados as $est) {
                $params[] = $est;
                $tiposParam .= "s";
            }
        }

        $whereSql = " WHERE (" . implode(" OR ", $condiciones) . ")";
    }

    $sqlDatos = "SELECT SQL_CALC_FOUND_ROWS
                ucs.colaborador,
                s.*,
                rss.usuario,
                COALESCE(ae.area, ar.area) AS nombreArea
            FROM seguridad_syma AS s
            INNER JOIN usuarios_colocaboradores_sugerencias AS ucs ON ucs.numero_nomina = s.numero_nomina
            LEFT JOIN responsables_secciones_syma AS rss ON rss.nomina = s.iniciado_por
            LEFT JOIN areas_enerya_syma AS ae ON s.planta = 'Enerya' AND ae.id = s.area
            LEFT JOIN areas_riasa_syma AS ar ON s.planta = 'Riasa' AND ar.id = s.area
            $whereSql
            ORDER BY s.id DESC
            LIMIT ? OFFSET ?";

    $stmt = $conexion->prepare($sqlDatos);
    $paramsDatos = array_merge($params, [$limite, $offset]);
    $tiposDatos = $tiposParam . "ii";
    $stmt->bind_param($tiposDatos, ...$paramsDatos);
    $stmt->execute();
    $query = $stmt->get_result();

    while ($fila = $query->fetch_assoc()) {
        $resultado[] = $fila;
    }
    $stmt->close();

    $resTotal = mysqli_query($conexion, "SELECT FOUND_ROWS() AS total");
    $totalRegistros = (int)mysqli_fetch_assoc($resTotal)['total'];

    echo json_encode([
        'datos' => $resultado,
        'total' => $totalRegistros,
        'pagina' => $pagina,
        'limite' => $limite,
        'totalPaginas' => $totalRegistros > 0 ? (int)ceil($totalRegistros / $limite) : 1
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
            $whereBusqueda = "";
            $paramsBusqueda = [];
            $tiposBusqueda = "";

            if ($busqueda !== '') {
                $like = "%" . $busqueda . "%";
                $condiciones = [
                    "s.fecha_hallazgo LIKE ?",
                    "s.tipo_hallazgo LIKE ?",
                    "s.descripcion_hallazgo LIKE ?",
                    "s.planta LIKE ?",
                    "areas.area LIKE ?",
                    "rss.usuario LIKE ?",
                    "ucs.colaborador LIKE ?"
                ];
                $paramsBusqueda = array_fill(0, 7, $like);
                $tiposBusqueda = str_repeat('s', 7);

                if (ctype_digit($busqueda)) {
                    $condiciones[] = "s.id = ?";
                    $condiciones[] = "ucs.numero_nomina = ?";
                    $paramsBusqueda[] = (int)$busqueda;
                    $paramsBusqueda[] = (int)$busqueda;
                    $tiposBusqueda .= "ii";
                }

                $estados = obtenerEstadosCoincidentes($busqueda);
                if (!empty($estados)) {
                    $placeholders = implode(',', array_fill(0, count($estados), '?'));
                    $condiciones[] = "s.status IN ($placeholders)";
                    foreach ($estados as $est) {
                        $paramsBusqueda[] = $est;
                        $tiposBusqueda .= "s";
                    }
                }

                $whereBusqueda = " AND (" . implode(" OR ", $condiciones) . ")";
            }

            $query = $conexion->prepare("SELECT SQL_CALC_FOUND_ROWS
                    ucs.colaborador,
                    ucs.numero_nomina,
                    s.*,
                    rss.usuario,
                    areas.area AS nombreArea
                FROM seguridad_syma AS s
                INNER JOIN usuarios_colocaboradores_sugerencias AS ucs ON ucs.numero_nomina = s.numero_nomina
                INNER JOIN $tabla AS areas ON areas.id = s.area
                LEFT JOIN responsables_secciones_syma AS rss ON rss.nomina = s.iniciado_por
                WHERE s.planta = ? AND s.area IN ($placeholderIdsAreas) $whereBusqueda
                ORDER BY s.id DESC
                LIMIT ? OFFSET ?");

            $contenido = array_merge([$planta], $ids_areas, $paramsBusqueda, [$limite, $offset]);
            $tipos = "s" . str_repeat('i', count($ids_areas)) . $tiposBusqueda . "ii";

            $query->bind_param($tipos, ...$contenido);
            $query->execute();
            $result = $query->get_result();
            $resultado = $result->fetch_all(MYSQLI_ASSOC);
            $query->close();

            $resTotal = mysqli_query($conexion, "SELECT FOUND_ROWS() AS total");
            $totalRegistros = (int)mysqli_fetch_assoc($resTotal)['total'];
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