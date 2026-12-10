<?php
require_once __DIR__ . '/conexion.php';
function guardarNuevo(int $usuario, array $datos): int
{
    $ahora = date('Y-m-d H:i:s');
    $consulta = conectar()->prepare('INSERT INTO eventos (usuario_id,titulo,asignatura,tipo,fecha_hora,descripcion,creado_en,actualizado_en) VALUES (?,?,?,?,?,?,?,?)');
    $consulta->execute([$usuario,$datos['titulo'],$datos['asignatura'],$datos['tipo'],$datos['fechaSql'],$datos['descripcion'] === '' ? null : $datos['descripcion'],$ahora,$ahora]);
    return (int)conectar()->lastInsertId();
}
