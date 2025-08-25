<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function db() {
  // Opción A (XAMPP típico): root sin contraseña
  $cn = new mysqli('localhost', 'root', '', 'mantenimientos');

  // Opción B (si tienes un usuario propio):
  // $cn = new mysqli('localhost', 'BaseDatos', 'TU_CLAVE_SEGURA', 'mantenimientos');

  $cn->set_charset('utf8mb4');
  return $cn;
}
