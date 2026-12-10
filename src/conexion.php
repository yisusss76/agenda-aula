<?php
function conectar(): PDO
{
    static $conexion;
    if (!$conexion) {
        $archivo = __DIR__ . '/../config/config.local.php';
        if (!is_file($archivo)) {
            throw new RuntimeException('Falta la configuración local.');
        }
        $datos = require $archivo;
        $origen = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $datos['host'], $datos['puerto'], $datos['base']);
        $conexion = new PDO($origen, $datos['usuario'], $datos['clave'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $conexion;
}
