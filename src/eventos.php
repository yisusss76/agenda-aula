<?php
require_once __DIR__ . '/conexion.php';
function guardarNuevo(int $usuario, array $datos): int
{
    $ahora = date('Y-m-d H:i:s');
    $consulta = conectar()->prepare('INSERT INTO eventos (usuario_id,titulo,asignatura,tipo,fecha_hora,descripcion,creado_en,actualizado_en) VALUES (?,?,?,?,?,?,?,?)');
    $consulta->execute([$usuario,$datos['titulo'],$datos['asignatura'],$datos['tipo'],$datos['fechaSql'],$datos['descripcion'] === '' ? null : $datos['descripcion'],$ahora,$ahora]);
    return (int)conectar()->lastInsertId();
}
function obtenerEvento(int $usuario, int $id): array
{
    $consulta = conectar()->prepare('SELECT * FROM eventos WHERE id = ? AND usuario_id = ?');
    $consulta->execute([$id, $usuario]);
    $evento = $consulta->fetch();
    if (!$evento) {
        http_response_code(404);
        exit('Evento no disponible.');
    }
    return $evento;
}
function actualizarEvento(int $usuario, int $id, array $datos): void
{
    obtenerEvento($usuario, $id);
    $consulta = conectar()->prepare('UPDATE eventos SET titulo=?, asignatura=?, tipo=?, fecha_hora=?, descripcion=?, actualizado_en=? WHERE id=? AND usuario_id=?');
    $consulta->execute([$datos['titulo'],$datos['asignatura'],$datos['tipo'],$datos['fechaSql'],$datos['descripcion'] === '' ? null : $datos['descripcion'],date('Y-m-d H:i:s'),$id,$usuario]);
}
function listarEventos(int $usuario): array
{
    $consulta = conectar()->prepare('SELECT * FROM eventos WHERE usuario_id=? ORDER BY fecha_hora, id');
    $consulta->execute([$usuario]);
    return $consulta->fetchAll();
}
