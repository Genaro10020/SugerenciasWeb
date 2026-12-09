<?php
header('Content-Type: application/json; charset=utf-8');
include('conexionGhoner.php');

$response = [
    'success'        => false,
    'message'        => '',
    'actualizados'   => [],
    'ya_baja'        => [],
    'no_encontrados' => [],
    'omitidos'       => []
];

if (!isset($_FILES['files']['name'][0]) || $_FILES['files']['name'][0] === '') {
  $response['message'] = 'El archivo enviado es inválido. Por favor vuelva a intentarlo.';
  echo json_encode($response);
  exit;
}

$nombreArchivo = basename($_FILES['files']['name'][0]);
$extension     = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));

if ($extension !== 'csv') {
  $response['message'] = 'Formato no permitido. Por favor sube un archivo .csv.';
  echo json_encode($response);
  exit;
}

$targetPath = "subidas/baja_" . time() . "_" . $nombreArchivo;

if (!move_uploaded_file($_FILES['files']['tmp_name'][0], $targetPath)) {
  $response['message'] = 'No se pudo mover el archivo al servidor.';
  echo json_encode($response);
  exit;
}

$lineas = file($targetPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

if (!$lineas || count($lineas) === 0) {
  $response['message'] = 'El archivo CSV está vacío.';
  echo json_encode($response);
  exit;
}

$primeraLinea = $lineas[0];
$delimitador  = (substr_count($primeraLinea, ';') > substr_count($primeraLinea, ',')) ? ';' : ',';

$stmtBuscar = $conexion->prepare(
    "SELECT colaborador, status FROM usuarios_colocaboradores_sugerencias WHERE numero_nomina = ?"
);
$stmtBaja = $conexion->prepare(
    "UPDATE usuarios_colocaboradores_sugerencias SET status = 'Baja' WHERE numero_nomina = ?"
);

foreach ($lineas as $indice => $linea) {
  if ($indice === 0) {
      $linea = preg_replace('/^\xEF\xBB\xBF/', '', $linea);
  }

  $columna = str_getcsv($linea, $delimitador);

  if (!isset($columna[0]) || !isset($columna[1])) {
      $response['omitidos'][] = "Fila " . ($indice + 1) . ": faltan columnas (se requiere Nómina y Estatus)";
      continue;
  }

  $nomina  = trim($columna[0]);
  $estatus = trim($columna[1]);

  if ($indice === 0 && !ctype_digit($nomina)) {
      continue;
  }

  if ($nomina === '') {
      continue;
  }

  if (mb_strtolower($estatus, 'UTF-8') !== 'baja') {
      $response['omitidos'][] = $nomina . " (estatus recibido: '" . $estatus . "')";
      continue;
  }

  $stmtBuscar->bind_param("s", $nomina);
  $stmtBuscar->execute();
  $res = $stmtBuscar->get_result();

  if ($res->num_rows === 0) {
      $response['no_encontrados'][] = $nomina;
      continue;
  }

  $fila = $res->fetch_assoc();
  $etiqueta = $nomina . " - " . $fila['colaborador'];

  if (mb_strtolower(trim((string)$fila['status']), 'UTF-8') === 'baja') {
      $response['ya_baja'][] = $etiqueta;
      continue;
  }

  $stmtBaja->bind_param("s", $nomina);
  if ($stmtBaja->execute()) {
      $response['actualizados'][] = $etiqueta;
  } else {
      $response['omitidos'][] = $etiqueta . " (error al actualizar)";
  }
}

$stmtBuscar->close();
$stmtBaja->close();

$response['success'] = true;
$response['message'] = 'Proceso de bajas finalizado.';

echo json_encode($response);
?>