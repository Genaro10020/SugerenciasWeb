<?php
session_start();
header('Content-Type: application/json');

$producto = [];
$variables = json_decode(file_get_contents('php://input'), true);$accion = $variables['accion'] ?? '';$pagina = isset($variables['numero_pagina']) ? max(0, (int)$variables['numero_pagina']) : 0;
$palabra = isset($variables['palabra']) ? trim($variables['palabra']) : '';

include "conexionGhoner.php";

function filtroGlobal($palabra) {
    $like = "%" . $palabra . "%";
    $columnas = [
        "folio",
        "nombre_sugerencia",
        "sindicalizado_empleado",
        "status",
        "causa_no_factibilidad",
        "situacion_actual",
        "idea_propuesta",
        "CAST(numero_nomina AS CHAR)",
        "colaborador",
        "puesto",
        "planta",
        "area",
        "area_participante",
        "subarea",
        "impacto_primario",
        "impacto_secundario",
        "tipo_de_desperdicio",
        "objetivo_de_calidad_ma",
        "fecha_de_sugerencia",
        "fecha_de_inicio",
        "fecha_compromiso",
        "fecha_real_cierre",
        "analista_de_factibilidad",
        "impacto_planeado",
        "impacto_real",
        "creado_por",
        "modificado_por",
        "CAST(cumplimiento AS CHAR)"
    ];

    $condiciones = array_map(fn($col) => "$col LIKE ?", $columnas);
    $where = " WHERE (" . implode(" OR ", $condiciones) . ")";
    $tipos = str_repeat('s', count($columnas));$params = array_fill(0, count($columnas),$like);

    return [$where, $tipos,$params];
}

if ($accion == 'acomodar') {
    $consulta = "SELECT * FROM concentrado_sugerencias ORDER BY
        CASE 
            WHEN status = 'En Factibilidad' AND check_mc = '' THEN 1
            WHEN check_mc IN ('Pendiente', 'Rechazado', 'Corregido') AND cumplimiento != 100 THEN 2
            WHEN cumplimiento = 99 AND status IN ('Cerrada/No Factible','Cerrada/Fast Response') THEN 3
            WHEN status = 'En implementación' THEN 4
            WHEN validacion_calificada = '0' AND status = 'Implementada' AND validacion_de_impacto IN ('Cuantitativo','Cualitativo') THEN 5
            WHEN validacion_de_impacto = '' AND status = 'Implementada' THEN 6
            ELSE 7
        END,
        id DESC
        LIMIT 50 OFFSET $pagina";
        $query = mysqli_query($conexion,$consulta);

        while ($fila = $query->fetch_assoc()) {
            $producto[] =$fila;
        }

        $query->close();

} else if ($accion == 'principalSinPaginacion') {
    $consulta = "SELECT * FROM concentrado_sugerencias ORDER BY
        CASE 
            WHEN status = 'En Factibilidad' AND check_mc = '' THEN 1
            WHEN check_mc IN ('Pendiente', 'Rechazado', 'Corregido') AND cumplimiento != 100 THEN 2
            WHEN cumplimiento = 99 AND status IN ('Cerrada/No Factible','Cerrada/Fast Response') THEN 3
            WHEN status = 'En implementación' THEN 4
            WHEN validacion_calificada = '0' AND status = 'Implementada' AND validacion_de_impacto IN ('Cuantitativo','Cualitativo') THEN 5
            WHEN validacion_de_impacto = '' AND status = 'Implementada' THEN 6
            ELSE 7
        END,
        id DESC";
        $query = mysqli_query($conexion,$consulta);

        while ($fila = $query->fetch_assoc()) {
            $producto[] =$fila;
        }

        $query->close();

} else if ($accion == '') {
    $consulta = "SELECT * FROM concentrado_sugerencias ORDER BY id DESC LIMIT 50 OFFSET $pagina";
    $query = mysqli_query($conexion,$consulta);

    while ($fila = $query->fetch_assoc()) {
        $producto[] =$fila;
    }

    $query->close();

} else if ($accion == 'total') {$consulta = "SELECT * FROM concentrado_sugerencias ORDER BY id DESC";
    $query = mysqli_query($conexion,$consulta);

    while ($fila =$query->fetch_assoc()) {
        $producto[] =$fila;
    }
    $query->close();

} else if ($accion == 'buscar') {
    if ($palabra !== '') {
        list($where, $tipos, $params) = filtroGlobal($palabra);

        $ordenarPrincipal = !empty($variables['ordenar_principal']);
        $orderBy = $ordenarPrincipal
            ? "ORDER BY CASE 
                WHEN status = 'En Factibilidad' AND check_mc = '' THEN 1
                WHEN check_mc IN ('Pendiente', 'Rechazado', 'Corregido') AND cumplimiento != 100 THEN 2
                WHEN cumplimiento = 99 AND status IN ('Cerrada/No Factible','Cerrada/Fast Response') THEN 3
                WHEN status = 'En implementación' THEN 4
                WHEN validacion_calificada = '0' AND status = 'Implementada' AND validacion_de_impacto IN ('Cuantitativo','Cualitativo') THEN 5
                WHEN validacion_de_impacto = '' AND status = 'Implementada' THEN 6
                ELSE 7
            END, id DESC"
            : "ORDER BY id DESC";

        $sinLimite = !empty($variables['sin_limite']);
        $sql = "SELECT SQL_CALC_FOUND_ROWS * FROM concentrado_sugerencias " . $where . " " . $orderBy;
        if (!$sinLimite) {
            $sql .= " LIMIT 50 OFFSET ?";
            $tipos .= "i";
            $params[] = $pagina;
        }

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param($tipos, ...$params);
        $stmt->execute();
        $res = $stmt->get_result();

        while ($fila = $res->fetch_assoc()) {
            $producto[] = $fila;
        }
        $stmt->close();

        $resTotal = mysqli_query($conexion, "SELECT FOUND_ROWS() AS total");
        $totalCoincidencias = (int)mysqli_fetch_assoc($resTotal)['total'];

        echo json_encode([
            'datos' => $producto,
            'total' => $totalCoincidencias
        ]);
        exit;
    } else {
        echo json_encode([
            'datos' => [],
            'total' => 0
        ]);
        exit;
    }
}

echo json_encode($producto);
?>