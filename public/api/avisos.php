<?php
require_once __DIR__ . '/../../src/autenticacion.php';
require_once __DIR__ . '/../../src/eventos.php';
require_once __DIR__ . '/../../src/avisos.php';
header('Content-Type: application/json; charset=utf-8');
if (empty($_SESSION['usuario'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Inicia sesión.']);
    exit;
}
try {
    echo json_encode(avisosDeEventos(listarEventos((int)$_SESSION['usuario']), new DateTimeImmutable()), JSON_THROW_ON_ERROR);
} catch (Throwable $error) {
    http_response_code(503);
    echo json_encode(['error' => 'No se han podido actualizar los avisos.']);
}
