<?php
// Habilitar CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: text/plain; charset=utf-8');

// Manejar preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Obtener datos del POST
$input = file_get_contents('php://input');
$data = $input;

// Si no hay datos en php://input, intentar de $_POST
if (empty($data) && isset($_POST['data'])) {
    $data = $_POST['data'];
}

// Validar que hay datos
if (empty($data)) {
    http_response_code(400);
    echo "ERROR: No se recibieron datos";
    exit();
}

// Limpiar y validar datos
$data = trim($data);
if (strlen($data) < 10) {
    http_response_code(400);
    echo "ERROR: Datos muy cortos";
    exit();
}

// Nombre del archivo
$filename = 'vercosasmia.txt';

// Agregar salto de línea si no lo tiene
if (!str_ends_with($data, PHP_EOL)) {
    $data .= PHP_EOL;
}

// Intentar guardar en archivo
try {
    $success = file_put_contents($filename, $data, FILE_APPEND | LOCK_EX);

    if ($success !== false) {
        // También crear un backup con timestamp
        $backupFilename = 'backup_' . date('Y-m-d_H-i-s') . '.txt';
        file_put_contents($backupFilename, $data, FILE_APPEND);

        http_response_code(200);
        echo "OK: Datos guardados correctamente";
    } else {
        http_response_code(500);
        echo "ERROR: No se pudo escribir en el archivo";
    }
} catch (Exception $e) {
    http_response_code(500);
    echo "ERROR: Excepción: " . $e->getMessage();
}
?>