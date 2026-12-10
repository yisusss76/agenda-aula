<?php
require_once __DIR__ . '/../../src/autenticacion.php';
exigirPost();
$datos = ['correo' => strtolower(trim(valor('correo')))];
$consulta = conectar()->prepare('SELECT id, contrasena_hash FROM usuarios WHERE correo = ?');
$consulta->execute([$datos['correo']]);
$usuario = $consulta->fetch();
if ($usuario && password_verify(valor('clave'), $usuario['contrasena_hash'])) {
    session_regenerate_id(true);
    $_SESSION = ['usuario' => (int)$usuario['id']];
    redirigir('/agenda.php');
}
$errores = ['correo' => 'Revisa el correo y la contraseña.'];
require __DIR__ . '/../login.php';
