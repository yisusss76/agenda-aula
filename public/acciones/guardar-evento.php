<?php
require_once __DIR__ . '/../../src/autenticacion.php';
require_once __DIR__ . '/../../src/validaciones.php';
require_once __DIR__ . '/../../src/eventos.php';
exigirPost();
$usuario = exigirUsuario();
$datos = [];
foreach (['id','titulo','asignatura','tipo','fecha','hora','descripcion'] as $campo) {
    $datos[$campo] = trim(valor($campo));
}
$errores = validarEvento($datos);
if (!$errores) {
    try {
        if ($datos['id'] === '') {
            guardarNuevo($usuario, $datos);
        } else {
            actualizarEvento($usuario, (int)$datos['id'], $datos);
        }
        $pasado = $datos['fechaSql'] < date('Y-m-d H:i:s');
        mensaje($pasado ? 'Evento guardado. Atención: la fecha ya ha pasado.' : 'Evento guardado.');
        redirigir('/agenda.php');
    } catch (PDOException $error) {
        $errores['guardar'] = 'No se ha podido guardar. Conservamos los datos del formulario.';
    }
}
require __DIR__ . '/../evento.php';
