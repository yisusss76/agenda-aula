<?php
require_once __DIR__ . '/conexion.php';
date_default_timezone_set('Europe/Madrid');
ini_set('display_errors', '0');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
header('Cache-Control: no-store');
set_exception_handler(function (Throwable $error) {
    http_response_code(500);
    echo 'No se ha podido completar la operación. Vuelve a intentarlo.';
});
function texto($valor): string
{
    return htmlspecialchars((string)$valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function redirigir(string $ruta): never
{
    header('Location: ' . $ruta, true, 303);
    exit;
}
function token(): string
{
    return $_SESSION['token'] ??= bin2hex(random_bytes(32));
}
function campoToken(): string
{
    return '<input type="hidden" name="token" value="' . texto(token()) . '">';
}
function exigirPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit('Método no permitido.');
    }
    if (!is_string($_POST['token'] ?? null) || !hash_equals(token(), $_POST['token'])) {
        http_response_code(403);
        exit('El formulario ha caducado. Vuelve a abrirlo.');
    }
}
function exigirUsuario(): int
{
    if (empty($_SESSION['usuario'])) {
        redirigir('/login.php');
    }
    return (int)$_SESSION['usuario'];
}
function valor(string $campo): string
{
    return is_string($_POST[$campo] ?? null) ? $_POST[$campo] : '';
}
function mensaje(string $contenido): void
{
    $_SESSION['mensaje'] = $contenido;
}
