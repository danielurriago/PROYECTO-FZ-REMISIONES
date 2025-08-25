$stmtDet = $cn->prepare("INSERT INTO remision_equipos (remision_id, nombre_equipo, placa, nota) VALUES (?, ?, ?, ?)");

foreach ($equipos as $eq) {
  $nombre = trim($eq['nombre'] ?? '');
  $placa  = trim($eq['placa']  ?? '');
  $nota   = trim($eq['nota']   ?? '');   // NUEVO

  if (!$nombre) {
    throw new Exception('Equipo sin nombre');
  }

  // Convertir vacío → NULL para que sea realmente opcional en la BD
  $placa = ($placa === '') ? null : $placa;
  $nota  = ($nota  === '') ? null : $nota;

  $stmtDet->bind_param('isss', $remisionId, $nombre, $placa, $nota);
  $stmtDet->execute();
}
$stmtDet->close();
