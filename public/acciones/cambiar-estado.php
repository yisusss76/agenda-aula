<?php
require_once __DIR__ . '/../../src/autenticacion.php';
require_once __DIR__ . '/../../src/eventos.php';
exigirPost();
$usuario = exigirUsuario();
$id = (int)valor('id');
$estado = valor('estado');
if (!in_array($estado, ['pendiente', 'completado'], true)) {
    http_response_code(400);
    exit('Estado no válido.');
}
obtenerEvento($usuario, $id);
$consulta = conectar()->prepare('UPDATE eventos SET estado=?, actualizado_en=? WHERE id=? AND usuario_id=?');
$consulta->execute([$estado, date('Y-m-d H:i:s'), $id, $usuario]);
mensaje($estado === 'completado' ? 'Evento completado.' : 'Evento reabierto.');
redirigir('/agenda.php');
