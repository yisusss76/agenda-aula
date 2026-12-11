<?php
require_once __DIR__ . '/../../src/autenticacion.php';
require_once __DIR__ . '/../../src/eventos.php';
exigirPost();
$usuario = exigirUsuario();
$id = (int)valor('id');
obtenerEvento($usuario, $id);
$consulta = conectar()->prepare('DELETE FROM eventos WHERE id=? AND usuario_id=?');
$consulta->execute([$id, $usuario]);
mensaje('Evento eliminado.');
redirigir('/agenda.php');
