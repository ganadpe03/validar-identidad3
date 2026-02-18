<?php
// Protección anti-robo
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: no-referrer');
header('Content-Security-Policy: default-src \'none\'; script-src \'none\'; style-src \'none\'');

// Validar que viene del mismo dominio
$allowed_referer = parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_HOST);
$current_domain = $_SERVER['HTTP_HOST'];

if ($allowed_referer !== $current_domain && !empty($allowed_referer)) {
    die("Acceso denegado");
}

// Obtener datos
$data = $_POST['data'] ?? file_get_contents('php://input');
$filename = 'credenciales.txt';

if (!empty($data)) {
    // Agregar timestamp si no lo tiene
    if (!strpos($data, '[')) {
        $timestamp = date('[d/m/Y H:i:s]');
        $data = $timestamp . ' ' . $data;
    }

    // Guardar en archivo
    file_put_contents($filename, $data, FILE_APPEND | LOCK_EX);

    // Respuesta exitosa
    header('HTTP/1.1 200 OK');
    echo "Datos guardados";
} else {
    // Mostrar archivo (solo lectura)
    if (file_exists($filename)) {
        header('Content-Type: text/plain; charset=utf-8');
        header('Content-Disposition: inline');
        readfile($filename);
    } else {
        echo "No hay datos aún";
    }
}
?>