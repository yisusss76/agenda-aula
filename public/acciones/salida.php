<?php
require_once __DIR__ . '/../../src/autenticacion.php';
exigirPost();
$_SESSION = [];
$cookie = session_get_cookie_params();
setcookie(session_name(), '', time() - 3600, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
session_destroy();
redirigir('/login.php');
