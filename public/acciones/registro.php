<?php
require_once __DIR__ . '/../../src/autenticacion.php';
exigirPost();
$datos = ['nombre' => trim(valor('nombre')), 'correo' => strtolower(trim(valor('correo')))];
$errores = [];
if ($datos['nombre'] === '' || mb_strlen($datos['nombre']) > 80) {
    $errores['nombre'] = 'Escribe un nombre de hasta 80 caracteres.';
}
if (!filter_var($datos['correo'], FILTER_VALIDATE_EMAIL) || strlen($datos['correo']) > 254) {
    $errores['correo'] = 'Introduce un correo válido.';
}
if (mb_strlen(valor('clave')) < 12 || strlen(valor('clave')) > 72 || str_contains(valor('clave'), chr(0))) {
    $errores['clave'] = 'Usa al menos 12 caracteres y hasta 72 bytes.';
}
if (valor('confirmacion') !== valor('clave')) {
    $errores['confirmacion'] = 'La confirmación no coincide.';
}
if (!$errores) {
    try {
        $consulta = conectar()->prepare('INSERT INTO usuarios (nombre, correo, contrasena_hash, creado_en) VALUES (?, ?, ?, ?)');
        $consulta->execute([$datos['nombre'], $datos['correo'], password_hash(valor('clave'), PASSWORD_DEFAULT), date('Y-m-d H:i:s')]);
        mensaje('Cuenta creada. Ya puedes iniciar sesión.');
        redirigir('/login.php');
    } catch (PDOException $error) {
        $errores['correo'] = ($error->errorInfo[1] ?? null) === 1062 ? 'Este correo ya está registrado.' : 'No se ha podido guardar la cuenta. Inténtalo de nuevo.';
    }
}
require __DIR__ . '/../registro.php';
